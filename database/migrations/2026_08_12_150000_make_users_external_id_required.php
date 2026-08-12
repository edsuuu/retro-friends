<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A coluna nasceu nullable só para o backfill. Todo usuário recebe um id externo na
     * criação e a URL pública depende dele, então nulo aqui é estado inválido.
     */
    public function up(): void
    {
        User::query()->withTrashed()->whereNull('external_id')->each(
            fn (User $user) => $user->forceFill(['external_id' => User::freshExternalId()])->saveQuietly()
        );

        Schema::table('users', function (Blueprint $table): void {
            $table->string('external_id', 8)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('external_id', 8)->nullable()->change();
        });
    }
};
