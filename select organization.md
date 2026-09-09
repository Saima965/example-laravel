# Select Organization

This document explains the system-admin organization selector: where the changes were made, what each file does, and how the complete workflow operates.

## 1. Feature Purpose

A system administrator can select an organization context from the navigation bar.

Available selections are:

- `All organizations`
- A specific organization
- `Users without organization`

The selected context is remembered in the session. It controls what the system administrator sees on the Users page and the Organizations overview page.

## 2. Available User Workflows

### All organizations

When `All organizations` is selected:

- The Organizations page shows every organization.
- Each organization shows its user count and event count.
- The Users panel shows all users.
- The Events panel shows all events.

### Specific organization

When one organization is selected:

- The Organizations page shows that organization's information.
- The Users panel shows only users assigned to that organization.
- The Events panel shows only events belonging to that organization.

### Users without organization

When `Users without organization` is selected:

- The Users panel shows only users whose `organization_id` is `NULL`.
- The page displays an `Assign organizations` link.
- The link opens the Users page, where the administrator can assign an organization to each unassigned user.

Events cannot normally be unassigned because the events table requires an `organization_id` value.

## 3. File: `app/Providers/AppServiceProvider.php`

### Change made

A view composer was added for the navigation view:

```php
View::composer('layouts.navigation', function ($view): void {
    $organizations = collect();
    $organizationContext = session('system_admin.organization_context', 'all');

    if (Auth::check() && request()->routeIs('system-admin.*')) {
        $organizations = Organization::orderBy('name')->get();
    }

    $view->with(compact('organizations', 'organizationContext'));
});
```

### Purpose

The navigation Blade file needs two values on every system-admin page:

- `$organizations`: the list used to populate the selector.
- `$organizationContext`: the currently selected value.

The context is read from the session using this key:

```text
system_admin.organization_context
```

If the session does not contain a selection, the default is:

```text
all
```

The organizations are loaded only for authenticated system-admin routes. This avoids loading the organization list for unrelated public or normal-user pages.

## 4. File: `resources/views/layouts/navigation.blade.php`

### Desktop selector

A selector form was added inside the system-admin navigation links:

```blade
<form method="GET" action="{{ route('system-admin.organization-context.select') }}">
    <select name="organization_id" onchange="this.form.submit()">
        <option value="all">All organizations</option>
        <option value="unassigned">Users without organization</option>

        @foreach ($organizations as $organization)
            <option value="{{ $organization->id }}">
                {{ $organization->name }}
            </option>
        @endforeach
    </select>
</form>
```

### How it works

- The form uses the named route `system-admin.organization-context.select`.
- The selected value is submitted as `organization_id`.
- `onchange="this.form.submit()"` submits immediately after the administrator changes the selection.
- The selected option is marked with `selected` based on `$organizationContext`.

### Mobile selector

A second selector was added to the responsive navigation menu. It uses the same route and the same values, but is styled to fit the mobile menu.

Both desktop and mobile navigation therefore update the same session value and produce the same filtering behavior.

## 5. File: `routes/web.php`

### Controller import

The system-admin organization controller was imported:

```php
use App\Http\Controllers\SystemAdmin\OrganizationController;
```

### Organization overview route

```php
Route::get('/organizations', [OrganizationController::class, 'index'])
    ->name('system-admin.organizations.index');
```

This route opens the organization overview page.

### Context selection route

```php
Route::get('/organization-context', [OrganizationController::class, 'select'])
    ->name('system-admin.organization-context.select');
```

This route receives the selected organization context, validates it, stores it in the session, and redirects back.

### Security middleware

Both routes are inside this group:

```php
Route::middleware(['auth', 'role:system_admin'])
    ->prefix('system-admin')
    ->group(function () {
        // system-admin routes
    });
```

This adds the following protections:

- `auth`: the user must be logged in.
- `role:system_admin`: the user must have the system administrator role.
- `prefix('system-admin')`: every route URL starts with `/system-admin`.

The final URLs are:

```text
GET /system-admin/organizations
GET /system-admin/organization-context
```

## 6. File: `app/Http/Controllers/SystemAdmin/OrganizationController.php`

This controller handles both the organization overview and the context selector.

### 6.1 `index()` method

```php
public function index(): View
```

