<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_email')->nullable();
            $table->unsignedInteger('amount');
            $table->string('currency', 10)->default('usd');
            $table->string('status')->default('pending');
            $table->string('checkout_type')->nullable();
            $table->string('stripe_payment_intent_id')->nullable()->index();
            $table->json('items')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
