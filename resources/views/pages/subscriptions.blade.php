@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-2">
            <p class="text-sm text-emerald-200 uppercase">Subscription demo</p>
            <h1 class="text-3xl font-semibold">Stripe recurring billing</h1>
            <p class="text-slate-300">Payment Element for in-app checkout, or Stripe Checkout Session for redirect flows.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="text-sm text-emerald-200">Plans</p>
                            <h3 class="text-xl font-semibold">Pick a price</h3>
                        </div>
                        <div class="text-xs text-slate-300">Monthly + yearly</div>
                    </div>
                    <div class="grid gap-3 md:grid-cols-2">
                        @foreach($plans as $plan)
                            <label class="rounded-xl border border-white/10 bg-slate-900/70 p-4 flex flex-col gap-2 cursor-pointer hover:border-emerald-300/50 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="plan" value="{{ $plan['key'] }}" data-price="{{ $plan['stripe_price_id'] }}" data-amount="{{ $plan['amount'] }}" data-currency="{{ $plan['currency'] }}" data-name="{{ $plan['name'] }}" @checked($loop->first) class="accent-emerald-400">
                                        <div>
                                            <p class="font-semibold">{{ $plan['name'] }}</p>
                                            <p class="text-xs text-slate-400">${{ number_format($plan['amount']/100,2) }} / {{ $plan['interval'] }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-slate-300">Stripe price: {{ $plan['stripe_price_id'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-emerald-300/40 bg-emerald-500/10 p-4">
                            <p class="text-sm text-white font-semibold">Payment Element</p>
                            <p class="text-xs text-emerald-100 mb-2">Stay in app, supports wallets + 3DS.</p>
                            <input id="sub-email" type="email" placeholder="subscriber@email.com" class="w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                            <div id="sub-payment-element" class="mt-3"></div>
                            <button id="start-sub-element" class="mt-3 w-full rounded-lg bg-white px-4 py-2 text-slate-900 font-semibold shadow hover:-translate-y-0.5 transition">Subscribe</button>
                            <div id="sub-message" class="text-sm text-emerald-100 mt-2"></div>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                            <p class="text-sm text-white font-semibold">Checkout Session</p>
                            <p class="text-xs text-slate-300 mb-2">Redirect flow managed by Stripe.</p>
                            <button id="start-checkout-session" class="w-full rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">Start checkout</button>
                            <p class="text-xs text-slate-400 mt-2">Great for MVP and low-code flows.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm text-emerald-200">Statuses</p>
                    <ul class="mt-2 text-sm text-slate-300 space-y-1">
                        <li>Active — paid and live.</li>
                        <li>Canceled — via admin cancel.</li>
                        <li>Past due — handled via invoice.payment_failed webhook.</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm text-emerald-200 mb-2">Stripe test cards</p>
                    <div class="space-y-2 text-sm text-slate-300">
                        @foreach($testCards as $card)
                            <div class="rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2">
                                <div class="font-semibold text-white">{{ $card['number'] }}</div>
                                <div class="text-xs text-slate-400">{{ $card['label'] }} — {{ $card['details'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                    <p class="text-sm text-cyan-200 mb-2">Webhook endpoints</p>
                    <p class="text-xs text-slate-300">Stripe: {{ route('webhooks.stripe') }}</p>
                    <p class="text-xs text-slate-300">Handles checkout.session.completed, invoice.paid/payment_failed, subscription events.</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://js.stripe.com/v3/"></script>
        <script>
            const stripeKey = @json($stripeKey);
            const stripe = Stripe(stripeKey ?? '');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let subElements, subPaymentElement, subClientSecret = null;

            function selectedPlan() {
                const radio = document.querySelector('input[name="plan"]:checked');
                return {
                    key: radio?.value,
                    price: radio?.dataset.price,
                    amount: Number(radio?.dataset.amount || 0),
                    currency: radio?.dataset.currency,
                    name: radio?.dataset.name,
                };
            }

            async function postJson(url, body) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf},
                    body: JSON.stringify(body),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Request failed');
                return data;
            }

            document.getElementById('start-sub-element').addEventListener('click', async () => {
                const msg = document.getElementById('sub-message');
                try {
                    const plan = selectedPlan();
                    const email = document.getElementById('sub-email').value;
                    const data = await postJson(@json(route('subscriptions.payment-element')), {
                        email,
                        price_id: plan.price,
                        plan_name: plan.name,
                        amount: plan.amount,
                        currency: plan.currency,
                    });
                    subClientSecret = data.clientSecret;
                    subElements = stripe.elements({clientSecret: subClientSecret, appearance: {theme: 'night'}});
                    subPaymentElement = subElements.create('payment');
                    subPaymentElement.mount('#sub-payment-element');
                    msg.textContent = 'Confirming...';
                    const {error} = await stripe.confirmPayment({
                        elements: subElements,
                        confirmParams: {
                            return_url: @json(route('checkout.success')),
                        }
                    });
                    if (error) {
                        msg.textContent = error.message;
                    } else {
                        msg.textContent = 'Subscription started, check admin.';
                    }
                } catch (err) {
                    msg.textContent = err.message;
                }
            });

            document.getElementById('start-checkout-session').addEventListener('click', async () => {
                const plan = selectedPlan();
                const msg = document.getElementById('sub-message');
                try {
                    const data = await postJson(@json(route('subscriptions.checkout-session')), {
                        price_id: plan.price,
                        plan_name: plan.name,
                        amount: plan.amount,
                        currency: plan.currency,
                    });
                    if (data.checkoutUrl) {
                        window.location = data.checkoutUrl;
                    }
                } catch (err) {
                    msg.textContent = err.message;
                }
            });
        </script>
    @endpush
@endsection
