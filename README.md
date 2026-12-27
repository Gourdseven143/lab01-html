# Campus Events Portal

## Lab 7: Web Server Framework

**Framework:** Laravel 12  
**Frontend:** Vue 3.5.42, JavaScript ES Modules, Blade Templates  
**Backend:** PHP 8.2+, Laravel Services, REST API  
**Database:** MySQL 8.4  
**Authentication:** Laravel Sanctum  
**Testing:** PHPUnit / Laravel Feature Testing

---

## 1. Project Overview

Campus Events Portal is a web application developed using Laravel 12, MySQL, Blade Templates, JavaScript ES Modules, and Vue 3.

The application allows students and organizers to interact with campus events through a web interface.

The project demonstrates server-side application architecture, REST API development, authentication, authorization, service-layer design, API resources, standardized error handling, and automated testing.

Main functionalities include:

- Browse campus events.
- Search and filter events.
- View event details.
- Create, update, and delete events.
- Register for campus events.
- Check event availability.
- Explore events through an interactive Vue 3 interface.
- Authenticate users using Laravel Sanctum.
- Apply role-based access control.
- Restrict event management according to resource ownership.
- Return standardized JSON API responses.
- Trace API requests using correlation IDs.

---

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL 8.4 | Relational database |
| Laravel Sanctum 4.5 | Session-based API authentication |
| Vue 3.5.42 | Interactive frontend framework |
| Vite 6.4.6 | Frontend build tool |
| JavaScript ES Modules | Client-side functionality |
| Blade Templates | Server-rendered views |
| Tailwind CSS 4 | Frontend styling |
| Axios / Fetch API | HTTP communication |
| Composer 2.x | PHP dependency management |
| Node.js 22+ | JavaScript runtime |
| PHPUnit | Automated testing |

---

## 3. Project Requirements

Before running the application, install:

- PHP 8.2 or later
- Composer 2.x
- MySQL 8.x
- Node.js 22 or later
- npm
- A modern web browser

---

## 4. Installation Instructions

### 4.1 Clone the Repository

```bash
git clone https://github.com/Gourdseven143/lab01-html.git
```

Navigate to the project directory:

```bash
cd lab01-html
```

Switch to the Lab 7 branch:

```bash
git switch lab7-web-server-framework
```

### 4.2 Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install JavaScript dependencies:

```bash
npm install
```

### 4.3 Configure Environment

Copy the environment configuration:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=campus_events
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Replace the database port, username, and password with your local MySQL configuration.

---

## 5. Database Setup

Create the database:

```sql
CREATE DATABASE campus_events;
```

Run database migrations:

```bash
php artisan migrate
```

The database includes the main application tables:

- `users`
- `events`
- `registrations`
- Sanctum authentication-related tables
- Laravel session and supporting framework tables

The authorization implementation includes:

- A `role` field in the users table.
- An event ownership relationship through `events.user_id`.
- A registration ownership relationship through `registrations.user_id`.

Existing records are preserved when applying the authorization migration.

**Important:** Do not use `php artisan migrate:fresh` on a database containing data you want to preserve.

---

## 6. Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

In another terminal, start the Vite development server:

```bash
npm run dev
```

Open the application:

- Original event application: http://127.0.0.1:8000/events
- Vue Event Explorer: http://127.0.0.1:8000/explorer

For a production-style frontend build:

```bash
npm run build
```

---

## 7. Main Application Features

### 7.1 Event Management

The application supports:

- Creating campus events.
- Viewing event details.
- Updating existing events.
- Deleting events.
- Validating event information.
- Preventing event capacity from being reduced below the current number of registrations.

Event management operations are protected by authentication, role checks, and ownership authorization.

### 7.2 Event Filtering

Users can filter events by:

- Search text.
- Event status.
- Event category.
- Registration availability.

The application supports server-side filtering and interactive frontend controls.

### 7.3 Event Registration

The registration workflow includes:

- Event selection.
- Attendance mode selection.
- Terms and conditions acceptance.
- Server-side validation.
- Duplicate registration prevention.
- Event capacity validation.
- Database transaction handling.

Registration information is associated with the authenticated user.

The authenticated user's name and email are obtained from the user account rather than trusted from client-submitted identity fields.

### 7.4 Vue Event Explorer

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

The Vue frontend communicates with Laravel through JSON APIs.

