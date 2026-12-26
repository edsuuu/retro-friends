<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class Seeder002AdminUser extends Seeder
{
    /**
     * Com senha no ambiente, rodar de novo a regrava. Sem ela, quem já existe fica com a
     * senha que tem e quem falta nasce com uma aleatória, que ninguém conhece.
     */
    public function run(): void
    {
        $password = config('app.admin_seed_password');
        $password = is_string($password) && $password !== '' ? $password : null;

        $admins = [
            ['email' => 'admin@admin.com', 'name' => 'Administrador'],
            ['email' => 'admin2@admin.com', 'name' => 'Administrador 2'],
        ];

        foreach ($admins as $data) {
            $admin = User::query()->firstOrNew(['email' => $data['email']]);

            $admin->fill(['name' => $data['name'], 'email_verified_at' => now()]);

            if (! is_null($password) || ! $admin->exists) {
                $admin->fill(['password' => $password ?? Str::random(40)]);
            }

            $admin->save();
            $admin->assignRole('Administrador');
        }
    }
}
