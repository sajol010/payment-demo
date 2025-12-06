<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\WebhookController as AdminWebhookController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ECommerceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SubscriptionFlowController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/shop', [ECommerceController::class, 'shop'])->name('shop');
Route::get('/demo', [CheckoutController::class, 'show'])->name('checkout.show');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/failed', [CheckoutController::class, 'failed'])->name('checkout.failed');

Route::post('/checkout/stripe-intent', [CheckoutController::class, 'createStripeIntent'])->name('checkout.stripe-intent');
Route::post('/checkout/paypal-order', [CheckoutController::class, 'createPayPalOrder'])->name('checkout.paypal-order');
Route::post('/checkout/paypal-capture', [CheckoutController::class, 'capturePayPalOrder'])->name('checkout.paypal-capture');
Route::post('/orders/intent', [ECommerceController::class, 'createIntent'])->name('orders.intent');
Route::post('/orders/paypal-order', [ECommerceController::class, 'createPayPalOrder'])->name('orders.paypal-order');
Route::post('/orders/paypal-capture', [ECommerceController::class, 'capturePayPalOrder'])->name('orders.paypal-capture');

Route::post('/subscriptions/start', [SubscriptionController::class, 'start'])->name('subscriptions.start');
Route::post('/subscriptions/mark-active', [SubscriptionController::class, 'markActive'])->name('subscriptions.mark-active');
Route::post('/subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');

Route::get('/subscriptions/demo', [SubscriptionFlowController::class, 'index'])->name('subscriptions.demo');
Route::post('/subscriptions/payment-element', [SubscriptionFlowController::class, 'startWithPaymentElement'])->name('subscriptions.payment-element');
Route::post('/subscriptions/checkout-session', [SubscriptionFlowController::class, 'createCheckoutSession'])->name('subscriptions.checkout-session');

Route::post('/webhooks/stripe', [WebhookController::class, 'stripe'])->name('webhooks.stripe');
Route::post('/webhooks/paypal', [WebhookController::class, 'paypal'])->name('webhooks.paypal');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('admin.payments.show');
        Route::post('/payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('admin.payments.refund');

        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');

        Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('admin.subscriptions.index');
        Route::post('/subscriptions/{subscription}/cancel', [AdminSubscriptionController::class, 'cancel'])->name('admin.subscriptions.cancel');

        Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::post('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.products.toggle');

        Route::get('/plans', [PlanController::class, 'index'])->name('admin.plans.index');
        Route::post('/plans', [PlanController::class, 'store'])->name('admin.plans.store');
        Route::post('/plans/{plan}/toggle', [PlanController::class, 'toggle'])->name('admin.plans.toggle');

        Route::get('/webhooks', [AdminWebhookController::class, 'index'])->name('admin.webhooks.index');
        Route::post('/webhooks/{webhookLog}/replay', [AdminWebhookController::class, 'replay'])->name('admin.webhooks.replay');

        Route::get('/simulations', [\App\Http\Controllers\Admin\SimulationController::class, 'index'])->name('admin.simulations.index');
        Route::post('/simulations/run', [\App\Http\Controllers\Admin\SimulationController::class, 'run'])->name('admin.simulations.run');
    });
});
