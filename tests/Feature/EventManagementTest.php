<?php

use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('allows an organization user to create, edit, and delete an event', function () {
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');
    $this->actingAs($user);

    $this->post(route('events.store'), [
        'title' => 'Community Event',
        'description' => 'Event description',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'capacity' => 50,
    ])->assertRedirect(route('events.index'));

    $event = Event::query()->firstOrFail();
    expect($event->organization_id)->toBe($organization->id)
        ->and($event->user_id)->toBe($user->id);

    $this->put(route('events.update', $event), [
        'title' => 'Updated Community Event',
        'description' => 'Updated description',
        'location' => 'New Hall',
        'event_date' => '2026-10-02',
        'event_start_time' => '11:00',
        'event_end_time' => '13:00',
        'capacity' => 75,
    ])->assertRedirect(route('events.index'));

    expect($event->fresh()->title)->toBe('Updated Community Event');

    $this->delete(route('events.destroy', $event))
        ->assertRedirect(route('events.index'));

    $this->assertDatabaseMissing('events', ['id' => $event->id]);
});

it('shows the add activity option on the event form', function () {
    $organization = Organization::create([
        'name' => 'Form Organization',
        'email' => 'form@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->get(route('events.create'))
        ->assertOk()
        ->assertSee('id="add-activity"', false)
        ->assertSee('Add Activity');
});

it('saves activities within the event time window', function () {
    $organization = Organization::create([
        'name' => 'Activity Organization',
        'email' => 'activities@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->post(route('events.store'), [
            'title' => 'Activity Event',
            'location' => 'Main Hall',
            'event_date' => '2026-10-01',
            'event_start_time' => '10:00',
            'event_end_time' => '14:00',
            'activities' => [
                ['title' => 'Opening', 'description' => 'Welcome', 'start_time' => '10:00', 'end_time' => '11:00'],
                ['title' => 'Workshop', 'description' => 'Build together', 'start_time' => '11:00', 'end_time' => '14:00'],
            ],
        ])
        ->assertRedirect(route('events.index'));

    $event = Event::query()->where('title', 'Activity Event')->firstOrFail();
    expect($event->activities)->toHaveCount(2)
        ->and($event->activities[0]->title)->toBe('Opening')
        ->and($event->activities[1]->end_time)->toBe('14:00');
});

it('rejects an activity that does not start with the event', function () {
    $organization = Organization::create([
        'name' => 'Validation Organization',
        'email' => 'validation@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->from(route('events.create'))
        ->post(route('events.store'), [
            'title' => 'Invalid Activity Event',
            'location' => 'Main Hall',
            'event_date' => '2026-10-01',
            'event_start_time' => '10:00',
            'event_end_time' => '14:00',
            'activities' => [
                ['title' => 'Late Opening', 'start_time' => '10:30', 'end_time' => '11:00'],
            ],
        ])
        ->assertSessionHasErrors('activities.0.start_time');
});

it('allows users with the view events permission to see event details', function () {
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Community Event',
        'description' => 'Event description',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'status' => 'pending',
    ]);

    $this->actingAs($user)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertViewIs('events.show')
        ->assertViewHas('event', $event);
});

it('allows a user with the registration permission to register for an event', function () {
    $organization = Organization::create([
        'name' => 'Open Events Organization',
        'email' => 'open-events@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create();
    $user->givePermissionTo('register for events');
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Open Event',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'status' => 'approved',
    ]);

    $this->actingAs($user)
        ->post(route('events.register', $event))
        ->assertRedirect();

    $this->assertDatabaseHas('event_registrations', [
        'event_id' => $event->id,
        'user_id' => $user->id,
    ]);
});

it('allows users with the registrants permission to see an event registration list', function () {
    $event = Event::create([
        'title' => 'Registration List Event',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'status' => 'approved',
    ]);
    $viewer = User::factory()->create();
    $viewer->givePermissionTo('view event registrants');
    $registrant = User::factory()->create(['name' => 'Registered Attendee']);
    $event->registrants()->attach($registrant);

    $this->actingAs($viewer)
        ->get(route('events.registrants', $event))
        ->assertOk()
        ->assertViewIs('events.registrants')
        ->assertSee('Registered Attendee')
        ->assertSee($registrant->email);
});

it('denies event registration lists to users without the registrants permission', function () {
    $event = Event::create([
        'title' => 'Private Registration List',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'status' => 'approved',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('events.registrants', $event))
        ->assertForbidden();
});

it('allows a normal user with only view events permission to access the event page', function () {
    $organization = Organization::create([
        'name' => 'Acme Organization',
        'email' => 'acme@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->givePermissionTo('view events');
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Attendee Event',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_time' => '10:00',
        'status' => 'approved',
    ]);

    $this->actingAs($user)
        ->get(route('events.index'))
        ->assertOk()
        ->assertSee('Attendee Event')
        ->assertSee(route('events.show', $event))
        ->assertSee('Register')
        ->assertDontSee('>Actions<')
        ->assertDontSee('>Status<');
});

it('denies event details to users without the view events permission', function () {
    $user = User::factory()->create();
    $event = Event::create([
        'title' => 'Private Event',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_time' => '10:00',
        'status' => 'pending',
    ]);

    $this->actingAs($user)
        ->get(route('events.show', $event))
        ->assertForbidden();
});

it('allows a system admin to create an event for an approved organization', function () {
    $organization = Organization::create([
        'name' => 'Approved Organization',
        'email' => 'approved@example.com',
        'status' => 'approved',
    ]);
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $this->actingAs($admin);

    $this->post(route('events.store'), [
        'organization_id' => $organization->id,
        'title' => 'Admin Event',
        'location' => 'Admin Hall',
        'event_date' => '2026-10-03',
        'event_start_time' => '12:00',
        'event_end_time' => '14:00',
    ])->assertRedirect(route('events.index'));

    $this->assertDatabaseHas('events', [
        'organization_id' => $organization->id,
        'user_id' => $admin->id,
        'title' => 'Admin Event',
    ]);
});

it('filters system admin events by the selected organization context', function () {
    $selectedOrganization = Organization::create([
        'name' => 'Selected Organization',
        'email' => 'selected@example.com',
        'status' => 'approved',
    ]);
    $otherOrganization = Organization::create([
        'name' => 'Other Organization',
        'email' => 'other@example.com',
        'status' => 'approved',
    ]);
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    Event::create([
        'organization_id' => $selectedOrganization->id,
        'user_id' => $admin->id,
        'title' => 'Selected Event',
        'location' => 'Selected Hall',
        'event_date' => '2026-10-04',
        'event_start_time' => '13:00',
        'event_end_time' => '15:00',
        'status' => 'pending',
    ]);
    Event::create([
        'organization_id' => $otherOrganization->id,
        'user_id' => $admin->id,
        'title' => 'Other Event',
        'location' => 'Other Hall',
        'event_date' => '2026-10-05',
        'event_start_time' => '14:00',
        'event_end_time' => '16:00',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->withSession(['system_admin.organization_context' => (string) $selectedOrganization->id])
        ->get(route('events.index'))
        ->assertViewHas('events', fn ($events) => $events->contains('title', 'Selected Event')
            && ! $events->contains('title', 'Other Event'));
});
