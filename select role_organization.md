# Role and Organization Workflow

This document explains the latest role and organization changes, the files involved, and the complete request workflow.

## 1. Main User Workflow

1. Log in as the system administrator:
   - Email: `admin@example.com`
   - Password: `password`
2. Open `/system-admin/organization-requests` to review new registration requests.
3. Open `/system-admin/organizations` to view approved organizations.
4. To approve a request:
   - Click `Approve` on a pending organization request.
   - The organization changes from `pending` to `approved`.
   - A dummy `organization_super_admin` user is created for that organization.
5. To reject a request:
   - Click `Reject` on a pending organization request.
   - The organization changes from `pending` to `rejected`.
   - No dummy user is created.
6. Open `/system-admin/users` to manage users.
7. The Users page loads all users, their current roles, and their current organizations.
8. To assign a role:
   - Select a role in the `Assign Role` dropdown.
   - Click `Update` in the same row.
9. To remove a role:
   - Select `Select role`.
   - Click `Update`.
   - The empty value is converted to an empty role list and existing roles are removed.
10. To assign an organization:
   - Select an organization in the `Assign Organization` dropdown.
   - Click `Update` in the same row.
11. To remove an organization:
   - Select `No organization`.
   - Click `Update`.
   - The user's `organization_id` is saved as `NULL`.
12. To filter the page:
   - Use the organization selector in the navigation bar.
   - Select `All organizations`, `Users without organization`, or a specific organization.

## 2. Files Changed or Used

### User controller

File: `app/Http/Controllers/SystemAdmin/UserController.php`

Responsibilities:

- Loads users with their roles and organizations.
- Reads the selected organization context from the session.
- Filters users by organization, unassigned status, or all users.
- Loads available roles and organizations for the dropdowns.
- Validates and saves role assignments.
- Validates and saves organization assignments.

Important methods:

- `index()` loads the Users page.
- `updateRoles()` calls `$user->syncRoles($roles)`.
- `updateOrganization()` updates the user's `organization_id`.

The role update accepts the existing form format `roles[]`. Empty values are filtered before calling `syncRoles()`, so selecting `Select role` clears the user's roles instead of causing a validation or database problem.

### Users page

File: `resources/views/system-admin/users/index.blade.php`

Responsibilities:

- Displays the users table.
- Displays the user's current role and organization.
- Provides one role update form per user.
- Provides one organization update form per user.
- Keeps the table usable on the current screen size.
- Wraps long text and stacks each dropdown with its Update button.

Forms:

- Role form route: `system-admin.users.roles.update`
- Organization form route: `system-admin.users.organization.update`

Each form includes:

- CSRF protection with `@csrf`.
- HTTP method spoofing with `@method('PUT')`.
- The selected role or organization value.
- An Update submit button.

### Routes

File: `routes/web.php`

All system-admin routes use:

```php
Route::middleware(['auth', 'role:system_admin'])
    ->prefix('system-admin')
```

Relevant routes:

| Method | URL | Route name | Controller method |
| --- | --- | --- | --- |
| `GET` | `/system-admin/users` | `system-admin.users.index` | `UserController@index` |
| `PUT` | `/system-admin/users/{user}/roles` | `system-admin.users.roles.update` | `UserController@updateRoles` |
| `PUT` | `/system-admin/users/{user}/organization` | `system-admin.users.organization.update` | `UserController@updateOrganization` |
| `GET` | `/system-admin/organization-context` | `system-admin.organization-context.select` | `OrganizationController@select` |
| `GET` | `/system-admin/organizations` | `system-admin.organizations.index` | `OrganizationController@index` |

### Organization controller

File: `app/Http/Controllers/SystemAdmin/OrganizationController.php`

Responsibilities:

- Shows organizations, users, and events.
- Shows pending organization requests on the dedicated requests page.
- Reads and stores the selected organization context.
- Approves pending organizations and creates their dummy organization admin user.
- Rejects pending organizations without creating a user.
- Validates the context value against `all`, `unassigned`, or an existing organization ID.
- Saves the selected context in the session key:

```text
system_admin.organization_context
```

### User model

File: `app/Models/User.php`

Responsibilities:

- Uses Spatie's `HasRoles` trait for role assignment.
- Allows `organization_id` to be mass assigned.
- Defines the `organization()` relationship.

The important model configuration is:

```php
#[Fillable(['name', 'email', 'password', 'organization_id'])]
```

and:

```php
public function organization(): BelongsTo
{
    return $this->belongsTo(Organization::class);
}
```

### Organization model

File: `app/Models/Organization.php`

Responsibilities:

- Defines organization fields such as name, email, phone, address, description, and status.
- Defines the relationship back to users:

