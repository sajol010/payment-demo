@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Order detail</p>
                <h1 class="text-2xl font-semibold">Order #{{ $order->id }} • ${{ number_format($order->amount / 100, 2) }}</h1>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-300">Back</a>
        </div>

        <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold mb-3">Summary</h2>
                <div class="grid grid-cols-2 gap-3 text-sm text-slate-200">
                    <div>
                        <p class="text-slate-400 text-xs">Checkout method</p>
                        <p class="font-semibold">{{ $order->checkout_type ?? 'payment_element' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Status</p>
                        <p class="font-semibold">{{ $order->status }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Payment Intent</p>
                        <p class="font-semibold">{{ $order->stripe_payment_intent_id ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Customer</p>
                        <p class="font-semibold">{{ $order->customer_email ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Created</p>
                        <p class="font-semibold">{{ $order->created_at->toDayDateTimeString() }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-semibold text-white mb-2">Items</p>
                    <div class="space-y-2 text-sm text-slate-300">
                        @foreach($order->items ?? [] as $item)
                            <div class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 flex items-center justify-between">
                                <span>{{ $item['name'] ?? $item['key'] }}</span>
                                <span>x{{ $item['qty'] }} • ${{ number_format(($item['amount'] ?? 0) / 100, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold mb-3">Payments</h2>
                <div class="space-y-2 text-sm text-slate-300">
                    @forelse($order->payments as $payment)
                        <div class="rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2">
                            <div class="flex items-center justify-between">
                                <span>{{ $payment->checkout_type ?? 'payment_element' }} • {{ $payment->status }}</span>
                                <a href="{{ route('admin.payments.show', $payment) }}" class="text-emerald-200 text-xs">Open</a>
                            </div>
                            <div class="text-xs text-slate-400">Intent: {{ $payment->transaction_id ?? '—' }}</div>
                        </div>
                    @empty
                        <p>No payments recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
