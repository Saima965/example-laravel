<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles & Permissions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Create Role</h3>

                <form method="POST" action="{{ route('system-admin.roles.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Role Name</label>
                        <input id="name" name="name" type="text" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permissions</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach ($permissions as $permission)
                                <label class="inline-flex items-center space-x-2">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span>{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-500">
                        Save Role
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Existing Roles</h3>

                <div class="space-y-6">
                    @forelse ($roles as $role)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $role->name }}</h4>
                                <span class="text-xs uppercase tracking-wide text-gray-500">{{ $role->permissions->count() }} permissions</span>
                            </div>

                            <form method="POST" action="{{ route('system-admin.roles.update', $role) }}">
                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4">
                                    @foreach ($permissions as $permission)
                                        <label class="inline-flex items-center space-x-2">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                                {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <span>{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                                    Update Permissions
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500">No roles created yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
