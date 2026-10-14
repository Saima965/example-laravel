<?php

use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('allows a user with the create users permission to create a user', function () {
    $creator = User::factory()->create();
    $creator->givePermissionTo('create users');
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);
    $creator->update(['organization_id' => $organization->id]);

    $response = $this->actingAs($creator)->post(route('system-admin.users.store'), [
        'name' => 'New User',
        'email' => 'new-user@example.com',
        'password' => 'password123',
        'role' => 'attendee',
        'organization_id' => $organization->id,
    ]);

    $response->assertRedirect(route('system-admin.users.index'));
    $user = User::query()->where('email', 'new-user@example.com')->firstOrFail();

    expect($user->name)->toBe('New User')
        ->and($user->organization_id)->toBe($organization->id)
        ->and($user->hasRole('attendee'))->toBeTrue();
});

it('denies user creation to users without the create users permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('system-admin.users.store'), [
        'name' => 'New User',
        'email' => 'new-user@example.com',
        'password' => 'password123',
    ])->assertForbidden();

    $this->assertDatabaseMissing('users', [
        'email' => 'new-user@example.com',
    ]);
});
