/**
 * Fetch paginated events from the Laravel JSON API.
 */
export async function fetchEvents({
    apiBaseUrl,
    params = {},
    signal,
}) {
    const baseUrl = apiBaseUrl.replace(/\/$/, '');

    const url = new URL(
        `${baseUrl}/events`,
        window.location.origin
    );

    Object.entries(params).forEach(([key, value]) => {
        if (value !== null && value !== undefined && value !== '') {
            url.searchParams.set(key, String(value));
        }
    });

    const response = await fetch(url, {
        method: 'GET',
        headers: {
            Accept: 'application/json',
        },
        signal,
    });

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error('The server returned an invalid JSON response.');
    }

    if (!response.ok) {
        const error = new Error(
            result.message || `Request failed with status ${response.status}.`
        );

        error.status = response.status;
        error.payload = result;

        throw error;
    }

    return result;
}

/**
 * Submit a registration to Laravel.
 */
export async function submitRegistration({
    apiBaseUrl,
    csrfToken,
    formData,
}) {
    const baseUrl = apiBaseUrl.replace(/\/$/, '');

const registrationUrl = new URL(
    '/registrations',
    window.location.origin
);

const response = await fetch(registrationUrl, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(formData),
    });

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error('The server returned an invalid JSON response.');
    }

    if (!response.ok) {
        const error = new Error(
            result.message || `Registration failed (${response.status}).`
        );

        error.status = response.status;
        error.payload = result;

        throw error;
    }

    return result;
}