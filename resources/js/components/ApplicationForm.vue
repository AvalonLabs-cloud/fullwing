<script setup lang="ts">
import { ref, computed } from 'vue';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';

const props = defineProps({
    position: Object,
    user: {
        type: Object,
        default: () => ({
            name: '',
            email: '',
        }),
    },
});

type PositionApplicantForm = {
    candidate_name: string;
    email: string;
    resume_file: File | null;
    portfolio_link: string;
    cover_letter: string;
};

const form = useForm<PositionApplicantForm>(
    'post',
    PositionApplicantController.store.url(Number(props?.position?.id)),
    {
        candidate_name: props?.user?.name ?? '',
        email: props?.user?.email ?? '',
        resume_file: null,
        portfolio_link: '',
        cover_letter: '',
    },
).validateFiles();

const emit = defineEmits<{
    (e: 'back'): void;
    (e: 'cancel'): void;
    (e: 'submitted', data: any): void;
}>();

const MAX_FILE_SIZE_MB = 30;
const MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024;

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFileName = ref<string>('');
const isDragging = ref<boolean>(false);
const clientFileError = ref<string>('');

const uploadProgress = ref<number | null>(null);
const isSubmitting = ref<boolean>(false);
const submitError = ref<string>('');
const serverErrors = ref<Record<string, string[]>>({});

const isBusy = computed(() => isSubmitting.value);

const setFormErrors = (errors: Record<string, string[] | string>) => {
    serverErrors.value = Object.fromEntries(
        Object.entries(errors).map(([key, value]) => [
            key,
            Array.isArray(value) ? value : [value],
        ]),
    );

    const formWithSetErrors = form as unknown as {
        setErrors?: (errs: Record<string, string[]>) => void;
    };
    formWithSetErrors.setErrors?.(serverErrors.value);
};

const clearFormErrors = () => {
    serverErrors.value = {};

    const formWithClearErrors = form as unknown as {
        clearErrors?: () => void;
    };
    formWithClearErrors.clearErrors?.();
};

const fieldError = (field: keyof PositionApplicantForm): string => {
    return (
        serverErrors.value[field]?.[0] ||
        (form.invalid(field) ? (form.errors[field] as string) : '')
    );
};

const resumeError = computed(() => {
    return clientFileError.value || fieldError('resume_file');
});

const triggerFilePicker = () => {
    fileInputRef.value?.click();
};

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        validateAndAssignFile(target.files[0]);
    }
};

const handleDrop = (event: DragEvent) => {
    isDragging.value = false;
    if (event.dataTransfer?.files && event.dataTransfer.files[0]) {
        validateAndAssignFile(event.dataTransfer.files[0]);
    }
};

const validateFile = (file: File): string => {
    if (file.size > MAX_FILE_SIZE_BYTES) {
        return `File is too large (${(file.size / 1024 / 1024).toFixed(2)} MB). Maximum allowed size is ${MAX_FILE_SIZE_MB} MB.`;
    }

    return '';
};

const validateAndAssignFile = (file: File) => {
    const error = validateFile(file);

    if (error) {
        clientFileError.value = error;
        form.resume_file = null;
        selectedFileName.value = '';
        if (fileInputRef.value) fileInputRef.value.value = '';
        return;
    }

    clientFileError.value = '';
    delete serverErrors.value.resume_file;
    form.resume_file = file;
    selectedFileName.value = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
    form.validate('resume_file');
};

const removeFile = () => {
    clientFileError.value = '';
    delete serverErrors.value.resume_file;
    form.resume_file = null;
    selectedFileName.value = '';
    if (fileInputRef.value) fileInputRef.value.value = '';
};

const submitApplication = async () => {
    const url = PositionApplicantController.store.url(Number(props?.position?.id));

    if (clientFileError.value) {
        submitError.value = clientFileError.value;
        return;
    }

    if (isSubmitting.value) return;

    submitError.value = '';
    clearFormErrors();
    isSubmitting.value = true;
    uploadProgress.value = 0;

    try {
        const formData = new FormData();
        formData.append('candidate_name', form.candidate_name);
        formData.append('email', form.email);

        if (form.resume_file) {
            formData.append('resume_file', form.resume_file);
        }

        formData.append('portfolio_link', form.portfolio_link ?? '');
        formData.append('cover_letter', form.cover_letter ?? '');

        const response = await axios.post(url, formData, {
            timeout: 180000,
            onUploadProgress: (event) => {
                if (event.total) {
                    uploadProgress.value = Math.round((event.loaded * 100) / event.total);
                }
            },
        });

        emit('submitted', response.data);
        router.get(PositionApplicantController.applicationsList.url());
    } catch (error: any) {
        console.error('Application upload failed:', error);

        if (error?.response?.status === 422 && error.response.data?.errors) {
            setFormErrors(error.response.data.errors);
        } else {
            submitError.value =
                error?.response?.data?.message ||
                error?.message ||
                'Something went wrong while uploading your application. Please try again.';
        }
    } finally {
        isSubmitting.value = false;
        uploadProgress.value = null;
    }
};
</script>

