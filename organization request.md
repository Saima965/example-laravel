# Organization Request Workflow

This document explains the organization registration request feature, the files involved, and the step-by-step workflow from registration to approval or rejection.

## 1. User Workflow

1. A visitor opens `/organization/register`.
2. The visitor submits organization details.
3. The organization is saved with status `pending`.
4. The system redirects the visitor to the login page with a submission message.
5. The system administrator opens `Organization Requests` from the navigation bar or dashboard.
6. The administrator sees only organizations whose status is `pending`.
7. The administrator chooses one action:
   - `Approve`
   - `Reject`
8. After approval:
   - The organization status changes to `approved`.
   - A dummy organization administrator user is created.
   - The dummy user is assigned to the approved organization.
   - The dummy user receives the `organization_super_admin` role.
9. After rejection:
   - The organization status changes to `rejected`.
   - No dummy user is created.
10. Approved organizations appear in the Organizations page and organization selector.
11. Pending and rejected organizations do not appear in the organization selector.

## 2. Files Involved

### Registration controller

File: `app/Http/Controllers/OrganizationRegistrationController.php`

This controller handles public organization registration.

- `create()` displays the registration form.
- `store()` validates the submitted data.
- A new organization is created with status `pending`.
- The organization email must be unique.
- The visitor is redirected to login after submitting the request.

The initial request data includes:

- Organization name
- Organization email
- Phone
- Address
- Description

### Registration view

File: `resources/views/organizations/register.blade.php`

This is the public form used to submit an organization request.

The form submits to:

```text
organization.register.store
```

The form includes CSRF protection and fields for the organization information.

### Organization model

File: `app/Models/Organization.php`

This model stores organization information and defines relationships to users and events.

Important fields:

- `name`
- `email`
- `phone`
- `address`
- `description`
- `status`

Important relationships:

```php
public function users(): HasMany
{
    return $this->hasMany(User::class);
}
```

```php
public function events(): HasMany
{
    return $this->hasMany(Event::class);
}
```

### Organization database migration

File: `database/migrations/2026_08_19_040000_create_organizations_table.php`

This migration creates the `organizations` table.

The `status` column defaults to `pending`:

```php
$table->string('status')->default('pending');
```

The possible application statuses are:

- `pending`
- `approved`
- `rejected`

### User organization migration

File: `database/migrations/2026_08_19_050000_add_organization_id_to_users_table.php`

This migration adds the nullable `organization_id` foreign key to users.

The relationship uses `nullOnDelete()`, so deleting an organization does not delete its users. Their organization assignment becomes `NULL`.

### User model

File: `app/Models/User.php`

The User model:

- Uses Spatie's `HasRoles` trait.
- Allows `organization_id` to be mass assigned.
- Defines the relationship to Organization.

The model can therefore support:

```php
$user->assignRole('organization_super_admin');
```

and:

```php
$user->organization_id = $organization->id;
```

## 3. System Admin Organization Controller

File: `app/Http/Controllers/SystemAdmin/OrganizationController.php`

This is the main controller for organization administration.

### `index()`

Displays approved organizations only.

It also loads users and events for the selected approved organization context.

Pending organizations are excluded from the normal Organizations page.

### `requests()`

Displays the dedicated organization request page.

It loads only:

```php
Organization::where('status', 'pending')
```

The view receives:

- `organizationRequests`: pending requests
- `organizations`: approved organizations used by the shared navigation selector

### `select()`

Handles the organization selector in the navigation bar.

Allowed values are:

- `all`
- `unassigned`
- IDs of approved organizations only

Pending and rejected organization IDs are not accepted as organization contexts.

### `approve()`

Handles approval of a pending organization.

The method first checks that the organization is still pending. Then it runs the following operations in a database transaction:

1. Changes the organization status to `approved`.
2. Creates a dummy user.
3. Assigns the dummy user to the organization.
4. Assigns the `organization_super_admin` role.
5. Redirects back to the request page with a success message.

Dummy user values:

```text
Name: {Organization Name} Admin
Email: organization-{organization_id}@example.com
Password: password
Role: organization_super_admin
```

Using the organization ID in the email makes the dummy user email deterministic and unique for each organization.

### `reject()`

Handles rejection of a pending organization.

The method:

1. Checks that the organization is pending.
2. Changes the status to `rejected`.
3. Does not create a user.
4. Redirects back to the request page with a success message.

## 4. Routes

File: `routes/web.php`

The organization administration routes are protected by:

```php
Route::middleware(['auth', 'role:system_admin'])
    ->prefix('system-admin')
```

Relevant routes:

