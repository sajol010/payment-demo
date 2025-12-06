@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-2">
            <p class="text-sm text-emerald-200 uppercase">Ecommerce demo</p>
            <h1 class="text-3xl font-semibold">Cart → Checkout → Stripe</h1>
            <p class="text-slate-300">Compare Payment Element (recommended), Card Element (fully custom), and Payment Links (fastest). All test-mode.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="text-sm text-emerald-200">Products</p>
                            <h3 class="text-xl font-semibold">Add to cart</h3>
                        </div>
                        <div class="text-xs text-slate-300">Real cart totals → PaymentIntent metadata</div>
                    </div>
                    <div class="grid gap-3 md:grid-cols-3">
                        @foreach($products as $key => $product)
                            <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold">{{ $product['name'] }}</p>
                                    <span class="text-sm text-emerald-200">${{ number_format($product['amount'] / 100, 2) }}</span>
                                </div>
                                <p class="text-xs text-slate-400">{{ $product['description'] }}</p>
                                <button class="mt-auto rounded-lg bg-emerald-400 px-3 py-2 text-slate-950 text-sm font-semibold add-to-cart" data-key="{{ $key }}">
                                    Add to cart
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <p class="text-sm text-emerald-200">Cart</p>
                            <h3 class="text-xl font-semibold">Ready to pay</h3>
                        </div>
                        <div class="flex gap-2 text-xs">
                            <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Payment Element</span>
                            <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Card Element</span>
                            <span class="rounded-full bg-white/10 px-3 py-1 text-slate-200">Payment Link / PayPal</span>
                        </div>
                    </div>
                    <div id="cart-list" class="space-y-2 text-sm text-slate-300"></div>
                    <div class="mt-3 flex items-center justify-between text-sm text-white">
                        <span>Total</span>
                        <span id="cart-total">$0.00</span>
                    </div>
                    <div class="mt-4 grid gap-3 md:grid-cols-3">
                        <label class="flex items-center gap-2 text-sm text-slate-200">
                            <input type="radio" name="checkout_type" value="payment_element" checked class="accent-emerald-400">
                            Payment Element
                        </label>
                        <label class="flex items-center gap-2 text-sm text-slate-200">
                            <input type="radio" name="checkout_type" value="card_element" class="accent-emerald-400">
                            Card Element
                        </label>
                        <label class="flex items-center gap-2 text-sm text-slate-200">
                            <input type="radio" name="checkout_type" value="payment_link" class="accent-emerald-400">
                            Payment Link
                        </label>
                    </div>
                    <input id="buyer-email" type="email" placeholder="customer@email.com" class="mt-3 w-full rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 text-sm text-white placeholder:text-slate-500">
                    <div class="mt-4 flex flex-wrap gap-3">
                        <button id="create-intent" class="rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition">Generate intent</button>
                        <button id="open-payment-link" class="rounded-lg border border-white/10 px-4 py-2 text-slate-200 hover:bg-white/5 transition">Use Payment Link</button>
                        <div id="paypal-buttons" class="w-full"></div>
                        <div id="cart-message" class="text-sm text-amber-200"></div>
                    </div>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                            <p class="text-sm text-slate-200 mb-2">Payment Element (multi-method)</p>
                            <div id="payment-element"></div>
                            <button id="confirm-payment-element" class="mt-3 w-full rounded-lg bg-white px-4 py-2 text-slate-900 font-semibold shadow hover:-translate-y-0.5 transition">Confirm</button>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-4">
                            <p class="text-sm text-slate-200 mb-2">Card Element (custom UI)</p>
                            <div id="card-element"></div>
                            <button id="confirm-card-element" class="mt-3 w-full rounded-lg bg-emerald-400 px-4 py-2 text-slate-950 font-semibold shadow hover:-translate-y-0.5 transition">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm text-emerald-200">Why these modes?</p>
                    <ul class="mt-2 list-disc list-inside text-sm text-slate-300 space-y-1">
                        <li>Payment Element: fastest + supports wallets/3DS.</li>
                        <li>Card Element: full UI control + explicit error handling.</li>
                        <li>Payment Links: no-code handoff, great for MVP/sales.</li>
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
                    <p class="text-xs text-slate-300">Dedup + replay ready</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://js.stripe.com/v3/"></script>
        <script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId ?? config('services.paypal.client_id') }}&currency=USD&intent=capture"></script>
        <script>
            const stripeKey = @json($stripeKey);
            const stripe = Stripe(stripeKey ?? '');
            let paymentElement, cardElement, paymentElements, cardElements, currentClientSecret = null;
            const cart = {};
            const products = @json($products);
            const paymentLink = @json($paymentLink);
            const paypalClientId = @json($paypalClientId ?? config('services.paypal.client_id'));
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function renderCart() {
                const list = document.getElementById('cart-list');
                list.innerHTML = '';
                let total = 0;
                Object.entries(cart).forEach(([key, qty]) => {
                    const product = products[key];
                    if (!product) return;
                    const item = document.createElement('div');
                    item.className = 'rounded-lg border border-white/10 bg-slate-900/70 px-3 py-2 flex items-center justify-between';
                    item.innerHTML = `<span>${product.name}</span><div class="flex items-center gap-2"><span>x${qty}</span><button data-key="${key}" class="remove text-xs text-amber-200">Remove</button></div>`;
                    list.appendChild(item);
                    total += product.amount * qty;
                });
                document.getElementById('cart-total').textContent = `$${(total / 100).toFixed(2)}`;
            }

            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.key;
                    cart[key] = (cart[key] || 0) + 1;
                    renderCart();
                });
            });

            document.getElementById('cart-list').addEventListener('click', (e) => {
                if (e.target.classList.contains('remove')) {
                    const key = e.target.dataset.key;
                    delete cart[key];
                    renderCart();
                }
            });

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

            function setupElements(clientSecret) {
                paymentElements = stripe.elements({clientSecret, appearance: {theme: 'night'}});
                paymentElement = paymentElements.create('payment');
                paymentElement.mount('#payment-element');

                cardElements = stripe.elements({appearance: {theme: 'night'}});
                cardElement = cardElements.create('card', {hidePostalCode: true});
                cardElement.mount('#card-element');
            }

            document.getElementById('create-intent').addEventListener('click', async () => {
                const message = document.getElementById('cart-message');
                try {
                    const items = Object.entries(cart).map(([key, qty]) => ({key, qty}));
                    if (!items.length) throw new Error('Add at least one product.');
                    const checkoutType = document.querySelector('input[name="checkout_type"]:checked').value;
                    if (checkoutType === 'payment_link') {
                        message.textContent = 'Payment Link selected — click "Use Payment Link".';
                        return;
                    }
                    const email = document.getElementById('buyer-email').value;
                    const data = await postJson(@json(route('orders.intent')), {items, checkout_type: checkoutType, email});
                    currentClientSecret = data.clientSecret;
                    setupElements(data.clientSecret);
                    message.textContent = 'Intent ready. Confirm below.';
                } catch (err) {
                    message.textContent = err.message;
                }
            });

            document.getElementById('confirm-payment-element').addEventListener('click', async () => {
                if (!paymentElement || !currentClientSecret) return;
                const message = document.getElementById('cart-message');
                const email = document.getElementById('buyer-email').value;
                message.textContent = 'Confirming...';
                const {error} = await stripe.confirmPayment({
                    elements: paymentElements,
                    confirmParams: {
                        return_url: @json(route('checkout.success')),
                        receipt_email: email || undefined,
                    }
                });
                if (error) message.textContent = error.message;
            });

            document.getElementById('confirm-card-element').addEventListener('click', async () => {
                if (!cardElement || !currentClientSecret) return;
                const message = document.getElementById('cart-message');
                const email = document.getElementById('buyer-email').value;
                message.textContent = 'Confirming...';
                const result = await stripe.confirmCardPayment(currentClientSecret, {
                    payment_method: {
                        card: cardElement,
                        billing_details: {email}
                    }
                });
                if (result.error) {
                    message.textContent = result.error.message;
                } else if (result.paymentIntent?.status === 'succeeded') {
                    window.location = @json(route('checkout.success'));
                }
            });

            document.getElementById('open-payment-link').addEventListener('click', () => {
                if (!paymentLink) {
                    alert('Set STRIPE_PAYMENT_LINK_URL in .env');
                    return;
                }
                window.open(paymentLink, '_blank');
            });

            if (paypalClientId) {
                paypal.Buttons({
                    style: {color: 'silver', shape: 'pill'},
                    createOrder: async () => {
                        const items = Object.entries(cart).map(([key, qty]) => ({key, qty}));
                        if (!items.length) {
                            alert('Add items first');
                            return;
                        }
                        const email = document.getElementById('buyer-email').value;
                        const data = await postJson(@json(route('orders.paypal-order')), {items, email});
                        window.__paypalPaymentId = data.paymentId;
                        return data.orderId;
                    },
                    onApprove: async (data) => {
                        await postJson(@json(route('orders.paypal-capture')), {order_id: data.orderID, payment_id: window.__paypalPaymentId});
                        window.location = @json(route('checkout.success'));
                    },
                    onError: (err) => {
                        const message = document.getElementById('cart-message');
                        message.textContent = err.message || 'PayPal error';
                    }
                }).render('#paypal-buttons');
            }

            renderCart();
        </script>
    @endpush
@endsection
