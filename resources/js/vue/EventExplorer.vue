<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';

import { fetchEvents } from './services/events-api.js';

import EventCard from './components/EventCard.vue';
import FilterPanel from './components/FilterPanel.vue';
import RegistrationPanel from './components/RegistrationPanel.vue';

// Read configuration from the Blade mount element.
const mountElement = document.getElementById('event-explorer');

const apiBaseUrl = mountElement?.dataset.apiBaseUrl || '/api';
const csrfToken = mountElement?.dataset.csrfToken || '';

// Event data and loading states.
const events = ref([]);
const loading = ref(false);
const error = ref('');

const currentPage = ref(1);
const lastPage = ref(1);
const totalEvents = ref(0);

// Filter states.
const search = ref('');
const category = ref('');
const availability = ref('');

// Selected event and registration states.
const selectedEvent = ref(null);
const registrationEvent = ref(null);

// Request cancellation.
let activeController = null;

// Restore filters from the URL.
function readFiltersFromUrl() {
    const params = new URLSearchParams(window.location.search);

    search.value = params.get('search') || '';
    category.value = params.get('category') || '';
    availability.value = params.get('availability') || '';

    const page = Number(params.get('page') || 1);

    currentPage.value =
        Number.isInteger(page) && page > 0 ? page : 1;
}

// Synchronise filters with the browser URL.
function updateUrl() {
    const params = new URLSearchParams();

    if (search.value.trim()) {
        params.set('search', search.value.trim());
    }

    if (category.value) {
        params.set('category', category.value);
    }

    if (availability.value) {
        params.set('availability', availability.value);
    }

    if (currentPage.value > 1) {
        params.set('page', String(currentPage.value));
    }

    const queryString = params.toString();

    const newUrl = queryString
        ? `${window.location.pathname}?${queryString}`
        : window.location.pathname;

    window.history.pushState({}, '', newUrl);
}

// Fetch events from Laravel.
async function loadEvents() {
    if (activeController) {
        activeController.abort();
    }

    const controller = new AbortController();
    activeController = controller;

    loading.value = true;
    error.value = '';

    try {
        const result = await fetchEvents({
            apiBaseUrl,
            params: {
                search: search.value.trim(),
                category: category.value,
                availability: availability.value,
                page: currentPage.value,
            },
            signal: controller.signal,
        });

        if (controller.signal.aborted) {
            return;
        }

        events.value = result.data;
        currentPage.value = result.current_page;
        lastPage.value = result.last_page;
        totalEvents.value = result.total;

    } catch (err) {
        if (err.name === 'AbortError' || controller.signal.aborted) {
            return;
        }

        error.value = err.message || 'Unable to load events.';
        events.value = [];

    } finally {
        if (activeController === controller) {
            loading.value = false;
            activeController = null;
        }
    }
}

// Apply filters.
function applyFilters() {
    currentPage.value = 1;

    updateUrl();
    loadEvents();
}

// Clear all filters.
function clearFilters() {
    search.value = '';
    category.value = '';
    availability.value = '';
    currentPage.value = 1;

    updateUrl();
    loadEvents();
}

// Navigate between pages.
function changePage(page) {
    if (page < 1 || page > lastPage.value) {
        return;
    }

    currentPage.value = page;

    updateUrl();
    loadEvents();

    window.scrollTo({
        top: 0,
        behavior: 'smooth',
    });
}

// Handle View Details event.
function handleSelectEvent(event) {
    selectedEvent.value = event;
    registrationEvent.value = null;
}

// Handle Register event.
function handleRegisterEvent(event) {
    if (!event.is_available) {
        return;
    }

    selectedEvent.value = event;
    registrationEvent.value = event;

    window.scrollTo({
        top: document.body.scrollHeight,
        behavior: 'smooth',
    });
}

// Handle successful registration.
function handleRegistrationSubmitted(updatedEvent) {
    // Update the event in the current list.
    const index = events.value.findIndex(
        event => event.id === updatedEvent.id
    );

    if (index !== -1) {
        events.value[index] = {
            ...events.value[index],
            registrations_count: updatedEvent.registrations_count,
            remaining: updatedEvent.remaining,
            is_available: updatedEvent.is_available,
        };
    }

    // Update the selected event.
    if (selectedEvent.value?.id === updatedEvent.id) {
        selectedEvent.value = {
            ...selectedEvent.value,
            registrations_count: updatedEvent.registrations_count,
            remaining: updatedEvent.remaining,
            is_available: updatedEvent.is_available,
        };
    }

    // Update the registration event.
    if (registrationEvent.value?.id === updatedEvent.id) {
        registrationEvent.value = {
            ...registrationEvent.value,
            registrations_count: updatedEvent.registrations_count,
            remaining: updatedEvent.remaining,
            is_available: updatedEvent.is_available,
        };
    }

    // Close the registration form.
    registrationEvent.value = null;
}

