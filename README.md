# Lab 6: Web Client Framework
## Campus Events Portal — Laravel 12 and Vue 3

## 1. Project Overview

Campus Events Portal is a web application developed using Laravel 12, PHP, MySQL, Blade Templates, JavaScript ES Modules, and Vue 3.

This project demonstrates the integration of a modern client-side framework with Laravel through JSON APIs.

The application allows users to:

- Browse campus events.
- Search and filter events.
- View event details.
- Create, update, and delete events.
- Register for campus events.
- Check event availability through a JSON API.
- Explore events through an interactive Vue 3 interface.
- Submit registrations without a full page reload.
- Receive client-side and server-side validation feedback.

The project uses Laravel for server-side processing, database management, and validation, while Vue 3 manages the interactive Event Explorer interface.

The original Blade-based event pages and Lab 5 JavaScript enhancements are retained.

## 2. Technologies Used

- PHP 8.2+
- Laravel 12
- MySQL 8.4
- Composer 2.x
- Node.js 22+
- npm
- Vite 6.4.6
- Vue 3.5.42
- @vitejs/plugin-vue 6.1.2
- JavaScript ES Modules
- Blade Templates
- Tailwind CSS 4
- Axios
- Fetch API
- HTML and CSS
- PHPUnit / Laravel Feature Testing

## 3. Project Requirements

Before running this project, install:

- PHP 8.2 or later
- Composer 2.x
- MySQL 8.x
- Node.js and npm
- A modern web browser

## 4. Installation Instructions

Clone the repository:

```bash
git clone https://github.com/Gourdseven143/lab01-html.git
```

Navigate to the project directory:

```bash
cd campus-events-portal
```

Switch to the Lab 6 branch:

```bash
git switch lab6-vue-client-framework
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

## 5. Database Configuration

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

**Important:** Do not use `php artisan migrate:fresh` on a database containing data you want to preserve.

## 6. Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start the Vite development server:

```bash
npm run dev
```

Open the application in a browser:

- Original application: http://127.0.0.1:8000/events
- Vue Event Explorer: http://127.0.0.1:8000/explorer

For a production-style frontend build:

```bash
npm run build
```

## 7. Main Features

### 7.1 Event Management (CRUD)

The application supports:

- Creating campus events.
- Viewing event details.
- Updating existing events.
- Deleting events.
- Validating event information.
- Preventing event capacity from being reduced below the current number of registrations.

### 7.2 Event Filtering

Users can filter events by:

- Search text.
- Event status.
- Event category.
- Availability.

Laravel handles server-side filtering, while the frontend provides interactive filter controls.

### 7.3 Registration Form Enhancement

The registration form includes:

- Name validation.
- Email validation.
- Attendance mode selection.
- Terms and conditions acceptance.
- Server-side validation error display.
- Duplicate registration prevention.
- Event capacity validation.

Laravel remains responsible for final validation and registration processing.

### 7.4 Event Availability Checker

The application uses the Fetch API to retrieve event availability information from Laravel.

The interface handles:

- Loading state.
- Successful availability response.
- Fully booked events.
- HTTP errors.
- Invalid JSON responses.
- Cancelled or outdated requests.

### 7.5 Vue Event Explorer

The Vue Event Explorer provides an interactive interface for browsing campus events.

Features include:

- Initial event loading.
- Search by event title or venue.
- Category filtering.
- Availability filtering.
- Paginated event results.
- Event selection.
- Registration interaction.
- Loading, empty, and error states.
- Retry after API failure.
- URL query parameter synchronization.
- Browser back and forward navigation.

The Vue interface retrieves event data through Laravel JSON APIs.

## 8. Vue 3 Architecture

Vue 3 is integrated into the existing Laravel application using Vite and `@vitejs/plugin-vue`.

The application mounts one Vue application to the following Blade element:

```html
<div
    id="event-explorer"
    data-api-base-url="{{ url('/api') }}"
    data-csrf-token="{{ csrf_token() }}"
