<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Subscription;
use App\Models\WebhookLog;

class DashboardController extends Controller
{
    public function index()
    {
        $ordersCount = Order::count();
        $totalPayments = Payment::count();
        $totalAmount = Payment::where('status', 'succeeded')->sum('amount');
        $failedPayments = Payment::where('status', 'failed')->count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $refundsCount = Refund::count();
        $refundAmount = Refund::sum('amount');

        $gross = $totalAmount;
        $platformFee = (int) round($gross * 0.10);
        $net = max($gross - $platformFee - $refundAmount, 0);

        $latestPayments = Payment::latest()->take(6)->get();
        $latestSubscriptions = Subscription::latest()->take(4)->get();
        $latestWebhooks = WebhookLog::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'ordersCount',
            'totalPayments',
            'totalAmount',
            'failedPayments',
            'activeSubscriptions',
            'refundsCount',
            'gross',
            'platformFee',
            'net',
            'refundAmount',
            'latestPayments',
            'latestSubscriptions',
            'latestWebhooks'
        ));
    }
}
