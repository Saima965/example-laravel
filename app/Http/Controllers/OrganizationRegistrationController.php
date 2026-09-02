<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationRegistrationController extends Controller
{
    public function create()
    {
        return view( 'organizations.register' );
    }

    public function store( Request $request )
    {
        $validated = $request->validate( [
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:organizations,email',
            'phone'       => 'nullable|string|max:20',
            'address'     => 'nullable|string|max:500',
            'description' => 'nullable|string',
        ] );

        Organization::create( [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'address'     => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'status'      => 'pending',
        ] );

        return redirect()
            ->route( 'login' )
            ->with(
                'success',
                'Organization registration submitted successfully. Please wait for admin approval.'
            );
    }
}
