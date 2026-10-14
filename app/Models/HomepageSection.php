<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'content',
        'settings',
        'is_enabled',
        'sort_order',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_enabled' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function defaults(): array
    {
        return [
            'hero' => [
                'section_key' => 'hero',
                'title' => 'Discover. Register. Experience.',
                'subtitle' => 'Find exciting events, connect with organizations, and make every experience memorable.',
                'content' => 'Find exciting events, connect with organizations, and make every experience memorable.',
                'settings' => [
                    'eyebrow' => 'COMMUNITY EVENTS PLATFORM',
                    'background_image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1600&q=80',
                    'primary_button_label' => 'Explore Events',
                    'primary_button_url' => '/events',
                    'secondary_button_label' => 'Create an Event',
                    'secondary_button_url' => '/events/create',
                    'featured_event_id' => null,
                ],
                'is_enabled' => true,
                'sort_order' => 1,
            ],
            'event_search' => [
                'section_key' => 'event_search',
                'title' => 'Find your next event',
                'subtitle' => 'Search by event name, location, or category.',
                'content' => null,
                'settings' => [
                    'button_label' => 'Search',
                    'search_placeholder' => 'Search events, conferences, workshops...',
                    'location_placeholder' => 'City or venue',
                ],
                'is_enabled' => true,
                'sort_order' => 2,
            ],
            'upcoming_events' => [
                'section_key' => 'upcoming_events',
                'title' => 'Explore what is happening next',
                'subtitle' => null,
                'content' => null,
                'settings' => [
                    'eyebrow' => 'Upcoming events',
                    'button_label' => 'View all events',
                    'display_limit' => 12,
                    'show_category' => true,
                    'show_organization' => true,
                ],
                'is_enabled' => true,
                'sort_order' => 3,
            ],
            'why_choose' => [
                'section_key' => 'why_choose',
                'title' => 'A better way to discover and manage events',
                'subtitle' => null,
                'content' => null,
                'settings' => [
                    'eyebrow' => 'Why choose our platform',
                    'features' => [
                        ['title' => 'Discover Events Easily', 'description' => 'Browse upcoming events and find opportunities that match your interests.', 'icon' => '🔎', 'is_enabled' => true, 'sort_order' => 1],
                        ['title' => 'Secure Event Registration', 'description' => 'Register with confidence through a dependable and streamlined event process.', 'icon' => '🔒', 'is_enabled' => true, 'sort_order' => 2],
                        ['title' => 'Trusted Organizations', 'description' => 'Explore events from verified organizations and active communities.', 'icon' => '✅', 'is_enabled' => true, 'sort_order' => 3],
                        ['title' => 'Easy Event Management', 'description' => 'Organizers can manage events, drafts, and updates from one central platform.', 'icon' => '📅', 'is_enabled' => true, 'sort_order' => 4],
                    ],
                ],
                'is_enabled' => true,
                'sort_order' => 4,
            ],
            'organizer' => [
                'section_key' => 'organizer',
                'title' => 'Host Your Next Event With Us',
                'subtitle' => null,
                'content' => 'Create, manage, and promote your events while reaching the right audience.',
                'settings' => [
                    'eyebrow' => 'For organizers',
                    'button_label' => 'Create an Event',
                    'button_url' => '/events/create',
                ],
                'is_enabled' => true,
                'sort_order' => 5,
            ],
            'statistics' => [
                'section_key' => 'statistics',
                'title' => null,
                'subtitle' => null,
                'content' => null,
                'settings' => [
                    'eyebrow' => null,
                    'show_total_events' => true,
                    'show_organizations' => true,
                    'show_registered_participants' => true,
                    'show_upcoming_events' => true,
                    'total_events_label' => 'Total Events',
                    'organizations_label' => 'Organizations',
                    'registered_participants_label' => 'Registered Participants',
                    'upcoming_events_label' => 'Upcoming Events',
                ],
                'is_enabled' => true,
                'sort_order' => 6,
            ],
            'cta' => [
                'section_key' => 'cta',
                'title' => 'Ready to Discover Your Next Event?',
                'subtitle' => null,
                'content' => 'Join our event community and never miss an experience that matters.',
                'settings' => [
                    'eyebrow' => 'Ready to discover more?',
                    'primary_button_label' => 'Explore Events',
                    'primary_button_url' => '/events',
                    'secondary_button_label' => 'Join Now',
                    'secondary_button_url' => '/register',
                ],
                'is_enabled' => true,
                'sort_order' => 7,
            ],
            'footer' => [
                'section_key' => 'footer',
                'title' => 'EventFlow',
                'subtitle' => 'Discover, register, and enjoy memorable experiences from trusted organizations and communities.',
                'content' => null,
                'settings' => [
                    'website_name' => 'EventFlow',
                    'description' => 'Discover, register, and enjoy memorable experiences from trusted organizations and communities.',
                    'copyright' => 'Made for event communities.',
                    'quick_links' => [
                        ['label' => 'Home', 'url' => '/'],
                        ['label' => 'Events', 'url' => '/events'],
                        ['label' => 'Organizations', 'url' => '/#features'],
                        ['label' => 'About Us', 'url' => '/#features'],
                    ],
                    'social_links' => [
                        ['platform' => 'facebook', 'url' => '#'],
                        ['platform' => 'x', 'url' => '#'],
                        ['platform' => 'linkedin', 'url' => '#'],
                    ],
                ],
                'is_enabled' => true,
                'sort_order' => 8,
            ],
        ];
    }

    public static function getDefault(string $sectionKey): array
    {
        $defaults = self::defaults();
        $section = $defaults[strtolower($sectionKey)] ?? [
            'section_key' => strtolower($sectionKey),
            'title' => null,
            'subtitle' => null,
            'content' => null,
            'settings' => [],
            'is_enabled' => true,
            'sort_order' => 0,
        ];

        return $section;
    }

    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    public static function ordered(): Collection
    {
        return static::orderBy('sort_order')->orderBy('id')->get()->keyBy('section_key');
    }
}