```php
public function users(): HasMany
{
    return $this->hasMany(User::class);
}
```

### Database migrations

Files:

- `database/migrations/2026_08_19_040000_create_organizations_table.php`
- `database/migrations/2026_08_19_050000_add_organization_id_to_users_table.php`

The organization table stores organization records.

The users table receives a nullable `organization_id` foreign key. The foreign key uses `nullOnDelete()`, so deleting an organization leaves the user in place and clears the organization assignment.

### Role and permission seeder

File: `database/seeders/RolePermissionSeeder.php`

Responsibilities:

- Creates permissions such as `manage users`, `manage roles`, and `manage all organizations`.
- Creates the `system_admin` role.
- Creates the `organization_super_admin` role.
- Assigns permissions to those roles.
- Creates the default system administrator.
- Assigns the `system_admin` role to `admin@example.com`.

### Navigation

File: `resources/views/layouts/navigation.blade.php`

Responsibilities:

- Displays links to Dashboard, Roles, Users, and Organizations for system administrators.
- Displays an `Organization Requests` link for pending registrations.
- Displays the organization context selector.
- Submits the context selector to `system-admin.organization-context.select`.
- Supports both desktop and mobile navigation.

### Feature tests

File: `tests/Feature/SystemAdminRoleManagementTest.php`

The tests cover:

- Creating a role with permissions.
- Assigning a role to a user.
- Assigning an organization to a user.
- Clearing a user's organization.
- Selecting an organization context.
- Filtering users by organization.
- Approving an organization and creating its dummy user.
- Rejecting an organization without creating a user.
- Keeping pending organizations on the request page and approved organizations on the organizations page.

## 3. Detailed Request Flow: Assigning a Role

```text
Browser
  -> PUT /system-admin/users/{user}/roles
  -> routes/web.php
  -> auth middleware
  -> role:system_admin middleware
  -> UserController@updateRoles
  -> request validation
  -> empty role values removed
  -> User::syncRoles()
  -> redirect to system-admin.users.index
  -> Users page displays the new role
```

Validation rules:

```php
'roles' => ['nullable', 'array'],
'roles.*' => ['nullable', 'string', 'exists:roles,name'],
```

## 4. Detailed Request Flow: Assigning an Organization

```text
Browser
  -> PUT /system-admin/users/{user}/organization
  -> routes/web.php
  -> auth middleware
  -> role:system_admin middleware
  -> UserController@updateOrganization
  -> request validation
  -> User::update(['organization_id' => ...])
  -> redirect to system-admin.users.index
  -> Users page displays the new organization
```

Validation rule:

```php
'organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
```

When the form submits an empty organization value, Laravel validates it as `null`, and the controller saves:

```php
'organization_id' => null
```

## 5. Detailed Request Flow: Selecting an Organization Filter

1. The administrator chooses an organization from the navigation dropdown.
2. The browser sends a `GET` request to `system-admin.organization-context.select`.
3. `OrganizationController@select()` validates the selected value.
4. The value is saved to the session as `system_admin.organization_context`.
5. The request redirects back to the previous page.
6. `UserController@index()` reads the session value.
7. Users are filtered using one of these rules:
   - `all`: show all users.
   - `unassigned`: show users where `organization_id` is `NULL`.
   - Organization ID: show users belonging to that organization.

## 6. Frontend Build and Blade Compilation

After changing the Users page, run:

```text
npm run build
php artisan view:cache
```

The frontend build creates the compiled assets in `public/build`.

The Blade cache command confirms that the templates compile successfully.

## 7. Verification Commands

Check the routes:

```text
php artisan route:list --path=system-admin
```

Check PHP syntax:

```text
php -l app/Http/Controllers/SystemAdmin/UserController.php
```

Run the focused feature test:

```text
php artisan test --compact tests/Feature/SystemAdminRoleManagementTest.php
```

At the time this document was written, the feature test environment reported:

```text
could not find driver (Connection: sqlite, Database: :memory:)
```

This means the PHP SQLite PDO extension must be enabled before the database-backed tests can run.

## 8. Short Summary

The role and organization feature works through this chain:

```text
Blade form
  -> named Laravel route
  -> system-admin middleware
  -> controller validation
  -> User model or Spatie role methods
  -> database update
  -> redirect
  -> refreshed Users page
```

The primary files for the user-facing assignment workflow are:

1. `resources/views/system-admin/users/index.blade.php`
2. `routes/web.php`
3. `app/Http/Controllers/SystemAdmin/UserController.php`
4. `app/Models/User.php`
5. `app/Models/Organization.php`
6. `tests/Feature/SystemAdminRoleManagementTest.php`
