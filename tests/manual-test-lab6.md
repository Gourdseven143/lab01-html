# Lab 6 Manual Testing

## 1. Functional Testing

| Test Case | Expected Result | Status |
|---|---|---|
| Initial loading | Events load from Laravel API | PASS |
| Search | Matching events are displayed | PASS |
| Category filter | Events are filtered by category | PASS |
| Availability filter | Available/full events are filtered | PASS |
| Pagination | Next and Previous pages work | PASS |
| URL synchronization | Filters persist after refresh | PASS |
| API failure | Error message is displayed | PASS |
| Retry | Events load after retry | PASS |
| Registration | Registration is submitted successfully | PASS |
| Server validation | HTTP 422 errors are displayed | PASS |
| Capacity update | Remaining seats update without reload | PASS |

## 2. Accessibility Testing

| Test Case | Expected Result | Status |
|---|---|---|
| Keyboard navigation | Controls are reachable using Tab | Pending |
| Keyboard activation | Buttons work using Enter/Space | Pending |
| Focus visibility | Focus indicator is visible | Pending |
| 200% browser zoom | Content remains readable | Pending |
| Responsive layout | No overlapping or clipped content | Pending |

## 3. Automated Testing

Command:

php artisan test

Result:

- 34 tests passed
- 133 assertions
- 0 failures

## 4. Build Testing

Command:

npm.cmd run build

Result:

Pending final build.