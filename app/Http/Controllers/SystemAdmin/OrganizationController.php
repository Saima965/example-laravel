<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(): View
    {
        $organizationContext = session('system_admin.organization_context', 'all');
        $organizations = Organization::where('status', 'approved')
            ->withCount(['users', 'events'])
            ->orderBy('name')
            ->get();
        $organization = is_numeric($organizationContext)
        ? Organization::where('status', 'approved')->findOrFail($organizationContext)
        : null;

        $users = User::with('organization')->latest()->when(
            $organizationContext === 'unassigned',
            fn ($query) => $query->whereNull('organization_id'),
            fn ($query) => is_numeric($organizationContext)
            ? $query->where('organization_id', $organizationContext)
            : $query
        )->get();

        $events = Event::with(['organization', 'organizer'])->latest()->when(
            is_numeric($organizationContext),
            fn ($query) => $query->where('organization_id', $organizationContext),
            fn ($query) => $query
        )->get();

        return view('system-admin.organizations.index', compact(
            'organizationContext',
            'organizations',
            'organization',
            'users',
            'events'
        ));
    }

    public function requests(): View
    {
        $organizationRequests = Organization::where('status', 'pending')
            ->withCount('users')
            ->latest()
            ->get();
        $organizations = Organization::where('status', 'approved')->orderBy('name')->get();

        return view('system-admin.organizations.requests', compact('organizationRequests', 'organizations'));
    }

    public function select(Request $request): RedirectResponse
    {
        $allowedContexts = array_merge(
            ['all', 'unassigned'],
            Organization::where('status', 'approved')->pluck('id')->map(fn ($id) => (string) $id)->all()
        );

        $validated = $request->validate([
            'organization_id' => ['required', Rule::in($allowedContexts)],
        ]);

        session(['system_admin.organization_context' => $validated['organization_id']]);

        return redirect()->back();
    }

    public function approve(Organization $organization): RedirectResponse
    {
        if ($organization->status !== 'pending') {
            return redirect()->route('system-admin.organization-requests.index')
                ->with('error', 'Only pending organization requests can be approved.');
        }

        DB::transaction(function () use ($organization): void {
            $organization->update(['status' => 'approved']);

            $user = User::create([
                'name' => $organization->name.' Admin',
                'email' => 'organization-'.$organization->id.'@example.com',
                'password' => 'password',
                'organization_id' => $organization->id,
            ]);

            $user->assignRole('organization_super_admin');
        });

        return redirect()->route('system-admin.organization-requests.index')
            ->with('success', 'Organization approved and dummy user created successfully.');
    }

    public function reject(Organization $organization): RedirectResponse
    {
        if ($organization->status !== 'pending') {
            return redirect()->route('system-admin.organization-requests.index')
                ->with('error', 'Only pending organization requests can be rejected.');
        }

        $organization->update(['status' => 'rejected']);

        return redirect()->route('system-admin.organization-requests.index')
            ->with('success', 'Organization request rejected successfully.');
    }
}
