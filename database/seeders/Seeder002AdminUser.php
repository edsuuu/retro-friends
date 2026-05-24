<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class Seeder002AdminUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            ['email' => 'admin@admin.com', 'name' => 'Administrador'],
            ['email' => 'admin2@admin.com', 'name' => 'Administrador 2'],
        ];

        foreach ($admins as $data) {
            $admin = User::query()->updateOrCreate(['email' => $data['email']], [
                'name' => $data['name'],
                'password' => Hash::make('123'),
                'email_verified_at' => now(),
            ]);

            $admin->assignRole('Administrador');
        }
    }
}
