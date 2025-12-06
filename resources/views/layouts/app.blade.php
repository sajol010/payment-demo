<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Payment Demo') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-100 via-white to-slate-100 text-slate-900 min-h-screen font-[Space_Grotesk] antialiased">
<div class="absolute inset-0 -z-10 overflow-hidden">
    <div class="absolute -left-24 -top-24 h-80 w-80 rounded-full bg-emerald-300/30 blur-3xl"></div>
    <div class="absolute right-0 top-10 h-96 w-96 rounded-full bg-cyan-300/25 blur-3xl"></div>
    <div class="absolute -bottom-20 left-10 h-96 w-96 rounded-full bg-amber-300/20 blur-3xl"></div>
</div>

<header class="sticky top-0 z-30 backdrop-blur bg-white/80 border-b border-slate-200/60">
    <div class="mx-auto max-w-6xl px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold text-slate-900">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-200">PG</span>
            <span>Payment Gateway Demo</span>
        </a>
        <nav class="flex items-center gap-6 text-sm text-slate-700">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition">Overview</a>
            <a href="{{ route('shop') }}" class="hover:text-emerald-600 transition">Ecommerce</a>
            <a href="{{ route('subscriptions.demo') }}" class="hover:text-emerald-600 transition">Subscriptions</a>
            <a href="{{ route('admin.login') }}" class="hover:text-emerald-600 transition">Admin</a>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-6xl px-6 py-10">
    @yield('content')
</main>

<footer class="border-t border-white/5 py-8 mt-10">
    <div class="mx-auto max-w-6xl px-6 flex items-center justify-between text-sm text-slate-400">
        <div>Stripe + PayPal sandbox demo · Secure by design</div>
        <div class="flex gap-3">
            <span class="text-emerald-200 font-semibold">Test mode only</span>
        </div>
    </div>
</footer>
@stack('scripts')
</body>
</html>
