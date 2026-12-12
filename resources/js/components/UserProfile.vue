<template>
  <div class="space-y-6">
    <!-- Section 1: User Account & Credentials -->
    <div class="bg-white border border-[#e4e2dd] rounded-xl p-6 sm:p-8 space-y-6 shadow-sm">
      <div>
        <h2 class="text-base font-semibold text-[#1a1917]">User Account & Credentials</h2>
        <p class="text-xs text-[#73716b] mt-0.5">Personal login credentials, profile avatar, and contact information.</p>
      </div>

      <!-- Profile Photo Upload -->
      <div class="flex items-center gap-5 pb-2 border-b border-[#f0eee9]">
        <div class="relative w-16 h-16 rounded-full overflow-hidden bg-[#fbfaf8] border border-[#e4e2dd] flex-shrink-0 flex items-center justify-center">
          <img
            v-if="photoPreview || existingPhotoUrl"
            :src="photoPreview || existingPhotoUrl"
            alt="Profile avatar"
            class="w-full h-full object-cover"
          />
          <svg v-else class="w-7 h-7 text-[#a3a098]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>

        <div class="space-y-1.5">
          <div class="flex items-center gap-3">
            <label
              for="photo"
              class="cursor-pointer inline-flex items-center px-3.5 py-1.5 text-xs font-medium text-[#1a1917] bg-white border border-[#e4e2dd] hover:bg-[#fbfaf8] rounded-lg transition-colors shadow-2xs"
            >
              Upload Photo
            </label>
            <button
              v-if="photoPreview"
              type="button"
              @click="clearSelectedPhoto"
              class="text-xs text-[#73716b] hover:text-red-600 transition-colors"
            >
              Reset
            </button>
          </div>
          <input
            id="photo"
            ref="fileInput"
            type="file"
            accept="image/png, image/jpeg, image/webp"
            class="hidden"
            @change="handlePhotoUpload"
          />
          <p class="text-[11px] text-[#73716b]">JPG, PNG or WEBP. Max 2MB.</p>
          <p v-if="form.invalid('photo')" class="text-xs text-red-600">
            {{ form.errors.photo }}
          </p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <!-- Full Name -->
        <div>
          <label for="name" class="block text-xs font-medium text-[#1a1917] mb-1.5">Full Name</label>
          <input
            id="name"
            v-model="form.name"
            @change="form.validate('name')"
            type="text"
            placeholder="e.g. Alexandre Chen"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('name')" class="mt-1 text-xs text-red-600">
            {{ form.errors.name }}
          </p>
        </div>

        <!-- Email Address -->
        <div>
          <label for="email" class="block text-xs font-medium text-[#1a1917] mb-1.5">Email Address</label>
          <input
            id="email"
            v-model="form.email"
            @change="form.validate('email')"
            type="email"
            placeholder="alexandre@fullwing.cloud"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('email')" class="mt-1 text-xs text-red-600">
            {{ form.errors.email }}
          </p>
        </div>

        <!-- Phone Number -->
        <div>
          <label for="phone_number" class="block text-xs font-medium text-[#1a1917] mb-1.5">Phone Number</label>
          <input
            id="phone_number"
            v-model="form.phone_number"
            @change="form.validate('phone_number')"
            type="tel"
            placeholder="+234 802 345 6789"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('phone_number') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('phone_number')" class="mt-1 text-xs text-red-600">
            {{ form.errors.phone_number }}
          </p>
        </div>

        <!-- Location -->
        <div>
          <label for="location" class="block text-xs font-medium text-[#1a1917] mb-1.5">Location</label>
          <input
            id="location"
            v-model="form.location"
            @change="form.validate('location')"
            type="text"
            placeholder="e.g. Lagos, Nigeria"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('location') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('location')" class="mt-1 text-xs text-red-600">
            {{ form.errors.location }}
          </p>
        </div>
      </div>
    </div>

    <!-- Section 2: Professional Details -->
    <div class="bg-white border border-[#e4e2dd] rounded-xl p-6 sm:p-8 space-y-6 shadow-sm">
      <div>
        <h2 class="text-base font-semibold text-[#1a1917]">Professional Profile</h2>
        <p class="text-xs text-[#73716b] mt-0.5">Highlight your industry focus, skills, portfolio, and career background.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <!-- Industry -->
        <div>
          <label for="industry" class="block text-xs font-medium text-[#1a1917] mb-1.5">Industry</label>
          <select
            id="industry"
            v-model="form.industry"
            @change="form.validate('industry')"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('industry') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          >
            <option value="" disabled>Select an industry</option>
            <option v-for="category in jobCategories" :key="category" :value="category">
              {{ category }}
            </option>
          </select>
          <p v-if="form.invalid('industry')" class="mt-1 text-xs text-red-600">
            {{ form.errors.industry }}
          </p>
        </div>

        <!-- Portfolio URL -->
        <div>
          <label for="portfolio_url" class="block text-xs font-medium text-[#1a1917] mb-1.5">Portfolio / Website URL</label>
          <input
            id="portfolio_url"
            v-model="form.portfolio_url"
            @change="form.validate('portfolio_url')"
            type="url"
            placeholder="https://yourportfolio.com"
            class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
            :class="form.invalid('portfolio_url') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
          />
          <p v-if="form.invalid('portfolio_url')" class="mt-1 text-xs text-red-600">
            {{ form.errors.portfolio_url }}
          </p>
        </div>
      </div>

      <!-- Skills (JSON Array Tag Input) -->
      <div>
        <label for="skills_input" class="block text-xs font-medium text-[#1a1917] mb-1.5">Skills</label>
        <div
          class="w-full px-3 py-2 bg-white border rounded-lg text-sm transition-colors focus-within:ring-1 flex flex-wrap items-center gap-2"
          :class="form.invalid('skills') ? 'border-red-500 focus-within:border-red-500 focus-within:ring-red-500' : 'border-[#e4e2dd] focus-within:border-[#1a1917] focus-within:ring-[#1a1917]'"
        >
          <span
            v-for="(skill, index) in form.skills"
            :key="index"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-[#fbfaf8] text-[#1a1917] border border-[#e4e2dd]"
          >
            {{ skill }}
            <button
              type="button"
              @click="removeSkill(index)"
              class="text-[#73716b] hover:text-red-600 focus:outline-none"
              aria-label="Remove skill"
            >
              &times;
            </button>
          </span>

          <input
            id="skills_input"
            v-model="newSkill"
            @keydown.enter.prevent="addSkill"
            @keydown.,.prevent="addSkill"
            type="text"
            placeholder="Type a skill and press Enter..."
            class="flex-1 min-w-[160px] bg-transparent border-none p-1 text-sm focus:outline-none focus:ring-0"
          />
        </div>
        <p class="mt-1 text-[11px] text-[#73716b]">Press Enter or comma to add a skill.</p>
        <p v-if="form.invalid('skills')" class="mt-1 text-xs text-red-600">
          {{ form.errors.skills }}
        </p>
      </div>

      <!-- Bio -->
      <div>
        <label for="bio" class="block text-xs font-medium text-[#1a1917] mb-1.5">Professional Bio</label>
        <textarea
        spellcheck="false"
          id="bio"
          v-model="form.bio"
          @change="form.validate('bio')"
          rows="3"
          placeholder="Write a concise summary about yourself, your expertise, and career goals..."
          class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
          :class="form.invalid('bio') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
        ></textarea>
        <p v-if="form.invalid('bio')" class="mt-1 text-xs text-red-600">
          {{ form.errors.bio }}
        </p>
      </div>

      <!-- Work Experience -->
      <div>
        <label for="work_experience" class="block text-xs font-medium text-[#1a1917] mb-1.5">Work Experience</label>
        <textarea
            spellcheck="false"
          id="work_experience"
          v-model="form.work_experience"
          @change="form.validate('work_experience')"
          rows="5"
          placeholder="Detail your previous roles, responsibilities, and notable achievements..."
          class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-sm transition-colors focus:outline-none focus:ring-1"
          :class="form.invalid('work_experience') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-[#1a1917]'"
        ></textarea>
        <p v-if="form.invalid('work_experience')" class="mt-1 text-xs text-red-600">
          {{ form.errors.work_experience }}
        </p>
      </div>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { ref, computed } from 'vue';

const props = defineProps<{
  form: any;
  jobCategories: string[];
  existingPhotoPath?: string | null;
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const photoPreview = ref<string | null>(null);
const newSkill = ref('');

const existingPhotoUrl = computed(() => {
  if (!props.existingPhotoPath) return undefined;
  return props.existingPhotoPath;
});

const handlePhotoUpload = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;

  props.form.photo = file;
  props.form.validate('photo');

  const reader = new FileReader();
  reader.onload = (e) => {
    photoPreview.value = e.target?.result as string;
  };
  reader.readAsDataURL(file);
};

const clearSelectedPhoto = () => {
  props.form.photo = null;
  photoPreview.value = null;
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

const addSkill = () => {
  const trimmed = newSkill.value.trim().replace(/,$/, '');
  if (!trimmed) return;

  if (!Array.isArray(props.form.skills)) {
    props.form.skills = [];
  }

  if (!props.form.skills.includes(trimmed)) {
    props.form.skills.push(trimmed);
    props.form.validate('skills');
  }
  newSkill.value = '';
};

const removeSkill = (index: number) => {
  props.form.skills.splice(index, 1);
  props.form.validate('skills');
};
</script>