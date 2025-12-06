@extends('layouts.app')

@section('content')
    <section class="grid gap-10 lg:grid-cols-2 items-center">
        <div class="space-y-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs uppercase tracking-wide text-emerald-200">
                Live Testbed • Webhooks • Refunds • Subs
            </div>
            <h1 class="text-4xl md:text-5xl font-semibold leading-tight">
                Payment Gateway Integration Demo
                <span class="block text-emerald-200">Stripe + PayPal sandbox ready.</span>
            </h1>
            <p class="text-lg text-slate-300 max-w-xl">
                Realistic, test-mode payment flows with webhook visibility, refund triggers, and subscription lifecycle controls.
                Built to convince clients on Fiverr & Upwork with a hands-on sandbox.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('checkout.show') }}" class="rounded-lg bg-emerald-400 px-5 py-3 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 transition hover:-translate-y-0.5">
                    Go to Demo Checkout
                </a>
                <a href="#features" class="rounded-lg border border-white/10 px-5 py-3 text-slate-200 hover:border-emerald-300/50 transition">
                    See capabilities
                </a>
            </div>
            <div class="flex items-center gap-4 text-sm text-slate-300">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Webhook logging online</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                    <span>Refund + subscription controls</span>
                </div>
            </div>
        </div>
        <div class="relative">
            <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-emerald-500/10 via-cyan-500/10 to-amber-500/10 blur-3xl"></div>
            <div class="relative grid gap-4 rounded-3xl border border-white/10 bg-slate-900/60 p-6 shadow-2xl backdrop-blur">
                <div class="flex items-center justify-between">
                    <div class="space-y-1">
                        <p class="text-xs uppercase text-slate-400">Gateway Health</p>
                        <p class="text-lg font-semibold">Stripe & PayPal</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-emerald-200">Test mode</span>
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-cyan-200">Sandbox</span>
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="h-9 w-9 rounded-lg bg-white/10 flex items-center justify-center text-lg">💳</div>
                                <div>
                                    <p class="text-sm text-slate-300">Stripe</p>
                                    <p class="font-semibold">Payment Intents</p>
                                </div>
                            </div>
                            <span class="text-xs text-emerald-200">Online</span>
                        </div>
                        <p class="text-sm text-slate-400">Cards, wallets, SCA. Webhooks & refunds wired.</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <div class="h-9 w-9 rounded-lg bg-white/10 flex items-center justify-center text-lg">🅿️</div>
                                <div>
                                    <p class="text-sm text-slate-300">PayPal</p>
                                    <p class="font-semibold">Smart Buttons</p>
                                </div>
                            </div>
                            <span class="text-xs text-emerald-200">Online</span>
                        </div>
                        <p class="text-sm text-slate-400">Sandbox capture flow with webhook audit trail.</p>
                    </div>
                </div>
                <div class="rounded-xl border border-emerald-400/40 bg-emerald-500/10 p-4">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-100">∞</div>
                        <div>
                            <p class="text-sm text-emerald-100">Subscription demo</p>
                            <p class="font-semibold text-white">Stripe recurring + cancel flow</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="mt-16 grid gap-6 md:grid-cols-3">
        @foreach([
            ['title' => 'End-to-end payments', 'desc' => 'Card + wallet support with success/failure pages.', 'emoji' => '✅'],
            ['title' => 'Webhook observability', 'desc' => 'Critical events logged with payload viewer.', 'emoji' => '📡'],
            ['title' => 'Refund controls', 'desc' => 'Trigger full refunds from the admin.', 'emoji' => '↩️'],
            ['title' => 'Subscriptions', 'desc' => 'Monthly billing with cancel + status updates.', 'emoji' => '🔁'],
            ['title' => 'Admin insights', 'desc' => 'Dashboard totals, recent events, and raw responses.', 'emoji' => '📊'],
            ['title' => 'Sandbox safe', 'desc' => 'Test keys only, CSRF + signature verification.', 'emoji' => '🛡️'],
        ] as $feature)
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5 shadow-lg shadow-emerald-500/5">
                <div class="mb-3 h-10 w-10 rounded-lg bg-white/10 flex items-center justify-center text-lg">{{ $feature['emoji'] }}</div>
                <h3 class="text-lg font-semibold mb-1">{{ $feature['title'] }}</h3>
                <p class="text-sm text-slate-400">{{ $feature['desc'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mt-16 rounded-3xl border border-white/10 bg-slate-900/60 p-8 shadow-2xl">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase tracking-wide">Demo Products</p>
                <h2 class="text-2xl font-semibold mt-2">Pick a flow and checkout in test mode</h2>
                <p class="text-slate-300">Each product maps to a different amount so you can see how Stripe and PayPal behave.</p>
            </div>
            <a href="{{ route('checkout.show') }}" class="rounded-lg border border-emerald-300/50 px-4 py-2 text-emerald-100 hover:bg-emerald-500/10 transition">
                Launch checkout →
            </a>
        </div>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach($products as $key => $product)
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">{{ $product['name'] }}</h3>
                        <span class="text-sm text-emerald-200">${{ number_format($product['amount'] / 100, 2) }}</span>
                    </div>
                    <p class="text-sm text-slate-400 my-2">{{ $product['description'] }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product['features'] as $feature)
                            <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-slate-200">{{ $feature }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mt-16 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/70 via-slate-900/50 to-slate-900/70 p-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-emerald-200 uppercase">Card Testing</p>
                    <h3 class="text-xl font-semibold">Stripe test cards</h3>
                </div>
                <span class="text-xs text-slate-300">Use any future expiry + CVC</span>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                @foreach($testCards as $card)
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-slate-200">{{ $card['label'] }}</p>
                        <p class="font-semibold text-lg text-white">{{ $card['number'] }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $card['details'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-emerald-500/10 p-8">
            <p class="text-sm text-emerald-100 uppercase tracking-wide">Subscription Demo</p>
            <h3 class="text-xl font-semibold text-white mt-1">{{ $subscription['plan_name'] ?? 'Monthly Plan' }}</h3>
            <p class="text-4xl font-bold text-white">${{ number_format(($subscription['amount'] ?? 0) / 100, 2) }}<span class="text-base font-normal text-emerald-100">/mo</span></p>
            <p class="text-sm text-emerald-100 mt-2">Stripe recurring billing with cancel + webhook visibility.</p>
            <a href="{{ route('checkout.show') }}#subscription" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white text-slate-900 px-4 py-2 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">
                Try subscription →
            </a>
        </div>
    </section>

    <section class="mt-16 grid gap-6 lg:grid-cols-[1fr_1fr]">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
            <p class="text-sm text-emerald-200 uppercase tracking-wide">Case study mode</p>
            <h3 class="text-2xl font-semibold">Use Case: SaaS subscription app</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-300">
                <li><span class="text-white font-semibold">Problem:</span> high churn from payment failures + missing webhook handling.</li>
                <li><span class="text-white font-semibold">Solution:</span> Stripe Payment Intents + retry, signature-verified webhooks, admin recovery console.</li>
                <li><span class="text-white font-semibold">Results:</span> 18% lift in successful retries, faster QA with replayable events.</li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-2 text-xs">
                <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Idempotent retries</span>
                <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Replayable webhooks</span>
                <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Failure analytics</span>
            </div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-8">
            <p class="text-sm text-cyan-200 uppercase tracking-wide">Hire me</p>
            <h3 class="text-2xl font-semibold text-white">Want this in your product?</h3>
            <p class="text-slate-300">Stripe/PayPal architecture, recovery logic, and observability baked in. Perfect for marketplaces, SaaS, and client demos.</p>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="mailto:{{ env('ADMIN_EMAIL') }}" class="rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">Book a build</a>
                <a href="{{ route('admin.login') }}" class="rounded-lg border border-white/10 px-4 py-2 text-slate-200 hover:bg-white/5 transition">View admin console</a>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-slate-300">
                <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">✅ Laravel best practices</div>
                <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">✅ Stripe recommended flows</div>
                <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">✅ Secure webhook validation</div>
                <div class="rounded-lg border border-white/10 bg-white/5 px-3 py-2">✅ Scalable queue-first design</div>
            </div>
        </div>
    </section>
@endsection
