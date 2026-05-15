<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_webhook_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('gateway')->index();
            $table->string('event_type')->nullable()->index();
            $table->string('external_payment_id')->nullable()->index();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->nullable()->index();
            $table->json('payload');
            $table->json('headers')->nullable();
            $table->boolean('processed')->default(false)->index();
            $table->text('error_message')->nullable();
            $table->timestamp('received_at')->index();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_webhook_logs');
    }
};
