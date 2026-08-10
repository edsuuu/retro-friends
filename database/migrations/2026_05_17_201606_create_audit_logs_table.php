<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('event', 40)->index();

            // Preserva as constraints das tabelas fundidas: 'ip_blocked:<ip>' e
            // 'user_ip_seen:<user>:<ip>'. Nulo nos eventos append-only.
            $table->string('unique_key')->nullable()->unique();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip', 45)->nullable()->index();
            $table->string('user_agent', 1024)->nullable();
            $table->string('browser')->nullable();
            $table->string('platform')->nullable();
            $table->string('device')->nullable();
            $table->boolean('is_bot')->default(false);
            $table->string('country', 2)->nullable();
            $table->string('city')->nullable();

            $table->string('method', 10)->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('path', 500)->nullable();
            $table->string('route_name')->nullable();
            $table->string('referer', 2048)->nullable();
            $table->string('reason')->nullable()->index();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->string('session_id')->nullable();

            $table->json('headers')->nullable();
            $table->json('query')->nullable();
            $table->json('payload')->nullable();
            $table->json('cookies')->nullable();
            $table->json('server')->nullable();

            $table->unsignedInteger('login_count')->default(1);
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();

            $table->foreignId('blocked_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();

            $table->index(['event', 'created_at']);
            $table->index(['ip', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
