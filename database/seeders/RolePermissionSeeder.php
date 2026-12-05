<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use RuntimeException;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $superAdmin = Role::findOrCreate('super-admin', 'web');
        $guest = Role::findOrCreate('guest', 'web');
        foreach (['content.view', 'content.create', 'content.update', 'content.archive', 'content.restore', 'settings.manage', 'comments.moderate'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        $superAdmin->syncPermissions(Permission::all());
        $guest->syncPermissions([]);

        // Seed the initial super-admin account here (not in .env).
        // Change this password after the first successful login.
        $user = User::query()->updateOrCreate(
            ['email' => 'mentawaisurfjourney@gmail.com'],
            [
                'name' => 'Mentawai Surf Journey Super Admin',
                'password' => Hash::make('Admin@msj#!2026'),
            ]
        );
        $user->syncRoles([$superAdmin]);
    }
}
