/**
 * Registration Form Module
 *
 * Handles:
 * 1. Character counting
 * 2. Immediate input feedback
 * 3. Conditional attendance information
 * 4. Validation error summary focus
 */

function initializeRegistrationForm() {
    const form = document.querySelector('[data-registration-form]');

    if (!form) {
        return;
    }

    // Character counter for the full name.
    const nameInput = form.querySelector('[data-character-input]');
    const characterCount = form.querySelector('[data-character-count]');
    const nameHint = form.querySelector('#name-hint');

    function updateCharacterCount() {
        const currentLength = nameInput.value.length;
        const maximumLength = Number(nameInput.maxLength);

        characterCount.textContent =
            `${currentLength} / ${maximumLength} characters`;

        if (currentLength === 0) {
            nameHint.textContent = 'Please enter your full name.';
        } else if (nameInput.validity.tooLong) {
            nameHint.textContent = 'Your name is too long.';
        } else {
            nameHint.textContent = 'Name length is acceptable.';
        }
    }

    nameInput.addEventListener('input', updateCharacterCount);

    updateCharacterCount();

    // Immediate email feedback.
    const emailInput = form.querySelector('[data-email-input]');
    const emailHint = form.querySelector('#email-hint');

    emailInput.addEventListener('input', () => {
        if (emailInput.value.trim() === '') {
            emailHint.textContent =
                'Please enter your email address.';
        } else if (emailInput.validity.typeMismatch) {
            emailHint.textContent =
                'Please enter a valid email address.';
        } else {
            emailHint.textContent =
                'Email format looks valid.';
        }
    });

    // Conditional attendance information.
    const attendanceSelect =
        form.querySelector('[data-attendance-mode]');

    const attendanceDetails =
        form.querySelector('[data-attendance-details]');

    const physicalDetails =
        form.querySelector('[data-attendance-physical]');

    const onlineDetails =
        form.querySelector('[data-attendance-online]');

    function updateAttendanceDetails() {
        const selectedMode = attendanceSelect.value;

        attendanceDetails.hidden = selectedMode === '';

        physicalDetails.hidden = selectedMode !== 'physical';
        onlineDetails.hidden = selectedMode !== 'online';
    }

    attendanceSelect.addEventListener(
        'change',
        updateAttendanceDetails
    );

    updateAttendanceDetails();
}

// Move focus to the server-side validation error summary.
function initializeErrorSummaryFocus() {
    const errorSummary = document.querySelector('[data-error-summary]');

    if (errorSummary) {
        errorSummary.focus();
    }
}

// Initialize after the DOM is ready.
initializeRegistrationForm();
initializeErrorSummaryFocus();