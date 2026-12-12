<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';

const props = defineProps({
  position: Object,
  user: {
    type: Object,
    default: () => ({
      name: '',
      email: ''
    })
  }
});

console.log('props', props);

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
  }
).validateFiles();

const emit = defineEmits<{
  (e: 'back'): void;
  (e: 'cancel'): void;
  (e: 'submitted', data: any): void;
}>();

const MAX_FILE_SIZE_MB = 10;
const MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024;

const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFileName = ref<string>('');
const isDragging = ref<boolean>(false);
const clientFileError = ref<string>('');

const resumeError = computed(() => {
  return clientFileError.value || (form.invalid('resume_file') ? form.errors.resume_file : '');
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
  form.resume_file = file;
  selectedFileName.value = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
  form.validate('resume_file');
};

const removeFile = () => {
  clientFileError.value = '';
  form.resume_file = null;
  selectedFileName.value = '';
  if (fileInputRef.value) fileInputRef.value.value = '';
};

const submitApplication = () => {
  if (clientFileError.value) return;

  form.submit({
    onSuccess: (response: any) => {
      router.get(PositionApplicantController.applicationsList.url());
    },
  });
};
</script>

<template>
  <div class="min-h-screen bg-[#fbfaf8] text-[#1a1917] font-sans antialiased selection:bg-[#1a1917] selection:text-white">
    <main class="max-w-2xl mx-auto px-6 py-12">
      <button
        type="button"
        @click="$emit('back')"
        class="inline-flex items-center gap-2 text-sm text-[#73716b] hover:text-[#1a1917] transition-colors mb-8 cursor-pointer focus:outline-none"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Positions at {{ position?.employer.company_profile.company_name }}</span>
      </button>

      <!-- Position Context Header -->
      <section class="mb-10">
        <h1 class="text-3xl font-bold tracking-tight text-[#1a1917] mb-2">
          Application for {{ position?.title }}
        </h1>
        <p class="text-sm text-[#73716b] font-medium mb-4">
          {{ position?.company_name }} · {{ position?.workplace_type }}
        </p>
        <p class="text-sm text-[#5c5a54] leading-relaxed max-w-xl">
          {{ position?.description }}
        </p>
      </section>

      <!-- Application Form -->
      <form @submit.prevent="submitApplication" class="space-y-7" novalidate>
        <!-- Full Name -->
        <div>
          <label for="candidate_name" class="block text-sm font-semibold text-[#1a1917] mb-2">
            Full Name
          </label>
          <input
            id="candidate_name"
            v-model="form.candidate_name"
            @change="form.validate('candidate_name')"
            type="text"
            placeholder="Alexandra Chen"
            class="w-full h-12 px-4 bg-white border rounded-xl text-sm transition-all focus:outline-none"
            :class="form.invalid('candidate_name') ? 'border-red-500 focus:ring-1 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('candidate_name')" class="mt-1.5 text-xs text-red-600">
            {{ form.errors.candidate_name }}
          </p>
        </div>

        <!-- Email Address -->
        <div>
          <label for="email" class="block text-sm font-semibold text-[#1a1917] mb-2">
            Email Address
          </label>
          <input
            id="email"
            v-model="form.email"
            @change="form.validate('email')"
            type="email"
            placeholder="alexandra@example.com"
            class="w-full h-12 px-4 bg-white border rounded-xl text-sm transition-all focus:outline-none"
            :class="form.invalid('email') ? 'border-red-500 focus:ring-1 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('email')" class="mt-1.5 text-xs text-red-600">
            {{ form.errors.email }}
          </p>
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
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
            class="border border-dashed rounded-xl p-8 text-center transition-all cursor-pointer bg-white"
            :class="[
              isDragging ? 'border-[#1a1917] bg-[#f8f7f4]' : 'border-[#d8d5cd] hover:border-[#a8a59e]',
              resumeError ? 'border-red-500' : ''
            ]"
          >
            <div v-if="!selectedFileName" class="flex flex-col items-center justify-center space-y-2.5">
              <div class="w-10 h-10 rounded-full bg-[#f4f2ee] flex items-center justify-center text-[#73716b]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
              </div>
              <p class="text-sm text-[#1a1917]">
                Drop your resume here, or <span class="font-medium underline hover:text-black">browse</span>
              </p>
            </div>

            <!-- Uploaded File Badge -->
            <div v-else class="flex items-center justify-between bg-[#fbfaf8] border border-[#e4e2dd] rounded-lg px-4 py-3 text-left">
              <div class="flex items-center gap-2.5 truncate">
                <svg class="w-5 h-5 text-[#73716b] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-xs font-medium text-[#1a1917] truncate">{{ selectedFileName }}</span>
              </div>
              <button
                type="button"
                @click.stop="removeFile"
                class="text-xs text-[#73716b] hover:text-red-600 transition-colors ml-3 px-1 font-medium"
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
          <div class="flex items-center justify-between mb-2">
            <label for="portfolio_link" class="block text-sm font-semibold text-[#1a1917]">
              Portfolio
            </label>
            <span class="text-xs text-[#8c8983]">Optional</span>
          </div>
          <input
            id="portfolio_link"
            v-model="form.portfolio_link"
            @change="form.validate('portfolio_link')"
            type="url"
            placeholder="https://github.com/username"
            class="w-full h-12 px-4 bg-white border rounded-xl text-sm transition-all focus:outline-none"
            :class="form.invalid('portfolio_link') ? 'border-red-500 focus:ring-1 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('portfolio_link')" class="mt-1.5 text-xs text-red-600">
            {{ form.errors.portfolio_link }}
          </p>
        </div>

        <!-- Introductory Note -->
        <div>
          <label for="cover_letter" class="block text-sm font-semibold text-[#1a1917] mb-2">
            Cover Letter
          </label>
          <textarea
            id="cover_letter"
            v-model="form.cover_letter"
            @change="form.validate('cover_letter')"
            rows="5"
            placeholder="Brief note highlighting your experience with high-load backend architecture, systems design, or reasons you find Nordstream compelling..."
            class="w-full p-4 bg-white border rounded-xl text-sm transition-all focus:outline-none resize-y leading-relaxed"
            :class="form.invalid('cover_letter') ? 'border-red-500 focus:ring-1 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]'"
          ></textarea>
          <p v-if="form.invalid('cover_letter')" class="mt-1.5 text-xs text-red-600">
            {{ form.errors.cover_letter }}
          </p>
        </div>

        <!-- Form Actions (Right Aligned, Solid Borderless Primary Button) -->
        <div class="pt-4 flex items-center justify-end gap-4">
          <button
            type="button"
            @click="$emit('cancel')"
            :disabled="form.processing"
            class="px-5 py-2.5 text-sm font-medium text-[#73716b] hover:text-[#1a1917] transition-colors disabled:opacity-50 cursor-pointer"
          >
            Cancel
          </button>

          <button
            type="submit"
            :disabled="form.processing"
            class="inline-flex items-center justify-center px-6 py-3 text-sm font-medium text-white bg-[#1a1917] hover:bg-[#2d2c28] rounded-xl transition-all active:scale-[0.99] disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2"
          >
            <svg
              v-if="form.processing"
              class="animate-spin -ml-1 mr-2.5 h-4 w-4 text-white"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>{{ form.processing ? 'Submitting Application...' : 'Submit Application' }}</span>
          </button>
        </div>
      </form>
    </main>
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
