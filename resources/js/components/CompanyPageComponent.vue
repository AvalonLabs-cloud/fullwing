<script setup lang="ts">
import { ref, reactive, watch, computed, onBeforeUnmount } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import Pagination from './Pagination.vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';
import PositionController from '@/actions/App/Http/Controllers/PositionController';

export interface CompanyProfileData {
    id: number;
    company_name: string;
    company_photo?: string | null;
    company_location: string;
    company_description: string;
    company_website: string;
}

export interface PositionListItem {
    id: number;
    slug: string;
    title: string;
    experience_level: string;
    employment_type: string;
    workplace_type: string;
    location: string;
    salary_min: number | null;
    salary_max: number | null;
    salary_currency: string | null;
}

const props = defineProps(['company', 'positions', 'filters', 'filterList']);

const filters = reactive({
    search: props.filters?.search ?? '',
    employment_type: props.filters?.employment_type ?? 'all',
    workplace_type: props.filters?.workplace_type ?? 'all',
    category: props.filters?.category ?? 'all',
    location: props.filters?.location ?? 'all',
});

const isDescriptionExpanded = ref(false);

const formatSalary = (
    min: number | null,
    max: number | null,
    currency: string | null,
) => {
    if (!min && !max) return null;
    if (min && max) {
        return `${currency}${min.toLocaleString()} – ${currency}${max.toLocaleString()} / yr`;
    }
    return `${currency}${(min || max)?.toLocaleString()} / yr`;
};

let debounceTimer: ReturnType<typeof setTimeout> | undefined;

const applyFilters = (currentFilters: typeof filters) => {
    const query = Object.fromEntries(
        Object.entries(currentFilters).filter(([, value]) => {
            if (typeof value === 'string') {
                return value.trim() !== '' && value !== 'all';
            }
            return value !== null && value !== undefined;
        }),
    );

    router.get(
        PositionApplicantController.companyDetail.url(props.company.id),
        query,
        {
            preserveState: true,
            replace: true,
            preserveScroll: true,
        },
    );
};

const defaultFilterLabels: Record<string, string> = {
    employment_type: 'All Employment Types',
    workplace_type: 'All Workplace Models',
    category: 'All Categories',
    location: 'All Locations',
};

const formatTokenLabel = (value?: string): string => {
    if (!value) return '';
    return value
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};

const isFiltered = computed(() => {
    return (
        filters.search.trim() !== '' ||
        filters.employment_type !== 'all' ||
        filters.workplace_type !== 'all' ||
        filters.category !== 'all' ||
        filters.location !== 'all'
    );
});

watch(
    () => ({ ...filters }),
    (newValue) => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            applyFilters(newValue);
        }, 250);
    },
    { deep: true },
);

onBeforeUnmount(() => {
    clearTimeout(debounceTimer);
});

const clearFilters = () => {
    filters.search = '';
    filters.employment_type = 'all';
    filters.workplace_type = 'all';
    filters.category = 'all';
    filters.location = 'all';
};

const navigateToPositionDetail = (positionId: string) => {
    router.get(
        PositionController.showJobDetailsToJobSeeker[
            '/job-seeker/{position}/job-details'
        ].url(Number(positionId)),
    );
};
</script>

