<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PayPalGateway;
use App\Services\StripeGateway;
use App\Support\DemoProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ECommerceController extends Controller
{
    public function shop()
    {
        return view('pages.shop', [
            'products' => DemoProducts::all(),
            'testCards' => DemoProducts::testCards(),
            'stripeKey' => config('services.stripe.publishable_key'),
            'paymentLink' => env('STRIPE_PAYMENT_LINK_URL'),
            'paypalClientId' => config('services.paypal.client_id'),
        ]);
    }

    public function createIntent(Request $request, StripeGateway $stripe)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.key' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
            'email' => 'nullable|email',
            'checkout_type' => 'required|string|in:payment_element,card_element',
        ]);

        $products = DemoProducts::all();

        $lineItems = collect($data['items'])->map(function ($item) use ($products) {
            $product = $products[$item['key']] ?? null;
            if (!$product) {
                return null;
            }

            return [
                'key' => $item['key'],
                'name' => $product['name'],
                'qty' => (int) $item['qty'],
                'amount' => $product['amount'],
                'currency' => $product['currency'],
            ];
        })->filter();

        if ($lineItems->isEmpty()) {
            return response()->json(['message' => 'No valid items'], 422);
        }

        $total = $lineItems->sum(fn ($item) => $item['amount'] * $item['qty']);
        $currency = $lineItems->first()['currency'] ?? 'usd';

        $order = Order::create([
            'customer_email' => $data['email'] ?? null,
            'amount' => $total,
            'currency' => $currency,
            'status' => 'pending',
            'checkout_type' => $data['checkout_type'],
            'items' => $lineItems->values()->all(),
        ]);

        $payment = Payment::create([
            'gateway' => 'stripe',
            'order_id' => $order->id,
            'payment_method' => 'card',
            'amount' => $total,
            'currency' => $currency,
            'status' => 'pending',
            'checkout_type' => $data['checkout_type'],
            'product_key' => 'cart',
            'customer_email' => $order->customer_email,
            'metadata' => ['order_id' => $order->id],
        ]);

        try {
            $intent = $stripe->createPaymentIntent($total, $currency, [
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'checkout_type' => $data['checkout_type'],
            ]);

            $payment->update([
                'transaction_id' => $intent['id'] ?? null,
                'raw_response' => json_encode($intent),
                'status' => $intent['status'] ?? 'requires_payment_method',
            ]);

            $order->update([
                'stripe_payment_intent_id' => $intent['id'] ?? null,
            ]);

            return response()->json([
                'clientSecret' => $intent['client_secret'] ?? null,
                'orderId' => $order->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('Ecom intent error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
            $order->update(['status' => 'failed']);
            return response()->json(['message' => 'Stripe error: ' . $e->getMessage()], 422);
        }
    }

    public function createPayPalOrder(Request $request, PayPalGateway $paypal)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.key' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
            'email' => 'nullable|email',
        ]);

        $products = DemoProducts::all();
        $lineItems = collect($data['items'])->map(function ($item) use ($products) {
            $product = $products[$item['key']] ?? null;
            if (!$product) {
                return null;
            }
            return [
                'key' => $item['key'],
                'name' => $product['name'],
                'qty' => (int) $item['qty'],
                'amount' => $product['amount'],
                'currency' => $product['currency'],
            ];
        })->filter();

        if ($lineItems->isEmpty()) {
            return response()->json(['message' => 'No valid items'], 422);
        }

        $total = $lineItems->sum(fn ($item) => $item['amount'] * $item['qty']);
        $currency = $lineItems->first()['currency'] ?? 'usd';

        $order = Order::create([
            'customer_email' => $data['email'] ?? null,
            'amount' => $total,
            'currency' => $currency,
            'status' => 'pending',
            'checkout_type' => 'paypal',
            'items' => $lineItems->values()->all(),
        ]);

        $payment = Payment::create([
            'gateway' => 'paypal',
            'order_id' => $order->id,
            'payment_method' => 'paypal',
            'amount' => $total,
            'currency' => $currency,
            'status' => 'pending',
            'checkout_type' => 'paypal',
            'product_key' => 'cart',
            'customer_email' => $order->customer_email,
            'metadata' => ['order_id' => $order->id],
        ]);

        try {
            $paypalOrder = $paypal->createOrder($total, $currency, 'Cart checkout demo');
            $payment->update(['transaction_id' => $paypalOrder['id'] ?? null, 'raw_response' => json_encode($paypalOrder)]);

            return response()->json([
                'orderId' => $paypalOrder['id'] ?? null,
                'paymentId' => $payment->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('Ecom PayPal order error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
            $order->update(['status' => 'failed']);
            return response()->json(['message' => 'PayPal error: ' . $e->getMessage()], 422);
        }
    }

    public function capturePayPalOrder(Request $request, PayPalGateway $paypal)
    {
        $data = $request->validate([
            'order_id' => 'required|string',
            'payment_id' => 'required|integer|exists:payments,id',
        ]);

        $payment = Payment::findOrFail($data['payment_id']);

        try {
            $capture = $paypal->captureOrder($data['order_id']);
            $status = strtolower($capture['status'] ?? 'PENDING');
            $captureId = $capture['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

            $payment->update([
                'status' => $status === 'completed' ? 'succeeded' : $status,
                'transaction_id' => $captureId ?? $payment->transaction_id,
                'raw_response' => json_encode($capture),
            ]);
            $payment->order?->update(['status' => $payment->status]);

            return response()->json(['status' => $payment->status]);
        } catch (\Throwable $e) {
            Log::error('Ecom PayPal capture error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
            $payment->order?->update(['status' => 'failed']);
            return response()->json(['message' => 'PayPal capture failed: ' . $e->getMessage()], 422);
        }
    }
}
