<?php

declare(strict_types=1);

use App\Enums\CoupleSiteStatus;
use App\Enums\CoupleSiteType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couple_sites', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('theme_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->default(CoupleSiteType::Couple->value)->index();
            $table->string('title');
            $table->json('people_names')->nullable();
            $table->date('main_date')->nullable();
            $table->text('message')->nullable();
            $table->string('slug')->unique();
            $table->string('status')->default(CoupleSiteStatus::Draft->value)->index();
            $table->string('public_url')->nullable();
            $table->string('music_url')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couple_sites');
    }
};
