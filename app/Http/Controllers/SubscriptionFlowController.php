<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Services\StripeGateway;
use App\Support\DemoProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubscriptionFlowController extends Controller
{
    public function index()
    {
        return view('pages.subscriptions', [
            'plans' => DemoProducts::plans(),
            'testCards' => DemoProducts::testCards(),
            'stripeKey' => config('services.stripe.publishable_key'),
        ]);
    }

    public function startWithPaymentElement(Request $request, StripeGateway $stripe)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'price_id' => 'required|string',
            'plan_name' => 'required|string',
            'amount' => 'required|integer',
            'currency' => 'required|string',
        ]);

        try {
            $subscription = $stripe->createSubscription($data['email'], $data['price_id']);
            $clientSecret = $subscription['latest_invoice']['payment_intent']['client_secret'] ?? null;
            $paymentIntentId = $subscription['latest_invoice']['payment_intent']['id'] ?? null;

            $record = Subscription::create([
                'gateway' => 'stripe',
                'subscription_id' => $subscription['id'] ?? null,
                'customer_id' => $subscription['customer'] ?? null,
                'customer_email' => $data['email'],
                'status' => $subscription['status'] ?? 'incomplete',
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'plan_name' => $data['plan_name'],
                'checkout_type' => 'payment_element',
                'raw_response' => json_encode($subscription),
            ]);

            if ($paymentIntentId) {
                \App\Models\Payment::create([
                    'gateway' => 'stripe',
                    'subscription_id' => $record->id,
                    'transaction_id' => $paymentIntentId,
                    'payment_method' => 'card',
                    'amount' => $data['amount'],
                    'currency' => $data['currency'],
                    'status' => $subscription['status'] ?? 'processing',
                    'checkout_type' => 'payment_element',
                    'customer_email' => $data['email'],
                    'metadata' => ['subscription' => $data['plan_name']],
                ]);
            }

            return response()->json([
                'subscriptionId' => $record->id,
                'clientSecret' => $clientSecret,
            ]);
        } catch (\Throwable $e) {
            Log::error('Subscription element error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Subscription failed: ' . $e->getMessage()], 422);
        }
    }

    public function createCheckoutSession(Request $request, StripeGateway $stripe)
    {
        $data = $request->validate([
            'price_id' => 'required|string',
            'plan_name' => 'required|string',
            'amount' => 'required|integer',
            'currency' => 'required|string',
        ]);

        $subscription = Subscription::create([
            'gateway' => 'stripe',
            'subscription_id' => null,
            'customer_email' => null,
            'status' => 'pending',
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'plan_name' => $data['plan_name'],
            'checkout_type' => 'checkout_session',
        ]);

        try {
            $session = $stripe->createCheckoutSession([
                'mode' => 'subscription',
                'line_items' => [
                    [
                        'price' => $data['price_id'],
                        'quantity' => 1,
                    ],
                ],
                'success_url' => route('checkout.success'),
                'cancel_url' => route('checkout.failed'),
                'subscription_data' => [
                    'metadata' => ['local_subscription_id' => $subscription->id],
                ],
                'metadata' => ['local_subscription_id' => $subscription->id],
            ]);

            $subscription->update([
                'raw_response' => json_encode($session),
            ]);

            return response()->json([
                'checkoutUrl' => $session['url'] ?? null,
                'sessionId' => $session['id'] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Subscription checkout session error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Checkout session failed: ' . $e->getMessage()], 422);
        }
    }
}
