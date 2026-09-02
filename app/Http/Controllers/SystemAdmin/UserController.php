<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with( 'roles' )->latest()->get();
        $roles = Role::orderBy( 'name' )->get();

        return view( 'system-admin.users.index', compact( 'users', 'roles' ) );
    }

    public function updateRoles( Request $request, User $user ): RedirectResponse
    {
        $validated = $request->validate( [
            'roles'   => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ] );

        $user->syncRoles( $validated['roles'] ?? [] );

        return redirect()->route( 'system-admin.users.index' )->with( 'success', 'User roles updated successfully.' );
    }
}
