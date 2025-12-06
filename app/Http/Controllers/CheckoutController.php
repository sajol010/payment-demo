<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PayPalGateway;
use App\Services\StripeGateway;
use App\Support\DemoProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function show()
    {
        return view('pages.checkout', [
            'products' => DemoProducts::all(),
            'testCards' => DemoProducts::testCards(),
            'stripeKey' => config('services.stripe.publishable_key'),
            'paypalClientId' => config('services.paypal.client_id'),
        ]);
    }

    public function createStripeIntent(Request $request, StripeGateway $stripe)
    {
        $data = $request->validate([
            'product_key' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $product = DemoProducts::find($data['product_key']);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $payment = Payment::create([
            'gateway' => 'stripe',
            'payment_method' => 'card',
            'amount' => $product['amount'],
            'currency' => $product['currency'],
            'status' => 'pending',
            'product_key' => $data['product_key'],
            'customer_email' => $data['email'] ?? null,
            'metadata' => ['product' => $product['name']],
        ]);

        try {
            $intent = $stripe->createPaymentIntent($product['amount'], $product['currency'], [
                'payment_id' => $payment->id,
                'product_key' => $data['product_key'],
            ]);

            $payment->update([
                'transaction_id' => $intent['id'] ?? null,
                'raw_response' => json_encode($intent),
                'status' => $intent['status'] ?? 'requires_payment_method',
            ]);

            return response()->json([
                'clientSecret' => $intent['client_secret'] ?? null,
                'paymentIntentId' => $intent['id'] ?? null,
                'publishableKey' => config('services.stripe.publishable_key'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Stripe intent error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
            return response()->json(['message' => 'Stripe error: ' . $e->getMessage()], 422);
        }
    }

    public function createPayPalOrder(Request $request, PayPalGateway $paypal)
    {
        $data = $request->validate([
            'product_key' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $product = DemoProducts::find($data['product_key']);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $payment = Payment::create([
            'gateway' => 'paypal',
            'payment_method' => 'paypal',
            'amount' => $product['amount'],
            'currency' => $product['currency'],
            'status' => 'pending',
            'product_key' => $data['product_key'],
            'customer_email' => $data['email'] ?? null,
            'metadata' => ['product' => $product['name']],
        ]);

        try {
            $order = $paypal->createOrder($product['amount'], $product['currency'], $product['name']);
            $payment->update([
                'transaction_id' => $order['id'] ?? null,
                'raw_response' => json_encode($order),
            ]);

            return response()->json([
                'orderId' => $order['id'] ?? null,
                'paymentId' => $payment->id,
            ]);
        } catch (\Throwable $e) {
            Log::error('PayPal order error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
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
            $status = $capture['status'] ?? 'PENDING';
            $captureId = $capture['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

            $payment->update([
                'status' => strtolower($status) === 'completed' ? 'succeeded' : strtolower($status),
                'transaction_id' => $captureId ?? $payment->transaction_id,
                'raw_response' => json_encode($capture),
            ]);

            return response()->json([
                'status' => $payment->status,
                'redirect' => route('checkout.success'),
            ]);
        } catch (\Throwable $e) {
            Log::error('PayPal capture error', ['error' => $e->getMessage()]);
            $payment->update(['status' => 'failed']);
            return response()->json(['message' => 'PayPal capture failed: ' . $e->getMessage()], 422);
        }
    }

    public function success()
    {
        return view('pages.success');
    }

    public function failed()
    {
        return view('pages.failed');
    }
}
