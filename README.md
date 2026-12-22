# Campus Events Portal

## 1. Project Description

Campus Events Portal is a responsive website designed to help university students discover upcoming campus events. It provides information about featured events, event schedules, and a registration interest form.

This project was initially developed for Lab 2: Visual Styling, focusing on CSS fundamentals and Bootstrap 5 responsive interface design.

For Lab 2B: PHP Server-Side Processing, the registration form was upgraded to support server-side form processing and MySQL database storage using PHP.

## 2. Features

- Responsive navigation bar with a collapsible mobile menu.
- Responsive event cards using Bootstrap 5.
- Event category badges.
- Responsive event schedule table.
- Registration interest form with client-side validation.
- PHP server-side form processing using POST.
- Server-side input validation and sanitization.
- MySQL database integration for storing registration records.
- Prepared Statements for secure database insertion.
- Registration success and error messages.
- Custom styling for brand colors, spacing, and focus visibility.
- Responsive layouts for mobile, tablet, and desktop screens.

## 3. Technologies Used

- HTML5
- CSS3
- Bootstrap 5.3.9
- JavaScript
- PHP
- MySQL
- MySQLi
- phpMyAdmin
- XAMPP
- Visual Studio Code
- Google Chrome

## 4. Project Structure

```text
campus-events-lab2b/
│
├── css/
│   └── custom.css
│
├── evidence/
│   ├── php/
│   │   ├── Empty Name.webp
│   │   ├── Fake Event.webp
│   │   ├── Invalid Email.webp
│   │   ├── phpMyAdmin Browse.webp
│   │   └── Registration Successful.webp
│   │
│   └── responsive/
│       ├── responsive-360.png
│       ├── responsive-768.png
│       └── responsive-1280.png
│
├── images/
│   └── unnamed.webp
│
├── db.php
├── index.php
├── register.php
├── lab-notes.txt
└── README.md
```

## 5. Bootstrap Configuration

- Bootstrap Version: 5.3.9
- Loading Method: jsDelivr CDN
- Bootstrap CSS is loaded before custom.css.
- Bootstrap JavaScript Bundle is included once.

## 6. PHP Server-Side Processing

The registration form was upgraded to support server-side processing using PHP.

### Form Submission

- The form uses the POST method.
- Form data is submitted to register.php.
- PHP receives the submitted values using the $_POST superglobal.

### Input Validation and Sanitization

The PHP backend performs the following checks:

- trim() removes unnecessary whitespace from user input.
- filter_var() validates email addresses.
- in_array() checks whether the selected event is in the allowed event list.
- htmlspecialchars() safely escapes output before displaying submitted data.
- Empty or invalid input is rejected by the server.

### Database Processing

- db.php establishes the MySQL database connection using MySQLi.
- register.php processes the submitted registration data.
- Prepared Statements are used to insert data into the database.
- Successful registrations are stored in the registrations table.
- Error handling is implemented for database preparation and execution failures.

## 7. Database Configuration

Database Name: `campus_events`

Table Name: `registrations`

| Field | Data Type | Description |
|---|---|---|
| id | INT, AUTO_INCREMENT | Registration ID |
| full_name | VARCHAR(100) | Student's full name |
| email | VARCHAR(150) | Student's email |
| event_name | VARCHAR(100) | Selected campus event |
| created_at | TIMESTAMP | Registration timestamp |

The database is managed through phpMyAdmin using the local XAMPP MySQL server.

## 8. How to Run the Project

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Place the project folder inside the XAMPP `htdocs` directory.
4. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
5. Create a database named `campus_events`.
6. Create the `registrations` table using the required database structure.
7. Check the database connection settings in `db.php`.
8. Open the project in your browser:

   `http://localhost/campus-events-lab2b/index.php`

The registration form can then be used to submit data to the PHP backend and store valid registrations in MySQL.

## 9. Responsive Design Testing

The interface was tested using Chrome Developer Tools.

| Viewport Width | Expected Layout | Result |
|---|---|---|
| 360px | One event card per row | PASS |
| 768px | Two event cards per row | PASS |
| 1280px | Three event cards per row | PASS |
| 200% Zoom | Content remains usable | PASS |

## 10. Accessibility Testing

The following accessibility checks were performed:

- Keyboard navigation using Tab and Shift + Tab.
- Navigation activation using Enter and Space.
- Visible keyboard focus indicators.
- Form accessibility and keyboard interaction.
- Content usability at 200% browser zoom.
- Responsive content reflow.

All tested checks passed.

## 11. Form Validation and Server-Side Testing

### Client-side Validation

| Test Case | Expected Result | Result |
|---|---|---|
| Empty form submission | Validation errors displayed | PASS |
| Invalid email address | Email validation error displayed | PASS |
| Missing event selection | Event selection error displayed | PASS |
| Valid form submission | Form submitted to PHP | PASS |

### Server-side Validation

The PHP backend was tested independently by bypassing JavaScript validation and submitting POST data directly.

| Test Case | Expected Result | Result |
|---|---|---|
| Valid registration | Registration saved successfully | PASS |
| Empty name | PHP rejects the submission | PASS |
| Invalid email address | PHP rejects the submission | PASS |
| Invalid event name | PHP rejects the submission | PASS |
| Valid form data | MySQL INSERT executed successfully | PASS |

### Database Testing

The `registrations` table was checked using phpMyAdmin.

The valid registration was successfully stored, while invalid submissions were rejected and were not inserted into the database.

## 12. Evidence Screenshots

### Responsive Design Evidence

**Mobile View (360px)**

![Mobile View](evidence/responsive/responsive-360.png)

**Tablet View (768px)**

![Tablet View](evidence/responsive/responsive-768.png)

**Desktop View (1280px)**

![Desktop View](evidence/responsive/responsive-1280.png)

### PHP Processing Evidence

**Successful Registration**

![Registration Successful](evidence/php/Registration%20Successful.webp)

**Invalid Email Validation**

![Invalid Email](evidence/php/Invalid%20Email.webp)

**Invalid Event Validation**

![Fake Event](evidence/php/Fake%20Event.webp)

**Empty Name Validation**

![Empty Name](evidence/php/Empty%20Name.webp)

**MySQL Database Record**

![phpMyAdmin Browse](evidence/php/phpMyAdmin%20Browse.webp)

## 13. Conclusion

Lab 2 demonstrates the application of Bootstrap 5 components, CSS styling, responsive design, accessibility, and client-side form validation.

Lab 2B extends the project by introducing PHP server-side processing and MySQL database integration. The registration form can now receive POST data, validate user input, and store valid registration records using MySQLi Prepared Statements.

The Campus Events Portal demonstrates the integration of frontend interface design with basic backend data processing.