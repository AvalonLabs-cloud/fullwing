<template>
    <Notification />
    <div
        class="min-h-screen bg-[#fbfaf8] font-['Open_Sans',sans-serif] text-[#1a1917] flex flex-col justify-center items-center p-4 sm:p-6 antialiased selection:bg-neutral-900 selection:text-white">
        <!-- Main Card Container -->
        <main
            class="w-full max-w-[560px] bg-white border border-[#e4e2dd] rounded-2xl shadow-xl shadow-stone-200/50 p-6 sm:p-10 animate-slide-up">
            <!-- Brand & Headline -->
            <header class="mb-8">
                <div class="flex items-center gap-2.5 mb-5">
                    <!-- Minimal Brand Icon -->
                    <div class="w-8 h-8 rounded-lg bg-neutral-900 flex items-center justify-center text-white shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-neutral-900">Fullwing</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-neutral-900">
                    Choose your role
                </h1>
            </header>
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div role="radio" :aria-checked="selectedRole === 'job_seeker'" tabindex="0"
                    @click="setRole('job_seeker')" @keydown.space.prevent="setRole('job_seeker')"
                    @keydown.enter.prevent="selectedRole = 'job_seeker'" :class="[
                        'group relative p-5 rounded-xl border transition-all duration-150 cursor-pointer flex items-start gap-4 select-none',
                        selectedRole === 'job_seeker'
                            ? 'border-neutral-900 bg-neutral-50/60 ring-1 ring-neutral-900'
                            : 'border-[#e4e2dd] hover:border-neutral-400 bg-white',
                    ]">
                    <div :class="[
                        'w-10 h-10 rounded-lg flex items-center justify-center shrink-0 transition-colors',
                        selectedRole === 'job_seeker'
                            ? 'bg-neutral-900 text-white'
                            : 'bg-neutral-100 text-neutral-700 group-hover:bg-neutral-200',
                    ]">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="flex-1 pr-6">
                        <h2 class="text-base font-semibold text-neutral-900">
                            Job Seeker
                        </h2>
                        <p class="text-sm text-[#6b6963] mt-1 font-normal leading-relaxed">
                            Looking for career opportunities, tailored role
                            recommendations, and direct hiring access.
                        </p>
                    </div>

                    <!-- Radio Indicator -->
                    <div class="absolute right-5 top-5">
                        <div :class="[
                            'w-5 h-5 rounded-full border flex items-center justify-center transition-colors',
                            selectedRole === 'job_seeker'
                                ? 'border-neutral-900 bg-neutral-900'
                                : 'border-neutral-300 bg-white group-hover:border-neutral-400',
                        ]">
                            <div v-if="selectedRole === 'job_seeker'" class="w-2 h-2 rounded-full bg-white"></div>
                        </div>
                    </div>
                </div>

                <div role="radio" :aria-checked="selectedRole === 'employer'" tabindex="0"
                    @click="setRole('employer')" @keydown.space.prevent="setRole('employer')"
                    @keydown.enter.prevent="selectedRole = 'employer'" :class="[
                        'group relative p-5 rounded-xl border transition-all duration-150 cursor-pointer flex items-start gap-4 select-none',
                        selectedRole === 'employer'
                            ? 'border-neutral-900 bg-neutral-50/60 ring-1 ring-neutral-900'
                            : 'border-[#e4e2dd] hover:border-neutral-400 bg-white',
                    ]">

                    <div :class="[
                        'w-10 h-10 rounded-lg flex items-center justify-center shrink-0 transition-colors',
                        selectedRole === 'employer'
                            ? 'bg-neutral-900 text-white'
                            : 'bg-neutral-100 text-neutral-700 group-hover:bg-neutral-200',
                    ]">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>

                    <!-- Role Content -->
                    <div class="flex-1 pr-6">
                        <h2 class="text-base font-semibold text-neutral-900">
                            Employer
                        </h2>
                        <p class="text-sm text-[#6b6963] mt-1 font-normal leading-relaxed">
                            Hiring top talent, posting open positions, and
                            managing qualified candidate pipelines.
                        </p>
                    </div>


                    <div class="absolute right-5 top-5">
                        <div :class="[
                            'w-5 h-5 rounded-full border flex items-center justify-center transition-colors',
                            selectedRole === 'employer'
                                ? 'border-neutral-900 bg-neutral-900'
                                : 'border-neutral-300 bg-white group-hover:border-neutral-400',
                        ]">
                            <div v-if="selectedRole === 'employer'" class="w-2 h-2 rounded-full bg-white"></div>
                        </div>
                    </div>
                </div>


                <div class="pt-4">
                    <button type="submit" :disabled="!selectedRole || isSubmitting"
                        class="w-full h-12 text-sm sm:text-base font-semibold rounded-xl bg-neutral-900 hover:bg-black text-white transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        <span>Continue</span>
                        <svg v-if="isSubmitting" class="animate-spin h-4 w-4 text-white" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <svg v-else class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup lang="ts">
import { ref , watch } from "vue";

import { router } from "@inertiajs/vue3";
import { useForm } from "laravel-precognition-vue";
import RegistrationController from "@/actions/App/Http/Controllers/RegistrationController";
import Notification from "@/components/Notification.vue";
import { pushNotificationErrors } from "@/composables/pushNotiVueNotifications";

const selectedRole = ref("job_seeker");
const isSubmitting = ref(false);
const form = useForm("post", RegistrationController.chooseRole.url(), {
    role: selectedRole.value,
});

const pushNotificationErrorsComposable = pushNotificationErrors();

watch(selectedRole, (newValue) => {
    form.role = newValue
})

const handleSubmit = async () => {
    try {
        console.log('submited role', form.role);
        const validationResult = form.validate("role");
        if (validationResult.errors.role !== undefined) {
            pushNotificationErrorsComposable.push({
                message: "Something went wrong please try again.",
            });
        }
        form.submit({
            onSuccess(page) {
                console.log("Page props:", page);
                switch (page.data?.redirect) {
                    case "job-seeker-registration":
                        router.get(
                            RegistrationController.jobSeekerRegistration.url(),
                        );
                        break;

                    case "employer-registration":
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
            message: "Something went wrong please try again.",
        });
    }
};

const setRole = (role: string) => {
    selectedRole.value = role
}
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
