<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm } from 'laravel-precognition-vue'; // or 'laravel-precognition-vue' for standalone APIs

export interface ApplicationEditPayload {
    id: number | string;
    req_code: string;
    role_title: string;
    company_name: string;
    workplace_model: string;
    evaluation_stage: string;
    full_name: string;
    email: string;
    phone: string;
    residence: string;
    resume_filename: string;
    resume_filesize: string;
    portfolio_url: string;
    cover_letter: string;
}

const props = withDefaults(
    defineProps<{
        application: ApplicationEditPayload;
    }>(),
    {
        application: () => ({
            id: 8021,
            req_code: 'REQ-8021-DES',
            role_title: 'Senior Product Designer',
            company_name: 'Klarity Studio',
            workplace_model: 'London, Hybrid',
            evaluation_stage: 'Stage 2 of 4',
            full_name: 'Alexandra Chen',
            email: 'alexandra@example.com',
            phone: '+1 (555) 234-8901',
            residence: 'London, United Kingdom',
            resume_filename: 'alexandra_chen_portfolio_cv.pdf',
            resume_filesize: '1.4 MB',
            portfolio_url: 'https://chen.design/work',
            cover_letter: `Hi Klarity Team,\n\nOver the past four years, I have focused heavily on building scalable multi-tenant design systems and data-intensive tooling. What draws me most to Klarity is your deliberate balance of mechanical performance and typographic rigor.\n\nIn my most recent role, I unified three fragmented platform products into a consolidated component architecture that reduced customer onboarding cycle times by 32%. I would relish the opportunity to bring that rigorous design thinking and cross-functional momentum to the Core Platforms division in London.\n\nLooking forward to connecting with the team.\n\nWarm regards,\nAlexandra`,
        }),
    },
);

const emit = defineEmits<{
    (e: 'back'): void;
    (e: 'discard'): void;
    (e: 'withdraw', id: number | string): void;
    (e: 'success'): void;
}>();

const MAX_COVER_LETTER_LENGTH = 3000;

// Initialize Precognition form.
// Note: When uploading files with PUT/PATCH in PHP/Laravel, multipart/form-data requires
// method spoofing with _method: 'PUT' sent over a POST request.
const form = useForm('post', '/godabeg', {
    _method: 'PUT',
    full_name: props.application.full_name,
    email: props.application.email,
    phone: props.application.phone || '',
    residence: props.application.residence || '',
    portfolio_url: props.application.portfolio_url || '',
    cover_letter: props.application.cover_letter || '',
    resume_file: null as File | null,
});

const fileInputRef = ref<HTMLInputElement | null>(null);
const clientFileError = ref<string | null>(null);

const coverLetterCount = computed(() => form.cover_letter?.length || 0);

const displayedResumeName = computed(() =>
    form.resume_file
        ? form.resume_file.name
        : props.application.resume_filename,
);

const displayedResumeSize = computed(() => {
    if (!form.resume_file) return props.application.resume_filesize;
    const mb = form.resume_file.size / (1024 * 1024);
    return mb >= 1
        ? `${mb.toFixed(1)} MB`
        : `${Math.round(form.resume_file.size / 1024)} KB`;
});

const triggerFileReplace = () => {
    fileInputRef.value?.click();
};

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] ?? null;
    clientFileError.value = null;

    if (!file) return;

    const allowedTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];
    const maxBytes = 5 * 1024 * 1024; // 5 MB

    if (!allowedTypes.includes(file.type)) {
        clientFileError.value =
            'Please upload a PDF or Word document (.pdf, .doc, .docx).';
        target.value = '';
        return;
    }

    if (file.size > maxBytes) {
        clientFileError.value = 'File size must be 5 MB or less.';
        target.value = '';
        return;
    }

    form.resume_file = file;
    form.validate('resume_file');
};

const submit = () => {
    form.submit({
        onSuccess: () => {
            emit('success');
        },
    });
};

const handleDiscard = () => {
    form.reset();
    //   form.clearErrors();
    clientFileError.value = null;
    emit('discard');
};
</script>

