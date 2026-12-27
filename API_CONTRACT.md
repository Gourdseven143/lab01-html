# Campus Events Portal – API Contract

**API Version:** v1  
**Base URL:** `http://127.0.0.1:8000/api/v1`  
**Authentication:** Laravel Sanctum (Session-based SPA Authentication)  
**Response Format:** JSON

---

## 1. Overview

The Campus Events Portal provides a versioned REST API for user authentication and event information retrieval.

The API uses Laravel Sanctum for session-based authentication and provides standardized JSON responses, pagination, filtering, sorting, and error handling.

### Available Endpoints

| Method | Endpoint | Authentication | Description |
|---|---|---|---|
| POST | `/login` | Public | Authenticate a user |
| POST | `/logout` | Required | Log out the current user |
| GET | `/user` | Required | Retrieve the authenticated user |
| GET | `/events` | Public | Retrieve a paginated event list |
| GET | `/events/{event}` | Public | Retrieve a single event |

---

## 2. Authentication

The API uses Laravel Sanctum with session-based authentication.

Authenticated requests use the session cookie. For state-changing requests, clients must also provide the CSRF token.

### 2.1 Obtain CSRF Cookie

Before login, the client must request the CSRF cookie.

**Request**

```http
GET /sanctum/csrf-cookie
```

**Response**

```http
204 No Content
```

The server sets the required CSRF cookie.

### 2.2 Login

Authenticate a user using email and password.

**Request**

```http
POST /api/v1/login
Content-Type: application/json
```

**Request Body**

```json
{
  "email": "student@example.com",
  "password": "password"
}
```

**Success Response – 200 OK**

```json
{
  "message": "Login successful.",
  "user": {
    "id": 1,
    "name": "Student Name",
    "email": "student@example.com"
  }
}
```

The server regenerates the session ID after successful authentication.

**Invalid Credentials – 401 Unauthorized**

The API returns a generic authentication error without revealing whether the email address exists.

### 2.3 Get Authenticated User

Retrieve the currently authenticated user's information.

**Request**

```http
GET /api/v1/user
```

**Authentication:** Required

**Success Response – 200 OK**

```json
{
  "data": {
    "id": 1,
    "name": "Student Name",
    "email": "student@example.com"
  }
}
```

**Unauthenticated Response – 401 Unauthorized**

The request is rejected if the user does not have a valid authenticated session.

### 2.4 Logout

Log out the currently authenticated user.

**Request**

```http
POST /api/v1/logout
```

**Authentication:** Required

**Success Response – 200 OK**

```json
{
  "message": "Logout successful."
}
```

The server:
- Logs out the authenticated user.
- Invalidates the current session.
- Regenerates the CSRF token.

Subsequent requests to protected endpoints must be authenticated again.

---

## 3. Event Endpoints

Event retrieval endpoints are publicly accessible and do not require authentication.

### 3.1 Get All Events

Retrieve a paginated list of events.

**Request**

```http
GET /api/v1/events
```

**Default Pagination**
- Default page: `1`
- Default items per page: `10`
- Maximum items per page: `50`

#### Query Parameters

| Parameter | Type | Allowed Values / Constraints | Default | Description |
|---|---|---|---|---|
| `search` | String | Maximum 100 characters | None | Search event title or venue |
| `status` | String | upcoming, ongoing, completed, cancelled | None | Filter by event status |
| `category` | String | Academic, Workshop, Sports, Social, Cultural | None | Filter by event category |
| `availability` | String | available, full | None | Filter by registration availability |
| `sort` | String | starts_at, title, created_at, capacity | starts_at | Sort by an allowed field |
| `direction` | String | asc, desc | asc | Sort direction |
| `per_page` | Integer | 1–50 | 10 | Number of events per page |
| `page` | Integer | Minimum 1 | 1 | Page number |

#### Example Requests

Get the first page of events:

```http
GET /api/v1/events
```

Search for events containing "workshop":

```http
GET /api/v1/events?search=workshop
```

Filter by category:

```http
GET /api/v1/events?category=Academic
```

Retrieve upcoming events:

```http
GET /api/v1/events?status=upcoming
```

Retrieve events with available registration spaces:

```http
GET /api/v1/events?availability=available
```

Sort events by title in descending order:

```http
GET /api/v1/events?sort=title&direction=desc
```

Combine filters and pagination:

```http
GET /api/v1/events?category=Workshop&availability=available&sort=starts_at&direction=asc&per_page=5&page=1
```

#### Success Response – 200 OK

The endpoint returns a Laravel paginated resource collection.

```json
{
  "data": [
    {
      "id": 1,
      "title": "Software Development Workshop",
      "description": "An introductory software development workshop.",
      "starts_at": "2026-12-30T09:00:00+08:00",
      "venue": "Lecture Hall 1",
      "capacity": 50,
      "status": "upcoming",
      "category": "Workshop",
      "registrations_count": 20,
      "remaining": 30,
      "is_available": true
    }
  ],
  "links": {
    "first": "http://127.0.0.1:8000/api/v1/events?page=1",
    "last": "http://127.0.0.1:8000/api/v1/events?page=5",
    "prev": null,
    "next": "http://127.0.0.1:8000/api/v1/events?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "path": "http://127.0.0.1:8000/api/v1/events",
    "per_page": 10,
    "to": 10,
    "total": 50
  }
}
```

*Note: The event and pagination values above are illustrative examples. Actual values depend on the database contents and query parameters.*

### 3.2 Get a Single Event

Retrieve details of a specific event.

**Request**

```http
GET /api/v1/events/{event}
```

**Path Parameter**

| Parameter | Type | Description |
|---|---|---|
| `event` | Integer | ID of the requested event |

