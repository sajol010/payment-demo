<?php

namespace App\Services;

use App\Jobs\RecordWebhookLog;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Subscription;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookProcessor
{
    public function recordAndProcess(string $gateway, array $payload, string $rawPayload, ?int $responseCode = null): void
    {
        $eventId = $payload['id'] ?? $payload['resource']['id'] ?? null;
        $eventType = $payload['type'] ?? $payload['event_type'] ?? null;

        if (!$eventId) {
            $log = WebhookLog::create([
                'gateway' => $gateway,
                'event_type' => $eventType,
                'payload' => $rawPayload,
                'received_at' => now(),
                'delivery_status' => 'received',
                'last_response_code' => $responseCode,
            ]);
            $this->process($gateway, $payload);
            return;
        }

        $log = WebhookLog::firstOrCreate(
            ['event_id' => $eventId, 'gateway' => $gateway],
            [
                'event_type' => $eventType,
                'payload' => $rawPayload,
                'received_at' => now(),
                'delivery_status' => 'received',
                'last_response_code' => $responseCode,
            ]
        );

        if ($log->wasRecentlyCreated === false) {
            $log->update([
                'delivery_status' => 'duplicate',
                'last_response_code' => $responseCode,
            ]);
            return;
        }

        $this->process($gateway, $payload);
    }

    public function replay(WebhookLog $log): void
    {
        $payload = json_decode($log->payload ?? '[]', true);

        $this->process($log->gateway, $payload);

        $log->update([
            'delivery_status' => 'replayed',
            'replayed_at' => now(),
        ]);
    }

    public function process(string $gateway, array $payload): void
    {
        $type = $payload['type'] ?? $payload['event_type'] ?? null;
        $data = $payload['data']['object'] ?? $payload['resource'] ?? [];

        if ($gateway === 'stripe') {
            $this->handleStripe($type, $data);
        } elseif ($gateway === 'paypal') {
            $this->handlePayPal($type, $data);
        }
    }

    private function handleStripe(?string $type, array $object): void
    {
        if (str_starts_with((string) $type, 'payment_intent')) {
            $paymentIntentId = $object['id'] ?? null;
            $payment = Payment::where('transaction_id', $paymentIntentId)->first();
            if ($payment) {
                $payment->update([
                    'status' => $object['status'] ?? $payment->status,
                    'raw_response' => json_encode($object),
                ]);
                if ($payment->order) {
                    $payment->order->update([
                        'status' => $object['status'] === 'succeeded' ? 'succeeded' : ($object['status'] === 'requires_payment_method' ? 'failed' : $object['status']),
                    ]);
                }
            }
        }

        if (in_array($type, ['customer.subscription.created', 'customer.subscription.updated', 'customer.subscription.deleted'])) {
            $subscription = Subscription::where('subscription_id', $object['id'] ?? null)->first();
            if ($subscription) {
                $subscription->update([
                    'status' => $object['status'] ?? $subscription->status,
                    'start_date' => $subscription->start_date ?? now(),
                    'end_date' => $type === 'customer.subscription.deleted' ? now() : $subscription->end_date,
                    'raw_response' => json_encode($object),
                ]);
            }
        }

        if ($type === 'charge.refunded') {
            $paymentIntentId = $object['payment_intent'] ?? null;
            $payment = Payment::where('transaction_id', $paymentIntentId)->first();
            if ($payment) {
                $refundId = $object['refunds']['data'][0]['id'] ?? null;
                Refund::create([
                    'payment_id' => $payment->id,
                    'refund_id' => $refundId,
                    'amount' => $object['amount_refunded'] ?? $payment->amount,
                    'status' => 'succeeded',
                    'raw_response' => json_encode($object),
                ]);
                $payment->update(['status' => 'refunded']);
                $payment->order?->update(['status' => 'refunded']);
            }
        }

        if ($type === 'checkout.session.completed') {
            $paymentIntentId = $object['payment_intent'] ?? null;
            $orderId = $object['metadata']['order_id'] ?? null;
            if ($paymentIntentId && $orderId) {
                $payment = Payment::where('transaction_id', $paymentIntentId)->first();
                $order = \App\Models\Order::find($orderId);
                if ($order) {
                    $order->update([
                        'status' => 'succeeded',
                        'stripe_payment_intent_id' => $paymentIntentId,
                    ]);
                }
                if ($payment) {
                    $payment->update(['status' => 'succeeded']);
                }
            }

            if (($object['mode'] ?? null) === 'subscription') {
                $subscriptionId = $object['subscription'] ?? null;
                $localId = $object['metadata']['local_subscription_id'] ?? null;
                if ($localId) {
                    $subscription = Subscription::find($localId);
                    if ($subscription) {
                        $subscription->update([
                            'subscription_id' => $subscriptionId,
                            'status' => 'active',
                            'start_date' => now(),
                        ]);
                    }
                }
            }
        }

        if (in_array($type, ['invoice.paid', 'invoice.payment_failed'])) {
            $subscriptionId = $object['subscription'] ?? null;
            $subscription = Subscription::where('subscription_id', $subscriptionId)->first();
            if ($subscription) {
                $subscription->update([
                    'status' => $type === 'invoice.paid' ? 'active' : 'past_due',
                    'raw_response' => json_encode($object),
                ]);
            }
        }
    }

    private function handlePayPal(?string $type, array $resource): void
    {
        if (in_array($type, ['PAYMENT.CAPTURE.COMPLETED', 'PAYMENT.CAPTURE.DENIED'])) {
            $payment = Payment::where('transaction_id', $resource['id'] ?? null)
                ->orWhere('transaction_id', $resource['supplementary_data']['related_ids']['order_id'] ?? null)
                ->first();
            if ($payment) {
                $payment->update([
                    'status' => $type === 'PAYMENT.CAPTURE.COMPLETED' ? 'succeeded' : 'failed',
                    'transaction_id' => $resource['id'] ?? $payment->transaction_id,
                    'raw_response' => json_encode($resource),
                ]);
            }
        }

        if ($type === 'BILLING.SUBSCRIPTION.CANCELLED') {
            $subscription = Subscription::where('subscription_id', $resource['id'] ?? null)->first();
            if ($subscription) {
                $subscription->update([
                    'status' => 'canceled',
                    'end_date' => now(),
                    'raw_response' => json_encode($resource),
                ]);
            }
        }
    }
}
