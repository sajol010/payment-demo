@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Payment detail</p>
                <h1 class="text-2xl font-semibold">{{ ucfirst($payment->gateway) }} • ${{ number_format($payment->amount / 100, 2) }}</h1>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="text-sm text-slate-300">Back</a>
        </div>

        @if(session('status'))
            <div class="rounded-lg border border-emerald-400/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-amber-400/40 bg-amber-500/10 px-3 py-2 text-sm text-amber-100">{{ $errors->first() }}</div>
        @endif

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <h2 class="text-lg font-semibold mb-3">Lifecycle</h2>
            @php
                $timeline = [
                    ['label' => 'Initiated', 'done' => true, 'note' => 'Record created in DB'],
                    ['label' => 'Processing', 'done' => in_array($payment->status, ['processing', 'requires_action', 'succeeded', 'failed', 'refunded']), 'note' => 'Gateway intent/order created'],
                    ['label' => 'Succeeded', 'done' => in_array($payment->status, ['succeeded', 'refunded']), 'note' => 'Funds captured'],
                    ['label' => 'Failed', 'done' => $payment->status === 'failed', 'note' => 'Card/PayPal failure response'],
                    ['label' => 'Refunded', 'done' => $payment->status === 'refunded', 'note' => 'Full refund issued'],
                ];
            @endphp
            <div class="grid gap-3 md:grid-cols-5">
                @foreach($timeline as $item)
                    <div class="rounded-xl border border-white/10 {{ $item['done'] ? 'bg-emerald-500/10 border-emerald-300/40' : 'bg-slate-900/60' }} p-3">
                        <p class="text-sm font-semibold text-white">{{ $item['label'] }}</p>
                        <p class="text-xs text-slate-300">{{ $item['note'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-3 text-xs text-slate-300">
                Webhook path: {{ $payment->gateway === 'stripe' ? route('webhooks.stripe') : route('webhooks.paypal') }} — dedup + replay supported.
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold mb-3">Metadata</h2>
                <div class="grid grid-cols-2 gap-3 text-sm text-slate-200">
                    <div>
                        <p class="text-slate-400 text-xs">Transaction ID</p>
                        <p class="font-semibold">{{ $payment->transaction_id ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Status</p>
                        <p class="font-semibold">{{ $payment->status }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Checkout</p>
                        <p class="font-semibold">{{ $payment->checkout_type ?? 'payment_element' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Product</p>
                        <p class="font-semibold">{{ $payment->metadata['product'] ?? $payment->product_key }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Customer</p>
                        <p class="font-semibold">{{ $payment->customer_email ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs">Created</p>
                        <p class="font-semibold">{{ $payment->created_at->toDayDateTimeString() }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <h2 class="text-lg font-semibold mb-3">Refund</h2>
                <p class="text-sm text-slate-300">Trigger a full refund via the gateway API.</p>
                <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" class="mt-3 space-y-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">
                        Issue refund
                    </button>
                </form>
                @if($payment->refunds->count())
                    <div class="mt-3 text-xs text-slate-300">
                        <p class="font-semibold text-slate-200">Existing refunds</p>
                        @foreach($payment->refunds as $refund)
                            <div class="rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 mt-1">
                                <div>ID: {{ $refund->refund_id }}</div>
                                <div>Status: {{ $refund->status }} — ${{ number_format($refund->amount / 100, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <h2 class="text-lg font-semibold mb-3">Raw gateway response</h2>
            <pre class="rounded-xl bg-slate-900/70 p-4 text-xs text-emerald-100 overflow-x-auto">{{ json_encode(json_decode($payment->raw_response ?? '{}'), JSON_PRETTY_PRINT) }}</pre>
        </div>
    </div>
@endsection
