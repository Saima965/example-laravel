<x-app-layout>
	<x-slot name="header">
		<div>
			<p class="text-sm font-semibold uppercase tracking-wide text-indigo-700">Platform overview</p>
			<h1 class="mt-1 text-2xl font-semibold text-slate-900">System Admin Dashboard</h1>
			<p class="mt-1 text-sm text-slate-600">Monitor and manage your event management platform.</p>
		</div>
	</x-slot>

	<div class="px-4 py-8 sm:px-6 lg:px-8">
		<div class="mx-auto max-w-[90rem] space-y-8">
			<div>
				<p class="text-sm text-slate-600">Showing data for <span class="font-semibold text-slate-800">{{ $organizationContextName }}</span></p>
			</div>

			@php
				$statCards = [
					['title' => 'Total Organizations', 'value' => $stats['organizations'], 'detail' => 'Organizations in context', 'icon' => 'building', 'tone' => 'indigo', 'href' => route('system-admin.organizations.index')],
					['title' => 'Total Users', 'value' => $stats['users'], 'detail' => 'People on the platform', 'icon' => 'users', 'tone' => 'sky', 'href' => route('system-admin.users.index')],
					['title' => 'Total Events', 'value' => $stats['events'], 'detail' => 'Events in context', 'icon' => 'calendar', 'tone' => 'violet', 'href' => route('events.index')],
					['title' => 'Upcoming Events', 'value' => $stats['upcomingEvents'], 'detail' => 'Today and later', 'icon' => 'upcoming', 'tone' => 'teal', 'href' => route('events.index')],
					['title' => 'Pending Requests', 'value' => $stats['pendingRequests'], 'detail' => 'Awaiting review · all organizations', 'icon' => 'clock', 'tone' => 'amber', 'href' => route('system-admin.organization-requests.index')],
					['title' => 'Event Registrations', 'value' => $stats['registrations'], 'detail' => 'Registrations in context', 'icon' => 'ticket', 'tone' => 'rose', 'href' => null],
				];
			@endphp

			<section aria-label="Platform statistics" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
				@foreach ($statCards as $card)
					@if ($card['href'])
						<a href="{{ $card['href'] }}" class="group rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
					@else
						<div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
					@endif
						<div class="flex items-start justify-between gap-3">
							<div class="min-w-0">
								<p class="text-sm font-medium text-slate-600">{{ $card['title'] }}</p>
								<p class="mt-3 text-3xl font-semibold tabular-nums text-slate-950">{{ number_format($card['value']) }}</p>
							</div>
							<span @class([
								'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg',
								'bg-indigo-50 text-indigo-700' => $card['tone'] === 'indigo',
								'bg-sky-50 text-sky-700' => $card['tone'] === 'sky',
								'bg-violet-50 text-violet-700' => $card['tone'] === 'violet',
								'bg-teal-50 text-teal-700' => $card['tone'] === 'teal',
								'bg-amber-50 text-amber-700' => $card['tone'] === 'amber',
								'bg-rose-50 text-rose-700' => $card['tone'] === 'rose',
							])>
								<svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
									@if ($card['icon'] === 'building')
										<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 20.25h16.5M5.25 20.25V5.625A1.875 1.875 0 0 1 7.125 3.75h9.75a1.875 1.875 0 0 1 1.875 1.875V20.25M9 7.5h.008v.008H9V7.5Zm0 3.75h.008v.008H9v-.008Zm0 3.75h.008v.008H9V15Zm6-7.5h.008v.008H15V7.5Zm0 3.75h.008v.008H15v-.008Zm0 3.75h.008v.008H15V15Z" />
									@elseif ($card['icon'] === 'users')
										<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5v-1.125a3.375 3.375 0 0 0-3.375-3.375h-4.5A3.375 3.375 0 0 0 4.5 18.375V19.5m11.25-11.25a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm2.25 3.375a3.75 3.75 0 0 1 3 3.675V19.5m-3-14.25a3.375 3.375 0 0 1 0 6.75" />
									@elseif ($card['icon'] === 'upcoming')
										<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Zm9 7.5-2.25 2.25-1.5-1.5" />
									@elseif ($card['icon'] === 'clock')
										<path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5l3 1.5m5.25-2.25a8.25 8.25 0 1 1-16.5 0 8.25 8.25 0 0 1 16.5 0Z" />
									@elseif ($card['icon'] === 'ticket')
										<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 8.25A2.25 2.25 0 0 0 6 6h12a2.25 2.25 0 0 0 2.25 2.25v7.5A2.25 2.25 0 0 0 18 18H6a2.25 2.25 0 0 0-2.25-2.25v-7.5Zm8.25-2.25v2.25m0 3v2.25m0 3V18" />
									@else
										<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3.75h10.5A1.5 1.5 0 0 1 18.75 5.25v13.5a1.5 1.5 0 0 1-1.5 1.5H6.75a1.5 1.5 0 0 1-1.5-1.5V5.25a1.5 1.5 0 0 1 1.5-1.5ZM8.25 8.25h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5" />
									@endif
								</svg>
							</span>
						</div>
						<p class="mt-3 text-xs leading-5 text-slate-500">{{ $card['detail'] }}</p>
					@if ($card['href'])
						</a>
					@else
						</div>
					@endif
				@endforeach
			</section>

			<section aria-label="Platform analytics" class="grid grid-cols-1 gap-5 xl:grid-cols-2" data-dashboard-charts
				data-month-labels="{{ json_encode($eventChart['labels']) }}"
				data-month-values="{{ json_encode($eventChart['values']) }}"
				data-status-labels="{{ json_encode($statusChart['labels']) }}"
				data-status-values="{{ json_encode($statusChart['values']) }}">
				<div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
					<div class="flex flex-wrap items-start justify-between gap-3">
						<div>
							<h2 class="text-base font-semibold text-slate-900">Events created over time</h2>
							<p class="mt-1 text-sm text-slate-500">Monthly totals · last six months</p>
						</div>
						<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">{{ $organizationContextName }}</span>
					</div>
					@if (array_sum($eventChart['values']) > 0)
						<div class="relative mt-6 h-64"><canvas id="event-creation-chart" aria-label="Events created per month" role="img"></canvas></div>
					@else
						<div class="mt-6 flex h-64 flex-col items-center justify-center rounded-lg bg-slate-50 text-center">
							<svg class="h-8 w-8 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z" /></svg>
							<p class="mt-3 text-sm font-medium text-slate-700">No events created in this period.</p>
						</div>
					@endif
				</div>

				<div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
					<div>
						<h2 class="text-base font-semibold text-slate-900">Organization status distribution</h2>
						<p class="mt-1 text-sm text-slate-500">Current status · {{ $organizationContextName }}</p>
					</div>
					@if (array_sum($statusChart['values']) > 0)
						<div class="relative mx-auto mt-5 h-64 max-w-md"><canvas id="organization-status-chart" aria-label="Organizations by status" role="img"></canvas></div>
					@else
						<div class="mt-5 flex h-64 flex-col items-center justify-center rounded-lg bg-slate-50 text-center">
							<svg class="h-8 w-8 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12a8.25 8.25 0 1 0 16.5 0 8.25 8.25 0 0 0-16.5 0Zm8.25-8.25v8.25h8.25" /></svg>
							<p class="mt-3 text-sm font-medium text-slate-700">No organization status data available.</p>
						</div>
					@endif
				</div>
			</section>

			<section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
				<div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
					<div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
						<div>
							<h2 class="text-base font-semibold text-slate-900">Pending Organization Requests</h2>
							<p class="mt-1 text-sm text-slate-500">Latest applications awaiting review</p>
						</div>
						<a href="{{ route('system-admin.organization-requests.index') }}" class="shrink-0 text-sm font-semibold text-indigo-700 hover:text-indigo-900">View all</a>
					</div>
					@if ($pendingRequests->isEmpty())
						<div class="flex min-h-52 flex-col items-center justify-center px-5 py-8 text-center">
							<svg class="h-9 w-9 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5m-7.5 5.25h13.5a1.5 1.5 0 0 0 1.5-1.5V5.25a1.5 1.5 0 0 0-1.5-1.5H6.75a1.5 1.5 0 0 0-1.5 1.5v16.5Z" /></svg>
							<p class="mt-3 text-sm font-medium text-slate-700">No pending organization requests.</p>
						</div>
					@else
						<div class="overflow-x-auto">
							<table class="w-full table-fixed divide-y divide-slate-100 text-left">
								<colgroup><col class="w-[38%]"><col class="w-[22%]"><col class="w-[20%]"><col class="w-[20%]"></colgroup>
								<thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500"><tr><th class="px-2 py-3 sm:px-5">Organization</th><th class="px-2 py-3 sm:px-5">Submitted</th><th class="px-2 py-3 sm:px-5">Status</th><th class="px-2 py-3 sm:px-5"><span class="sr-only">Action</span></th></tr></thead>
								<tbody class="divide-y divide-slate-100">
									@foreach ($pendingRequests as $request)
										<tr class="text-sm">
											<td class="break-words px-2 py-3.5 font-medium text-slate-900 sm:px-5">{{ $request->name }}</td>
											<td class="break-words px-2 py-3.5 text-slate-500 sm:px-5">{{ $request->created_at?->format('M j, Y') ?? '—' }}</td>
											<td class="px-2 py-3.5 sm:px-5"><span class="inline-block max-w-full break-words rounded-full bg-amber-50 px-1.5 py-1 text-xs font-medium text-amber-800 sm:px-2.5">{{ str($request->status)->headline() }}</span></td>
											<td class="px-2 py-3.5 text-right sm:px-5"><a href="{{ route('system-admin.organization-requests.index') }}" class="font-semibold text-indigo-700 hover:text-indigo-900">Review</a></td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					@endif
				</div>

				<div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
					<div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
						<div>
							<h2 class="text-base font-semibold text-slate-900">Recent Events</h2>
							<p class="mt-1 text-sm text-slate-500">Latest created · {{ $organizationContextName }}</p>
						</div>
						<a href="{{ route('events.index') }}" class="shrink-0 text-sm font-semibold text-indigo-700 hover:text-indigo-900">View all</a>
					</div>
					@if ($recentEvents->isEmpty())
						<div class="flex min-h-52 flex-col items-center justify-center px-5 py-8 text-center">
							<svg class="h-9 w-9 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z" /></svg>
							<p class="mt-3 text-sm font-medium text-slate-700">No events found in this context.</p>
						</div>
					@else
						<ul class="divide-y divide-slate-100">
							@foreach ($recentEvents as $event)
								<li class="flex items-center gap-3 px-5 py-3.5">
									<div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100">
										@if ($event->cover_image_url)
											<img src="{{ $event->cover_image_url }}" alt="" class="h-full w-full object-cover">
										@else
											<svg class="h-6 w-6 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z" /></svg>
										@endif
									</div>
									<div class="min-w-0 flex-1">
										<a href="{{ route('events.show', $event) }}" class="block truncate text-sm font-semibold text-slate-900 hover:text-indigo-700">{{ $event->title ?: 'Untitled event' }}</a>
										<p class="mt-1 truncate text-xs text-slate-500">{{ $event->organization?->name ?? 'No organization' }}@if ($event->category) · {{ $event->category->name }}@endif</p>
										<p class="mt-1 text-xs text-slate-500">{{ $event->event_date ? \Illuminate\Support\Carbon::parse($event->event_date)->format('M j, Y') : 'Date not set' }}</p>
									</div>
									<div class="flex shrink-0 flex-col items-end gap-1">
										@if ($event->status)
											<span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">{{ str($event->status)->headline() }}</span>
										@endif
										<a href="{{ route('events.show', $event) }}" class="text-xs font-semibold text-indigo-700 hover:text-indigo-900">View</a>
									</div>
								</li>
							@endforeach
						</ul>
					@endif
				</div>
			</section>

			<section aria-labelledby="quick-actions-title" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
				<div class="mb-4">
					<h2 id="quick-actions-title" class="text-base font-semibold text-slate-900">Quick Actions</h2>
					<p class="mt-1 text-sm text-slate-500">Common platform management tasks</p>
				</div>
				<div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
					@can('manage users')
						<a href="{{ route('system-admin.users.index') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5v-1.125a3.375 3.375 0 0 0-3.375-3.375h-4.5A3.375 3.375 0 0 0 4.5 18.375V19.5m11.25-11.25a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" /></svg>
							<span>Manage Users</span>
						</a>
					@endcan
					@can('manage roles')
						<a href="{{ route('system-admin.roles.index') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 19.5 6v5.25c0 4.2-3.15 7.65-7.5 9-4.35-1.35-7.5-4.8-7.5-9V6l7.5-2.25Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" /></svg>
							<span>Manage Roles &amp; Permissions</span>
						</a>
					@endcan
					@role('system_admin')
						<a href="{{ route('system-admin.organizations.index') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 20.25h16.5M5.25 20.25V5.625A1.875 1.875 0 0 1 7.125 3.75h9.75a1.875 1.875 0 0 1 1.875 1.875V20.25" /></svg>
							<span>Manage Organizations</span>
						</a>
						<a href="{{ route('system-admin.organization-requests.index') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5m-7.5 3.75h7.5m-7.5 3.75h4.5m-7.5 5.25h13.5a1.5 1.5 0 0 0 1.5-1.5V5.25a1.5 1.5 0 0 0-1.5-1.5H6.75a1.5 1.5 0 0 0-1.5 1.5v16.5Z" /></svg>
							<span>Review Requests</span>
						</a>
					@endrole
					@can('view events')
						<a href="{{ route('events.index') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75v2.25m9-2.25v2.25M3.75 9h16.5m-15-3h13.5A1.5 1.5 0 0 1 20.25 7.5v11.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V7.5A1.5 1.5 0 0 1 5.25 6Z" /></svg>
							<span>View Events</span>
						</a>
					@endcan
					@can('create events')
						<a href="{{ route('events.create') }}" class="flex min-h-20 items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-800">
							<svg class="h-5 w-5 shrink-0 text-indigo-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5.25v13.5m6.75-6.75H5.25" /></svg>
							<span>Create Event</span>
						</a>
					@endcan
				</div>
			</section>
		</div>
	</div>
</x-app-layout>
