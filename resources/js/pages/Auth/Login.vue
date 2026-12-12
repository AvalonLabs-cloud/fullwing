<template>
    <Notification />
    <div
        class="min-h-screen bg-[#fbfaf8] font-['Open_Sans',sans-serif] text-[#1a1917] flex flex-col justify-center items-center p-4 sm:p-6 antialiased selection:bg-neutral-900 selection:text-white">
        <main
            class="w-full max-w-[520px] bg-white border border-[#e4e2dd] rounded-2xl shadow-xl shadow-stone-200/50 p-6 sm:p-10 animate-slide-up">
            <!-- Header -->
            <header class="mb-8">
                <BrandLogo />
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-neutral-900">
                    Login
                </h1>
            </header>

            <!-- Registration Form -->
            <form @submit.prevent="handleSubmit" novalidate class="space-y-5">
                <!-- Email Address Field -->
                <EmailField :form="form" />

                <PasswordField :form="form" />

                <button type="submit" :disabled="form.hasErrors ||
                    !loginStore.isFormValid(loginStore.form)
                    " :class="[
                        'w-full h-12 mt-2 text-sm sm:text-base font-semibold rounded-xl transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm',
                        isSuccess
                            ? 'bg-emerald-600 text-white cursor-default'
                            : 'bg-neutral-900 hover:bg-black text-white disabled:opacity-80 disabled:cursor-not-allowed',
                    ]">
                    <svg v-if="isSuccess">Account Created!</svg>
                    <span v-if="!form.processing">Login</span>

                    <svg v-else class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </button>

                <ContinueWithGoogle />
            </form>

            <!-- Footer Switcher -->
            <p class="text-center text-sm text-[#6b6963] mt-8">
                Don't have an account?
                <button type="button" @click="navigateToRegister"
                    class="text-neutral-900 font-semibold hover:underline underline-offset-4 ml-1 focus:outline-none">
                    Register
                </button>
            </p>
        </main>
    </div>
</template>

<script lang="ts" setup>
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import { useForm } from "laravel-precognition-vue";
import { watch } from "vue";
import BrandLogo from "@/components/BrandLogo.vue";
import ContinueWithGoogle from "@/components/ContinueWithGoogle.vue";
import EmailField from "@/components/EmailField.vue";
import PasswordField from "@/components/PasswordField.vue";
import LoginController from "@/actions/App/Http/Controllers/LoginController";
import RegistrationController from "@/actions/App/Http/Controllers/RegistrationController";
import { useLoginStore } from "@/stores/login";
import Notification from "@/components/Notification.vue";
import { pushNotificationErrors } from "@/composables/pushNotiVueNotifications";
import { computed } from "vue";

const emit = defineEmits(["submit", "googleAuth", "navigateLogin"]);

const loginStore = useLoginStore();
const pushNotificationErrorsComposable = pushNotificationErrors();

defineProps({
    countryCodes: {
        type: Object as () => Record<string, string>,
        required: true,
    },
});

const isSubmitting = ref(false);
const isSuccess = ref(false);

const form = useForm("post", LoginController.authenticate.url(), {
    email: loginStore.form.email,
    password: loginStore.form.password,
});

form.setValidationTimeout(400);

watch(
    () => [form.email, form.password],
    () => {
        Object.assign(loginStore.form, {
            email: form.email,
            password: form.password,
        });
    },
);

const redirectLoginRoute = (role: string) => role === 'job_seeker' ? RegistrationController.redirectToJobSeekerDashboard.url() : RegistrationController.redirectToEmployerDashboard.url()


const handleSubmit = async () => {
    try {
        await form.submit({
            onSuccess: (response) => {
                router.visit(redirectLoginRoute(response.data.role), {
                    method: "get",
                    preserveState: true,
                });
            },
            onNotFound: () => {
                pushNotificationErrorsComposable.push({
                    message: "User not found. Please check your credentials.",
                });
            },
        });
    } catch (error: any) {
        if (error.response?.status !== 404) {
            pushNotificationErrorsComposable.push({
                message: "User not found. Please check your credentials.",
            });
        }
    }
};

const navigateToRegister = () => {
    router.visit(RegistrationController.register.url(), {
        method: "get",
        preserveState: true,
    });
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
