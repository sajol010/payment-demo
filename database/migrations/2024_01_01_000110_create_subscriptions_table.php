<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->string('subscription_id')->nullable()->index();
            $table->string('customer_id')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('status')->default('pending');
            $table->string('checkout_type')->nullable();
            $table->unsignedInteger('amount')->default(0);
            $table->string('currency', 10)->default('usd');
            $table->string('plan_name')->nullable();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->longText('raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
