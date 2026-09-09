<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			System Admin Dashboard
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

			<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

				<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
					<h3 class="text-lg font-semibold text-gray-700">
						Organizations
					</h3>

					<p class="text-3xl font-bold mt-2">
						{{ $organizationCount }}
					</p>
				</div>

				<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
					<h3 class="text-lg font-semibold text-gray-700">
						Users
					</h3>

					<p class="text-3xl font-bold mt-2">
						{{ $userCount }}
					</p>
				</div>

				<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
					<h3 class="text-lg font-semibold text-gray-700">
						Pending Organization Requests
					</h3>

					<p class="text-3xl font-bold mt-2">
						{{ $pendingCount }}
					</p>

					<a href="{{ route('system-admin.organization-requests.index') }}"
						class="inline-flex mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500">
						Review Requests
					</a>
				</div>

			</div>

		</div>
	</div>
</x-app-layout>
