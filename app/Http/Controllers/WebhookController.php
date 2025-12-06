<?php

namespace App\Http\Controllers;

use App\Services\PayPalGateway;
use App\Services\StripeGateway;
use App\Services\WebhookProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function stripe(Request $request, StripeGateway $stripe, WebhookProcessor $processor)
    {
        try {
            $payload = $stripe->verifyWebhookSignature($request->getContent(), $request->header('Stripe-Signature', ''));
        } catch (\Throwable $e) {
            Log::error('Stripe webhook signature failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $processor->recordAndProcess('stripe', $payload, $request->getContent(), 200);

        return response()->json(['received' => true]);
    }

    public function paypal(Request $request, PayPalGateway $paypal, WebhookProcessor $processor)
    {
        $headers = collect($request->headers->all())->mapWithKeys(function ($values, $key) {
            return [$key => $values[0] ?? null];
        })->toArray();

        try {
            $payload = $paypal->verifyWebhook($request->getContent(), $headers);
        } catch (\Throwable $e) {
            Log::error('PayPal webhook verification failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $processor->recordAndProcess('paypal', $payload, $request->getContent(), 200);

        return response()->json(['received' => true]);
    }
}
