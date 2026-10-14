<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $organizationContext = session('system_admin.organization_context', 'all');
        $selectedOrganization = $request->input('organization_id');
        $searchTerm = trim((string) $request->input('event_search', ''));

        $events = Event::with('organization')
            ->where('status', '!=', 'draft')
            ->when(
                $user && $user->hasRole('system_admin') && $organizationContext === 'unassigned',
                fn ($query) => $query->whereNull('organization_id')
            )
            ->when(
                $user && $user->hasRole('system_admin') && is_numeric($organizationContext),
                fn ($query) => $query->where('organization_id', $organizationContext)
            )
            ->when(
                $user && ! $user->hasRole('system_admin') && ! $user->can('view events'),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->when(
                $user && $selectedOrganization !== null && $selectedOrganization !== '',
                fn ($query) => $query->where('organization_id', $selectedOrganization)
            )
            ->when(
                $selectedOrganization !== null && $selectedOrganization !== '' && ! $user,
                fn ($query) => $query->where('organization_id', $selectedOrganization)
            )
            ->when(
                $searchTerm !== '',
                fn ($query) => $query->where(fn ($q) => $q
                    ->where('title', 'like', "%{$searchTerm}%")
                    ->orWhereHas('organization', fn ($organizationQuery) => $organizationQuery->where('name', 'like', "%{$searchTerm}%"))
                )
            )
            ->when(! $user, fn ($query) => $query->whereDate('event_date', '>=', now()->toDateString()))
            ->latest()
            ->get();

        $registeredEventIds = $user?->registeredEvents()->pluck('events.id')->all() ?? [];
        $organizations = Organization::where('status', 'approved')->orderBy('name')->get();

        return view('events.index', compact('events', 'registeredEventIds', 'organizations', 'selectedOrganization', 'searchTerm'));
    }

    public function drafts(): View
    {
        $user = Auth::user();

        $events = Event::with('organization')
            ->where('status', 'draft')
            ->when(
                ! $user->hasRole('system_admin'),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $registeredEventIds = $user->registeredEvents()->pluck('events.id')->all();
        $organizations = Organization::where('status', 'approved')->orderBy('name')->get();

        return view('events.index', compact('events', 'registeredEventIds', 'organizations'))
            ->with('draftsOnly', true);
    }

    public function show(Event $event): View
    {
        $this->ensureDraftAccess($event);
        $event->load([
            'organization',
            'category',
            'organizer',
            'activities',
            'registrants',
        ]);
        $isRegistered = Auth::id() !== null && $event->registrants()->whereKey(Auth::id())->exists();

        return view('events.show', compact('event', 'isRegistered'));
    }

    public function registration(Event $event): RedirectResponse
    {
        $this->ensureDraftAccess($event);

        return redirect()->route('events.show', $event);
    }

    public function registrants(Event $event): View
    {
        $event->load(['organization', 'registrants' => fn ($query) => $query->orderBy('name')]);

        return view('events.registrants', compact('event'));
    }

    public function register(Event $event): RedirectResponse
    {
        $event->registrants()->syncWithoutDetaching([Auth::id()]);

        return back()->with('success', 'You are registered for this event.');
    }

    public function create(): View
    {
        $organizations = Auth::user()->hasRole('system_admin')
        ? Organization::where('status', 'approved')->orderBy('name')->get()
        : collect();
        $organizationContext = session('system_admin.organization_context', 'all');

        return view('events.create', compact('organizations', 'organizationContext'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);
        $validated['activities'] = $this->storeActivityAttachments($request, $validated['activities'] ?? []);
        $validated['cover_image_path'] = $this->storeCoverImage($request);
        $validated['organization_id'] = $this->resolveOrganizationId($request);
        $validated['user_id'] = Auth::id();
        $validated['status'] = $this->resolveStatus($request);
        $validated = $this->normalizeDraftValues($validated);

        DB::transaction(function () use ($validated): void {
            $event = Event::create($validated);
            $event->activities()->createMany($validated['activities'] ?? []);
        });

        $message = $validated['status'] === 'draft'
        ? 'Draft saved successfully.'
        : 'Event created successfully!';

        return redirect()
            ->route($validated['status'] === 'draft' ? 'events.drafts' : 'events.index')
            ->with('success', $message);
    }

    public function edit(Event $event): View
    {
        $this->ensureCanManage($event);
        $event->load('activities');

        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->ensureCanManage($event);
        $validated = $this->validateEvent($request, $event);
        $existingAttachments = $event->activities()->pluck('attachment_path')->values()->all();
        $validated['activities'] = $this->storeActivityAttachments($request, $validated['activities'] ?? [], $existingAttachments);
        $validated['cover_image_path'] = $this->storeCoverImage($request, $event->cover_image_path);
        $validated['status'] = $this->resolveStatus($request, $event);
        $validated = $this->normalizeDraftValues($validated);

        DB::transaction(function () use ($event, $validated): void {
            $event->update($validated);
            $event->activities()->delete();
            $event->activities()->createMany($validated['activities'] ?? []);
        });

        $message = $validated['status'] === 'draft'
        ? 'Draft updated successfully.'
        : 'Event updated successfully.';

        return redirect()->route($validated['status'] === 'draft' ? 'events.drafts' : 'events.index')
            ->with('success', $message);
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->ensureCanDelete($event);

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    private function resolveStatus(Request $request, ?Event $event = null): string
    {
        if ($request->input('save_action') === 'draft') {
            return 'draft';
        }

        if ($event?->status === 'draft') {
            return 'pending';
        }

        return $event?->status ?? 'pending';
    }

    private function normalizeDraftValues(array $validated): array
    {
        if (($validated['status'] ?? null) !== 'draft') {
            return $validated;
        }

        foreach (['title', 'description', 'location', 'event_date', 'event_start_time', 'event_end_time', 'capacity'] as $field) {
            if (array_key_exists($field, $validated) && ($validated[$field] === '' || $validated[$field] === null)) {
                $validated[$field] = null;
            }
        }

        $validated['activities'] = collect($validated['activities'] ?? [])
            ->map(function ($activity) {
                foreach (['title', 'description', 'start_time', 'end_time'] as $field) {
                    if (array_key_exists($field, $activity) && ($activity[$field] === '' || $activity[$field] === null)) {
                        $activity[$field] = null;
                    }
                }

                $hasAnyValue = collect($activity)->some(fn ($value) => $value !== null && $value !== '');

                return $hasAnyValue ? $activity : null;
            })
            ->filter()
            ->values()
            ->all();

        return $validated;
    }

    private function validateEvent(Request $request, ?Event $event = null): array
    {
        $isDraft = $request->input('save_action') === 'draft';
        $normalizeTime = static fn ($time): ?string => $time === null || $time === '' ? null : substr((string) $time, 0, 5);
        $existingStartTime = $event ? $normalizeTime($event->event_start_time ?: $event->event_time) : null;
        $existingEndTime = $event ? $normalizeTime($event->event_end_time) : null;
        $preservingExistingSchedule = $event !== null
            && $normalizeTime($request->input('event_start_time')) === $existingStartTime
            && $normalizeTime($request->input('event_end_time')) === $existingEndTime;
        $eventStartTimeRules = [
            $isDraft || ($preservingExistingSchedule && $existingStartTime === null) ? 'nullable' : 'required',
            'date_format:H:i',
        ];
        $eventEndTimeRules = [
            $isDraft || ($preservingExistingSchedule && $existingEndTime === null) ? 'nullable' : 'required',
            'date_format:H:i',
        ];

        if (! $isDraft && ! $preservingExistingSchedule) {
            $eventEndTimeRules[] = 'after:event_start_time';
        }

        $validator = Validator::make($request->all(), [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'title' => [$isDraft ? 'nullable' : 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            'location' => [$isDraft ? 'nullable' : 'required', 'string', 'max:255'],
            'event_date' => [$isDraft ? 'nullable' : 'required', 'date'],
            'event_start_time' => $eventStartTimeRules,
            'event_end_time' => $eventEndTimeRules,
            'capacity' => ['nullable', 'integer', 'min:1'],
            'activities' => ['nullable', 'array'],
            'activities.*.title' => [$isDraft ? 'nullable' : 'required', 'string', 'max:255'],
            'activities.*.description' => ['nullable', 'string'],
            'activities.*.attachment' => ['nullable', 'file', 'max:10240'],
            'activities.*.start_time' => [$isDraft ? 'nullable' : 'required', 'date_format:H:i'],
            'activities.*.end_time' => [$isDraft ? 'nullable' : 'required', 'date_format:H:i'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            $start = $request->input('event_start_time');
            $end = $request->input('event_end_time');
            $activities = $request->input('activities', []);

            if (! $start || ! $end) {
                return;
            }

            foreach ($activities as $index => $activity) {
                if ($index === 0 && ($activity['start_time'] ?? null) !== $start) {
                    $validator->errors()->add(
                        "activities.$index.start_time",
                        'The first activity must start at the event start time.'
                    );
                }

                if (($activity['start_time'] ?? '') < $start || ($activity['end_time'] ?? '') > $end) {
                    $validator->errors()->add(
                        "activities.$index.end_time",
                        'Activities must stay within the event start and end time.'
                    );
                }

                if (($activity['end_time'] ?? '') <= ($activity['start_time'] ?? '')) {
                    $validator->errors()->add(
                        "activities.$index.end_time",
                        'The activity end time must be after its start time.'
                    );
                }
            }
        });

        return $validator->validate();
    }

    private function storeActivityAttachments(Request $request, array $activities, array $existingAttachments = []): array
    {
        foreach ($activities as $index => $activity) {
            $attachment = $request->file("activities.$index.attachment");

            if ($attachment instanceof UploadedFile && $attachment->isValid() && $attachment->getRealPath()) {
                $activity['attachment_path'] = $attachment->store('activity-attachments', 'public');
            } elseif (isset($existingAttachments[$index])) {
                $activity['attachment_path'] = $existingAttachments[$index];
            } elseif ($attachment instanceof UploadedFile && $attachment->getError() !== UPLOAD_ERR_NO_FILE) {
                throw ValidationException::withMessages([
                    "activities.$index.attachment" => 'The attachment could not be uploaded (PHP error '.$attachment->getError().'). Please restart Laragon and try again.',
                ]);
            }

            unset($activity['attachment']);
            $activities[$index] = $activity;
        }

        return $activities;
    }

    private function storeCoverImage(Request $request, ?string $existingPath = null): ?string
    {
        $coverImage = $request->file('cover_image');

        if ($coverImage instanceof UploadedFile && $coverImage->isValid() && $coverImage->getRealPath()) {
            if ($existingPath && Storage::disk('public')->exists($existingPath)) {
                Storage::disk('public')->delete($existingPath);
            }

            return $coverImage->store('event-covers', 'public');
        }

        if ($coverImage instanceof UploadedFile && $coverImage->getError() !== UPLOAD_ERR_NO_FILE) {
            throw ValidationException::withMessages([
                'cover_image' => 'The cover image could not be uploaded (PHP error '.$coverImage->getError().'). Please restart Laragon and try again.',
            ]);
        }

        return $existingPath;
    }

    private function resolveOrganizationId(Request $request): int
    {
        $user = Auth::user();

        if (! $user->hasRole('system_admin')) {
            abort_unless($user->organization_id, 403, 'You must belong to an organization to create an event.');

            return $user->organization_id;
        }

        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
        ]);

        abort_unless(
            Organization::where('id', $validated['organization_id'])->where('status', 'approved')->exists(),
            422,
            'Events can only be created for approved organizations.'
        );

        return $validated['organization_id'];
    }

    private function ensureCanManage(Event $event): void
    {
        $user = Auth::user();

        abort_unless(
            $user->can('edit events') && (
                $user->hasRole('system_admin') || $event->organization_id === $user->organization_id
            ),
            403
        );
    }

    private function ensureCanDelete(Event $event): void
    {
        $user = Auth::user();

        abort_unless(
            $user->can('delete events') && (
                $user->hasRole('system_admin') || $event->organization_id === $user->organization_id
            ),
            403
        );
    }

    private function ensureDraftAccess(Event $event): void
    {
        if ($event->status !== 'draft') {
            return;
        }

        $user = Auth::user();

        if (! $user) {
            abort(404);
        }

        abort_unless(
            $user->hasRole('system_admin') || ($event->user_id === $user->id && $event->organization_id === $user->organization_id),
            403
        );
    }
}
