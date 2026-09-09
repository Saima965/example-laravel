# Assign Organization to a User

This document explains how a system administrator can assign an organization to any user, how the feature was implemented, and how the request flows through the application.

## 1. Feature Goal

The system administrator must be able to:

1. Open the system-admin users page.
2. See every registered user.
3. See the user's current organization.
4. Select an organization for any user.
5. Save the assignment.
6. Remove the assignment later by selecting `No organization`.

Only users with the `system_admin` role can access this feature.

## 2. Existing Database Structure

The users table already contains a nullable `organization_id` column from:

`database/migrations/2026_08_19_050000_add_organization_id_to_users_table.php`

The column is defined as a foreign key:

- It references the `organizations.id` column.
- It allows `NULL`, so a user may have no organization.
- It uses `nullOnDelete()`, so deleting an organization automatically clears the organization assignment from its users instead of deleting those users.

The organizations table is created by:

`database/migrations/2026_08_19_040000_create_organizations_table.php`

Each organization has an ID and a name. The assignment form uses the organization ID as the submitted value and displays the organization name to the administrator.

## 3. User Model Relationship

File changed:

`app/Models/User.php`

The user model contains this relationship:

```php
public function organization(): BelongsTo
{
    return $this->belongsTo(Organization::class);
}
```

This means:

- One user belongs to zero or one organization.
- `$user->organization` returns the related organization.
- `$user->organization_id` contains the stored foreign key.
- When no organization is assigned, `$user->organization_id` is `NULL`.

The model's fillable fields also include `organization_id`:

```php
#[Fillable(['name', 'email', 'password', 'organization_id'])]
```

This is required because the controller saves the value using mass assignment with `$user->update(...)`.

## 4. Route Added for Assignment

File changed:

`routes/web.php`

The route is:

```php
Route::put('/users/{user}/organization', [UserController::class, 'updateOrganization'])
    ->name('system-admin.users.organization.update');
```

The route is inside this middleware group:

```php
Route::middleware(['auth', 'role:system_admin'])
    ->prefix('system-admin')
```

Therefore, Laravel requires:

1. The administrator to be logged in.
2. The logged-in user to have the `system_admin` role.
3. The request to use the `PUT` HTTP method.
4. The target user to exist, because `{user}` uses route model binding.

The final URL pattern is:

```text
PUT /system-admin/users/{user}/organization
```

Example:

```text
PUT /system-admin/users/12/organization
```

The route name used by the Blade form is:

```text
system-admin.users.organization.update
```

## 5. Loading Data for the Users Page

File changed:

`app/Http/Controllers/SystemAdmin/UserController.php`

The `index()` method now loads three data sets:

```php
$users = User::with(['roles', 'organization'])->latest()->get();
$roles = Role::orderBy('name')->get();
$organizations = Organization::orderBy('name')->get();
```

What each query provides:

- `$users`: all users, newest first.
- `roles`: all available roles for the existing role assignment form.
- `organizations`: all organizations sorted alphabetically by name.
- `with(['roles', 'organization'])`: eager loads roles and organizations so the view can display them without making a separate database query for every user.

All three variables are passed to the view:

```php
return view('system-admin.users.index', compact('users', 'roles', 'organizations'));
```

## 6. Organization Assignment Controller Method

File changed:

`app/Http/Controllers/SystemAdmin/UserController.php`

The new method is:

```php
public function updateOrganization(Request $request, User $user): RedirectResponse
```

The method receives:

- `$request`: the submitted form data.
- `$user`: the user selected by the route's `{user}` parameter.

### 6.1 Validation

The submitted organization ID is validated with:

```php
$validated = $request->validate([
    'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
]);
```

The validation rules mean:

- `nullable`: an empty value is allowed when clearing an assignment.
- `integer`: the value must be a numeric database ID.
- `exists:organizations,id`: the selected organization must exist in the organizations table.

Invalid input is rejected automatically by Laravel. The user is redirected back with validation errors, and the database is not updated.

### 6.2 Saving the Assignment

After validation, the user is updated:

```php
$user->update([
    'organization_id' => $validated['organization_id'] ?? null,
]);
```

Two outcomes are possible:

- A valid organization ID is stored on the user's `organization_id` column.
- An empty selection stores `NULL` and removes the user's organization.

### 6.3 Redirect After Saving

