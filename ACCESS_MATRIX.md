# Campus Events Portal – Access Control Matrix

**Project:** Campus Events Portal  
**Module:** Lab 7 – Web Server Framework  
**Authentication:** Laravel Sanctum / Session Authentication  
**Authorization:** Laravel Policies and Middleware

---

## 1. Overview

The Campus Events Portal implements role-based access control to restrict protected operations according to the user's role and resource ownership.

The system defines three access categories:

- **Guest:** An unauthenticated visitor.
- **Student:** An authenticated user with the student role.
- **Organizer:** An authenticated user with the organizer role.

Event management operations are restricted to organizers who own the relevant event. Students can register for events, while organizers cannot register as students.

---

## 2. Access Control Matrix

Legend:

- **Allow:** Access is permitted.
- **Deny:** Access is rejected.
- **Owner only:** Only the organizer who owns the event is permitted.
- **Public:** No authentication is required.

| Functionality | Guest | Student | Organizer |
|---|---|---|---|
| View event list | Allow | Allow | Allow |
| View event details | Allow | Allow | Allow |
| Create event | Deny | Deny | Allow |
| Update own event | Deny | Deny | Allow |
| Update another organizer's event | Deny | Deny | Deny |
| Delete own event | Deny | Deny | Allow |
| Delete another organizer's event | Deny | Deny | Deny |
| Register for an event | Deny | Allow | Deny |
| View own registration (Policy) | Deny | Allow | Deny |
| View another student's registration (Policy) | Deny | Deny | Deny |

**Note:** Registration ownership permissions are verified at the Policy level. The current application does not expose separate registration GET, PUT, or DELETE routes.

---

## 3. Role and Ownership Rules

### 3.1 Guest

Guests are allowed to access public event information.

Guests are not allowed to:
- Create events.
- Update or delete events.
- Submit event registrations.
- Access authenticated user information.

Protected operations require authentication.

### 3.2 Student

Students can:
- View public event information.
- Register for events.
- View their own registration according to the Registration Policy.

Students cannot:
- Create events.
- Update or delete events.
- Register as organizers.
- View another student's registration.

### 3.3 Organizer

Organizers can:
- View public event information.
- Create events.
- Update events they own.
- Delete events they own.

Organizers cannot:
- Register for events as students.
- Update another organizer's event.
- Delete another organizer's event.
- Access student registration records through the student-only Registration Policy.

### 3.4 Event Ownership

Each event is associated with an organizer through the `user_id` field.

The Event Policy checks both:
1. Whether the authenticated user has the organizer role.
2. Whether the event's `user_id` matches the authenticated user's ID.

This ensures that an organizer cannot modify or delete another organizer's event.

---

## 4. Policy Implementation

The application uses Laravel Policies to centralize authorization logic.

### EventPolicy

| Policy Method | Authorization Rule |
|---|---|
| `viewAny()` | Public access |
| `view()` | Public access |
| `create()` | Organizer only |
| `update()` | Organizer and event owner only |
| `delete()` | Organizer and event owner only |

### RegistrationPolicy

| Policy Method | Authorization Rule |
|---|---|
| `viewAny()` | Student only |
| `view()` | Student who owns the registration |
| `create()` | Student only |
| `update()` | Denied |
| `delete()` | Denied |

The policies prevent unauthorized operations even when users attempt to access protected functionality directly.

---

## 5. Access Control Test Evidence

The following tests were implemented to verify the access control rules.

### 5.1 Event CRUD Tests

`tests/Feature/EventCrudTest.php`

The test suite covers:
- Public event listing and event details.
- Organizer event creation.
- Event creation with invalid data.
- Event owner updating an event.
- Non-owner organizer being denied from updating an event.
- Student being denied from updating an event.
- Event capacity validation.
- Event owner deleting an event.
- Non-owner organizer being denied from deleting an event.
- Event deletion and related registration handling.
- Student event registration.
- Duplicate registration prevention.
- Registration rejection when an event is full.
- Guest registration rejection.
- Database transaction rollback.

### 5.2 Access Matrix Tests

`tests/Feature/AccessMatrixTest.php`

The test suite includes five access control scenarios:

| Test Scenario | Expected Result |
|---|---|
| Guest accesses protected event management endpoints | Denied |
| Student attempts to create an event | Denied |
| Organizer attempts to register for an event | Denied |
| Student attempts to delete an event | Denied |
| Student A and Student B access registration records through policies | Only the registration owner is allowed |

### 5.3 Registration Ownership Verification

The registration ownership test verifies that:

- Student B can access their own registration through the Registration Policy.
- Student A cannot access Student B's registration.
- An organizer cannot access Student B's registration through the student-only policy.

These checks verify authorization at the Policy level. They should not be interpreted as HTTP endpoint tests for registration retrieval because such routes are not currently implemented.

---

## 6. Test Results

The complete Laravel test suite was executed after implementing authorization and access control.

| Metric | Result |
|---|---|
| Total tests passed | 67 |
| Total assertions | 271 |
| Failed tests | 0 |
| Test status | Passed |

The results demonstrate that the implemented authentication, authorization, event management, registration, and access control behavior passed the automated test suite.

---

## 7. Conclusion

The Campus Events Portal applies role-based authorization and resource ownership checks to protect event management and registration operations.

Public event information remains accessible to all visitors, while protected operations require authentication and appropriate permissions.

Laravel Policies provide centralized authorization rules, and automated feature tests verify that unauthorized users cannot perform restricted operations.

The implementation helps ensure that students and organizers can only perform actions permitted by their roles and resource ownership.