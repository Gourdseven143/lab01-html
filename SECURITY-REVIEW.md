# Security Review – Campus Events Portal

## 1. Application Overview

The Campus Events Portal is a Laravel 12 web application using Blade, Vue 3, Laravel Sanctum, and MySQL.

The application supports:

- Public event browsing.
- Organizer event creation, updating, and deletion.
- Student event registration.
- Session-based authentication through Laravel Sanctum.
- Vue-based event exploration through JSON APIs.

This security review identifies threats across browser, Laravel application, authentication, API, and database boundaries. It documents implemented security controls, automated test evidence, dependency audit results, and remaining production deployment requirements.

## 2. Assets

| Asset | Description |
|---|---|
| User credentials | Email addresses and hashed passwords |
| Session data | Authenticated user session information |
| User personal data | Names and email addresses |
| Event records | Event details and organizer ownership |
| Registration records | Student registration and attendance information |
| Database | Users, events, registrations, and sessions |
| Application configuration | Environment variables and application keys |
| API endpoints | Authentication, event, and registration operations |

## 3. Entry Points

| Entry Point | Function |
|---|---|
| `/api/v1/login` | User authentication |
| `/api/v1/logout` | User logout |
| `/api/v1/user` | Authenticated user information |
| `/api/v1/events` | Public event listing |
| `/api/v1/events/{event}` | Public event details |
| `/events` | Event listing |
| `/events/{event}` | Event details |
| `POST /events` | Event creation |
| `PUT/PATCH /events/{event}` | Event modification |
| `DELETE /events/{event}` | Event deletion |
| `POST /registrations` | Event registration |
| `/api/events` | Vue event data |
| `/api/events/{event}/availability` | Event availability |

## 4. Trust Boundaries

### 4.1 Browser to Laravel

All browser input, including form fields, query parameters, and API requests, is considered untrusted.

Laravel Form Requests validate incoming data before it reaches application services and controllers.

### 4.2 Authentication Boundary

Laravel authentication identifies the current user. Authorization policies determine whether that user can perform an operation.

Authentication alone does not grant permission to modify another user's resources.

### 4.3 Laravel to Database

The application validates input and applies authorization before writing records to the database.

Registration creation uses a database transaction, row locking, capacity validation, and duplicate registration checks.

### 4.4 Deployment Environment

Environment variables contain application configuration and database credentials.

Production credentials, application keys, logs, and database backups must remain outside source control.

## 5. Threat Assessment

Likelihood and impact are assessed as High, Medium, or Low.

| ID | Threat | Likelihood | Impact | Priority |
|---|---|---|---|---|
| T01 | Login brute-force attack | High | High | Critical |
| T02 | Unauthorized event modification | Medium | High | High |
| T03 | Registration ID tampering / IDOR | Medium | High | High |
| T04 | Cross-Site Request Forgery (CSRF) | Medium | High | High |
| T05 | Malicious or oversized input | Medium | Medium | Medium |
| T06 | Stored or reflected Cross-Site Scripting (XSS) | Medium | High | High |
| T07 | Session hijacking over insecure transport | Medium | High | High |
| T08 | Mass assignment or identity spoofing | Medium | High | High |
| T09 | Database credential or backup exposure | Low | High | Medium |
| T10 | Concurrent registration overbooking | Medium | Medium | Medium |

## 6. Security Controls and Verification Results

