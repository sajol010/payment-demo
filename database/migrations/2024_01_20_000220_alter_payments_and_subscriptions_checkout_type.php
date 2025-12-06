<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('payments', 'subscription_id')) {
                $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('payments', 'checkout_type')) {
                $table->string('checkout_type')->nullable();
            }
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('subscriptions', 'checkout_type')) {
                $table->string('checkout_type')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['order_id', 'subscription_id', 'checkout_type']);
        });
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['checkout_type']);
        });
    }
};
