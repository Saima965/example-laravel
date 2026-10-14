<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-700">Content editor</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">
                    {{ ucfirst(str_replace('_', ' ', $sectionModel->section_key)) }}
                </h1>
            </div>
            <a href="{{ route('system-admin.content.index') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700">
                Back to Content
            </a>
        </div>
    </x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Please fix the following issues:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('system-admin.content.update', ['section' => $sectionModel->section_key]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Section visibility</h2>
                            <p class="text-sm text-slate-600">Enable or hide this section from the public homepage.</p>
                        </div>
                        <label class="inline-flex items-center gap-3">
                            <input type="checkbox" name="is_enabled" value="1" {{ $sectionModel->is_enabled ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm font-medium text-slate-700">Visible on homepage</span>
                        </label>
                    </div>
                </div>

                @php
                    $featureDefaults = App\Models\HomepageSection::getDefault($sectionModel->section_key)['settings']['features'] ?? [
                        ['title' => 'Discover Events Easily', 'description' => 'Browse upcoming events and find opportunities that match your interests.', 'icon' => '🔎'],
                        ['title' => 'Secure Event Registration', 'description' => 'Register with confidence through a dependable and streamlined event process.', 'icon' => '🔒'],
                        ['title' => 'Trusted Organizations', 'description' => 'Explore events from verified organizations and active communities.', 'icon' => '✅'],
                        ['title' => 'Easy Event Management', 'description' => 'Organizers can manage events, drafts, and updates from one central platform.', 'icon' => '📅'],
                    ];
                    $featureItems = $sectionModel->getSetting('features', $featureDefaults);
                    $quickLinks = $sectionModel->getSetting('quick_links', [
                        ['label' => 'Home', 'url' => '/'],
                        ['label' => 'Events', 'url' => '/events'],
                        ['label' => 'Organizations', 'url' => '/#features'],
                        ['label' => 'About Us', 'url' => '/#features'],
                    ]);
                @endphp

                @switch($sectionModel->section_key)
                    @case('hero')
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="eyebrow" class="mb-2 block text-sm font-medium text-slate-700">Eyebrow label</label>
                                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $sectionModel->getSetting('eyebrow', 'COMMUNITY EVENTS PLATFORM')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="featured_event_id" class="mb-2 block text-sm font-medium text-slate-700">Featured event ID</label>
                                <input id="featured_event_id" type="number" min="1" name="featured_event_id" value="{{ old('featured_event_id', $sectionModel->getSetting('featured_event_id')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="Optional event ID">
                            </div>
                        </div>

                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Main heading</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'Discover. Register. Experience.') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                            <textarea id="content" name="content" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('content', $sectionModel->content ?: 'Find exciting events, connect with organizations, and make every experience memorable.') }}</textarea>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="primary_button_label" class="mb-2 block text-sm font-medium text-slate-700">Primary button label</label>
                                <input id="primary_button_label" type="text" name="primary_button_label" value="{{ old('primary_button_label', $sectionModel->getSetting('primary_button_label', 'Explore Events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="primary_button_url" class="mb-2 block text-sm font-medium text-slate-700">Primary button URL</label>
                                <input id="primary_button_url" type="text" name="primary_button_url" value="{{ old('primary_button_url', $sectionModel->getSetting('primary_button_url', '/events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="secondary_button_label" class="mb-2 block text-sm font-medium text-slate-700">Secondary button label</label>
                                <input id="secondary_button_label" type="text" name="secondary_button_label" value="{{ old('secondary_button_label', $sectionModel->getSetting('secondary_button_label', 'Create an Event')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="secondary_button_url" class="mb-2 block text-sm font-medium text-slate-700">Secondary button URL</label>
                                <input id="secondary_button_url" type="text" name="secondary_button_url" value="{{ old('secondary_button_url', $sectionModel->getSetting('secondary_button_url', '/events/create')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div>
                            <label for="background_image" class="mb-2 block text-sm font-medium text-slate-700">Hero background image</label>
                            <input id="background_image" type="file" name="background_image" accept="image/png,image/jpeg,image/webp" class="block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700">
                            @if ($sectionModel->getSetting('background_image'))
                                <div class="mt-4 rounded-xl border border-slate-200 p-2">
                                    <img src="{{ Str::startsWith($sectionModel->getSetting('background_image'), 'http') ? $sectionModel->getSetting('background_image') : asset('storage/'.$sectionModel->getSetting('background_image')) }}" alt="Hero preview" class="h-36 w-full rounded-lg object-cover">
                                </div>
                                <label class="mt-3 inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" name="remove_background_image" value="1">
                                    Remove uploaded background image
                                </label>
                            @endif
                        </div>
                    @break

                    @case('event_search')
                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Section heading</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'Find your next event') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="subtitle" class="mb-2 block text-sm font-medium text-slate-700">Supporting text</label>
                            <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $sectionModel->subtitle ?: 'Search by event name, location, or category.') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="button_label" class="mb-2 block text-sm font-medium text-slate-700">Search button label</label>
                            <input id="button_label" type="text" name="button_label" value="{{ old('button_label', $sectionModel->getSetting('button_label', 'Search')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>
                    @break

                    @case('upcoming_events')
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="eyebrow" class="mb-2 block text-sm font-medium text-slate-700">Eyebrow label</label>
                                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $sectionModel->getSetting('eyebrow', 'Upcoming events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="display_limit" class="mb-2 block text-sm font-medium text-slate-700">Number of cards</label>
                                <input id="display_limit" type="number" min="1" max="12" name="display_limit" value="{{ old('display_limit', $sectionModel->getSetting('display_limit', 12)) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Heading</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'Explore what is happening next') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Supporting description</label>
                            <textarea id="content" name="content" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('content', $sectionModel->content ?? '') }}</textarea>
                        </div>

                        <div>
                            <label for="button_label" class="mb-2 block text-sm font-medium text-slate-700">Button label</label>
                            <input id="button_label" type="text" name="button_label" value="{{ old('button_label', $sectionModel->getSetting('button_label', 'View all events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_category" value="1" {{ $sectionModel->getSetting('show_category', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show category labels</span>
                            </label>
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_organization" value="1" {{ $sectionModel->getSetting('show_organization', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show organization names</span>
                            </label>
                        </div>
                    @break

                    @case('why_choose')
                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Section heading</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'A better way to discover and manage events') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="features" class="mb-2 block text-sm font-medium text-slate-700">Feature cards (JSON)</label>
                            <textarea id="features" name="features" rows="12" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 font-mono text-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('features', json_encode($featureItems, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
                        </div>
                    @break

                    @case('organizer')
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="eyebrow" class="mb-2 block text-sm font-medium text-slate-700">Eyebrow label</label>
                                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $sectionModel->getSetting('eyebrow', 'For organizers')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="button_label" class="mb-2 block text-sm font-medium text-slate-700">Button label</label>
                                <input id="button_label" type="text" name="button_label" value="{{ old('button_label', $sectionModel->getSetting('button_label', 'Create an Event')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div>
                            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Main heading</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'Host Your Next Event With Us') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                            <textarea id="content" name="content" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('content', $sectionModel->content ?: 'Create, manage, and promote your events while reaching the right audience.') }}</textarea>
                        </div>

                        <div>
                            <label for="button_url" class="mb-2 block text-sm font-medium text-slate-700">Button destination</label>
                            <input id="button_url" type="text" name="button_url" value="{{ old('button_url', $sectionModel->getSetting('button_url', '/events/create')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>
                    @break

                    @case('statistics')
                        <div class="grid gap-5 md:grid-cols-2">
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_total_events" value="1" {{ $sectionModel->getSetting('show_total_events', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show Total Events</span>
                            </label>
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_organizations" value="1" {{ $sectionModel->getSetting('show_organizations', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show Organizations</span>
                            </label>
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_registered_participants" value="1" {{ $sectionModel->getSetting('show_registered_participants', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show Registered Participants</span>
                            </label>
                            <label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 px-3 py-3">
                                <input type="checkbox" name="show_upcoming_events" value="1" {{ $sectionModel->getSetting('show_upcoming_events', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-sm font-medium text-slate-700">Show Upcoming Events</span>
                            </label>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="total_events_label" class="mb-2 block text-sm font-medium text-slate-700">Total Events label</label>
                                <input id="total_events_label" type="text" name="total_events_label" value="{{ old('total_events_label', $sectionModel->getSetting('total_events_label', 'Total Events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="organizations_label" class="mb-2 block text-sm font-medium text-slate-700">Organizations label</label>
                                <input id="organizations_label" type="text" name="organizations_label" value="{{ old('organizations_label', $sectionModel->getSetting('organizations_label', 'Organizations')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="registered_participants_label" class="mb-2 block text-sm font-medium text-slate-700">Participants label</label>
                                <input id="registered_participants_label" type="text" name="registered_participants_label" value="{{ old('registered_participants_label', $sectionModel->getSetting('registered_participants_label', 'Registered Participants')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="upcoming_events_label" class="mb-2 block text-sm font-medium text-slate-700">Upcoming Events label</label>
                                <input id="upcoming_events_label" type="text" name="upcoming_events_label" value="{{ old('upcoming_events_label', $sectionModel->getSetting('upcoming_events_label', 'Upcoming Events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>
                    @break

                    @case('cta')
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="eyebrow" class="mb-2 block text-sm font-medium text-slate-700">Eyebrow label</label>
                                <input id="eyebrow" type="text" name="eyebrow" value="{{ old('eyebrow', $sectionModel->getSetting('eyebrow', 'Ready to discover more?')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Heading</label>
                                <input id="title" type="text" name="title" value="{{ old('title', $sectionModel->title ?: 'Ready to Discover Your Next Event?') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>

                        <div>
                            <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                            <textarea id="content" name="content" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('content', $sectionModel->content ?: 'Join our event community and never miss an experience that matters.') }}</textarea>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="primary_button_label" class="mb-2 block text-sm font-medium text-slate-700">Primary button label</label>
                                <input id="primary_button_label" type="text" name="primary_button_label" value="{{ old('primary_button_label', $sectionModel->getSetting('primary_button_label', 'Explore Events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="primary_button_url" class="mb-2 block text-sm font-medium text-slate-700">Primary button URL</label>
                                <input id="primary_button_url" type="text" name="primary_button_url" value="{{ old('primary_button_url', $sectionModel->getSetting('primary_button_url', '/events')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="secondary_button_label" class="mb-2 block text-sm font-medium text-slate-700">Secondary button label</label>
                                <input id="secondary_button_label" type="text" name="secondary_button_label" value="{{ old('secondary_button_label', $sectionModel->getSetting('secondary_button_label', 'Join Now')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                            <div>
                                <label for="secondary_button_url" class="mb-2 block text-sm font-medium text-slate-700">Secondary button URL</label>
                                <input id="secondary_button_url" type="text" name="secondary_button_url" value="{{ old('secondary_button_url', $sectionModel->getSetting('secondary_button_url', '/register')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            </div>
                        </div>
                    @break

                    @case('footer')
                        <div>
                            <label for="website_name" class="mb-2 block text-sm font-medium text-slate-700">Website display name</label>
                            <input id="website_name" type="text" name="website_name" value="{{ old('website_name', $sectionModel->getSetting('website_name', 'EventFlow')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Short description</label>
                            <textarea id="content" name="content" rows="4" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('content', $sectionModel->content ?: 'Discover, register, and enjoy memorable experiences from trusted organizations and communities.') }}</textarea>
                        </div>

                        <div>
                            <label for="quick_links" class="mb-2 block text-sm font-medium text-slate-700">Quick links JSON</label>
                            <textarea id="quick_links" name="quick_links" rows="10" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 font-mono text-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('quick_links', json_encode($quickLinks, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="social_facebook_url" class="mb-2 block text-sm font-medium text-slate-700">Facebook URL</label>
                                <input id="social_facebook_url" type="text" name="social_facebook_url" value="{{ old('social_facebook_url', $sectionModel->getSetting('social_facebook_url', '')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="https://facebook.com/...">
                            </div>
                            <div>
                                <label for="social_instagram_url" class="mb-2 block text-sm font-medium text-slate-700">Instagram URL</label>
                                <input id="social_instagram_url" type="text" name="social_instagram_url" value="{{ old('social_instagram_url', $sectionModel->getSetting('social_instagram_url', '')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="https://instagram.com/...">
                            </div>
                            <div>
                                <label for="social_x_url" class="mb-2 block text-sm font-medium text-slate-700">X URL</label>
                                <input id="social_x_url" type="text" name="social_x_url" value="{{ old('social_x_url', $sectionModel->getSetting('social_x_url', '')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="https://x.com/...">
                            </div>
                            <div>
                                <label for="social_linkedin_url" class="mb-2 block text-sm font-medium text-slate-700">LinkedIn URL</label>
                                <input id="social_linkedin_url" type="text" name="social_linkedin_url" value="{{ old('social_linkedin_url', $sectionModel->getSetting('social_linkedin_url', '')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="https://linkedin.com/company/...">
                            </div>
                        </div>

                        <div>
                            <label for="copyright" class="mb-2 block text-sm font-medium text-slate-700">Footer line</label>
                            <input id="copyright" type="text" name="copyright" value="{{ old('copyright', $sectionModel->getSetting('copyright', 'Made for event communities.')) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>
                    @break
                @endswitch

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-4">
                    <a href="{{ route('system-admin.content.index') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-300">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-500">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
