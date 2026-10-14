<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
	<!-- Primary Navigation Menu -->
	<div class="mx-auto max-w-[90rem] px-4 sm:px-6 lg:px-8">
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
				<div class="hidden whitespace-nowrap space-x-3 2xl:-my-px 2xl:ms-6 2xl:flex">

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
						@if (($pendingRequestCount ?? 0) > 0)
							<span class="ms-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $pendingRequestCount }}</span>
						@endif
					</x-nav-link>

					<div class="flex h-full items-center">
						<x-dropdown align="right" width="48">
							<x-slot name="trigger">
								<button type="button" class="inline-flex items-center gap-2 rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:text-indigo-700 focus:outline-none">
									{{ __('Content') }}
									<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
								</button>
							</x-slot>
							<x-slot name="content">
								<x-dropdown-link :href="route('system-admin.content.index')">{{ __('Overview') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'hero'])">{{ __('Hero Section') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'event_search'])">{{ __('Event Search') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'upcoming_events'])">{{ __('Upcoming Events') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'why_choose'])">{{ __('Why Choose Our Platform') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'organizer'])">{{ __('Organizer Section') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'statistics'])">{{ __('Statistics') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'cta'])">{{ __('Call-to-Action') }}</x-dropdown-link>
								<x-dropdown-link :href="route('system-admin.content.edit', ['section' => 'footer'])">{{ __('Footer') }}</x-dropdown-link>
							</x-slot>
						</x-dropdown>
					</div>

					@else
					<x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
						{{ __('Dashboard') }}
					</x-nav-link>
					@endrole

					<!-- Events -->
					@if (Auth::id() === null || Auth::user()->can('view events'))
					<x-nav-link :href="route('events.index')" :active="request()->routeIs('events.index', 'events.edit')">
						{{ __('Events') }}
					</x-nav-link>
					@endif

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
			@auth
			<div class="hidden items-center gap-2 xl:flex xl:ms-6">

				@role('system_admin')
				<form method="GET" action="{{ route('system-admin.organization-context.select') }}" class="flex items-center">
					<label for="organization-context" class="sr-only">Organization context</label>
					<select id="organization-context" name="organization_id" onchange="this.form.submit()"
						class="w-52 rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
						<option value="all" {{ $organizationContext === 'all' ? 'selected' : '' }}>All organizations</option>
						<option value="unassigned" {{ $organizationContext === 'unassigned' ? 'selected' : '' }}>Users without organization</option>
						@foreach ($organizations as $organization)
							<option value="{{ $organization->id }}" {{ (string) $organizationContext === (string) $organization->id ? 'selected' : '' }}>{{ $organization->name }}</option>
						@endforeach
					</select>
				</form>
				@endrole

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

							<button type="submit" class="block w-full border-0 bg-transparent px-4 py-2 text-start text-sm leading-5 text-gray-700 transition hover:bg-gray-100 focus:bg-gray-100 focus:outline-none">
								{{ __('Log Out') }}
							</button>
						</form>

					</x-slot>

				</x-dropdown>
			</div>
			@endauth

			@guest
			<a href="{{ route('login') }}" class="hidden items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-indigo-600 sm:inline-flex">
				{{ __('Log in') }}
			</a>
			@endguest

			<!-- Hamburger -->
			<div class="-me-2 flex items-center 2xl:hidden">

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
	<div :class="{'block': open, 'hidden': ! open}" class="hidden 2xl:hidden">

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
				@if (($pendingRequestCount ?? 0) > 0)
					<span class="ms-2 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $pendingRequestCount }}</span>
				@endif
			</x-responsive-nav-link>

			<x-responsive-nav-link :href="route('system-admin.content.index')"
				:active="request()->routeIs('system-admin.content.*')">
				{{ __('Content') }}
			</x-responsive-nav-link>

			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'hero'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'hero'">
				{{ __('Hero Section') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'event_search'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'event_search'">
				{{ __('Event Search') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'upcoming_events'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'upcoming_events'">
				{{ __('Upcoming Events') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'why_choose'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'why_choose'">
				{{ __('Why Choose Our Platform') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'organizer'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'organizer'">
				{{ __('Organizer Section') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'statistics'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'statistics'">
				{{ __('Statistics') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'cta'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'cta'">
				{{ __('Call-to-Action') }}
			</x-responsive-nav-link>
			<x-responsive-nav-link :href="route('system-admin.content.edit', ['section' => 'footer'])"
				:active="request()->routeIs('system-admin.content.edit') && request()->route('section') === 'footer'">
				{{ __('Footer') }}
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
			@if (Auth::id() === null || Auth::user()->can('view events'))
			<x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.index', 'events.edit')">
				{{ __('Events') }}
			</x-responsive-nav-link>
			@endif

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
		@auth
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

						<button type="submit" class="block w-full appearance-none border-0 border-s-transparent bg-transparent ps-3 pe-4 py-2 text-start text-base font-medium text-gray-600 transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800 focus:border-gray-700 focus:bg-gray-50 focus:text-gray-800 focus:outline-none">
						{{ __('Log Out') }}
						</button>

				</form>

			</div>

		</div>
		@endauth

		@guest
		<div class="pt-4 pb-1 border-t border-gray-200 px-4">
			<x-responsive-nav-link :href="route('login')">
				{{ __('Log in') }}
			</x-responsive-nav-link>
		</div>
		@endguest

	</div>
</nav>
