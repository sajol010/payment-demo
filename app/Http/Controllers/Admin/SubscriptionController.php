<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\StripeGateway;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::latest()->paginate(20);

        return view('admin.subscriptions.index', compact('subscriptions'));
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
