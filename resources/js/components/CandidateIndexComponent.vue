<template>
    <main class="max-w-5xl mx-auto w-full px-4 sm:px-8 py-8 sm:py-10 space-y-6 flex-1">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1a1917]">
                    {{ type === "search" ? "Talent Pool" : "Candidates" }}
                </h1>
            </div>
        </div>

        <div v-if="!candidates.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="relative sm:col-span-2 lg:col-span-1">
                <svg class="w-4 h-4 text-[#8c8980] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input v-model="searchQuery" type="text" placeholder="Search by candidate name, email, or role..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#e4e2dd] bg-white text-[#1a1917] placeholder-[#8c8980] focus:outline-none focus:ring-2 focus:ring-[#1a1917] focus:border-transparent transition-all" />
            </div>
        </div>
        <div class="space-y-4">
            <div v-if="!props.candidates.length" class="p-12 text-center bg-white border border-[#e4e2dd] rounded-2xl">
                <p class="text-sm font-semibold text-[#1a1917]">
                    No candidates found
                </p>
                <p class="text-xs text-[#736f66] mt-1">
                    Try resetting your search query or adjusting your filters.
                </p>
                <button @click="
                    searchQuery = '';
                selectedPosition = '';
                selectedStatus = '';
                selectedMaterial = '';
                "
                    class="mt-4 px-3 py-1.5 text-xs font-semibold rounded-md border border-[#e4e2dd] text-[#1a1917] hover:bg-[#fbfaf8]">
                    Reset Filters
                </button>
            </div>
            <article v-if="!!props.candidates.length" v-for="candidate in props.candidates" :key="candidate.id"
                class="bg-white border border-[#e4e2dd] rounded-2xl p-6 sm:p-7 shadow-sm hover:border-[#c9c5bd] transition-all space-y-4">
                <div @click="navigateToCandidate(candidate.id)"
                    class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div>
                            <a v-if="type === 'search'" @click.prevent="navigateToCandidate(candidate)"
                                class="group inline-flex items-center text-lg sm:text-xl font-bold tracking-tight text-[#1a1917] hover:underline">
                                {{ candidate.user.name }}
                                <svg class="w-3.5 h-3.5 ml-1.5 text-[#8c8980] opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                            <a v-if="type === 'index'" @click.prevent="navigateToCandidate(candidate)"
                                class="group inline-flex items-center text-lg sm:text-xl font-bold tracking-tight text-[#1a1917] hover:underline">
                                {{ candidate.candidate_name }}
                                <svg class="w-3.5 h-3.5 ml-1.5 text-[#8c8980] opacity-0 group-hover:opacity-100 transition-opacity"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                            <p v-if="type === 'index'" class="text-xs text-[#736f66] mt-0.5">
                                Applied for
                                <span class="font-medium text-[#1a1917]">{{
                                    candidate.position.title
                                }}</span>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 self-start">
                        <a :href="`/show/candidate?id=${candidate.id}`" @click.prevent="navigateToCandidate(candidate)"
                            class="inline-flex items-center px-4 py-2 text-xs font-semibold rounded-lg bg-[#1a1917] text-white hover:bg-[#33312e] active:scale-[0.98] transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1a1917]">
                            View Profile
                        </a>
                        <!-- <button type="button" @click="handleEmail(candidate)"
                            class="inline-flex items-center px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#e4e2dd] bg-white text-[#1a1917] hover:bg-[#fbfaf8] hover:border-[#c9c5bd] active:scale-[0.98] transition-all focus:outline-none focus:ring-2 focus:ring-[#1a1917]">
                            Email
                        </button> -->
                    </div>
                </div>
                <p v-if="candidate.bio" class="text-xs sm:text-sm text-[#3b3834] leading-relaxed line-clamp-2 italic">
                    "{{ candidate.bio }}"
                </p>

                <div
                    class="pt-3 border-t border-[#f4f2ee] flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-[#736f66]">
                    <!-- Email -->
                    <span class="inline-flex items-center hover:text-[#1a1917] hover:underline">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-[#8c8980]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        {{ candidate.user.email }}
                    </span>
                    <div v-if="candidate.resume_file" class="flex items-start max-w-full">
                        <svg class="w-3.5 h-3.5 mr-1.5 mt-0.5 shrink-0 text-[#8c8980]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="font-medium text-[#1a1917] break-all">
                            {{
                                typeof candidate.resume_file === "object"
                                    ? candidate.resume_file.name
                                    : candidate.resume_file
                            }}
                            <span v-if="candidate.resume_file.size"
                                class="text-xs font-normal text-[#8c8980] ml-1 whitespace-nowrap">
                                ({{ candidate.resume_file.size }})
                            </span>
                        </span>
                    </div>

                    <a v-if="candidate.portfolio_link" :href="candidate.portfolio_link" target="_blank"
                        rel="noopener noreferrer" class="inline-flex items-center hover:text-[#1a1917] hover:underline">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-[#8c8980]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                        </svg>
                        {{ candidate.portfolio_link }}
                    </a>
                </div>
            </article>
        </div>
    </main>
</template>

<script setup>
import PositionApplicantController from "@/actions/App/Http/Controllers/PositionApplicantController";
import TalentPoolController from "@/actions/App/Http/Controllers/TalentPoolController";
import candidates from "@/routes/candidates";
import { router } from "@inertiajs/vue3";
import { ref, computed, watch } from "vue";
const props = defineProps({
    type: "index" | "search",

    candidates: {
        type: Array,
    },
    positions: {
        type: Array,
    },
});

const emit = defineEmits(["view-candidate", "email-candidate", "export"]);

const searchQuery = ref("");
const selectedPosition = ref("");
const selectedStatus = ref("");
const selectedMaterial = ref("");

const performSearchForIndex = (query) => {
    router.get(
        PositionApplicantController.filter.url(),
        { filter: query.trim() },
        {
            only: ['candidates'],
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },

    );
};

const performSearchForSearchType = (query) => {
    router.get(
        PositionApplicantController.candidateSearch.url(),
        { filter: query.trim() },
        {
            only: ['candidates'],
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },

    );
};

watch(searchQuery, (newValue) => {
    if (props.type === 'index') {
          performSearchForIndex(newValue);
    }
    if (props.type ==='search') {
        performSearchForSearchType(newValue)
    }
   
},);

const navigateToCandidate = (candidate) => {
    if (props.type === "search") {
        router.get(
            TalentPoolController.index.url(candidate.id),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    } else {
        router.get(
            PositionApplicantController.applicantDetail[
                "/candidate/{positionApplicant}"
            ].url(candidate.id),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }
};

const handleEmail = async (candidate) => {
    try {
        await navigator.clipboard.writeText(candidate?.user?.email);
    } catch (err) {
        console.error("Failed to copy email: ", err);
    }
};

</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=JetBrains+Mono:wght@400;500;600&display=swap");

:deep(body) {
    font-family:
        "Open Sans",
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        sans-serif;
}
</style>