>
</div>
```

Blade provides configuration values, including the API base URL and CSRF token.

Vue owns the interactive Explorer interface inside the mount element.

### 8.1 Vue Component Tree

The component structure is:

```text
EventExplorer.vue
│
├── FilterPanel.vue
│
├── EventCard.vue
│
└── RegistrationPanel.vue
```

### 8.2 Component Responsibilities

| Component | Responsibility |
|---|---|
| EventExplorer.vue | Main state owner, API requests, filtering, pagination, and event coordination |
| FilterPanel.vue | Search, category, and availability controls |
| EventCard.vue | Displays individual event information and emits selection and registration events |
| RegistrationPanel.vue | Registration form, v-model, client-side validation, and server error display |

### 8.3 Component Communication

The application uses Vue props and emits for parent-child communication.

**Props:**

- EventExplorer passes event data to EventCard.
- EventExplorer passes filter values to FilterPanel.
- EventExplorer passes the selected event and configuration to RegistrationPanel.

**Emits:**

- EventCard emits `select` and `register`.
- FilterPanel emits filter updates, `apply`, and `clear`.
- RegistrationPanel emits `submitted` and `cancel`.

EventExplorer remains the main state owner.

Child components do not directly mutate their received props.

Event lists use database IDs as stable keys:

```vue
<EventCard
    v-for="event in events"
    :key="event.id"
    :event="event"
