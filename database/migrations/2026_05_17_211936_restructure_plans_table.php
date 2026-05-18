<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table): void {
            $table->dropIndex(['type']);
            $table->dropColumn('type');

            $table->string('external_product_id')->nullable()->after('price_cents')->unique();
            $table->string('sync_status', 20)->default('pending')->after('external_product_id')->index();
            $table->text('sync_error')->nullable()->after('sync_status');
            $table->boolean('highlight')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table): void {
            $table->dropColumn(['external_product_id', 'sync_status', 'sync_error', 'highlight']);
            $table->string('type')->default('essential')->index();
        });
    }
};
