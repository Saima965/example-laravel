<?php

namespace App\Http\Requests;

use App\Rules\SafeUrl;
use Illuminate\Foundation\Http\FormRequest;

class HomepageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('system_admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:2000'],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_button_label' => ['nullable', 'string', 'max:80'],
            'primary_button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'secondary_button_label' => ['nullable', 'string', 'max:80'],
            'secondary_button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'button_label' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'featured_event_id' => ['nullable', 'integer', 'exists:events,id'],
            'display_limit' => ['nullable', 'integer', 'min:1', 'max:12'],
            'show_category' => ['nullable', 'boolean'],
            'show_organization' => ['nullable', 'boolean'],
            'show_total_events' => ['nullable', 'boolean'],
            'show_organizations' => ['nullable', 'boolean'],
            'show_registered_participants' => ['nullable', 'boolean'],
            'show_upcoming_events' => ['nullable', 'boolean'],
            'total_events_label' => ['nullable', 'string', 'max:80'],
            'organizations_label' => ['nullable', 'string', 'max:80'],
            'registered_participants_label' => ['nullable', 'string', 'max:80'],
            'upcoming_events_label' => ['nullable', 'string', 'max:80'],
            'website_name' => ['nullable', 'string', 'max:120'],
            'copyright' => ['nullable', 'string', 'max:255'],
            'social_facebook_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'social_instagram_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'social_x_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'social_linkedin_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'features' => ['nullable', 'string'],
            'quick_links' => ['nullable', 'json'],
            'quick_link_1_label' => ['nullable', 'string', 'max:80'],
            'quick_link_1_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'quick_link_2_label' => ['nullable', 'string', 'max:80'],
            'quick_link_2_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'quick_link_3_label' => ['nullable', 'string', 'max:80'],
            'quick_link_3_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'quick_link_4_label' => ['nullable', 'string', 'max:80'],
            'quick_link_4_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'settings' => ['nullable', 'array'],
            'is_enabled' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if (! $this->has('quick_links') || ! is_string($this->input('quick_links'))) {
                    return;
                }

                $decodedLinks = json_decode((string) $this->input('quick_links'), true);

                if (! is_array($decodedLinks)) {
                    $validator->errors()->add('quick_links', 'Quick links JSON must be an array of objects with label and url/destination values.');

                    return;
                }

                foreach ($decodedLinks as $index => $link) {
                    if (! is_array($link)) {
                        $validator->errors()->add('quick_links', 'Quick link '.($index + 1).' must be an object.');

                        continue;
                    }

                    $label = trim((string) ($link['label'] ?? ''));
                    $destination = $link['destination'] ?? $link['url'] ?? null;

                    if ($label === '') {
                        $validator->errors()->add('quick_links', 'Each quick link requires a label.');
                    }

                    if (! is_string($destination) || trim($destination) === '') {
                        $validator->errors()->add('quick_links', 'Each quick link requires a destination.');

                        continue;
                    }

                    $destination = trim($destination);

                    if (! (new SafeUrl)->passes('quick_links', $destination)) {
                        $validator->errors()->add('quick_links', 'Quick link "'.$label.'" has an invalid destination.');
                    }
                }
            },
        ];
    }
}
