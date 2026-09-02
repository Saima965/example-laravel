<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

it( 'creates a default system admin user when roles are seeded', function () {
    $this->seed( RolePermissionSeeder::class );

    $user = User::query()->where( 'email', 'admin@example.com' )->first();

    expect( $user )->not->toBeNull()
        ->and( $user->hasRole( 'system_admin' ) )->toBeTrue()
        ->and( $user->can( 'manage users' ) )->toBeTrue();
} );
