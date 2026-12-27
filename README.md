# Lab 5: Client-Side Scripting
## Campus Events Portal - Laravel 12

### 1. Project Overview

Campus Events Portal is a web application developed using Laravel 12, PHP, MySQL, Blade Templates, and modern JavaScript.

This project demonstrates the integration of client-side scripting with Laravel server-side functionality.

The application allows users to:

- Browse campus events.
- Search and filter events.
- View event details.
- Create, update, and delete events.
- Register for campus events.
- Check event availability through a JSON API.
- Receive immediate form feedback through JavaScript.

The application uses progressive enhancement. Core functionality remains available through server-side Laravel processing, even when JavaScript is disabled.

### 2. Technologies Used

- PHP 8.2+
- Laravel 12
- MySQL 8.4
- Composer 2.x
- Node.js 22+
- npm
- Vite 6
- JavaScript ES Modules
- Blade Templates
- Tailwind CSS 4
- Axios
- PHPUnit / Laravel Feature Testing
- HTML and CSS

### 3. Project Requirements

Before running this project, install:

- PHP 8.2 or later
- Composer 2.x
- MySQL 8.x
- Node.js and npm
- A modern web browser

### 4. Installation Instructions

Clone the repository:

```bash
git clone https://github.com/Gourdseven143/lab01-html.git
```

Navigate to the project directory:

```bash
cd campus-events-portal
```

Switch to the Lab 5 branch:

```bash
git switch lab5-client-side-scripting
```

Install PHP dependencies:

```bash
composer install
```

Install JavaScript dependencies:

```bash
npm install
```

Copy the environment configuration:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Database Configuration

This project uses MySQL for persistent event and registration data.

Create a MySQL database named:

```sql
CREATE DATABASE campus_events;
```

Configure the database connection in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=campus_events
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Replace the username and password with your own local MySQL credentials.

Run database migrations:

```bash
php artisan migrate
```

The migrations create the required tables and relationships:

- `events`
- `registrations`

The registrations table has a foreign key relationship with events. Deleting an event also deletes its associated registrations through cascade deletion.

**Important:** Do not use `php artisan migrate:fresh` on a database containing data you want to preserve. This command drops existing tables before recreating them.

### 6. Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start the Vite development server:

```bash
npm run dev
```

Open the application in a browser:

http://127.0.0.1:8000

For a production-style frontend build, run:

```bash
npm run build
```

### 7. Main Features

#### 7.1 Event Management (CRUD)

The application supports:

- Creating campus events.
- Viewing event details.
- Updating existing events.
- Deleting events.
- Validating event information.
- Preventing event capacity from being reduced below the current number of registrations.

#### 7.2 Event Filtering

Users can filter events by:

- Search text.
- Event status.
- Event category.
- Availability.

Server-side filtering is handled by Laravel. Client-side JavaScript also provides immediate filtering of the currently rendered event cards.

The result count and empty-result message are updated dynamically.

#### 7.3 Registration Form Enhancement

The registration form includes:

- Name character counter.
- Immediate email input feedback.
- Conditional attendance information for physical and online attendance.
- Server-side validation error summary.
- Focus management for validation errors.

Laravel remains responsible for final validation and registration processing.

#### 7.4 Event Availability Checker

Users can select an event to check its remaining capacity.

The frontend uses the Fetch API to request JSON data from Laravel.

The interface handles:

- Loading state.
- Successful availability response.
- Fully booked events.
- Empty selection.
- HTTP errors.
- Invalid JSON responses.
- Cancelled or outdated requests.

### 8. JavaScript Modules

The application uses JavaScript ES Modules managed by Vite.

JavaScript is separated into dedicated modules:

| Module | Responsibility |
|---|---|
| `app.js` | Main JavaScript entry point |
| `bootstrap.js` | Axios configuration |
| `event-filter.js` | Event filtering and delete confirmation |
| `registration-form.js` | Registration form enhancement |
| `event-availability.js` | Fetch API and availability checking |

The modules use:

- `addEventListener()` for DOM events.
- `data-*` attributes for JavaScript hooks.
- `fetch()` for JSON API requests.
- `AbortController` for cancelling obsolete requests.
- `textContent` for safely displaying dynamic text.

No inline JavaScript event handlers are required.

### 9. Available Routes

| HTTP Method | URI | Route Name | Description |
|---|---|---|---|
| GET | `/` | - | Redirect to events listing |
| GET | `/events` | `events.index` | Display and filter events |
| GET | `/events/create` | `events.create` | Display event creation form |
| POST | `/events` | `events.store` | Create an event |
| GET | `/events/{event}` | `events.show` | Display event details |
| GET | `/events/{event}/edit` | `events.edit` | Display event editing form |
| PUT/PATCH | `/events/{event}` | `events.update` | Update an event |
| DELETE | `/events/{event}` | `events.destroy` | Delete an event |
| POST | `/registrations` | `registrations.store` | Submit an event registration |
| GET | `/api/events/{event}/availability` | `api.events.availability` | Return event availability as JSON |

