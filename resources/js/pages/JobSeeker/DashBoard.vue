<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <header
            class="flex w-full items-start justify-start bg-white px-4 py-8"
        >
            <h1
                class="text-2xl font-bold tracking-tight text-neutral-900 sm:text-3xl"
            >
                Dashboard
            </h1>
        </header>

        <EmployerCardActions
            title="Search Listings"
            badge="PUBLISH"
            badge-type="success"
            description="Search and browse open job listings."
            button-text="Explore Listings"
            @click="exploreListings"
        >
            <template #icon>
                <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="11" cy="11" r="8" />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 21-4.35-4.35"
                    />
                </svg>
            </template>
        </EmployerCardActions>

        <EmployerCardActions
            title="Expore Companies"
            badge="WORKFLOW"
            badge-type="neutral"
            description="Discover and filter open job listings across multiple companies."
            button-text="Search Companies"
            @click="searchCompanies"
        >
            <template #icon>
                <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="11" cy="11" r="8" />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 21-4.35-4.35"
                    />
                </svg>
            </template>
        </EmployerCardActions>

        <EmployerCardActions
            title="View All Applications"
            badge-type="neutral"
            description="View all your submitted job applications."
            button-text="View Applications"
            @click="viewAllApplications"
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
                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z"
                    />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </template>
        </EmployerCardActions>
        <EmployerCardActions
            title="View Job Reccomendations"
            badge-type="neutral"
            description="View job recommendations based on your profile."
            button-text="View Reccomendations"
            @click="viewJobReccomendations"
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
                        d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z"
                    />
                    <circle cx="12" cy="12" r="3" />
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
import JobSeekerController from '@/actions/App/Http/Controllers/JobSeekerController';

const exploreListings = () =>
    router.get(JobSeekerController.jobSeekerListingSearch.url());
const viewAllApplications = () =>
    router.get(PositionApplicantController.applicationsList.url());
const searchCompanies = () =>
    router.get(PositionApplicantController.viewAllCompanies.url());
const viewJobReccomendations = () =>
    router.get(JobSeekerController.jobSeekerJobReccomendations.url());

const props = defineProps(['type', 'user']);
</script>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
