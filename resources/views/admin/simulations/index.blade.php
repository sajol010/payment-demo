@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Scenarios</p>
                <h1 class="text-2xl font-semibold">Payment simulations</h1>
                <p class="text-slate-300 text-sm">Use these to demo failure recovery, double webhooks, 3DS, and refunds without hitting gateways.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300">Back</a>
        </div>

        @if(session('status'))
            <div class="rounded-lg border border-emerald-400/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-lg border border-amber-400/40 bg-amber-500/10 px-3 py-2 text-sm text-amber-100">{{ $errors->first() }}</div>
        @endif

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($scenarios as $key => $scenario)
                <form method="POST" action="{{ route('admin.simulations.run') }}" class="rounded-2xl border border-white/10 bg-white/5 p-5 flex flex-col gap-3">
                    @csrf
                    <input type="hidden" name="key" value="{{ $key }}">
                    <div>
                        <p class="text-sm font-semibold text-white">{{ $scenario['title'] }}</p>
                        <p class="text-xs text-slate-300">{{ $scenario['copy'] }}</p>
                    </div>
                    <button class="mt-auto rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">
                        Simulate
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@endsection
