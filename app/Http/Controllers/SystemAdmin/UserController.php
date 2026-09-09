<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $organizationContext = session( 'system_admin.organization_context', 'all' );
        $users               = User::with( ['roles', 'organization'] )->latest()->when(
            $organizationContext === 'unassigned',
            fn( $query ) => $query->whereNull( 'organization_id' ),
            fn( $query ) => is_numeric( $organizationContext )
            ? $query->where( 'organization_id', $organizationContext )
            : $query
        )->get();
        $roles         = Role::orderBy( 'name' )->get();
        $organizations = Organization::where( 'status', 'approved' )->orderBy( 'name' )->get();

        return view( 'system-admin.users.index', compact( 'users', 'roles', 'organizations', 'organizationContext' ) );
    }

    public function updateRoles( Request $request, User $user ): RedirectResponse
    {
        $validated = $request->validate( [
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['nullable', 'string', 'exists:roles,name'],
        ] );

        $roles = array_values( array_filter( $validated['roles'] ?? [], fn( ?string $role ): bool => filled( $role ) ) );

        $user->syncRoles( $roles );

        return redirect()->route( 'system-admin.users.index' )->with( 'success', 'User roles updated successfully.' );
    }

    public function updateOrganization( Request $request, User $user ): RedirectResponse
    {
        $validated = $request->validate( [
            'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
        ] );

        $user->update( [
            'organization_id' => $validated['organization_id'] ?? null,
        ] );

        return redirect()->route( 'system-admin.users.index' )->with( 'success', 'User organization updated successfully.' );
    }
}
