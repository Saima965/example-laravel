@php
$normalizeTime = static fn ($time): string => $time ? substr((string) $time, 0, 5) : '';
$activityRows = old('activities');
if ($activityRows === null) {
$activityRows = isset($event) && $event->activities->isNotEmpty()
? $event->activities->map(fn ($activity) => [
'title' => $activity->title,
'description' => $activity->description,
'attachment_path' => $activity->attachment_path,
'start_time' => $normalizeTime($activity->start_time),
'end_time' => $normalizeTime($activity->end_time),
])->toArray()
: [['title' => '', 'description' => '', 'start_time' => '', 'end_time' => '']];
}
$eventStartTime = $normalizeTime(old('event_start_time', $event->event_start_time ?? $event->event_time ?? ''));
$eventEndTime = $normalizeTime(old('event_end_time', $event->event_end_time ?? ''));
@endphp

<div id="event-form" class="space-y-4">
	<div>
		<label for="title" class="block font-medium text-sm text-gray-700">Event Title</label>
		<input id="title" type="text" name="title" value="{{ old('title', $event->title ?? '') }}"
			class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
			required>
		@error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
	</div>
	<div>
		<label for="description" class="block font-medium text-sm text-gray-700">Description</label>
		<textarea id="description" name="description" rows="4"
			class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $event->description ?? '') }}</textarea>
		@error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
	</div>
	<div>
		<label for="location" class="block font-medium text-sm text-gray-700">Location</label>
		<input id="location" type="text" name="location" value="{{ old('location', $event->location ?? '') }}"
			class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
			required>
		@error('location')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
	</div>
	<div>
		<label for="event_date" class="block font-medium text-sm text-gray-700">Event Date</label>
		<input id="event_date" type="date" name="event_date" value="{{ old('event_date', $event->event_date ?? '') }}"
			class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
			required>
		@error('event_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
	</div>
	<div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
		<div>
			<label for="event_start_time" class="block font-medium text-sm text-gray-700">Event Start Time</label>
			<input id="event_start_time" type="time" name="event_start_time" value="{{ $eventStartTime }}"
				class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
				required>
			@error('event_start_time')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
		</div>
		<div>
			<label for="event_end_time" class="block font-medium text-sm text-gray-700">Event End Time</label>
			<input id="event_end_time" type="time" name="event_end_time" value="{{ $eventEndTime }}"
				class="block mt-1 w-full border-gray-400 bg-white rounded-none shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
				required>
			@error('event_end_time')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
		</div>
	</div>
	<fieldset class="border-t border-gray-200 pt-4">
		<div class="flex items-center justify-between gap-4">
			<legend class="font-medium text-sm text-gray-700">Activities</legend>
			<button type="button" id="add-activity"
				class="inline-flex items-center gap-1 px-3 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium shadow-sm hover:bg-indigo-500"><span
					aria-hidden="true">+</span> Add Activity</button>
		</div>
		<p class="mt-1 text-sm text-gray-500">The first activity starts at the event start time. Activities must finish
			by the event end time.</p>
		<div id="activities" class="mt-4 space-y-4">
			@foreach ($activityRows as $index => $activity)
			<div class="activity-row rounded-none border border-gray-400 bg-white p-5" data-activity-row>
				<div class="flex items-center justify-between gap-4">
					<h3 class="font-medium text-sm text-gray-700">Activity {{ $index + 1 }}</h3>
					<button type="button"
						class="remove-activity {{ $loop->first ? 'hidden' : '' }} text-sm text-red-600 hover:text-red-500"
						data-remove-activity>Remove</button>
				</div>
				<div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-5">
					<div>
						<label class="block font-medium text-sm text-gray-700">Title</label>
						<input type="text" name="activities[{{ $index }}][title]" value="{{ $activity['title'] ?? '' }}"
							class="block mt-1 w-full border-gray-300 rounded-md" required>
						@error("activities.$index.title")<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
						@enderror
					</div>
					<div>
						<label class="block font-medium text-sm text-gray-700">Start Time</label>
						<input type="time" name="activities[{{ $index }}][start_time]"
							value="{{ $activity['start_time'] ?: ($index === 0 ? $eventStartTime : '') }}"
							class="activity-start block mt-1 w-full border-gray-300 rounded-md" required>
						@error("activities.$index.start_time")<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
						@enderror
					</div>
					<div>
						<label class="block font-medium text-sm text-gray-700">End Time</label>
						<input type="time" name="activities[{{ $index }}][end_time]"
							value="{{ $activity['end_time'] ?? '' }}"
							class="activity-end block mt-1 w-full border-gray-300 rounded-md" required>
						@error("activities.$index.end_time")<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
						@enderror
					</div>
					<div class="min-w-0">
						<label class="block font-medium text-sm text-gray-700">Description</label>
						<textarea name="activities[{{ $index }}][description]" rows="1"
							class="block mt-1 w-full min-w-0 max-w-full border-gray-300 rounded-md">{{ $activity['description'] ?? '' }}</textarea>
						@error("activities.$index.description")<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
						@enderror
					</div>
					<div class="min-w-0">
						<label class="block font-medium text-sm text-gray-700">Attachment</label>
						<input type="file" name="activities[{{ $index }}][attachment]"
							class="block mt-1 w-full min-w-0 text-sm text-gray-600 file:mr-2 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
						@if (!empty($activity['attachment_path']))
						<p class="mt-1 truncate text-xs text-gray-500">Current:
							{{ basename($activity['attachment_path']) }}</p>
						@endif
						@error("activities.$index.attachment")<p class="text-red-600 text-sm mt-1">{{ $message }}</p>
						@enderror
					</div>
				</div>
			</div>
			@endforeach
		</div>
		<p id="activity-form-error" class="mt-2 hidden text-sm text-red-600"></p>
	</fieldset>
	<div><label for="capacity" class="block font-medium text-sm text-gray-700">Maximum Capacity</label><input
			id="capacity" type="number" name="capacity" value="{{ old('capacity', $event->capacity ?? '') }}" min="1"
			class="block mt-1 w-full border-gray-300 rounded-md">@error('capacity')<p class="text-red-600 text-sm mt-1">
			{{ $message }}</p>@enderror</div>
	<div class="flex items-center gap-3">
		<a href="{{ route('events.index') }}"
			class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
		<button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">{{ $submitLabel }}</button>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
	const form = document.getElementById('event-form'),
		activities = document.getElementById('activities'),
		addButton = document.getElementById('add-activity'),
		error = document.getElementById('activity-form-error'),
		eventStart = document.getElementById('event_start_time'),
		eventEnd = document.getElementById('event_end_time');
	const rows = () => [...activities.querySelectorAll('[data-activity-row]')];
	const showError = (message) => {
		error.textContent = message;
		error.classList.remove('hidden');
	};
	const clearError = () => {
		error.textContent = '';
		error.classList.add('hidden');
	};
	const formatTime = (time) => {
		const [hours, minutes] = time.split(':').map(Number);
		const suffix = hours >= 12 ? 'PM' : 'AM';
		const hour = hours % 12 || 12;
		return `${hour}:${String(minutes).padStart(2, '0')} ${suffix}`;
	};
	const validateTimes = () => {
		const eventEndValue = eventEnd.value,
			eventStartValue = eventStart.value;
		for (const [index, row] of rows().entries()) {
			const start = row.querySelector('.activity-start').value,
				end = row.querySelector('.activity-end').value;
			if (eventEndValue && end && end > eventEndValue) {
				showError(`Activity ${index + 1} must end by ${formatTime(eventEndValue)}.`);
				return false;
			}
			if (start && end && end <= start) {
				showError(`Activity ${index + 1} end time must be after its start time.`);
				return false;
			}
			if (index === 0 && eventStartValue && start && start !== eventStartValue) {
				showError('The first activity start time must match the event start time.');
				return false;
			}
		}
		clearError();
		return true;
	};
	const updateRows = () => {
		const list = rows();
		list.forEach((row, index) => {
			row.querySelector('h3').textContent = `Activity ${index + 1}`;
			row.querySelector('[data-remove-activity]').classList.toggle('hidden', index === 0);
			if (index === 0 && eventStart.value) row.querySelector('.activity-start').value =
				eventStart.value;
		});
		const lastEnd = list.at(-1)?.querySelector('.activity-end')?.value;
		addButton.disabled = Boolean(eventEnd.value && lastEnd === eventEnd.value);
		addButton.classList.toggle('opacity-50', addButton.disabled);
		validateTimes();
	};
	addButton.addEventListener('click', () => {
		const list = rows(),
			previousEnd = list.at(-1).querySelector('.activity-end').value;
		if (eventEnd.value && previousEnd >= eventEnd.value) {
			showError('No more activities can be added after the event end time.');
			return;
		}
		const index = list.length,
			row = document.createElement('div');
		row.className = 'activity-row rounded-md border border-gray-200 bg-gray-50 p-5';
		row.dataset.activityRow = '';
		row.innerHTML =
			`<div class="flex items-center justify-between gap-4"><h3 class="font-medium text-sm text-gray-700">Activity ${index + 1}</h3><button type="button" class="remove-activity text-sm text-red-600 hover:text-red-500" data-remove-activity>Remove</button></div><div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-5"><div><label class="block font-medium text-sm text-gray-700">Title</label><input type="text" name="activities[${index}][title]" class="block mt-1 w-full border-gray-300 rounded-md" required></div><div><label class="block font-medium text-sm text-gray-700">Start Time</label><input type="time" name="activities[${index}][start_time]" value="${previousEnd}" class="activity-start block mt-1 w-full border-gray-300 rounded-md" required></div><div><label class="block font-medium text-sm text-gray-700">End Time</label><input type="time" name="activities[${index}][end_time]" class="activity-end block mt-1 w-full border-gray-300 rounded-md" required></div><div class="min-w-0"><label class="block font-medium text-sm text-gray-700">Description</label><textarea name="activities[${index}][description]" rows="1" class="block mt-1 w-full min-w-0 max-w-full border-gray-300 rounded-md"></textarea></div><div class="min-w-0"><label class="block font-medium text-sm text-gray-700">Attachment</label><input type="file" name="activities[${index}][attachment]" class="block mt-1 w-full min-w-0 text-sm text-gray-600 file:mr-2 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100"></div></div>`;
		activities.appendChild(row);
		updateRows();
	});
	activities.addEventListener('click', (event) => {
		if (event.target.matches('[data-remove-activity]')) {
			event.target.closest('[data-activity-row]').remove();
			updateRows();
		}
	});
	activities.addEventListener('input', (event) => {
		if (event.target.matches('.activity-end')) {
			const next = event.target.closest('[data-activity-row]').nextElementSibling?.querySelector(
				'.activity-start');
			if (next) next.value = event.target.value;
		}
		validateTimes();
	});
	activities.addEventListener('change', (event) => {
		if (event.target.matches('.activity-end')) {
			const next = event.target.closest('[data-activity-row]').nextElementSibling?.querySelector(
				'.activity-start');
			if (next) next.value = event.target.value;
		}
		updateRows();
	});
	[eventStart, eventEnd].forEach((input) => input.addEventListener('input', updateRows));
	form.closest('form').addEventListener('submit', (event) => {
		if (!validateTimes()) event.preventDefault();
	});
	updateRows();
});
</script>
