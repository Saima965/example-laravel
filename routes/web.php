<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\OrganizationRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SystemAdmin\DashboardController;
use App\Http\Controllers\SystemAdmin\OrganizationController;
use App\Http\Controllers\SystemAdmin\RoleController;
use App\Http\Controllers\SystemAdmin\UserController;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get( '/', function () {
    $upcomingEvents = Event::with( 'organization' )
        ->where( 'status', '!=', 'draft' )
        ->whereDate( 'event_date', '>=', now()->toDateString() )
        ->orderBy( 'event_date' )
        ->orderBy( 'event_time' )
        ->limit( 6 )
        ->get();

    $stats = [
        'totalEvents'            => Event::count(),
        'approvedOrganizations'  => Organization::where( 'status', 'approved' )->count(),
        'registeredParticipants' => DB::table( 'event_registrations' )->count(),
        'upcomingEvents'         => Event::where( 'status', '!=', 'draft' )
            ->whereDate( 'event_date', '>=', now()->toDateString() )
            ->count(),
    ];

    return view( 'welcome', compact( 'upcomingEvents', 'stats' ) );
} );

Route::get( '/dashboard', function () {
    return view( 'dashboard' );
} )->middleware( ['auth', 'verified'] )->name( 'dashboard' );

// Profile routes
Route::middleware( 'auth' )->group( function () {

    Route::get( '/profile', [ProfileController::class, 'edit'] )
        ->name( 'profile.edit' );

    Route::patch( '/profile', [ProfileController::class, 'update'] )
        ->name( 'profile.update' );

    Route::delete( '/profile', [ProfileController::class, 'destroy'] )
        ->name( 'profile.destroy' );
} );

// Event routes
Route::middleware( 'auth' )->group( function () {

    Route::get( '/events', [EventController::class, 'index'] )
        ->middleware( 'permission:view events' )
        ->name( 'events.index' );

    Route::get( '/events/drafts', [EventController::class, 'drafts'] )
        ->middleware( 'permission:create events' )
        ->name( 'events.drafts' );

    Route::get( '/events/create', [EventController::class, 'create'] )
        ->middleware( 'permission:create events' )
        ->name( 'events.create' );

    Route::get( '/events/{event}', [EventController::class, 'show'] )
        ->middleware( 'permission:view events' )
        ->name( 'events.show' );

    Route::get( '/events/{event}/registrants', [EventController::class, 'registrants'] )
        ->middleware( 'permission:view event registrants' )
        ->name( 'events.registrants' );

    Route::post( '/events/{event}/register', [EventController::class, 'register'] )
        ->middleware( 'permission:register for events' )
        ->name( 'events.register' );

    Route::post( '/events', [EventController::class, 'store'] )
        ->middleware( 'permission:create events' )
        ->name( 'events.store' );

    Route::post( '/categories', [\App\Http\Controllers\CategoryController::class, 'store'] )
        ->middleware( 'permission:create events' )
        ->name( 'categories.store' );

    Route::get( '/events/{event}/edit', [EventController::class, 'edit'] )
        ->name( 'events.edit' );

    Route::put( '/events/{event}', [EventController::class, 'update'] )
        ->name( 'events.update' );

    Route::delete( '/events/{event}', [EventController::class, 'destroy'] )
        ->name( 'events.destroy' );
} );

// Organization registration routes
Route::get( '/organization/register', [OrganizationRegistrationController::class, 'create'] )
    ->name( 'organization.register' );

Route::post( '/organization/register', [OrganizationRegistrationController::class, 'store'] )
    ->name( 'organization.register.store' );

Route::middleware( ['auth', 'role:system_admin'] )
    ->prefix( 'system-admin' )
    ->group( function () {

        Route::get( '/dashboard', [DashboardController::class, 'index'] )
            ->name( 'system-admin.dashboard' );

        Route::get( '/roles', [RoleController::class, 'index'] )
            ->name( 'system-admin.roles.index' );

        Route::post( '/roles', [RoleController::class, 'store'] )
            ->name( 'system-admin.roles.store' );

        Route::put( '/roles/{role}', [RoleController::class, 'update'] )
            ->name( 'system-admin.roles.update' );

        Route::get( '/users', [UserController::class, 'index'] )
            ->name( 'system-admin.users.index' );

        Route::put( '/users/{user}/roles', [UserController::class, 'updateRoles'] )
            ->name( 'system-admin.users.roles.update' );

        Route::get( '/organizations', [OrganizationController::class, 'index'] )
            ->name( 'system-admin.organizations.index' );

        Route::get( '/organization-requests', [OrganizationController::class, 'requests'] )
            ->name( 'system-admin.organization-requests.index' );

        Route::put( '/organizations/{organization}/approve', [OrganizationController::class, 'approve'] )
            ->name( 'system-admin.organizations.approve' );

        Route::put( '/organizations/{organization}/reject', [OrganizationController::class, 'reject'] )
            ->name( 'system-admin.organizations.reject' );

        Route::get( '/organization-context', [OrganizationController::class, 'select'] )
            ->name( 'system-admin.organization-context.select' );

    } );

require __DIR__ . '/auth.php';
