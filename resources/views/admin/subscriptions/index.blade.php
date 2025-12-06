@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Subscriptions</p>
                <h1 class="text-2xl font-semibold">Recurring billing</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300">Back</a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-slate-300">
                <tr>
                    <th class="px-4 py-3 text-left">Plan</th>
                    <th class="px-4 py-3 text-left">Checkout</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Start</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                @foreach($subscriptions as $subscription)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3">{{ $subscription->plan_name }}</td>
                        <td class="px-4 py-3">{{ $subscription->checkout_type ?? 'payment_element' }}</td>
                        <td class="px-4 py-3">{{ $subscription->customer_email }}</td>
                        <td class="px-4 py-3"><span class="rounded-full bg-white/10 px-3 py-1 text-xs text-slate-200">{{ $subscription->status }}</span></td>
                        <td class="px-4 py-3">{{ $subscription->start_date?->format('M d, H:i') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription) }}" onsubmit="return confirm('Cancel subscription?');">
                                @csrf
                                <button class="rounded-lg border border-white/10 px-3 py-1 text-xs text-amber-100 hover:bg-white/5 transition">Cancel</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div>
            {{ $subscriptions->links() }}
        </div>
    </div>
@endsection