// Handle browser back and forward navigation.
function handlePopState() {
    readFiltersFromUrl();
    loadEvents();
}

// Display total event count.
const pageDescription = computed(() => {
    return `${totalEvents.value} event(s) found.`;
});

// Initialise Vue component.
onMounted(() => {
    readFiltersFromUrl();
    loadEvents();

    window.addEventListener('popstate', handlePopState);
});

// Clean up when component is destroyed.
onBeforeUnmount(() => {
    window.removeEventListener('popstate', handlePopState);

    if (activeController) {
        activeController.abort();
    }
});
</script>

<template>
    <section class="mx-auto max-w-5xl space-y-6">

        <!-- Page heading -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Campus Events Explorer
            </h1>

            <p class="mt-2 text-gray-600">
                Discover and explore campus events.
            </p>
        </div>

        <!-- FilterPanel component -->
        <FilterPanel
            :search="search"
            :category="category"
            :availability="availability"
            @update:search="search = $event"
            @update:category="category = $event"
            @update:availability="availability = $event"
            @apply="applyFilters"
            @clear="clearFilters"
        />

        <!-- Event list heading -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-xl font-semibold text-gray-900">
                Available Events
            </h2>

            <p class="text-sm text-gray-600" aria-live="polite">
                {{ pageDescription }}
            </p>
        </div>

        <!-- Loading state -->
        <div
            v-if="loading"
            class="rounded-lg bg-blue-50 p-6 text-center text-blue-800"
            role="status"
        >
            Loading events...
        </div>

        <!-- Error state -->
        <div
            v-else-if="error"
            class="rounded-lg border border-red-300 bg-red-50 p-6"
            role="alert"
        >
            <h3 class="font-semibold text-red-800">
                Unable to Load Events
            </h3>

            <p class="mt-2 text-red-700">
                {{ error }}
            </p>

            <button
                type="button"
                @click="loadEvents"
                class="mt-4 rounded-md bg-red-700 px-4 py-2 text-white hover:bg-red-800"
            >
                Retry
            </button>
        </div>

        <!-- Empty state -->
        <div
            v-else-if="events.length === 0"
            class="rounded-lg border border-gray-200 bg-white p-8 text-center"
        >
            <h3 class="text-lg font-semibold text-gray-800">
                No Events Found
            </h3>

            <p class="mt-2 text-gray-600">
                Try changing your search or filter criteria.
            </p>
        </div>

        <!-- EventCard components -->
        <div v-else class="space-y-4">
            <EventCard
                v-for="event in events"
                :key="event.id"
                :event="event"
                @select="handleSelectEvent"
                @register="handleRegisterEvent"
            />
        </div>

        <!-- Selected event information -->
        <section
            v-if="selectedEvent"
            class="rounded-lg border border-blue-200 bg-blue-50 p-4"
            aria-live="polite"
        >
            <h3 class="font-semibold text-blue-900">
                Selected Event
            </h3>

            <p class="mt-1 text-blue-800">
                {{ selectedEvent.title }}
            </p>

            <button
                type="button"
                @click="selectedEvent = null; registrationEvent = null"
                class="mt-3 text-sm font-medium text-blue-800 underline"
            >
                Close
            </button>
        </section>

        <!-- RegistrationPanel component -->
        <RegistrationPanel
            v-if="registrationEvent"
            :event="registrationEvent"
            :api-base-url="apiBaseUrl"
            :csrf-token="csrfToken"
            @submitted="handleRegistrationSubmitted"
            @cancel="registrationEvent = null"
        />

        <!-- Pagination -->
        <nav
            v-if="!loading && !error && lastPage > 1"
            class="flex items-center justify-center gap-4"
            aria-label="Event pagination"
        >
            <button
                type="button"
                :disabled="currentPage <= 1"
                @click="changePage(currentPage - 1)"
                class="rounded-md border border-gray-300 px-4 py-2 disabled:cursor-not-allowed disabled:opacity-40"
            >
                Previous
            </button>

            <span class="text-sm text-gray-700" aria-live="polite">
                Page {{ currentPage }} of {{ lastPage }}
            </span>

            <button
                type="button"
                :disabled="currentPage >= lastPage"
                @click="changePage(currentPage + 1)"
                class="rounded-md border border-gray-300 px-4 py-2 disabled:cursor-not-allowed disabled:opacity-40"
            >
                Next
            </button>
        </nav>

    </section>
</template>