---

## 8. Vue 3 Architecture

Vue 3 is integrated into the Laravel application using Vite and `@vitejs/plugin-vue`.

### 8.1 Component Tree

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
| EventCard.vue | Displays event information and emits selection and registration events |
| RegistrationPanel.vue | Registration form, validation, and server error display |

### 8.3 Vue Reactivity

The application uses Vue Composition API features:

- `ref()` for reactive state.
- `reactive()` for form data.
- `computed()` for derived values.
- `onMounted()` for initial data loading.
- `onBeforeUnmount()` for cleanup.
- `v-model` for form inputs.

---

## 9. Backend Architecture

The application uses a service-oriented structure to separate business logic from HTTP controllers.

### 9.1 Registration Service

`app/Services/RegistrationService.php`

The Registration Service centralizes registration business logic.

Responsibilities include:

- Processing registration requests.
- Checking event capacity.
- Preventing duplicate registrations.
- Associating registrations with authenticated users.
- Handling database transactions.
- Protecting capacity checks using database row locking.

This approach avoids duplicating registration business rules across controllers.

### 9.2 API Resources

`app/Http/Resources/EventResource.php`

The Event Resource transforms event models into a consistent JSON response structure.

It provides:

- Event information.
- Registration count.
- Remaining capacity.
- Registration availability.
- ISO 8601 date and time formatting.

### 9.3 Versioned API Controllers

Versioned API controllers are located in:

```text
app/Http/Controllers/Api/V1/
```

The API uses versioned endpoints under `/api/v1` to separate the current API implementation from legacy endpoints.

---

## 10. Authentication and Authorization

### 10.1 Authentication

The application uses Laravel Sanctum with session-based SPA authentication.

Authentication endpoints:

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/v1/login` | Authenticate a user |
| POST | `/api/v1/logout` | Log out the authenticated user |
| GET | `/api/v1/user` | Retrieve authenticated user information |

The authentication workflow includes:

- CSRF cookie initialization.
- Session-based authentication.
- Session ID regeneration after successful login.
- Session invalidation during logout.
- Protected endpoints using `auth:sanctum`.

### 10.2 User Roles

The application defines two authenticated user roles:

| Role | Description |
|---|---|
| Student | Can register for campus events |
| Organizer | Can create and manage owned events |

Guests can access public event information but cannot perform protected operations.

### 10.3 Event Ownership

Each event is associated with its organizer through `events.user_id`.

Only the organizer who owns an event can update or delete it.

An organizer cannot modify or delete another organizer's event.

### 10.4 Laravel Policies

Authorization logic is centralized using Laravel Policies.

| Policy | Responsibility |
|---|---|
| `EventPolicy` | Controls event viewing, creation, updating, and deletion |
| `RegistrationPolicy` | Controls student registration permissions and registration ownership |

The policies enforce role-based authorization and resource ownership checks.

---

## 11. Versioned REST API

The versioned API uses the following base URL:

```text
http://127.0.0.1:8000/api/v1
```

### 11.1 Available Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---|---|
| POST | `/api/v1/login` | Public | Authenticate a user |
| POST | `/api/v1/logout` | Required | Log out the current user |
| GET | `/api/v1/user` | Required | Retrieve authenticated user |
| GET | `/api/v1/events` | Public | Retrieve paginated events |
| GET | `/api/v1/events/{event}` | Public | Retrieve a specific event |

### 11.2 Event Filtering

The event listing endpoint supports:

| Parameter | Description |
|---|---|
| `search` | Search by event title or venue |
| `status` | Filter by event status |
| `category` | Filter by event category |
| `availability` | Filter available or full events |
| `sort` | Sort by an allowed field |
| `direction` | Sort ascending or descending |
| `per_page` | Number of events per page |
| `page` | Pagination page number |

Supported sorting fields:

- `starts_at`
- `title`
- `created_at`
- `capacity`

Supported sorting directions:

- `asc`
- `desc`

Pagination defaults to 10 items per page, with a maximum of 50 items.

### 11.3 Event Response Structure

The Event Resource returns:

- `id`
- `title`
- `description`
- `starts_at`
- `venue`
- `capacity`
- `status`
- `category`
- `registrations_count`
- `remaining`
- `is_available`

Date and time values use ISO 8601 formatting.

### 11.4 Legacy API Compatibility

The existing API endpoints are retained:

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/events` | Retrieve events |
| GET | `/api/events/{event}/availability` | Retrieve event availability |

