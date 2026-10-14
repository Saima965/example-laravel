<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view events',
            'view event registrants',
            'register for events',
            'create events',
            'edit events',
            'delete events',
            'manage users',
            'create users',
            'manage organization',
            'manage roles',
            'manage permissions',
            'manage all organizations',
            'manage all users',
            'approve organizations',
            'reject organizations',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
            ]);
        }

        $attendee = Role::firstOrCreate([
            'name' => 'attendee',
        ]);

        $systemAdmin = Role::firstOrCreate([
            'name' => 'system_admin',
        ]);

        $organizationSuperAdmin = Role::firstOrCreate([
            'name' => 'organization_super_admin',
        ]);

        $systemAdmin->syncPermissions(Permission::all());

        $organizationSuperAdmin->syncPermissions([
            'view events',
            'view event registrants',
            'create events',
            'edit events',
            'delete events',
            'manage users',
            'create users',
            'manage organization',
            'manage roles',
            'manage permissions',
        ]);

        $attendee->syncPermissions([
            'view events',
            'register for events',
        ]);

        $admin = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'System Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $admin->syncRoles(['system_admin']);
    }
}
