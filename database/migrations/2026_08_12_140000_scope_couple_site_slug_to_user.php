<?php

declare(strict_types=1);

use App\Models\CoupleSite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * O id externo do dono saiu do slug e foi para o começo da URL (/{externalId}/memorias/{slug}),
     * então o slug volta a ser limpo e só precisa ser único dentro do próprio usuário.
     */
    public function up(): void
    {
        Schema::table('couple_sites', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
        });

        $taken = [];

        CoupleSite::query()->with('user')->orderBy('id')->each(function (CoupleSite $site) use (&$taken): void {
            $slug = Str::after($site->slug, $site->user->external_id.'-');
            $slug = $slug !== '' ? $slug : 'memoria';

            $base = $slug;
            $count = 2;

            while (in_array($site->user_id.'|'.$slug, $taken, true)) {
                $slug = $base.'-'.$count;
                $count++;
            }

            $taken[] = $site->user_id.'|'.$slug;

            $site->update([
                'slug' => $slug,
                'public_url' => CoupleSite::publicUrlFor($site->user->external_id, $slug),
            ]);
        });

        Schema::table('couple_sites', function (Blueprint $table): void {
            $table->unique(['user_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::table('couple_sites', function (Blueprint $table): void {
            $table->dropUnique(['user_id', 'slug']);
            $table->unique('slug');
        });
    }
};
