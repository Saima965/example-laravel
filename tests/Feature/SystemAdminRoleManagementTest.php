<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Role;

beforeEach( function () {
    $this->seed( RolePermissionSeeder::class );
    $this->admin = User::query()->where( 'email', 'admin@example.com' )->firstOrFail();
    $this->actingAs( $this->admin );
} );

it( 'allows a system admin to create a role with permissions', function () {
    $response = $this->post( route( 'system-admin.roles.store' ), [
        'name'        => 'editor',
        'permissions' => ['view events', 'create events'],
    ] );

    $response->assertRedirect();
    $this->assertDatabaseHas( 'roles', ['name' => 'editor'] );

    $role = Role::findByName( 'editor' );

    expect( $role->hasPermissionTo( 'view events' ) )->toBeTrue()
        ->and( $role->hasPermissionTo( 'create events' ) )->toBeTrue();
} );

it( 'allows a system admin to assign roles to any user', function () {
    $user = User::factory()->create();

    $response = $this->put( route( 'system-admin.users.roles.update', $user ), [
        'roles' => ['editor'],
    ] );

    $response->assertRedirect();
    expect( $user->fresh()->hasRole( 'editor' ) )->toBeTrue();
} );
