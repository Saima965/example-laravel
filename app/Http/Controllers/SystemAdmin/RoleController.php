<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles       = Role::with( 'permissions' )->get();
        $permissions = Permission::orderBy( 'name' )->get();

        return view( 'system-admin.roles.index', compact( 'roles', 'permissions' ) );
    }

    public function store( Request $request ): RedirectResponse
    {
        $validated = $request->validate( [
            'name'          => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ] );

        $role = Role::create( [
            'name' => $validated['name'],
        ] );

        if ( !empty( $validated['permissions'] ) ) {
            $role->syncPermissions( $validated['permissions'] );
        }

        return redirect()->route( 'system-admin.roles.index' )->with( 'success', 'Role created successfully.' );
    }

    public function update( Request $request, Role $role ): RedirectResponse
    {
        $validated = $request->validate( [
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ] );

        $role->syncPermissions( $validated['permissions'] ?? [] );

        return redirect()->route( 'system-admin.roles.index' )->with( 'success', 'Role permissions updated successfully.' );
    }
}
