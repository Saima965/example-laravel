<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $organization ? $organization->name : ($organizationContext === 'unassigned' ? 'Users Without Organization' : 'All Organizations') }}
            </h2>
            <span class="text-sm text-gray-500">Organization context</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($organization)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800">Organization Information</h3>
                    <dl class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <dt class="font-medium text-gray-500">Name</dt>
                            <dd class="mt-1 text-gray-900">{{ $organization->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-gray-900">{{ $organization->email }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-gray-900">{{ $organization->status }}</dd>
                        </div>
                    </dl>
                </div>
            @endif

            @if ($organizationContext === 'all')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Organizations</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Users</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Events</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($organizations as $listedOrganization)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $listedOrganization->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $listedOrganization->status }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $listedOrganization->users_count }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $listedOrganization->events_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-sm text-gray-500">No approved organizations found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Users</h3>
                        <span class="text-sm text-gray-500">{{ $users->count() }} users</span>
                    </div>
                    <div class="space-y-3">
                        @forelse ($users as $user)
                            <div class="border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">
                                {{ $organizationContext === 'unassigned' ? 'No users are waiting for organization assignment.' : 'No users found.' }}
                            </p>
                        @endforelse
                    </div>
                    @if ($organizationContext === 'unassigned' && $users->isNotEmpty())
                        <a href="{{ route('system-admin.users.index') }}" class="inline-flex mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500">
                            Assign organizations
                        </a>
                    @endif
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Events</h3>
                        <span class="text-sm text-gray-500">{{ $events->count() }} events</span>
                    </div>
                    <div class="space-y-3">
                        @forelse ($events as $event)
                            <div class="border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <p class="font-medium text-gray-900">{{ $event->title }}</p>
                                <p class="text-sm text-gray-500">{{ $event->event_date }} at {{ $event->event_time }}</p>
                                <p class="text-sm text-gray-500">{{ $event->organization?->name ?? 'No organization' }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No events found for this context.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
