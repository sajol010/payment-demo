<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\PayPalGateway;
use App\Services\StripeGateway;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::latest()->paginate(20);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    public function refund(Payment $payment, StripeGateway $stripe, PayPalGateway $paypal)
    {
        if ($payment->status === 'refunded') {
            return back()->with('status', 'Already refunded');
        }

        try {
            if ($payment->gateway === 'stripe') {
                $response = $stripe->refundPayment($payment->transaction_id, $payment->amount);
            } else {
                $response = $paypal->refundCapture($payment->transaction_id, $payment->amount, $payment->currency);
            }

            Refund::create([
                'payment_id' => $payment->id,
                'refund_id' => $response['id'] ?? null,
                'amount' => $payment->amount,
                'status' => 'succeeded',
                'raw_response' => json_encode($response),
            ]);

            $payment->update(['status' => 'refunded']);

            return back()->with('status', 'Refund triggered.');
        } catch (\Throwable $e) {
            return back()->withErrors(['refund' => 'Refund failed: ' . $e->getMessage()]);
        }
    }
}