<template>
    <div
        class="min-h-screen bg-[#fbfaf8] font-sans text-[#1a1917] antialiased selection:bg-[#1a1917] selection:text-white"
    >
        <main class="mx-auto max-w-2xl px-6 py-12">
         
            <p
                v-if="submitError"
                class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700"
            >
                {{ submitError }}
            </p>

            <button
                type="button"
                @click="$emit('back')"
                class="mb-8 inline-flex cursor-pointer items-center gap-2 text-sm text-[#73716b] transition-colors hover:text-[#1a1917] focus:outline-none"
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
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"
                    />
                </svg>
                <span>Positions at {{ position?.employer.company_profile.company_name }}</span>
            </button>

            <!-- Position Context Header -->
            <section class="mb-10">
                <h1 class="mb-2 text-3xl font-bold tracking-tight text-[#1a1917]">
                    Application for {{ position?.title }}
                </h1>
                <p class="mb-4 text-sm font-medium text-[#73716b]">
                    {{ position?.company_name }} · {{ position?.workplace_type }}
                </p>
                <p class="max-w-xl text-sm leading-relaxed text-[#5c5a54]">
                    {{ position?.description }}
                </p>
            </section>

            <!-- Application Form -->
            <form @submit.prevent="submitApplication" class="space-y-7" novalidate>
                <!-- Full Name -->
                <div>
                    <label for="candidate_name" class="mb-2 block text-sm font-semibold text-[#1a1917]">
                        Full Name
                    </label>
                    <input
                        id="candidate_name"
                        v-model="form.candidate_name"
                        @change="
                            delete serverErrors.candidate_name;
                            form.validate('candidate_name');
                        "
                        type="text"
                        placeholder="Alexandra Chen"
                        class="h-12 w-full rounded-xl border bg-white px-4 text-sm transition-all focus:outline-none"
                        :class="
                            fieldError('candidate_name')
                                ? 'border-red-500 focus:ring-1 focus:ring-red-500'
                                : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'
                        "
                    />
                    <p v-if="fieldError('candidate_name')" class="mt-1.5 text-xs text-red-600">
                        {{ fieldError('candidate_name') }}
                    </p>
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#1a1917]">
                        Email Address
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        @change="
                            delete serverErrors.email;
                            form.validate('email');
                        "
                        type="email"
                        placeholder="alexandra@example.com"
                        class="h-12 w-full rounded-xl border bg-white px-4 text-sm transition-all focus:outline-none"
                        :class="
                            fieldError('email')
                                ? 'border-red-500 focus:ring-1 focus:ring-red-500'
                                : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'
                        "
                    />
                    <p v-if="fieldError('email')" class="mt-1.5 text-xs text-red-600">
                        {{ fieldError('email') }}
                    </p>
                </div>

                <!-- Resume -->
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label class="block text-sm font-semibold text-[#1a1917]">
                            Resume
                        </label>
                        <span class="text-xs text-[#8c8983]">Any format, up to {{ MAX_FILE_SIZE_MB }} MB</span>
                    </div>

                    <input
                        ref="fileInputRef"
                        type="file"
                        class="hidden"
                        @change="handleFileSelect"
                    />

                    <!-- Dropzone -->
                    <div
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop"
                        @click="triggerFilePicker"
                        class="cursor-pointer rounded-xl border border-dashed bg-white p-8 text-center transition-all"
                        :class="[
                            isDragging
                                ? 'border-[#1a1917] bg-[#f8f7f4]'
                                : 'border-[#d8d5cd] hover:border-[#a8a59e]',
                            resumeError ? 'border-red-500' : '',
                        ]"
                    >
                        <div
                            v-if="!selectedFileName"
                            class="flex flex-col items-center justify-center space-y-2.5"
                        >
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f4f2ee] text-[#73716b]">
                                <svg
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.75"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                    />
                                </svg>
                            </div>
                            <p class="text-sm text-[#1a1917]">
                                Drop your resume here, or
                                <span class="font-medium underline hover:text-black">browse</span>
                            </p>
                        </div>

                        <!-- Uploaded File Badge -->
                        <div
                            v-else
                            class="flex items-center justify-between rounded-lg border border-[#e4e2dd] bg-[#fbfaf8] px-4 py-3 text-left"
                        >
                            <div class="flex items-center gap-2.5 truncate">
                                <svg
                                    class="h-5 w-5 flex-shrink-0 text-[#73716b]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.75"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    />
                                </svg>
                                <span class="truncate text-xs font-medium text-[#1a1917]">{{ selectedFileName }}</span>
                            </div>
                            <button
                                type="button"
                                @click.stop="removeFile"
                                class="ml-3 px-1 text-xs font-medium text-[#73716b] transition-colors hover:text-red-600"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                    <p v-if="resumeError" class="mt-1.5 text-xs text-red-600">
                        {{ resumeError }}
                    </p>
                </div>

                <!-- Portfolio or GitHub -->
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="portfolio_link" class="block text-sm font-semibold text-[#1a1917]">
                            Portfolio
                        </label>
                        <span class="text-xs text-[#8c8983]">Optional</span>
                    </div>
                    <input
                        id="portfolio_link"
                        v-model="form.portfolio_link"
                        @change="
                            delete serverErrors.portfolio_link;
                            form.validate('portfolio_link');
                        "
                        type="url"
                        placeholder="https://github.com/username"
                        class="h-12 w-full rounded-xl border bg-white px-4 text-sm transition-all focus:outline-none"
                        :class="
                            fieldError('portfolio_link')
                                ? 'border-red-500 focus:ring-1 focus:ring-red-500'
                                : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'
                        "
                    />
                    <p v-if="fieldError('portfolio_link')" class="mt-1.5 text-xs text-red-600">
                        {{ fieldError('portfolio_link') }}
                    </p>
                </div>

                <!-- Introductory Note -->
                <div>
                    <label for="cover_letter" class="mb-2 block text-sm font-semibold text-[#1a1917]">
                        Cover Letter
                    </label>
                    <textarea
                        id="cover_letter"
                        v-model="form.cover_letter"
                        @change="
                            delete serverErrors.cover_letter;
                            form.validate('cover_letter');
                        "
                        rows="5"
                        placeholder="Brief note highlighting your experience with high-load backend architecture, systems design, or reasons you find Nordstream compelling..."
                        class="w-full resize-y rounded-xl border bg-white p-4 text-sm leading-relaxed transition-all focus:outline-none"
                        :class="
                            fieldError('cover_letter')
                                ? 'border-red-500 focus:ring-1 focus:ring-red-500'
                                : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'
                        "
                    ></textarea>
                    <p v-if="fieldError('cover_letter')" class="mt-1.5 text-xs text-red-600">
                        {{ fieldError('cover_letter') }}
                    </p>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-4 pt-4">
                    <button
                        type="button"
                        @click="$emit('cancel')"
                        :disabled="isBusy"
                        class="cursor-pointer px-5 py-2.5 text-sm font-medium text-[#73716b] transition-colors hover:text-[#1a1917] disabled:opacity-50"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="isBusy"
                        class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#1a1917] px-6 py-3 text-sm font-medium text-white transition-all hover:bg-[#2d2c28] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <svg
                            v-if="isBusy"
                            class="mr-2.5 -ml-1 h-4 w-4 animate-spin text-white"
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
                        <span>
                            {{ isBusy ? 'Submitting Application...' : 'Submit Application' }}
                        </span>
                    </button>
                </div>
                
            </form>
            

        </main>
           <!-- Upload Progress -->
            <div
                v-if="uploadProgress !== null"
                class="mb-6 rounded-xl border border-[#e4e2dd] bg-white px-4 py-3"
            >
                <div class="mb-1.5 flex items-center justify-between text-xs text-[#5c5a54]">
                    <span>Uploading application...</span>
                    <span class="font-medium tabular-nums text-[#1a1917]">{{ uploadProgress }}%</span>
                </div>
                <progress
                    :value="uploadProgress"
                    max="100"
                    class="h-2 w-full overflow-hidden rounded-full [&::-webkit-progress-bar]:bg-[#f4f2ee] [&::-webkit-progress-value]:bg-[#1a1917] [&::-moz-progress-bar]:bg-[#1a1917]"
                >
                    {{ uploadProgress }}%
                </progress>
            </div>
    </div>
</template>

<style scoped>
/* Accessibility: Honor reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
