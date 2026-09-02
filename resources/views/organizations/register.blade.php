<x-guest-layout>
	<div class="mb-4">
		<h2 class="text-xl font-semibold text-gray-800">
			Register Your Organization
		</h2>

		<p class="mt-2 text-sm text-gray-600">
			Submit your organization information for approval by the system administrator.
		</p>
	</div>

	<form method="POST" action="{{ route('organization.register.store') }}">
		@csrf

		<div>
			<x-input-label for="name" value="Organization Name" />

			<x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
				autofocus />
		</div>

		<div class="mt-4">
			<x-input-label for="email" value="Organization Email" />

			<x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
				required />
		</div>

		<div class="mt-4">
			<x-input-label for="phone" value="Phone" />

			<x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
		</div>

		<div class="mt-4">
			<x-input-label for="address" value="Address" />

			<x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')" />
		</div>

		<div class="mt-4">
			<x-input-label for="description" value="Organization Description" />

			<textarea id="description" name="description" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
				rows="4">{{ old('description') }}</textarea>
		</div>

		<div class="flex items-center justify-end mt-6">
			<x-primary-button>
				Submit Organization Request
			</x-primary-button>
		</div>
	</form>
</x-guest-layout>
