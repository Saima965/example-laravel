<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\OrganizationRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SystemAdmin\DashboardController;
use App\Http\Controllers\SystemAdmin\HomepageContentController;
use App\Http\Controllers\SystemAdmin\OrganizationController;
use App\Http\Controllers\SystemAdmin\RoleController;
use App\Http\Controllers\SystemAdmin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Public event routes
Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

Route::get('/events/{event}', [EventController::class, 'show'])
    ->whereNumber('event')
    ->name('events.show');

// Event routes requiring authentication
Route::middleware('auth')->group(function () {

    Route::get('/events/drafts', [EventController::class, 'drafts'])
        ->middleware('permission:create events')
        ->name('events.drafts');

    Route::get('/events/create', [EventController::class, 'create'])
        ->middleware('permission:create events')
        ->name('events.create');

    Route::get('/events/{event}/register', [EventController::class, 'registration'])
        ->name('events.register.page');

    Route::get('/events/{event}/registrants', [EventController::class, 'registrants'])
        ->middleware('permission:view event registrants')
        ->name('events.registrants');

    Route::post('/events/{event}/register', [EventController::class, 'register'])
        ->middleware('permission:register for events')
        ->name('events.register');

    Route::post('/events', [EventController::class, 'store'])
        ->middleware('permission:create events')
        ->name('events.store');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('permission:create events')
        ->name('categories.store');

    Route::get('/events/{event}/edit', [EventController::class, 'edit'])
        ->middleware('permission:edit events')
        ->name('events.edit');

    Route::put('/events/{event}', [EventController::class, 'update'])
        ->middleware('permission:edit events')
        ->name('events.update');

    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->middleware('permission:delete events')
        ->name('events.destroy');
});

// Organization registration routes
Route::get('/organization/register', [OrganizationRegistrationController::class, 'create'])
    ->name('organization.register');

Route::post('/organization/register', [OrganizationRegistrationController::class, 'store'])
    ->name('organization.register.store');

Route::middleware('auth')
    ->prefix('system-admin')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('role:system_admin')
            ->name('system-admin.dashboard');

        Route::get('/content', [HomepageContentController::class, 'index'])
            ->middleware('role:system_admin')
            ->name('system-admin.content.index');

        Route::get('/content/{section}', [HomepageContentController::class, 'edit'])
            ->middleware('role:system_admin')
            ->name('system-admin.content.edit');

        Route::put('/content/{section}', [HomepageContentController::class, 'update'])
            ->middleware('role:system_admin')
            ->name('system-admin.content.update');

        Route::get('/roles', [RoleController::class, 'index'])
            ->middleware('role:system_admin')
            ->name('system-admin.roles.index');

        Route::post('/roles', [RoleController::class, 'store'])
            ->middleware('role:system_admin')
            ->name('system-admin.roles.store');

        Route::put('/roles/{role}', [RoleController::class, 'update'])
            ->middleware('role:system_admin')
            ->name('system-admin.roles.update');

        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:manage users')
            ->name('system-admin.users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:create users')
            ->name('system-admin.users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:create users')
            ->name('system-admin.users.store');

        Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])
            ->middleware('permission:manage users')
            ->name('system-admin.users.roles.update');

        Route::get('/organizations', [OrganizationController::class, 'index'])
            ->middleware('role:system_admin')
            ->name('system-admin.organizations.index');

        Route::get('/organization-requests', [OrganizationController::class, 'requests'])
            ->middleware('role:system_admin')
            ->name('system-admin.organization-requests.index');

        Route::put('/organizations/{organization}/approve', [OrganizationController::class, 'approve'])
            ->middleware('role:system_admin')
            ->name('system-admin.organizations.approve');

        Route::put('/organizations/{organization}/reject', [OrganizationController::class, 'reject'])
            ->middleware('role:system_admin')
            ->name('system-admin.organizations.reject');

        Route::get('/organization-context', [OrganizationController::class, 'select'])
            ->middleware('role:system_admin')
            ->name('system-admin.organization-context.select');

    });

require __DIR__.'/auth.php';
