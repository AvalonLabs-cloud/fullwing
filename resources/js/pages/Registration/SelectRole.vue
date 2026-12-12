<template>
    <Notification />
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#fbfaf8] p-4 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased selection:bg-neutral-900 selection:text-white sm:p-6"
    >
        <!-- Main Card Container -->
        <main
            class="w-full max-w-[560px] animate-slide-up rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-xl shadow-stone-200/50 sm:p-10"
        >
            <!-- Brand & Headline -->
            <header class="mb-8">
                <div class="mb-5 flex items-center gap-2.5">
                    <!-- Minimal Brand Icon -->
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-neutral-900 text-white"
                    >
                        <svg
                            class="h-4 w-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                            />
                        </svg>
                    </div>
                    <span
                        class="text-xl font-bold tracking-tight text-neutral-900"
                        >Fullwing</span
                    >
                </div>
                <h1
                    class="text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl"
                >
                    Choose your role
                </h1>
            </header>
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div
                    role="radio"
                    :aria-checked="selectedRole === 'job_seeker'"
                    tabindex="0"
                    @click="setRole('job_seeker')"
                    @keydown.space.prevent="setRole('job_seeker')"
                    @keydown.enter.prevent="selectedRole = 'job_seeker'"
                    :class="[
                        'group relative flex cursor-pointer items-start gap-4 rounded-xl border p-5 transition-all duration-150 select-none',
                        selectedRole === 'job_seeker'
                            ? 'border-neutral-900 bg-neutral-50/60 ring-1 ring-neutral-900'
                            : 'border-[#e4e2dd] bg-white hover:border-neutral-400',
                    ]"
                >
                    <div
                        :class="[
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg transition-colors',
                            selectedRole === 'job_seeker'
                                ? 'bg-neutral-900 text-white'
                                : 'bg-neutral-100 text-neutral-700 group-hover:bg-neutral-200',
                        ]"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                            />
                        </svg>
                    </div>
                    <div class="flex-1 pr-6">
                        <h2 class="text-base font-semibold text-neutral-900">
                            Job Seeker
                        </h2>
                        <p
                            class="mt-1 text-sm leading-relaxed font-normal text-[#6b6963]"
                        >
                            Looking for career opportunities, tailored role
                            recommendations, and direct hiring access.
                        </p>
                    </div>

                    <!-- Radio Indicator -->
                    <div class="absolute top-5 right-5">
                        <div
                            :class="[
                                'flex h-5 w-5 items-center justify-center rounded-full border transition-colors',
                                selectedRole === 'job_seeker'
                                    ? 'border-neutral-900 bg-neutral-900'
                                    : 'border-neutral-300 bg-white group-hover:border-neutral-400',
                            ]"
                        >
                            <div
                                v-if="selectedRole === 'job_seeker'"
                                class="h-2 w-2 rounded-full bg-white"
                            ></div>
                        </div>
                    </div>
                </div>

                <div
                    role="radio"
                    :aria-checked="selectedRole === 'employer'"
                    tabindex="0"
                    @click="setRole('employer')"
                    @keydown.space.prevent="setRole('employer')"
                    @keydown.enter.prevent="selectedRole = 'employer'"
                    :class="[
                        'group relative flex cursor-pointer items-start gap-4 rounded-xl border p-5 transition-all duration-150 select-none',
                        selectedRole === 'employer'
                            ? 'border-neutral-900 bg-neutral-50/60 ring-1 ring-neutral-900'
                            : 'border-[#e4e2dd] bg-white hover:border-neutral-400',
                    ]"
                >
                    <div
                        :class="[
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg transition-colors',
                            selectedRole === 'employer'
                                ? 'bg-neutral-900 text-white'
                                : 'bg-neutral-100 text-neutral-700 group-hover:bg-neutral-200',
                        ]"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                            />
                        </svg>
                    </div>

                    <!-- Role Content -->
                    <div class="flex-1 pr-6">
                        <h2 class="text-base font-semibold text-neutral-900">
                            Employer
                        </h2>
                        <p
                            class="mt-1 text-sm leading-relaxed font-normal text-[#6b6963]"
                        >
                            Hiring top talent, posting open positions, and
                            managing qualified candidate pipelines.
                        </p>
                    </div>

                    <div class="absolute top-5 right-5">
                        <div
                            :class="[
                                'flex h-5 w-5 items-center justify-center rounded-full border transition-colors',
                                selectedRole === 'employer'
                                    ? 'border-neutral-900 bg-neutral-900'
                                    : 'border-neutral-300 bg-white group-hover:border-neutral-400',
                            ]"
                        >
                            <div
                                v-if="selectedRole === 'employer'"
                                class="h-2 w-2 rounded-full bg-white"
                            ></div>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button
                        type="submit"
                        :disabled="!selectedRole || isSubmitting"
                        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-neutral-900 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50 sm:text-base"
                    >
                        <span>Continue</span>
                        <svg
                            v-if="isSubmitting"
                            class="h-4 w-4 animate-spin text-white"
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
                        <svg
                            v-else
                            class="h-4 w-4 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"
                            />
                        </svg>
                    </button>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';

import { router } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import Notification from '@/components/Notification.vue';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';

const selectedRole = ref('job_seeker');
const isSubmitting = ref(false);
const form = useForm('post', RegistrationController.chooseRole.url(), {
    role: selectedRole.value,
});

const pushNotificationErrorsComposable = pushNotificationErrors();

watch(selectedRole, (newValue) => {
    form.role = newValue;
});

const handleSubmit = async () => {
    try {
        console.log('submited role', form.role);
        const validationResult = form.validate('role');
        if (validationResult.errors.role !== undefined) {
            pushNotificationErrorsComposable.push({
                message: 'Something went wrong please try again.',
            });
        }
        form.submit({
            onSuccess(page) {
                console.log('Page props:', page);
                switch (page.data?.redirect) {
                    case 'job-seeker-registration':
                        router.get(
                            RegistrationController.jobSeekerRegistration.url(),
                        );
                        break;

                    case 'employer-registration':
                        router.get(
                            RegistrationController.employerProfileRegistration.url(),
                        );
                        break;

                    default:
                        break;
                }
            },
        });
    } catch (error) {
        pushNotificationErrorsComposable.push({
            message: 'Something went wrong please try again.',
        });
    }
};

const setRole = (role: string) => {
    selectedRole.value = role;
};
</script>

<style scoped>
@keyframes slideUp {
    0% {
        opacity: 0;
        transform: translateY(24px);
    }

    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slideUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@media (prefers-reduced-motion: reduce) {
    .animate-slide-up {
        animation: none;
        opacity: 1;
        transform: none;
    }
}
</style>
