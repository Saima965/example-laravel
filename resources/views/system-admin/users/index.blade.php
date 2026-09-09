<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">
                            @if ($organizationContext === 'unassigned')
                                Users Without Organization
                            @elseif ($organizationContext !== 'all')
                                Users in Selected Organization
                            @else
                                All Users
                            @endif
                        </h3>
                        <span class="text-sm text-gray-500">Total Users: {{ $users->count() }}</span>
                    </div>

                    @if ($users->isEmpty())
                        <p class="text-gray-500">No users found.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full table-fixed divide-y divide-gray-200">
                                <colgroup>
                                    <col class="w-[5%]">
                                    <col class="w-[12%]">
                                    <col class="w-[17%]">
                                    <col class="w-[12%]">
                                    <col class="w-[13%]">
                                    <col class="w-[15%]">
                                    <col class="w-[16%]">
                                    <col class="w-[10%]">
                                </colgroup>
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organization</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assign Role</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assign Organization</th>
                                        <th class="px-2 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($users as $user)
                                        <tr>
                                            <td class="px-2 py-4 text-sm text-gray-900">{{ $user->id }}</td>
                                            <td class="px-2 py-4 text-sm font-medium text-gray-900 break-words">{{ $user->name }}</td>
                                            <td class="px-2 py-4 text-sm text-gray-500 break-all">{{ $user->email }}</td>
                                            <td class="px-2 py-4 text-sm text-gray-500 break-words">{{ $user->organization?->name ?? 'No organization' }}</td>
                                            <td class="px-2 py-4 text-sm text-gray-500 break-words">
                                                @forelse ($user->roles as $role)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                        {{ $role->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-gray-400">No role</span>
                                                @endforelse
                                            </td>
                                            <td class="px-2 py-4 text-sm text-gray-500">
                                                <form method="POST" action="{{ route('system-admin.users.roles.update', $user) }}" class="flex flex-col items-stretch gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="roles[]" class="w-full min-w-0 rounded-md border-gray-300 text-sm">
                                                        <option value="">Select role</option>
                                                        @foreach ($roles as $role)
                                                            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                                {{ $role->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="w-full px-3 py-1 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-500">
                                                        Update
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="px-2 py-4 text-sm text-gray-500">
                                                <form method="POST" action="{{ route('system-admin.users.organization.update', $user) }}" class="flex flex-col items-stretch gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="organization_id" class="w-full min-w-0 rounded-md border-gray-300 text-sm">
                                                        <option value="">No organization</option>
                                                        @foreach ($organizations as $organization)
                                                            <option value="{{ $organization->id }}" {{ $user->organization_id === $organization->id ? 'selected' : '' }}>
                                                                {{ $organization->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="w-full px-3 py-1 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-500">
                                                        Update
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="px-2 py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
