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
                    Create your account
                </h1>
                <p
                    class="mt-1.5 text-sm font-normal text-[#6b6963] sm:text-base"
                >
                    Join Fullwing to access your workspace and team tools.
                </p>
            </header>

            <!-- Registration Form -->
            <form @submit.prevent="handleSubmit" novalidate class="space-y-5">
                <!-- Full Name Field -->
                <div>
                    <label
                        for="fullName"
                        class="mb-1.5 block text-sm font-medium text-neutral-800"
                        >Full name</label
                    >
                    <div class="relative">
                        <input
                            id="fullName"
                            v-model="form.fullName"
                            @change="form.validate('fullName')"
                            type="text"
                            name="fullName"
                            placeholder="Alex Morgan"
                            :class="[
                                'h-12 w-full rounded-xl border bg-white px-4 text-sm placeholder-neutral-400 transition-colors focus:outline-none sm:text-base',
                                form.errors.fullName
                                    ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                    : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                            ]"
                        />
                    </div>
                    <p
                        v-if="form.invalid('fullName')"
                        class="mt-1.5 text-xs font-medium text-red-600"
                    >
                        {{ form.errors.fullName }}
                    </p>
                </div>

                <!-- Email Address Field -->
                <EmailField :form="form" />

                <!-- Phone Number Group -->
                <div>
                    <label
                        for="phoneNumber"
                        class="mb-1.5 block text-sm font-medium text-neutral-800"
                        >Phone number</label
                    >
                    <div class="flex gap-2">
                        <!-- Country Dial Code Dropdown -->
                        <div class="relative shrink-0">
                            <select
                                id="countryCode"
                                v-model="countryCode"
                                aria-label="Country Code"
                                class="field-sizing-content h-12 cursor-pointer appearance-none rounded-xl border border-[#e4e2dd] bg-neutral-50/70 pr-8 pl-3 text-sm font-medium text-neutral-800 transition-colors focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917] focus:outline-none"
                            >
                                <option
                                    v-for="(value, index) in countryCodes"
                                    :value="value"
                                    :key="index"
                                    :selected="
                                        value === countryCode ? true : false
                                    "
                                >
                                    {{ value }} : {{ index }}
                                </option>
                            </select>
                            <!-- Dropdown Chevron -->
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-neutral-500"
                            >
                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M19 9l-7 7-7-7"
                                    />
                                </svg>
                            </div>
                        </div>

                        <!-- Phone Number Input -->
                        <div class="relative flex-1">
                            <input
                                id="phoneNumber"
                                v-model="form.phoneNumber"
                                @change="form.validate('phoneNumber')"
                                type="tel"
                                name="phoneNumber"
                                placeholder="9132026039"
                                :class="[
                                    'h-12 w-full rounded-xl border bg-white px-4 text-sm placeholder-neutral-400 transition-colors focus:outline-none sm:text-base',
                                    form.errors.phoneNumber
                                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                                ]"
                            />
                        </div>
                    </div>
                    <p
                        v-if="form.invalid('phoneNumber')"
                        class="mt-1.5 text-xs font-medium text-red-600"
                    >
                        {{ form.errors.phoneNumber }}
                    </p>
                </div>

                <PasswordField :form="form" />

                <button
                    type="submit"
                    :disabled="
                        form.hasErrors ||
                        !registrationStore.isFormValid(registrationStore.form)
                    "
                    :class="[
                        'mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-neutral-900 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-80 sm:text-base',
                    ]"
                >
                    <svg v-if="isSuccess">Account Created!</svg>
                    <span v-if="!form.processing">Create account</span>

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
                Already have an account?
                <button
                    type="button"
                    @click="navigateToLogin"
                    class="ml-1 font-semibold text-neutral-900 underline-offset-4 hover:underline focus:outline-none"
                >
                    Log in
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
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { pushNotificationErrors } from '@/composables/pushNotiVueNotifications';
import Notification from '@/components/Notification.vue';
import { useRegistrationStore } from '@/stores/registration';
import LoginController from '@/actions/App/Http/Controllers/LoginController';

const emit = defineEmits(['submit', 'googleAuth', 'navigateLogin']);

const registrationStore = useRegistrationStore();
const pushNotificationErrorsComposable = pushNotificationErrors();
const page = usePage();

defineProps({
    countryCodes: {
        type: Object as () => Record<string, string>,
        required: true,
    },
});

const showPassword = ref(false);
const isSubmitting = ref(false);
const isSuccess = ref(false);

const countryCode = ref(registrationStore.form.countryCode);

const form = useForm('post', RegistrationController.register.url(), {
    ...registrationStore.form,
});

form.setValidationTimeout(400);

watch(
    () => [
        form.fullName,
        form.email,
        form.countryCode,
        form.phoneNumber,
        form.password,
    ],
    () => {
        Object.assign(registrationStore.form, {
            fullName: form.fullName,
            email: form.email,
            countryCode: form.countryCode,
            phoneNumber: form.phoneNumber,
            password: form.password,
        });
    },
);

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
        // Step 1: Validate all fields via Precognition first
        await form.validate({
            onSuccess: async () => {
                // Step 2: Validation passed — proceed with actual submission
                await form.submit({
                    onSuccess: () => {
                        isSuccess.value = true;
                        router.visit(RegistrationController.selectRole.url(), {
                            method: 'get',
                            preserveState: true,
                        });
                    },
                    onNotFound: () => {
                        pushNotificationErrorsComposable.push({
                            message: fallbackMessage,
                        });
                    },
                    onValidationError: (response) => {
                        validationResponse = response?.data ?? {};
                        pushNotificationErrorsComposable.push({
                            message: response?.data?.message || 'Validation error occurred.',
                        });
                    },
                });
            },
            onValidationError: (response) => {
                // Catches 422 validation errors during the Precognition check
                validationResponse = response?.data ?? {};
                pushNotificationErrorsComposable.push({
                    message: response?.data?.message || 'Validation error occurred.',
                });
            },
        });
    } catch (error: any) {
        const status = error?.response?.status;

        if (status === 422) {
            validationResponse = error.response.data ?? {};
        } else if (status !== 404) {
            pushNotificationErrorsComposable.push({ message: fallbackMessage });
        }
    } finally {
        isSubmitting.value = false;

        if (validationResponse) {
            const shown = notifySubmitErrors(validationResponse);
            if (!shown) {
                pushNotificationErrorsComposable.push({
                    message: validationResponse.message || 'Validation error occurred.',
                });
            }
        }
    }
};

const navigateToLogin = () => {
    router.visit(LoginController.showLoginForm.url(), {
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