<template>
    <div class="min-h-screen bg-[#fbfaf8] font-sans text-[#1a1917] antialiased">
        <main class="mx-auto max-w-2xl px-6 py-10 sm:py-14">
            <!-- Top Navigation Bar -->
            <div class="flex items-center justify-between text-xs">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded font-medium text-[#1a1917] transition-opacity hover:opacity-70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1a1917]/30"
                    @click="emit('back')"
                >
                    <span aria-hidden="true">←</span>
                    <span>Back to Application Details</span>
                </button>

                <span
                    class="font-medium tracking-[0.08em] text-[#6e6b65] uppercase"
                >
                    Candidate Portal
                </span>
            </div>

            <!-- Borderless Role Header -->
            <header class="mt-10 border-b border-[#e5e3dc] pb-8">
                <p
                    class="text-xs font-medium tracking-[0.06em] text-[#6e6b65] uppercase"
                >
                    {{ application.req_code }} ·
                    {{ application.workplace_model }} ·
                    {{ application.evaluation_stage }}
                </p>
                <h1
                    class="mt-2 text-2xl font-semibold tracking-tight text-[#1a1917] sm:text-3xl"
                >
                    {{ application.role_title }}
                </h1>
                <p class="mt-1 text-sm text-[#6e6b65]">
                    {{ application.company_name }}
                </p>
            </header>

            <!-- Precognition Edit Form -->
            <form class="mt-10 space-y-12" novalidate @submit.prevent="submit">
                <!-- 1. Candidate Contact Information -->
                <section aria-labelledby="section-contact">
                    <h2
                        id="section-contact"
                        class="text-sm font-medium text-[#1a1917]"
                    >
                        1. Candidate Contact Information
                    </h2>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <!-- Full Legal Name -->
                        <div>
                            <label
                                for="full_name"
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Full Legal Name
                            </label>
                            <input
                                id="full_name"
                                v-model="form.full_name"
                                type="text"
                                required
                                :class="[
                                    'w-full rounded-md border bg-[#f8f7f4] px-3.5 py-2.5 text-sm text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                    form.invalid('full_name')
                                        ? 'border-red-600 focus:border-red-600'
                                        : 'border-[#e5e3dc] focus:border-[#1a1917]',
                                ]"
                                @change="form.validate('full_name')"
                            />
                            <p
                                v-if="form.invalid('full_name')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.full_name }}
                            </p>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label
                                for="email"
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Email Address
                            </label>
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                required
                                :class="[
                                    'w-full rounded-md border bg-[#f8f7f4] px-3.5 py-2.5 text-sm text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                    form.invalid('email')
                                        ? 'border-red-600 focus:border-red-600'
                                        : 'border-[#e5e3dc] focus:border-[#1a1917]',
                                ]"
                                @change="form.validate('email')"
                            />
                            <p
                                v-if="form.invalid('email')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label
                                for="phone"
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Phone Number
                            </label>
                            <input
                                id="phone"
                                v-model="form.phone"
                                type="tel"
                                :class="[
                                    'w-full rounded-md border bg-[#f8f7f4] px-3.5 py-2.5 text-sm text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                    form.invalid('phone')
                                        ? 'border-red-600 focus:border-red-600'
                                        : 'border-[#e5e3dc] focus:border-[#1a1917]',
                                ]"
                                @change="form.validate('phone')"
                            />
                            <p
                                v-if="form.invalid('phone')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.phone }}
                            </p>
                        </div>

                        <!-- Primary Residence -->
                        <div>
                            <label
                                for="residence"
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Primary Residence
                            </label>
                            <input
                                id="residence"
                                v-model="form.residence"
                                type="text"
                                :class="[
                                    'w-full rounded-md border bg-[#f8f7f4] px-3.5 py-2.5 text-sm text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                    form.invalid('residence')
                                        ? 'border-red-600 focus:border-red-600'
                                        : 'border-[#e5e3dc] focus:border-[#1a1917]',
                                ]"
                                @change="form.validate('residence')"
                            />
                            <p
                                v-if="form.invalid('residence')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.residence }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 2. Submitted Materials & Artifacts -->
                <section aria-labelledby="section-materials">
                    <h2
                        id="section-materials"
                        class="text-sm font-medium text-[#1a1917]"
                    >
                        2. Submitted Materials &amp; Artifacts
                    </h2>

                    <div class="mt-5 space-y-5">
                        <!-- Resume Replacement Row -->
                        <div>
                            <span
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Resume / CV
                            </span>
                            <div
                                :class="[
                                    'flex items-center justify-between gap-4 rounded-md border bg-[#f8f7f4] px-4 py-3 transition-colors',
                                    clientFileError ||
                                    form.invalid('resume_file')
                                        ? 'border-red-600'
                                        : 'border-[#e5e3dc]',
                                ]"
                            >
                                <div class="min-w-0">
                                    <p
                                        class="truncate text-sm font-medium text-[#1a1917]"
                                    >
                                        {{ displayedResumeName }}
                                    </p>
                                    <p class="text-xs text-[#6e6b65]">
                                        {{ displayedResumeSize }}
                                        <span
                                            v-if="form.resume_file"
                                            class="ml-1 font-medium text-emerald-700"
                                        >
                                            (New file attached)
                                        </span>
                                    </p>
                                </div>

                                <input
                                    ref="fileInputRef"
                                    type="file"
                                    accept=".pdf,.doc,.docx"
                                    class="sr-only"
                                    @change="handleFileChange"
                                />
                                <button
                                    type="button"
                                    class="shrink-0 rounded-md border border-[#e5e3dc] bg-white px-3 py-1.5 text-xs font-medium text-[#1a1917] transition-colors hover:bg-[#fbfaf8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1a1917]/30"
                                    @click="triggerFileReplace"
                                >
                                    Replace
                                </button>
                            </div>

                            <p
                                v-if="clientFileError"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ clientFileError }}
                            </p>
                            <p
                                v-else-if="form.invalid('resume_file')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.resume_file }}
                            </p>
                        </div>

                        <!-- Portfolio Link -->
                        <div>
                            <label
                                for="portfolio_url"
                                class="mb-1.5 block text-xs font-medium text-[#6e6b65]"
                            >
                                Selected Work Archive / Portfolio
                            </label>
                            <input
                                id="portfolio_url"
                                v-model="form.portfolio_url"
                                type="url"
                                placeholder="https://"
                                :class="[
                                    'w-full rounded-md border bg-[#f8f7f4] px-3.5 py-2.5 text-sm text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                    form.invalid('portfolio_url')
                                        ? 'border-red-600 focus:border-red-600'
                                        : 'border-[#e5e3dc] focus:border-[#1a1917]',
                                ]"
                                @change="form.validate('portfolio_url')"
                            />
                            <p
                                v-if="form.invalid('portfolio_url')"
                                class="mt-1.5 text-xs text-red-700"
                            >
                                {{ form.errors.portfolio_url }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- 3. Introductory Note / Cover Letter -->
                <section aria-labelledby="section-note">
                    <div class="flex items-center justify-between">
                        <h2
                            id="section-note"
                            class="text-sm font-medium text-[#6e6b65]"
                        >
                            3. Introductory Note / Cover Letter
                        </h2>
                        <span
                            class="text-xs tabular-nums"
                            :class="
                                coverLetterCount > MAX_COVER_LETTER_LENGTH
                                    ? 'font-medium text-red-700'
                                    : 'text-[#8c887f]'
                            "
                        >
                            {{ coverLetterCount.toLocaleString() }} /
                            {{ MAX_COVER_LETTER_LENGTH.toLocaleString() }}
                        </span>
                    </div>

                    <div class="mt-3">
                        <textarea
                            id="cover_letter"
                            v-model="form.cover_letter"
                            rows="9"
                            :class="[
                                'w-full resize-y rounded-lg border bg-[#f8f7f4] p-4 text-sm leading-relaxed text-[#1a1917] placeholder-[#9b978e] transition-colors focus:bg-white focus:outline-none',
                                form.invalid('cover_letter')
                                    ? 'border-red-600 focus:border-red-600'
                                    : 'border-[#e5e3dc] focus:border-[#1a1917]',
                            ]"
                            @change="form.validate('cover_letter')"
                        />
                        <p
                            v-if="form.invalid('cover_letter')"
                            class="mt-1.5 text-xs text-red-700"
                        >
                            {{ form.errors.cover_letter }}
                        </p>
                    </div>
                </section>

                <!-- Form Actions with Precognition Processing States -->
                <div
                    class="flex items-center justify-between gap-4 border-t border-[#e5e3dc] pt-6"
                >
                    <button
                        type="button"
                        :disabled="form.processing"
                        class="rounded px-1 py-1 text-sm font-medium text-[#1a1917] transition-opacity hover:opacity-70 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1a1917]/30 disabled:opacity-50"
                        @click="handleDiscard"
                    >
                        Discard changes
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing || form.hasErrors"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-[#1a1917] px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#2f2d2a] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1a1917]/40 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <svg
                            v-if="form.processing"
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
                                stroke-width="3"
                            />
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                            />
                        </svg>
                        <span>{{
                            form.processing ? 'Saving...' : 'Save Changes'
                        }}</span>
                    </button>
                </div>
            </form>

            <!-- Restrained Withdrawal Note -->
            <div
                class="mt-10 flex flex-col justify-between gap-3 border-t border-[#e5e3dc]/60 pt-6 text-xs text-[#6e6b65] sm:flex-row sm:items-center"
            >
                <p>Need to retract your application.</p>
                <button
                    type="button"
                    class="shrink-0 self-start rounded font-medium text-[#6e6b65] underline underline-offset-2 transition-colors hover:text-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-700/30 sm:self-auto"
                    @click="emit('withdraw', application.id)"
                >
                    Delete Application
                </button>
            </div>
        </main>
    </div>
</template>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        transition: none !important;
        animation: none !important;
    }
}
</style>
