<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

it('shows real platform metrics and scopes analytics to the selected organization', function () {
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $firstOrganization = Organization::create([
        'name' => 'First Approved Organization',
        'email' => 'first-dashboard@example.com',
        'status' => 'approved',
    ]);
    $secondOrganization = Organization::create([
        'name' => 'Second Approved Organization',
        'email' => 'second-dashboard@example.com',
        'status' => 'approved',
    ]);
    Organization::create([
        'name' => 'Pending Dashboard Organization',
        'email' => 'pending-dashboard@example.com',
        'status' => 'pending',
    ]);

    $firstOrganizer = User::factory()->create(['organization_id' => $firstOrganization->id]);
    $secondOrganizer = User::factory()->create(['organization_id' => $secondOrganization->id]);
    $category = Category::create(['name' => 'Community', 'slug' => 'community-dashboard']);
    $firstEvent = Event::create([
        'organization_id' => $firstOrganization->id,
        'category_id' => $category->id,
        'user_id' => $firstOrganizer->id,
        'title' => 'First Organization Event',
        'location' => 'Main Hall',
        'event_date' => today()->addDays(5)->toDateString(),
        'event_time' => '10:00:00',
        'status' => 'pending',
    ]);
    Event::create([
        'organization_id' => $secondOrganization->id,
        'user_id' => $secondOrganizer->id,
        'title' => 'Second Organization Event',
        'location' => 'Community Hall',
        'event_date' => today()->addDays(10)->toDateString(),
        'event_time' => '11:00:00',
        'status' => 'pending',
    ]);
    DB::table('event_registrations')->insert([
        'event_id' => $firstEvent->id,
        'user_id' => $admin->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('system-admin.dashboard'))
        ->assertOk()
        ->assertViewHas('stats', fn (array $stats) => $stats === [
            'organizations' => 3,
            'users' => 3,
            'events' => 2,
            'upcomingEvents' => 2,
            'pendingRequests' => 1,
            'registrations' => 1,
        ])
        ->assertViewHas('eventChart', fn (array $chart) => count($chart['labels']) === 6 && array_sum($chart['values']) === 2)
        ->assertViewHas('statusChart', fn (array $chart) => $chart['labels'] === ['Approved', 'Pending'] && $chart['values'] === [2, 1])
        ->assertSee('Pending Dashboard Organization')
        ->assertSee('First Organization Event')
        ->assertSee('Community');

    $this->withSession(['system_admin.organization_context' => (string) $firstOrganization->id])
        ->get(route('system-admin.dashboard'))
        ->assertOk()
        ->assertViewHas('stats', fn (array $stats) => $stats === [
            'organizations' => 1,
            'users' => 1,
            'events' => 1,
            'upcomingEvents' => 1,
            'pendingRequests' => 1,
            'registrations' => 1,
        ])
        ->assertViewHas('eventChart', fn (array $chart) => array_sum($chart['values']) === 1)
        ->assertViewHas('statusChart', fn (array $chart) => $chart['labels'] === ['Approved'] && $chart['values'] === [1])
        ->assertSee('First Organization Event')
        ->assertDontSee('Second Organization Event');
});

it('shows dashboard empty states when there is no organization or event data', function () {
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin)
        ->get(route('system-admin.dashboard'))
        ->assertOk()
        ->assertSee('No pending organization requests.')
        ->assertSee('No events found in this context.')
        ->assertSee('No events created in this period.')
        ->assertSee('No organization status data available.');
});
