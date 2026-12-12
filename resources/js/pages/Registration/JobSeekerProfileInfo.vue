<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#fbfaf8] p-4 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased selection:bg-neutral-900 selection:text-white sm:p-6"
    >
        <Notification />
        <main
            class="relative w-full max-w-[580px] overflow-hidden rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-xl shadow-stone-200/40 transition-all duration-300 sm:p-9"
        >
            <!-- Brand Header & Refined Step Tracker -->
            <header
                class="mb-7 flex items-center justify-between border-b border-[#f3f1ec] pb-5"
            >
                <div class="flex items-center gap-2.5">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-neutral-900 text-white shadow-sm"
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

                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium text-[#8c887f]">
                        Step {{ currentStep }} of 3
                    </span>
                    <div
                        class="flex items-center gap-1.5"
                        aria-label="Step progress"
                        role="progressbar"
                        :aria-valuenow="currentStep"
                        aria-valuemin="1"
                        :aria-valuemax="totalSteps"
                    >
                        <span
                            v-for="step in totalSteps"
                            :key="step"
                            :class="[
                                'h-1.5 rounded-full transition-all duration-300',
                                currentStep === step
                                    ? 'w-5 bg-neutral-900'
                                    : currentStep > step
                                      ? 'w-2 bg-neutral-400'
                                      : 'w-1.5 bg-[#e4e2dd]',
                            ]"
                        />
                    </div>
                </div>
            </header>

            <div class="relative overflow-hidden">
                <Transition :name="transitionName" mode="out-in">
                    <!-- STEP 1: Complete Your Profile -->
                    <div v-if="currentStep === 1" key="step-1" class="w-full">
                        <div class="mb-6">
                            <h1
                                class="mb-1 text-2xl font-semibold tracking-tight text-neutral-900"
                            >
                                Complete your profile
                            </h1>
                            <p class="text-sm text-[#6b6963]">
                                Set up your basic identity to personalize your
                                workspace.
                            </p>
                        </div>

                        <form
                            @submit.prevent="wizardStore.nextStep()"
                            novalidate
                            class="space-y-5"
                        >
                            <!-- Profile Photo -->
                            <div>
                                <label
                                    class="mb-2 block text-sm font-medium text-neutral-800"
                                >
                                    Profile Photo
                                </label>
                                <div class="flex items-center gap-4">
                                    <!-- Photo Preview Box -->
                                    <div
                                        class="relative flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-[#e4e2dd] bg-neutral-50"
                                    >
                                        <img
                                            v-if="formData.photo"
                                            :src="formData.photo"
                                            alt="Profile preview"
                                            class="h-full w-full object-cover"
                                        />
                                        <svg
                                            v-else
                                            class="h-5 w-5 text-neutral-400"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                                            />
                                        </svg>
                                    </div>

                                    <!-- Upload Controls -->
                                    <div class="flex-1">
                                        <input
                                            ref="fileInputRef"
                                            type="file"
                                            accept="image/png, image/jpeg, image/gif"
                                            class="hidden"
                                            @change="onFileSelected"
                                        />
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="fileInputRef?.click()"
                                                class="h-9 rounded-lg border border-[#e4e2dd] bg-white px-3.5 text-xs font-semibold text-neutral-900 shadow-sm transition-colors hover:border-neutral-900"
                                            >
                                                Upload Photo
                                            </button>
                                            <button
                                                v-if="formData.photo"
                                                type="button"
                                                @click="
                                                    wizardStore.removePhoto()
                                                "
                                                class="h-9 px-2.5 text-xs text-neutral-500 transition-colors hover:text-red-600"
                                            >
                                                Remove
                                            </button>
                                        </div>
                                        <p class="mt-1 text-xs text-[#8c887f]">
                                            Square JPG, PNG, or GIF. Max 5MB.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Primary Location -->
                            <div>
                                <label
                                    for="location"
                                    class="mb-1.5 block text-sm font-medium text-neutral-800"
                                >
                                    Primary Location
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400"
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
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                            />
                                        </svg>
                                    </div>
                                    <input
                                        id="location"
                                        v-model="formData.location"
                                        type="text"
                                        placeholder="San Francisco, CA"
                                        :class="[
                                            'h-11 w-full rounded-xl border bg-white pr-4 pl-10 text-sm placeholder-neutral-400 transition-colors focus:outline-none',
                                            formData.errors.location
                                                ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    />
                                </div>
                                <p
                                    v-if="formData.errors.location"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.location }}
                                </p>
                            </div>

                            <!-- Short Bio -->
                            <div>
                                <div
                                    class="mb-1.5 flex items-center justify-between"
                                >
                                    <label
                                        for="bio"
                                        class="block text-sm font-medium text-neutral-800"
                                    >
                                        Short Bio
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <span class="text-xs text-[#8c887f]">
                                        {{ formData.bio.length }} / 300
                                    </span>
                                </div>
                                <textarea
                                    id="bio"
                                    v-model="formData.bio"
                                    maxlength="160"
                                    rows="3"
                                    placeholder="A quick summary of what you build, specialize in, or care about..."
                                    :class="[
                                        'w-full resize-none rounded-xl border bg-white p-3 text-sm placeholder-neutral-400 transition-colors focus:outline-none',
                                        formData.errors.bio
                                            ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                            : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                    ]"
                                ></textarea>
                                <p
                                    v-if="formData.errors.bio"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.bio }}
                                </p>
                            </div>

                            <div>
                                <div
                                    class="mb-1.5 flex items-center justify-between"
                                >
                                    <label
                                        for="bio"
                                        class="block text-sm font-medium text-neutral-800"
                                    >
                                        Work Experience
                                    </label>
                                    <span class="text-xs text-[#8c887f]">
                                        {{ formData.work_experience.length }} /
                                        300
                                    </span>
                                </div>
                                <textarea
                                    id="bio"
                                    v-model="formData.work_experience"
                                    maxlength="160"
                                    rows="5"
                                    placeholder="A quick summary of what you build, specialize in, or care about..."
                                    :class="[
                                        'w-full resize-none rounded-xl border bg-white p-3 text-sm placeholder-neutral-400 transition-colors focus:outline-none',
                                        formData.errors.work_experience
                                            ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                            : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                    ]"
                                ></textarea>
                                <p
                                    v-if="formData.errors.work_experience"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.work_experience }}
                                </p>
                            </div>

                            <!-- Forward CTA -->
                            <div class="flex justify-end pt-2">
                                <button
                                    type="submit"
                                    class="flex h-11 items-center justify-center gap-2 rounded-xl bg-neutral-900 px-6 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99]"
                                >
                                    <span>Continue</span>
                                    <svg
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
                    </div>

                    <div
                        v-else-if="currentStep === 2"
                        key="step-2"
                        class="w-full"
                    >
                        <div class="mb-6">
                            <h1
                                class="mb-1 text-2xl font-semibold tracking-tight text-neutral-900"
                            >
                                Professional background
                            </h1>
                            <p class="text-sm text-[#6b6963]">
                                Detail your primary domain and competencies.
                            </p>
                        </div>

                        <form
                            @submit.prevent="handleStep2Submit"
                            novalidate
                            class="space-y-5"
                        >
                            <!-- Primary Industry -->
                            <div>
                                <label
                                    for="industry"
                                    class="mb-1.5 block text-sm font-medium text-neutral-800"
                                >
                                    Primary Industry
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select
                                        id="industry"
                                        v-model="formData.industry"
                                        :class="[
                                            'h-11 w-full cursor-pointer appearance-none rounded-xl border bg-white px-3.5 text-sm transition-colors focus:outline-none',
                                            formData.errors.industry
                                                ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                            !formData.industry
                                                ? 'text-neutral-400'
                                                : 'text-neutral-900',
                                        ]"
                                    >
                                        <option value="" disabled>
                                            Select an industry...
                                        </option>
                                        <option
                                            v-for="item in props.industry"
                                            :key="item"
                                            :value="item"
                                            class="text-neutral-900"
                                        >
                                            {{ item }}
                                        </option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-neutral-400"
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
                                                d="M8 9l4-4 4 4m0 6l-4 4-4-4"
                                            />
                                        </svg>
                                    </div>
                                </div>
                                <p
                                    v-if="formData.errors.industry"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.industry }}
                                </p>
                            </div>

                            <!-- Competencies / Skills List -->
                            <div>
                                <label
                                    for="skill-input"
                                    class="mb-1.5 block text-sm font-medium text-neutral-800"
                                >
                                    Skills
                                </label>

                                <!-- Added Items List (Above Input Field) -->
                                <ul
                                    v-if="
                                        formData.skills &&
                                        formData.skills.length
                                    "
                                    class="mb-2.5 flex flex-wrap gap-2"
                                >
                                    <li
                                        v-for="(
                                            skill, index
                                        ) in formData.skills"
                                        :key="index"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#e4e2dd] bg-[#f8f7f4] px-3 py-1.5 text-xs font-medium text-neutral-800"
                                    >
                                        <span>{{ skill }}</span>
                                        <button
                                            type="button"
                                            @click="
                                                wizardStore.removeSkill(skill)
                                            "
                                            aria-label="Remove item"
                                            class="text-neutral-400 transition-colors hover:text-red-600 focus:outline-none"
                                        >
                                            <svg
                                                class="h-3.5 w-3.5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2.5"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12"
                                                />
                                            </svg>
                                        </button>
                                    </li>
                                </ul>

                                <div class="flex items-center gap-2">
                                    <input
                                        id="skill-input"
                                        type="text"
                                        v-model="wizardStore.newSkill"
                                        placeholder="e.g., Product Strategy"
                                        :class="[
                                            'h-11 w-full rounded-xl border bg-white px-3.5 text-sm text-neutral-900 transition-colors placeholder:text-neutral-400 focus:outline-none',
                                            formData.errors.skills
                                                ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    />
                                    <button
                                        type="button"
                                        @click="wizardStore.addSkill"
                                        class="flex h-11 shrink-0 items-center justify-center gap-1.5 rounded-xl border border-[#e4e2dd] bg-white px-4 text-sm font-semibold text-neutral-800 transition-colors hover:border-neutral-900 active:scale-[0.99]"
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
                                                d="M12 4v16m8-8H4"
                                            />
                                        </svg>
                                        <span>Add</span>
                                    </button>
                                </div>

                                <!-- Error Field -->
                                <p
                                    v-if="formData.errors.skills"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.skills }}
                                </p>
                            </div>

                            <!-- Action Bar (Back + Continue) -->
                            <div
                                class="flex items-center justify-between border-t border-[#f3f1ec] pt-3"
                            >
                                <button
                                    type="button"
                                    @click="wizardStore.prevStep()"
                                    class="flex h-11 items-center gap-1.5 rounded-xl border border-[#e4e2dd] bg-white px-4 text-sm font-semibold text-neutral-800 transition-colors hover:border-neutral-900"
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
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18"
                                        />
                                    </svg>
                                    <span>Back</span>
                                </button>

                                <button
                                    type="submit"
                                    class="flex h-11 items-center justify-center gap-2 rounded-xl bg-neutral-900 px-6 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99]"
                                >
                                    <span>Continue</span>
                                    <svg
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
                    </div>
                    <!-- STEP 3: Social Links & Portfolio -->
                    <div
                        v-else-if="currentStep === 3"
                        key="step-3"
                        class="w-full"
                    >
                        <div class="mb-6">
                            <h1
                                class="mb-1 text-2xl font-semibold tracking-tight text-neutral-900"
                            >
                                Links &amp; presence
                            </h1>
                            <p class="text-sm text-[#6b6963]">
                                Connect your work, repositories, and
                                professional networks.
                            </p>
                        </div>

                        <form
                            @submit.prevent="onFinalSubmit"
                            novalidate
                            class="space-y-5"
                        >
                            <!-- Portfolio / Personal Website -->
                            <div>
                                <label
                                    for="portfolio"
                                    class="mb-1.5 block text-sm font-medium text-neutral-800"
                                >
                                    Portfolio / Personal Website
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400"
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
                                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                                            />
                                        </svg>
                                    </div>
                                    <input
                                        id="portfolio"
                                        v-model="formData.portfolioUrl"
                                        type="url"
                                        placeholder="https://yoursite.com"
                                        :class="[
                                            'h-11 w-full rounded-xl border bg-white pr-4 pl-10 text-sm placeholder-neutral-400 transition-colors focus:outline-none',
                                            formData.errors.portfolioUrl
                                                ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                                                : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900',
                                        ]"
                                    />
                                </div>
                                <p
                                    v-if="formData.errors.portfolioUrl"
                                    class="mt-1 text-xs text-red-600"
                                >
                                    {{ formData.errors.portfolioUrl }}
                                </p>
                            </div>
                            <!-- Action Bar (Back + Complete) -->
                            <div
                                class="flex items-center justify-between border-t border-[#f3f1ec] pt-3"
                            >
                                <button
                                    type="button"
                                    @click="wizardStore.prevStep()"
                                    class="flex h-11 items-center gap-1.5 rounded-xl border border-[#e4e2dd] bg-white px-4 text-sm font-semibold text-neutral-800 transition-colors hover:border-neutral-900"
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
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18"
                                        />
                                    </svg>
                                    <span>Back</span>
                                </button>

                                <button
                                    type="submit"
                                    :disabled="isSubmitting"
                                    class="flex h-11 items-center justify-center gap-2 rounded-xl bg-neutral-900 px-6 text-sm font-semibold text-white shadow-sm transition-all duration-150 hover:bg-black active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-75"
                                >
                                    <span>Complete Setup</span>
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
                                            d="M5 13l4 4L19 7"
                                        />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </Transition>
            </div>
        </main>
    </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useProfileWizardStore } from '@/stores/job-pofile';
