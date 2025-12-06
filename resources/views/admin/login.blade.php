@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto rounded-3xl border border-white/10 bg-slate-900/70 p-8 shadow-2xl">
        <div class="mb-4">
            <p class="text-sm text-emerald-200 uppercase">Admin access</p>
            <h1 class="text-2xl font-semibold">Sign in</h1>
            <p class="text-slate-300 text-sm">Use the demo credentials from the README or env.</p>
        </div>
        @if($errors->any())
            <div class="mb-3 rounded-lg border border-amber-400/40 bg-amber-500/10 px-3 py-2 text-sm text-amber-100">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-3">
            @csrf
            <div>
                <label class="text-sm text-slate-200">Email</label>
                <input type="email" name="email" value="{{ old('email', env('ADMIN_EMAIL')) }}" class="w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
            </div>
            <div>
                <label class="text-sm text-slate-200">Password</label>
                <input type="password" name="password" class="w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
            </div>
            <button type="submit" class="w-full rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">
                Enter dashboard
            </button>
        </form>
    </div>
@endsection
