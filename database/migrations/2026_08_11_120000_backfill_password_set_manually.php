<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Até agora a flag só era marcada na troca de senha, então quem se cadastrou pelo
     * formulário ficou como "conta sem senha própria" e trocava a senha sem informar a
     * atual. Quem nunca teve google_id só pode ter entrado por e-mail e senha.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('google_id')
            ->update(['password_set_manually' => true]);
    }

    public function down(): void
    {
        // Sem volta: o estado anterior era o próprio bug.
    }
};
