<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			{{ __('Create Event') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

				@if(session('success'))
				<div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
					{{ session('success') }}
				</div>
				@endif

				<form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" novalidate>
					@csrf
					@if (Auth::user()->hasRole('system_admin'))
						<div class="mb-4">
							<label for="organization_id" class="block font-medium text-sm text-gray-700">Organization</label>
							<select id="organization_id" name="organization_id" class="block mt-1 w-full border-gray-300 rounded-md" required>
								<option value="">Select approved organization</option>
								@foreach ($organizations as $organization)
									<option value="{{ $organization->id }}" {{ (string) old('organization_id', is_numeric($organizationContext) ? $organizationContext : '') === (string) $organization->id ? 'selected' : '' }}>{{ $organization->name }}</option>
								@endforeach
							</select>
							@error('organization_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
						</div>
					@endif
					@include('events.partials.form', ['event' => new \App\Models\Event(), 'submitLabel' => 'Create Event'])
				</form>

			</div>

		</div>
	</div>

</x-app-layout>
