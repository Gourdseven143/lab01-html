<script setup>
import { computed } from 'vue';

const props = defineProps({
    event: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['select', 'register']);

const formattedDate = computed(() => {
    if (!props.event.starts_at) {
        return 'Date not available';
    }

    const date = new Date(props.event.starts_at);

    if (Number.isNaN(date.getTime())) {
        return 'Date not available';
    }

    return new Intl.DateTimeFormat('en-MY', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(date);
});
</script>

<template>
    <article class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="text-xl font-semibold text-gray-900">
                    {{ event.title }}
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    {{ event.category }} · {{ event.status }}
                </p>
            </div>

            <span
                :class="event.is_available
                    ? 'bg-green-100 text-green-800'
                    : 'bg-red-100 text-red-800'"
                class="rounded-full px-3 py-1 text-sm font-medium"
            >
                {{ event.is_available ? 'Available' : 'Fully Booked' }}
            </span>
        </div>

        <p class="mt-3 text-gray-700">
            {{ event.description || 'No description provided.' }}
        </p>

        <div class="mt-4 grid grid-cols-1 gap-2 text-sm text-gray-600 md:grid-cols-2">
            <p>
                <strong>Date:</strong> {{ formattedDate }}
            </p>

            <p>
                <strong>Venue:</strong> {{ event.venue }}
            </p>

            <p>
                <strong>Capacity:</strong> {{ event.capacity }}
            </p>

            <p>
                <strong>Registered:</strong> {{ event.registrations_count }}
            </p>

            <p>
                <strong>Remaining:</strong> {{ event.remaining }}
            </p>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <button
                type="button"
                @click="emit('select', event)"
                class="rounded-md border border-blue-700 px-4 py-2 text-blue-700 hover:bg-blue-50"
            >
                View Details
            </button>

            <button
                type="button"
                :disabled="!event.is_available"
                @click="emit('register', event)"
                class="rounded-md bg-blue-700 px-4 py-2 text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-40"
            >
                Register
            </button>
        </div>
    </article>
</template>