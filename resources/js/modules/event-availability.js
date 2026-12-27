/**
 * Event Availability Module
 *
 * Fetches event availability from the Laravel JSON API.
 * Handles loading, success, full, empty and error states.
 * Uses AbortController to prevent stale responses.
 */

function initializeEventAvailability() {
    const selector = document.querySelector('[data-availability-select]');
    const output = document.querySelector('[data-availability-result]');

    if (!selector || !output) {
        return;
    }

    let currentController = null;
    let requestNumber = 0;

    function showMessage(message, state) {
        output.textContent = message;
        output.dataset.state = state;
    }

    async function fetchAvailability() {
        const selectedOption = selector.selectedOptions[0];
        const apiUrl = selectedOption?.dataset.availabilityUrl;

        // Cancel any previous request.
        if (currentController) {
            currentController.abort();
            currentController = null;
        }

        requestNumber++;

        const thisRequest = requestNumber;

        if (!apiUrl) {
            showMessage('Select an event to check availability.', 'empty');
            return;
        }

        currentController = new AbortController();

        showMessage('Loading availability...', 'loading');

        try {
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    Accept: 'application/json',
                },
                signal: currentController.signal,
            });

            if (!response.ok) {
                throw new Error(
                    `Request failed with HTTP ${response.status}`
                );
            }

            let data;

            try {
                data = await response.json();
            } catch {
                throw new Error('The server returned invalid JSON.');
            }

            if (thisRequest !== requestNumber) {
                return;
            }

            if (
                !data ||
                typeof data.remaining !== 'number' ||
                typeof data.capacity !== 'number' ||
                typeof data.is_available !== 'boolean' ||
                typeof data.is_full !== 'boolean'
            ) {
                throw new Error('The API response has an invalid format.');
            }

            if (data.is_full) {
                showMessage(
                    `${data.event_title}: Fully booked (${data.registrations_count}/${data.capacity}).`,
                    'full'
                );
            } else {
                showMessage(
                    `${data.event_title}: ${data.remaining} seats remaining out of ${data.capacity}.`,
                    'success'
                );
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            if (thisRequest !== requestNumber) {
                return;
            }

            showMessage(
                `Unable to load availability: ${error.message}`,
                'error'
            );
        } finally {
            if (thisRequest === requestNumber) {
                currentController = null;
            }
        }
    }

    selector.addEventListener('change', fetchAvailability);

    // Initial empty state.
    showMessage('Select an event to check availability.', 'empty');
}

initializeEventAvailability();