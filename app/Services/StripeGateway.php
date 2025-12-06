<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class StripeGateway
{
    private string $secret;

    public function __construct(?string $secret = null)
    {
        $this->secret = $secret ?? config('services.stripe.secret', '');
    }

    public function createPaymentIntent(int $amount, string $currency, array $metadata = []): array
    {
        $response = $this->stripeRequest('post', '/v1/payment_intents', [
            'amount' => $amount,
            'currency' => $currency,
            'automatic_payment_methods[enabled]' => 'true',
            'metadata' => $metadata,
        ]);

        return $response;
    }

    public function retrievePaymentIntent(string $paymentIntentId): array
    {
        return $this->stripeRequest('get', "/v1/payment_intents/{$paymentIntentId}");
    }

    public function refundPayment(string $paymentIntentId, ?int $amount = null): array
    {
        $params = [
            'payment_intent' => $paymentIntentId,
        ];

        if ($amount) {
            $params['amount'] = $amount;
        }

        return $this->stripeRequest('post', '/v1/refunds', $params);
    }

    public function createSubscription(string $email, string $priceId): array
    {
        $customer = $this->stripeRequest('post', '/v1/customers', [
            'email' => $email,
        ]);

        $subscription = $this->stripeRequest('post', '/v1/subscriptions', [
            'customer' => $customer['id'],
            'items[0][price]' => $priceId,
            'payment_behavior' => 'default_incomplete',
            'payment_settings[payment_method_types][0]' => 'card',
            'expand[0]' => 'latest_invoice.payment_intent',
        ]);

        return $subscription;
    }

    public function createCheckoutSession(array $params): array
    {
        return $this->stripeRequest('post', '/v1/checkout/sessions', $params);
    }

    public function cancelSubscription(string $subscriptionId): array
    {
        return $this->stripeRequest('delete', "/v1/subscriptions/{$subscriptionId}");
    }

    public function verifyWebhookSignature(string $payload, string $signatureHeader): array
    {
        $secret = config('services.stripe.webhook_secret');

        if (!$secret) {
            throw new Exception('Stripe webhook secret is not configured.');
        }

        $parts = collect(explode(',', $signatureHeader))
            ->mapWithKeys(function ($segment) {
                [$key, $value] = array_pad(explode('=', $segment, 2), 2, null);
                return [$key => $value];
            });

        $timestamp = $parts->get('t');
        $signature = $parts->get('v1');

        if (!$timestamp || !$signature) {
            throw new Exception('Invalid Stripe signature header.');
        }

        $signedPayload = $timestamp . '.' . $payload;
        $expectedSignature = hash_hmac('sha256', $signedPayload, $secret);

        if (!hash_equals($expectedSignature, $signature)) {
            throw new Exception('Stripe webhook signature verification failed.');
        }

        return json_decode($payload, true) ?? [];
    }

    private function stripeRequest(string $method, string $endpoint, array $payload = []): array
    {
        $response = Http::withBasicAuth($this->secret, '')
            ->asForm()
            ->{$method}('https://api.stripe.com' . $endpoint, $payload);

        if ($response->failed()) {
            throw new Exception('Stripe API error: ' . $response->body());
        }

        return $response->json();
    }
}
