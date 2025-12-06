<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\WebhookLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SimulationController extends Controller
{
    public function index()
    {
        $scenarios = $this->scenarios();

        return view('admin.simulations.index', compact('scenarios'));
    }

    public function run(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string',
        ]);

        $scenarios = $this->scenarios();
        $scenario = $scenarios[$data['key']] ?? null;

        if (!$scenario) {
            return back()->withErrors(['key' => 'Unknown scenario']);
        }

        $result = $scenario['handler']();

        return back()->with('status', $scenario['title'] . ' simulated')->with('payload', $result);
    }

    private function scenarios(): array
    {
        return [
            'success' => [
                'title' => 'Successful payment',
                'copy' => 'Creates a succeeded Stripe-like payment with webhook log.',
                'handler' => function () {
                    $payment = Payment::create([
                        'gateway' => 'stripe',
                        'transaction_id' => 'pi_' . Str::random(12),
                        'payment_method' => 'card',
                        'amount' => 4200,
                        'currency' => 'usd',
                        'status' => 'succeeded',
                        'product_key' => 'site-audit',
                        'customer_email' => 'buyer@example.com',
                        'metadata' => ['scenario' => 'success'],
                        'raw_response' => json_encode(['status' => 'succeeded']),
                    ]);

                    WebhookLog::create([
                        'gateway' => 'stripe',
                        'event_type' => 'payment_intent.succeeded',
                        'event_id' => 'evt_' . Str::random(8),
                        'payload' => json_encode(['data' => ['object' => ['id' => $payment->transaction_id, 'status' => 'succeeded']]]),
                        'delivery_status' => 'simulated',
                        'received_at' => now(),
                        'last_response_code' => 200,
                    ]);

                    return ['payment_id' => $payment->id];
                },
            ],
            'insufficient' => [
                'title' => 'Insufficient funds',
                'copy' => 'Marks a payment as failed with insufficient_funds reason.',
                'handler' => function () {
                    $payment = Payment::create([
                        'gateway' => 'stripe',
                        'transaction_id' => 'pi_' . Str::random(12),
                        'payment_method' => 'card',
                        'amount' => 3200,
                        'currency' => 'usd',
                        'status' => 'failed',
                        'product_key' => 'priority-support',
                        'customer_email' => 'fail@example.com',
                        'metadata' => ['scenario' => 'insufficient_funds', 'failure_code' => 'insufficient_funds'],
                        'raw_response' => json_encode(['error' => 'insufficient_funds']),
                    ]);

                    return ['payment_id' => $payment->id];
                },
            ],
            'declined' => [
                'title' => 'Card declined',
                'copy' => 'Creates a failed payment with decline_reason=do_not_honor.',
                'handler' => function () {
                    $payment = Payment::create([
                        'gateway' => 'stripe',
                        'transaction_id' => 'pi_' . Str::random(12),
                        'payment_method' => 'card',
                        'amount' => 2700,
                        'currency' => 'usd',
                        'status' => 'failed',
                        'product_key' => 'site-audit',
                        'customer_email' => 'decline@example.com',
                        'metadata' => ['scenario' => 'card_declined', 'failure_code' => 'do_not_honor'],
                        'raw_response' => json_encode(['error' => 'card_declined']),
                    ]);

                    return ['payment_id' => $payment->id];
                },
            ],
            '3ds' => [
                'title' => '3D Secure required',
                'copy' => 'Sets status requires_action to show SCA recovery.',
                'handler' => function () {
                    $payment = Payment::create([
                        'gateway' => 'stripe',
                        'transaction_id' => 'pi_' . Str::random(12),
                        'payment_method' => 'card',
                        'amount' => 1800,
                        'currency' => 'usd',
                        'status' => 'requires_action',
                        'product_key' => 'site-audit',
                        'customer_email' => '3ds@example.com',
                        'metadata' => ['scenario' => '3ds_required'],
                        'raw_response' => json_encode(['status' => 'requires_action']),
                    ]);

                    return ['payment_id' => $payment->id];
                },
            ],
            'partial-refund' => [
                'title' => 'Partial refund',
                'copy' => 'Creates succeeded payment plus 50% refund record.',
                'handler' => function () {
                    $payment = Payment::create([
                        'gateway' => 'stripe',
                        'transaction_id' => 'pi_' . Str::random(12),
                        'payment_method' => 'card',
                        'amount' => 6000,
                        'currency' => 'usd',
                        'status' => 'succeeded',
                        'product_key' => 'priority-support',
                        'customer_email' => 'partial@example.com',
                        'metadata' => ['scenario' => 'partial_refund'],
                        'raw_response' => json_encode(['status' => 'succeeded']),
                    ]);

                    Refund::create([
                        'payment_id' => $payment->id,
                        'refund_id' => 're_' . Str::random(10),
                        'amount' => 3000,
                        'status' => 'succeeded',
                        'raw_response' => json_encode(['amount' => 3000]),
                    ]);

                    $payment->update(['status' => 'refunded']);

                    return ['payment_id' => $payment->id, 'refund' => '50%'];
                },
            ],
            'double-webhook' => [
                'title' => 'Double webhook delivery',
                'copy' => 'Sends two logs with same event_id to show deduping.',
                'handler' => function () {
                    $eventId = 'evt_dup_' . Str::random(6);
                    WebhookLog::create([
                        'gateway' => 'stripe',
                        'event_type' => 'payment_intent.succeeded',
                        'event_id' => $eventId,
                        'payload' => json_encode(['id' => $eventId]),
                        'delivery_status' => 'received',
                        'received_at' => now(),
                    ]);
                    WebhookLog::create([
                        'gateway' => 'stripe',
                        'event_type' => 'payment_intent.succeeded',
                        'event_id' => $eventId,
                        'payload' => json_encode(['id' => $eventId]),
                        'delivery_status' => 'duplicate',
                        'received_at' => now(),
                    ]);

                    return ['event_id' => $eventId];
                },
            ],
        ];
    }
}
