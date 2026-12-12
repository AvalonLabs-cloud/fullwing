<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Pagination from './Pagination.vue';
import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController.js';

export interface OpenRole {
    id: string | number;
    title: string;
    slug?: string;
}

export interface Company {
    id: string | number;
    name: string;
    sector: string;
    team_size: string;
    location: string;
    website_url: string;
    description: string;
    links?: any;
    data?: any[];
}

interface Props {
    companies?: Company[];
    initialSearch?: string;
    initialLocation?: string;
    initialSector?: string;
    filterList?: any;
    filters?: any;
}

const props = defineProps<Props>();

const labelFor = (key: string): string =>
    (defaultFilterLabels as Record<string, string>)[key] ?? 'All';

const filters = reactive({
    search: props.filters?.search ?? '',
    company_name: props.filters?.company_name ?? 'all',
    company_location: props.filters?.company_location ?? 'all',
});

watch(
    filters,
    (newFilters) => {
        router.get(
            PositionApplicantController.viewAllCompanies.url(),
            {
                search: newFilters.search.trim() || undefined,
                company_name:
                    newFilters.company_name === 'all'
                        ? undefined
                        : newFilters.company_name,
                company_location:
                    newFilters.company_location === 'all'
                        ? undefined
                        : newFilters.company_location,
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

const emit = defineEmits<{
    (e: 'view-company', company: Company): void;
    (e: 'view-role', role: OpenRole, company: Company): void;
    (e: 'search-change', query: string): void;
}>();

const searchQuery = ref(props.initialSearch);
const selectedLocation = ref(props.initialLocation);
const selectedSector = ref(props.initialSector);

const defaultFilterLabels = {
    company_name: 'All Company Names',
    company_location: 'All Company locations',
};

function handleSearchInput(e: Event) {
    const val = (e.target as HTMLInputElement).value;
    searchQuery.value = val;
    emit('search-change', val);
}

function resetFilters() {
    searchQuery.value = '';
    selectedLocation.value = 'all';
    selectedSector.value = 'all';
}

function handleViewCompany(company: Company) {
    router.get(
        PositionApplicantController.companyDetail.url(Number(company.id)),
    );
}

function handleViewRole(role: OpenRole, company: Company) {
    emit('view-role', role, company);
}

const formatTokenLabel = (value?: string): string => {
    if (!value) return '';
    return value
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, (char) => char.toUpperCase());
};
</script>

<template>
    <div
        class="fullwing-shell flex min-h-screen flex-col justify-between bg-[#fbfaf8] font-sans text-[#1a1917] antialiased selection:bg-[#1a1917] selection:text-white"
    >
        <main class="mx-auto w-full max-w-5xl flex-1 space-y-8 px-6 py-10">
            <!-- Page Header -->
            <header class="border-b border-[#e5e3dc] pb-4">
                <h1
                    class="font-serif text-3xl font-normal tracking-tight text-[#1a1917]"
                >
                    Company Directory
                </h1>
                <p class="mt-1 text-sm text-[#73716b]">
                    Discover vetted studios, and product teams hiring across the
                    network.
                </p>
            </header>

            <!-- Search & Filters -->
            <section class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <svg
                        class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-[#94918b]"
                        viewBox="0 0 20 20"
                        fill="currentColor"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <input
                        type="text"
                        :value="searchQuery"
                        @input="handleSearchInput"
                        placeholder="Search companies by name, location, or industry..."
                        class="w-full rounded border border-[#dedad0] bg-white py-2.5 pr-12 pl-10 text-sm text-[#1a1917] placeholder-[#94918b] transition-colors focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917] focus:outline-none"
                    />
                    <kbd
                        class="pointer-events-none absolute top-1/2 right-3 hidden -translate-y-1/2 items-center rounded border border-[#dedad0] bg-[#f4f2ee] px-1.5 py-0.5 font-mono text-[10px] text-[#73716b] sm:inline-flex"
                    >
                        ⌘K
                    </kbd>
                </div>

                <div
                    v-for="(options, filterKey) in filterList"
                    :key="filterKey"
                    class="relative lg:col-span-3"
                >
                    <select
                        v-if="options?.length !== 0"
                        v-model="
                            (filters as Record<string, any>)[String(filterKey)]
                        "
                        class="h-10 w-full cursor-pointer appearance-none rounded-xl border border-[#e4e2dd] bg-[#fbfaf8]/60 px-3.5 pr-9 text-xs text-neutral-900 transition-colors focus:border-neutral-900 focus:bg-white focus:ring-1 focus:ring-neutral-900 focus:outline-none sm:text-sm"
                    >
                        <option value="all">
                            {{ labelFor(String(filterKey)) }}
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
            </section>

            <section v-if="(props.companies as any)?.data" class="space-y-4">
                <article
                    @click="handleViewCompany(company)"
                    v-for="company in (companies as any)?.data"
                    :key="company.id"
                    class="rounded border border-[#e5e3dc] bg-white p-6 transition-colors hover:border-[#d3cfc4]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div
                                class="flex flex-wrap items-center gap-x-2 gap-y-1"
                            >
                                <button
                                    type="button"
                                    @click="handleViewCompany(company)"
                                    class="cursor-pointer text-left font-serif text-lg font-medium text-[#1a1917] hover:underline"
                                >
                                    {{ company.company_name }}
                                </button>
                            </div>

                            <div
                                class="mt-1 flex flex-wrap items-center gap-2.5 text-xs text-[#73716b]"
                            >
                                <span class="inline-flex items-center gap-1">
                                    <svg
                                        class="h-3.5 w-3.5 text-[#94918b]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                        />
                                    </svg>
                                    {{ company.company_location }}
                                </span>
                                <span class="text-[#dedad0]">·</span>
                                <a
                                    :href="'https://' + company.company_website"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 font-mono text-[#5a5853] hover:text-[#1a1917] hover:underline"
                                >
                                    <span>{{ company.company_website }}</span>
                                    <span class="text-[10px]">↗</span>
                                </a>
                            </div>
                        </div>

                        <img
                            v-if="company.company_photo"
                            :src="$page.props.app_url + company.company_photo"
                            :alt="company.company_name"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <p
                        class="mt-4 line-clamp-3 max-w-4xl text-sm leading-relaxed text-[#5a5853]"
                    >
                        {{ company.company_description }}
                    </p>

                    <div
                        class="mt-5 flex items-center justify-between border-t border-[#f0eee8] pt-3.5 text-xs text-[#73716b]"
                    >
                        <span>
                            Currently hiring for
                            <span
                                class="font-mono font-medium text-[#1a1917]"
                                >{{ company.open_roles_count ?? 0 }}</span
                            >
                            {{
                                (company.open_roles_count ?? 0) === 1
                                    ? 'open position'
                                    : 'open positions'
                            }}
                        </span>
                        <button
                            type="button"
                            @click="handleViewCompany(company)"
                            class="inline-flex cursor-pointer items-center gap-1 font-medium text-[#1a1917] hover:underline"
                        >
                            <span>View details</span>
                            <span>→</span>
                        </button>
                    </div>
                </article>
            </section>

            <section
                v-else
                class="rounded border border-[#e5e3dc] bg-white p-12 text-center"
            >
                <div
                    class="mx-auto mb-4 flex h-11 w-11 items-center justify-center rounded border border-[#dedad0] bg-[#f4f2ee] text-[#73716b]"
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
                            stroke-width="1.5"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </div>
                <h3 class="font-serif text-base font-medium text-[#1a1917]">
                    No companies found
                </h3>
                <p
                    class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-[#73716b]"
                >
                    No organizations match your current search criteria or
                    active filters. Try adjusting your query or resetting all
                    filters.
                </p>
                <button
                    type="button"
                    @click="resetFilters"
                    class="mt-5 cursor-pointer rounded bg-[#1a1917] px-4 py-2 text-xs font-medium text-white transition-colors hover:bg-black"
                >
                    Reset all filters
                </button>
            </section>

            <Pagination :links="(props.companies as any)?.links" />
        </main>
    </div>
</template>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    .fullwing-shell,
    .fullwing-shell * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
