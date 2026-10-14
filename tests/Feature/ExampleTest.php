<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('features the earliest upcoming event and returns the remaining events in chronological order', function () {
    Storage::fake('public');

    $organization = Organization::create([
        'name' => 'Homepage Organization',
        'email' => 'homepage@example.com',
        'status' => 'approved',
    ]);
    $organizer = User::factory()->create(['organization_id' => $organization->id]);
    $category = Category::create(['name' => 'Community', 'slug' => 'homepage-community']);
    $createEvent = fn (array $attributes) => Event::create(array_merge([
        'organization_id' => $organization->id,
        'category_id' => $category->id,
        'user_id' => $organizer->id,
        'location' => 'Main Hall',
        'event_date' => today()->addDay()->toDateString(),
        'event_time' => null,
        'status' => 'pending',
    ], $attributes));

    $featured = $createEvent([
        'title' => 'Next Community Forum',
        'event_start_time' => '09:00:00',
        'capacity' => 100,
        'cover_image_path' => 'event-covers/featured.jpg',
    ]);
    $second = $createEvent([
        'title' => 'Morning Workshop',
        'event_time' => '11:00:00',
    ]);
    $third = $createEvent([
        'title' => 'Afternoon Workshop',
        'event_start_time' => '14:00:00',
    ]);
    $missingTime = $createEvent([
        'title' => 'Time To Be Announced',
        'event_start_time' => null,
    ]);
    $past = $createEvent([
        'title' => 'Past Homepage Event',
        'event_date' => today()->subDay()->toDateString(),
        'event_start_time' => '08:00:00',
    ]);
    $draft = $createEvent([
        'title' => 'Draft Homepage Event',
        'event_start_time' => '07:00:00',
        'status' => 'draft',
    ]);

    Storage::disk('public')->put('event-covers/featured.jpg', 'cover');

    $this->get('/')
        ->assertOk()
        ->assertViewHas('featuredEvent', fn (Event $event) => $event->is($featured) && str_ends_with($event->cover_image_url, '/storage/event-covers/featured.jpg'))
        ->assertViewHas('upcomingEvents', fn ($events) => $events->modelKeys() === [$second->id, $third->id, $missingTime->id])
        ->assertSee('Next Community Forum')
        ->assertSee('Homepage Organization')
        ->assertSee('Community')
        ->assertDontSee('Past Homepage Event')
        ->assertDontSee('Draft Homepage Event');
});

it('keeps a single upcoming event in the carousel and shows empty states when none are upcoming', function () {
    $organization = Organization::create([
        'name' => 'Single Event Organization',
        'email' => 'single-homepage@example.com',
        'status' => 'approved',
    ]);
    $organizer = User::factory()->create(['organization_id' => $organization->id]);
    $event = Event::create([
        'organization_id' => $organization->id,
        'user_id' => $organizer->id,
        'title' => 'One Upcoming Event',
        'location' => 'Main Hall',
        'event_date' => today()->addDay()->toDateString(),
        'event_start_time' => null,
        'event_time' => null,
        'status' => 'pending',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertViewHas('featuredEvent', fn (Event $featuredEvent) => $featuredEvent->is($event))
        ->assertViewHas('upcomingEvents', fn ($events) => $events->modelKeys() === [$event->id])
        ->assertSee('Time TBD');

    $event->update([
        'event_date' => today()->subDay()->toDateString(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertViewHas('featuredEvent', null)
        ->assertViewHas('upcomingEvents', fn ($events) => $events->isEmpty())
        ->assertSee('No upcoming events yet');
});
