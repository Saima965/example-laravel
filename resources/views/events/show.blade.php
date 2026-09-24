<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Event Details</h2>
            <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-500">
                Back to Events
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @php
                    $formatTime = fn ($time) => $time ? \Carbon\Carbon::parse($time)->format('g:i:s a') : '';
                @endphp
                <div class="space-y-6">
                    @if ($event->cover_image_path)
                        <div class="overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                            <img src="{{ asset('storage/' . $event->cover_image_path) }}" alt="{{ $event->title }} cover image" class="h-72 w-full object-cover">
                        </div>
                    @endif

                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ $event->title }}</h1>
                        @if (session('success'))
                            <p class="mt-2 text-sm text-green-700">{{ session('success') }}</p>
                        @endif
                        @can('view event registrants')
                            <a href="{{ route('events.registrants', $event) }}" class="mt-3 inline-block text-sm text-indigo-600 hover:text-indigo-500">
                                View registered users
                            </a>
                        @endcan
                    </div>

                    @can('register for events')
                        @if ($isRegistered)
                            <p class="text-sm font-medium text-green-700">You are registered for this event.</p>
                        @else
                            <form method="POST" action="{{ route('events.register', $event) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500">
                                    Register for Event
                                </button>
                            </form>
                        @endif
                    @endcan

                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Organization</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $event->organization?->name ?? 'No organization' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Organizer</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $event->organizer?->name ?? 'Unknown' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $event->event_date }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Event Time</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $formatTime($event->event_start_time ?? $event->event_time) }} - {{ $formatTime($event->event_end_time ?? $event->event_time) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $event->location }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Capacity</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $event->capacity ?? 'Not specified' }}</dd>
                        </div>
                    </dl>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm text-gray-900">{{ $event->description ?: 'No description provided.' }}</dd>
                    </div>

                    @if ($event->activities->isNotEmpty())
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Activities</h3>
                            <dl class="mt-2 space-y-3">
                                @foreach ($event->activities as $activity)
                                    <div class="border-l-2 border-indigo-200 pl-3">
                                        <dt class="text-sm font-medium text-gray-900">{{ $activity->title }}</dt>
                                        <dd class="text-xs text-gray-500">{{ $formatTime($activity->start_time) }} - {{ $formatTime($activity->end_time) }}</dd>
                                        @if ($activity->description)
                                            <dd class="mt-1 whitespace-pre-line text-sm text-gray-700">{{ $activity->description }}</dd>
                                        @endif
                                        @if ($activity->attachment_path)
                                            <dd class="mt-2">
                                                <a href="{{ asset('storage/'.$activity->attachment_path) }}" target="_blank" rel="noopener" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                                    View attachment: {{ basename($activity->attachment_path) }}
                                                </a>
                                            </dd>
                                        @endif
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
