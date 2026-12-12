<script setup lang="ts">
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';

interface JobSeekerProfile {
    id: number;
    user_id: number;
    location?: string | null;
    bio?: string | null;
    industry?: string | null;
    skills?: string[] | null;
    portfolio_url?: string | null;
    photo_path?: string | null;
    work_experience?: string | null;
}

interface User {
    id: number;
    name: string;
    email: string;
}

const props = defineProps<{
    user: User | null;
    type?: string | null;
    job_seeker_profile?: JobSeekerProfile | null;
}>();

const emit = defineEmits<{
    (e: 'back'): void;
    (e: 'email', email: string): void;
    (e: 'view-photo', photoPath: string): void;
}>();

const profileData = computed(() => {
    const profile = props.job_seeker_profile;

    return {
        id: profile?.id ?? null,
        name: props.user?.name || 'Unnamed Candidate',
        email: props.user?.email || '',
        location: profile?.location || '',
        industry: profile?.industry || '',
        bio: profile?.bio || '',
        portfolioUrl: profile?.portfolio_url || '',
        photoPath: profile?.photo_path || '',
        workExperience: profile?.work_experience || '',
        skills: Array.isArray(profile?.skills) ? profile.skills : [],
    };
});

const normalizedPortfolioUrl = computed(() => {
    const link = profileData.value.portfolioUrl.trim();
    if (!link) return '';
    return link.startsWith('http://') || link.startsWith('https://')
        ? link
        : `https://${link}`;
});

const portfolioDomain = computed(() => {
    if (!normalizedPortfolioUrl.value) return '—';
    try {
        const url = new URL(normalizedPortfolioUrl.value);
        return url.hostname.replace(/^www\./, '');
    } catch {
        return profileData.value.portfolioUrl;
    }
});

const bioParagraphs = computed(() => {
    return profileData.value.bio
        ? profileData.value.bio.split(/\n\s*\n/).filter(Boolean)
        : [];
});

const workExperienceParagraphs = computed(() => {
    return profileData.value.workExperience
        ? profileData.value.workExperience.split(/\n\s*\n/).filter(Boolean)
        : [];
});

const navigateToEditProfile = (id: number | string | null) => {
    if (!id) return;
    router.get(PositionApplicantController.applicantDetailEdit.url(Number(id)));
};

const handleEmail = () => {
    if (!profileData.value.email) return;
    emit('email', profileData.value.email);
    window.location.href = `mailto:${profileData.value.email}`;
};

const handleOpenPhoto = () => {
    if (!profileData.value.photoPath) return;
    emit('view-photo', profileData.value.photoPath);
    window.open(profileData.value.photoPath, '_blank', 'noopener,noreferrer');
};
</script>

