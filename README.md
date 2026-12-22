
# Lab 3: Server Programming
## Campus Events Portal - Laravel 12

### 1. Project Overview

Campus Events Portal is a web application developed using Laravel 12 and PHP.

This project demonstrates server-side programming concepts, including:
- HTTP request handling
- Laravel routing
- Controllers
- Blade template inheritance
- Form Request validation
- HTTP responses and redirects
- Feature testing

The application allows users to browse campus events, view event details, and submit event registrations.

**Note:** Registration data is not stored in a database in Lab 3. Successful submissions display a confirmation page only.

### 2. Technologies Used

- PHP 8.2+
- Laravel 12
- Composer
- Blade Templates
- SQLite (Laravel default development environment)
- PHPUnit / Laravel Feature Testing
- HTML and CSS

### 3. Project Requirements

Before running this project, install:

- PHP 8.2 or later
- Composer 2.x
- Node.js and npm (if frontend asset compilation is required)

### 4. Installation Instructions

Clone the repository:

```bash
git clone https://github.com/Gourdseven143/lab01-html.git
```

Navigate to the project directory:

```bash
cd campus-events-portal
```

If you cloned the repository, switch to the Lab 3 branch:

```bash
git switch lab3-laravel-server-programming
```

Install PHP dependencies:

```bash
composer install
```

Copy the environment configuration:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Create the SQLite database file if it does not exist:

```bash
touch database/database.sqlite
```

Run database migrations:

```bash
php artisan migrate
```

### 5. Environment Configuration

The application uses the default SQLite configuration.

Check the `.env` file:

```env
DB_CONNECTION=sqlite
```

The application key is generated using:

```bash
php artisan key:generate
```

**Security:** The `.env` file is excluded from Git version control. Do not upload application secrets.

### 6. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application in a browser:

http://127.0.0.1:8000

### 7. Available Routes

| HTTP Method | URI | Route Name | Description |
|---|---|---|---|
| GET | `/` | `events.index` | Display all campus events |
| GET | `/events/{event}` | `events.show` | Display event details |
| POST | `/registrations` | `registrations.store` | Process event registration |

View registered routes:

```bash
php artisan route:list
```

### 8. Form Validation

Registration requests are validated using:

`app/Http/Requests/StoreRegistrationRequest.php`

| Field | Validation Rules |
|---|---|
| name | required, string, max:100 |
| email | required, email, max:150 |
| event_id | required, integer, in:1,2,3 |
| attendance_mode | required, in:physical,online |
| terms | accepted |

Validation failures redirect users back to the registration form with field-specific error messages and old input.

Successful submissions display a registration confirmation page.

No database persistence is implemented in this lab.

### 9. Running Tests

Run the automated test suite:

```bash
php artisan test
```

Feature tests are located in:

`tests/Feature/EventPageTest.php`

The tests cover:

1. Event list page returns HTTP 200.
2. Known event detail page returns HTTP 200.
3. Unknown event returns HTTP 404.
4. Invalid registration redirects back with validation errors.
5. Valid registration displays the confirmation page.

### 10. Test Results

Latest local test result:

```text
Tests: 7 passed (17 assertions)
```

### 11. Project Structure

```text
campus-events-portal/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   ├── EventController.php
│       │   └── RegistrationController.php
│       └── Requests/
│           └── StoreRegistrationRequest.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── events/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── registrations/
│           └── confirmation.blade.php
├── routes/
│   └── web.php
├── tests/
│   └── Feature/
│       └── EventPageTest.php
├── database/
├── .env.example
├── composer.json
└── README.md

### 12. Evidence

Evidence for this lab includes:

- Laravel application running in the browser.
- Event list and event detail pages.
- Unknown event returning HTTP 404.
- Successful registration confirmation.
- Invalid registration validation errors.
- `php artisan route:list` output.
- `php artisan test` output.

### 13. GitHub Repository

Repository:

https://github.com/Gourdseven143/lab01-html

Lab 3 Branch:

https://github.com/Gourdseven143/lab01-html/tree/lab3-laravel-server-programming
