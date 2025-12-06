@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Plans</p>
                <h1 class="text-2xl font-semibold">Manage subscription plans</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300">Back</a>
        </div>
        @if(session('status'))
            <div class="rounded-lg border border-emerald-400/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-amber-400/40 bg-amber-500/10 px-3 py-2 text-sm text-amber-100">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.plans.store') }}" class="rounded-2xl border border-white/10 bg-white/5 p-5 grid gap-3 md:grid-cols-6">
            @csrf
            <input type="text" name="key" placeholder="key" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white" required>
            <input type="text" name="name" placeholder="Name" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white" required>
            <input type="number" name="amount" placeholder="Amount (cents)" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white" required>
            <input type="text" name="currency" value="usd" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white">
            <input type="text" name="interval" value="Monthly" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white">
            <input type="text" name="stripe_price_id" placeholder="Stripe price id" class="rounded-lg border border-white/10 bg-slate-900/60 px-3 py-2 text-sm text-white" required>
            <div class="md:col-span-6">
                <button class="rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30">Add plan</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-slate-300">
                <tr>
                    <th class="px-4 py-3 text-left">Key</th>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Amount</th>
                    <th class="px-4 py-3 text-left">Price ID</th>
                    <th class="px-4 py-3 text-left">Active</th>
                    <th class="px-4 py-3 text-left"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                @foreach($plans as $plan)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3">{{ $plan->key }}</td>
                        <td class="px-4 py-3">{{ $plan->name }}</td>
                        <td class="px-4 py-3">${{ number_format($plan->amount / 100, 2) }} / {{ $plan->interval }}</td>
                        <td class="px-4 py-3 text-xs">{{ $plan->stripe_price_id }}</td>
                        <td class="px-4 py-3">{{ $plan->active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.plans.toggle', $plan) }}">
                                @csrf
                                <button class="text-sm text-emerald-200">Toggle</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div>{{ $plans->links() }}</div>
    </div>
@endsection
