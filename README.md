# Campus Events Portal

## 1. Project Description

Campus Events Portal is a responsive website designed to help university students discover upcoming campus events. It provides information about featured events, event schedules, and a registration interest form.

This project was developed as part of Lab 2: Visual Styling, focusing on CSS fundamentals and Bootstrap 5 responsive interface design.

## 2. Features

- Responsive navigation bar with a collapsible mobile menu.
- Responsive event cards using Bootstrap 5.
- Event category badges.
- Responsive event schedule table.
- Registration interest form with client-side validation.
- Custom styling for brand colors, spacing, and focus visibility.
- Responsive layouts for mobile, tablet, and desktop screens.

## 3. Technologies Used

- HTML5
- CSS3
- Bootstrap 5.3.9
- JavaScript
- Visual Studio Code
- Live Server Extension

## 4. Project Structure

```text
lab01-html/
│
├── css/
│   └── custom.css
│
├── images/
│   └── unnamed.webp
│
├── index.html
├── lab-notes.txt
└── README.md
```

## 5. Bootstrap Configuration

- Bootstrap Version: 5.3.9
- Loading Method: jsDelivr CDN
- Bootstrap CSS is loaded before custom.css.
- Bootstrap JavaScript Bundle is included once.

## 6. How to Run the Project

1. Open the project folder in Visual Studio Code.
2. Install the Live Server extension if it is not already installed.
3. Right-click `index.html`.
4. Select "Open with Live Server".
5. The Campus Events Portal will open in your default browser.

## 7. Responsive Design Testing

The interface was tested using Chrome Developer Tools.

| Viewport Width | Expected Layout | Result |
|---|---|---|
| 360px | One event card per row | PASS |
| 768px | Two event cards per row | PASS |
| 1280px | Three event cards per row | PASS |
| 200% Zoom | Content remains usable | PASS |

## 8. Accessibility Testing

The following accessibility checks were performed:

- Keyboard navigation using Tab and Shift + Tab.
- Navigation activation using Enter and Space.
- Visible keyboard focus indicators.
- Form accessibility and keyboard interaction.
- Content usability at 200% browser zoom.
- Responsive content reflow.

All tested checks passed.

## 9. Form Validation Testing

The registration interest form was tested with the following cases:

| Test Case | Expected Result |
|---|---|
| Empty form submission | Validation errors displayed |
| Invalid email address | Email validation error displayed |
| Missing event selection | Event selection error displayed |
| Valid form submission | Success message displayed |

## 10. Responsive Screenshots

The following screenshots demonstrate the responsive behavior of the Campus Events Portal.

### Mobile View (360px)
![Mobile View](evidence/responsive/responsive-360.png)

### Tablet View (768px)
![Tablet View](evidence/responsive/responsive-768.png)

### Desktop View (1280px)
![Desktop View](evidence/responsive/responsive-1280.png)

## 11. Conclusion

Lab 2 successfully demonstrates the application of Bootstrap 5 layout, components, utilities, and responsive design principles. The Campus Events Portal provides a usable interface across mobile, tablet, and desktop screen sizes, with basic accessibility and form validation support.