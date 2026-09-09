<div class="space-y-4">
    <div>
        <label for="title" class="block font-medium text-sm text-gray-700">Event Title</label>
        <input id="title" type="text" name="title" value="{{ old('title', $event->title ?? '') }}" class="block mt-1 w-full border-gray-300 rounded-md" required>
        @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="description" class="block font-medium text-sm text-gray-700">Description</label>
        <textarea id="description" name="description" rows="5" class="block mt-1 w-full border-gray-300 rounded-md">{{ old('description', $event->description ?? '') }}</textarea>
        @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="location" class="block font-medium text-sm text-gray-700">Location</label>
        <input id="location" type="text" name="location" value="{{ old('location', $event->location ?? '') }}" class="block mt-1 w-full border-gray-300 rounded-md" required>
        @error('location')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="event_date" class="block font-medium text-sm text-gray-700">Event Date</label>
        <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $event->event_date ?? '') }}" class="block mt-1 w-full border-gray-300 rounded-md" required>
        @error('event_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="event_time" class="block font-medium text-sm text-gray-700">Event Time</label>
        <input id="event_time" type="time" name="event_time" value="{{ old('event_time', $event->event_time ?? '') }}" class="block mt-1 w-full border-gray-300 rounded-md" required>
        @error('event_time')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="capacity" class="block font-medium text-sm text-gray-700">Maximum Capacity</label>
        <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $event->capacity ?? '') }}" min="1" class="block mt-1 w-full border-gray-300 rounded-md">
        @error('capacity')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">{{ $submitLabel }}</button>
</div>
