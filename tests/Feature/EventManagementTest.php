<?php

use App\Models\Activity;
use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('allows events to be assigned to categories', function () {
    $organization = Organization::create([
        'name' => 'Category Organization',
        'email' => 'category@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $category = Category::create([
        'name' => 'Technology',
        'slug' => 'technology',
    ]);

    $this->actingAs($user)
        ->post(route('events.store'), [
            'title' => 'Tech Meetup',
            'location' => 'Conference Hall',
            'event_date' => '2026-10-02',
            'event_start_time' => '10:00',
            'event_end_time' => '12:00',
            'category_id' => $category->id,
        ])
        ->assertRedirect(route('events.index'));

    $event = Event::query()->where('title', 'Tech Meetup')->firstOrFail();

    expect($event->category_id)->toBe($category->id)
        ->and($event->category)->not->toBeNull()
        ->and($event->category->name)->toBe('Technology');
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

it('allows an organization user to save an event as draft before publishing it', function () {
    $organization = Organization::create([
        'name' => 'Draft Organization',
        'email' => 'draft@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->post(route('events.store'), [
            'title' => 'Draft Event',
            'location' => 'Draft Hall',
            'event_date' => '2026-10-08',
            'event_start_time' => '09:00',
            'event_end_time' => '11:00',
            'save_action' => 'draft',
        ])
        ->assertRedirect(route('events.drafts'));

    $this->assertDatabaseHas('events', [
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Draft Event',
        'status' => 'draft',
    ]);
});

it('allows updating a legacy event without activities when its existing times are unchanged', function () {
    $organization = Organization::create([
        'name' => 'Legacy Event Organization',
        'email' => 'legacy-event@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Legacy Event',
        'location' => 'Old Hall',
        'event_date' => today()->addDay()->toDateString(),
        'event_time' => '15:58',
        'event_start_time' => '15:58',
        'event_end_time' => '15:58',
        'status' => 'pending',
    ]);

    $this->actingAs($user)
        ->get(route('events.edit', $event))
        ->assertOk()
        ->assertSee('novalidate', false)
        ->assertDontSee('name="activities[0][title]"', false);

    $this->put(route('events.update', $event), [
        'title' => 'Updated Legacy Event',
        'location' => 'New Hall',
        'event_date' => $event->event_date,
        'event_start_time' => '15:58',
        'event_end_time' => '15:58',
        'capacity' => 30,
    ])->assertRedirect(route('events.index'));

    expect($event->fresh()->title)->toBe('Updated Legacy Event')
        ->and($event->fresh()->activities)->toBeEmpty();
});

it('renders draft events without requiring the public event detail route', function () {
    $organization = Organization::create([
        'name' => 'Draft List Organization',
        'email' => 'draft-list@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Draft Event List',
        'location' => 'Draft Hall',
        'event_date' => '2026-10-08',
        'event_start_time' => '09:00',
        'event_end_time' => '11:00',
        'status' => 'draft',
    ]);

    $this->actingAs($user)
        ->get(route('events.drafts'))
        ->assertOk()
        ->assertSee('Draft Event List')
        ->assertSee(route('events.edit', $event));
});

it('allows a draft to be saved before all event details are filled in', function () {
    $organization = Organization::create([
        'name' => 'Partial Draft Organization',
        'email' => 'partial-draft@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->post(route('events.store'), [
            'title' => 'Half Finished Event',
            'save_action' => 'draft',
        ])
        ->assertRedirect(route('events.drafts'));

    $this->assertDatabaseHas('events', [
        'organization_id' => $organization->id,
        'user_id' => $user->id,
        'title' => 'Half Finished Event',
        'status' => 'draft',
    ]);
});

it('stores and displays a cover image for an event', function () {
    Storage::fake('public');

    $organization = Organization::create([
        'name' => 'Cover Image Organization',
        'email' => 'cover@example.com',
        'status' => 'approved',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');

    $this->actingAs($user)
        ->post(route('events.store'), [
            'title' => 'Cover Event',
            'location' => 'Main Hall',
            'event_date' => '2026-10-01',
            'event_start_time' => '10:00',
            'event_end_time' => '12:00',
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
        ])
        ->assertRedirect(route('events.index'));

    $event = Event::query()->where('title', 'Cover Event')->firstOrFail();

    expect($event->cover_image_path)->not->toBeNull()
        ->and(Storage::disk('public')->exists($event->cover_image_path))->toBeTrue();

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee(asset('storage/'.$event->cover_image_path), false);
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
    $category = Category::create([
        'name' => 'Community',
        'slug' => 'community',
    ]);
    $user = User::factory()->create(['organization_id' => $organization->id]);
    $user->assignRole('organization_super_admin');
    $event = Event::create([
        'organization_id' => $organization->id,
        'category_id' => $category->id,
        'user_id' => $user->id,
        'title' => 'Community Event',
        'description' => 'Event description',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'capacity' => 25,
        'status' => 'pending',
    ]);
    Activity::create([
        'event_id' => $event->id,
        'title' => 'Welcome',
        'description' => 'Welcome to the event.',
        'start_time' => '10:00',
        'end_time' => '11:00',
    ]);

    $response = $this->actingAs($user)
        ->get(route('events.show', $event))
        ->assertOk()
        ->assertViewIs('events.show')
        ->assertViewHas('event', $event)
        ->assertSee('Community Event')
        ->assertSee('Community')
        ->assertSee('Pending')
        ->assertSee('10:00 AM - 11:00 AM')
        ->assertSee('Welcome')
        ->assertSee('25 seats')
        ->assertSee('Edit Event')
        ->assertSee('Delete Event');

    expect($response->assertSee('Registration'))->toBeTrue();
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

it('allows guests to view the event list and event details', function () {
    $organization = Organization::create([
        'name' => 'Public Organization',
        'email' => 'public@example.com',
        'status' => 'approved',
    ]);
    $event = Event::create([
        'organization_id' => $organization->id,
        'title' => 'Public Event',
        'description' => 'Public event description',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'capacity' => 25,
        'status' => 'approved',
    ]);

    $this->get(route('events.index'))
        ->assertOk()
        ->assertSee('Public Event');

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertSee('Public Event')
        ->assertSee('Public event description')
        ->assertSee('Register Now');
});

it('redirects a guest registration request to login and preserves the event URL', function () {
    $organization = Organization::create([
        'name' => 'Public Registration Organization',
        'email' => 'registration@example.com',
        'status' => 'approved',
    ]);
    $event = Event::create([
        'organization_id' => $organization->id,
        'title' => 'Registration Event',
        'location' => 'Main Hall',
        'event_date' => '2026-10-01',
        'event_start_time' => '10:00',
        'event_end_time' => '12:00',
        'status' => 'approved',
    ]);

    $this->get(route('events.register.page', $event))
        ->assertRedirect(route('login'))
        ->assertSessionHas('url.intended', route('events.register.page', $event));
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
