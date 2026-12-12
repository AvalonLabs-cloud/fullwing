<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <header
            class="flex w-full items-start justify-start bg-white px-4 py-8"
        >
            <h1
                class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl"
            >
                DashBoard
            </h1>
        </header>

        <EmployerCardActions
            title="Post a Job"
            badge="PUBLISH"
            badge-type="success"
            description="Create and distribute new job requisitions across multiple networks with custom criteria and automated intake rules."
            button-text="Post Job"
            @click="handlePostJob"
        >
            <template #icon>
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
                        d="M12 4v16m8-8H4"
                    />
                </svg>
            </template>
        </EmployerCardActions>

        <EmployerCardActions
            title="Screen Candidates"
            badge="WORKFLOW"
            badge-type="neutral"
            description="Evaluate inbound applicant submissions, calibrate scoring benchmarks, and advance qualified talent to interviews."
            button-text="Screen Candidates"
            @click="handleScreenCandidates"
        >
            <template #icon>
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
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                    />
                </svg>
            </template>
        </EmployerCardActions>

        <EmployerCardActions
            title="Explore Talent Pool"
            badge="DATABASE"
            badge-type="neutral"
            description="Search and discover pre-vetted engineers, designers, and domain specialists tailored to your tech stack."
            button-text="Explore Talent Pool"
            @click="handleExploreTalent"
        >
            <template #icon>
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
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"
                    />
                </svg>
            </template>
        </EmployerCardActions>
    </EmployerDashBoardLayout>
</template>

<script setup lang="ts">
import EmployerCardActions from '@/components/EmployerCardActions.vue';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import { ref, onMounted, onUnmounted, h } from 'vue';
import { router } from '@inertiajs/vue3';
import PositionController from '@/actions/App/Http/Controllers/PositionController';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';

const handlePostJob = () => router.get(PositionController.create.url());
const handleScreenCandidates = () =>
    router.get(PositionApplicantController.index.url());
const handleExploreTalent = () =>
    router.get(PositionApplicantController.candidateSearch.url());
const props = defineProps(['type', 'user']);
</script>

<style scoped>
/* Accessibility: Honor reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
