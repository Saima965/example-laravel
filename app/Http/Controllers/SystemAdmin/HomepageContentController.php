<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomepageSectionRequest;
use App\Models\HomepageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomepageContentController extends Controller
{
    public function index(): View
    {
        $sections = HomepageSection::ordered();

        $sectionCards = [
            ['key' => 'hero', 'label' => 'Hero Section', 'description' => 'Manage the home headline, description, background image, and buttons.'],
            ['key' => 'event_search', 'label' => 'Event Search Section', 'description' => 'Update the search heading, helper text, and search controls.'],
            ['key' => 'upcoming_events', 'label' => 'Upcoming Events Section', 'description' => 'Adjust event section copy and display limits while keeping live event data connected.'],
            ['key' => 'why_choose', 'label' => 'Why Choose Our Platform', 'description' => 'Customize the platform value statements and feature cards.'],
            ['key' => 'organizer', 'label' => 'Organizer Section', 'description' => 'Update the organizer callout, CTA, and visibility.'],
            ['key' => 'statistics', 'label' => 'Statistics Section', 'description' => 'Control which stats appear without changing real database totals.'],
            ['key' => 'cta', 'label' => 'Call-to-Action Section', 'description' => 'Manage the CTA heading, message, and action buttons.'],
            ['key' => 'footer', 'label' => 'Footer Section', 'description' => 'Update quick links, social URLs, and copyright messaging.'],
        ];

        return view('system-admin.content.index', compact('sections', 'sectionCards'));
    }

    public function edit(string $section): View
    {
        $sectionModel = HomepageSection::firstOrCreate(
            ['section_key' => $section],
            HomepageSection::getDefault($section)
        );

        return view('system-admin.content.edit', compact('sectionModel'));
    }

    public function update(HomepageSectionRequest $request, string $section): RedirectResponse
    {
        $sectionModel = HomepageSection::firstOrCreate(
            ['section_key' => $section],
            HomepageSection::getDefault($section)
        );

        $settings = is_array($sectionModel->settings) ? $sectionModel->settings : [];

        $fieldKeys = [
            'eyebrow',
            'heading',
            'description',
            'background_image',
            'primary_button_label',
            'primary_button_url',
            'secondary_button_label',
            'secondary_button_url',
            'button_label',
            'button_url',
            'featured_event_id',
            'display_limit',
            'show_category',
            'show_organization',
            'show_total_events',
            'show_organizations',
            'show_registered_participants',
            'show_upcoming_events',
            'total_events_label',
            'organizations_label',
            'registered_participants_label',
            'upcoming_events_label',
            'website_name',
            'copyright',
            'social_facebook_url',
            'social_instagram_url',
            'social_x_url',
            'social_linkedin_url',
            'quick_link_1_label',
            'quick_link_1_url',
            'quick_link_2_label',
            'quick_link_2_url',
            'quick_link_3_label',
            'quick_link_3_url',
            'quick_link_4_label',
            'quick_link_4_url',
        ];

        foreach ($fieldKeys as $fieldKey) {
            if ($request->has($fieldKey)) {
                $settings[$fieldKey] = $request->input($fieldKey);
            }
        }

        if ($request->hasFile('background_image')) {
            $uploadedImage = $request->file('background_image');
            $settings['background_image'] = $uploadedImage->store('homepage', 'public');
        }

        if ($request->boolean('remove_background_image')) {
            $settings['background_image'] = null;
        }

        if ($request->filled('website_name')) {
            $settings['website_name'] = $request->input('website_name');
        }

        if ($request->has('features')) {
            $decodedFeatures = json_decode((string) $request->input('features'), true);
            if (is_array($decodedFeatures)) {
                $settings['features'] = $decodedFeatures;
            }
        }

        if ($request->has('quick_links')) {
            $decodedLinks = json_decode((string) $request->input('quick_links'), true);
            if (is_array($decodedLinks)) {
                $settings['quick_links'] = array_values(array_map(function ($link) {
                    if (! is_array($link)) {
                        return ['label' => 'Link', 'url' => '#'];
                    }

                    $destination = $link['destination'] ?? $link['url'] ?? '';

                    return [
                        'label' => trim((string) ($link['label'] ?? 'Link')) !== '' ? trim((string) $link['label']) : 'Link',
                        'url' => trim((string) $destination),
                    ];
                }, $decodedLinks));
            }
        }

        $socialLinks = [];
        foreach (['facebook' => 'social_facebook_url', 'instagram' => 'social_instagram_url', 'x' => 'social_x_url', 'linkedin' => 'social_linkedin_url'] as $platform => $field) {
            $value = trim((string) $request->input($field, ''));

            if ($value !== '') {
                $socialLinks[] = ['platform' => $platform, 'url' => $value];
            }
        }

        if ($request->has('social_facebook_url') || $request->has('social_instagram_url') || $request->has('social_x_url') || $request->has('social_linkedin_url')) {
            $settings['social_links'] = $socialLinks;
        }

        $sectionModel->fill([
            'title' => $request->input('title', $sectionModel->title),
            'subtitle' => $request->input('subtitle', $sectionModel->subtitle),
            'content' => $request->input('content', $sectionModel->content),
            'settings' => $settings,
            'is_enabled' => $request->boolean('is_enabled'),
            'sort_order' => $request->input('sort_order', $sectionModel->sort_order),
        ]);

        $sectionModel->save();

        return redirect()->route('system-admin.content.index')->with('success', ucfirst(str_replace('_', ' ', $section)).' content updated successfully.');
    }
}
