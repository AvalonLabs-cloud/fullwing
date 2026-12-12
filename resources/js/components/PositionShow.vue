<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Pagination from './Pagination.vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController.js';
import PositionController from '@/actions/App/Http/Controllers/PositionController.js';

export interface Candidate {
  id: string | number;
  initials: string;
  candidate_name: string;
  email: string;
  location: string;
  applied_at: string;
  experience_years: number;
  competencies: string;
  position?: {
    title: string;
  };
}

export interface JobDetail {
  id: string | number;
  title: string;
  description: string;
  employment_type: string;
  workplace_type: string;
  location: string;
  salary_range?: string;
  min_salary?: string | number | null;
  max_salary?: string | number | null;
  posted_at: string;
  requirements?: string[];
}

interface PaginatedApplicants {
  data: Candidate[];
  links?: unknown[];
  total?: number;
}

interface Props {
  job: JobDetail;
  initialApplicants?: Candidate[];
  type?: 'employer' | 'job_seeker';
  applicants?: PaginatedApplicants;
}

const props = withDefaults(defineProps<Props>(), {
  type: 'employer',
  applicants: () => ({ data: [], links: [] }),
});

const emit = defineEmits<{
  (e: 'back'): void;
  (e: 'share', job: JobDetail): void;
  (e: 'select-candidate', candidate: Candidate): void;
  (e: 'edit-job', job: JobDetail): void;
  (e: 'duplicate-job', job: JobDetail): void;
  (e: 'close-job', job: JobDetail): void;
  (e: 'delete-job', job: string|number): void;
}>();

const showManageMenu = ref(false);
const searchQuery = ref('');

const hasCompensation = computed(
  () => Boolean(props.job?.min_salary || props.job?.max_salary || props.job?.salary_range)
);

const formattedCompensation = computed(() => {
  if (props.job?.min_salary && props.job?.max_salary) {
    return `${props.job.min_salary} – ${props.job.max_salary}`;
  }
  return props.job?.min_salary || props.job?.max_salary || props.job?.salary_range || '';
});

const applicantRows = computed(() => props.applicants?.data ?? []);



const filteredApplicants = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return applicantRows.value;

  return applicantRows.value.filter((candidate) => {
    const haystack = [
      candidate.candidate_name,
      candidate.email,
      candidate.location,
      candidate.competencies,
      candidate.position?.title,
    ]
      .filter(Boolean)
      .join(' ')
      .toLowerCase();

    return haystack.includes(q);
  });
});

const totalApplicantsCount = computed(
  () => props.applicants?.total ?? applicantRows.value.length
);

const handleAction = (action: 'edit' | 'duplicate' | 'close' | 'delete') => {
  showManageMenu.value = false;
  if (action === 'edit') emit('edit-job', props.job);
  if (action === 'delete') emit('delete-job', props.job.id);
};

const goToCandidate = (candidate: Candidate) => {
  emit('select-candidate', candidate);
  router.get(PositionApplicantController.show.url(candidate.id));
};

const applyToJob = (id: number) => {
  if (props.type === 'employer') {
    showManageMenu.value = !showManageMenu.value;
    return;
  }
  router.get(PositionApplicantController.JobSeekerApplicationPage.url(Number(id)));
};

const editJob = (id : number) => {
        router.get(PositionController.edit.url(id))
}

const viewCandidateRecommendation = (id: string | number) => {
    router.get(PositionApplicantController.candidateReccomendations.url(Number(id)));
};
</script>

<style scoped>
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
</style>

