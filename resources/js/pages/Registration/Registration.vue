<template>
    <Notification />
    <div
        class="min-h-screen bg-[#fbfaf8] font-['Open_Sans',sans-serif] text-[#1a1917] flex flex-col justify-center items-center p-4 sm:p-6 antialiased selection:bg-neutral-900 selection:text-white"
    >
        <main
            class="w-full max-w-[520px] bg-white border border-[#e4e2dd] rounded-2xl shadow-xl shadow-stone-200/50 p-6 sm:p-10 animate-slide-up"
        >
            <!-- Header -->
            <header class="mb-8">
                <BrandLogo />
                <h1
                    class="text-2xl sm:text-3xl font-semibold tracking-tight text-neutral-900"
                >
                    Create your account
                </h1>
                <p
                    class="text-sm sm:text-base text-[#6b6963] mt-1.5 font-normal"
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
                        class="block text-sm font-medium text-neutral-800 mb-1.5"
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
                                'w-full h-12 px-4 rounded-xl border bg-white text-sm sm:text-base placeholder-neutral-400 focus:outline-none transition-colors',
                                form.errors.fullName
                                    ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                    : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                            ]"
                        />
                    </div>
                    <p
                        v-if="form.invalid('fullName')"
                        class="text-xs text-red-600 mt-1.5 font-medium"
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
                        class="block text-sm font-medium text-neutral-800 mb-1.5"
                        >Phone number</label
                    >
                    <div class="flex gap-2">
                        <!-- Country Dial Code Dropdown -->
                        <div class="relative shrink-0">
                            <select
                                id="countryCode"
                                v-model="countryCode"
                                aria-label="Country Code"
                                class="field-sizing-content h-12 pl-3 pr-8 rounded-xl border border-[#e4e2dd] bg-neutral-50/70 text-sm font-medium text-neutral-800 focus:outline-none focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917] appearance-none cursor-pointer transition-colors"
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
                                    'w-full h-12 px-4 rounded-xl border bg-white text-sm sm:text-base placeholder-neutral-400 focus:outline-none transition-colors',
                                    form.errors.phoneNumber
                                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                                ]"
                            />
                        </div>
                    </div>
                    <p
                        v-if="form.invalid('phoneNumber')"
                        class="text-xs text-red-600 mt-1.5 font-medium"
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
                        'w-full h-12 mt-2 text-sm sm:text-base font-semibold rounded-xl transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm',
                        isSuccess
                            ? 'bg-emerald-600 text-white cursor-default'
                            : 'bg-neutral-900 hover:bg-black text-white disabled:opacity-80 disabled:cursor-not-allowed',
                    ]"
                >
                    <svg v-if="isSuccess">Account Created!</svg>
                    <span v-if="!form.processing">Create account</span>

                    <svg
                        v-else
                        class="animate-spin h-4 w-4 text-white"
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
            <p class="text-center text-sm text-[#6b6963] mt-8">
                Already have an account?
                <button
                    type="button"
                    @click="navigateToLogin"
                    class="text-neutral-900 font-semibold hover:underline underline-offset-4 ml-1 focus:outline-none"
                >
                    Log in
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
import RegistrationController from "@/actions/App/Http/Controllers/RegistrationController";
import { pushNotificationErrors } from "@/composables/pushNotiVueNotifications";
import Notification from "@/components/Notification.vue";
import { useRegistrationStore } from "@/stores/registration";
import LoginController from "@/actions/App/Http/Controllers/LoginController";

const emit = defineEmits(["submit", "googleAuth", "navigateLogin"]);

const registrationStore = useRegistrationStore();
const pushNotificationErrorsComposable = pushNotificationErrors();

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

const form = useForm(
    "post",
    RegistrationController.register.url(),
    {
        ...registrationStore.form,
    },
);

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

const handleSubmit = async () => {
    try {
        form.submit({
            onSuccess: () => {
                router.visit(RegistrationController.selectRole.url(), {
                    method: "get",
                    preserveState: true,
                });
            },
            onNotFound: () => {
                pushNotificationErrorsComposable.push({
                    message: "Something went wrong try again later.",
                });
            },
        });
    } catch (error: any) {
        if (error.response?.status !== 404) {
            pushNotificationErrorsComposable.push({
                  message: "Something went wrong try again later.",
            });
        }
    }
};

const navigateToLogin = () => {
    router.visit(LoginController.showLoginForm.url(), {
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
