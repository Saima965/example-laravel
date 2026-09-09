<?php

use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach( function () {
    $this->seed( RolePermissionSeeder::class );
} );

it( 'allows an organization user to create, edit, and delete an event', function () {
    $organization = Organization::create( [
        'name'   => 'Acme Organization',
        'email'  => 'acme@example.com',
        'status' => 'approved',
    ] );
    $user = User::factory()->create( ['organization_id' => $organization->id] );
    $user->assignRole( 'organization_super_admin' );
    $this->actingAs( $user );

    $this->post( route( 'events.store' ), [
        'title'       => 'Community Event',
        'description' => 'Event description',
        'location'    => 'Main Hall',
        'event_date'  => '2026-10-01',
        'event_time'  => '10:00',
        'capacity'    => 50,
    ] )->assertRedirect( route( 'events.index' ) );

    $event = Event::query()->firstOrFail();
    expect( $event->organization_id )->toBe( $organization->id )
        ->and( $event->user_id )->toBe( $user->id );

    $this->put( route( 'events.update', $event ), [
        'title'       => 'Updated Community Event',
        'description' => 'Updated description',
        'location'    => 'New Hall',
        'event_date'  => '2026-10-02',
        'event_time'  => '11:00',
        'capacity'    => 75,
    ] )->assertRedirect( route( 'events.index' ) );

    expect( $event->fresh()->title )->toBe( 'Updated Community Event' );

    $this->delete( route( 'events.destroy', $event ) )
        ->assertRedirect( route( 'events.index' ) );

    $this->assertDatabaseMissing( 'events', ['id' => $event->id] );
} );

it( 'allows a system admin to create an event for an approved organization', function () {
    $organization = Organization::create( [
        'name'   => 'Approved Organization',
        'email'  => 'approved@example.com',
        'status' => 'approved',
    ] );
    $admin = User::query()->where( 'email', 'admin@example.com' )->firstOrFail();
    $this->actingAs( $admin );

    $this->post( route( 'events.store' ), [
        'organization_id' => $organization->id,
        'title'           => 'Admin Event',
        'location'        => 'Admin Hall',
        'event_date'      => '2026-10-03',
        'event_time'      => '12:00',
    ] )->assertRedirect( route( 'events.index' ) );

    $this->assertDatabaseHas( 'events', [
        'organization_id' => $organization->id,
        'user_id'         => $admin->id,
        'title'           => 'Admin Event',
    ] );
} );

it( 'filters system admin events by the selected organization context', function () {
    $selectedOrganization = Organization::create( [
        'name'   => 'Selected Organization',
        'email'  => 'selected@example.com',
        'status' => 'approved',
    ] );
    $otherOrganization = Organization::create( [
        'name'   => 'Other Organization',
        'email'  => 'other@example.com',
        'status' => 'approved',
    ] );
    $admin = User::query()->where( 'email', 'admin@example.com' )->firstOrFail();

    Event::create( [
        'organization_id' => $selectedOrganization->id,
        'user_id'         => $admin->id,
        'title'           => 'Selected Event',
        'location'        => 'Selected Hall',
        'event_date'      => '2026-10-04',
        'event_time'      => '13:00',
        'status'          => 'pending',
    ] );
    Event::create( [
        'organization_id' => $otherOrganization->id,
        'user_id'         => $admin->id,
        'title'           => 'Other Event',
        'location'        => 'Other Hall',
        'event_date'      => '2026-10-05',
        'event_time'      => '14:00',
        'status'          => 'pending',
    ] );

    $this->actingAs( $admin )
        ->withSession( ['system_admin.organization_context' => (string) $selectedOrganization->id] )
        ->get( route( 'events.index' ) )
        ->assertViewHas( 'events', fn( $events ) => $events->contains( 'title', 'Selected Event' )
            && !$events->contains( 'title', 'Other Event' ) );
} );
