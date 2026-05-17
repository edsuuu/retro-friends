<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('couple_sites', function (Blueprint $table): void {
            $table->dropForeign(['theme_id']);
            $table->dropColumn('theme_id');
        });

        Schema::dropIfExists('themes');
    }

    public function down(): void
    {
        Schema::create('themes', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('category')->default('couple')->index();
            $table->string('layout_key')->default('classic-photo')->index();
            $table->string('preview_image')->nullable();
            $table->json('tokens')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('couple_sites', function (Blueprint $table): void {
            $table->foreignId('theme_id')->nullable()->constrained('themes')->nullOnDelete();
        });
    }
};
