# Role and Permission Implementation Guide

This document explains how the role-based access system works in this project, step by step.

## 1. The user model enables roles

The core starting point is the user model in [app/Models/User.php](app/Models/User.php).

- The model uses the Spatie permission trait: `HasRoles`
- This gives every user methods such as:
  - `assignRole()`
  - `syncRoles()`
  - `hasRole()`
  - `can()`

This means the application can attach roles and permissions directly to users without custom permission logic.

## 2. Permission middleware is registered

The middleware aliases are configured in [bootstrap/app.php](bootstrap/app.php).

These aliases allow routes to be protected like this:

- `role:system_admin`
- `permission:manage users`
- `role_or_permission:...`

This is what blocks unauthorized users before they reach the controller code.

## 3. Default roles and permissions are seeded

The base data is created in [database/seeders/RolePermissionSeeder.php](database/seeders/RolePermissionSeeder.php).

### What it does

1. Defines a list of permissions such as:
   - `view events`
   - `create events`
   - `edit events`
   - `manage users`
   - `manage roles`
   - `manage permissions`
   - `approve organizations`

2. Creates each permission using `Permission::firstOrCreate()`

3. Creates roles:
   - `system_admin`
   - `organization_super_admin`

4. Assigns permissions to each role with `syncPermissions()`

5. Creates a default admin user and assigns the `system_admin` role using `syncRoles()`

The default login is:

- Email: `admin@example.com`
- Password: `password`

This seeder is called from [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php), so the role data is always created when the app is seeded.

## 4. Admin routes are protected by role middleware

The protected routes are registered in [routes/web.php](routes/web.php).

The route group is:

- `Route::middleware(['auth', 'role:system_admin'])`
- `prefix('system-admin')`

This means:

1. the user must be authenticated
2. the user must have the `system_admin` role
3. only then can they access pages like:
   - `/system-admin/dashboard`
   - `/system-admin/roles`
   - `/system-admin/users`

## 5. Role management page works through RoleController

The role logic is handled by [app/Http/Controllers/SystemAdmin/RoleController.php](app/Http/Controllers/SystemAdmin/RoleController.php).

### `index()`

- fetches all roles with their permissions
- fetches all permissions in alphabetical order
- sends both to the role management view

### `store()`

When a system admin submits the create-role form:

1. the request is validated
2. a new role is created with `Role::create()`
3. selected permissions are attached using `syncPermissions()`
4. the admin is redirected back to the roles page

### `update()`

When a system admin updates a role's permissions:

1. the request is validated
2. the role receives the new permission list using `syncPermissions()`
3. the page refreshes with the updated permission set

## 6. User role assignment works through UserController

The user assignment logic is in [app/Http/Controllers/SystemAdmin/UserController.php](app/Http/Controllers/SystemAdmin/UserController.php).

### `index()`

- loads all users with their roles
- loads all available roles
- passes both to the users page

### `updateRoles()`

When a system admin changes the role in the dropdown:

1. the request is validated
2. the selected role value is checked against `roles` table names
3. `syncRoles()` assigns the new role to the selected user
4. the user is redirected back to the users list

## 7. The UI uses forms to trigger actions

The role management form is in [resources/views/system-admin/roles/index.blade.php](resources/views/system-admin/roles/index.blade.php).

It contains:

- a text input for the role name
- checkboxes for permissions
- a submit button to create the role

For existing roles, each role block contains:

- a list of permission checkboxes
- an update button

The user assignment form is in [resources/views/system-admin/users/index.blade.php](resources/views/system-admin/users/index.blade.php).

It contains:

- a role dropdown for each user
- an Update button

## 8. End-to-end flow example

### Example: create a new role

1. Admin visits `/system-admin/roles`
2. Server checks `auth` and `role:system_admin`
3. The controller gets all roles and permissions
4. Admin enters a role name and selects permissions
5. Form submits to `system-admin.roles.store`
6. `RoleController@store()` validates and creates the role
7. Permissions are attached to the role
8. Redirect returns to the list

### Example: assign a role to a user

1. Admin visits `/system-admin/users`
2. The page lists all users and available roles
3. Admin selects a role from the dropdown for a user
4. Form submits to `system-admin.users.roles.update`
5. `UserController@updateRoles()` validates the submitted role
6. `syncRoles()` updates the user
7. The page refreshes with the new role assignment

## 9. Why this design works

This architecture is clean because it separates responsibilities:

- the model handles role ownership
- the seeder builds initial data
- the routes enforce access control
- controllers validate and save changes
- Blade views present the actions to the admin user

This makes it easy to extend later with:

- more custom permissions
- organization-level roles
- user status checks
- actions based on permission gates instead of direct role checks

## 10. Summary

The full flow is:

1. User has `HasRoles`
2. Roles and permissions are seeded
3. Middleware protects admin routes
4. Controllers handle role creation and assignment
5. Blade views send the data back through forms
6. `syncRoles()` and `syncPermissions()` persist the final state

This is the heart of the role-related implementation in the project.
