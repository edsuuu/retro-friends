<?php

declare(strict_types=1);

use App\Enums\ThemeCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('category')->default(ThemeCategory::Couple->value)->index();
            $table->string('layout_key')->default('classic-photo')->index();
            $table->string('preview_image')->nullable();
            $table->json('tokens')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
