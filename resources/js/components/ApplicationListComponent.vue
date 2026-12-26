<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Pagination from './Pagination.vue';
import { router } from '@inertiajs/vue3';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';

const props = defineProps<{
    applications: {
        data: any[];
        links?: any;
    };
}>();

const emit = defineEmits<{
    (e: 'view-details', id: number | string): void;
    (e: 'withdraw', id: number | string): void;
    (e: 'download-resume', filename: string): void;
    (e: 'page-change', page: number): void;
}>();

// Filter & Search states
const searchQuery = ref('');
const isSearchOpen = ref(false);
const activeFilter = ref<'all' | 'in_review' | 'interviewing' | 'submitted'>(
    'all',
);
const currentPage = ref(1);
console.log(props.applications);

const filteredApplications = computed(() => {
    return props.applications.data.filter((app) => {
        // Search query filter
        // if (searchQuery.value.trim() !== '') {
        //   const q = searchQuery.value.toLowerCase();
        //   const matchTitle = app.role_title.toLowerCase().includes(q);
        //   const matchCompany = app.company_name.toLowerCase().includes(q);
        //   const matchReq = app.req_code.toLowerCase().includes(q);
        //   if (!matchTitle && !matchCompany && !matchReq) return false;
        // }

        return true;
    });
});

const formattedDate = computed(() => {
    return (date: string | number | Date) => {
        const parsedDate = new Date(date);
        return new Intl.DateTimeFormat('en-US', {
            dateStyle: 'medium',
            timeStyle: 'short',
        }).format(parsedDate);
    };
});

const navigationToDetail = (id: any) => {
    router.get(
        PositionApplicantController.applicantDetail[
            '/job-seeker/application-detail/{positionApplicant}'
        ].url(Number(id)),
        {
            preserveState: true,
        },
    );
};

const toggleSearch = () => {
    isSearchOpen.value = !isSearchOpen.value;
    if (!isSearchOpen.value) {
        searchQuery.value = '';
    }
};

const handleWithdraw = (id) => {
    if (confirm('Are you sure you want to withdraw this application?')) {
        router.post(`/withdraw/application/${id}`, {}, {
            preserveScroll: true,
            onSuccess: () => {
            
            },
        });
    }
};


watch(
    () => searchQuery.value,
    (newSearchQueryValue) => {
        router.get(
            PositionApplicantController.applicationsList.url(),
            { search: newSearchQueryValue },
            {
                only: ['applications'],
                preserveState: true,
                preserveScroll: true,
            },
        );
    },
    { deep: true },
);
</script>

