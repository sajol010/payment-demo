<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PayPalGateway
{
    private string $clientId;
    private string $secret;
    private bool $sandbox;

    public function __construct(?string $clientId = null, ?string $secret = null, ?bool $sandbox = null)
    {
        $this->clientId = $clientId ?? config('services.paypal.client_id', '');
        $this->secret = $secret ?? config('services.paypal.secret', '');
        $this->sandbox = $sandbox ?? (bool) config('services.paypal.sandbox', true);
    }

    public function createOrder(int $amount, string $currency, string $description): array
    {
        $response = $this->paypalRequest('post', '/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => strtoupper($currency),
                        'value' => number_format($amount / 100, 2, '.', ''),
                    ],
                    'description' => $description,
                ],
            ],
        ]);

        return $response;
    }

    public function captureOrder(string $orderId): array
    {
        return $this->paypalRequest('post', "/v2/checkout/orders/{$orderId}/capture", []);
    }

    public function refundCapture(string $captureId, int $amount, string $currency): array
    {
        return $this->paypalRequest('post', "/v2/payments/captures/{$captureId}/refund", [
            'amount' => [
                'value' => number_format($amount / 100, 2, '.', ''),
                'currency_code' => strtoupper($currency),
            ],
        ]);
    }

    public function verifyWebhook(string $payload, array $headers): array
    {
        $webhookId = config('services.paypal.webhook_id');

        if (!$webhookId) {
            throw new Exception('PayPal webhook ID missing.');
        }

        $verification = $this->paypalRequest('post', '/v1/notifications/verify-webhook-signature', [
            'transmission_id' => $headers['paypal-transmission-id'] ?? null,
            'transmission_time' => $headers['paypal-transmission-time'] ?? null,
            'cert_url' => $headers['paypal-cert-url'] ?? null,
            'auth_algo' => $headers['paypal-auth-algo'] ?? null,
            'transmission_sig' => $headers['paypal-transmission-sig'] ?? null,
            'webhook_id' => $webhookId,
            'webhook_event' => json_decode($payload, true),
        ]);

        if (($verification['verification_status'] ?? null) !== 'SUCCESS') {
            throw new Exception('PayPal webhook signature verification failed.');
        }

        return json_decode($payload, true) ?? [];
    }

    private function paypalRequest(string $method, string $endpoint, array $payload): array
    {
        $token = $this->getAccessToken();
        $response = Http::withToken($token)
            ->acceptJson()
            ->{$method}($this->baseUrl() . $endpoint, $payload);

        if ($response->failed()) {
            throw new Exception('PayPal API error: ' . $response->body());
        }

        return $response->json();
    }

    private function getAccessToken(): string
    {
        return Cache::remember('paypal_token', now()->addMinutes(50), function () {
            $response = Http::asForm()
                ->withBasicAuth($this->clientId, $this->secret)
                ->post($this->baseUrl() . '/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->failed()) {
                throw new Exception('Unable to fetch PayPal token: ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    private function baseUrl(): string
    {
        return $this->sandbox ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
    }
}
