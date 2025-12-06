<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('webhook_logs', 'event_id')) {
                $table->string('event_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('webhook_logs', 'delivery_status')) {
                $table->string('delivery_status')->nullable()->after('event_type');
            }
            if (!Schema::hasColumn('webhook_logs', 'replayed_at')) {
                $table->timestamp('replayed_at')->nullable()->after('received_at');
            }
            if (!Schema::hasColumn('webhook_logs', 'last_response_code')) {
                $table->unsignedSmallInteger('last_response_code')->nullable()->after('replayed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            $table->dropColumn(['event_id', 'delivery_status', 'replayed_at', 'last_response_code']);
        });
    }
};
