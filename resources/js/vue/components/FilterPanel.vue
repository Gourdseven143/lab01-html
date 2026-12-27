<script setup>
defineProps({
    search: {
        type: String,
        default: '',
    },
    category: {
        type: String,
        default: '',
    },
    availability: {
        type: String,
        default: '',
    },
});

const emit = defineEmits([
    'update:search',
    'update:category',
    'update:availability',
    'apply',
    'clear',
]);
</script>

<template>
    <section
        class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm"
        aria-labelledby="filter-heading"
    >
        <h2 id="filter-heading" class="mb-4 text-xl font-semibold">
            Search and Filter Events
        </h2>

        <form
            class="grid grid-cols-1 gap-4 md:grid-cols-2"
            @submit.prevent="emit('apply')"
        >
            <div class="md:col-span-2">
                <label
                    for="event-search"
                    class="mb-1 block font-medium text-gray-700"
                >
                    Search by title or venue
                </label>

                <input
                    id="event-search"
                    type="search"
                    :value="search"
                    @input="emit('update:search', $event.target.value)"
                    placeholder="Enter event name or venue..."
                    class="w-full rounded-md border border-gray-300 p-3"
                />
            </div>

            <div>
                <label
                    for="event-category"
                    class="mb-1 block font-medium text-gray-700"
                >
                    Category
                </label>

                <select
                    id="event-category"
                    :value="category"
                    @change="emit('update:category', $event.target.value)"
                    class="w-full rounded-md border border-gray-300 p-3"
                >
                    <option value="">All Categories</option>
                    <option value="Academic">Academic</option>
                    <option value="Workshop">Workshop</option>
                    <option value="Sports">Sports</option>
                    <option value="Social">Social</option>
                    <option value="Cultural">Cultural</option>
                </select>
            </div>

            <div>
                <label
                    for="event-availability"
                    class="mb-1 block font-medium text-gray-700"
                >
                    Availability
                </label>

                <select
                    id="event-availability"
                    :value="availability"
                    @change="emit('update:availability', $event.target.value)"
                    class="w-full rounded-md border border-gray-300 p-3"
                >
                    <option value="">All Events</option>
                    <option value="available">Available</option>
                    <option value="full">Fully Booked</option>
                </select>
            </div>

            <div class="flex flex-wrap gap-3 md:col-span-2">
                <button
                    type="submit"
                    class="rounded-md bg-blue-700 px-5 py-2 text-white hover:bg-blue-800"
                >
                    Search
                </button>

                <button
                    type="button"
                    @click="emit('clear')"
                    class="rounded-md border border-gray-300 px-5 py-2 text-gray-700 hover:bg-gray-100"
                >
                    Clear Filters
                </button>
            </div>
        </form>
    </section>
</template>