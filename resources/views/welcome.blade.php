@php
    $featuredEvent = $upcomingEvents->first();
    $stats = $stats ?? [
        'totalEvents' => 0,
        'approvedOrganizations' => 0,
        'registeredParticipants' => 0,
        'upcomingEvents' => 0,
    ];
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
        <header class="bg-white/90 shadow-sm backdrop-blur-sm sticky top-0 z-40">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 ring-1 ring-indigo-200">
                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-lg font-black tracking-tight text-slate-900">EventFlow</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Event Platform</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="{{ url('/') }}" class="transition hover:text-indigo-600">Home</a>
                    <a href="#upcoming" class="transition hover:text-indigo-600">Events</a>
                    <a href="#features" class="transition hover:text-indigo-600">About</a>
                    @if (Route::has('organization.register'))
                        <a href="{{ route('organization.register') }}" class="transition hover:text-indigo-600">Organizations</a>
                    @endif
                </nav>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                            Login
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                            User Registration
                        </a>
                    @endif

                    @if (Route::has('organization.register'))
                        <a href="{{ route('organization.register') }}" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500">
                            Organization Registration
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <main>
            <section class="relative isolate overflow-hidden bg-slate-900">
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1600&q=80'); filter: saturate(1.1) brightness(0.7);"></div>
                <div class="absolute inset-0 bg-slate-950/60"></div>

                <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8 lg:py-28">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-indigo-100">
                            Community events platform
                        </span>

                        <h1 class="mt-6 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Discover. Register. Experience.
                        </h1>

                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-200">
                            Find exciting events, connect with organizations, and make every experience memorable.
                        </p>

                        <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                            <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-500/30 transition hover:bg-indigo-500">
                                Explore Events
                            </a>
                            @if (Route::has('events.create'))
                                <a href="{{ route('events.create') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/5 px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white/10">
                                    Create an Event
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-white/10 bg-white/10 p-5 shadow-2xl shadow-slate-950/40 backdrop-blur-sm sm:p-6">
                        @if ($featuredEvent)
                            <div class="rounded-[1.3rem] bg-white p-5 shadow-xl sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">Featured event</p>
                                <h2 class="mt-4 text-2xl font-black text-slate-900">{{ $featuredEvent->title }}</h2>

                                <div class="mt-5 space-y-4 text-sm text-slate-600">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">📍</span>
                                        <span>{{ $featuredEvent->location ?? 'Location TBD' }}</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">📅</span>
                                        <span>{{ \Carbon\Carbon::parse($featuredEvent->event_date)->format('d M Y') }} • {{ $featuredEvent->event_time ? \Carbon\Carbon::parse($featuredEvent->event_time)->format('h:i A') : 'Time TBD' }}</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">👥</span>
                                        <span>{{ $featuredEvent->capacity ? $featuredEvent->capacity . ' max capacity' : 'Capacity not specified' }}</span>
                                    </div>
                                </div>

                                <div class="mt-6 flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Organized by</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $featuredEvent->organization?->name ?? 'Organization' }}</p>
                                    </div>
                                    <a href="{{ route('register') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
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
                                <h2 class="mt-4 text-2xl font-black text-slate-900">No upcoming events</h2>
                                <p class="mt-2 text-sm text-slate-600">There are no published events yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_18px_35px_-25px_rgba(15,23,42,0.2)] sm:p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-end">
                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Search by event name</label>
                            <input type="text" placeholder="Search events, conferences, workshops..." class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        </div>

                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Location</label>
                            <input type="text" placeholder="City or venue" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 placeholder:text-slate-400 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                        </div>

                        <div class="flex-1">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Category</label>
                            <select class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm text-slate-700 focus:border-indigo-300 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                <option>All categories</option>
                                <option>Technology</option>
                                <option>Business</option>
                                <option>Education</option>
                                <option>Workshop</option>
                                <option>Seminar</option>
                                <option>Cultural</option>
                                <option>Sports</option>
                                <option>Conference</option>
                            </select>
                        </div>

                        <div class="md:pt-7">
                            <button type="button" class="inline-flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500 md:w-auto">
                                Search
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section id="upcoming" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Upcoming events</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Explore what is happening next</h2>
                    </div>
                    <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                        View all events
                    </a>
                </div>

                @if ($upcomingEvents->isNotEmpty())
                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($upcomingEvents as $event)
                            <article class="group overflow-hidden rounded-[1.6rem] border border-slate-200 bg-white shadow-[0_16px_30px_-24px_rgba(15,23,42,0.45)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_40px_-24px_rgba(79,70,229,0.35)]">
                                <div class="overflow-hidden">
                                    @if ($event->cover_image_path)
                                        <img src="{{ asset('storage/' . $event->cover_image_path) }}" alt="{{ $event->title }}" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                                    @else
                                        <div class="flex h-52 w-full items-center justify-center bg-gradient-to-br from-indigo-100 via-white to-slate-100 text-indigo-600">
                                            <svg viewBox="0 0 24 24" class="h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-6">
                                    <div class="mb-4 flex items-center justify-between gap-3 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">
                                        <span>{{ $event->organization?->name ?? 'Organization' }}</span>
                                        <span>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-2xl font-bold tracking-tight text-slate-900">{{ $event->title }}</h3>
                                    <p class="mt-2 text-sm font-medium text-indigo-600">{{ $event->organization?->name ?? 'Organization' }}</p>

                                    <div class="mt-4 space-y-2 text-sm text-slate-600">
                                        <div class="flex items-center gap-2"><span>🕒</span><span>{{ $event->event_time ? \Carbon\Carbon::parse($event->event_time)->format('h:i A') : 'Time TBD' }}</span></div>
                                        <div class="flex items-center gap-2"><span>📍</span><span>{{ $event->location ?? 'Location TBD' }}</span></div>
                                        <div class="flex items-center gap-2"><span>👥</span><span>{{ $event->capacity ? $event->capacity . ' max capacity' : 'Capacity not specified' }}</span></div>
                                    </div>

                                    <p class="mt-4 text-sm leading-6 text-slate-600">{{ $event->description ?: 'No description provided for this event yet.' }}</p>

                                    <div class="mt-6 flex gap-3">
                                        <a href="{{ route('events.index') }}" class="inline-flex flex-1 items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:text-indigo-600">
                                            View Details
                                        </a>
                                        <a href="{{ route('register') }}" class="inline-flex flex-1 items-center justify-center rounded-full bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                                            Register Now
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-[1.75rem] border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                            <svg viewBox="0 0 24 24" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-bold text-slate-900">No upcoming events available</h3>
                        <p class="mt-3 max-w-md text-sm leading-6 text-slate-600">There are currently no published upcoming events in the database. Please check back later.</p>
                        <a href="{{ route('events.index') }}" class="mt-6 inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">
                            Explore all events
                        </a>
                    </div>
                @endif
            </section>

            <section id="features" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="mb-10 text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Why choose our platform</p>
                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">A better way to discover and manage events</h2>
                </div>

                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-[0_16px_30px_-24px_rgba(15,23,42,0.4)] transition hover:-translate-y-1 hover:shadow-[0_24px_38px_-25px_rgba(79,70,229,0.4)]">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl shadow-sm">🔎</div>
                        <h3 class="text-xl font-bold text-slate-900">Discover Events Easily</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Browse upcoming events and find opportunities that match your interests.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-[0_16px_30px_-24px_rgba(15,23,42,0.4)] transition hover:-translate-y-1 hover:shadow-[0_24px_38px_-25px_rgba(79,70,229,0.4)]">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl shadow-sm">🔒</div>
                        <h3 class="text-xl font-bold text-slate-900">Secure Event Registration</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Register with confidence through a dependable and streamlined event process.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-[0_16px_30px_-24px_rgba(15,23,42,0.4)] transition hover:-translate-y-1 hover:shadow-[0_24px_38px_-25px_rgba(79,70,229,0.4)]">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl shadow-sm">✅</div>
                        <h3 class="text-xl font-bold text-slate-900">Trusted Organizations</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Explore events from verified organizations and active communities.</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-[0_16px_30px_-24px_rgba(15,23,42,0.4)] transition hover:-translate-y-1 hover:shadow-[0_24px_38px_-25px_rgba(79,70,229,0.4)]">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl shadow-sm">📅</div>
                        <h3 class="text-xl font-bold text-slate-900">Easy Event Management</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">Organizers can manage events, drafts, and updates from one central platform.</p>
                    </div>
                </div>
            </section>

            <section class="bg-[linear-gradient(135deg,#eef2ff_0%,#f8fafc_100%)] py-16">
                <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:px-8">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">For organizers</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Host Your Next Event With Us</h2>
                        <p class="mt-4 max-w-xl text-lg leading-8 text-slate-600">
                            Create, manage, and promote your events while reaching the right audience.
                        </p>
                        @if (Route::has('events.create'))
                            <a href="{{ route('events.create') }}" class="mt-8 inline-flex items-center justify-center rounded-full bg-indigo-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-500">
                                Create an Event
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

            <section class="bg-slate-900 py-16 text-white">
                <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:grid-cols-2 sm:px-6 xl:grid-cols-4 xl:px-8">
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-6 text-center shadow-xl shadow-slate-950/20">
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ $stats['totalEvents'] }}</p>
                        <p class="mt-2 text-sm font-medium uppercase tracking-[0.18em] text-slate-300">Total Events</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-6 text-center shadow-xl shadow-slate-950/20">
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ $stats['approvedOrganizations'] }}</p>
                        <p class="mt-2 text-sm font-medium uppercase tracking-[0.18em] text-slate-300">Organizations</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-6 text-center shadow-xl shadow-slate-950/20">
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ $stats['registeredParticipants'] }}</p>
                        <p class="mt-2 text-sm font-medium uppercase tracking-[0.18em] text-slate-300">Registered Participants</p>
                    </div>
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-6 text-center shadow-xl shadow-slate-950/20">
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ $stats['upcomingEvents'] }}</p>
                        <p class="mt-2 text-sm font-medium uppercase tracking-[0.18em] text-slate-300">Upcoming Events</p>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="rounded-[2rem] bg-[linear-gradient(135deg,#0f172a_0%,#111827_40%,#1d4ed8_100%)] px-6 py-12 text-center text-white shadow-[0_28px_55px_-30px_rgba(30,64,175,0.7)] sm:px-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-200">Ready to discover more?</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">Ready to Discover Your Next Event?</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-200">
                        Join our event community and never miss an experience that matters.
                    </p>

                    <div class="mt-8 flex flex-col justify-center gap-4 sm:flex-row">
                        <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3.5 text-base font-semibold text-indigo-700 transition hover:bg-slate-100">
                            Explore Events
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full border border-white/25 bg-white/5 px-6 py-3.5 text-base font-semibold text-white transition hover:bg-white/10">
                            Join Now
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-slate-950 text-slate-300">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.2fr_0.8fr_0.8fr_0.8fr] lg:px-8">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-500/15 text-indigo-300 ring-1 ring-indigo-400/30">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M8 3v3M16 3v3M4 9h16M5 6h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </span>
                        <span class="text-xl font-black text-white">EventFlow</span>
                    </div>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-slate-400">
                        Discover, register, and enjoy memorable experiences from trusted organizations and communities.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-200">Quick Links</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        <li><a href="{{ url('/') }}" class="transition hover:text-white">Home</a></li>
                        <li><a href="#upcoming" class="transition hover:text-white">Events</a></li>
                        <li><a href="#categories" class="transition hover:text-white">Organizations</a></li>
                        <li><a href="#features" class="transition hover:text-white">About Us</a></li>
                        <li><a href="#" class="transition hover:text-white">Contact</a></li>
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
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">f</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">x</a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 bg-slate-900 text-sm font-semibold text-slate-200 transition hover:border-indigo-400 hover:text-white">in</a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 text-sm text-slate-400 sm:px-6 lg:px-8">
                    <p>© {{ date('Y') }} EventFlow. All rights reserved.</p>
                    <p>Made for event communities.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