This method reads the selected context:

```php
$organizationContext = session('system_admin.organization_context', 'all');
```

It then loads all organizations with aggregate counts:

```php
$organizations = Organization::withCount(['users', 'events'])
    ->orderBy('name')
    ->get();
```

The `withCount()` call provides:

- `users_count`
- `events_count`

If a specific organization ID is selected, that organization is loaded:

```php
$organization = is_numeric($organizationContext)
    ? Organization::findOrFail($organizationContext)
    : null;
```

If the value is `all` or `unassigned`, there is no single selected organization, so `$organization` is `null`.

### 6.2 Filtering users

Users are loaded with their organization relationship:

```php
$users = User::with('organization')->latest()->when(
    $organizationContext === 'unassigned',
    fn ($query) => $query->whereNull('organization_id'),
    fn ($query) => is_numeric($organizationContext)
        ? $query->where('organization_id', $organizationContext)
        : $query
)->get();
```

The query behaves as follows:

- Context `unassigned`: adds `whereNull('organization_id')`.
- Numeric context: adds `where('organization_id', $organizationContext)`.
- Context `all`: adds no organization filter.

### 6.3 Filtering events

Events are loaded with their organization and organizer:

```php
$events = Event::with(['organization', 'organizer'])->latest()->when(
    is_numeric($organizationContext),
    fn ($query) => $query->where('organization_id', $organizationContext),
    fn ($query) => $query
)->get();
```

The query behaves as follows:

- Numeric context: only events belonging to that organization are returned.
- Context `all`: all events are returned.
- Context `unassigned`: all events are returned because events require an organization ID in the database. The unassigned context is intended to find users who need an organization assignment.

Finally, the controller passes all data to the view:

```php
return view('system-admin.organizations.index', compact(
    'organizationContext',
    'organizations',
    'organization',
    'users',
    'events'
));
```

### 6.4 `select()` method

```php
public function select(Request $request): RedirectResponse
```

This method handles the navbar selector.

First, it builds the allowed values:

```php
$allowedContexts = array_merge(
    ['all', 'unassigned'],
    Organization::query()->pluck('id')
        ->map(fn ($id) => (string) $id)
        ->all()
);
```

The allowed values are:

- `all`
- `unassigned`
- Existing organization IDs

The submitted value is validated:

```php
$validated = $request->validate([
    'organization_id' => ['required', Rule::in($allowedContexts)],
]);
```

This prevents the administrator from selecting an organization ID that does not exist.

The valid selection is stored in the session:

```php
session([
    'system_admin.organization_context' => $validated['organization_id'],
]);
```

The user is then returned to the previous page:

```php
return redirect()->back();
```

## 7. File: `resources/views/system-admin/organizations/index.blade.php`

This is the organization overview page.

### Selected organization header

If a specific organization is selected, the page header displays its name.

If the context is `all`, it displays:

```text
All Organizations
```

If the context is `unassigned`, it displays:

```text
Users Without Organization
```

### Organization information

For a specific organization, the page displays:

- Name
- Email
- Status

### All-organizations table

When the context is `all`, the page displays every organization with:

- Organization name
- Status
- Number of users
- Number of events

These values come from `withCount(['users', 'events'])` in the controller.

### Users panel

The Users panel displays the users returned by the controller's context-aware query.

For every user it displays:

- Name
- Email

When the context is `unassigned` and users exist, it displays:

```text
Assign organizations
```

That link opens:

```text
/system-admin/users
```

The Users page will still use the `unassigned` session context, so only unassigned users appear there.

### Events panel

The Events panel displays:

- Event title
- Event date
- Event time
- Organization name

For a specific organization, only that organization's events are shown.

For the `all` context, all events are shown.

## 8. File: `app/Http/Controllers/SystemAdmin/UserController.php`

The existing users page was updated to respect the selected context.

### Reading the context

```php
$organizationContext = session('system_admin.organization_context', 'all');
```

### Filtering users

```php
$users = User::with(['roles', 'organization'])->latest()->when(
    $organizationContext === 'unassigned',
    fn ($query) => $query->whereNull('organization_id'),
    fn ($query) => is_numeric($organizationContext)
        ? $query->where('organization_id', $organizationContext)
        : $query
)->get();
```

