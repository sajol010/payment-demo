@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm text-emerald-200 uppercase tracking-wide">Hands-on sandbox</p>
                <h1 class="text-3xl font-semibold">Checkout playground</h1>
                <p class="text-slate-300">Switch between Stripe and PayPal, trigger webhooks, and issue refunds from the admin.</p>
            </div>
            <div class="flex gap-2">
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-emerald-100">CSRF protected</span>
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-cyan-100">Test keys only</span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_0.8fr]">
            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="text-sm text-emerald-200">Select a demo product</p>
                            <h3 class="text-xl font-semibold">One-time payments</h3>
                        </div>
                        <div class="text-xs text-slate-300">Stripe Payment Intents + PayPal Smart Buttons</div>
                    </div>
                    <div class="grid gap-3 md:grid-cols-3">
                        @foreach($products as $key => $product)
                            <label class="block rounded-xl border border-white/10 bg-slate-900/70 p-4 cursor-pointer hover:border-emerald-300/60 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="product" value="{{ $key }}" @checked($loop->first) class="accent-emerald-400">
                                        <div>
                                            <p class="font-semibold">{{ $product['name'] }}</p>
                                            <p class="text-xs text-slate-400">${{ number_format($product['amount'] / 100, 2) }} / {{ strtoupper($product['currency']) }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs text-slate-300">{{ $product['description'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="text-sm text-slate-200">Stripe</p>
                                    <p class="text-xs text-slate-400">Card + Apple/Google Pay (if available)</p>
                                </div>
                                <span class="text-xs text-emerald-200">Payment Intent</span>
                            </div>
                            <input id="email" type="email" placeholder="customer@email.com" class="w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                            <div id="card-element" class="mt-3 rounded-lg border border-white/10 bg-slate-900/70 p-3"></div>
                            <button id="pay-stripe" class="mt-3 w-full rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold hover:-translate-y-0.5 transition shadow-lg shadow-emerald-500/30">Pay with Stripe</button>
                            <div id="stripe-message" class="mt-2 text-sm text-slate-300"></div>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="text-sm text-slate-200">PayPal</p>
                                    <p class="text-xs text-slate-400">Sandbox Smart Buttons</p>
                                </div>
                                <span class="text-xs text-cyan-200">Capture</span>
                            </div>
                            <input id="paypal-email" type="email" placeholder="paypal-test@email.com" class="w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                            <div id="paypal-buttons" class="mt-3"></div>
                            <div id="paypal-message" class="mt-2 text-sm text-slate-300"></div>
                        </div>
                    </div>
                </div>

                <div id="subscription" class="rounded-2xl border border-white/10 bg-emerald-500/5 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-emerald-200 uppercase tracking-wide">Subscription demo</p>
                            <h3 class="text-xl font-semibold">{{ $products['subscription-consult']['name'] ?? 'Monthly plan' }}</h3>
                            <p class="text-slate-300">Stripe recurring billing with cancel + webhook updates.</p>
                        </div>
                        <div class="text-3xl font-bold text-white">${{ number_format($products['subscription-consult']['amount'] / 100, 2) ?? '0.00' }}<span class="text-base font-normal text-emerald-100">/mo</span></div>
                    </div>
                    <div class="mt-4 grid gap-3 md:grid-cols-[1.2fr_1fr]">
                        <div class="space-y-2">
                            <input id="subscription-email" type="email" placeholder="subscriber@email.com" class="w-full rounded-lg border border-emerald-300/40 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                            <div id="subscription-card-element" class="rounded-lg border border-emerald-300/40 bg-slate-900/70 p-3"></div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <button id="start-subscription" class="rounded-lg bg-white text-slate-900 px-4 py-2 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">Start subscription</button>
                            <p id="subscription-message" class="text-sm text-emerald-100"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm text-emerald-200">Testing guide</p>
                    <ol class="mt-2 list-decimal list-inside space-y-2 text-sm text-slate-300">
                        <li>Select a product and payment method.</li>
                        <li>Use the Stripe test cards (any future expiry/CVC).</li>
                        <li>Open Admin → refund or monitor webhooks.</li>
                        <li>Try PayPal sandbox buttons to compare flows.</li>
                    </ol>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-5">
                    <p class="text-sm text-cyan-200 mb-2">Webhook endpoints</p>
                    <div class="text-xs text-slate-300 space-y-1">
                        <div><span class="text-white font-semibold">Stripe:</span> {{ route('webhooks.stripe') }}</div>
                        <div><span class="text-white font-semibold">PayPal:</span> {{ route('webhooks.paypal') }}</div>
                    </div>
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
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm text-emerald-200 mb-2">Need to prove refunds?</p>
                    <p class="text-sm text-slate-300">Complete a test payment then issue a refund from the admin dashboard.</p>
                    <a href="{{ route('admin.login') }}" class="mt-3 inline-flex items-center gap-2 rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">
                        Open Admin →
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://js.stripe.com/v3/"></script>
        <script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency=USD&intent=capture"></script>
        <script>
            const stripeKey = @json($stripeKey);
            const paypalClientId = @json($paypalClientId);
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const stripe = Stripe(stripeKey ?? '');
            const elements = stripe.elements({appearance: {theme: 'night'}});
            const cardElement = elements.create('card', {hidePostalCode: true});
            cardElement.mount('#card-element');

            const subElements = stripe.elements({appearance: {theme: 'night'}});
            const subscriptionCard = subElements.create('card', {hidePostalCode: true});
            subscriptionCard.mount('#subscription-card-element');

            function getSelectedProduct() {
                return document.querySelector('input[name="product"]:checked')?.value;
            }

            async function postJson(url = '', body = {}) {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(body),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Request failed');
                return data;
            }

            document.getElementById('pay-stripe').addEventListener('click', async () => {
                const message = document.getElementById('stripe-message');
                message.textContent = 'Creating Payment Intent...';
                try {
                    const product = getSelectedProduct();
                    const email = document.getElementById('email').value;
                    const intent = await postJson(@json(route('checkout.stripe-intent')), {product_key: product, email});
                    const result = await stripe.confirmCardPayment(intent.clientSecret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: {email},
                        }
                    });

                    if (result.error) {
                        message.textContent = result.error.message;
                        message.classList.add('text-amber-200');
                    } else if (result.paymentIntent && result.paymentIntent.status === 'succeeded') {
                        window.location = @json(route('checkout.success'));
                    } else {
                        message.textContent = 'Payment processing...';
                    }
                } catch (error) {
                    message.textContent = error.message;
                }
            });

            document.getElementById('start-subscription').addEventListener('click', async () => {
                const message = document.getElementById('subscription-message');
                message.textContent = 'Creating subscription...';
                try {
                    const email = document.getElementById('subscription-email').value;
                    const result = await postJson(@json(route('subscriptions.start')), {email});
                    const confirmation = await stripe.confirmCardPayment(result.clientSecret, {
                        payment_method: {
                            card: subscriptionCard,
                            billing_details: {email},
                        }
                    });

                    if (confirmation.error) {
                        message.textContent = confirmation.error.message;
                        message.classList.add('text-amber-200');
                        return;
                    }

                    await postJson(@json(route('subscriptions.mark-active')), {
                        subscription_id: result.subscriptionId,
                        status: confirmation.paymentIntent.status,
                    });

                    message.textContent = 'Subscription active! Check admin for status.';
                } catch (error) {
                    message.textContent = error.message;
                }
            });

            paypal.Buttons({
                style: {color: 'black', shape: 'pill'},
                createOrder: async () => {
                    const product = getSelectedProduct();
                    const email = document.getElementById('paypal-email').value;
                    const data = await postJson(@json(route('checkout.paypal-order')), {product_key: product, email});
                    window.__paymentId = data.paymentId;
                    return data.orderId;
                },
                onApprove: async (data) => {
                    const res = await postJson(@json(route('checkout.paypal-capture')), {
                        order_id: data.orderID,
                        payment_id: window.__paymentId,
                    });
                    window.location = res.redirect ?? @json(route('checkout.success'));
                },
                onError: (err) => {
                    const message = document.getElementById('paypal-message');
                    message.textContent = err.message || 'PayPal error';
                    message.classList.add('text-amber-200');
                }
            }).render('#paypal-buttons');
        </script>
    @endpush
@endsection
