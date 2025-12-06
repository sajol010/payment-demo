@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto text-center rounded-3xl border border-emerald-300/40 bg-emerald-500/10 p-10 shadow-2xl">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-400/30 text-2xl text-emerald-100">✓</div>
        <h1 class="text-3xl font-semibold text-white">Payment successful</h1>
        <p class="text-slate-200 mt-2">This test payment completed. Check the admin dashboard for logs, raw payloads, and refunds.</p>
        <div class="mt-6 flex items-center justify-center gap-4">
            <a href="{{ route('checkout.show') }}" class="rounded-lg bg-white px-4 py-2 text-slate-900 font-semibold shadow hover:-translate-y-0.5 transition">Run again</a>
            <a href="{{ route('admin.login') }}" class="rounded-lg border border-emerald-300/50 px-4 py-2 text-emerald-100 hover:bg-emerald-500/10 transition">Open Admin</a>
        </div>
    </div>
@endsection
