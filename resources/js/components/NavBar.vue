<template>
    <header
        class="fixed top-0 right-0 left-0 z-40 flex h-16 items-center justify-between border-b border-[#e4e2dd] bg-[#fbfaf8]/95 px-4 backdrop-blur-md transition-colors sm:px-6"
    >
        <NavbarHamburgerMenu
            @toggle-side-bar="toggleSidebar"
            :is-sidebar-open="isSidebarOpen"
        />
        <div ref="profileMenuRef" class="relative">
            <button
                type="button"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-neutral-900 text-xs font-semibold tracking-wide text-white shadow-sm transition-all hover:ring-2 hover:ring-neutral-900/20 focus:outline-none active:scale-95"
                :aria-expanded="isProfileMenuOpen"
                aria-haspopup="true"
                aria-label="User profile menu"
                @click="toggleProfileMenu"
            >
                <span>{{ emailAbbreviation }}</span>
            </button>

            <!-- Profile Dropdown Menu -->
            <Transition
                enter-active-class="transition duration-150 ease-out"
                enter-from-class="transform scale-95 opacity-0 -translate-y-1"
                enter-to-class="transform scale-100 opacity-100 translate-y-0"
                leave-active-class="transition duration-100 ease-in"
                leave-from-class="transform scale-100 opacity-100 translate-y-0"
                leave-to-class="transform scale-95 opacity-0 -translate-y-1"
            >
                <div
                    v-if="isProfileMenuOpen"
                    class="absolute right-0 z-50 mt-2.5 w-48 rounded-xl border border-[#e4e2dd] bg-white py-1.5 shadow-xl shadow-stone-200/50 focus:outline-none"
                    role="menu"
                    aria-orientation="vertical"
                >
                    <div class="border-b border-[#f0eee9] px-3.5 py-2">
                        <p
                            class="truncate text-xs font-semibold text-neutral-900"
                        >
                            {{ props.user.name }}
                        </p>
                        <p class="truncate text-[11px] text-neutral-400">
                            {{ props.user.email }}
                        </p>
                    </div>

                    <div class="py-1">
                        <button
                            type="button"
                            class="flex w-full items-center gap-2.5 px-3.5 py-2 text-left text-sm text-neutral-700 transition-colors hover:bg-neutral-50 hover:text-neutral-900"
                            role="menuitem"
                            @click="handleRouting('navigateToProfile')"
                        >
                            <svg
                                class="h-4 w-4 text-neutral-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                            <span>Profile</span>
                        </button>
                    </div>

                    <div class="border-t border-[#f0eee9] pt-1">
                        <button
                            type="button"
                            class="flex w-full items-center gap-2.5 px-3.5 py-2 text-left text-sm text-red-600 transition-colors hover:bg-red-50"
                            role="menuitem"
                            @click="logout"
                        >
                            <svg
                                class="h-4 w-4 text-red-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                />
                            </svg>
                            <span>Logout</span>
                        </button>
                    </div>
                </div>
            </Transition>
        </div>
    </header>

    <Transition
        enter-active-class="transition-opacity duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="isSidebarOpen"
            class="fixed inset-0 z-30 bg-neutral-900/30 backdrop-blur-xs md:hidden"
            aria-hidden="true"
            @click="closeSidebar"
        />
    </Transition>

    <aside
        :class="[
            'fixed top-16 bottom-0 left-0 z-30 flex w-64 flex-col justify-between overflow-y-auto border-r border-[#e4e2dd] bg-[#fbfaf8] transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]',
            isSidebarOpen
                ? 'translate-x-0 shadow-2xl'
                : '-translate-x-full md:translate-x-0',
        ]"
        aria-label="Sidebar navigation"
    >
        <div class="space-y-6 p-4">
            <div>
                <p
                    class="mb-2 px-3 text-[11px] font-bold tracking-wider text-neutral-400 uppercase"
                >
                    Platform
                </p>
                <nav class="space-y-1">
                    <button
                        v-for="item in navigationType === 'employer'
                            ? EmployerPlatformNavItems
                            : JobSeekerPlatformNavItems"
                        :key="item.id"
                        type="button"
                        :class="[
                            'flex w-full items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold transition-all duration-150',
                            page.component === item.name
                                ? 'bg-neutral-900 text-white shadow-sm'
                                : 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900',
                        ]"
                        @click="handleNavigate(item.name)"
                    >
                        <div class="flex items-center gap-3">
                            <component
                                :is="item.icon"
                                class="h-4 w-4 shrink-0"
                            />
                            <span>{{ item.label }}</span>
                        </div>
                    </button>
                </nav>
            </div>

            <!-- Settings & Admin Section -->
            <div>
                <p
                    class="mb-2 px-3 text-[11px] font-bold tracking-wider text-neutral-400 uppercase"
                >
                    Settings &amp; Tools
                </p>
                <nav class="space-y-1">
                    <button
                        v-for="item in settingsNavItems"
                        :key="item.id"
                        type="button"
                        :class="[
                            'flex w-full items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold transition-all duration-150',
                            activeNavId === item.id
                                ? 'bg-neutral-900 text-white shadow-sm'
                                : 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900',
                        ]"
                        @click="handleNavigate(item.name)"
                    >
                        <component :is="item.icon" class="h-4 w-4 shrink-0" />
                        <span>{{ item.label }}</span>
                    </button>
                </nav>
            </div>
        </div>
    </aside>