These endpoints support the existing frontend functionality.

---

## 12. Standardized Error Handling and Logging

API exceptions under `/api/*` use a standardized JSON response structure.

Example:

```json
{
  "message": "Unauthenticated.",
  "error": {
    "code": "UNAUTHENTICATED",
    "details": null
  },
  "correlation_id": "550e8400-e29b-41d4-a716-446655440000"
}
```

Supported error categories include:

| HTTP Status | Error Code | Description |
|---|---|---|
| 400 | BAD_REQUEST | Bad request |
| 401 | UNAUTHENTICATED | Authentication required |
| 403 | FORBIDDEN | Unauthorized operation |
| 404 | RESOURCE_NOT_FOUND | Resource not found |
| 405 | METHOD_NOT_ALLOWED | Unsupported HTTP method |
| 419 | PAGE_EXPIRED | Expired page or CSRF token |
| 422 | VALIDATION_ERROR | Validation failure |
| 429 | TOO_MANY_REQUESTS | Too many requests |
| 500 | INTERNAL_SERVER_ERROR | Unexpected server error |
| 503 | SERVICE_UNAVAILABLE | Service unavailable |

### 12.1 Correlation ID

The application uses `CorrelationIdMiddleware` to support request tracing.

The middleware:

- Generates a UUID when a valid correlation ID is not provided.
- Accepts an incoming valid UUID.
- Adds `X-Correlation-ID` to the response.
- Includes the correlation ID in standardized API error responses.
- Logs failed requests with the correlation ID, HTTP method, path, and exception class.

Sensitive internal exception details are not exposed in API error responses.

---

## 13. Security Considerations

The application implements the following security measures:

1. Laravel Sanctum session-based authentication.
2. CSRF protection for state-changing requests.
3. Session ID regeneration after login.
4. Session invalidation after logout.
5. Role-based access control.
6. Event ownership authorization.
7. Centralized Laravel Policies.
8. Server-side request validation.
9. Database transactions for registration processing.
10. Event capacity protection using row locking.
11. Allowlisted API sorting fields and directions.
12. Standardized error responses without exposing internal exception details.
13. Correlation IDs for request tracing.

---

## 14. Documentation

The following documents describe the Lab 7 implementation:

| Document | Description |
|---|---|
| `API_CONTRACT.md` | Versioned API endpoints, authentication, request parameters, response formats, and errors |
| `ACCESS_MATRIX.md` | Guest, Student, and Organizer access permissions |

These documents provide additional details about the API contract and authorization rules.

---

## 15. Automated Testing

Run the complete Laravel test suite:

```bash
php artisan test
```

The automated tests cover:

- Event CRUD operations.
- Registration business logic.
- Event API responses.
- Authentication.
- Session management.
- Authorization policies.
- Event ownership.
- Guest access restrictions.
- Student and organizer permissions.
- Standardized API errors.
- Correlation ID handling.
- Access matrix scenarios.

### 15.1 Latest Lab 7 Test Results

Latest completed local execution:

```text
Tests: 67 passed
Assertions: 271
Failures: 0
```

All 67 automated tests passed.

---

## 16. Production Build

Build the frontend assets:

```bash
npm run build
```

The Vite production build was completed successfully.

---

## 17. GitHub Repository

**Repository:**

https://github.com/Gourdseven143/lab01-html

**Lab 7 Branch:**

https://github.com/Gourdseven143/lab01-html/tree/lab7-web-server-framework

**Previous Lab Branches:**

- [Lab 6 – Vue Client Framework](https://github.com/Gourdseven143/lab01-html/tree/lab6-vue-client-framework)
- [Lab 5 – Client-side Scripting](https://github.com/Gourdseven143/lab01-html/tree/lab5-client-side-scripting)

---

## 18. Conclusion

The Campus Events Portal demonstrates the development of a Laravel-based web application with a modern Vue frontend and a structured backend architecture.

Lab 7 extends the application with service-layer business logic, versioned REST APIs, API Resources, Sanctum authentication, role-based authorization, resource ownership policies, standardized error handling, correlation IDs, and automated access control testing.

The implementation improves maintainability, security, and consistency while preserving the existing application functionality from previous labs.