<?php

use App\Models\HomepageSection;
use App\Models\Organization;
use App\Models\User;
use Spatie\Permission\Models\Role;

it('allows a system admin to manage homepage content', function () {
    Role::firstOrCreate(['name' => 'system_admin']);

    $admin = User::factory()->create();
    $admin->assignRole('system_admin');

    $this->actingAs($admin)
        ->get(route('system-admin.content.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('system-admin.content.update', ['section' => 'hero']), [
            'title' => 'Custom Hero Title',
            'subtitle' => 'Custom Hero Subtitle',
            'content' => 'Updated hero description for the homepage.',
            'settings' => [
                'eyebrow' => 'COMMUNITY EVENTS PLATFORM',
                'primary_button_label' => 'Explore Events',
                'primary_button_url' => '/events',
                'secondary_button_label' => 'Create an Event',
                'secondary_button_url' => '/events/create',
                'featured_event_id' => null,
            ],
            'is_enabled' => true,
        ])
        ->assertRedirect(route('system-admin.content.index'));

    $section = HomepageSection::firstWhere('section_key', 'hero');

    expect($section)->not->toBeNull()
        ->and($section->title)->toBe('Custom Hero Title')
        ->and($section->settings['primary_button_label'])->toBe('Explore Events');
});

it('hides a homepage section when its visibility checkbox is unchecked', function () {
    Role::firstOrCreate(['name' => 'system_admin']);

    $admin = User::factory()->create();
    $admin->assignRole('system_admin');

    HomepageSection::updateOrCreate(
        ['section_key' => 'organizer'],
        [
            'title' => 'Visible organizer heading',
            'content' => 'Organizer section text before disabling.',
            'settings' => [],
            'is_enabled' => true,
            'sort_order' => 5,
        ]
    );

    $this->actingAs($admin)
        ->put(route('system-admin.content.update', ['section' => 'organizer']), [
            'title' => 'Hidden organizer heading',
            'content' => 'Organizer section text after disabling.',
        ])
        ->assertRedirect(route('system-admin.content.index'));

    expect(HomepageSection::firstWhere('section_key', 'organizer')->is_enabled)->toBeFalse();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Hidden organizer heading');
});

it('uses homepage content stored in the database on the public homepage', function () {
    Role::firstOrCreate(['name' => 'system_admin']);

    $admin = User::factory()->create();
    $admin->assignRole('system_admin');

    HomepageSection::updateOrCreate(
        ['section_key' => 'hero'],
        [
            'title' => 'Dynamic Homepage Title',
            'subtitle' => 'This is from the database.',
            'content' => 'Homepage content is now managed in the admin dashboard.',
            'settings' => [
                'eyebrow' => 'COMMUNITY EVENTS PLATFORM',
                'primary_button_label' => 'Explore Events',
                'primary_button_url' => '/events',
                'secondary_button_label' => 'Create an Event',
                'secondary_button_url' => '/events/create',
            ],
            'is_enabled' => true,
            'sort_order' => 1,
        ]
    );

    HomepageSection::updateOrCreate(
        ['section_key' => 'footer'],
        [
            'settings' => [
                'social_links' => [
                    ['platform' => 'instagram', 'url' => 'https://instagram.com/eventflow'],
                ],
            ],
            'is_enabled' => true,
            'sort_order' => 8,
        ]
    );

    Organization::query()->create([
        'name' => 'Demo Org',
        'email' => 'demo@example.com',
        'status' => 'approved',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Dynamic Homepage Title')
        ->assertSee('This is from the database.')
        ->assertSee('aria-label="Instagram"', false)
        ->assertSee('<rect x="3" y="3" width="18" height="18" rx="5" />', false);
});

it('accepts valid footer quick links and blank optional social URLs', function () {
    Role::firstOrCreate(['name' => 'system_admin']);

    $admin = User::factory()->create();
    $admin->assignRole('system_admin');

    $payload = [
        'website_name' => 'EventFlow',
        'content' => 'Discover events with our trusted communities.',
        'quick_links' => json_encode([
            ['label' => 'Home', 'destination' => '/'],
            ['label' => 'Browse Events', 'destination' => '/events'],
            ['label' => 'Register', 'destination' => '/register'],
            ['label' => 'Example', 'destination' => 'https://example.com'],
        ]),
        'social_facebook_url' => '',
        'social_instagram_url' => '',
        'social_x_url' => '',
        'social_linkedin_url' => '',
        'copyright' => 'Made for event communities.',
        'is_enabled' => true,
    ];

    $this->actingAs($admin)
        ->put(route('system-admin.content.update', ['section' => 'footer']), $payload)
        ->assertRedirect(route('system-admin.content.index'));

    $footerSection = HomepageSection::firstWhere('section_key', 'footer');

    expect($footerSection)->not->toBeNull()
        ->and($footerSection->getSetting('website_name'))->toBe('EventFlow')
        ->and($footerSection->getSetting('quick_links.0.url'))->toBe('/')
        ->and($footerSection->getSetting('quick_links.1.url'))->toBe('/events')
        ->and($footerSection->getSetting('quick_links.3.url'))->toBe('https://example.com')
        ->and($footerSection->getSetting('social_links'))->toBeEmpty();
});
