@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Payments</p>
                <h1 class="text-2xl font-semibold">All captured attempts</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300">Back to dashboard</a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-slate-300">
                <tr>
                    <th class="px-4 py-3 text-left">Gateway</th>
                    <th class="px-4 py-3 text-left">Checkout</th>
                    <th class="px-4 py-3 text-left">Amount</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                @foreach($payments as $payment)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3">{{ ucfirst($payment->gateway) }}</td>
                        <td class="px-4 py-3">{{ $payment->checkout_type ?? 'payment_element' }}</td>
                        <td class="px-4 py-3">${{ number_format($payment->amount / 100, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-slate-200">{{ $payment->status }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $payment->customer_email ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $payment->created_at->format('M d, H:i') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="text-emerald-200">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div>
            {{ $payments->links() }}
        </div>
    </div>
@endsection
