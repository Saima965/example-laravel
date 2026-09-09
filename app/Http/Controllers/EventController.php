<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $organizationContext = session('system_admin.organization_context', 'all');
        $events = Event::with('organization')
            ->when(
                $user->hasRole('system_admin') && $organizationContext === 'unassigned',
                fn ($query) => $query->whereNull('organization_id')
            )
            ->when(
                $user->hasRole('system_admin') && is_numeric($organizationContext),
                fn ($query) => $query->where('organization_id', $organizationContext)
            )
            ->when(
                ! $user->hasRole('system_admin'),
                fn ($query) => $query->where('organization_id', $user->organization_id)
            )
            ->latest()
            ->get();

        return view('events.index', compact('events'));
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
        $validated['organization_id'] = $this->resolveOrganizationId($request);
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Event::create($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    public function edit(Event $event): View
    {
        $this->ensureCanManage($event);

        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->ensureCanManage($event);

        $event->update($this->validateEvent($request));

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->ensureCanManage($event);

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'event_time' => ['required'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ]);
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
            $user->hasRole('system_admin') || $event->organization_id === $user->organization_id,
            403
        );
    }
}
