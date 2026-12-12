<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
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
                        Manage your personal account credentials and
                        professional profile.
                    </p>
                </div>

                <UserProfile
                    :form="form"
                    :job-categories="props.jobCategories"
                    :existing-photo-path="props.user.photo_path"
                />

                <!-- Action Footer -->
                <div class="flex items-center justify-end gap-3 pt-6">
                    <button
                        @click="saveChanges"
                        :disabled="form.processing || !canSave"
                        class="inline-flex items-center justify-center rounded-lg bg-[#1a1917] px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-all hover:bg-[#2d2c28] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-30"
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
            </div>
        </div>
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import UserProfile from '@/components/UserProfile.vue';
import { computed } from 'vue';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import { useForm } from 'laravel-precognition-vue';
import SettingsController from '@/actions/App/Http/Controllers/SettingsController';
import { pushNotiVueNotifications } from '@/composables/pushNotiVueNotifications';

const props = defineProps<{
    user: Record<string, any>;
    type: string;
    jobCategories: string[];
    jobSeekerProfile: Record<string, any>;
}>();

const initialSkills = Array.isArray(props.jobSeekerProfile.skills)
    ? [...props.jobSeekerProfile.skills]
    : [];

const form = useForm('post', SettingsController.updateJobSeekerProfile.url(), {
    photo: null as File | null,
    name: props.user.name ?? '',
    email: props.user.email ?? '',
    phone_number: props.user.phone_number ?? '',
    location: props.jobSeekerProfile.location ?? '',
    industry: props.jobSeekerProfile.industry ?? '',
    portfolio_url: props.jobSeekerProfile.portfolio_url ?? '',
    skills: [...initialSkills],
    bio: props.jobSeekerProfile.bio ?? '',
    work_experience: props.jobSeekerProfile.work_experience ?? '',
});

const initialState = {
    name: form.name,
    email: form.email,
    phone_number: form.phone_number,
    location: form.location,
    industry: form.industry,
    portfolio_url: form.portfolio_url,
    skills: JSON.stringify(initialSkills),
    bio: form.bio,
    work_experience: form.work_experience,
};

const canSave = computed(() => {
    // Ensure required fields are not empty
    const requiredFieldsFilled = [
        form.name,
        form.email,
        form.phone_number,
        form.industry,
    ].every((val) => String(val ?? '').trim() !== '');

    // Check if any field, array, or file upload has changed from initial state
    const hasChanged =
        form.photo !== null ||
        form.name !== initialState.name ||
        form.email !== initialState.email ||
        form.phone_number !== initialState.phone_number ||
        form.location !== initialState.location ||
        form.industry !== initialState.industry ||
        form.portfolio_url !== initialState.portfolio_url ||
        JSON.stringify(form.skills) !== initialState.skills ||
        form.bio !== initialState.bio ||
        form.work_experience !== initialState.work_experience;

    return requiredFieldsFilled && hasChanged;
});

const saveChanges = () => {
    form.submit({
        onSuccess: () => {
            // Update baseline state after a successful save so the button disables again
            initialState.name = form.name;
            initialState.email = form.email;
            initialState.phone_number = form.phone_number;
            initialState.location = form.location;
            initialState.industry = form.industry;
            initialState.portfolio_url = form.portfolio_url;
            initialState.skills = JSON.stringify(form.skills);
            initialState.bio = form.bio;
            initialState.work_experience = form.work_experience;
            form.photo = null;
        },
    }).then((response: any) => {
        console.log(response.data);
        pushNotiVueNotifications(response.data, 'success');
    });
};
</script>
