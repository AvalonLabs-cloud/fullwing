<script setup lang="ts">
import Pagination from '@/components/Pagination.vue';
import { reactive, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import PositionController from '@/actions/App/Http/Controllers/PositionController';
import { usePage } from '@inertiajs/vue3';
import JobSeekerController from '@/actions/App/Http/Controllers/JobSeekerController';

const page = usePage();

export interface CompanyInfo {
    name?: string;
    logo_url?: string;
    avatar_url?: string;
}

export interface JobRequisition {
    id: string | number;
    department?: string;
    title: string;
    description: string;
    employment_type: string;
    workplace_type: string;
    requirements?: string[];
    responsibilities?: string[];
    location?: string;
    salary_min?: string | number;
    salary_max?: string | number;
    salary_currency?: string;
    applicants_count?: number;
    status?: string;
    link?: unknown;
    company?: CompanyInfo;
    company_name?: string;
    company_logo?: string;
}

interface PaginatedJobs {
    data: JobRequisition[];
    current_page?: number;
    last_page?: number;
    next_page_url?: string | null;
    links?: unknown;
}

type SelectFilterKey =
    | 'employment_type'
    | 'workplace_type'
    | 'category'
    | 'location';

type FilterOptionsMap = Partial<Record<SelectFilterKey, string[]>>;

interface Props {
    Jobs?: JobRequisition[] | PaginatedJobs;
    filterList?: FilterOptionsMap;
    filters?: {
        search?: string;
        employment_type?: string;
        workplace_type?: string;
        category?: string;
        location?: string;
        status?: string;
    };
    endpoint?: string;
    type?: 'employer' | 'job_seeker';
}

const props = withDefaults(defineProps<Props>(), {
    filterList: () => ({}),
});

defineEmits<{
    (e: 'post-job'): void;
    (e: 'export'): void;
    (e: 'edit', job: JobRequisition): void;
    (e: 'view', job: JobRequisition): void;
    (e: 'reopen', job: JobRequisition): void;
    (e: 'archive', job: JobRequisition): void;
    (e: 'delete', job: JobRequisition): void;
}>();

const defaultFilterLabels: Record<SelectFilterKey, string> = {
    employment_type: 'All Employment Types',
    workplace_type: 'All Workplace Models',
    category: 'All Categories',
    location: 'All Locations',
};

const filters = reactive({
    search: props.filters?.search ?? '',
    employment_type: props.filters?.employment_type ?? 'all',
    workplace_type: props.filters?.workplace_type ?? 'all',
    category: props.filters?.category ?? 'all',
    location: props.filters?.location ?? 'all',
});

const jobList = computed<JobRequisition[]>(() => {
    if (!props.Jobs) return [];
    return Array.isArray(props.Jobs) ? props.Jobs : (props.Jobs.data ?? []);
});

const paginationLinks = computed(() => {
    if (!props.Jobs || Array.isArray(props.Jobs)) return null;
    return props.Jobs.links ?? null;
});

const isFiltered = computed(() => {
    return (
        filters.search.trim() !== '' ||
        filters.employment_type !== 'all' ||
        filters.workplace_type !== 'all' ||
        filters.category !== 'all' ||
        filters.location !== 'all'
    );
});

const resetFilters = () => {
    filters.search = '';
    filters.employment_type = 'all';
    filters.workplace_type = 'all';
    filters.category = 'all';
    filters.location = 'all';
};

const getCompanyLogo = (job: JobRequisition): string | undefined => {
    return job.company?.logo_url || job.company?.avatar_url || job.company_logo;
};

const getCompanyName = (job: JobRequisition): string => {
    return job.company?.name || job.company_name || job.department || '';
};

const getCompanyInitial = (job: JobRequisition): string => {
    const label = getCompanyName(job) || job.title || 'C';
    return label.trim().charAt(0).toUpperCase();
};

const formatTokenLabel = (value?: string): string => {
    if (!value) return '';
    return value
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};

const formatCompensation = (job: JobRequisition): string | null => {
    const currency = job.salary_currency ? `${job.salary_currency} ` : '';
    if (job.salary_min && job.salary_max) {
        return `${currency}${job.salary_min} – ${job.salary_max}`;
    }
    if (job.salary_min) {
        return `From ${currency}${job.salary_min}`;
    }
    if (job.salary_max) {
        return `Up to ${currency}${job.salary_max}`;
    }
    return null;
};

const navigateToDetails = (id: string | number) => {
    const url =
        props.type === 'employer'
            ? PositionController.show.url(Number(id))
            : PositionController.showJobDetailsToJobSeeker[
                  '/job-seeker/{position}/job-details'
              ].url(Number(id));

    router.get(
        url,
        {},
        {
            onError: (errors) => {
                console.log(errors);
            },
        },
    );
};
watch(
    () => props.filterList,
    (newList) => {
        if (!newList) return;
        (Object.keys(defaultFilterLabels) as SelectFilterKey[]).forEach(
            (key) => {
                const available = newList[key];
                if (
                    Array.isArray(available) &&
                    filters[key] !== 'all' &&
                    !available.includes(filters[key])
                ) {
                    filters[key] = 'all';
                }
            },
        );
    },
    { deep: true },
);

const filterHandler = computed(() => {
    return props.type === 'employer'
        ? PositionController.filter.url()
        : JobSeekerController.jobSeekerListingSearch.url();
});

watch(
    filters,
    (newFilters) => {
        router.get(
            filterHandler.value,
            {
                search: newFilters.search.trim() || undefined,
                employment_type:
                    newFilters.employment_type === 'all'
                        ? undefined
                        : newFilters.employment_type,
                workplace_type:
                    newFilters.workplace_type === 'all'
                        ? undefined
                        : newFilters.workplace_type,
                category:
                    newFilters.category === 'all'
                        ? undefined
                        : newFilters.category,
                location:
                    newFilters.location === 'all'
                        ? undefined
                        : newFilters.location,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    },
    { deep: true },
);

watch(
    () => [
        page.props.authorization_issue,
        page.props.success,
        page.props.error,
    ],
    ([authorizationIssue, success, error]) => {
        if (authorizationIssue) {
            console.log('finally');
        }

        if (success) {
            console.log('success');
        }

        if (error) {
            console.log('error');
        }
    },
    { immediate: true },
);
</script>

<template>
    <div
        class="min-h-screen bg-[#fbfaf8] px-4 py-8 font-['Open_Sans',sans-serif] text-[#1a1917] antialiased sm:px-6 lg:px-10"
    >
        <div class="mx-auto max-w-5xl">
            <!-- Page Header -->
            <header
                class="mb-8 flex flex-col gap-4 border-b border-[#e4e2dd] pb-6 sm:flex-row sm:items-end sm:justify-between"
            >
                <div class="space-y-1">
                    <p
                        class="text-[11px] font-semibold tracking-[0.08em] text-neutral-500 uppercase"
                    >
                        {{
                            type === 'employer'
                                ? 'Hiring Workspace'
                                : 'Open Roles'
                        }}
                    </p>
                    <h1
                        class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl"
                    >
                        {{
                            type === 'employer'
                                ? 'Job Requisitions'
                                : 'Job Listings'
                        }}
                    </h1>
                </div>

                <div v-if="type === 'employer'" class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="$emit('post-job')"
                        class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-neutral-900 px-5 text-xs font-semibold text-white transition-colors duration-150 hover:bg-black active:scale-[0.99] sm:text-sm"
                    >
                        <svg
                            class="h-4 w-4 text-white"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2.25"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>
                        Post a Job
                    </button>
                </div>
            </header>

            <!-- Filter Bar -->
            <section
                aria-label="Job filters"
                class="mb-8 rounded-2xl border border-[#e4e2dd] bg-white p-4 sm:p-5"
            >
                <div
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12"
                >
                    <!-- Search Input -->
                    <div class="relative sm:col-span-2 lg:col-span-6">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-neutral-400"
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
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                />
                            </svg>
                        </div>
                        <input
                            v-model="filters.search"
                            type="text"
                            placeholder="Search by job title, role code, or keywords..."
                            class="h-10 w-full rounded-xl border border-[#e4e2dd] bg-[#fbfaf8]/60 pr-4 pl-10 text-xs text-neutral-900 transition-colors placeholder:text-neutral-400 focus:border-neutral-900 focus:bg-white focus:ring-1 focus:ring-neutral-900 focus:outline-none sm:text-sm"
                        />
                    </div>

                    <!-- Dynamic Select Filters -->
                    <div
                        v-for="(options, filterKey) in filterList"
                        :key="filterKey"
                        class="relative lg:col-span-3"
                    >
                        <select
                            v-if="options?.length !== 0"
                            v-model="filters[filterKey]"
                            :aria-label="formatTokenLabel(String(filterKey))"
                            class="h-10 w-full cursor-pointer appearance-none rounded-xl border border-[#e4e2dd] bg-[#fbfaf8]/60 px-3.5 pr-9 text-xs text-neutral-900 transition-colors focus:border-neutral-900 focus:bg-white focus:ring-1 focus:ring-neutral-900 focus:outline-none sm:text-sm"
                        >
                            <option value="all">
                                {{ defaultFilterLabels[filterKey] ?? 'All' }}
                            </option>
                            <option
                                v-for="option in options"
                                :key="option"
                                :value="option"
                            >
                                {{ formatTokenLabel(option) }}
                            </option>
                        </select>

                        <div
                            v-if="options?.length !== 0"
                            class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-neutral-400"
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
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>
                        </div>
                    </div>
                </div>
                <div
                    v-if="isFiltered || jobList.length > 0"
                    class="mt-3.5 flex items-center justify-between border-t border-[#f0eee9] pt-3.5 text-xs text-neutral-500"
                >
                    <span>
                        Showing
                        <strong class="font-semibold text-neutral-900">{{
                            jobList.length
                        }}</strong>
                        {{ jobList.length === 1 ? 'position' : 'positions' }}
                    </span>

                    <button
                        v-if="isFiltered"
                        type="button"
                        @click="resetFilters"
                        class="cursor-pointer font-medium text-neutral-700 underline underline-offset-4 transition-colors hover:text-neutral-950"
                    >
                        Reset filters
                    </button>
                </div>
            </section>

            <!-- Job Listings -->
            <div v-if="jobList.length > 0" class="space-y-4">
                <article
                    v-for="job in jobList"
                    :key="job.id"
                    @click="navigateToDetails(job.id)"
                    class="group cursor-pointer rounded-2xl border border-[#e4e2dd] bg-white p-6 transition-all duration-150 hover:border-neutral-900/40 sm:p-7"
                >
                    <div class="flex flex-col gap-4">
                        <!-- Top Row: Company Logo Left-Aligned Above Details -->
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col items-start gap-3">
                                <img
                                    v-if="getCompanyLogo(job)"
                                    :src="getCompanyLogo(job)"
                                    :alt="`${getCompanyName(job)} logo`"
                                    class="h-11 w-11 shrink-0 rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] text-sm font-bold text-neutral-800 select-none"
                                >
                                    {{ getCompanyInitial(job) }}
                                </div>

                                <div class="space-y-1">
                                    <p
                                        v-if="getCompanyName(job)"
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        {{ getCompanyName(job) }}
                                    </p>
                                    <h2
                                        class="text-lg font-bold tracking-tight text-neutral-900 group-hover:text-black sm:text-xl"
                                    >
                                        {{ job.title }}
                                    </h2>
                                </div>
                            </div>

                            <!-- Right-aligned action affordance / applicant counter -->
                            <div
                                class="flex shrink-0 items-center gap-3 pt-0.5"
                            >
                                <span
                                    v-if="type === 'employer'"
                                    class="rounded-lg border border-[#e4e2dd] bg-[#fbfaf8] px-3 py-1.5 text-xs font-medium text-neutral-700"
                                >
                                    {{ job.applicants_count ?? 0 }}
                                    {{
                                        (job.applicants_count ?? 0) === 1
                                            ? 'applicant'
                                            : 'applicants'
                                    }}
                                </span>

                                <span
                                    class="hidden items-center gap-1 text-xs font-semibold text-neutral-500 transition-colors group-hover:text-neutral-900 sm:inline-flex"
                                >
                                    View role
                                    <svg
                                        class="h-3.5 w-3.5 transition-transform duration-150 group-hover:translate-x-0.5"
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
                            </div>
                        </div>

                        <!-- Role Summary -->
                        <p
                            v-if="job.description"
                            class="line-clamp-2 max-w-3xl text-xs leading-relaxed text-neutral-600 sm:text-sm"
                        >
                            {{ job.description }}
                        </p>

                        <!-- Key Requirements Preview -->
                        <div
                            v-if="
                                job.requirements && job.requirements.length > 0
                            "
                            class="space-y-1.5 pt-1"
                        >
                            <h3
                                class="text-[11px] font-semibold tracking-[0.06em] text-neutral-400 uppercase"
                            >
                                Key Requirements
                            </h3>
                            <ul class="max-w-3xl space-y-1">
                                <li
                                    v-for="(
                                        requirement, idx
                                    ) in job.requirements.slice(0, 3)"
                                    :key="idx"
                                    class="flex items-start gap-2 text-xs leading-snug text-neutral-600 sm:text-sm"
                                >
                                    <span
                                        class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-neutral-400"
                                    />
                                    <span class="line-clamp-1">{{
                                        requirement
                                    }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Metadata Footer -->
                        <div
                            class="mt-1 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[#f0eee9] pt-3 text-xs text-neutral-600"
                        >
                            <span class="inline-flex items-center gap-1.5">
                                <svg
                                    class="h-3.5 w-3.5 text-neutral-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ formatTokenLabel(job.employment_type) }}
                            </span>

                            <span class="inline-flex items-center gap-1.5">
                                <svg
                                    class="h-3.5 w-3.5 text-neutral-400"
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
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                                {{ formatTokenLabel(job.workplace_type) }}
                                <template v-if="job.location"
                                    >· {{ job.location }}</template
                                >
                            </span>

                            <span
                                v-if="formatCompensation(job)"
                                class="inline-flex items-center gap-1.5 font-semibold text-neutral-900 tabular-nums"
                            >
                                <svg
                                    class="h-3.5 w-3.5 text-neutral-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                                    />
                                </svg>
                                {{ formatCompensation(job) }}
                            </span>
                        </div>
                    </div>
                </article>

                <div v-if="paginationLinks" class="pt-4">
                    <Pagination :links="paginationLinks" />
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-else
                class="rounded-2xl border border-[#e4e2dd] bg-white p-14 text-center"
            >
                <div
                    class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#e4e2dd] bg-[#fbfaf8] text-neutral-500"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </div>
                <h3 class="mb-1.5 text-base font-bold text-neutral-900">
                    No matching positions
                </h3>
                <p
                    class="mx-auto mb-5 max-w-md text-xs leading-relaxed text-neutral-500 sm:text-sm"
                >
                    No open roles match your current search or filter criteria.
                    Clear your filters to view all available listings.
                </p>
                <button
                    v-if="isFiltered"
                    type="button"
                    @click="resetFilters"
                    class="h-9 cursor-pointer rounded-xl border border-[#e4e2dd] bg-white px-4 text-xs font-semibold text-neutral-900 transition-colors hover:bg-[#fbfaf8]"
                >
                    Reset All Filters
                </button>
            </div>
        </div>
    </div>
</template>

<style>
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