| Threat ID | Implemented Controls | Verification Evidence | Status |
|---|---|---|---|
| T01 | Login route uses `throttle:5,1` | Five failed attempts are followed by HTTP 429 on the sixth attempt | Tested |
| T02 | Authentication middleware and EventPolicy ownership checks | Cross-organizer update and delete requests return HTTP 403 | Tested |
| T03 | RegistrationPolicy checks registration ownership | Existing policy-level ownership checks are covered by the access matrix; no HTTP registration retrieval route currently exists | Partially verified |
| T04 | Blade `@csrf`, Sanctum stateful API middleware, and Vue CSRF header | Missing CSRF token is rejected with HTTP 419 using the actual Laravel CSRF validation logic | Tested |
| T05 | Form Request validation and description maximum length | Event creation and update reject descriptions containing more than 5,000 characters | Tested |
| T06 | Blade escaped output and no identified `v-html`, `innerHTML`, or `{!! !!}` usage in the initial source search | Source inspection completed; dedicated browser-level XSS testing remains a deployment or further testing task | Partially verified |
| T07 | Session regeneration on login, invalidation on logout, HttpOnly and SameSite settings | Automated test verifies Secure, HttpOnly, and SameSite=Lax cookie attributes using production-like test configuration | Tested |
| T08 | `$request->validated()` and authenticated user identity in RegistrationService | Forged `user_id`, `name`, and `email` values do not override the authenticated user's identity | Tested |
| T09 | Environment, database dump, log, and key files are covered by Git ignore rules | Git ignore checks and tracked-file inspection completed; Composer and npm audits report no known vulnerabilities | Tested |
| T10 | Database transaction, row locking, capacity check, and duplicate registration check | Transactional logic is implemented; concurrency behavior should also be verified under concurrent database requests | Implemented; further verification recommended |

## 7. Input Validation and Output Handling

### 7.1 Event Requests

`StoreEventRequest` and `UpdateEventRequest` validate:

- Required title, description, date, venue, and capacity.
- String and integer types.
- Maximum title and venue lengths.
- Description maximum length of 5,000 characters.
- Minimum capacity of one.
- Allowed event categories.
- Allowed event statuses.

Both requests use authorization checks through EventPolicy.

Oversized descriptions are rejected during both event creation and event updates.

### 7.2 Registration Requests

`StoreRegistrationRequest` validates:

- Existing event ID.
- Allowed attendance mode.
- Acceptance of terms and conditions.

Registration identity fields are not accepted as validated input.

`RegistrationService` obtains user ID, name, and email from the authenticated user rather than trusting identity fields supplied by the browser.

### 7.3 Output Handling

The initial source inspection found no matches for:

- Vue `v-html`.
- JavaScript `innerHTML`.
- Blade unescaped output syntax `{!! !!}`.

Blade escaped output should be preserved when displaying user-controlled content.

Vue templates should continue using normal text interpolation for user-provided data. Untrusted HTML should not be rendered directly.

## 8. Authentication and Session Security

The authentication controller:

- Validates email and password.
- Authenticates through the web guard.
- Returns a generic authentication failure message.
- Regenerates the session after successful login.
- Invalidates the session on logout.
- Regenerates the CSRF token after logout.

Login rate limiting is implemented on `/api/v1/login` using Laravel's `throttle:5,1` middleware.

### Session Cookie Configuration

The application supports the following environment-based session settings:

| Setting | Production Value |
|---|---|
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_HTTP_ONLY` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_DRIVER` | `database` |

Automated tests verify the Secure, HttpOnly, and SameSite=Lax attributes using production-like configuration.

The actual production HTTPS deployment and browser cookie behavior must still be verified on the production server.

## 9. CSRF Protection

The application uses Laravel's CSRF protection for web state-changing requests.

Existing controls include:

- Blade `@csrf` directives.
- Sanctum stateful API middleware.
- Vue API requests using the CSRF token header.

A dedicated security test forces Laravel's original CSRF validation logic to execute during automated testing.

The test sends a POST request without:

- `_token`
- `X-CSRF-TOKEN`
- `X-XSRF-TOKEN`

The request is rejected with HTTP 419.

This verifies that a request without a valid CSRF token cannot proceed through the tested CSRF-protected route.

## 10. Authorization and IDOR Protection

### 10.1 Event Ownership

EventPolicy restricts:

- Event creation to organizers.
- Event updates to the owning organizer.
- Event deletion to the owning organizer.

