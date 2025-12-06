@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Control center</p>
                <h1 class="text-3xl font-semibold">Payment telemetry</h1>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="rounded-lg border border-white/10 px-3 py-2 text-sm text-slate-200 hover:bg-white/5 transition">Log out</button>
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-5">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Orders</p>
                <p class="text-2xl font-semibold">{{ $ordersCount }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Total payments</p>
                <p class="text-2xl font-semibold">{{ $totalPayments }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Captured amount</p>
                <p class="text-2xl font-semibold">${{ number_format($totalAmount / 100, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Failed</p>
                <p class="text-2xl font-semibold">{{ $failedPayments }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Active subs</p>
                <p class="text-2xl font-semibold">{{ $activeSubscriptions }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Refunds</p>
                <p class="text-2xl font-semibold">{{ $refundsCount }}</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Gross (succeeded)</p>
                <p class="text-2xl font-semibold">${{ number_format($gross / 100, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Platform fee (10%)</p>
                <p class="text-2xl font-semibold">${{ number_format($platformFee / 100, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-slate-400">Refund impact</p>
                <p class="text-2xl font-semibold">${{ number_format($refundAmount / 100, 2) }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-400/40 bg-emerald-500/10 p-4">
                <p class="text-xs text-emerald-100">Net after fees/refunds</p>
                <p class="text-2xl font-semibold text-white">${{ number_format($net / 100, 2) }}</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold">Recent payments</h2>
                    <a href="{{ route('admin.payments.index') }}" class="text-sm text-emerald-200">View all</a>
                </div>
                <div class="space-y-2">
                    @forelse($latestPayments as $payment)
                        <div class="rounded-xl border border-white/10 bg-slate-900/60 p-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ ucfirst($payment->gateway) }} • ${{ number_format($payment->amount / 100, 2) }}</p>
                                <p class="text-xs text-slate-400">{{ $payment->customer_email ?? 'anon' }} — {{ $payment->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs rounded-full px-3 py-1 bg-white/10 text-slate-200">{{ $payment->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-300">No payments yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold">Subscriptions</h2>
                    <a href="{{ route('admin.subscriptions.index') }}" class="text-sm text-emerald-200">Manage</a>
                </div>
                <div class="space-y-2">
                    @forelse($latestSubscriptions as $subscription)
                        <div class="rounded-xl border border-white/10 bg-slate-900/60 p-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $subscription->plan_name }} • {{ $subscription->customer_email }}</p>
                                <p class="text-xs text-slate-400">{{ $subscription->subscription_id }}</p>
                            </div>
                            <span class="text-xs rounded-full px-3 py-1 bg-white/10 text-slate-200">{{ $subscription->status }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-300">No subscriptions yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold">Latest webhook events</h2>
                <a href="{{ route('admin.webhooks.index') }}" class="text-sm text-emerald-200">Logs</a>
            </div>
            <div class="space-y-2">
                @forelse($latestWebhooks as $log)
                    <div class="rounded-xl border border-white/10 bg-slate-900/60 p-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-white">{{ strtoupper($log->gateway) }} • {{ $log->event_type }}</p>
                            <p class="text-xs text-slate-400">{{ $log->received_at?->diffForHumans() ?? $log->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="text-xs text-slate-300">#{{ $log->id }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-300">No webhook payloads yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Simulations & recovery</p>
                <p class="text-slate-300 text-sm">Showcase 3DS, declines, partial refunds, duplicate webhook handling, and recovery flows.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.simulations.index') }}" class="rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">Open simulations</a>
                <a href="{{ route('admin.webhooks.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5 transition">Webhook console</a>
                <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5 transition">Products</a>
                <a href="{{ route('admin.plans.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5 transition">Plans</a>
            </div>
        </div>
    </div>
@endsection
