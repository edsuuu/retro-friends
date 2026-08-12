<?php

declare(strict_types=1);

use App\Models\CoupleSite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Quem abre a URL agora é o próprio id do usuário, então o id externo de 8 letras não
     * tem mais leitor: os links já gravados são reescritos e a coluna sai.
     */
    public function up(): void
    {
        CoupleSite::query()->whereNotNull('public_url')->each(
            fn (CoupleSite $site) => $site->updateQuietly([
                'public_url' => CoupleSite::publicUrlFor($site->user_id, $site->slug),
            ])
        );

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['external_id']);
            $table->dropColumn('external_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('external_id', 8)->nullable()->unique()->after('id');
        });
    }
};