View registered routes:

```bash
php artisan route:list
```

### 10. Event Availability JSON API

Endpoint:

```text
GET /api/events/{event}/availability
```

Example:

```text
GET http://127.0.0.1:8000/api/events/1/availability
```

Example JSON response:

```json
{
    "event_id": 1,
    "event_title": "Web Development Workshop",
    "capacity": 50,
    "registrations_count": 10,
    "remaining": 40,
    "is_available": true,
    "is_full": false
}
```

The API returns:

- Event ID and title.
- Total event capacity.
- Current registration count.
- Remaining seats.
- Availability status.
- Full-capacity status.

An unknown event returns HTTP 404.

### 11. Validation and Security

Server-side validation is implemented using Laravel Form Requests.

The application validates event and registration data before processing requests.

Additional safeguards include:

- Allowed-value validation for event categories and statuses.
- Email validation.
- Required field validation.
- Event capacity validation.
- Duplicate registration prevention.
- Database unique constraints.
- Database transactions for registration processing.
- CSRF protection through Laravel forms.
- Safe DOM text insertion using `textContent`.

Client-side feedback improves usability but does not replace server-side validation.

### 12. Automated Testing

Run the complete automated test suite:

```bash
php artisan test
```

Feature tests are located in:

```text
tests/Feature/
```

The automated tests cover:

**Event CRUD**
1. Event listing.
2. Event details.
3. Event creation.
4. Invalid event data.
5. Event updates.
6. Capacity validation.
7. Event deletion.
8. Cascade deletion of registrations.

**Registration**
9. Successful registration.
10. Duplicate registration prevention.
11. Registration rejection when an event is full.
12. Transaction rollback on exception.

**Event Pages and API**
13. Event listing response.
14. Homepage redirection.
15. Known event details.
16. Unknown event response.
17. Category filtering.
18. Availability filtering.
19. Correct availability JSON response.
20. Fully booked event response.
21. Unknown event API response.
22. Invalid registration validation.
23. Successful registration persistence.

The test suite also includes the default Laravel Unit and Feature example tests.

### 13. Manual Testing

Manual frontend and failure-state testing is documented in:

```text
manual-test.md
```

The manual test plan covers:

- Event filtering.
- Registration form behavior.
- Availability API responses.
- Loading and error states.
- Slow network behavior.
- HTTP 404, 422, and 500 scenarios.
- Invalid JSON responses.
- Rapid event selection.
- JavaScript-disabled behavior.
- Browser console errors.

Browser Developer Tools are used to inspect network requests and frontend behavior.

### 14. Latest Automated Test Results

Latest local test execution:

```text
Tests:    25 passed (78 assertions)
Duration: 0.72 seconds
```

Frontend production build:

```bash
npm run build
```

The Vite production build completed successfully.

### 15. Project Structure

```text
campus-events-portal/
|
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- EventController.php
|   |   |   |-- EventAvailabilityController.php
|   |   |   |-- RegistrationController.php
|   |   |
|   |   |-- Requests/
|   |       |-- StoreEventRequest.php
|   |       |-- UpdateEventRequest.php
|   |       |-- StoreRegistrationRequest.php
|   |
|   |-- Models/
|       |-- Event.php
|       |-- Registration.php
|
|-- database/
|   |-- factories/
|   |-- migrations/
|   |-- seeders/
|
|-- resources/
|   |-- css/
|   |   |-- app.css
|   |
|   |-- js/
|   |   |-- app.js
|   |   |-- bootstrap.js
|   |   |-- modules/
|   |       |-- event-filter.js
|   |       |-- registration-form.js
|   |       |-- event-availability.js
|   |
|   |-- views/
|       |-- layouts/
|       |-- events/
|       |-- registrations/
|
|-- routes/
|   |-- web.php
|
|-- tests/
|   |-- Feature/
|   |   |-- EventCrudTest.php
|   |   |-- EventPageTest.php
|   |   |-- ExampleTest.php
|   |
|   |-- Unit/
|
|-- manual-test.md
|-- package.json
|-- package-lock.json
|-- vite.config.js
|-- composer.json
|-- README.md
```

### 16. Evidence

Evidence for this lab includes:

- Laravel application running in the browser.
- Event listing and event detail pages.
- Event creation, update, and deletion.
- Client-side event filtering.
- Registration form enhancements.
- Event availability JSON API response.
- API 404 response for an unknown event.
- Manual testing results.
- Browser Developer Tools network and console inspection.
- `php artisan test` output.
- `npm run build` output.

### 17. GitHub Repository

Repository:

https://github.com/Gourdseven143/lab01-html

Lab 5 Branch:

https://github.com/Gourdseven143/lab01-html/tree/lab5-client-side-scripting