**Example**

```http
GET /api/v1/events/1
```

**Success Response – 200 OK**

```json
{
  "data": {
    "id": 1,
    "title": "Software Development Workshop",
    "description": "An introductory software development workshop.",
    "starts_at": "2026-12-30T09:00:00+08:00",
    "venue": "Lecture Hall 1",
    "capacity": 50,
    "status": "upcoming",
    "category": "Workshop",
    "registrations_count": 20,
    "remaining": 30,
    "is_available": true
  }
}
```

**Not Found Response – 404 Not Found**

Returned when the requested event does not exist.

---

## 4. Event Resource Structure

All event responses use the `EventResource` transformation to maintain a consistent JSON structure.

| Field | Type | Description |
|---|---|---|
| `id` | Integer | Unique event identifier |
| `title` | String | Event title |
| `description` | String / Null | Event description |
| `starts_at` | String / Null | Event start date and time in ISO 8601 format |
| `venue` | String | Event venue |
| `capacity` | Integer | Maximum registration capacity |
| `status` | String | Current event status |
| `category` | String | Event category |
| `registrations_count` | Integer | Number of registrations |
| `remaining` | Integer | Remaining registration spaces |
| `is_available` | Boolean | Whether registration spaces remain |

The remaining capacity is calculated as:

```text
remaining = max(capacity - registrations_count, 0)
```

The availability field is calculated as:

```text
is_available = remaining > 0
```

---

## 5. Standardized Error Responses

All API exceptions under `/api/*` are returned using a standardized JSON structure.

### 5.1 Error Response Structure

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

For validation errors, the response also contains an `errors` field.

### 5.2 HTTP Status Codes

| HTTP Status | Error Code | Description |
|---|---|---|
| 400 | BAD_REQUEST | Bad request |
| 401 | UNAUTHENTICATED | Authentication required or invalid credentials |
| 403 | FORBIDDEN | User is not authorized to perform the action |
| 404 | RESOURCE_NOT_FOUND | Requested resource does not exist |
| 405 | METHOD_NOT_ALLOWED | HTTP method is not supported |
| 419 | PAGE_EXPIRED | Page or CSRF token expired |
| 422 | VALIDATION_ERROR | Request validation failed |
| 429 | TOO_MANY_REQUESTS | Too many requests |
| 500 | INTERNAL_SERVER_ERROR | Unexpected server error |
| 503 | SERVICE_UNAVAILABLE | Service unavailable |

### 5.3 Validation Error Example

**Response – 422 Unprocessable Content**

```json
{
  "message": "The given data was invalid.",
  "error": {
    "code": "VALIDATION_ERROR",
    "details": {
      "category": [
        "The selected category is invalid."
      ]
    }
  },
  "correlation_id": "550e8400-e29b-41d4-a716-446655440000",
  "errors": {
    "category": [
      "The selected category is invalid."
    ]
  }
}
```

*Note: The example illustrates the standard error structure. The actual validation message depends on the failed validation rule.*

### 5.4 Internal Server Error

Unexpected server exceptions return a generic message:

```json
{
  "message": "An unexpected server error occurred.",
  "error": {
    "code": "INTERNAL_SERVER_ERROR",
    "details": null
  },
  "correlation_id": "550e8400-e29b-41d4-a716-446655440000"
}
```

Internal exception details and sensitive server information are not exposed in the API response.

---

## 6. Correlation ID

The API uses correlation IDs to support request tracing and troubleshooting.

The `CorrelationIdMiddleware`:
- Generates a UUID for requests without a valid correlation ID.
- Accepts an incoming valid UUID.
- Attaches the correlation ID to the response using the `X-Correlation-ID` header.
- Includes the correlation ID in standardized API error responses.
- Logs failed requests with the correlation ID, HTTP method, request path, and exception class.

**Example Request Header**

```http
X-Correlation-ID: 550e8400-e29b-41d4-a716-446655440000
```

**Example Response Header**

```http
X-Correlation-ID: 550e8400-e29b-41d4-a716-446655440000
```

This allows developers to identify related requests and locate corresponding server log entries.

---

## 7. Filtering and Sorting Rules

The event listing endpoint uses an allowlist to control supported filters and sorting fields.

Supported sorting fields:
- `starts_at`
- `title`
- `created_at`
- `capacity`

Supported directions:
- `asc`
- `desc`

Unsupported filter values are rejected through request validation.

This approach prevents arbitrary sorting fields and ensures that clients can only use supported query parameters.

---

## 8. Security Considerations

The API implements the following security measures:

1. **Session-based Authentication:** Laravel Sanctum protects authenticated endpoints.
2. **CSRF Protection:** Stateful requests use the CSRF cookie and token mechanism.
3. **Session Regeneration:** The session ID is regenerated after successful login.
4. **Session Invalidation:** Logout invalidates the session and regenerates the CSRF token.
5. **Authorization:** Protected application operations use role-based authorization and ownership policies.
6. **Input Validation:** Request data and query parameters are validated.
7. **Allowlisted Sorting:** Only predefined sorting fields and directions are accepted.
8. **Standardized Errors:** Internal exception details are not exposed to API clients.
9. **Correlation IDs:** Requests can be traced through response headers and server logs.

---

## 9. API Scope

The versioned API currently provides:

- User login and logout.
- Authenticated user information.
- Paginated event listing.
- Event filtering and sorting.
- Individual event retrieval.
- Standardized API errors.
- Correlation ID tracking.

Event management and registration operations are handled through the application's existing web routes and service layer. They are not documented as versioned API endpoints in this contract.

---

**Document:** API Contract  
**Project:** Campus Events Portal  
**API Version:** v1