<template>
  <div class="min-h-screen bg-[#fbfaf8] text-[#1a1917] font-['Open_Sans',sans-serif] antialiased p-4 sm:p-6 lg:p-8">
    <div class="max-w-6xl mx-auto space-y-6">
      <!-- Requisition Details Overview Card -->
      <section class="bg-white border border-[#e4e2dd] rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6 pb-6 border-b border-[#f0eee9]">
          <div class="space-y-2.5 max-w-3xl">
            <span class="inline-flex items-center text-xs font-medium text-neutral-400">
              Posted {{ job.posted_at }}
            </span>

            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-neutral-900">
              {{ job.title }}
            </h1>

            <p class="text-sm sm:text-base text-neutral-600 leading-relaxed">
              {{ job.description }}
            </p>
          </div>

          <!-- Primary Action / Employer Manage Menu -->
          <div class="relative shrink-0 self-start flex items-center gap-2.5">
            <button
              v-if="type === 'employer'"
              type="button"
              @click="viewCandidateRecommendation(job.id)"
              class="h-10 px-4 rounded-xl border border-[#e4e2dd] bg-white hover:bg-neutral-50 text-neutral-900 text-xs sm:text-sm font-semibold transition-all duration-150 active:scale-[0.99] flex items-center gap-2 shadow-xs cursor-pointer"
            >
              <span>View Candidate Recommendation</span>
            </button>

            <button
              type="button"
              @click="applyToJob(Number(job.id))"
              class="h-10 px-4 sm:px-5 rounded-xl bg-neutral-900 hover:bg-black text-white text-xs sm:text-sm font-semibold transition-all duration-150 active:scale-[0.99] flex items-center gap-2 shadow-xs cursor-pointer"
            >
              <span>{{ type === 'employer' ? 'Manage Post' : 'Apply Now' }}</span>
              <svg
                v-if="type === 'employer'"
                class="w-3.5 h-3.5 text-neutral-300 transition-transform duration-150"
                :class="{ 'rotate-180': showManageMenu }"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div
              v-if="showManageMenu && type === 'employer'"
              class="absolute ms-5 right-0 top-full mt-2 w-44 bg-white border border-[#e4e2dd] translate-x-10 rounded-xl shadow-md py-1.5 z-20"
            >
              <button
                type="button"
                @click="editJob(Number(job.id))"
                class="w-full text-left px-4 py-2 text-xs sm:text-sm text-neutral-800 hover:bg-neutral-50 flex items-center gap-2.5 cursor-pointer"
              >
                <svg class="w-4 h-4 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Requisition
              </button>

              <div class="my-1 border-t border-[#f0eee9]" />

              <button
                type="button"
                @click="handleAction('delete')"
                class="w-full text-left px-4 py-2 text-xs sm:text-sm text-red-600 hover:bg-red-50 flex items-center gap-2.5 cursor-pointer"
              >
                <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Delete Role
              </button>
            </div>
          </div>
        </div>

        <!-- Role Metadata Grid -->
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 pt-6">
          <div class="space-y-1">
            <dt class="text-xs font-medium text-neutral-400">Employment Type</dt>
            <dd class="text-sm font-semibold text-neutral-900">{{ job.employment_type }}</dd>
          </div>

          <div class="space-y-1">
            <dt class="text-xs font-medium text-neutral-400">Location & Work Mode</dt>
            <dd class="text-sm font-semibold text-neutral-900">
              {{ job.workplace_type }} · {{ job.location }}
            </dd>
          </div>

          <div v-if="hasCompensation" class="space-y-1">
            <dt class="text-xs font-medium text-neutral-400">Compensation</dt>
            <dd class="text-sm font-semibold text-neutral-900">{{ formattedCompensation }}</dd>
          </div>
        </dl>

        <!-- Key Requirements -->
        <div v-if="job.requirements?.length" class="mt-6 pt-6 border-t border-[#f0eee9]">
          <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-500 mb-3">
            Key Requirements
          </h2>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="(req, idx) in job.requirements"
              :key="idx"
              class="text-xs font-medium text-neutral-700 bg-neutral-100/80 border border-[#e4e2dd] px-3 py-1 rounded-lg"
            >
              {{ req }}
            </span>
          </div>
        </div>
      </section>

      <!-- Applicants Pipeline Section (Employer View) -->
      <section v-if="type === 'employer'" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
          <h2 class="text-lg font-bold text-neutral-900 tracking-tight flex items-center gap-2.5">
            <span>Applicants</span>
            <span class="text-xs font-semibold text-neutral-600 bg-neutral-100 border border-[#e4e2dd] px-2.5 py-0.5 rounded-full">
              {{ totalApplicantsCount }}
            </span>
          </h2>

          <!-- Search Input -->
          <div class="relative w-full sm:w-72">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-neutral-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search name, email, location, skills..."
              class="w-full h-9 pl-9 pr-3 rounded-xl border border-[#e4e2dd] bg-white text-xs sm:text-sm text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 transition-all"
            />
          </div>
        </div>

        <!-- Applicants Table -->
        <div class="bg-white border border-[#e4e2dd] rounded-2xl overflow-hidden shadow-xs">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-[#e4e2dd] bg-neutral-50/70 text-[11px] font-bold uppercase tracking-wider text-neutral-500">
                  <th scope="col" class="py-3.5 px-4 sm:px-6">Candidate</th>
                  <th scope="col" class="py-3.5 px-4">Position & Applied</th>
                  <th scope="col" class="py-3.5 px-4 hidden md:table-cell">Experience & Skills</th>
                  <th scope="col" class="py-3.5 px-4 sm:px-6 text-right">Details</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-[#f0eee9] text-xs sm:text-sm">
                <tr
                  v-for="candidate in filteredApplicants"
                  :key="candidate.id"
                  @click="goToCandidate(candidate)"
                  class="group hover:bg-neutral-50/90 cursor-pointer transition-colors"
                >
                  <td class="py-4 px-4 sm:px-6">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl bg-neutral-100 border border-[#e4e2dd] flex items-center justify-center font-bold text-xs text-neutral-700 uppercase shrink-0">
                        {{ candidate.initials }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-semibold text-neutral-900 group-hover:text-black truncate">
                          {{ candidate.candidate_name }}
                        </p>
                        <p class="text-xs text-neutral-500 truncate">
                          {{ candidate.email }} · {{ candidate.location }}
                        </p>
                      </div>
                    </div>
                  </td>

                  <td class="py-4 px-4 whitespace-nowrap">
                    <p class="text-xs font-medium text-neutral-800">
                      {{ candidate.position?.title ?? job.title }}
                    </p>
                    <p class="text-xs text-neutral-400 mt-0.5">
                      Applied {{ candidate.applied_at }}
                    </p>
                  </td>

                  <td class="py-4 px-4 hidden md:table-cell text-xs text-neutral-600">
                    <div class="flex items-center gap-1.5 max-w-xs">
                      <span class="font-semibold text-neutral-800 shrink-0">
                        {{ candidate.experience_years }} yrs
                      </span>
                      <span class="text-neutral-300">·</span>
                      <span class="truncate">{{ candidate.competencies }}</span>
                    </div>
                  </td>

                  <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-neutral-400 group-hover:text-neutral-900 group-hover:bg-neutral-100 transition-colors">
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                      </svg>
                    </span>
                  </td>
                </tr>

                <!-- Empty State -->
                <tr v-if="!filteredApplicants.length">
                  <td colspan="4" class="py-12 px-4 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full bg-neutral-100 flex items-center justify-center text-neutral-400 mb-2.5">
                      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                      </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-semibold text-neutral-900">
                      {{ searchQuery ? 'No matching applicants found' : 'No applicants yet' }}
                    </p>
                    <p class="text-xs text-neutral-500 mt-1">
                      {{
                        searchQuery
                          ? 'Try adjusting or clearing your search filter.'
                          : 'Applications for this requisition will appear here.'
                      }}
                    </p>
                    <button
                      v-if="searchQuery"
                      type="button"
                      @click="searchQuery = ''"
                      class="mt-3 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-neutral-100 hover:bg-neutral-200 text-neutral-800 transition-colors cursor-pointer"
                    >
                      Clear search
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <Pagination v-if="applicants?.links?.length" :links="applicants.links" />
      </section>
    </div>
  </div>
</template>
