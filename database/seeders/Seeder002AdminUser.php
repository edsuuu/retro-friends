<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class Seeder002AdminUser extends Seeder
{
    /**
     * Rodar o seeder de novo reescreve a senha de propósito: é assim que um ambiente que
     * ficou com a senha antiga volta ao padrão atual.
     */
    private const string PASSWORD = 'Retro@Adm#2026';

    public function run(): void
    {
        $admins = [
            ['email' => 'admin@admin.com', 'name' => 'Administrador'],
            ['email' => 'admin2@admin.com', 'name' => 'Administrador 2'],
        ];

        foreach ($admins as $data) {
            $admin = User::query()->updateOrCreate(['email' => $data['email']], [
                'name' => $data['name'],
                'password' => Hash::make(self::PASSWORD),
                'email_verified_at' => now(),
            ]);

            $admin->assignRole('Administrador');
        }
    }
}