<template>
    <div
        class="flex min-h-screen flex-col justify-between bg-[#fbfaf8] font-sans text-[#1a1917] antialiased selection:bg-[#1a1917] selection:text-white"
    >
        <main class="mx-auto w-full max-w-4xl flex-1 px-6 py-12">
            <section
                class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-start"
            >
                <div>
                    <h1
                        class="mb-1 text-2xl font-bold tracking-tight text-[#1a1917]"
                    >
                        My Applications
                    </h1>
                </div>
            </section>

            <div class="mb-8 flex flex-wrap items-center gap-3">
                <div class="flex items-center">
                    <button
                        type="button"
                        @click="toggleSearch"
                        title="Search applications"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#e4e2dd] bg-white text-[#73716b] transition-colors hover:border-[#1a1917] hover:text-[#1a1917] focus:outline-none"
                        :class="{
                            'border-[#1a1917] text-[#1a1917]': isSearchOpen,
                        }"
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
                    </button>

                    <transition name="slide-fade">
                        <input
                            v-if="isSearchOpen"
                            v-model="searchQuery"
                            type="text"
                            placeholder="Filter by role or company..."
                            class="ml-2 h-9 w-48 rounded-lg border border-[#e4e2dd] bg-white px-3 text-xs focus:border-[#1a1917] focus:outline-none sm:w-60"
                            autoFocus
                        />
                    </transition>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <button
                        type="button"
                        @click="activeFilter = 'all'"
                        class="rounded-lg px-3.5 py-1.5 text-xs font-semibold tracking-wide uppercase transition-colors"
                        :class="
                            activeFilter === 'all'
                                ? 'bg-[#1a1917] text-white'
                                : 'text-[#73716b] hover:bg-[#f2efe9] hover:text-[#1a1917]'
                        "
                    ></button>
                </div>
            </div>
            <div v-if="filteredApplications.length > 0" class="space-y-4">
                <article
                    v-for="app in filteredApplications"
                    :key="app.id"
                    class="relative rounded-2xl border border-[#f0ede6] bg-white p-6 transition-all duration-150 hover:border-[#e4e2dd] sm:p-7"
                >
                    <div
                        class="mb-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-start"
                    >
                        <div>
                            <p class="mb-2 text-xs font-medium text-[#73716b]">
                                Applied Date
                            </p>

                            <!-- Position Title -->
                            <h2
                                class="mb-1 text-base font-bold tracking-tight text-[#1a1917]"
                            >
                                {{ formattedDate(app.created_at) }}
                            </h2>

                            <!-- Company & Workplace Details -->
                            <p class="text-xs text-[#5c5a54]">
                                {{ app.position.title }} ·
                                {{ app.position.workplace_type
                                }}<span v-if="app.position.location"
                                    >, {{ app.position.location }}</span
                                >.
                            </p>
                        </div>

                        <!-- View Details Action -->
                        <button
                            type="button"
                            @click="navigationToDetail(app.id)"
                            class="self-start rounded-xl border border-[#e4e2dd] px-4 py-2 text-xs font-semibold tracking-wider text-[#1a1917] uppercase transition-all hover:border-[#1a1917] hover:bg-[#fbfaf8] focus:outline-none"
                        >
                            View Details
                        </button>
                    </div>

                    <!-- Document & Extra Information Bar -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-t border-[#f4f2ee] pt-4 text-xs text-[#5c5a54]"
                    >
                        <div
                            class="flex flex-wrap items-center gap-x-4 gap-y-2"
                        >
                            <!-- Uploaded Resume File Badge -->
                            <button
                                type="button"
                                @click="
                                    $emit(
                                        'download-resume',
                                        app.resume_filename,
                                    )
                                "
                                class="inline-flex cursor-pointer items-center gap-1.5 hover:text-[#1a1917] hover:underline focus:outline-none"
                            >
                                <svg
                                    class="h-3.5 w-3.5 text-[#73716b]"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    />
                                </svg>
                                <span
                                    >{{ app.resume_filename }}
                                    <span class="text-[#8c8983]"
                                        >({{ app.resume_filesize }})</span
                                    ></span
                                >
                            </button>

                            <template v-if="app.portfolio_url">
                                <span class="text-[#d8d5cd]">|</span>
                                <a
                                    :href="app.portfolio_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 underline hover:text-[#1a1917] focus:outline-none"
                                >
                                    <svg
                                        class="h-3.5 w-3.5 text-[#73716b]"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
                                        />
                                    </svg>
                                    <span>{{
                                        app.portfolio_url.replace(
                                            /^https?:\/\//,
                                            '',
                                        )
                                    }}</span>
                                </a>
                            </template>
                        </div>

                        <!-- Withdraw Application Action -->
                        <div>
                            <button
                                type="button"
                                @click="handleWithdraw(app.id)"
                                class="text-[11px] font-semibold tracking-wider text-[#73716b] uppercase transition-colors hover:text-red-700 focus:outline-none"
                            >
                                Withdraw Application
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Empty State -->
            <div
                v-else
                class="my-6 rounded-2xl border border-[#f0ede6] bg-white p-12 text-center"
            >
                <p class="mb-1 text-sm font-semibold text-[#1a1917]">
                    No applications found
                </p>
                <p class="text-xs text-[#73716b]">
                    {{
                        searchQuery
                            ? 'Try adjusting your search criteria or filter.'
                            : 'You have not submitted any applications in this view.'
                    }}
                </p>
            </div>
        </main>

        <Pagination v-if="applications?.links" :links="applications?.links" />
    </div>
</template>

<style scoped>
/* Smooth transition for inline search box */
.slide-fade-enter-active {
    transition: all 0.15s ease-out;
}
.slide-fade-leave-active {
    transition: all 0.1s ease-in;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
    opacity: 0;
    transform: translateX(-6px);
}

/* Accessibility: Honor reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
