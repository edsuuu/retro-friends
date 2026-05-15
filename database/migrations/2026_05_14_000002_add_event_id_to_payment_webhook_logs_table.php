<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_webhook_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('payment_webhook_logs', 'event_id')) {
                $table->string('event_id')->nullable()->after('gateway')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_webhook_logs', function (Blueprint $table): void {
            if (Schema::hasColumn('payment_webhook_logs', 'event_id')) {
                $table->dropColumn('event_id');
            }
        });
    }
};
