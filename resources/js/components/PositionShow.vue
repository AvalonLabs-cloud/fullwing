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
    (e: 'delete-job', job: string | number): void;
}>();

const showManageMenu = ref(false);
const searchQuery = ref('');

const hasCompensation = computed(() =>
    Boolean(
        props.job?.min_salary ||
        props.job?.max_salary ||
        props.job?.salary_range,
    ),
);

const formattedCompensation = computed(() => {
    if (props.job?.min_salary && props.job?.max_salary) {
        return `${props.job.min_salary} – ${props.job.max_salary}`;
    }
    return (
        props.job?.min_salary ||
        props.job?.max_salary ||
        props.job?.salary_range ||
        ''
    );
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
    () => props.applicants?.total ?? applicantRows.value.length,
);

const handleAction = (action: 'edit' | 'duplicate' | 'close' | 'delete') => {
    showManageMenu.value = false;
    if (action === 'edit') emit('edit-job', props.job);
    if (action === 'delete') emit('delete-job', props.job.id);
};

const goToCandidate = (candidate: Candidate) => {
    emit('select-candidate', candidate);
    router.get(`/candidate/${candidate.id}`);
};

const applyToJob = (id: number) => {
    if (props.type === 'employer') {
        showManageMenu.value = !showManageMenu.value;
        return;
    }
    router.get(
        PositionApplicantController.JobSeekerApplicationPage.url(Number(id)),
    );
};

const editJob = (id: number) => {
    router.get(PositionController.edit.url(id));
};

const viewCandidateRecommendation = (id: string | number) => {
    router.get(
        PositionApplicantController.candidateReccomendations.url(Number(id)),
    );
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
    <div
        class="min-h-screen bg-[#fbfaf8] p-4 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased sm:p-6 lg:p-8"
    >
        <div class="mx-auto max-w-6xl space-y-6">
            <!-- Requisition Details Overview Card -->
            <section
                class="rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-xs sm:p-8"
            >
                <div
                    class="flex flex-col gap-6 border-b border-[#f0eee9] pb-6 lg:flex-row lg:items-start lg:justify-between"
                >
                    <div class="max-w-3xl space-y-2.5">
                        <span
                            class="inline-flex items-center text-xs font-medium text-neutral-400"
                        >
                            Posted {{ job.posted_at }}
                        </span>

                        <h1
                            class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl"
                        >
                            {{ job.title }}
                        </h1>

                        <p
                            class="text-sm leading-relaxed text-neutral-600 sm:text-base"
                        >
                            {{ job.description }}
                        </p>
                    </div>

                    <!-- Primary Action / Employer Manage Menu -->
                    <div
                        class="relative flex shrink-0 items-center gap-2.5 self-start"
                    >
                        <button
                            v-if="type === 'employer'"
                            type="button"
                            @click="viewCandidateRecommendation(job.id)"
                            class="flex h-10 cursor-pointer items-center gap-2 rounded-xl border border-[#e4e2dd] bg-white px-4 text-xs font-semibold text-neutral-900 shadow-xs transition-all duration-150 hover:bg-neutral-50 active:scale-[0.99] sm:text-sm"
                        >
                            <span>View Candidate Recommendation</span>
                        </button>

                        <button
                            type="button"
                            @click="applyToJob(Number(job.id))"
                            class="flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-neutral-900 px-4 text-xs font-semibold text-white shadow-xs transition-all duration-150 hover:bg-black active:scale-[0.99] sm:px-5 sm:text-sm"
                        >
                            <span>{{
                                type === 'employer'
                                    ? 'Manage Post'
                                    : 'Apply Now'
                            }}</span>
                            <svg
                                v-if="type === 'employer'"
                                class="h-3.5 w-3.5 text-neutral-300 transition-transform duration-150"
                                :class="{ 'rotate-180': showManageMenu }"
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
                        </button>

                        <div
                            v-if="showManageMenu && type === 'employer'"
                            class="absolute top-full right-0 z-20 ms-5 mt-2 w-44 translate-x-10 rounded-xl border border-[#e4e2dd] bg-white py-1.5 shadow-md"
                        >
                            <button
                                type="button"
                                @click="editJob(Number(job.id))"
                                class="flex w-full cursor-pointer items-center gap-2.5 px-4 py-2 text-left text-xs text-neutral-800 hover:bg-neutral-50 sm:text-sm"
                            >
                                <svg
                                    class="h-4 w-4 text-neutral-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                    />
                                </svg>
                                Edit Requisition
                            </button>

                            <div class="my-1 border-t border-[#f0eee9]" />

                            <button
                                type="button"
                                @click="handleAction('delete')"
                                class="flex w-full cursor-pointer items-center gap-2.5 px-4 py-2 text-left text-xs text-red-600 hover:bg-red-50 sm:text-sm"
                            >
                                <svg
                                    class="h-4 w-4 text-red-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                    />
                                </svg>
                                Delete Role
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Role Metadata Grid -->
                <dl
                    class="grid grid-cols-1 gap-5 pt-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div class="space-y-1">
                        <dt class="text-xs font-medium text-neutral-400">
                            Employment Type
                        </dt>
                        <dd class="text-sm font-semibold text-neutral-900">
                            {{ job.employment_type }}
                        </dd>
                    </div>

                    <div class="space-y-1">
                        <dt class="text-xs font-medium text-neutral-400">
                            Location & Work Mode
                        </dt>
                        <dd class="text-sm font-semibold text-neutral-900">
                            {{ job.workplace_type }} · {{ job.location }}
                        </dd>
                    </div>

                    <div v-if="hasCompensation" class="space-y-1">
                        <dt class="text-xs font-medium text-neutral-400">
                            Compensation
                        </dt>
                        <dd class="text-sm font-semibold text-neutral-900">
                            {{ formattedCompensation }}
                        </dd>
                    </div>
                </dl>

                <!-- Key Requirements -->
                <div
                    v-if="job.requirements?.length"
                    class="mt-6 border-t border-[#f0eee9] pt-6"
                >
                    <h2
                        class="mb-3 text-xs font-bold tracking-wider text-neutral-500 uppercase"
                    >
                        Key Requirements
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="(req, idx) in job.requirements"
                            :key="idx"
                            class="rounded-lg border border-[#e4e2dd] bg-neutral-100/80 px-3 py-1 text-xs font-medium text-neutral-700"
                        >
                            {{ req }}
                        </span>
                    </div>
                </div>
            </section>

            <!-- Applicants Pipeline Section (Employer View) -->
            <section v-if="type === 'employer'" class="space-y-4">
                <div
                    class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between"
                >
                    <h2
                        class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-neutral-900"
                    >
                        <span>Applicants</span>
                        <span
                            class="rounded-full border border-[#e4e2dd] bg-neutral-100 px-2.5 py-0.5 text-xs font-semibold text-neutral-600"
                        >
                            {{ totalApplicantsCount }}
                        </span>
                    </h2>

                    <!-- Search Input -->
                    <div class="relative w-full sm:w-72">
                        <span
                            class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-neutral-400"
                        >
                            <svg
                                class="h-4 w-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                />
                            </svg>
                        </span>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search name, email, location, skills..."
                            class="h-9 w-full rounded-xl border border-[#e4e2dd] bg-white pr-3 pl-9 text-xs text-neutral-900 transition-all placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-1 focus:ring-neutral-900 focus:outline-none sm:text-sm"
                        />
                    </div>
                </div>

                <!-- Applicants Table -->
                <div
                    class="overflow-hidden rounded-2xl border border-[#e4e2dd] bg-white shadow-xs"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr
                                    class="border-b border-[#e4e2dd] bg-neutral-50/70 text-[11px] font-bold tracking-wider text-neutral-500 uppercase"
                                >
                                    <th scope="col" class="px-4 py-3.5 sm:px-6">
                                        Candidate
                                    </th>
                                    <th scope="col" class="px-4 py-3.5">
                                        Position & Applied
                                    </th>
                                    <th
                                        scope="col"
                                        class="hidden px-4 py-3.5 md:table-cell"
                                    >
                                        Experience & Skills
                                    </th>
                                    <th
                                        scope="col"
                                        class="px-4 py-3.5 text-right sm:px-6"
                                    >
                                        Details
                                    </th>
                                </tr>
                            </thead>

                            <tbody
                                class="divide-y divide-[#f0eee9] text-xs sm:text-sm"
                            >
                                <tr
                                    v-for="candidate in filteredApplicants"
                                    :key="candidate.id"
                                    @click="goToCandidate(candidate)"
                                    class="group cursor-pointer transition-colors hover:bg-neutral-50/90"
                                >
                                    <td class="px-4 py-4 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-[#e4e2dd] bg-neutral-100 text-xs font-bold text-neutral-700 uppercase"
                                            >
                                                {{ candidate.initials }}
                                            </div>
                                            <div class="min-w-0">
                                                <p
                                                    class="truncate font-semibold text-neutral-900 group-hover:text-black"
                                                >
                                                    {{
                                                        candidate.candidate_name
                                                    }}
                                                </p>
                                                <p
                                                    class="truncate text-xs text-neutral-500"
                                                >
                                                    {{ candidate.email }} ·
                                                    {{ candidate.location }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p
                                            class="text-xs font-medium text-neutral-800"
                                        >
                                            {{
                                                candidate.position?.title ??
                                                job.title
                                            }}
                                        </p>
                                        <p
                                            class="mt-0.5 text-xs text-neutral-400"
                                        >
                                            Applied {{ candidate.applied_at }}
                                        </p>
                                    </td>

                                    <td
                                        class="hidden px-4 py-4 text-xs text-neutral-600 md:table-cell"
                                    >
                                        <div
                                            class="flex max-w-xs items-center gap-1.5"
                                        >
                                            <span
                                                class="shrink-0 font-semibold text-neutral-800"
                                            >
                                                {{ candidate.experience_years }}
                                                yrs
                                            </span>
                                            <span class="text-neutral-300"
                                                >·</span
                                            >
                                            <span class="truncate">{{
                                                candidate.competencies
                                            }}</span>
                                        </div>
                                    </td>

                                    <td
                                        class="px-4 py-4 text-right whitespace-nowrap sm:px-6"
                                    >
                                        <span
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-neutral-400 transition-colors group-hover:bg-neutral-100 group-hover:text-neutral-900"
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
                                                    d="M9 5l7 7-7 7"
                                                />
                                            </svg>
                                        </span>
                                    </td>
                                </tr>

                                <!-- Empty State -->
                                <tr v-if="!filteredApplicants.length">
                                    <td
                                        colspan="4"
                                        class="px-4 py-12 text-center"
                                    >
                                        <div
                                            class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-full bg-neutral-100 text-neutral-400"
                                        >
                                            <svg
                                                class="h-5 w-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                                />
                                            </svg>
                                        </div>
                                        <p
                                            class="text-xs font-semibold text-neutral-900 sm:text-sm"
                                        >
                                            {{
                                                searchQuery
                                                    ? 'No matching applicants found'
                                                    : 'No applicants yet'
                                            }}
                                        </p>
                                        <p
                                            class="mt-1 text-xs text-neutral-500"
                                        >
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
                                            class="mt-3 inline-flex cursor-pointer items-center rounded-lg bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-800 transition-colors hover:bg-neutral-200"
                                        >
                                            Clear search
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <Pagination
                    v-if="applicants?.links?.length"
                    :links="applicants.links"
                />
            </section>
        </div>
    </div>
</template>
