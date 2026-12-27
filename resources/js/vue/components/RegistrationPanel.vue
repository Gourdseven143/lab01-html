<script setup>
import { reactive, ref, computed } from 'vue';
import { submitRegistration } from '../services/events-api.js';

const props = defineProps({
    event: {
        type: Object,
        required: true,
    },
    apiBaseUrl: {
        type: String,
        required: true,
    },
    csrfToken: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['submitted', 'cancel']);

const form = reactive({
    name: '',
    email: '',
    attendance_mode: 'physical',
    terms: false,
});

const errors = ref({});
const submitting = ref(false);
const successMessage = ref('');
const generalError = ref('');

const errorSummary = computed(() => {
    return Object.values(errors.value).flat();
});

async function handleSubmit() {
    errors.value = {};
    generalError.value = '';
    successMessage.value = '';

    // Basic client-side validation hints.
    const clientErrors = {};

    if (!form.name.trim()) {
        clientErrors.name = ['Please enter your full name.'];
    } else if (form.name.length > 100) {
        clientErrors.name = ['Name must not exceed 100 characters.'];
    }

    if (!form.email.trim()) {
        clientErrors.email = ['Please enter your email address.'];
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
        clientErrors.email = ['Please enter a valid email address.'];
    } else if (form.email.length > 255) {
        clientErrors.email = ['Email must not exceed 255 characters.'];
    }

    if (!['physical', 'online'].includes(form.attendance_mode)) {
        clientErrors.attendance_mode = ['Please select a valid attendance mode.'];
    }

    if (!form.terms) {
        clientErrors.terms = ['You must accept the terms and conditions.'];
    }

    if (Object.keys(clientErrors).length > 0) {
        errors.value = clientErrors;
        return;
    }

    submitting.value = true;

    try {
        const result = await submitRegistration({
            apiBaseUrl: props.apiBaseUrl,
            csrfToken: props.csrfToken,
            formData: {
                event_id: props.event.id,
                name: form.name.trim(),
                email: form.email.trim(),
                attendance_mode: form.attendance_mode,
                terms: form.terms,
            },
        });

        successMessage.value = result.message;

        emit('submitted', result.event);

        form.name = '';
        form.email = '';
        form.attendance_mode = 'physical';
        form.terms = false;
    } catch (error) {
        if (error.status === 422 && error.payload?.errors) {
            errors.value = error.payload.errors;
        } else {
            generalError.value =
                error.message || 'Unable to submit registration.';
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <section
        class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm"
        aria-labelledby="registration-heading"
    >
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2
                    id="registration-heading"
                    class="text-xl font-bold text-gray-900"
                >
                    Register for Event
                </h2>

                <p class="mt-1 text-gray-600">
                    {{ event.title }}
                </p>
            </div>

            <button
                type="button"
                @click="emit('cancel')"
                class="text-sm text-gray-600 underline"
            >
                Close
            </button>
        </div>

        <div
            v-if="successMessage"
            class="mt-4 rounded-md bg-green-50 p-4 text-green-800"
            role="status"
        >
            {{ successMessage }}
        </div>

        <div
            v-if="errorSummary.length > 0"
            class="mt-4 rounded-md border border-red-300 bg-red-50 p-4"
            role="alert"
            aria-labelledby="error-summary-heading"
        >
            <h3 id="error-summary-heading" class="font-semibold text-red-800">
                Please correct the following errors:
            </h3>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-700">
                <li v-for="(message, index) in errorSummary" :key="index">
                    {{ message }}
                </li>
            </ul>
        </div>

        <div
            v-if="generalError"
            class="mt-4 rounded-md bg-red-50 p-4 text-red-800"
            role="alert"
        >
            {{ generalError }}
        </div>

        <form class="mt-5 space-y-4" @submit.prevent="handleSubmit">
            <div>
                <label for="registration-name" class="mb-1 block font-medium">
                    Full Name
                </label>

                <input
                    id="registration-name"
                    v-model="form.name"
                    type="text"
                    maxlength="100"
                    autocomplete="name"
                    required
                    :aria-invalid="Boolean(errors.name)"
                    aria-describedby="registration-name-error"
                    class="w-full rounded-md border border-gray-300 p-3"
                />

                <p
                    v-if="errors.name"
                    id="registration-name-error"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.name[0] }}
                </p>
            </div>

            <div>
                <label for="registration-email" class="mb-1 block font-medium">
                    Email Address
                </label>

                <input
                    id="registration-email"
                    v-model="form.email"
                    type="email"
                    maxlength="255"
                    autocomplete="email"
                    required
                    :aria-invalid="Boolean(errors.email)"
                    aria-describedby="registration-email-error"
                    class="w-full rounded-md border border-gray-300 p-3"
                />

                <p
                    v-if="errors.email"
                    id="registration-email-error"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.email[0] }}
                </p>
            </div>

            <fieldset>
                <legend class="mb-2 font-medium">
                    Attendance Mode
                </legend>

                <div class="flex flex-wrap gap-5">
                    <label class="flex items-center gap-2">
                        <input
                            v-model="form.attendance_mode"
                            type="radio"
                            value="physical"
                        />
                        Physical
                    </label>

                    <label class="flex items-center gap-2">
                        <input
                            v-model="form.attendance_mode"
                            type="radio"
                            value="online"
                        />
                        Online
                    </label>
                </div>

                <p
                    v-if="errors.attendance_mode"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.attendance_mode[0] }}
                </p>
            </fieldset>

            <div>
                <label class="flex items-start gap-2">
                    <input
                        v-model="form.terms"
                        type="checkbox"
                        required
                        class="mt-1"
                    />

                    <span class="text-sm text-gray-700">
                        I accept the terms and conditions.
                    </span>
                </label>

                <p
                    v-if="errors.terms"
                    class="mt-1 text-sm text-red-600"
                >
                    {{ errors.terms[0] }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="submitting || !event.is_available"
                class="w-full rounded-md bg-blue-700 px-5 py-3 font-medium text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
            >
                {{ submitting ? 'Submitting...' : 'Submit Registration' }}
            </button>
        </form>
    </section>
</template>