| Method | URL | Route name | Action |
| --- | --- | --- | --- |
| `GET` | `/organization/register` | `organization.register` | Show registration form |
| `POST` | `/organization/register` | `organization.register.store` | Save pending request |
| `GET` | `/system-admin/organizations` | `system-admin.organizations.index` | Show approved organizations |
| `GET` | `/system-admin/organization-requests` | `system-admin.organization-requests.index` | Show pending requests |
| `PUT` | `/system-admin/organizations/{organization}/approve` | `system-admin.organizations.approve` | Approve request |
| `PUT` | `/system-admin/organizations/{organization}/reject` | `system-admin.organizations.reject` | Reject request |
| `GET` | `/system-admin/organization-context` | `system-admin.organization-context.select` | Select approved organization context |

## 5. Organization Requests View

File: `resources/views/system-admin/organizations/requests.blade.php`

This is the dedicated request-management page.

It displays:

- Organization name
- Email
- Phone
- Submission date
- Actions

Each pending request has two forms:

```text
Approve -> PUT system-admin.organizations.approve
Reject  -> PUT system-admin.organizations.reject
```

Each form includes:

- `@csrf`
- `@method('PUT')`
- A submit button

After an action completes, the request disappears from the pending list because its status is no longer `pending`.

## 6. Approved Organizations View

File: `resources/views/system-admin/organizations/index.blade.php`

This page now displays approved organizations only.

Pending requests are not mixed into the approved organization list. This prevents an organization from appearing as active before administrator approval.

## 7. Navigation Changes

File: `resources/views/layouts/navigation.blade.php`

The system administrator navigation includes:

- Organizations
- Organization Requests

The Organization Requests link opens:

```text
/system-admin/organization-requests
```

The organization selector remains available in the navigation bar, but it should contain only approved organizations.

## 8. Shared Navigation Data

File: `app/Providers/AppServiceProvider.php`

The navigation view composer supplies organization data to the shared navigation layout.

It now loads only approved organizations:

```php
Organization::where('status', 'approved')
    ->orderBy('name')
    ->get();
```

This prevents pending and rejected requests from appearing in the organization selector on any system-admin page.

## 9. Dashboard Changes

Files:

- `app/Http/Controllers/SystemAdmin/DashboardController.php`
- `resources/views/system-admin/dashboard.blade.php`

The dashboard displays two separate organization values:

### Approved organization count

Counts only:

```php
Organization::where('status', 'approved')->count();
```

### Pending request count

Counts only:

```php
Organization::where('status', 'pending')->count();
```

The dashboard also provides a `Review Requests` link to:

```text
/system-admin/organization-requests
```

Therefore, a new pending request does not increase the approved organization count.

## 10. Role and Permission Setup

File: `database/seeders/RolePermissionSeeder.php`

The seeder creates the roles used by this workflow:

- `system_admin`
- `organization_super_admin`

The system administrator can manage organization requests because the `system_admin` role receives all seeded permissions.

The dummy user created after approval receives:

```text
organization_super_admin
```

## 11. End-to-End Flow

```text
Visitor submits organization form
        |
        v
OrganizationRegistrationController@store
        |
        v
Organization created with status = pending
        |
        v
System admin opens Organization Requests
        |
        +-----------------------------+
        |                             |
        v                             v
Approve                       Reject
        |                             |
        v                             v
status = approved            status = rejected
        |                             |
        v                             v
Create dummy user             Do not create user
        |
        v
Assign organization_super_admin role
        |
        v
Organization appears in approved lists and selector
```

## 12. Test Coverage

File: `tests/Feature/SystemAdminRoleManagementTest.php`

The feature tests cover:

- Creating roles with permissions.
- Assigning roles to users.
- Assigning and clearing user organizations.
- Selecting an organization context.
- Approving an organization.
- Creating the dummy user after approval.
- Assigning `organization_super_admin` to the dummy user.
- Rejecting an organization.
- Confirming that rejection does not create a user.
- Showing pending organizations only on the request page.
- Showing approved organizations only on the Organizations page.

## 13. Verification Commands

Check routes:

```text
php artisan route:list --path=system-admin
```

Compile Blade views:

```text
php artisan view:cache
```

Build frontend assets:

```text
npm run build
```

Run the focused feature tests:

```text
php artisan test --compact tests/Feature/SystemAdminRoleManagementTest.php
```

The feature tests require the PHP SQLite PDO driver when using the in-memory SQLite test database. If the driver is disabled, tests fail before assertions run with:

```text
could not find driver (Connection: sqlite, Database: :memory:)
```

## 14. Final Behavior

- Pending organizations are requests, not active organizations.
- Pending organizations appear only on Organization Requests.
- Approved organizations appear on Organizations and in the navigation selector.
- Rejected organizations do not appear in the navigation selector.
- Dashboard organization count includes approved organizations only.
- Approval creates one dummy organization administrator user.
- Rejection creates no user.