<template>
    <EmployerDashBoardLayout
        :type="props.type ?? undefined"
        :user="props.user ?? undefined"
    >
        <main class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-8 sm:py-10">
            <section
                class="space-y-8 rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-sm sm:p-10"
            >
                <!-- Header -->
                <div
                    class="flex flex-col justify-between gap-6 border-b border-[#e4e2dd] pb-6 sm:flex-row sm:items-start"
                >
                    <div class="flex items-start gap-4">
                        <img
                            v-if="profileData.photoPath"
                            :src="profileData.photoPath"
                            :alt="`${profileData.name} profile photo`"
                            class="h-16 w-16 shrink-0 rounded-full border border-[#e4e2dd] object-cover"
                        />

                        <div class="space-y-1.5">
                            <h1
                                class="pt-0.5 text-2xl font-bold tracking-tight text-[#1a1917] sm:text-3xl"
                            >
                                {{ profileData.name }}
                            </h1>

                            <p
                                v-if="
                                    profileData.industry || profileData.location
                                "
                                class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-[#736f66]"
                            >
                                <span v-if="profileData.industry">
                                    {{ profileData.industry }}
                                </span>
                                <span
                                    v-if="
                                        profileData.industry &&
                                        profileData.location
                                    "
                                    aria-hidden="true"
                                    >•</span
                                >
                                <span v-if="profileData.location">
                                    {{ profileData.location }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <!-- <button v-if="profileData.email" type="button" @click="handleEmail"
                            class="inline-flex items-center px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#e4e2dd] bg-white text-[#1a1917] hover:bg-[#fbfaf8] hover:border-[#c9c5bd] active:scale-[0.98] transition-all focus:outline-none focus:ring-2 focus:ring-[#1a1917]">
                            <svg class="w-4 h-4 mr-1.5 text-[#736f66]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Email
                        </button> -->

                        <a
                            v-if="normalizedPortfolioUrl"
                            :href="normalizedPortfolioUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center rounded-lg border border-[#e4e2dd] bg-white px-3.5 py-2 text-xs font-semibold text-[#1a1917] transition-all hover:border-[#c9c5bd] hover:bg-[#fbfaf8] focus:ring-2 focus:ring-[#1a1917] focus:outline-none active:scale-[0.98]"
                        >
                            <svg
                                class="mr-1.5 h-4 w-4 text-[#736f66]"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                />
                            </svg>
                            Portfolio
                        </a>

                        <button
                            v-if="profileData.photoPath"
                            type="button"
                            @click="handleOpenPhoto"
                            class="inline-flex items-center rounded-lg bg-[#1a1917] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#33312e] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.98]"
                        >
                            View Photo
                        </button>
                    </div>
                </div>

                <!-- Summary Grid -->
                <div
                    class="grid grid-cols-1 gap-4 rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] p-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Email Address
                        </span>
                        <a
                            v-if="profileData.email"
                            :href="`mailto:${profileData.email}`"
                            class="block truncate text-sm font-medium text-[#1a1917] hover:underline"
                        >
                            {{ profileData.email }}
                        </a>
                        <span v-else class="block text-sm text-[#736f66]"
                            >—</span
                        >
                    </div>

                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Portfolio
                        </span>
                        <a
                            v-if="normalizedPortfolioUrl"
                            :href="normalizedPortfolioUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block truncate text-sm font-medium text-[#1a1917] hover:underline"
                        >
                            {{ portfolioDomain }}
                        </a>
                        <span v-else class="block text-sm text-[#736f66]"
                            >—</span
                        >
                    </div>

                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Industry
                        </span>
                        <span
                            class="block truncate font-mono text-sm font-medium text-[#1a1917]"
                        >
                            {{ profileData.industry || '—' }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Location
                        </span>
                        <span
                            class="block truncate text-sm font-medium text-[#1a1917]"
                        >
                            {{ profileData.location || '—' }}
                        </span>
                    </div>
                </div>

                <!-- Skills -->
                <div
                    v-if="profileData.skills.length > 0"
                    class="space-y-3 pt-1"
                >
                    <h2
                        class="text-xs font-semibold tracking-wider text-[#736f66] uppercase"
                    >
                        Skills
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="(skill, index) in profileData.skills"
                            :key="`${skill}-${index}`"
                            class="inline-flex items-center rounded-full border border-[#e4e2dd] bg-[#fbfaf8] px-3 py-1 text-xs font-medium text-[#1a1917]"
                        >
                            {{ skill }}
                        </span>
                    </div>
                </div>

                <!-- Bio -->
                <div v-if="bioParagraphs.length > 0" class="space-y-4 pt-2">
                    <h2
                        class="text-xs font-semibold tracking-wider text-[#736f66] uppercase"
                    >
                        Bio
                    </h2>
                    <div
                        class="max-w-none space-y-4 text-sm leading-relaxed text-[#3b3834]"
                    >
                        <p
                            v-for="(paragraph, index) in bioParagraphs"
                            :key="index"
                            class="whitespace-pre-line"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </div>

                <!-- Work Experience -->
                <div
                    v-if="workExperienceParagraphs.length > 0"
                    class="space-y-4 pt-2"
                >
                    <h2
                        class="text-xs font-semibold tracking-wider text-[#736f66] uppercase"
                    >
                        Work Experience
                    </h2>
                    <div
                        class="max-w-none space-y-4 text-sm leading-relaxed text-[#3b3834]"
                    >
                        <p
                            v-for="(
                                paragraph, index
                            ) in workExperienceParagraphs"
                            :key="index"
                            class="whitespace-pre-line"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </div>

                <!-- Edit Action -->
                <div
                    v-if="type === 'job-seeker' && profileData.id"
                    class="pt-2"
                >
                    <button
                        type="button"
                        @click="navigateToEditProfile(profileData.id)"
                        class="inline-flex items-center rounded-lg bg-[#1a1917] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#33312e] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.98]"
                    >
                        Edit Profile
                    </button>
                </div>
            </section>
        </main>
    </EmployerDashBoardLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=JetBrains+Mono:wght@400;500;600&display=swap');

:deep(body) {
    font-family:
        'Open Sans',
        -apple-system,
        BlinkMacSystemFont,
        'Segoe UI',
        Roboto,
        sans-serif;
}
</style>