/>
```

### 8.4 Vue Reactivity

The project uses Vue Composition API features:

- `ref()` for reactive state.
- `reactive()` for registration form data.
- `computed()` for derived values.
- `onMounted()` for initial data loading.
- `onBeforeUnmount()` for cleanup.
- `v-model` for controlled form inputs.

## 9. Laravel JSON API

The Vue frontend communicates with Laravel through JSON endpoints.

### 9.1 Available API Endpoints

| HTTP Method | URI | Description |
|---|---|---|
| GET | `/api/events` | Retrieve paginated events |
| GET | `/api/events/{event}/availability` | Retrieve event availability |
| POST | `/registrations` | Submit an event registration |

### 9.2 Events API

Endpoint:

```text
GET /api/events
```

Supported query parameters:

| Parameter | Description |
|---|---|
| `search` | Search by event title or venue |
| `category` | Filter by event category |
| `availability` | Filter available or fully booked events |
| `status` | Filter by event status |
| `page` | Select pagination page |

Example:

```text
GET /api/events?category=Workshop&page=1
```

The API returns paginated JSON data containing:

- Event ID.
- Title.
- Description.
- Start date and time.
- Venue.
- Capacity.
- Status.
- Category.
- Registration count.
- Remaining seats.
- Availability status.

Example response structure:

```json
{
    "data": [
        {
            "id": 1,
            "title": "Web Development Workshop",
            "description": "Learn modern web development.",
            "starts_at": "2027-05-15T10:00:00+08:00",
            "venue": "Computer Science Faculty",
            "capacity": 50,
            "status": "upcoming",
            "category": "Workshop",
            "registrations_count": 10,
            "remaining": 40,
            "is_available": true
        }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 10,
    "total": 1
}
```

### 9.3 Registration API

Endpoint:

```text
POST /registrations
```

The Vue frontend submits registration data using the Fetch API.

Request fields:

- `event_id`
- `name`
- `email`
- `attendance_mode`
- `terms`

The request includes:

- `Accept: application/json`
- `Content-Type: application/json`
- `X-CSRF-TOKEN`

Successful registration returns HTTP 201 Created.

Invalid registration returns HTTP 422 Unprocessable Content with field-specific validation errors.

After successful registration, Laravel returns updated event capacity information so Vue can update the interface without a full page reload.

## 10. Registration Validation and Security

Server-side validation is implemented using Laravel Form Requests.

Registration validation includes:

| Field | Validation |
|---|---|
| name | Required, string, maximum 100 characters |
| email | Required, valid email, maximum 255 characters, unique per event |
| event_id | Required, integer, existing event |
| attendance_mode | Required, physical or online |
| terms | Must be accepted |

Additional safeguards include:

- Laravel CSRF protection.
- Server-side validation.
- Duplicate registration prevention.
- Database transactions.
- `lockForUpdate()` to protect event capacity during concurrent registration.
- Database constraints.
- Client-side validation hints.
- HTTP 422 validation error handling.

Client-side validation improves usability but does not replace Laravel server-side validation.

The original Blade registration workflow is retained.

## 11. JavaScript Modules and Vue Services

The application separates frontend functionality into dedicated modules and services.

### 11.1 Existing JavaScript Modules

| Module | Responsibility |
|---|---|
| `app.js` | Main JavaScript entry point and conditional Vue mounting |
| `bootstrap.js` | Axios configuration |
| `event-filter.js` | Existing event filtering and delete confirmation |
| `registration-form.js` | Existing registration form enhancements |
| `event-availability.js` | Existing availability checking |

### 11.2 Vue API Service

| File | Responsibility |
|---|---|
| `resources/js/vue/services/events-api.js` | Fetch event data and submit registrations |

The API service handles:

- Fetch requests.
- Query parameters.
- JSON parsing.
- HTTP errors.
- Registration submission.
- CSRF headers.

## 12. Error Handling and Accessibility

The Vue Event Explorer provides:

- Loading indicators.
- Empty-result messages.
- API error messages.
- Retry functionality.
- Registration validation summaries.
- Field-specific error messages.
- Accessible form labels.
- Appropriate `role="status"` and `role="alert"` announcements.
- Keyboard-accessible controls.
- Visible focus indicators.

The interface was manually tested for:

- Keyboard navigation.
- Keyboard activation.
- Focus visibility.
- 200% browser zoom.
- Responsive layout.

## 13. Automated Testing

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

- Event listing.
- Event details.
- Event creation.
- Invalid event data.
- Event updates.
- Capacity validation.
- Event deletion.
- Cascade deletion of registrations.

**Registration**

- Successful registration.
- Invalid registration.
- Duplicate registration prevention.
- Registration rejection when an event is full.
- Transaction rollback.

**Event API**

- Paginated JSON response.
- Category filtering.
- Search by title or venue.
- Available event filtering.
- Fully booked event filtering.

**JSON Registration**

- Successful registration with HTTP 201.
- Invalid registration with HTTP 422.
- Duplicate registration rejection.
- Full-capacity registration rejection.

### 13.1 Latest Automated Test Results

Latest local execution:

```text
Tests:    34 passed (133 assertions)
Duration: 0.78 seconds
```

All 34 automated tests passed.

### 13.2 Manual Testing

Manual frontend testing is documented in:

```text
tests/manual-test-lab6.md
```

The manual tests cover:

- Initial loading.
- Event search and filters.
- Pagination.
- URL synchronization.
- API failure and retry.
- Registration success.
- Server-side validation errors.
- Keyboard navigation.
- Keyboard activation.
- Focus visibility.
- 200% browser zoom.
- Responsive layout.

All listed Lab 6 manual tests were completed successfully.

## 14. Production Build and Dependency Security

Build the frontend:

```bash
npm run build
```

The Vite production build completed successfully.

Vue dependency versions:

- Vue 3.5.42
- @vitejs/plugin-vue 6.1.2
- Vite 6.4.6

Dependency security was checked using:

```bash
npm audit
```

Latest reported result:

```text
found 0 vulnerabilities
```

## 15. Project Structure

```text
campus-events-portal/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EventController.php
│   │   │   ├── EventApiController.php
│   │   │   ├── EventAvailabilityController.php
│   │   │   └── RegistrationController.php
│   │   │
│   │   └── Requests/
│   │       ├── StoreEventRequest.php
│   │       ├── UpdateEventRequest.php
│   │       └── StoreRegistrationRequest.php
│   │
│   └── Models/
│       ├── Event.php
│       └── Registration.php
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   │
│   │   ├── modules/
│   │   │   ├── event-filter.js
│   │   │   ├── registration-form.js
│   │   │   └── event-availability.js
│   │   │
│   │   └── vue/
│   │       ├── EventExplorer.vue
│   │       │
│   │       ├── components/
│   │       │   ├── EventCard.vue
│   │       │   ├── FilterPanel.vue
│   │       │   └── RegistrationPanel.vue
│   │       │
│   │       └── services/
│   │           └── events-api.js
│   │
│   └── views/
│       ├── layouts/
│       ├── events/
│       └── explorer.blade.php
│
├── routes/
│   └── web.php
│
├── tests/
│   ├── Feature/
│   │   ├── EventApiTest.php
│   │   ├── EventCrudTest.php
│   │   ├── EventPageTest.php
│   │   └── ExampleTest.php
│   │
│   ├── Unit/
│   └── manual-test-lab6.md
│
├── package.json
├── package-lock.json
├── vite.config.js
├── composer.json
└── README.md
```

## 16. Evidence

Evidence for Lab 6 includes:

- Vue Event Explorer running in the browser.
- Vue component source code.
- Documented component tree.
- Event search and filtering.
- Pagination and URL synchronization.
- API loading and error states.
- API failure and retry.
- Registration form using `v-model`.
- Successful JSON registration.
- HTTP 422 validation errors.
- Updated event capacity without full page reload.
- PHPUnit test results.
- Keyboard accessibility testing.
- 200% browser zoom testing.
- Vite production build output.
- npm audit security result.

## 17. GitHub Repository

Repository:

https://github.com/Gourdseven143/lab01-html

Lab 6 Branch:

https://github.com/Gourdseven143/lab01-html/tree/lab6-vue-client-framework

Lab 5 Branch:

https://github.com/Gourdseven143/lab01-html/tree/lab5-client-side-scripting