</template>

<script lang="ts" setup>
import { ref, onMounted, onUnmounted, h } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
const page = usePage();
import NavbarHamburgerMenu from './NavbarHamburgerMenu.vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController.js';
import RegistrationController from '@/actions/App/Http/Controllers/RegistrationController.js';
import PositionController from '@/actions/App/Http/Controllers/PositionController.js';
import SettingsController from '@/actions/App/Http/Controllers/SettingsController.js';
import LoginController from '@/actions/App/Http/Controllers/LoginController.js';
import JobSeekerController from '@/actions/App/Http/Controllers/JobSeekerController.js';
import TalentPoolController from '@/actions/App/Http/Controllers/TalentPoolController.js';

const props = defineProps<{
    navigationType: 'employer' | 'job_seeker';
    user: any;
}>();

const emit = defineEmits<{
    (e: 'navigate', routeId: string): void;
    (e: 'profile-action', action: 'profile' | 'settings' | 'logout'): void;
}>();

const isSidebarOpen = ref(false);

const emailAbbreviation = props.user.email.slice(0, 1).toUpperCase();
const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const closeSidebar = () => {
    isSidebarOpen.value = false;
};

const toggleProfileMenu = () => {
    isProfileMenuOpen.value = !isProfileMenuOpen.value;
};

const navigateToCandidateIndex = () => {
    router.get(PositionApplicantController.index.url());
};

const navigateToEmployerDash = () => {
    router.get(RegistrationController.redirectToEmployerDashboard.url());
};

const navigateToJobSeekerDash = () => {
    router.get(RegistrationController.redirectToJobSeekerDashboard.url());
};

const navigateToTalentPool = () => {
    router.get(PositionApplicantController.candidateSearch.url());
};

const navigateToEmployerProfile = () => {
    router.get(SettingsController.showEmployerProfile.url());
};

const navigateToPositionListingForEmployer = () => {
    router.get(PositionController.index.url());
};

const navigateToJobSeekerProfile = () => {
    router.get(PositionApplicantController.profile.url());
};

const navigateToApplicationsList = () => {
    router.get(PositionApplicantController.applicationsList.url());
};

const navigateToExploreJob = () => {
    router.get(JobSeekerController.jobSeekerListingSearch.url());
};

const navigateToCompanies = () => {
    router.get(PositionApplicantController.viewAllCompanies.url());
};

const navigateToJobReccomendation = () => {
    router.get(JobSeekerController.jobSeekerJobReccomendations.url());
};

const isProfileMenuOpen = ref(false);
const profileMenuRef = ref<HTMLElement | null>(null);

const handleKeydown = (e: KeyboardEvent) => {
    if (e.key === 'Escape') {
        isProfileMenuOpen.value = false;
        isSidebarOpen.value = false;
    }
};

const handleNavigate = (name: string) => {
    closeSidebar();
    handleRouting(name);
};

const handleRouting = (name: string) => {
    switch (name) {
        case 'Candidate/CandidateIndex':
            navigateToCandidateIndex();
            break;
        case 'Employer/Index':
            navigateToEmployerDash();
            break;

        case 'Candidate/CandidateSearch':
            navigateToTalentPool();
            break;

        case 'Employer/Jobs/Index':
            navigateToPositionListingForEmployer();
            break;

        case 'navigateToProfile':
            if (props.navigationType === 'employer') {
                navigateToEmployerProfile();
            }
            if (props.navigationType === 'job_seeker') {
                navigateToJobSeekerProfile();
            }
            break;

        case 'JobSeeker/DashBoard':
            navigateToJobSeekerDash();
            break;

        case 'JobSeeker/ApplicationsList':
            navigateToApplicationsList();
            break;

        case 'JobSeeker/SearchListings':
            navigateToExploreJob();
            break;

        case 'JobSeeker/CompaniesList':
            navigateToCompanies();
            break;
        case 'JobSeeker/ReccomendationPage':
            navigateToJobReccomendation();
            break;
        default:
            break;
    }
};

