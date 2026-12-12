<script setup>
import { ref } from "vue";
import { useForm } from "laravel-precognition-vue";
import { router } from "@inertiajs/vue3";
import SettingsController from "@/actions/App/Http/Controllers/SettingsController";
import UserProfile from "./UserProfile.vue";
import { pushNotiVueNotifications } from "@/composables/pushNotiVueNotifications.js";
import { usePage } from "@inertiajs/vue3";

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

const form = useForm("post", SettingsController.updateEmployerProfile.url(), {
    name: props.user.name ?? "",
    email: props.user.email ?? "",
    phone_number: props.user.phone_number ?? "",
    company_name: props.company.company_name ?? "",
    company_photo: props.profile_pic ?? "",
    company_location: props.company.company_location ?? "",
    company_website: props.company.company_website ?? "",
    company_description: props.company.company_description ?? "",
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
    form.validate("company_photo");

    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

const removePhoto = () => {
    form.company_photo = null;
    photoPreview.value = null;
    if (fileInput.value) fileInput.value.value = "";
};

const submit = () => {
    form.submit({
        preserveScroll: true,
    }).then((response) => {
        console.log(response.data);

        pushNotiVueNotifications(response.data, "precognitionResponse");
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
        class="min-h-screen bg-[#fbfaf8] text-[#1a1917] font-sans antialiased py-10 px-4 sm:px-6 lg:px-8"
    >
        <div class="max-w-3xl mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h1
                    class="text-2xl font-semibold tracking-tight text-[#1a1917]"
                >
                    Profile & Account Settings
                </h1>
                <p class="text-sm text-[#73716b] mt-1">
                    Manage your personal account credentials and organization
                    profile.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-8">
                <!-- Success Alert -->
                <div
                    v-if="form.recentlySuccessful"
                    class="p-4 rounded-lg bg-[#f0f9f4] border border-[#bbf7d0] text-sm text-[#166534] flex items-center justify-between transition-all"
                >
                    <span
                        >Your profile and settings have been saved
                        successfully.</span
                    >
                </div>

                <!-- Section 1: User Account & Credentials -->
                <UserProfile :form="form" :existing-photo-path="props.profile_pic"/>

                <!-- Section 2: Organization Details -->
                <div
                    class="bg-white border border-[#e4e2dd] rounded-xl p-6 sm:p-8 space-y-6 shadow-sm"
                >
                    <!-- Company Name -->
                    <div>
                        <label
                            for="company_name"
                            class="block text-xs font-medium text-[#1a1917] mb-1.5"
                            >Company Name</label
                        >
                        <input
                            id="company_name"
                            v-model="form.company_name"
                            @change="form.validate('company_name')"
                            type="text"
                            placeholder="Fullwing Technologies Ltd"
                            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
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
                            class="block text-xs font-medium text-[#1a1917] mb-2"
                            >Company Logo</label
                        >
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 rounded-lg border border-[#e4e2dd] bg-[#fbfaf8] flex items-center justify-center overflow-hidden flex-shrink-0"
                            >
                                <img
                                    v-if="photoPreview"
                                    :src="photoPreview"
                                    alt="Company Logo Preview"
                                    class="w-full h-full object-cover"
                                />
                                <svg
                                    v-else
                                    class="w-6 h-6 text-[#a09e99]"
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
                                    class="px-3.5 py-1.5 text-xs font-medium bg-white border border-[#e4e2dd] rounded-md text-[#1a1917] hover:bg-[#fbfaf8] transition-colors focus:outline-none focus:ring-1 focus:ring-[#1a1917]"
                                >
                                    Change Logo
                                </button>
                                <button
                                    v-if="photoPreview"
                                    type="button"
                                    @click="removePhoto"
                                    class="px-3 py-1.5 text-xs font-medium text-[#73716b] hover:text-red-600 transition-colors"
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
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Location -->
                        <div>
                            <label
                                for="company_location"
                                class="block text-xs font-medium text-[#1a1917] mb-1.5"
                                >Location</label
                            >
                            <input
                                id="company_location"
                                v-model="form.company_location"
                                @change="form.validate('company_location')"
                                type="text"
                                placeholder="Lagos, Nigeria · Remote Friendly"
                                class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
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
                                class="block text-xs font-medium text-[#1a1917] mb-1.5"
                                >Website</label
                            >
                            <input
                                id="company_website"
                                v-model="form.company_website"
                                @change="form.validate('company_website')"
                                type="url"
                                placeholder="https://fullwing.cloud"
                                class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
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
                            class="block text-xs font-medium text-[#1a1917] mb-1.5"
                            >Description</label
                        >
                        <textarea
                            id="company_description"
                            v-model="form.company_description"
                            @change="form.validate('company_description')"
                            rows="4"
                            placeholder="Tell candidates about your company mission and culture..."
                            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1 resize-y"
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
                        class="px-5 py-2.5 text-sm font-medium text-[#73716b] hover:text-[#1a1917] rounded-lg transition-colors focus:outline-none disabled:opacity-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-medium text-white bg-[#1a1917] hover:bg-[#2d2c28] rounded-lg transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1a1917] disabled:opacity-60"
                    >
                        <svg
                            v-if="form.processing"
                            class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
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
                                ? "Saving Changes..."
                                : "Save Changes"
                        }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
