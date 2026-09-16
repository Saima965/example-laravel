<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Registered Users</h2>
            <a href="{{ route('events.show', $event) }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-500">
                Back to Event
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">{{ $event->title }}</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $event->registrants->count() }} registered user(s)</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($event->registrants as $registrant)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $registrant->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $registrant->email }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-sm text-gray-500">No users are registered for this event.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
