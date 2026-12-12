<template>
    <Notification />
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#fbfaf8] p-4 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased selection:bg-neutral-900 selection:text-white sm:p-6"
    >
        <main
            class="w-full max-w-[520px] animate-slide-up rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-xl shadow-stone-200/50 sm:p-10"
        >
            <!-- Header -->
            <header class="mb-8">
                <BrandLogo />
                <h1
                    class="text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl"
                >
                    Login
                </h1>
            </header>

            <!-- Registration Form -->
            <form @submit.prevent="handleSubmit" novalidate class="space-y-5">
                <!-- Email Address Field -->
                <EmailField :form="form" />

                <PasswordField :form="form" />

                <button
                    type="submit"
                    :disabled="
                        form.hasErrors ||
                        !loginStore.isFormValid(loginStore.form)
                    "
                    :class="[
                        'mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-neutral-900 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-80 sm:text-base',
                    ]"
                >
                    <svg v-if="isSuccess">Account Created!</svg>
                    <span v-if="!form.processing">Login</span>

                    <svg
                        v-else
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
                </button>

                <ContinueWithGoogle />
            </form>

            <!-- Footer Switcher -->
            <p class="mt-8 text-center text-sm text-[#6b6963]">
                Don't have an account?
                <button
                    type="button"
                    @click="navigateToRegister"
                    class="ml-1 font-semibold text-neutral-900 underline-offset-4 hover:underline focus:outline-none"
                >
                    Register
                </button>
            </p>
        </main>
    </div>
</template>

<script lang="ts" setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue';
import { watch } from 'vue';
import BrandLogo from '@/components/BrandLogo.vue';
import ContinueWithGoogle from '@/components/ContinueWithGoogle.vue';
import EmailField from '@/components/EmailField.vue';
import PasswordField from '@/components/PasswordField.vue';
import LoginController from '@/actions/App/Http/Controllers/LoginController';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { useLoginStore } from '@/stores/login';
import Notification from '@/components/Notification.vue';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';
import { computed } from 'vue';

const emit = defineEmits(['submit', 'googleAuth', 'navigateLogin']);

const loginStore = useLoginStore();
const pushNotificationErrorsComposable = pushNotificationErrors();
const page = usePage();

defineProps({
    countryCodes: {
        type: Object as () => Record<string, string>,
        required: true,
    },
});

const isSubmitting = ref(false);
const isSuccess = ref(false);

const form = useForm('post', LoginController.authenticate.url(), {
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

const redirectLoginRoute = (role: string) =>
    role === 'job_seeker'
        ? RegistrationController.redirectToJobSeekerDashboard.url()
        : RegistrationController.redirectToEmployerDashboard.url();

const hasErrors = (errors?: object | null) =>
    Object.keys(errors ?? {}).length > 0;

// Runs after every submit: if the Inertia errors object or the precognition
// form errors are not empty, show the precognition errors as notifications.
const notifySubmitErrors = (validationResponse?: any) => {
    const inertiaErrors = page.props.errors;
    const precognitionErrors = hasErrors(form.errors)
        ? form.errors
        : (validationResponse?.errors ?? null);

    if (hasErrors(inertiaErrors) || hasErrors(precognitionErrors)) {
        pushNotificationErrorsComposable.push(
            hasErrors(precognitionErrors) ? precognitionErrors : inertiaErrors,
        );
        return true;
    }

    return false;
};

const handleSubmit = async () => {
    isSubmitting.value = true;
    let validationResponse: any = null;
    const fallbackMessage = 'Something went wrong. Please try again later.';

    try {
        await form.submit({
            onSuccess: (response) => {
                isSuccess.value = true;
                router.visit(redirectLoginRoute(response.data.role), {
                    method: 'get',
                    preserveState: true,
                });
            },
            onNotFound: () => {
                pushNotificationErrorsComposable.push({
                    message: 'Invalid email or password.',
                });
            },
        });
    } catch (error: any) {
        const status = error?.response?.status;

        if (status === 422) {
            validationResponse = error.response.data ?? {};
        } else if (status !== 404) {
            // 404 is handled by onNotFound above
            pushNotificationErrorsComposable.push({ message: fallbackMessage });
        }
    } finally {
        isSubmitting.value = false;

        const shown = notifySubmitErrors(validationResponse);

        if (validationResponse && !shown) {
            pushNotificationErrorsComposable.push({
                message: validationResponse.message ?? fallbackMessage,
            });
        }
    }
};

const navigateToRegister = () => {
    router.visit(RegistrationController.register.url(), {
        method: 'get',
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
