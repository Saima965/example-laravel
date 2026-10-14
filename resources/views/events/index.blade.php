<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ request()->routeIs('events.drafts') ? 'Draft Events' : 'Events' }}</h2>
            @can('create events')
            <a href="{{ route('events.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500">
                Create Event
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @php
                    $formatTime = fn ($time) => $time ? \Carbon\Carbon::parse($time)->format('g:i:s a') : '';
                @endphp
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
                @endif

                @can('view events')
                <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <form method="GET" action="{{ route('events.index') }}" class="flex flex-col gap-3 md:flex-row md:items-center">
                        <div>
                            <label for="event-search" class="sr-only">Search events</label>
                            <input id="event-search" type="search" name="event_search" value="{{ request('event_search') }}" placeholder="Search by event or organization" class="w-full md:w-72 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="event-organization-filter" class="sr-only">Filter by organization</label>
                            <select id="event-organization-filter" name="organization_id" onchange="this.form.submit()" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All organizations</option>
                                @foreach ($organizations as $organization)
                                    <option value="{{ $organization->id }}" {{ (string) request('organization_id') === (string) $organization->id ? 'selected' : '' }}>{{ $organization->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                    @if (request('event_search') || request('organization_id'))
                        <a href="{{ route('events.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">Clear filters</a>
                    @endif
                </div>
                @endcan

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organization</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                @if (!request()->routeIs('events.drafts'))
                                @can('register for events')
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registration</th>
                                @endcan
                                @endif
                                @canany(['edit events', 'delete events'])
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                @endcanany
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($events as $event)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        @if (request()->routeIs('events.drafts'))
                                            <a href="{{ route('events.edit', $event) }}" class="text-indigo-600 hover:text-indigo-500">
                                                {{ $event->title }}
                                            </a>
                                        @else
                                            <a href="{{ route('events.show', $event) }}" class="text-indigo-600 hover:text-indigo-500">
                                                {{ $event->title }}
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $event->organization?->name ?? 'No organization' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $event->event_date }} at {{ $formatTime($event->event_start_time ?? $event->event_time) }} - {{ $formatTime($event->event_end_time ?? $event->event_time) }}</td>
                                    @if (!request()->routeIs('events.drafts'))
                                    @can('register for events')
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        @if (in_array($event->id, $registeredEventIds, true))
                                            <span class="font-medium text-green-700">Registered</span>
                                        @else
                                            <form method="POST" action="{{ route('events.register', $event) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-500">
                                                    Register
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    @endcan
                                    @endif
                                    @canany(['edit events', 'delete events'])
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <div class="flex flex-wrap gap-2">
                                            @can('edit events')
                                            <a href="{{ route('events.edit', $event) }}" class="px-3 py-1 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-500">Edit</a>
                                            @endcan
                                            @can('delete events')
                                            <form method="POST" action="{{ route('events.destroy', $event) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-md text-xs hover:bg-red-500">Delete</button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                    @endcanany
                                </tr>
                            @empty
                                <tr><td colspan="{{ request()->routeIs('events.drafts') ? '4' : '5' }}" class="px-6 py-4 text-sm text-gray-500">{{ request()->routeIs('events.drafts') ? 'No draft events found.' : 'No events found.' }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
