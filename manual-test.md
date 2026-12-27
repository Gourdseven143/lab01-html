# Lab 5 – Client-Side Scripting
## Manual Testing Report

### 1. Test Environment

| Item | Configuration |
|---|---|
| Operating System | Windows 11 |
| Browser | Google Chrome |
| Backend Framework | Laravel 12.77.0 |
| PHP Version | PHP 8.2.12 |
| JavaScript Bundler | Vite 6.4.6 |
| Frontend | JavaScript ES Modules |
| Database | MySQL 8.4.13 |
| Local Server | Laravel Artisan Development Server |

### 2. Event Filtering Tests

| Test ID | Test Scenario | Test Steps | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| EF-01 | Search events | Enter an event title in the search field. | Only matching event cards are displayed. | Matching events were displayed immediately. | PASS |
| EF-02 | Category filtering | Select Academic from the category dropdown. | Only Academic events are displayed. | Category filtering worked correctly. | PASS |
| EF-03 | Status filtering | Select Upcoming from the status dropdown. | Only upcoming events are displayed. | Status filtering worked correctly. | PASS |
| EF-04 | Availability filtering | Select Fully Booked. | Only fully booked events are displayed. | Availability filtering worked correctly. | PASS |
| EF-05 | Combined filtering | Select a category and availability option together. | Only events matching both conditions are displayed. | Combined filtering worked correctly. | PASS |
| EF-06 | Empty search result | Enter a keyword that does not exist. | An empty-result message is displayed. | The empty-result message appeared. | PASS |
| EF-07 | Delete confirmation | Click Delete and select Cancel. | The event must not be deleted. | The event remained unchanged. | PASS |

### 3. Registration Form Tests

| Test ID | Test Scenario | Test Steps | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| RF-01 | Character counter | Enter text in Full Name. | Character count updates immediately. | Character count updated correctly. | PASS |
| RF-02 | Name input feedback | Enter a valid name. | An acceptable-length hint is displayed. | The hint appeared correctly. | PASS |
| RF-03 | Invalid email feedback | Enter an invalid email format. | An invalid email hint is displayed. | The hint appeared correctly. | PASS |
| RF-04 | Valid email feedback | Enter a valid email format. | A valid-format hint is displayed. | The hint appeared correctly. | PASS |
| RF-05 | Physical attendance | Select Physical. | Physical attendance information is revealed. | Physical information appeared correctly. | PASS |
| RF-06 | Online attendance | Select Online. | Online attendance information is revealed. | Online information appeared correctly. | PASS |
| RF-07 | Conditional reveal | Clear the attendance selection. | Attendance information is hidden. | Information was hidden correctly. | PASS |
| RF-08 | Server-side validation | Submit the form with a missing required name. | Laravel rejects the submission and displays validation errors. | Validation errors appeared and focus moved to the error summary. | PASS |
| RF-09 | Successful registration | Submit valid registration information. | Registration is stored successfully. | Registration succeeded. | PASS |

### 4. JSON API Tests

| Test ID | Test Scenario | Test Steps | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| API-01 | Successful API response | Request an existing event availability endpoint. | Valid JSON containing capacity and remaining seats is returned. | Event 1 returned capacity 95, registrations 10 and remaining seats 85. | PASS |
| API-02 | Non-existing event | Request an unavailable event ID. | Laravel returns HTTP 404. | HTTP 404 Not Found was returned. | PASS |
| API-03 | HTTP 404 handling | Simulate a 404 response using browser DevTools. | The frontend displays an HTTP 404 error message. | The error message appeared correctly. | PASS |
| API-04 | HTTP 422 handling | Simulate a 422 JSON response using browser DevTools. | The frontend displays an HTTP 422 error message. | The error message appeared correctly. | PASS |
| API-05 | HTTP 500 handling | Simulate a 500 JSON response using browser DevTools. | The frontend displays an HTTP 500 error message. | The error message appeared correctly. | PASS |
| API-06 | Invalid JSON | Simulate an HTTP 200 response containing HTML instead of JSON. | The frontend displays an invalid JSON error message. | The invalid JSON error message appeared correctly. | PASS |
| API-07 | Rapid event selection | Select several events quickly. | The latest selected event result is displayed. | The final selected event result was displayed correctly. | PASS |
| API-08 | Slow network | Enable Slow 3G in Chrome DevTools and switch events. | Stale responses must not replace the latest selection. | The final selected event result was displayed correctly. | PASS |

### 5. Progressive Enhancement Tests

JavaScript was disabled through Chrome DevTools to verify that the application could still perform essential operations.

| Test ID | Test Scenario | Test Steps | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| PE-01 | Events page without JavaScript | Disable JavaScript and open the Events page. | The page and event cards remain accessible. | The page loaded correctly. | PASS |
| PE-02 | Server-side search | Search for an event and submit the GET form. | Laravel filters the events. | Search worked correctly. | PASS |
| PE-03 | Server-side category filtering | Select a category and submit the form. | Laravel returns matching events. | Category filtering worked correctly. | PASS |
| PE-04 | Server-side status filtering | Select a status and submit the form. | Laravel returns matching events. | Status filtering worked correctly. | PASS |
| PE-05 | Server-side availability filtering | Select an availability option and submit the form. | Laravel returns matching events. | Availability filtering worked correctly. | PASS |
| PE-06 | Pagination | Navigate between event pages. | Pagination continues working. | Pagination worked correctly. | PASS |
| PE-07 | Registration without JavaScript | Submit a valid registration form. | Laravel processes the registration. | Registration worked correctly. | PASS |

### 6. Browser Console Inspection

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| BC-01 | JavaScript execution | No uncaught JavaScript errors during normal application use. | No red JavaScript errors were observed during normal functional testing. | PASS |

Note: HTTP error responses deliberately triggered during failure testing appeared in the browser Network/Console panels. These were expected test responses, not evidence of an uncaught JavaScript exception.

### 7. Test Summary

| Test Area | Result |
|---|---|
| Event Filtering | PASS |
| Registration Form Enhancement | PASS |
| JSON API | PASS |
| API Failure Handling | PASS |
| AbortController and Rapid Selection | PASS |
| Slow Network | PASS |
| Progressive Enhancement | PASS |
| Browser Console Inspection | PASS |

### 8. Conclusion

The Lab 5 application was manually tested using Google Chrome on Windows 11.

The event filtering module supports live searching and filtering by category, status and availability. The registration form provides character counting, immediate feedback, conditional attendance information and server-side validation.

The Laravel JSON API returns event availability information, while the frontend handles HTTP errors, invalid JSON responses, slow network conditions and rapid event selection using Fetch and AbortController.

Progressive enhancement was verified by disabling JavaScript. Essential event browsing, server-side filtering, pagination and registration operations remained functional.

The tested implementation met the expected functional and failure-handling requirements of Lab 5.