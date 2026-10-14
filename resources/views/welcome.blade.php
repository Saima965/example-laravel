@php
    $stats = $stats ?? [
        'totalEvents' => 0,
        'approvedOrganizations' => 0,
        'registeredParticipants' => 0,
        'upcomingEvents' => 0,
    ];

    $heroSettings = $heroSection?->settings ?? [];
    $heroBackground = $heroSettings['background_image'] ?? 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1600&q=80';
    $heroEyebrow = $heroSettings['eyebrow'] ?? 'COMMUNITY EVENTS PLATFORM';
    $heroTitle = $heroSection?->title ?: 'Discover. Register. Experience.';
    $heroSubtitle = $heroSection?->subtitle ?: null;
    $heroDescription = $heroSection?->content ?: 'Find exciting events, connect with organizations, and make every experience memorable.';
    $heroPrimaryLabel = $heroSettings['primary_button_label'] ?? 'Explore Events';
    $heroPrimaryUrl = $heroSettings['primary_button_url'] ?? route('events.index');
    $heroSecondaryLabel = $heroSettings['secondary_button_label'] ?? 'Create an Event';
    $heroSecondaryUrl = $heroSettings['secondary_button_url'] ?? route('events.create');

    $eventSearchSettings = $eventSearchSection?->settings ?? [];
    $eventSearchButtonLabel = $eventSearchSettings['button_label'] ?? 'Search';
    $eventSearchTitle = $eventSearchSection?->title ?: 'Find your next event';
    $eventSearchSubtitle = $eventSearchSection?->subtitle ?: 'Search by event name, location, or category.';

    $upcomingSettings = $upcomingSection?->settings ?? [];
    $upcomingEyebrow = $upcomingSettings['eyebrow'] ?? 'Upcoming events';
    $upcomingTitle = $upcomingSection?->title ?: 'Explore what is happening next';
    $upcomingDescription = $upcomingSection?->content ?: null;
    $upcomingButtonLabel = $upcomingSettings['button_label'] ?? 'View all events';
    $showUpcomingCategory = $upcomingSettings['show_category'] ?? true;
    $showUpcomingOrganization = $upcomingSettings['show_organization'] ?? true;

    $whyChooseSettings = $whyChooseSection?->settings ?? [];
    $whyChooseEyebrow = $whyChooseSettings['eyebrow'] ?? 'Why choose our platform';
    $whyChooseTitle = $whyChooseSection?->title ?: 'A better way to discover and manage events';
    $featureCards = $whyChooseSettings['features'] ?? [
        ['title' => 'Discover Events Easily', 'description' => 'Browse upcoming events and find opportunities that match your interests.', 'icon' => '🔎'],
        ['title' => 'Secure Event Registration', 'description' => 'Register with confidence through a dependable and streamlined event process.', 'icon' => '🔒'],
        ['title' => 'Trusted Organizations', 'description' => 'Explore events from verified organizations and active communities.', 'icon' => '✅'],
        ['title' => 'Easy Event Management', 'description' => 'Organizers can manage events, drafts, and updates from one central platform.', 'icon' => '📅'],
    ];

    $organizerSettings = $organizerSection?->settings ?? [];
    $organizerEyebrow = $organizerSettings['eyebrow'] ?? 'For organizers';
    $organizerTitle = $organizerSection?->title ?: 'Host Your Next Event With Us';
    $organizerDescription = $organizerSection?->content ?: 'Create, manage, and promote your events while reaching the right audience.';
    $organizerButtonLabel = $organizerSettings['button_label'] ?? 'Create an Event';
    $organizerButtonUrl = $organizerSettings['button_url'] ?? route('events.create');

    $statisticsSettings = $statisticsSection?->settings ?? [];
    $statsCards = [
        ['visible' => (bool) ($statisticsSettings['show_total_events'] ?? true), 'value' => $stats['totalEvents'], 'label' => $statisticsSettings['total_events_label'] ?? 'Total Events'],
        ['visible' => (bool) ($statisticsSettings['show_organizations'] ?? true), 'value' => $stats['approvedOrganizations'], 'label' => $statisticsSettings['organizations_label'] ?? 'Organizations'],
        ['visible' => (bool) ($statisticsSettings['show_registered_participants'] ?? true), 'value' => $stats['registeredParticipants'], 'label' => $statisticsSettings['registered_participants_label'] ?? 'Registered Participants'],
        ['visible' => (bool) ($statisticsSettings['show_upcoming_events'] ?? true), 'value' => $stats['upcomingEvents'], 'label' => $statisticsSettings['upcoming_events_label'] ?? 'Upcoming Events'],
    ];

    $ctaSettings = $ctaSection?->settings ?? [];
    $ctaEyebrow = $ctaSettings['eyebrow'] ?? 'Ready to discover more?';
    $ctaTitle = $ctaSection?->title ?: 'Ready to Discover Your Next Event?';
    $ctaDescription = $ctaSection?->content ?: 'Join our event community and never miss an experience that matters.';
    $ctaPrimaryLabel = $ctaSettings['primary_button_label'] ?? 'Explore Events';
    $ctaPrimaryUrl = $ctaSettings['primary_button_url'] ?? route('events.index');
    $ctaSecondaryLabel = $ctaSettings['secondary_button_label'] ?? 'Join Now';
    $ctaSecondaryUrl = $ctaSettings['secondary_button_url'] ?? route('register');

    $footerSettings = $footerSection?->settings ?? [];
    $footerName = $footerSettings['website_name'] ?? 'EventFlow';
    $footerDescription = $footerSection?->content ?: ($footerSettings['description'] ?? 'Discover, register, and enjoy memorable experiences from trusted organizations and communities.');
    $footerQuickLinks = $footerSettings['quick_links'] ?? [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Events', 'url' => '/events'],
        ['label' => 'Organizations', 'url' => '/#features'],
        ['label' => 'About Us', 'url' => '/#features'],
    ];
    $footerSocialLinks = $footerSettings['social_links'] ?? [
        ['platform' => 'facebook', 'url' => '#'],
        ['platform' => 'x', 'url' => '#'],
        ['platform' => 'linkedin', 'url' => '#'],
    ];
    $footerCopyright = $footerSettings['copyright'] ?? 'Made for event communities.';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'EventFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased">
        @include('layouts.public-navigation')

        <main>
            @if (($heroSection?->is_enabled ?? true))
                <section class="relative isolate overflow-hidden bg-slate-900">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ is_string($heroBackground) && Str::startsWith($heroBackground, 'http') ? $heroBackground : asset('storage/' . $heroBackground) }}'); filter: saturate(1.1) brightness(0.7);"></div>
                    <div class="absolute inset-0 bg-slate-950/60"></div>

                    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8 lg:py-28">
                        <div class="max-w-2xl">
                            <span class="inline-flex items-center rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-indigo-100">
                                {{ $heroEyebrow }}
                            </span>

                            <h1 class="mt-6 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                                {{ $heroTitle }}
                            </h1>

                            @if ($heroSubtitle)
                                <p class="mt-3 text-base font-medium text-indigo-100">
                                    {{ $heroSubtitle }}
                                </p>
                            @endif

                            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-200">
                                {{ $heroDescription }}
                            </p>

                            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                                <a href="{{ $heroPrimaryUrl }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:bg-indigo-500">
                                    {{ $heroPrimaryLabel }}
                                </a>
                                @if (Route::has('events.create'))
                                    <a href="{{ $heroSecondaryUrl }}" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/5 px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white/10">
                                        {{ $heroSecondaryLabel }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="w-full max-w-[32rem] justify-self-end rounded-[1.75rem] border border-white/10 bg-white/10 p-4 shadow-2xl shadow-slate-950/40 backdrop-blur-sm sm:p-5">
                            @if ($featuredEvent)
                                <div class="rounded-[1.3rem] bg-white p-4 shadow-xl sm:p-5">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">Featured event</p>
                                    <h2 class="mt-3 text-xl font-black text-slate-900 sm:text-2xl">
                                        <a href="{{ route('events.show', $featuredEvent) }}" class="transition hover:text-indigo-700">{{ $featuredEvent->title ?: 'Untitled event' }}</a>
                                    </h2>

                                    <div class="mt-3 overflow-hidden rounded-2xl">
                                        @if ($featuredEvent->cover_image_url)
                                            <img src="{{ $featuredEvent->cover_image_url }}" alt="" class="h-36 w-full object-cover">
                                        @else
                                            <div class="flex h-32 items-center justify-center bg-indigo-50 text-indigo-600">
                                                <svg viewBox="0 0 24 24" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-4 space-y-3 text-sm text-slate-600">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-11.25a7 7 0 1 0-14 0C5 15.75 12 21 12 21Z"/><circle cx="12" cy="9.75" r="2.25"/></svg>
                                            </span>
                                            <span>{{ $featuredEvent->location ?? 'Location TBD' }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z"/></svg>
                                            </span>
                                            <span>{{ \Carbon\Carbon::parse($featuredEvent->event_date)->format('d M Y') }} · {{ ($featuredEvent->event_start_time ?: $featuredEvent->event_time) ? \Carbon\Carbon::parse($featuredEvent->event_start_time ?: $featuredEvent->event_time)->format('h:i A') : 'Time TBD' }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-indigo-600" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 19.5v-1.125A3.375 3.375 0 0 0 13.125 15h-4.5a3.375 3.375 0 0 0-3.375 3.375V19.5m11.25-11.25a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM18.75 11.25a3.75 3.75 0 0 1 3 3.675V18"/></svg>
                                            </span>
                                            <span>{{ $featuredEvent->capacity !== null ? $featuredEvent->capacity . ' max capacity' : 'Capacity not specified' }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4 flex items-center justify-between rounded-2xl bg-slate-50 p-3">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Organized by</p>
                                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $featuredEvent->organization?->name ?? 'Organization' }}</p>
                                        </div>
                                        <a href="{{ route('events.register.page', $featuredEvent) }}" class="rounded-full bg-indigo-600 px-3.5 py-1.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                            Register
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="rounded-[1.3rem] bg-white p-5 text-center shadow-xl sm:p-6">
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                                        <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                        </svg>
                                    </div>
                                    <h2 class="mt-4 text-2xl font-black text-slate-900">No upcoming events yet</h2>
                                    <p class="mt-2 text-sm text-slate-600">Check back soon for the next event.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            @if (($eventSearchSection?->is_enabled ?? true))
                <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_18px_35px_-25px_rgba(15,23,42,0.2)] sm:p-6">
                        <div class="mb-4">
                            <h2 class="text-2xl font-black tracking-tight text-slate-900">{{ $eventSearchTitle }}</h2>
                            @if ($eventSearchSubtitle)
                                <p class="mt-2 text-sm text-slate-600">{{ $eventSearchSubtitle }}</p>
                            @endif
                        </div>

                        <form method="GET" action="{{ route('events.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end">
                            <div class="flex-1">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Search by event name</label>
                                <input name="event_search" type="text" placeholder="Search events, conferences, workshops..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            </div>

                            <div class="flex-1">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Location</label>
                                <input name="location" type="text" placeholder="City or venue" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                            </div>

                            <div class="flex-1">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Category</label>
                                <select name="category" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                    <option value="">All categories</option>
                                    @foreach (\App\Models\Category::orderBy('name')->get() as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:pt-7">
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500 md:w-auto">
                                    {{ $eventSearchButtonLabel }}
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            @endif

            @if (($upcomingSection?->is_enabled ?? true))
                <section id="upcoming" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                    <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ $upcomingEyebrow }}</p>
                            <h2 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">{{ $upcomingTitle }}</h2>
                            @if ($upcomingDescription)
                                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">{{ $upcomingDescription }}</p>
                            @endif
                        </div>
                        <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                            {{ $upcomingButtonLabel }}
                        </a>
                    </div>

                    @if ($upcomingEvents->isNotEmpty())
                        @php
                            $eventCardBasisClasses = match ($upcomingEvents->count()) {
                                1 => 'basis-[84%] sm:basis-[calc((100%-1rem)/2)] lg:basis-[calc((100%-2rem)/3)] 2xl:basis-[calc((100%-3rem)/4)]',
                                2 => 'basis-[84%] sm:basis-[calc((100%-1rem)/2)] lg:basis-[calc((100%-1rem)/2)] 2xl:basis-[calc((100%-1rem)/2)]',
                                3 => 'basis-[84%] sm:basis-[calc((100%-1rem)/2)] lg:basis-[calc((100%-2rem)/3)] 2xl:basis-[calc((100%-2rem)/3)]',
                                default => 'basis-[84%] sm:basis-[calc((100%-1rem)/2)] lg:basis-[calc((100%-2rem)/3)] 2xl:basis-[calc((100%-3rem)/4)]',
                            };
                        @endphp
                        <div x-data="eventCarousel" class="flex w-full min-w-0 items-center gap-3 sm:gap-4">
                            <button type="button" aria-label="Scroll to previous events" title="Scroll to previous events" :disabled="!canScrollPrevious" @click="scroll('previous')" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-indigo-200 bg-white text-indigo-700 shadow-sm transition hover:bg-indigo-50 disabled:cursor-not-allowed disabled:opacity-35">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/></svg>
                            </button>

                            <div x-ref="track" role="region" aria-label="Upcoming events carousel" tabindex="0" @scroll.debounce.100ms="updateScrollState()" @keydown.left.prevent="scroll('previous')" @keydown.right.prevent="scroll('next')" class="event-carousel-track flex min-w-0 flex-1 snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth py-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                                @foreach ($upcomingEvents as $event)
                                    @php
                                        $eventStartTime = $event->event_start_time ?: $event->event_time;
                                    @endphp
                                    <article x-ref="card" class="group flex {{ $eventCardBasisClasses }} max-w-[22rem] shrink-0 snap-start flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_12px_28px_-24px_rgba(15,23,42,0.45)] transition hover:border-indigo-200 hover:shadow-md">
                                        <a href="{{ route('events.show', $event) }}" class="relative block h-28 shrink-0 overflow-hidden bg-indigo-50">
                                            @if ($event->cover_image_url)
                                                <img src="{{ $event->cover_image_url }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                            @else
                                                <span class="flex h-full w-full items-center justify-center text-indigo-600">
                                                    <svg viewBox="0 0 24 24" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z"/></svg>
                                                </span>
                                            @endif
                                        </a>

                                        <div class="flex min-h-[13rem] flex-1 flex-col p-3.5">
                                            <div class="flex min-h-4 items-center justify-between gap-2">
                                                @if ($showUpcomingCategory && $event->category)
                                                    <span class="truncate rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide text-indigo-700">{{ $event->category->name }}</span>
                                                @else
                                                    <span></span>
                                                @endif
                                                <span class="shrink-0 text-xs font-semibold text-slate-500">{{ \Carbon\Carbon::parse($event->event_date)->format('D, M j') }}</span>
                                            </div>

                                            <h3 class="mt-2 line-clamp-2 min-h-10 text-sm font-bold leading-5 text-slate-900">
                                                <a href="{{ route('events.show', $event) }}" class="transition hover:text-indigo-700">{{ $event->title ?: 'Untitled event' }}</a>
                                            </h3>
                                            @if ($showUpcomingOrganization)
                                                <p class="mt-1 truncate text-xs font-medium text-indigo-700">{{ $event->organization?->name ?? 'Organization' }}</p>
                                            @endif

                                            <div class="mt-2 space-y-1 text-xs text-slate-600">
                                                <p class="flex items-center gap-2">
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="8.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v4.75l3 1.75"/></svg>
                                                    <span>{{ $eventStartTime ? \Carbon\Carbon::parse($eventStartTime)->format('g:i A') : 'Time TBD' }}</span>
                                                </p>
                                                <p class="flex items-center gap-2">
                                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-11.25a7 7 0 1 0-14 0C5 15.75 12 21 12 21Z"/><circle cx="12" cy="9.75" r="2.25"/></svg>
                                                    <span class="truncate">{{ $event->location ?? 'Location TBD' }}</span>
                                                </p>
                                            </div>

                                            <div class="mt-auto flex gap-2 pt-3">
                                                <a href="{{ route('events.show', $event) }}" class="inline-flex min-h-8 flex-1 items-center justify-center rounded-lg border border-slate-200 px-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700">View Details</a>
                                                <a href="{{ route('events.register.page', $event) }}" class="inline-flex min-h-8 flex-1 items-center justify-center rounded-lg bg-indigo-600 px-2 text-xs font-semibold text-white transition hover:bg-indigo-500">Register Now</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <button type="button" aria-label="Scroll to next events" title="Scroll to next events" :disabled="!canScrollNext" @click="scroll('next')" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-indigo-200 bg-white text-indigo-700 shadow-sm transition hover:bg-indigo-50 disabled:cursor-not-allowed disabled:opacity-35">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center rounded-[1.75rem] border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                                <svg viewBox="0 0 24 24" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </div>
                            <h3 class="mt-6 text-2xl font-bold text-slate-900">No upcoming events yet</h3>
                            <p class="mt-3 max-w-md text-sm leading-6 text-slate-600">There are currently no published upcoming events in the database. Please check back later.</p>
                            <a href="{{ route('events.index') }}" class="mt-6 inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                Explore all events
                            </a>
                        </div>
                    @endif
                </section>
            @endif

            @if (($whyChooseSection?->is_enabled ?? true))
                <section id="features" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                    <div class="mb-10 text-center">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ $whyChooseEyebrow }}</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">{{ $whyChooseTitle }}</h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($featureCards as $feature)
                            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-[0_16px_30px_-24px_rgba(15,23,42,0.4)] transition hover:-translate-y-1 hover:shadow-[0_24px_38px_-25px_rgba(79,70,229,0.4)]">
                                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl shadow-sm">{{ $feature['icon'] ?? '✨' }}</div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $feature['title'] ?? 'Feature' }}</h3>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $feature['description'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if (($organizerSection?->is_enabled ?? true))
                <section class="bg-[linear-gradient(135deg,#eef2ff_0%,#f8fafc_100%)] py-16">
                    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:px-8">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">{{ $organizerEyebrow }}</p>
                            <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">{{ $organizerTitle }}</h2>
                            <p class="mt-4 max-w-xl text-lg leading-8 text-slate-600">
                                {{ $organizerDescription }}
                            </p>
                            @if (Route::has('events.create'))
                                <a href="{{ $organizerButtonUrl }}" class="mt-8 inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500">
                                    {{ $organizerButtonLabel }}
                                </a>
                            @endif
                        </div>

                        <div class="rounded-[1.8rem] border border-indigo-100 bg-white p-6 shadow-[0_20px_40px_-26px_rgba(79,70,229,0.35)]">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Event listing</p>
                                        <p class="mt-1 font-semibold text-slate-800">Reach more attendees</p>
                                    </div>
                                    <span class="text-2xl">📣</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Manage quickly</p>
                                        <p class="mt-1 font-semibold text-slate-800">Drafts and updates</p>
                                    </div>
                                    <span class="text-2xl">⚡</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.15em] text-slate-500">Build trust</p>
                                        <p class="mt-1 font-semibold text-slate-800">Verified organizations</p>
                                    </div>
                                    <span class="text-2xl">🤝</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @if (($statisticsSection?->is_enabled ?? true))
                <section class="bg-slate-900 py-16 text-white">
                    <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:grid-cols-2 sm:px-6 xl:grid-cols-4 xl:px-8">
                        @foreach ($statsCards as $stat)
                            @if ($stat['visible'])
                                <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-6 text-center shadow-xl shadow-slate-950/20">
                                    <p class="text-3xl font-black text-white sm:text-4xl">{{ $stat['value'] }}</p>
                                    <p class="mt-2 text-sm font-medium uppercase tracking-[0.18em] text-slate-300">{{ strtoupper($stat['label']) }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            @if (($ctaSection?->is_enabled ?? true))
                <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                    <div class="rounded-[2rem] bg-[linear-gradient(135deg,#0f172a_0%,#111827_40%,#1d4ed8_100%)] px-6 py-12 text-center text-white shadow-[0_28px_55px_-30px_rgba(30,64,175,0.7)] sm:px-10">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-200">{{ $ctaEyebrow }}</p>
                        <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">{{ $ctaTitle }}</h2>
                        <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-200">
                            {{ $ctaDescription }}
                        </p>

                        <div class="mt-8 flex flex-col justify-center gap-4 sm:flex-row">
                            <a href="{{ $ctaPrimaryUrl }}" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-base font-semibold text-indigo-700 transition hover:bg-slate-100">
                                {{ $ctaPrimaryLabel }}
                            </a>
                            <a href="{{ $ctaSecondaryUrl }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/5 px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white/10">
                                {{ $ctaSecondaryLabel }}
                            </a>
                        </div>
                    </div>
                </section>
            @endif
        </main>

        @if (($footerSection?->is_enabled ?? true))
            <footer class="bg-slate-950 text-slate-300">
                <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.2fr_0.8fr_0.8fr_0.8fr] lg:px-8">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-500/15 text-indigo-300 ring-1 ring-indigo-400/30">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </span>
                            <span class="text-xl font-black text-white">{{ $footerName }}</span>
                        </div>
                        <p class="mt-4 max-w-xs text-sm leading-6 text-slate-400">
                            {{ $footerDescription }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-200">Quick Links</h3>
                        <ul class="mt-4 space-y-3 text-sm text-slate-400">
                            @foreach ($footerQuickLinks as $link)
                                <li><a href="{{ $link['url'] ?? '#' }}" class="transition hover:text-white">{{ $link['label'] ?? 'Link' }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-200">Account</h3>
                        <ul class="mt-4 space-y-3 text-sm text-slate-400">
                            @if (Route::has('login'))
                                <li><a href="{{ route('login') }}" class="transition hover:text-white">Login</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li><a href="{{ route('register') }}" class="transition hover:text-white">Register</a></li>
                            @endif
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-200">Follow Us</h3>
                        <div class="mt-4 flex gap-3">
                            @foreach ($footerSocialLinks as $social)
                                @php $platform = strtolower($social['platform'] ?? 'link'); @endphp
                                @if ($platform === 'facebook')
                                    <a href="{{ $social['url'] ?? '#' }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">f</a>
                                @elseif ($platform === 'x' || $platform === 'twitter')
                                    <a href="{{ $social['url'] ?? '#' }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">x</a>
                                @elseif ($platform === 'instagram')
                                    <a href="{{ $social['url'] ?? '#' }}" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-slate-200 transition hover:border-indigo-400 hover:text-white">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                                            <rect x="3" y="3" width="18" height="18" rx="5" />
                                            <circle cx="12" cy="12" r="4" />
                                            <circle cx="18" cy="6" r="1" fill="currentColor" stroke="none" />
                                        </svg>
                                    </a>
                                @elseif ($platform === 'linkedin')
                                    <a href="{{ $social['url'] ?? '#' }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">in</a>
                                @else
                                    <a href="{{ $social['url'] ?? '#' }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">•</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-800">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 text-sm text-slate-400 sm:px-6 lg:px-8">
                        <p>© {{ date('Y') }} {{ $footerName }}. All rights reserved.</p>
                        <p>{{ $footerCopyright }}</p>
                    </div>
                </div>
            </footer>
        @endif
    </body>
</html>