Automated tests verify that one organizer cannot modify or delete another organizer's event by changing the event ID.

Unauthorized requests return HTTP 403.

### 10.2 Registration Ownership

RegistrationPolicy restricts registration viewing to the owning student and prevents unauthorized registration updates or deletions.

The existing project does not currently expose an HTTP endpoint for retrieving individual registrations.

Therefore, registration ownership is verified through the existing policy/access matrix rather than claiming an HTTP-level registration retrieval test.

### 10.3 Registration Identity Protection

The registration creation test submits forged identity fields belonging to another student.

The database must contain the authenticated student's actual user ID, name, and email.

The forged identity is not used to create the registration.

## 11. Source Control and Configuration Security

The Git ignore configuration protects:

- `.env` and environment-specific secret files.
- SQL database dumps.
- SQLite and database files.
- Application logs.
- PEM certificates and private keys.
- Composer vendor dependencies.
- npm dependencies.
- Generated build files.

Verification results:

| Check | Result |
|---|---|
| `.env` ignored | Passed |
| `.env.production` ignored | Passed |
| Laravel log ignored | Passed |
| SQL dump ignored | Passed |
| SQLite database ignored | Passed |
| Dump file ignored | Passed |
| Log file ignored | Passed |
| PEM file ignored | Passed |
| `.env.example` remains trackable | Passed |
| Sensitive matching files in tracked Git files | None found |

The `.env.example` file contains placeholders and configuration guidance rather than real production credentials.

## 12. Dependency Security Audit

The project dependencies were checked using Composer and npm security audit commands.

| Tool | Command | Result |
|---|---|---|
| Composer | `composer audit` | No security vulnerability advisories found |
| npm | `npm.cmd audit` | 0 vulnerabilities |

No dependency updates were required based on these audit results.

These results reflect known advisories reported at the time of the audit and do not guarantee that dependencies will remain vulnerability-free in the future.

## 13. Automated Security Testing

The dedicated security test file is:

`tests/Feature/SecurityTest.php`

The security tests cover:

1. Login rate limiting.
2. Event creation with an oversized description.
3. Event update with an oversized description.
4. Unauthorized cross-organizer event modification.
5. Unauthorized cross-organizer event deletion.
6. Registration identity spoofing.
7. Missing CSRF token rejection.
8. Session cookie security attributes.

### Latest Test Evidence

| Test Suite | Result |
|---|---|
| SecurityTest | 8 tests passed |
| Complete Laravel test suite | 75 tests passed |
| Assertions | 299 |
| Test failures | 0 |

The existing authentication and authorization regression tests were also included in the complete test run.

The full test command was:

```bash
php artisan test
```

## 14. Production Deployment Requirements

The production deployment checklist is documented separately in:

`deployment-checklist.md`

It covers:

- Production environment configuration.
- `APP_DEBUG=false`.
- HTTPS and secure cookies.
- Trusted proxy and host configuration.
- MySQL least-privilege database accounts.
- Database migrations and backups.
- Logging and monitoring.
- Laravel optimization commands.
- Deployment rollback procedures.

Production deployment has not been claimed as completed by this security review. These controls must be verified against the actual hosting environment before release.

## 15. Conclusion

The Campus Events Portal has implemented important security controls across authentication, authorization, input validation, CSRF protection, session handling, registration processing, and source control.

The Lab 8 implementation includes login rate limiting, description length restrictions, cross-organizer IDOR tests, registration identity spoofing protection, CSRF rejection testing, and session cookie security tests.

Dependency audits reported no known vulnerabilities, and the complete Laravel test suite passed with 75 tests and 299 assertions.

Remaining verification work includes production HTTPS deployment, trusted proxy and host configuration, actual production database permissions, backup restoration testing, browser-level XSS verification, and concurrent registration testing.

Security controls should continue to be reviewed and tested before every production release.