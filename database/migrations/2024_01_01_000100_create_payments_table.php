<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_id')->nullable()->index();
            $table->string('payment_method')->nullable();
            $table->unsignedInteger('amount');
            $table->string('currency', 10)->default('usd');
            $table->string('status')->default('pending');
            $table->string('checkout_type')->nullable();
            $table->string('product_key')->nullable();
            $table->string('customer_email')->nullable();
            $table->json('metadata')->nullable();
            $table->longText('raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