import Notification from '@/components/Notification.vue';

const props = defineProps(['industry']);

const emit = defineEmits<{
    (e: 'completed', data: Record<string, any>): void;
}>();

const wizardStore = useProfileWizardStore();
const {
    currentStep,
    totalSteps,
    transitionName,
    isSubmitting,
    formData,
    //   industries,
} = storeToRefs(wizardStore);

const fileInputRef = ref<HTMLInputElement | null>(null);

const onFileSelected = (e: Event) => {
    const target = e.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        wizardStore.setPhoto(file);
    }
};

const industries = [
    'Software & Technology',
    'Design & Creative',
    'Finance & FinTech',
    'Healthcare & Life Sciences',
    'E-Commerce & Retail',
    'Education & EdTech',
];

const handleStep2Submit = () => {
    wizardStore.nextStep();
};

const onFinalSubmit = async () => {
    const result = await wizardStore.submitSetup();
};
</script>

<style scoped>
/* Forward Slide (Left) */
.slide-left-enter-active,
.slide-left-leave-active {
    transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-left-enter-from {
    opacity: 0;
    transform: translateX(32px);
}

.slide-left-leave-to {
    opacity: 0;
    transform: translateX(-32px);
}

/* Backward Slide (Right) */
.slide-right-enter-active,
.slide-right-leave-active {
    transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-right-enter-from {
    opacity: 0;
    transform: translateX(-32px);
}

.slide-right-leave-to {
    opacity: 0;
    transform: translateX(32px);
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .slide-left-enter-active,
    .slide-left-leave-active,
    .slide-right-enter-active,
    .slide-right-leave-active {
        transition: opacity 0.15s ease;
        transform: none !important;
    }

    .slide-left-enter-from,
    .slide-left-leave-to,
    .slide-right-enter-from,
    .slide-right-leave-to {
        opacity: 0;
        transform: none !important;
    }
}
</style>
