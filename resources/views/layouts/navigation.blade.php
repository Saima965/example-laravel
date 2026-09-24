<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
	<!-- Primary Navigation Menu -->
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex justify-between h-16">

			<div class="flex">

				<!-- Logo -->
				<div class="shrink-0 flex items-center">
					@role('system_admin')
					<a href="{{ route('system-admin.dashboard') }}">
						@else
						<a href="{{ route('dashboard') }}">
							@endrole

							<x-application-logo class="block h-9 w-auto fill-current text-gray-800" />

						</a>
				</div>

				<!-- Navigation Links -->
				<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

					<!-- Dashboard -->
					@role('system_admin')
					<x-nav-link :href="route('system-admin.dashboard')"
						:active="request()->routeIs('system-admin.dashboard')">
						{{ __('Dashboard') }}
					</x-nav-link>

					<!-- Roles -->
					<x-nav-link :href="route('system-admin.roles.index')"
						:active="request()->routeIs('system-admin.roles.*')">
						{{ __('Roles') }}
					</x-nav-link>

					<!-- Users -->
					<x-nav-link :href="route('system-admin.users.index')"
						:active="request()->routeIs('system-admin.users.*')">
						{{ __('Users') }}
					</x-nav-link>

					<x-nav-link :href="route('system-admin.organizations.index')"
						:active="request()->routeIs('system-admin.organizations.*')">
						{{ __('Organizations') }}
					</x-nav-link>

					<x-nav-link :href="route('system-admin.organization-requests.index')"
						:active="request()->routeIs('system-admin.organization-requests.*')">
						{{ __('Organization Requests') }}
					</x-nav-link>

					<form method="GET" action="{{ route('system-admin.organization-context.select') }}" class="flex items-center">
						<label for="organization-context" class="sr-only">Organization context</label>
						<select id="organization-context" name="organization_id" onchange="this.form.submit()"
							class="border-gray-300 rounded-md text-sm focus:border-indigo-500 focus:ring-indigo-500">
							<option value="all" {{ $organizationContext === 'all' ? 'selected' : '' }}>All organizations</option>
							<option value="unassigned" {{ $organizationContext === 'unassigned' ? 'selected' : '' }}>Users without organization</option>
							@foreach ($organizations as $organization)
								<option value="{{ $organization->id }}" {{ (string) $organizationContext === (string) $organization->id ? 'selected' : '' }}>
									{{ $organization->name }}
								</option>
							@endforeach
						</select>
					</form>
					@else
					<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
						{{ __('Dashboard') }}
					</x-nav-link>
					@endrole

					<!-- Events -->
					@can('view events')
					<x-nav-link :href="route('events.index')" :active="request()->routeIs('events.index', 'events.edit')">
						{{ __('Events') }}
					</x-nav-link>
					@endcan

					<!-- Create Event -->
					@can('create events')
					<x-nav-link :href="route('events.create')" :active="request()->routeIs('events.create')">
						{{ __('Create Event') }}
					</x-nav-link>
					<x-nav-link :href="route('events.drafts')" :active="request()->routeIs('events.drafts')">
						{{ __('Drafts') }}
					</x-nav-link>
					@endcan

				</div>
			</div>

			<!-- Settings Dropdown -->
			<div class="hidden sm:flex sm:items-center sm:ms-6">

				<x-dropdown align="right" width="48">

					<x-slot name="trigger">
						<button
							class="inline-flex items-center gap-2 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">

							<svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
								viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
									d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
							</svg>

							<div>{{ Auth::user()->name }}</div>

						</button>
					</x-slot>

					<x-slot name="content">

						<!-- Profile -->
						<x-dropdown-link :href="route('profile.edit')">
							{{ __('Profile') }}
						</x-dropdown-link>

						<!-- Authentication -->
						<form method="POST" action="{{ route('logout') }}">
							@csrf

							<x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                this.closest('form').submit();">

								{{ __('Log Out') }}

							</x-dropdown-link>
						</form>

					</x-slot>

				</x-dropdown>

			</div>

			<!-- Hamburger -->
			<div class="-me-2 flex items-center sm:hidden">

				<button @click="open = ! open"
					class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">

					<svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

						<path :class="{'hidden': open, 'inline-flex': ! open}" class="inline-flex"
							stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M4 6h16M4 12h16M4 18h16" />

						<path :class="{'hidden': ! open, 'inline-flex': open}" class="hidden" stroke-linecap="round"
							stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />

					</svg>

				</button>

			</div>

		</div>
	</div>

	<!-- Responsive Navigation Menu -->
	<div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

		<div class="pt-2 pb-3 space-y-1">

			<!-- Dashboard -->
			@role('system_admin')

			<x-responsive-nav-link :href="route('system-admin.dashboard')"
				:active="request()->routeIs('system-admin.dashboard')">
				{{ __('Dashboard') }}
			</x-responsive-nav-link>

			<!-- Roles -->
			<x-responsive-nav-link :href="route('system-admin.roles.index')"
				:active="request()->routeIs('system-admin.roles.*')">
				{{ __('Roles') }}
			</x-responsive-nav-link>

			<!-- Users -->
			<x-responsive-nav-link :href="route('system-admin.users.index')"
				:active="request()->routeIs('system-admin.users.*')">
				{{ __('Users') }}
			</x-responsive-nav-link>

			<x-responsive-nav-link :href="route('system-admin.organizations.index')"
				:active="request()->routeIs('system-admin.organizations.*')">
				{{ __('Organizations') }}
			</x-responsive-nav-link>

			<x-responsive-nav-link :href="route('system-admin.organization-requests.index')"
				:active="request()->routeIs('system-admin.organization-requests.*')">
				{{ __('Organization Requests') }}
			</x-responsive-nav-link>

			<form method="GET" action="{{ route('system-admin.organization-context.select') }}" class="px-4 py-2">
				<label for="mobile-organization-context" class="block text-sm font-medium text-gray-700">Organization context</label>
				<select id="mobile-organization-context" name="organization_id" onchange="this.form.submit()"
					class="mt-1 block w-full border-gray-300 rounded-md text-sm focus:border-indigo-500 focus:ring-indigo-500">
					<option value="all" {{ $organizationContext === 'all' ? 'selected' : '' }}>All organizations</option>
					<option value="unassigned" {{ $organizationContext === 'unassigned' ? 'selected' : '' }}>Users without organization</option>
					@foreach ($organizations as $organization)
						<option value="{{ $organization->id }}" {{ (string) $organizationContext === (string) $organization->id ? 'selected' : '' }}>
							{{ $organization->name }}
						</option>
					@endforeach
				</select>
			</form>

			@else

			<x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
				{{ __('Dashboard') }}
			</x-responsive-nav-link>

			@endrole

			<!-- Events -->
			@can('view events')
			<x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.index', 'events.edit')">
				{{ __('Events') }}
			</x-responsive-nav-link>
			@endcan

			<!-- Create Event -->
			@can('create events')
			<x-responsive-nav-link :href="route('events.create')" :active="request()->routeIs('events.create')">
				{{ __('Create Event') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('events.drafts')" :active="request()->routeIs('events.drafts')">
				{{ __('Drafts') }}
			</x-responsive-nav-link>

			@endcan

		</div>

		<!-- Responsive Settings Options -->
		<div class="pt-4 pb-1 border-t border-gray-200">

			<div class="px-4">

				<div class="font-medium text-base text-gray-800">
					{{ Auth::user()->name }}
				</div>

				<div class="font-medium text-sm text-gray-500">
					{{ Auth::user()->email }}
				</div>

			</div>

			<div class="mt-3 space-y-1">

				<!-- Profile -->
				<x-responsive-nav-link :href="route('profile.edit')">
					{{ __('Profile') }}
				</x-responsive-nav-link>

				<!-- Authentication -->
				<form method="POST" action="{{ route('logout') }}">
					@csrf

					<x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault();
                        this.closest('form').submit();">

						{{ __('Log Out') }}

					</x-responsive-nav-link>

				</form>

			</div>

		</div>

	</div>
</nav>