After a successful update, the administrator is redirected to:

```text
/system-admin/users
```

The controller also flashes this success message into the session:

```text
User organization updated successfully.
```

## 7. Users Page Changes

File changed:

`resources/views/system-admin/users/index.blade.php`

The users table now includes two organization-related columns:

1. `Organization`: displays the user's current organization.
2. `Assign Organization`: contains the assignment form.

### 7.1 Displaying the Current Organization

The current organization is displayed with:

```blade
{{ $user->organization?->name ?? 'No organization' }}
```

This safely handles both cases:

- If an organization exists, its name is displayed.
- If the user has no organization, `No organization` is displayed.

### 7.2 Assignment Form

Each user row has its own form:

```blade
<form method="POST" action="{{ route('system-admin.users.organization.update', $user) }}">
    @csrf
    @method('PUT')
    <select name="organization_id">
        <option value="">No organization</option>
        @foreach ($organizations as $organization)
            <option value="{{ $organization->id }}">
                {{ $organization->name }}
            </option>
        @endforeach
    </select>
    <button type="submit">Update</button>
</form>
```

Important details:

- Blade's `@csrf` protects the form against cross-site request forgery.
- HTML forms do not directly support `PUT`, so `@method('PUT')` creates Laravel's method spoofing field.
- The select field is named `organization_id`, matching the controller validation key.
- The first option is empty and represents no organization.
- Each available organization is rendered as an option.
- The current organization is automatically selected using the user's `organization_id`.

## 8. Complete Workflow

The complete request workflow is:

1. The system administrator opens `/system-admin/users`.
2. Laravel checks the `auth` middleware.
3. Laravel checks the `role:system_admin` middleware.
4. `UserController::index()` loads users, roles, and organizations.
5. The users Blade view displays one row for each user.
6. The administrator selects an organization in that user's form.
7. The administrator clicks `Update`.
8. The browser submits a `POST` request containing Laravel's hidden `_method=PUT` field.
9. Laravel resolves the form action to `system-admin.users.organization.update`.
10. Route model binding loads the target `User` model.
11. `UserController::updateOrganization()` validates `organization_id`.
12. Laravel confirms that the selected organization exists.
13. The controller updates the user's `organization_id`.
14. Laravel redirects back to the users page.
15. The page displays the newly assigned organization.

## 9. Clearing an Assignment

To remove a user's organization:

1. Open the system-admin users page.
2. Find the user.
3. Select `No organization`.
4. Click `Update`.

The browser submits an empty `organization_id`. Because the field is nullable, validation succeeds. The controller saves `NULL`, and the page displays `No organization`.

## 10. Security Behavior

The feature is protected at the route group level. A normal authenticated user cannot use this route because the route requires the `system_admin` role.

The controller also validates the organization ID against the database. An administrator cannot assign a random ID that does not represent an existing organization.

The form includes CSRF protection, and the target user is resolved through Laravel route model binding.

## 11. Test Coverage

File changed:

`tests/Feature/SystemAdminRoleManagementTest.php`

The feature test creates:

- A test user.
- A test organization.

It then verifies that a system administrator can:

1. Submit the organization assignment route.
2. Persist the organization's ID on the user.
3. Submit the route again with an empty value.
4. Clear the user's organization by setting `organization_id` to `NULL`.

The test uses the same named route as the production form:

```text
system-admin.users.organization.update
```

## 12. Files Involved

Files changed for the feature:

- `app/Http/Controllers/SystemAdmin/UserController.php`
- `app/Models/User.php`
- `routes/web.php`
- `resources/views/system-admin/users/index.blade.php`
- `tests/Feature/SystemAdminRoleManagementTest.php`

Existing files used by the feature:

- `app/Models/Organization.php`
- `database/migrations/2026_08_19_040000_create_organizations_table.php`
- `database/migrations/2026_08_19_050000_add_organization_id_to_users_table.php`

Documentation file:

- `assign organozation.md`

## 13. Verification Status

The following checks were completed:

- PHP syntax checks passed for the changed PHP files.
- Editor diagnostics passed for the backend implementation files.
- Laravel route registration confirmed the organization update route.
- Laravel Pint formatting completed.

The feature test could not execute in the current environment because the PHP SQLite PDO driver is not installed. The test requires the SQLite driver because the test configuration uses an in-memory SQLite database.
