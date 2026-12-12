<script setup>
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue';
import { router } from '@inertiajs/vue3';
import SettingsController from '@/actions/App/Http/Controllers/SettingsController';
import UserProfile from './UserProfile.vue';
import { pushNotiVueNotifications } from '@/composables/pushNotiVueNotifications.js';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    user: {
        type: Object,
    },
    company: {
        type: Object,
    },
    profile_pic: {
        type: String,
    },
});

const form = useForm('post', SettingsController.updateEmployerProfile.url(), {
    name: props.user.name ?? '',
    email: props.user.email ?? '',
    phone_number: props.user.phone_number ?? '',
    company_name: props.company.company_name ?? '',
    company_photo: props.profile_pic ?? '',
    company_location: props.company.company_location ?? '',
    company_website: props.company.company_website ?? '',
    company_description: props.company.company_description ?? '',
});

// Image preview state
const photoPreview = ref(props.company.company_photo_url);
const fileInput = ref(null);

const triggerFileInput = () => {
    fileInput.value?.click();
};

const handlePhotoChange = (event) => {
    const file = event.target.files[0];
    if (!file) return;

    form.company_photo = file;
    form.validate('company_photo');

    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

const removePhoto = () => {
    form.company_photo = null;
    photoPreview.value = null;
    if (fileInput.value) fileInput.value.value = '';
};

const submit = () => {
    form.submit({
        preserveScroll: true,
    }).then((response) => {
        console.log(response.data);

        pushNotiVueNotifications(response.data, 'precognitionResponse');
    });
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
    photoPreview.value = props.company.company_photo_url;
};
console.log(props.profile_pic);
</script>

<template>
    <div
        class="min-h-screen bg-[#fbfaf8] px-4 py-10 font-sans text-[#1a1917] antialiased sm:px-6 lg:px-8"
    >
        <div class="mx-auto max-w-3xl">
            <!-- Page Header -->
            <div class="mb-8">
                <h1
                    class="text-2xl font-semibold tracking-tight text-[#1a1917]"
                >
                    Profile & Account Settings
                </h1>
                <p class="mt-1 text-sm text-[#73716b]">
                    Manage your personal account credentials and organization
                    profile.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-8">
                <!-- Success Alert -->
                <div
                    v-if="form.recentlySuccessful"
                    class="flex items-center justify-between rounded-lg border border-[#bbf7d0] bg-[#f0f9f4] p-4 text-sm text-[#166534] transition-all"
                >
                    <span
                        >Your profile and settings have been saved
                        successfully.</span
                    >
                </div>

                <!-- Section 1: User Account & Credentials -->
                <UserProfile
                    :form="form"
                    :existing-photo-path="props.profile_pic"
                />

                <!-- Section 2: Organization Details -->
                <div
                    class="space-y-6 rounded-xl border border-[#e4e2dd] bg-white p-6 shadow-sm sm:p-8"
                >
                    <!-- Company Name -->
                    <div>
                        <label
                            for="company_name"
                            class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                            >Company Name</label
                        >
                        <input
                            id="company_name"
                            v-model="form.company_name"
                            @change="form.validate('company_name')"
                            type="text"
                            placeholder="Fullwing Technologies Ltd"
                            class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                            :class="
                                form.invalid('company_name')
                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
                                    : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'
                            "
                        />
                        <p
                            v-if="form.invalid('company_name')"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.company_name }}
                        </p>
                    </div>

                    <!-- Company Logo -->
                    <div>
                        <label
                            class="mb-2 block text-xs font-medium text-[#1a1917]"
                            >Company Logo</label
                        >
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-14 w-14 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#e4e2dd] bg-[#fbfaf8]"
                            >
                                <img
                                    v-if="photoPreview"
                                    :src="photoPreview"
                                    alt="Company Logo Preview"
                                    class="h-full w-full object-cover"
                                />
                                <svg
                                    v-else
                                    class="h-6 w-6 text-[#a09e99]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                    />
                                </svg>
                            </div>

                            <input
                                ref="fileInput"
                                type="file"
                                accept="image/png,image/jpeg,image/webp,image/svg+xml"
                                class="hidden"
                                @change="handlePhotoChange"
                            />

                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="triggerFileInput"
                                    class="rounded-md border border-[#e4e2dd] bg-white px-3.5 py-1.5 text-xs font-medium text-[#1a1917] transition-colors hover:bg-[#fbfaf8] focus:ring-1 focus:ring-[#1a1917] focus:outline-none"
                                >
                                    Change Logo
                                </button>
                                <button
                                    v-if="photoPreview"
                                    type="button"
                                    @click="removePhoto"
                                    class="px-3 py-1.5 text-xs font-medium text-[#73716b] transition-colors hover:text-red-600"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>
                        <p
                            v-if="form.invalid('company_photo')"
                            class="mt-1.5 text-xs text-red-600"
                        >
                            {{ form.errors.company_photo }}
                        </p>
                    </div>

                    <!-- Location & Website Grid -->
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <!-- Location -->
                        <div>
                            <label
                                for="company_location"
                                class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                                >Location</label
                            >
                            <input
                                id="company_location"
                                v-model="form.company_location"
                                @change="form.validate('company_location')"
                                type="text"
                                placeholder="Lagos, Nigeria · Remote Friendly"
                                class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                                :class="
                                    form.invalid('company_location')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'
                                "
                            />
                            <p
                                v-if="form.invalid('company_location')"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.company_location }}
                            </p>
                        </div>

                        <!-- Website -->
                        <div>
                            <label
                                for="company_website"
                                class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                                >Website</label
                            >
                            <input
                                id="company_website"
                                v-model="form.company_website"
                                @change="form.validate('company_website')"
                                type="url"
                                placeholder="https://fullwing.cloud"
                                class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                                :class="
                                    form.invalid('company_website')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'
                                "
                            />
                            <p
                                v-if="form.invalid('company_website')"
                                class="mt-1 text-xs text-red-600"
                            >
                                {{ form.errors.company_website }}
                            </p>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label
                            for="company_description"
                            class="mb-1.5 block text-xs font-medium text-[#1a1917]"
                            >Description</label
                        >
                        <textarea
                            id="company_description"
                            v-model="form.company_description"
                            @change="form.validate('company_description')"
                            rows="4"
                            placeholder="Tell candidates about your company mission and culture..."
                            class="w-full resize-y rounded-lg border bg-white px-3.5 py-2.5 text-sm transition-colors focus:ring-1 focus:outline-none"
                            :class="
                                form.invalid('company_description')
                                    ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
                                    : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'
                            "
                        ></textarea>
                        <p
                            v-if="form.invalid('company_description')"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.company_description }}
                        </p>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button
                        type="button"
                        @click="resetForm"
                        :disabled="form.processing"
                        class="rounded-lg px-5 py-2.5 text-sm font-medium text-[#73716b] transition-colors hover:text-[#1a1917] focus:outline-none disabled:opacity-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center rounded-lg bg-[#1a1917] px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[#2d2c28] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none disabled:opacity-60"
                    >
                        <svg
                            v-if="form.processing"
                            class="mr-2 -ml-1 h-4 w-4 animate-spin text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>
                        <span>{{
                            form.processing
                                ? 'Saving Changes...'
                                : 'Save Changes'
                        }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
