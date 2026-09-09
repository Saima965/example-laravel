<?php

use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $this->actingAs($this->admin);
});

it('allows a system admin to create a role with permissions', function () {
    $response = $this->post(route('system-admin.roles.store'), [
        'name' => 'editor',
        'permissions' => ['view events', 'create events'],
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('roles', ['name' => 'editor']);

    $role = Role::findByName('editor');

    expect($role->hasPermissionTo('view events'))->toBeTrue()
        ->and($role->hasPermissionTo('create events'))->toBeTrue();
});

it('allows a system admin to assign roles to any user', function () {
    $user = User::factory()->create();

    $response = $this->put(route('system-admin.users.roles.update', $user), [
        'roles' => ['editor'],
    ]);

    $response->assertRedirect();
    expect($user->fresh()->hasRole('editor'))->toBeTrue();
});

it('allows a system admin to assign and clear an organization for any user', function () {
    $user = User::factory()->create();
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);

    $response = $this->put(route('system-admin.users.organization.update', $user), [
        'organization_id' => $organization->id,
    ]);

    $response->assertRedirect();
    expect($user->fresh()->organization_id)->toBe($organization->id);

    $this->put(route('system-admin.users.organization.update', $user), [
        'organization_id' => '',
    ])->assertRedirect();

    expect($user->fresh()->organization_id)->toBeNull();
});

it('allows a system admin to select an organization context and filter users', function () {
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);
    $organizationUser = User::factory()->create(['organization_id' => $organization->id]);
    $unassignedUser = User::factory()->create();

    $response = $this->get(route('system-admin.organization-context.select', [
        'organization_id' => $organization->id,
    ]), ['Referer' => route('system-admin.users.index')]);

    $response->assertRedirect(route('system-admin.users.index'));
    $this->assertSessionHas('system_admin.organization_context', (string) $organization->id);

    $this->get(route('system-admin.users.index'))
        ->assertViewHas('users', fn ($users) => $users->contains('id', $organizationUser->id)
            && ! $users->contains('id', $unassignedUser->id));
});

it('allows a system admin to approve an organization and create its dummy user', function () {
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'pending',
    ]);

    $response = $this->put(route('system-admin.organizations.approve', $organization));

    $response->assertRedirect(route('system-admin.organization-requests.index'));
    expect($organization->fresh()->status)->toBe('approved');

    $user = User::query()->where('email', 'organization-'.$organization->id.'@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->organization_id)->toBe($organization->id)
        ->and($user->hasRole('organization_super_admin'))->toBeTrue();
});

it('allows a system admin to reject an organization without creating a user', function () {
    $organization = Organization::create([
        'name' => 'Rejected Organization',
        'email' => 'rejected@example.com',
        'status' => 'pending',
    ]);

    $response = $this->put(route('system-admin.organizations.reject', $organization));

    $response->assertRedirect(route('system-admin.organization-requests.index'));
    expect($organization->fresh()->status)->toBe('rejected');
    $this->assertDatabaseMissing('users', [
        'email' => 'organization-'.$organization->id.'@example.com',
    ]);
});

it('shows pending organizations only on the organization requests page', function () {
    $pendingOrganization = Organization::create([
        'name' => 'Pending Organization',
        'email' => 'pending@example.com',
        'status' => 'pending',
    ]);
    $approvedOrganization = Organization::create([
        'name' => 'Approved Organization',
        'email' => 'approved@example.com',
        'status' => 'approved',
    ]);

    $this->get(route('system-admin.organizations.index'))
        ->assertViewHas('organizations', fn ($organizations) => $organizations->contains('id', $approvedOrganization->id)
            && ! $organizations->contains('id', $pendingOrganization->id));

    $this->get(route('system-admin.organization-requests.index'))
        ->assertViewHas('organizationRequests', fn ($organizations) => $organizations->contains('id', $pendingOrganization->id)
            && ! $organizations->contains('id', $approvedOrganization->id));
});
