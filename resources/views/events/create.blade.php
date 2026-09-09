<x-app-layout>

	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 leading-tight">
			{{ __('Create Event') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

			<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

				@if(session('success'))
				<div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
					{{ session('success') }}
				</div>
				@endif

				<form method="POST" action="{{ route('events.store') }}">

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

					<!-- Event Title -->
					<div class="mb-4">
						<label for="title" class="block font-medium text-sm text-gray-700">
							Event Title
						</label>

						<input id="title" type="text" name="title" value="{{ old('title') }}"
							class="block mt-1 w-full border-gray-300 rounded-md" required>

						@error('title')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Description -->
					<div class="mb-4">
						<label for="description" class="block font-medium text-sm text-gray-700">
							Description
						</label>

						<textarea id="description" name="description" rows="5"
							class="block mt-1 w-full border-gray-300 rounded-md">{{ old('description') }}</textarea>

						@error('description')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Location -->
					<div class="mb-4">
						<label for="location" class="block font-medium text-sm text-gray-700">
							Location
						</label>

						<input id="location" type="text" name="location" value="{{ old('location') }}"
							class="block mt-1 w-full border-gray-300 rounded-md" required>

						@error('location')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Date -->
					<div class="mb-4">
						<label for="event_date" class="block font-medium text-sm text-gray-700">
							Event Date
						</label>

						<input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}"
							class="block mt-1 w-full border-gray-300 rounded-md" required>

						@error('event_date')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Time -->
					<div class="mb-4">
						<label for="event_time" class="block font-medium text-sm text-gray-700">
							Event Time
						</label>

						<input id="event_time" type="time" name="event_time" value="{{ old('event_time') }}"
							class="block mt-1 w-full border-gray-300 rounded-md" required>

						@error('event_time')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Capacity -->
					<div class="mb-6">
						<label for="capacity" class="block font-medium text-sm text-gray-700">
							Maximum Capacity
						</label>

						<input id="capacity" type="number" name="capacity" value="{{ old('capacity') }}" min="1"
							class="block mt-1 w-full border-gray-300 rounded-md">

						@error('capacity')
						<p class="text-red-600 text-sm mt-1">
							{{ $message }}
						</p>
						@enderror
					</div>


					<!-- Submit -->
					<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">
						Create Event
					</button>

				</form>

			</div>

		</div>
	</div>

</x-app-layout>
