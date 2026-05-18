<?php

declare(strict_types=1);

use App\Filament\Resources\Accesses\Pages\ManageAccesses;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('admin can list roles with grouped permission summary', function (): void {
    $admin = accessResourceAdminUser();

    $accountsView = Permission::query()->create(['name' => 'accounts.view', 'group' => 'Contas', 'guard_name' => 'web']);
    $accountsEdit = Permission::query()->create(['name' => 'accounts.edit', 'group' => 'Contas', 'guard_name' => 'web']);
    $paymentsView = Permission::query()->create(['name' => 'payments.view', 'group' => 'Financeiro', 'guard_name' => 'web']);
    Permission::query()->create(['name' => 'payments.edit', 'group' => 'Financeiro', 'guard_name' => 'web']);

    $role = Role::query()->create(['name' => 'Editor operacional', 'guard_name' => 'web']);
    $role->syncPermissions([$accountsView, $accountsEdit, $paymentsView]);

    $this->actingAs($admin)
        ->get('/admin/acessos')
        ->assertOk()
        ->assertSee('Editor operacional')
        ->assertSee('Contas')
        ->assertSee('Financeiro: payments.view')
        ->assertDontSee('Contas: accounts.view');
});

test('admin can create role with grouped permissions', function (): void {
    $admin = accessResourceAdminUser();

    $accountsView = Permission::query()->create(['name' => 'accounts.view', 'group' => 'Contas', 'guard_name' => 'web']);
    $paymentsView = Permission::query()->create(['name' => 'payments.view', 'group' => 'Financeiro', 'guard_name' => 'web']);

    Filament::setCurrentPanel('admin');

    Livewire::actingAs($admin)
        ->test(ManageAccesses::class)
        ->callAction('create', [
            'name' => 'Operador',
            'guard_name' => 'web',
            'permission_groups' => [
                accessResourcePermissionGroupKey('Contas') => [(string) $accountsView->id],
                accessResourcePermissionGroupKey('Financeiro') => [(string) $paymentsView->id],
            ],
        ])
        ->assertHasNoActionErrors();

    $role = Role::findByName('Operador');

    expect($role->permissions()->pluck('name')->all())->toEqualCanonicalizing([
        'accounts.view',
        'payments.view',
    ]);
});

function accessResourceAdminUser(): User
{
    Role::findOrCreate('Administrador');

    $admin = User::factory()->create();
    $admin->assignRole('Administrador');

    return $admin;
}

function accessResourcePermissionGroupKey(string $group): string
{
    $slug = Str::slug(Str::transliterate($group, strict: true));

    return ($slug !== '' ? $slug : 'geral').'_'.mb_substr(md5($group), 0, 8);
}
