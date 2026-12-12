<template>
  <div class="min-h-screen bg-[#fbfaf8] font-['Open_Sans',sans-serif] text-[#1a1917] flex flex-col justify-center items-center p-4 sm:p-6 antialiased selection:bg-neutral-900 selection:text-white">
    <Notification/>
    <main class="w-full max-w-[580px] bg-white border border-[#e4e2dd] rounded-2xl shadow-xl shadow-stone-200/40 p-6 sm:p-9 overflow-hidden relative transition-all duration-300">

      <!-- Brand Header & Refined Step Tracker -->
      <header class="mb-7 flex items-center justify-between pb-5 border-b border-[#f3f1ec]">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-neutral-900 flex items-center justify-center text-white shrink-0 shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </div>
          <span class="text-xl font-bold tracking-tight text-neutral-900">Fullwing</span>
        </div>
        <div class="flex items-center gap-3">
          <span class="text-xs font-medium text-[#8c887f]">
            Step {{ currentStep }} of {{ totalSteps }}
          </span>
          <div class="flex items-center gap-1.5" aria-label="Step progress" role="progressbar" :aria-valuenow="currentStep" aria-valuemin="1" :aria-valuemax="totalSteps">
            <span
              v-for="step in totalSteps"
              :key="step"
              :class="[
                'h-1.5 rounded-full transition-all duration-300',
                currentStep === step ? 'w-5 bg-neutral-900' : currentStep > step ? 'w-2 bg-neutral-400' : 'w-1.5 bg-[#e4e2dd]'
              ]"
            />
          </div>
        </div>
      </header>


      <div class="relative overflow-hidden">
        <Transition :name="transitionName" mode="out-in">


          <div v-if="currentStep === 1" key="step-1" class="w-full">
            <div class="mb-6">
              <h1 class="text-2xl font-semibold tracking-tight text-neutral-900 mb-1">
                Complete your Company profile
              </h1>
            </div>

            <form @submit.prevent="wizardStore.nextStep()" novalidate class="space-y-5">

              <div>
                <label class="block text-sm font-medium text-neutral-800 mb-2">
                  Company Logo
                </label>
                <div class="flex items-center gap-4">
                  <!-- Photo Preview Box -->
                  <div class="w-16 h-16 rounded-xl border-2 border-dashed border-[#e4e2dd] bg-neutral-50 flex items-center justify-center shrink-0 overflow-hidden relative">
                    <img
                      v-if="formData.companyPhoto"
                      :src="formData.companyPhoto"
                      alt="Profile preview"
                      class="w-full h-full object-cover"
                    />
                    <svg
                      v-else
                      class="w-5 h-5 text-neutral-400"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="1.8"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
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
                        class="h-9 px-3.5 rounded-lg border border-[#e4e2dd] hover:border-neutral-900 bg-white text-xs font-semibold text-neutral-900 transition-colors shadow-sm"
                      >
                        Upload Photo
                      </button>
                      <button
                        v-if="formData.companyPhoto"
                        type="button"
                        @click="wizardStore.removePhoto()"
                        class="h-9 px-2.5 text-xs text-neutral-500 hover:text-red-600 transition-colors"
                      >
                        Remove
                      </button>
                    </div>
                    <p class="text-xs text-[#8c887f] mt-1">
                      Square JPG, PNG, or GIF. Max 5MB.
                    </p>
                  </div>
                </div>
              </div>



                       <div>
                <label for="name" class="block text-sm font-medium text-neutral-800 mb-1.5">
                  Company Name <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  <input
                    id="name"
                    v-model="formData.companyName"
                    type="text"
                    placeholder="Nnewwi , Anambra"
                    :class="[
                      'w-full h-11 pl-10 pr-4 rounded-xl border bg-white text-sm placeholder-neutral-400 focus:outline-none transition-colors',
                      formData.errors.companyName
                        ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                        : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900'
                    ]"
                  />
                </div>
                <p v-if="formData.errors.companyName" class="text-xs text-red-600 mt-1">
                  {{ formData.errors.companyName }}
                </p>
              </div>



              <!-- Short Bio -->
              <div>
                <div class="flex items-center justify-between mb-1.5">
                  <label for="bio" class="block text-sm font-medium text-neutral-800">
                    Company Description<span class="text-red-500">*</span>
                  </label>
                  <span class="text-xs text-[#8c887f]">
                    {{ formData.companyDescription.length }} / 160
                  </span>
                </div>
                <textarea
                  id="bio"
                  v-model="formData.companyDescription"
                  maxlength="160"
                  rows="3"
                  placeholder="A quick summary of what you build, specialize in, or care about..."
                  :class="[
                    'w-full p-3 rounded-xl border bg-white text-sm placeholder-neutral-400 focus:outline-none transition-colors resize-none',
                    formData.errors.companyDescription
                      ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                      : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900'
                  ]"
                ></textarea>
                <p v-if="formData.errors.companyDescription" class="text-xs text-red-600 mt-1">
                  {{ formData.errors.companyDescription}}
                </p>
              </div>

              <!-- Forward CTA -->
              <div class="pt-2 flex justify-end">
                <button
                  type="submit"
                  class="h-11 px-6 text-sm font-semibold rounded-xl bg-neutral-900 hover:bg-black text-white transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm"
                >
                  <span>Continue</span>
                  <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                </button>
              </div>
            </form>
          </div>

          <!-- STEP 3: Social Links & Portfolio -->
          <div v-else-if="currentStep === 2" key="step-2" class="w-full">


              <div>
                <label for="location" class="block text-sm font-medium text-neutral-800 mb-1.5">
                  Primary Location <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  <input
                    id="location"
                    v-model="formData.companyLocation"
                    type="text"
                    placeholder="Nnewwi , Anambra"
                    :class="[
                      'w-full h-11 pl-10 pr-4 rounded-xl border bg-white text-sm placeholder-neutral-400 focus:outline-none transition-colors',
                      formData.errors.companyLocation
                        ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                        : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900'
                    ]"
                  />
                </div>
                <p v-if="formData.errors.companyLocation" class="text-xs text-red-600 mt-1">
                  {{ formData.errors.companyLocation }}
                </p>
              </div>
            <div class="mb-6">
              <h1 class="text-2xl font-semibold tracking-tight text-neutral-900 mb-1">
                Links &amp; presence
              </h1>
            </div>

            <form @submit.prevent="onFinalSubmit" novalidate class="space-y-5">
              <!-- Portfolio / Personal Website -->
              <div>
                <label for="portfolio" class="block text-sm font-medium text-neutral-800 mb-1.5">
                  Company Website <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                  </div>
                  <input
                    id="portfolio"
                    v-model="formData.companyWebsite"
                    type="url"
                    placeholder="https://yoursite.com"
                    :class="[
                      'w-full h-11 pl-10 pr-4 rounded-xl border bg-white text-sm placeholder-neutral-400 focus:outline-none transition-colors',
                     formData.errors.companyWebsite
                        ? 'border-red-500 focus:border-red-600 focus:ring-1 focus:ring-red-600'
                        : 'border-[#e4e2dd] focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900'
                    ]"
                  />
                </div>
                <p v-if="formData.errors.companyWebsite" class="text-xs text-red-600 mt-1">
                  {{ formData.errors.companyWebsite }}
                </p>
              </div>
              <!-- Action Bar (Back + Complete) -->
              <div class="pt-3 flex items-center justify-between border-t border-[#f3f1ec]">
                <button
                  type="button"
                  @click="wizardStore.prevStep()"
                  class="h-11 px-4 text-sm font-semibold rounded-xl border border-[#e4e2dd] hover:border-neutral-900 bg-white text-neutral-800 transition-colors flex items-center gap-1.5"
                >
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                  </svg>
                  <span>Back</span>
                </button>

                <button
                  type="submit"
                  :disabled="isSubmitting"
                  class="h-11 px-6 text-sm font-semibold rounded-xl bg-neutral-900 hover:bg-black text-white transition-all duration-150 active:scale-[0.99] flex items-center justify-center gap-2 shadow-sm disabled:opacity-75 disabled:cursor-not-allowed"
                >
                  <span>Complete Setup</span>
                  <svg v-if="isSubmitting" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <svg v-else class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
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
import { ref } from 'vue';
import { storeToRefs } from 'pinia';
import { useProfileWizardStore } from '@/stores/employer-profile';
import Notification from "@/components/Notification.vue";

const wizardStore = useProfileWizardStore();

const {
  currentStep,
  totalSteps,
  transitionName,
  isSubmitting,
  formData,
//   industries,
} = storeToRefs(wizardStore);

console.log(formData)
// DOM refs
const fileInputRef = ref<HTMLInputElement | null>(null);

// Photo upload delegate
const onFileSelected = (e: Event) => {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (file) {
    wizardStore.setPhoto(file);
  }
};



const handleStep2Submit = () => {
  wizardStore.nextStep();
};

const onFinalSubmit = async () => {
  const result = await wizardStore.submitSetup();
};
</script>

<style scoped>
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
