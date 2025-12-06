<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Services\StripeGateway;
use App\Support\DemoProducts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function start(Request $request, StripeGateway $stripe)
    {
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        $plan = DemoProducts::subscription();
        $priceId = $plan['stripe_price_id'] ?? null;

        if (!$priceId) {
            return response()->json(['message' => 'Stripe price ID missing.'], 422);
        }

        try {
            $subscription = $stripe->createSubscription($data['email'], $priceId);
            $clientSecret = $subscription['latest_invoice']['payment_intent']['client_secret'] ?? null;

            $record = Subscription::create([
                'gateway' => 'stripe',
                'subscription_id' => $subscription['id'] ?? null,
                'customer_id' => $subscription['customer'] ?? null,
                'customer_email' => $data['email'],
                'status' => $subscription['status'] ?? 'incomplete',
                'amount' => $plan['amount'] ?? 0,
                'currency' => $plan['currency'] ?? 'usd',
                'plan_name' => $plan['plan_name'] ?? 'Subscription',
                'raw_response' => json_encode($subscription),
            ]);

            return response()->json([
                'subscriptionId' => $record->id,
                'stripeSubscriptionId' => $subscription['id'] ?? null,
                'clientSecret' => $clientSecret,
            ]);
        } catch (\Throwable $e) {
            Log::error('Stripe subscription error', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Subscription failed: ' . $e->getMessage()], 422);
        }
    }

    public function markActive(Request $request)
    {
        $data = $request->validate([
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'status' => 'nullable|string',
        ]);

        $subscription = Subscription::findOrFail($data['subscription_id']);
        $subscription->update([
            'status' => $data['status'] ?? 'active',
            'start_date' => now(),
        ]);

        return response()->json(['status' => $subscription->status]);
    }

    public function cancel(Subscription $subscription, StripeGateway $stripe)
    {
        if ($subscription->gateway === 'stripe' && $subscription->subscription_id) {
            try {
                $stripe->cancelSubscription($subscription->subscription_id);
            } catch (\Throwable $e) {
                Log::warning('Stripe cancel error', ['error' => $e->getMessage()]);
            }
        }

        $subscription->update([
            'status' => 'canceled',
            'end_date' => now(),
        ]);

        return back()->with('status', 'Subscription canceled');
    }
}
