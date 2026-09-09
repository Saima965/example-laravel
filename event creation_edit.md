# Event Creation and Edit Workflow

This document explains the event creation, listing, editing, and deletion changes, including the files involved and the complete request workflow.

## 1. Event User Workflow

1. Log in to the application.
2. Open `Events` from the navigation bar, or open `/events` directly.
3. The Events page shows events available to the current user.
4. Click `Create Event`.
5. Fill in the event details.
6. If the user is a system administrator, select an approved organization.
7. If the navigation already has a specific organization selected, that organization is automatically selected in the Create Event form.
8. Submit the event form.
9. The event is saved with status `pending`.
10. The user is redirected to the Events list.
11. Click `Edit` to open the edit form.
12. Change the event information and submit `Update Event`.
13. Click `Delete` to remove an event.

## 2. Files Changed or Used

### Event controller

File: `app/Http/Controllers/EventController.php`

This is the main controller for event creation and management.

The controller now contains these actions:

- `index()` displays events.
- `create()` displays the creation form.
- `store()` validates and creates an event.
- `edit()` displays the edit form.
- `update()` validates and updates an event.
- `destroy()` deletes an event.

It also contains these internal helpers:

- `validateEvent()` keeps validation rules consistent for event creation and editing.
- `resolveOrganizationId()` determines which organization owns a new event.
- `ensureCanManage()` protects edit and delete operations.

### Event model

File: `app/Models/Event.php`

The Event model stores:

- `organization_id`
- `user_id`
- `title`
- `description`
- `location`
- `event_date`
- `event_time`
- `capacity`
- `status`

The model also defines these relationships:

```php
public function organization(): BelongsTo
{
    return $this->belongsTo(Organization::class);
}
```

```php
public function organizer(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}
```

### Event routes

File: `routes/web.php`

All event routes are protected by the `auth` middleware.

| Method | URL | Route name | Controller action |
| --- | --- | --- | --- |
| `GET` | `/events` | `events.index` | `EventController@index` |
| `GET` | `/events/create` | `events.create` | `EventController@create` |
| `POST` | `/events` | `events.store` | `EventController@store` |
| `GET` | `/events/{event}/edit` | `events.edit` | `EventController@edit` |
| `PUT` | `/events/{event}` | `events.update` | `EventController@update` |
| `DELETE` | `/events/{event}` | `events.destroy` | `EventController@destroy` |

### Event list view

File: `resources/views/events/index.blade.php`

This page displays:

- Event title
- Organization
- Event date and time
- Event status
- Edit button
- Delete button
- Create Event button

The Edit button opens:

```text
/events/{event}/edit
```

The Delete button submits a `DELETE` request to:

```text
/events/{event}
```

The form includes CSRF protection and Laravel's `DELETE` method spoofing.

### Create event view

File: `resources/views/events/create.blade.php`

This view displays the event creation form.

The form submits to:

```text
route('events.store')
```

The form collects:

- Organization, for system administrators
- Event title
- Description
- Location
- Event date
- Event time
- Maximum capacity

The organization field is shown to system administrators because they can create events for approved organizations.

Organization users do not select an organization manually. Their organization is automatically assigned from their user record.

### Reusable event form

File: `resources/views/events/partials/form.blade.php`

This partial contains the shared event fields used by the edit form.

It displays:

- Title
- Description
- Location
- Date
- Time
- Capacity
- Submit button

It uses `old()` values after validation errors and existing event values when editing.

### Edit event view

File: `resources/views/events/edit.blade.php`

This view:

1. Receives the selected event from `EventController@edit`.
2. Submits a `PUT` request to `events.update`.
3. Includes the reusable `events.partials.form` view.
4. Pre-fills the form using the current event values.

The form uses:

```blade
@csrf
@method('PUT')
```

### Navigation

File: `resources/views/layouts/navigation.blade.php`

The navigation now includes an `Events` link and the existing `Create Event` link.

The links are visible when the user has the `create events` permission.

The Events link opens:

```text
/events
```

The Create Event link opens:

```text
/events/create
```

### Shared navigation organization data

File: `app/Providers/AppServiceProvider.php`

The navigation view composer loads approved organizations for system-admin and event routes.

This allows the organization selector to work on:

- `/events`
- `/events/create`
- `/events/{event}/edit`
- System-admin pages

Only organizations with status `approved` are loaded into the selector.

### Event database table

File: `database/migrations/2026_08_19_052841_create_events_table.php`

The events table requires:

- An organization through `organization_id`
- An organizer through `user_id`
- Event title and location
- Date and time
- Optional capacity
- Status, which defaults to `pending`

The organization and user foreign keys use cascade deletion.

## 3. Event Creation Flow

```text
User opens /events/create
        |
        v
EventController@create
        |
        +-- System admin: load approved organizations
        |
        +-- Read organization context from session
        |
        v
Create Event Blade form
        |
        v
User submits POST /events
        |
        v
EventController@store
        |
        +-- Validate title, description, location, date, time, capacity
        |
        +-- Resolve organization ID
        |
        +-- Set authenticated user as organizer
        |
        +-- Set event status to pending
        |
        v
Event::create()
        |
        v
Redirect to /events
```

## 4. Organization Selection During Creation

### System administrator with a selected organization

1. The administrator selects an approved organization from the navigation selector.
2. The selected organization ID is stored in the session:

```text
system_admin.organization_context
```

3. The administrator opens Create Event.
4. `EventController@create()` reads the session context.
5. The form automatically selects that organization.
6. The administrator can still change the organization before submitting.

### System administrator with All organizations selected

1. The administrator selects `All organizations` in the navigation.
2. The session context is `all`.
3. The Create Event organization dropdown remains on:

```text
Select approved organization
```

4. The administrator must choose an approved organization before submitting.

### Organization user

1. The organization user opens Create Event.
2. The user does not choose an organization in the form.
3. The controller reads `Auth::user()->organization_id`.
4. The event is created under that organization.
5. A user without an organization receives a `403` response and cannot create an event.

## 5. Store Validation and Ownership

The shared event validation rules are defined in `validateEvent()`:

```php
'title' => ['required', 'string', 'max:255'],
'description' => ['nullable', 'string'],
'location' => ['required', 'string', 'max:255'],
'event_date' => ['required', 'date'],
'event_time' => ['required'],
'capacity' => ['nullable', 'integer', 'min:1'],
```

After validation, the controller adds:

```text
organization_id = resolved organization
user_id = authenticated user ID
status = pending
```

System administrators can create events only for approved organizations. Pending or rejected organizations cannot be selected for event creation.

## 6. Edit Event Flow

```text
User clicks Edit
        |
        v
GET /events/{event}/edit
        |
        v
EventController@edit
        |
        +-- Check event ownership or system-admin role
        |
        v
Edit Event Blade form
        |
        v
User submits PUT /events/{event}
        |
        v
EventController@update
        |
        +-- Check event ownership or system-admin role
        |
        +-- Validate event fields
        |
        +-- Update event fields
        |
        v
Redirect to /events
```

The event organization is not changed during editing. The edit form updates event details only.

## 7. Delete Event Flow

```text
User clicks Delete
        |
        v
DELETE /events/{event}
        |
        v
EventController@destroy
        |
        +-- Check event ownership or system-admin role
        |
        +-- Delete event
        |
        v
Redirect to /events
```

The Delete form uses:

```blade
@csrf
@method('DELETE')
```

## 8. Authorization Rules

The `ensureCanManage()` helper applies these rules:

- A system administrator can edit or delete any event.
- An organization user can edit or delete events belonging to their organization.
- A user from another organization receives a `403` response.
- A user without an organization cannot manage organization events.

The organization check is based on:

```text
$event->organization_id === $user->organization_id
```

## 9. Feature Tests

File: `tests/Feature/EventManagementTest.php`

The tests cover:

1. An organization user creates an event.
2. The event is assigned to the user's organization.
3. The authenticated user becomes the event organizer.
4. The organization user edits the event.
5. The organization user deletes the event.
6. A system administrator creates an event for an approved organization.
7. A system administrator sees only events for the selected organization context.

