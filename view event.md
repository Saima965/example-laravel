# View Event

## Purpose

The `view events` permission allows an authenticated user to open the Events page and view event details. Event management permissions are separate, so a user can view events without being able to create, edit, or delete them.

## Permission

File: `database/seeders/RolePermissionSeeder.php`

1. The `view events` permission is created with `Permission::firstOrCreate()`.
2. The system administrator receives all permissions.
3. The organization super administrator receives `view events` along with the event management permissions.
4. A normal user can receive `view events` directly or through an assigned role.

After changing permissions, run:

```bash
php artisan db:seed --class=RolePermissionSeeder
php artisan permission:cache-reset
```

## Routes

File: `routes/web.php`

### Events list

```text
GET /events
Route name: events.index
Middleware: auth, permission:view events
```

This route displays the events that belong to the current user's organization. System administrators can see all events or filter them using the system administrator organization context.

### Event details

```text
GET /events/{event}
Route name: events.show
Middleware: auth, permission:view events
```

Laravel route model binding loads the selected `Event` model. Users without `view events` receive a forbidden response.

## Controller Workflow

File: `app/Http/Controllers/EventController.php`

### `index()`

1. Gets the authenticated user.
2. Reads the selected system administrator organization context from the session.
3. Loads events with their organization.
4. System administrators can view all events, unassigned events, or events for one selected organization.
5. Other users only see events belonging to their own organization.
6. Loads the IDs of events already registered by the current user.
7. Returns the `events.index` view.

### `show(Event $event)`

1. Loads the event organization and organizer relationships.
2. Checks whether the authenticated user is already registered for the event.
3. Returns the `events.show` view with the event and registration state.

## View Files

### Event list

File: `resources/views/events/index.blade.php`

1. Displays the event title, organization, and date/time.
2. The event title links to the event details route.
3. The Create Event button appears only with `create events`.
4. The Edit button appears only with `edit events`.
5. The Delete button appears only with `delete events`.
6. The Actions column is shown only when the user has edit or delete permission.
7. Status is not displayed in the event list.
8. A user with only `view events` can see the event list without management actions.

### Event details

File: `resources/views/events/show.blade.php`

1. Displays the event title.
2. Displays the organization.
3. Displays the organizer.
4. Displays the event date and time.
5. Displays the location and capacity.
6. Displays the event description.
7. Displays a registration control only when the user has `register for events`.
8. Provides a Back to Events link.

## View Event Workflow

1. The user signs in.
2. The user is assigned `view events` directly or through a role.
3. The user opens the Events navigation link.
4. Laravel checks `auth` and `permission:view events`.
5. `EventController@index()` filters the events for the user.
6. The Events list is displayed without unauthorized management controls.
7. The user clicks an event title.
8. Laravel checks `permission:view events` again for the details route.
9. `EventController@show()` loads the event relationships and returns the details page.

## Tests

File: `tests/Feature/EventManagementTest.php`

The feature tests cover:

1. A user with event permissions can see event details.
2. A normal user with only `view events` can access the Events page.
3. A user without `view events` is denied access to event details.
4. View-only users do not see the Actions or Status table columns.

## Verification Commands

```bash
php artisan route:list --name=events
php artisan view:cache
php artisan test --compact tests/Feature/EventManagementTest.php
```
