<script setup lang="ts">
import Pagination from '@/components/Pagination.vue';
import { reactive, computed, watch, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';
const page = usePage();

export interface CandidateInfo {
    id: number | string;
    name: string;
    email: string;
    phone?: string;
    location?: string;
    photo_path?: string | null;
    bio?: string | null;
    industry?: string | null;
    skills?: string[] | null;
    work_experience?: string[] | null;
    data?: any;
    [key: string]: unknown;
}

interface PaginatedCandidates {
    data: CandidateInfo[];
    current_page?: number;
    last_page?: number;
    next_page_url?: string | null;
    links?: unknown;
    [key: string]: unknown;
}

type SelectFilterKey = 'industry' | 'location';

type FilterOptionsMap = Partial<Record<SelectFilterKey, string[]>>;

interface Props {
    candidates?: CandidateInfo[] | PaginatedCandidates;
    filterList?: FilterOptionsMap;
    filters?: {
        search?: string;
        industry?: string;
        location?: string;
    };
    user?: unknown;
    [key: string]: unknown;
}

const props = withDefaults(defineProps<Props>(), {
    filterList: () => ({}),
    filters: () => ({}),
});

const positionId = ref('');

const setPositionId = (positionId: any) => {
    positionId.value = positionId;
};

const defaultFilterLabels: Record<SelectFilterKey, string> = {
    industry: 'All Industries',
    location: 'All Locations',
};

const filters = reactive({
    search: props.filters?.search ?? '',
    industry: props.filters?.industry ?? 'all',
    location: props.filters?.location ?? 'all',
});

const candidateList = computed(() => {
    if (!props.candidates) return [];
    return Array.isArray(props.candidates)
        ? []
        : ((props.candidates as any).data ?? []);
});

const paginationLinks = computed(() => {
    return (props?.candidates as any)?.links ?? null;
});

const isFiltered = computed(() => {
    return (
        filters.search.trim() !== '' ||
        filters.industry !== 'all' ||
        filters.location !== 'all'
    );
});

const resetFilters = () => {
    filters.search = '';
    filters.industry = 'all';
    filters.location = 'all';
};

const getCandidateInitial = (candidate: CandidateInfo): string => {
    const label = candidate.name || 'C';
    return label.trim().charAt(0).toUpperCase();
};

const formatTokenLabel = (value?: string | null): string => {
    if (!value) return '';
    return value
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};

const navigateToDetails = (id: string | number) => {
    // Replace with your Wayfinder candidate show route, e.g.:
    // const url = CandidateController.show.url(Number(id));
    const url = `/talent/profile/${id}`;

    router.get(
        url,
        {},
        {
            onError: (errors) => {
                console.error(errors);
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

watch(
    filters,
    (newFilters) => {
        PositionApplicantController.candidateReccomendations.url(
            Number(positionId.value),
        );
        router.get(
            window.location.pathname,
            {
                search: newFilters.search.trim() || undefined,
                industry:
                    newFilters.industry === 'all'
                        ? undefined
                        : newFilters.industry,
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
            console.log('authorization_issue', authorizationIssue);
        }
        if (success) {
            console.log('success', success);
        }
        if (error) {
            console.log('error', error);
        }
    },
    { immediate: true },
);

setPositionId(positionId);
    const handleClick = () => {
        route.get()
    }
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
                    <h1
                        class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl"
                    >
                        Candidate Recommendations
                    </h1>
                </div>
            </header>

            <!-- Filter Bar -->
            <section
                aria-label="Candidate filters"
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
                            placeholder="Search by candidate name, skills, or keywords..."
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
                            v-if="options && options.length > 0"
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
                            v-if="options && options.length > 0"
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
                    v-if="isFiltered || candidateList.length > 0"
                    class="mt-3.5 flex items-center justify-between border-t border-[#f0eee9] pt-3.5 text-xs text-neutral-500"
                >
                    <span>
                        Showing
                        <strong class="font-semibold text-neutral-900">{{
                            candidateList.length
                        }}</strong>
                        {{
                            candidateList.length === 1
                                ? 'candidate'
                                : 'candidates'
                        }}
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

            <!-- Candidate Listings -->
            <div v-if="candidateList.length > 0" class="space-y-4">
                <article
                    v-for="candidate in candidateList"
                    :key="candidate.id"
                    @click="navigateToDetails(candidate.id)"
                    class="group cursor-pointer rounded-2xl border border-[#e4e2dd] bg-white p-6 transition-all duration-150 hover:border-neutral-900/40 sm:p-7"
                >
                    <div class="flex flex-col gap-4">
                        <!-- Top Row: Candidate Avatar & Identity -->
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col items-start gap-3">
                                <img
                                    v-if="candidate.photo_path"
                                    :src="candidate.photo_path"
                                    :alt="`${candidate.name} profile photo`"
                                    class="h-11 w-11 shrink-0 rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] text-sm font-bold text-neutral-800 select-none"
                                >
                                    {{ getCandidateInitial(candidate) }}
                                </div>

                                <div class="space-y-1">
                                    <p
                                        v-if="candidate.industry"
                                        class="text-xs font-medium text-neutral-500"
                                    >
                                        {{
                                            formatTokenLabel(candidate.industry)
                                        }}
                                    </p>
                                    <h2
                                        class="text-lg font-bold tracking-tight text-neutral-900 group-hover:text-black sm:text-xl"
                                    >
                                        {{ candidate.name }}
                                    </h2>
                                </div>
                            </div>

                            <!-- Right-aligned action affordance -->
                            <div
                                class="flex shrink-0 items-center gap-3 pt-0.5"
                            >
                                <span
                                         @click="navigateToDetails(candidate.id)"
                                    class="clickable-span hidden items-center gap-1 text-xs font-semibold text-neutral-500 transition-colors group-hover:text-neutral-900 sm:inline-flex"
                                >
                                    View profile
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

                        <!-- Bio Summary -->
                        <p
                            v-if="candidate.bio"
                            class="line-clamp-2 max-w-3xl text-xs leading-relaxed text-neutral-600 sm:text-sm"
                        >
                            {{ candidate.bio }}
                        </p>

                        <!-- Core Skills Preview -->
                        <div
                            v-if="
                                candidate.skills && candidate.skills.length > 0
                            "
                            class="space-y-1.5 pt-1"
                        >
                            <h3
                                class="text-[11px] font-semibold tracking-[0.06em] text-neutral-400 uppercase"
                            >
                                Core Skills
                            </h3>
                            <ul class="max-w-3xl space-y-1">
                                <li
                                    v-for="(
                                        skill, idx
                                    ) in candidate.skills.slice(0, 3)"
                                    :key="idx"
                                    class="flex items-start gap-2 text-xs leading-snug text-neutral-600 sm:text-sm"
                                >
                                    <span
                                        class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-neutral-400"
                                    />
                                    <span class="line-clamp-1">{{
                                        skill
                                    }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Metadata Footer -->
                        <div
                            class="mt-1 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[#f0eee9] pt-3 text-xs text-neutral-600"
                        >
                            <span
                                v-if="candidate.location"
                                class="inline-flex items-center gap-1.5"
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
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                                {{ candidate.location }}
                            </span>

                            <span
                                v-if="
                                    candidate.work_experience &&
                                    candidate.work_experience.length > 0
                                "
                                class="inline-flex items-center gap-1.5"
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
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    />
                                </svg>
                                {{ candidate.work_experience[0] }}
                            </span>

                            <span
                                v-if="candidate.email"
                                class="inline-flex items-center gap-1.5 text-neutral-500"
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
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    />
                                </svg>
                                {{ candidate.email }}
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
                    No Recommendations Found
                </h3>
                <p
                    class="mx-auto mb-5 max-w-md text-xs leading-relaxed text-neutral-500 sm:text-sm"
                >
                    No candidates match your current search or filter criteria.
                    Clear your filters to view all available recommendations.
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
