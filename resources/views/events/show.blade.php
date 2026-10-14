<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-indigo-600">Event details</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->title }}</h2>
            </div>
            <a href="{{ route('events.index') }}"
                class="inline-flex items-center justify-center rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-500">
                Back to Events
            </a>
        </div>
    </x-slot>

    @php
        $formatDate = fn ( $date ) => $date ? \Carbon\Carbon::parse( $date )->format( 'F j, Y' ) : 'Not specified';
        $formatTime = fn ( $time ) => $time ? \Carbon\Carbon::parse( $time )->format( 'g:i A' ) : 'Not specified';
        $registeredCount = $event->registrants->count();
        $availableSeats = $event->capacity === null ? null : max( 0, $event->capacity - $registeredCount );
        $progress = $event->capacity ? min( 100, round( ( $registeredCount / $event->capacity ) * 100 ) ) : 0;
        $statusLabel = ucfirst( str_replace( '_', ' ', $event->status ?? 'pending' ) );
    @endphp

    <div class="py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="relative overflow-hidden bg-gray-100">
                    @if ( $event->cover_image_path )
                        <img src="{{ asset( 'storage/' . $event->cover_image_path ) }}"
                            alt="{{ $event->title }} cover image"
                            class="h-72 w-full object-cover sm:h-96">
                    @else
                        <div class="flex h-72 items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 sm:h-96">
                            <div class="text-center text-gray-500">
                                <svg class="mx-auto h-14 w-14 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                    <path d="M4 7h16M8 2v4m8-4v4M8 13h8M8 17h5"></path>
                                </svg>
                                <p class="mt-3 text-sm font-medium">No cover image available</p>
                            </div>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-950/70 via-gray-900/10 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3">
                            @if ( $event->category )
                                <span class="rounded-full bg-white/15 px-3 py-1 text-sm font-medium text-white ring-1 ring-white/30 backdrop-blur">
                                    {{ $event->category->name }}
                                </span>
                            @endif
                            <span class="rounded-full bg-indigo-600 px-3 py-1 text-sm font-semibold text-white">
                                {{ $statusLabel }}
                            </span>
                        </div>
                        <h1 class="mt-4 max-w-4xl text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            {{ $event->title }}
                        </h1>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-7 lg:grid-cols-4">
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Date</p>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ $formatDate( $event->event_date ) }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Start time</p>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ $formatTime( $event->event_start_time ?? $event->event_time ) }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">End time</p>
                        <p class="mt-2 text-sm font-semibold text-gray-900">{{ $formatTime( $event->event_end_time ?? $event->event_time ) }}</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Location</p>
                        <p class="mt-2 text-sm font-semibold leading-6 text-gray-900">{{ $event->location }}</p>
                    </div>
                </div>
            </section>

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start">
                <div class="space-y-8">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">About this event</p>
                                <h2 class="text-2xl font-semibold text-gray-900">Event overview</h2>
                            </div>
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-700">{{ $statusLabel }}</span>
                        </div>
                        <p class="mt-5 whitespace-pre-line text-base leading-7 text-gray-700">
                            {{ $event->description ?: 'No description provided.' }}
                        </p>
                    </section>

                    @if ( $event->activities->isNotEmpty() )
                        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                            <div class="mb-6">
                                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Schedule</p>
                                <h2 class="text-2xl font-semibold text-gray-900">Event activities</h2>
                            </div>
                            <ol class="relative space-y-5 border-l border-indigo-200 pl-6">
                                @foreach ( $event->activities as $activity )
                                    <li class="relative">
                                        <span class="absolute -left-3 top-5 h-3 w-3 rounded-full bg-indigo-600 ring-4 ring-white"></span>
                                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5">
                                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $formatTime( $activity->start_time ) }} - {{ $formatTime( $activity->end_time ) }}</p>
                                                    <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ $activity->title }}</h3>
                                                </div>
                                                @if ( $activity->description )
                                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-medium text-gray-600">Activity</span>
                                                @endif
                                            </div>
                                            @if ( $activity->description )
                                                <p class="mt-3 whitespace-pre-line text-sm leading-6 text-gray-700">{{ $activity->description }}</p>
                                            @endif
                                            @if ( $activity->attachment_path )
                                                <a href="{{ asset( 'storage/' . $activity->attachment_path ) }}"
                                                    target="_blank" rel="noopener"
                                                    class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"></path>
                                                    </svg>
                                                    Download attachment
                                                </a>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endif

                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Organized by</p>
                        <h2 class="text-2xl font-semibold text-gray-900">Organization</h2>
                        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-gray-50 p-5 sm:flex-row sm:items-center">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-lg font-bold text-indigo-700">
                                {{ strtoupper( substr( $event->organization?->name ?? 'Organization', 0, 1 ) ) }}
                            </div>
                            <div>
                                <p class="text-lg font-semibold text-gray-900">{{ $event->organization?->name ?? 'No organization' }}</p>
                                @if ( $event->organization?->description )
                                    <p class="mt-1 text-sm leading-6 text-gray-600">{{ $event->organization->description }}</p>
                                @endif
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="space-y-6 lg:sticky lg:top-6">
                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Registration</p>
                                <h2 class="text-xl font-semibold text-gray-900">Reserve your place</h2>
                            </div>
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-700">
                                {{ $event->capacity ?? 'Unlimited' }}
                            </span>
                        </div>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Registered</span>
                                <span class="font-semibold text-gray-900">{{ $registeredCount }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Available</span>
                                <span class="font-semibold text-gray-900">
                                    {{ $availableSeats === null ? 'Unlimited' : ( $availableSeats > 0 ? $availableSeats . ' seats' : 'Event full' ) }}
                                </span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                                    @style( [ 'width' => $progress . '%' ] )>
                                </div>
                            </div>
                        </div>

                        @if ( Auth::id() === null || Auth::user()->can( 'register for events' ) )
                            @if ( $isRegistered )
                                <div class="mt-6 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-700">
                                    You are registered for this event.
                                </div>
                            @elseif ( Auth::id() === null )
                                <a href="{{ route( 'events.register.page', $event ) }}"
                                    class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                                    Register Now
                                </a>
                            @else
                                <form method="POST" action="{{ route( 'events.register', $event ) }}">
                                    @csrf
                                    <button type="submit"
                                        class="mt-6 inline-flex w-full items-center justify-center rounded-md bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                                        Register Now
                                    </button>
                                </form>
                            @endif
                        @else
                            <p class="mt-6 text-sm leading-6 text-gray-500">
                                Registration is not available for your account.
                            </p>
                        @endif
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Event information</p>
                        <h2 class="text-xl font-semibold text-gray-900">Details</h2>
                        <dl class="space-y-5">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16v13H4zM8 3v4m8-4v4M4 11h16"></path></svg>
                                </span>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Organization</dt>
                                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $event->organization?->name ?? 'No organization' }}</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16v13H4zM8 3v4m8-4v4M4 11h16"></path></svg>
                                </span>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Category</dt>
                                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $event->category?->name ?? 'Uncategorized' }}</dd>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16v13H4zM8 3v4m8-4v4M4 11h16"></path></svg>
                                </span>
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Maximum capacity</dt>
                                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $event->capacity ?? 'Unlimited' }}</dd>
                                </div>
                            </div>
                        </dl>
                    </section>

                    @can( 'edit events' )
                        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Organizer actions</p>
                            <h2 class="text-xl font-semibold text-gray-900">Manage event</h2>
                            <div class="mt-5 grid gap-3">
                                <a href="{{ route( 'events.edit', $event ) }}"
                                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                                    Edit Event
                                </a>
                                @can( 'delete events' )
                                    <form method="POST" action="{{ route( 'events.destroy', $event ) }}">
                                        @csrf
                                        @method( 'DELETE' )
                                        <button type="submit"
                                            class="inline-flex w-full items-center justify-center rounded-md border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">
                                            Delete Event
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </section>
                    @endcan
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
