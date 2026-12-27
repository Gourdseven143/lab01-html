/**
 * Event Filtering Module
 *
 * Handles:
 * 1. Live event searching
 * 2. Category filtering
 * 3. Status filtering
 * 4. Availability filtering
 * 5. Result count updates
 * 6. Event deletion confirmation
 */

function initializeEventFilter() {
    const filterForm = document.querySelector('[data-event-filter-form]');

    if (!filterForm) {
        return;
    }

    const searchInput = filterForm.querySelector('[data-filter-search]');
    const statusSelect = filterForm.querySelector('[data-filter-status]');
    const categorySelect = filterForm.querySelector('[data-filter-category]');
    const availabilitySelect = filterForm.querySelector('[data-filter-availability]');

    const eventCards = Array.from(
        document.querySelectorAll('[data-event-card]')
    );

    const resultCount = document.querySelector('[data-filter-result-count]');
    const emptyMessage = document.querySelector('[data-filter-empty]');

    /**
     * Filter event cards using the current form values.
     */
    function filterEvents() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusSelect.value;
        const selectedCategory = categorySelect.value;
        const selectedAvailability = availabilitySelect.value;

        let visibleCount = 0;

        eventCards.forEach((card) => {
            const title = card.dataset.title.toLowerCase();
            const venue = card.dataset.venue.toLowerCase();
            const status = card.dataset.status;
            const category = card.dataset.category;
            const isAvailable = card.dataset.available === 'true';

            const matchesSearch =
                title.includes(searchTerm) ||
                venue.includes(searchTerm);

            const matchesStatus =
                selectedStatus === '' ||
                status === selectedStatus;

            const matchesCategory =
                selectedCategory === '' ||
                category === selectedCategory;

            const matchesAvailability =
                selectedAvailability === '' ||
                (selectedAvailability === 'available' && isAvailable) ||
                (selectedAvailability === 'full' && !isAvailable);

            const isVisible =
                matchesSearch &&
                matchesStatus &&
                matchesCategory &&
                matchesAvailability;

            card.hidden = !isVisible;

            if (isVisible) {
                visibleCount++;
            }
        });

        // Update the visible event count.
        if (resultCount) {
            resultCount.textContent =
                `Showing ${visibleCount} of ${eventCards.length} events on this page.`;
        }

        // Show or hide the empty result message.
        if (emptyMessage) {
            emptyMessage.hidden = visibleCount !== 0;
        }
    }

    // Search updates immediately while typing.
    searchInput.addEventListener('input', filterEvents);

    // Select filters update immediately when changed.
    statusSelect.addEventListener('change', filterEvents);
    categorySelect.addEventListener('change', filterEvents);
    availabilitySelect.addEventListener('change', filterEvents);

    // Apply filters when the page initially loads.
    filterEvents();
}

/**
 * Handle event deletion confirmation without inline JavaScript.
 */
function initializeDeleteConfirmation() {
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('[data-confirm-delete]');

        if (!form) {
            return;
        }

        const confirmed = window.confirm(
            'Are you sure you want to delete this event?'
        );

        if (!confirmed) {
            event.preventDefault();
        }
    });
}

// Initialize modules after the DOM has been parsed.
initializeEventFilter();
initializeDeleteConfirmation();