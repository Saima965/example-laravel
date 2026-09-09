<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Organization Requests
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Pending Requests</h3>
                    <span class="text-sm text-gray-500">{{ $organizationRequests->count() }} pending</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($organizationRequests as $organization)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $organization->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $organization->email }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $organization->phone ?? 'Not provided' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $organization->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <div class="flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('system-admin.organizations.approve', $organization) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded-md text-xs hover:bg-green-500">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('system-admin.organizations.reject', $organization) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-md text-xs hover:bg-red-500">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-sm text-gray-500">No pending organization requests.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
