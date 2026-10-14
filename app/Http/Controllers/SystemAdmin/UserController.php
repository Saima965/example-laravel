<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $organizationContext = session('system_admin.organization_context', 'all');
        $users = User::with(['roles', 'organization'])->latest()->when(
            $organizationContext === 'unassigned',
            fn ($query) => $query->whereNull('organization_id'),
            fn ($query) => is_numeric($organizationContext)
            ? $query->where('organization_id', $organizationContext)
            : $query
        )->get();
        $roles = Role::orderBy('name')->get();

        return view('system-admin.users.index', compact('users', 'roles', 'organizationContext'));
    }

    public function create(): View
    {
        $user = Auth::user();
        $roles = $user->hasRole('system_admin')
        ? Role::orderBy('name')->get()
        : Role::where('name', '!=', 'system_admin')->orderBy('name')->get();
        $organizations = $user->hasRole('system_admin')
        ? Organization::where('status', 'approved')->orderBy('name')->get()
        : Organization::where('id', $user->organization_id)->where('status', 'approved')->get();

        return view('system-admin.users.create', compact('roles', 'organizations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $isSystemAdmin = $user->hasRole('system_admin');
        $organizationId = $isSystemAdmin ? $request->input('organization_id') : $user->organization_id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => [
                'nullable',
                'string',
                'exists:roles,name',
                Rule::notIn($isSystemAdmin ? [] : ['system_admin']),
            ],
            'organization_id' => [
                $isSystemAdmin ? 'nullable' : 'required',
                'integer',
                'exists:organizations,id',
                Rule::in($isSystemAdmin ? Organization::where('status', 'approved')->pluck('id') : [$organizationId]),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'organization_id' => $validated['organization_id'] ?? null,
            'email_verified_at' => now(),
        ]);

        if ($validated['role'] ?? null) {
            $user->assignRole($validated['role']);
        }

        return redirect()->route('system-admin.users.index')->with('success', 'User created successfully.');
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $isSystemAdmin = Auth::user()->hasRole('system_admin');
        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => [
                'nullable',
                'string',
                'exists:roles,name',
                Rule::notIn($isSystemAdmin ? [] : ['system_admin']),
            ],
        ]);

        $roles = array_values(array_filter($validated['roles'] ?? [], fn (?string $role): bool => filled($role)));

        $user->syncRoles($roles);

        return redirect()->route('system-admin.users.index')->with('success', 'User roles updated successfully.');
    }
}