## 10. Verification Commands

Check event routes:

```text
php artisan route:list --path=events --except-vendor
```

Compile Blade views:

```text
php artisan view:cache
```

Build frontend assets:

```text
npm run build
```

Run event feature tests:

```text
php artisan test --compact tests/Feature/EventManagementTest.php
```

Check PHP syntax:

```text
php -l app/Http/Controllers/EventController.php
```

The feature tests require the PHP SQLite PDO driver when using the in-memory SQLite test database. If that extension is not enabled, the tests stop before assertions run with:

```text
could not find driver (Connection: sqlite, Database: :memory:)
```

## 11. Final Summary

The complete event workflow is:

```text
Navigation organization context
        |
        v
Create Event form
        |
        v
POST /events
        |
        v
Validate and assign organization
        |
        v
Create pending event
        |
        v
Events list
        |
        +--> Edit -> PUT /events/{event}
        |
        +--> Delete -> DELETE /events/{event}
```

The main implementation files are:

1. `app/Http/Controllers/EventController.php`
2. `routes/web.php`
3. `resources/views/events/create.blade.php`
4. `resources/views/events/index.blade.php`
5. `resources/views/events/edit.blade.php`
6. `resources/views/events/partials/form.blade.php`
7. `resources/views/layouts/navigation.blade.php`
8. `app/Providers/AppServiceProvider.php`
9. `tests/Feature/EventManagementTest.php`

## 12. Latest Change: Filter Events by Organization

The latest change fixes the Events page for system administrators. Previously, a system administrator could select an organization in the navigation bar, but `/events` still displayed events from every organization.

### File changed

File: `app/Http/Controllers/EventController.php`

The `index()` method now reads the selected organization from the session:

```text
system_admin.organization_context
```

The controller applies the following filters:

1. If the logged-in user is a system administrator and the context is `unassigned`, events with a `NULL` `organization_id` are shown.
2. If the logged-in user is a system administrator and the context is a numeric organization ID, only events for that organization are shown.
3. If the context is `all`, no organization filter is applied and all events are shown.
4. If the logged-in user is not a system administrator, only events belonging to the user's own organization are shown.

The query still eager-loads the event organization and orders events from newest to oldest.

### Step-by-step selected organization workflow

1. The administrator selects an approved organization in the navigation bar.
2. The organization selector submits to `system-admin.organization-context.select`.
3. `OrganizationController@select()` validates the organization ID.
4. The selected ID is saved in the session as `system_admin.organization_context`.
5. The administrator opens `/events`.
6. `EventController@index()` reads the session value.
7. The Events query adds `where('organization_id', $organizationContext)`.
8. The page displays only events belonging to the selected organization.

### All organizations workflow

1. The administrator selects `All organizations`.
2. The session value becomes `all`.
3. `EventController@index()` does not add an organization filter.
4. Events from all organizations are displayed.

### Unassigned workflow

1. The administrator selects `Users without organization`.
2. The session value becomes `unassigned`.
3. `EventController@index()` applies `whereNull('organization_id')`.
4. Only events without an organization are displayed.

### Regression test added

File: `tests/Feature/EventManagementTest.php`

The test named `filters system admin events by the selected organization context`:

1. Creates two approved organizations.
2. Creates one event for each organization.
3. Sets the system-admin context to the first organization.
4. Requests the Events page.
5. Confirms the selected organization's event is present.
6. Confirms the other organization's event is absent.

This test prevents the Events page from returning all organizations' events when a specific context is selected.

### Validation performed

The following checks were run after the change:

```text
php -l app/Http/Controllers/EventController.php
php artisan route:list --path=events --except-vendor
php artisan view:cache
vendor/bin/pint --dirty --format agent
git diff --check
```

The feature test command was also run, but the local PHP installation stopped before test assertions because the SQLite PDO driver is not enabled:

```text
could not find driver (Connection: sqlite, Database: :memory:)
```
