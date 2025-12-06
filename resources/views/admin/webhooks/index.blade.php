@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase">Webhook logs</p>
                <h1 class="text-2xl font-semibold">Event payloads</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300">Back</a>
            </div>
        </div>

        @if(session('status'))
            <div class="rounded-lg border border-emerald-400/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">{{ session('status') }}</div>
        @endif

        <div class="space-y-3">
            @foreach($logs as $log)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <p class="text-sm text-white">{{ strtoupper($log->gateway) }} • {{ $log->event_type }}</p>
                            <p class="text-xs text-slate-400">Event: {{ $log->event_id ?? '—' }} · {{ $log->received_at?->toDayDateTimeString() ?? $log->created_at->toDayDateTimeString() }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs rounded-full bg-white/10 px-3 py-1 text-slate-200">{{ $log->delivery_status ?? 'processed' }}</span>
                            <span class="text-xs text-slate-400">#{{ $log->id }}</span>
                        </div>
                    </div>
                    <div class="mb-3 flex flex-wrap items-center gap-3 text-xs text-slate-300">
                        @if($log->replayed_at)
                            <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-emerald-100">Replayed {{ $log->replayed_at->diffForHumans() }}</span>
                        @endif
                        @if($log->last_response_code)
                            <span class="rounded-full bg-white/10 px-3 py-1">Last response: {{ $log->last_response_code }}</span>
                        @endif
                        <form method="POST" action="{{ route('admin.webhooks.replay', $log) }}">
                            @csrf
                            <button class="rounded-lg border border-emerald-300/50 px-3 py-1 text-emerald-100 hover:bg-emerald-500/10 transition">Replay & reprocess</button>
                        </form>
                    </div>
                    <pre class="rounded-xl bg-slate-900/70 p-4 text-xs text-emerald-100 overflow-x-auto">{{ json_encode(json_decode($log->payload ?? '{}'), JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endforeach
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
@endsection
