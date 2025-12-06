## Payment Gateway Integration Demo

Live-style sandbox that demonstrates Stripe (Payment Intents + subscriptions) and PayPal (Smart Buttons) integrations, webhook logging, refunds, and an admin console for prospects on Fiverr/Upwork.

### What’s inside
- Stripe test-mode cards + wallets, Apple/Google Pay (where supported)
- PayPal Sandbox Smart Buttons with capture + refund
- Ecommerce checkout with Payment Element, Card Element, and Payment Link comparison
- Subscription demo (Stripe) via Payment Element or Checkout Session + cancel flow
- Webhook endpoints with stored payload viewer, dedupe, replay
- Admin dashboard with orders/payments/subscriptions/refund visibility

### Stack
- Laravel 12, Blade, Tailwind v4, Vite
- Stripe + PayPal REST APIs (no live keys), Laravel queue for webhook logging
- SQLite by default (swap to MySQL if preferred)

### Quick start
1) Install dependencies and build assets
```bash
composer install
npm install
npm run build
```
2) Copy env + keys
```bash
cp .env.example .env
php artisan key:generate
```
Populate keys:
```
STRIPE_SECRET=sk_test_xxx
STRIPE_PUBLISHABLE_KEY=pk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx
STRIPE_PRICE_ID=price_xxx        # Monthly plan price id
STRIPE_PRICE_ID_YEARLY=price_xxx # Yearly plan price id
STRIPE_PAYMENT_LINK_URL=https://buy.stripe.com/test_example

PAYPAL_CLIENT_ID=your-sandbox-id
PAYPAL_SECRET=your-sandbox-secret
PAYPAL_WEBHOOK_ID=your-webhook-id
PAYPAL_SANDBOX=true

ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password          # or set ADMIN_PASSWORD_HASH
```
3) Migrate database (includes sessions, jobs, payments, subscriptions, refunds, webhook logs)
```bash
php artisan migrate
```
4) Run the app + queue listener for webhook log jobs
```bash
php artisan serve
php artisan queue:listen
```
5) Visit `http://localhost:8000` → Ecommerce at `/shop`, Subscriptions at `/subscriptions/demo`, legacy mixed checkout at `/demo`, admin at `/admin/login`.

### Demo flows
- One-time payments: product → cart → checkout via Payment Element or Card Element. Payment Link CTA included.
- Subscription: Payment Element (in-app) or Checkout Session (redirect) for monthly/yearly prices; cancel via admin.
- Refunds: open a payment in Admin → “Issue refund” (Stripe refund or PayPal capture refund).
- Webhooks: Stripe (`/webhooks/stripe`) verifies signatures; PayPal (`/webhooks/paypal`) verifies against webhook id. Payloads recorded with dedupe + replay.
- Simulations: In Admin → “Simulations” to demo success, declines, insufficient funds, 3DS required, partial refund, and double webhook delivery (dedup visible).
- Webhook console: Replay payloads, see delivery status, and watch DB state updates live.
- Reports: Dashboard shows gross vs net after platform fee (10%) and refunds.

### Test data
- Stripe cards: `4242 4242 4242 4242` (approve), `4000 0027 6000 3184` (3DS), `4000 0000 0000 9995` (fail). Any future expiry/CVC.
- PayPal: use sandbox buyer accounts tied to your client id/secret.

### Admin defaults
- Email: `ADMIN_EMAIL` from `.env`
- Password: `ADMIN_PASSWORD` or `ADMIN_PASSWORD_HASH` (bcrypt). Session-protected via database driver.

### Notes
- Set your Stripe/PayPal webhook URLs to the routes printed on the checkout page.
- All secrets stay in `.env`; only test-mode keys intended.
- For MySQL, update `.env` and rerun migrations. Queue connection defaults to `database`.