<template>
    <div class="min-h-screen bg-[#fbfaf8] font-sans text-[#1a1917] antialiased">
        <main class="mx-auto max-w-4xl px-6 py-10 sm:py-12">
            <section
                class="rounded-xl border border-[#e5e3dc] bg-white p-6 sm:p-8"
            >
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start"
                >
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#e5e3dc] bg-[#f4f2ee]"
                        >
                            <img
                                v-if="company.company_photo"
                                :src="company.company_photo"
                                :alt="company.company_name"
                                class="h-full w-full object-cover"
                            />
                            <span
                                v-else
                                class="text-base font-semibold text-[#1a1917]"
                            >
                                {{ company.company_name?.charAt(0) }}
                            </span>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h1
                                    class="text-xl font-semibold tracking-tight text-[#1a1917] sm:text-2xl"
                                >
                                    {{ company.company_name }}
                                </h1>
                            </div>

                            <div
                                class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-[#6e6b65]"
                            >
                                <span v-if="company.company_location">{{
                                    company.company_location
                                }}</span>
                                <span
                                    v-if="company.company_location"
                                    aria-hidden="true"
                                    >·</span
                                >
                                <a
                                    v-if="company.company_website"
                                    :href="
                                        company.company_website.startsWith(
                                            'http',
                                        )
                                            ? company.company_website
                                            : `https://${company.company_website}`
                                    "
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-medium text-[#1a1917] hover:underline"
                                >
                                    {{
                                        company.company_website.replace(
                                            /^https?:\/\//,
                                            '',
                                        )
                                    }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="company.company_description"
                    class="mt-6 rounded-lg border border-[#e7e3da] bg-[#f4f2ee] p-5"
                >
                    <p class="text-sm leading-relaxed text-[#1a1917]">
                        {{ company.company_description }}
                    </p>

                    <button
                        type="button"
                        class="mt-3 text-xs font-medium text-[#1a1917] hover:opacity-75 focus:outline-none"
                        :aria-expanded="isDescriptionExpanded"
                        @click="isDescriptionExpanded = !isDescriptionExpanded"
                    >
                        {{ isDescriptionExpanded ? 'Show less' : 'Read more' }}
                    </button>
                </div>
            </section>

            <!-- Open Positions -->
            <div class="mt-10 flex items-baseline justify-between gap-2">
                <div class="flex items-baseline gap-2.5">
                    <h2
                        class="text-lg font-semibold tracking-tight text-[#1a1917]"
                    >
                        Open Positions
                    </h2>
                    <span class="text-xs text-[#6e6b65]">
                        {{ positions.total ?? positions.data.length }}
                        {{
                            (positions.total ?? positions.data.length) === 1
                                ? 'role'
                                : 'roles'
                        }}
                    </span>
                </div>
            </div>

            <!-- Search & Filter Bar -->
            <section
                aria-label="Job filters"
                class="mt-4 rounded-xl border border-[#e4e2dd] bg-white p-4"
            >
                <div
                    class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12"
                >
                    <div class="relative sm:col-span-2 lg:col-span-6">
                        <span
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
                        </span>
                        <input
                            v-model="filters.search"
                            type="text"
                            placeholder="Search roles..."
                            class="h-10 w-full rounded-lg border border-[#e4e2dd] bg-[#fbfaf8]/60 pr-4 pl-10 text-xs text-neutral-900 transition-colors placeholder:text-neutral-400 focus:border-neutral-900 focus:bg-white focus:outline-none sm:text-sm"
                        />
                    </div>

                    <div
                        v-for="(options, filterKey) in filterList"
                        :key="filterKey"
                        class="relative lg:col-span-3"
                    >
                        <select
                            v-if="options?.length !== 0"
                            v-model="filters[filterKey as keyof typeof filters]"
                            class="h-10 w-full cursor-pointer appearance-none rounded-lg border border-[#e4e2dd] bg-[#fbfaf8]/60 px-3.5 pr-9 text-xs text-neutral-900 transition-colors focus:border-neutral-900 focus:bg-white focus:outline-none sm:text-sm"
                        >
                            <option value="all">
                                {{
                                    defaultFilterLabels[String(filterKey)] ??
                                    'All'
                                }}
                            </option>
                            <option
                                v-for="option in options"
                                :key="option"
                                :value="option"
                            >
                                {{ formatTokenLabel(option) }}
                            </option>
                        </select>

                        <span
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
                        </span>
                    </div>
                </div>

                <div
                    v-if="positions.data.length > 0"
                    class="mt-3.5 flex items-center justify-between border-t border-[#f0eee9] pt-3 text-xs text-neutral-500"
                >
                    <span>
                        Showing
                        <strong class="font-semibold text-neutral-900">{{
                            positions.data.length
                        }}</strong>
                        {{
                            positions.data.length === 1
                                ? 'position'
                                : 'positions'
                        }}
                    </span>

                    <button
                        v-if="isFiltered"
                        type="button"
                        @click="clearFilters"
                        class="cursor-pointer font-medium text-neutral-700 underline underline-offset-4 hover:text-neutral-950"
                    >
                        Reset
                    </button>
                </div>
            </section>

            <!-- Positions List -->
            <div class="mt-4 space-y-3">
                <article
                    @click="navigateToPositionDetail(position.id)"
                    v-for="position in positions.data"
                    :key="position.id"
                    class="rounded-xl border border-[#e5e3dc] bg-white p-5 transition-colors hover:border-[#1a1917]/40 sm:p-6"
                >
                    <div
                        class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3
                                    class="text-base font-semibold text-[#1a1917]"
                                >
                                    {{ position.title }}
                                </h3>
                                <span
                                    v-if="position.experience_level"
                                    class="text-xs text-[#6e6b65]"
                                >
                                    {{ position.experience_level }}
                                </span>
                            </div>

                            <p
                                class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-[#6e6b65]"
                            >
                                <span>{{ position.employment_type }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ position.workplace_type }}</span>
                                <span
                                    v-if="position.location"
                                    aria-hidden="true"
                                    >·</span
                                >
                                <span v-if="position.location">{{
                                    position.location
                                }}</span>
                            </p>
                        </div>

                        <div
                            class="flex shrink-0 items-center justify-between gap-2 sm:flex-col sm:items-end sm:text-right"
                        >
                            <span
                                v-if="
                                    formatSalary(
                                        position.salary_min,
                                        position.salary_max,
                                        position.salary_currency,
                                    )
                                "
                                class="text-xs font-semibold text-[#1a1917] sm:text-sm"
                            >
                                {{
                                    formatSalary(
                                        position.salary_min,
                                        position.salary_max,
                                        position.salary_currency,
                                    )
                                }}
                            </span>

                            <Link
                                :href="
                                    PositionController.showJobDetailsToJobSeeker[
                                        '/job-seeker/{position}/job-details'
                                    ].url(position.id)
                                "
                                class="text-xs font-medium text-[#1a1917] hover:underline"
                            >
                                View role
                            </Link>
                        </div>
                    </div>
                </article>
                <div
                    v-if="positions.data.length === 0"
                    class="rounded-xl border border-dashed border-[#e5e3dc] bg-[#f8f7f4] py-12 text-center"
                >
                    <p class="text-sm font-medium text-[#1a1917]">
                        No matching positions
                    </p>
                    <p class="mt-1 text-xs text-[#6e6b65]">
                        Try adjusting your search or filters.
                    </p>
                    <button
                        type="button"
                        class="mt-4 rounded-lg border border-[#e5e3dc] bg-white px-3.5 py-1.5 text-xs font-medium text-[#1a1917] transition-colors hover:bg-[#fbfaf8]"
                        @click="clearFilters"
                    >
                        Clear filters
                    </button>
                </div>
            </div>
            <Pagination :links="props.positions.links" />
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
