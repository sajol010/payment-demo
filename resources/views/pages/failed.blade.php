@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto text-center rounded-3xl border border-amber-300/40 bg-amber-500/10 p-10 shadow-2xl">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-400/30 text-2xl text-amber-100">!</div>
        <h1 class="text-3xl font-semibold text-white">Payment failed</h1>
        <p class="text-slate-200 mt-2">The payment did not complete. Try a different test card or switch gateways.</p>
        <div class="mt-6 flex items-center justify-center gap-4">
            <a href="{{ route('checkout.show') }}" class="rounded-lg bg-white px-4 py-2 text-slate-900 font-semibold shadow hover:-translate-y-0.5 transition">Try again</a>
            <a href="{{ route('home') }}" class="rounded-lg border border-white/20 px-4 py-2 text-slate-200 hover:bg-white/5 transition">Back to overview</a>
        </div>
    </div>
@endsection