This ensures the existing assignment table shows:

- All users when `all` is selected.
- Only users from the selected organization when an organization ID is selected.
- Only users without an organization when `unassigned` is selected.

The controller still loads all organizations for the assignment dropdown, so an unassigned user can be assigned to any available organization.

The context is also passed to the view:

```php
return view(
    'system-admin.users.index',
    compact('users', 'roles', 'organizations', 'organizationContext')
);
```

## 9. File: `resources/views/system-admin/users/index.blade.php`

The users page heading now reflects the active context:

- `All Users`
- `Users in Selected Organization`
- `Users Without Organization`

The existing organization assignment form remains available for every displayed user.

When the administrator selects an organization and clicks `Update`, the existing route is used:

```text
PUT /system-admin/users/{user}/organization
```

This route updates the user's `organization_id`.

When the page is filtered to unassigned users, the administrator can assign them directly without first returning to the all-users view.

## 10. Complete End-to-End Workflow

### Selecting a specific organization

1. The system administrator logs in.
2. The administrator opens any system-admin page.
3. The navigation view receives the organization list from `AppServiceProvider`.
4. The administrator chooses an organization from the navbar selector.
5. The browser submits a `GET` request to `system-admin.organization-context.select`.
6. `OrganizationController::select()` validates the selected value.
7. The selected organization ID is stored in the session.
8. Laravel redirects back to the previous page.
9. The page reads the session context.
10. The controller filters users and events by `organization_id`.
11. The page displays only information for the selected organization.

### Finding and assigning unassigned users

1. The administrator selects `Users without organization`.
2. The session stores the value `unassigned`.
3. The administrator opens the Organizations page or Users page.
4. The users query applies `whereNull('organization_id')`.
5. Only users without an organization are displayed.
6. The administrator clicks `Assign organizations` if starting from the overview page.
7. The Users page displays the assignment form for each unassigned user.
8. The administrator chooses an organization.
9. The form submits to `system-admin.users.organization.update`.
10. `UserController::updateOrganization()` validates the organization ID.
11. The selected organization ID is stored on the user.
12. The user no longer appears in the unassigned list.

### Returning to all organizations

1. The administrator selects `All organizations`.
2. The session stores the value `all`.
3. The Organizations page shows every organization and aggregate counts.
4. The Users page shows every user.
5. The Events panel shows every event.

## 11. Files Changed or Used

The organization selection feature uses these files:

- `app/Providers/AppServiceProvider.php`
  - Supplies organizations and the current context to the navigation view.
- `app/Http/Controllers/SystemAdmin/OrganizationController.php`
  - Selects the context and builds filtered organization, user, and event data.
- `app/Http/Controllers/SystemAdmin/UserController.php`
  - Filters the existing Users page using the selected context.
- `routes/web.php`
  - Registers the organization overview and context-selection routes.
- `resources/views/layouts/navigation.blade.php`
  - Displays the desktop and mobile organization selectors.
- `resources/views/system-admin/organizations/index.blade.php`
  - Displays organization details, users, and events.
- `resources/views/system-admin/users/index.blade.php`
  - Displays filtered users and assignment forms.
- `app/Models/User.php`
  - Provides the user-to-organization relationship.
- `app/Models/Organization.php`
  - Provides organization-to-users and organization-to-events relationships.
- `app/Models/Event.php`
  - Provides the event-to-organization relationship.

## 12. Security and Validation

The system-admin route group requires both authentication and the `system_admin` role.

The selector accepts only:

- `all`
- `unassigned`
- An existing organization ID

Invalid organization IDs are rejected by Laravel validation and are not stored in the session.

The user assignment form separately validates that the assigned organization exists before updating the user.

## 13. Route Summary

```text
GET /system-admin/organizations
Route name: system-admin.organizations.index
Purpose: Display organization details, users, and events.
```

```text
GET /system-admin/organization-context
Route name: system-admin.organization-context.select
Purpose: Validate and store the selected organization context.
```

```text
GET /system-admin/users
Route name: system-admin.users.index
Purpose: Display users filtered by the selected context.
```

```text
PUT /system-admin/users/{user}/organization
Route name: system-admin.users.organization.update
Purpose: Assign or remove a user's organization.
```