const activeNavId = ref('dashboard');
const currentRouteTitle = ref('Overview');

const onSelectOption = (action: 'profile' | 'settings' | 'logout') => {
    isProfileMenuOpen.value = false;
    emit('profile-action', action);
};

const handleDocumentClick = (e: MouseEvent) => {
    if (
        profileMenuRef.value &&
        !profileMenuRef.value.contains(e.target as Node)
    ) {
        isProfileMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleDocumentClick);
    document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('click', handleDocumentClick);
    document.removeEventListener('keydown', handleKeydown);
});

const DashboardIcon = () =>
    h(
        'svg',
        {
            fill: 'none',
            viewBox: '0 0 24 24',
            stroke: 'currentColor',
            strokeWidth: 2,
        },
        [
            h('path', {
                strokeLinecap: 'round',
                strokeLinejoin: 'round',
                d: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
            }),
        ],
    );

const ProjectsIcon = () =>
    h(
        'svg',
        {
            fill: 'none',
            viewBox: '0 0 24 24',
            stroke: 'currentColor',
            strokeWidth: 2,
        },
        [
            h('path', {
                strokeLinecap: 'round',
                strokeLinejoin: 'round',
                d: 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
            }),
        ],
    );

const MetricsIcon = () =>
    h(
        'svg',
        {
            fill: 'none',
            viewBox: '0 0 24 24',
            stroke: 'currentColor',
            strokeWidth: 2,
        },
        [
            h('path', {
                strokeLinecap: 'round',
                strokeLinejoin: 'round',
                d: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
            }),
        ],
    );

const TeamIcon = () =>
    h(
        'svg',
        {
            fill: 'none',
            viewBox: '0 0 24 24',
            stroke: 'currentColor',
            strokeWidth: 2,
        },
        [
            h('path', {
                strokeLinecap: 'round',
                strokeLinejoin: 'round',
                d: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            }),
        ],
    );

const IntegrationsIcon = () =>
    h(
        'svg',
        {
            fill: 'none',
            viewBox: '0 0 24 24',
            stroke: 'currentColor',
            strokeWidth: 2,
        },
        [
            h('path', {
                strokeLinecap: 'round',
                strokeLinejoin: 'round',
                d: 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z',
            }),
        ],
    );

const settingsNavItems = [
    {
        id: 'editprofile',
        label: 'Edit profile',
        icon: IntegrationsIcon,
        name: 'navigateToProfile',
    },
];

const EmployerPlatformNavItems = [
    {
        id: 'dashboard',
        label: 'Dashboard',
        icon: DashboardIcon,
        name: 'Employer/Index',
    },
    {
        id: 'Listings',
        label: 'Listings',
        icon: MetricsIcon,
        badge: 'Live',
        name: 'Employer/Jobs/Index',
    },
    {
        id: 'Candidates',
        label: 'Candidates',
        icon: ProjectsIcon,
        name: 'Candidate/CandidateIndex',
    },
    {
        id: 'Talent-pool',
        label: 'Talent-pool',
        icon: TeamIcon,
        name: 'Candidate/CandidateSearch',
    },
];

const JobSeekerPlatformNavItems = [
    {
        id: 'dashboard',
        label: 'Dashboard',
        icon: DashboardIcon,
        name: 'JobSeeker/DashBoard',
    },
    {
        id: 'applications',
        label: 'Applications',
        icon: ProjectsIcon,
        name: 'JobSeeker/ApplicationsList',
    },
    {
        id: 'explore jobs',
        label: 'Explore jobs',
        icon: MetricsIcon,
        // badge: "Live",
        name: 'JobSeeker/SearchListings',
    },
    {
        id: 'explore agencies',
        label: 'Explore Agencies',
        icon: MetricsIcon,
        // badge: "Live",
        name: 'JobSeeker/CompaniesList',
    },
    {
        id: 'reccomendations',
        label: 'Job Reccomendations',
        icon: MetricsIcon,
        // badge: "Live",
        name: 'JobSeeker/ReccomendationPage',
    },
];

const logout = () => {
    router.post(LoginController.logout.url());
};
</script>

<style></style>
