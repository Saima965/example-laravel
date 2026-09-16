# Register Event

## Purpose

The `register for events` permission allows a user to register for an event. This permission is separate from event creation, editing, deletion, and viewing permissions.

A user must be authenticated and have `register for events`. The registration endpoint is protected on the server, so hiding the button in the view is not the only security check.

## Permission

File: `database/seeders/RolePermissionSeeder.php`

1. The `register for events` permission is created with `Permission::firstOrCreate()`.
2. The system administrator receives it because the system administrator receives all permissions.
3. The permission can be assigned to a role or directly to a user from the role and user permission management workflow.
4. The permission is checked with Laravel and Spatie permission middleware.

After changing permissions, run:

```bash
php artisan db:seed --class=RolePermissionSeeder
php artisan permission:cache-reset
```

## Database Changes

File: `database/migrations/2026_09_16_061941_create_event_registrations_table.php`

The migration creates the `event_registrations` table with:

1. An auto-incrementing registration ID.
2. An `event_id` foreign key linked to `events`.
3. A `user_id` foreign key linked to `users`.
4. Cascade deletion when an event or user is deleted.
5. A unique constraint on `event_id` and `user_id`, preventing duplicate registration.
6. Created and updated timestamps.

Apply the migration with:

```bash
php artisan migrate
```

## Model Relationships

### Event model

File: `app/Models/Event.php`

The `registrants()` method defines a many-to-many relationship between events and users through `event_registrations`.

### User model

File: `app/Models/User.php`

The `registeredEvents()` method defines the inverse many-to-many relationship between users and events through `event_registrations`.

## Routes

File: `routes/web.php`

```text
POST /events/{event}/register
Route name: events.register
Middleware: auth, permission:register for events
```

The route uses event route model binding. Users without the registration permission receive a forbidden response before the controller action runs.

## Controller Workflow

File: `app/Http/Controllers/EventController.php`

### `index()`

1. Loads the events visible to the current user.
2. Loads the IDs of events already registered by that user through `registeredEvents()`.
3. Passes those IDs to `events.index`.
4. The page can display either Register or Registered for each event.

### `show(Event $event)`

1. Loads the event organization and organizer.
2. Checks whether the current user is already registered.
3. Passes the event and registration state to `events.show`.

### `register(Event $event)`

1. Gets the authenticated user through `Auth::id()`.
2. Adds the user to the event's registrants using `syncWithoutDetaching()`.
3. Does not remove any existing registrations.
4. Does not create a duplicate registration if the user submits again.
5. Redirects back with the message `You are registered for this event.`

The database unique constraint provides an additional duplicate-registration safeguard.

## View Changes

### Event list

File: `resources/views/events/index.blade.php`

1. The Registration column is shown only to users with `register for events`.
2. An unregistered user sees a Register button for each visible event.
3. A registered user sees Registered instead of Register.
4. The registration form submits a POST request to `events.register`.
5. The form includes the CSRF token.
6. Registration is separate from the Actions column, so a user can register without having edit or delete permission.

### Event details

File: `resources/views/events/show.blade.php`

1. The registration control is shown only with `@can('register for events')`.
2. An unregistered user sees Register for Event.
3. A registered user sees You are registered for this event.
4. The form submits a POST request with CSRF protection.

## Registration Workflow

1. The administrator creates or selects a role.
2. The administrator assigns `register for events` to the role or user.
3. Permission cache is cleared after the assignment if necessary.
4. The user signs in again or refreshes the application.
5. The user opens the Events page.
6. Laravel checks `auth` and `permission:view events` for the Events list.
7. The Registration column and Register buttons appear because the user has `register for events`.
8. The user clicks Register.
9. Laravel checks `permission:register for events` on the POST request.
10. `EventController@register()` creates the event-user registration.
11. The user is redirected back to the Events page.
12. The button changes to Registered.
13. Repeated submissions do not create duplicate registrations.

## Tests

File: `tests/Feature/EventManagementTest.php`

The registration feature test verifies that:

1. A user with `register for events` can submit the registration form.
2. A row is created in `event_registrations` with the correct event and user IDs.

## Verification Commands

```bash
php artisan migrate:status
php artisan route:list --name=events.register
php artisan view:cache
php artisan permission:cache-reset
php artisan test --compact tests/Feature/EventManagementTest.php
```
