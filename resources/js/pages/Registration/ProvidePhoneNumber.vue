<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#fbfaf8] p-4 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased selection:bg-neutral-900 selection:text-white sm:p-6"
    >
        <!-- Verification Card Container -->
        <main
            class="w-full max-w-[520px] animate-slide-up rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-xl shadow-stone-200/50 sm:p-10"
        >
            <!-- Brand & Header -->
            <header class="mb-8">
                <BrandLogo />
            </header>

            <!-- Verification Form -->
            <form @submit.prevent="handleSubmit" novalidate class="space-y-6">
                <!-- Phone Input Group -->
                <div>
                    <div class="flex gap-2">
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
                                        v-model="form.countryCode"
                                        aria-label="Country Code"
                                        class="field-sizing-content h-12 cursor-pointer appearance-none rounded-xl border border-[#e4e2dd] bg-neutral-50/70 pr-8 pl-3 text-sm font-medium text-neutral-800 transition-colors focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917] focus:outline-none"
                                    >
                                        <option
                                            v-for="(
                                                value, index
                                            ) in countryCodes"
                                            :value="value"
                                            :key="index"
                                            :selected="
                                                value === form.countryCode
                                                    ? true
                                                    : false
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
                    </div>
                </div>

                <!-- Primary Action CTA -->
                <button
                    type="submit"
                    :disabled="form.invalid('phoneNumber')"
                    :class="[
                        'flex h-12 w-full items-center justify-center gap-2 rounded-xl text-sm font-semibold shadow-sm transition-all duration-150 active:scale-[0.99] sm:text-base',
                        isSuccess
                            ? 'cursor-default bg-emerald-600 text-white'
                            : 'bg-neutral-900 text-white hover:bg-black disabled:cursor-not-allowed disabled:opacity-85',
                    ]"
                >
                    <span v-if="!isSubmitting">Continue</span>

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
                        />
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        />
                    </svg>
                </button>
            </form>
        </main>
    </div>
</template>

<script setup lang="ts">
import { useForm } from 'laravel-precognition-vue';
import BrandLogo from '@/components/BrandLogo.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController';
import { useRegistrationStore } from '@/stores/registration';
const registrationStore = useRegistrationStore();

defineProps({
    countryCodes: {
        type: Object as () => Record<string, string>,
        required: true,
    },
});

const isSubmitting = ref(false);
const isSuccess = ref(false);
import { watch } from 'vue';

const form = useForm('post', RegistrationController.storePhoneNumber.url(), {
    countryCode: registrationStore.form.countryCode,
    phoneNumber: registrationStore.form.phoneNumber,
});

form.setValidationTimeout(400);

watch(
    () => [form.countryCode, form.phoneNumber],
    () => {
        Object.assign(registrationStore.form, {
            countryCode: form.countryCode,
            phoneNumber: form.phoneNumber,
        });
    },
);

const handleSubmit = () =>
    form.submit({
        onSuccess: () => {
            isSubmitting.value = false;
            router.visit(RegistrationController.selectRole.url(), {
                method: 'get',
                preserveState: true,
            });
        },
    });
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
