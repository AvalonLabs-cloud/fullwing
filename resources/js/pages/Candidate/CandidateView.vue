<script setup lang="ts">
import { computed } from 'vue';
import { Form, router } from '@inertiajs/vue3';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionApplicantController from '@/actions/App/Http/Controllers/PositionApplicantController';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { pushNotiVueNotifications } from '@/composables/pushNotiVueNotifications';

const form = useForm({});

const props = defineProps(['candidate', 'type', 'user']);

const laravelDate = props.candidate.created_at;

const date = new Date(laravelDate);

const formatted = new Intl.DateTimeFormat('en-US', {
    dateStyle: 'medium',
    timeStyle: 'short',
}).format(date);

const emit = defineEmits(['back', 'email', 'download-resume']);

const candidateData = computed(() => ({
    candidate_name: props.candidate?.candidate_name || '',
    email: props.candidate?.email || '',
    position_title: props.candidate?.position?.title || '',
    applied_time_ago: formatted || '',
    resume_file: props.candidate?.resume_file || {},
    portfolio_link: props.candidate?.portfolio_link || '',
    cover_letter: props.candidate?.cover_letter || ``,
}));

const portfolioDomain = computed(() => {
    const link = candidateData.value.portfolio_link;
    if (!link) return '—';
    try {
        const url = new URL(link.startsWith('http') ? link : `https://${link}`);
        return url.hostname.replace(/^www\./, '');
    } catch (e) {
        return link;
    }
});
const formattedCoverLetter = computed(() => {
    return candidateData.value.cover_letter.trim()
        ? candidateData.value.cover_letter.split('\n\n')
        : [];
});
const navigateToEditProfile = (id: number | string) => {
    router.get(PositionApplicantController.applicantDetailEdit.url(Number(id)));
};

async function handleDownloadResume() {
    try {
        const response = await axios.get(
            PositionApplicantController.download.url(props.candidate.id),
            {
                responseType: 'blob',
            },
        );

        console.log('blob response', response);

        const blob = new Blob([response.data]);

        const url = window.URL.createObjectURL(blob);

        const link = document.createElement('a');

        link.href = url;
        link.download = 'document.pdf';

        document.body.appendChild(link);

        link.click();

        link.remove();

        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.error('Download failed:', error);
    }
}

const handleEmail = async () => {
    try {
        await navigator.clipboard.writeText(props?.candidate?.user?.email);
    } catch (err) {
        console.error('Failed to copy email: ', err);
    }
};
</script>

<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <main class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-8 sm:py-10">
            <section
                class="space-y-8 rounded-2xl border border-[#e4e2dd] bg-white p-6 shadow-sm sm:p-10"
            >
                <div
                    class="flex flex-col justify-between gap-6 border-b border-[#e4e2dd] pb-6 sm:flex-row sm:items-start"
                >
                    <div class="space-y-2">
                        <!-- Candidate Title -->
                        <h1
                            class="pt-1 text-2xl font-bold tracking-tight text-[#1a1917] sm:text-3xl"
                        >
                            {{ props.candidate.candidate_name }}
                        </h1>
                        <p class="flex flex-col gap-y-2 text-sm text-[#736f66]">
                            <span>
                                Applied To {{ candidateData.position_title }}
                            </span>

                            <span>
                                Applied At {{ candidateData.applied_time_ago }}
                            </span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <!-- <button type="button" @click.prevent="handleEmail"
                            class="inline-flex items-center px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#e4e2dd] bg-white text-[#1a1917] hover:bg-[#fbfaf8] hover:border-[#c9c5bd] active:scale-[0.98] transition-all focus:outline-none focus:ring-2 focus:ring-[#1a1917]">
                            <svg class="w-4 h-4 mr-1.5 text-[#736f66]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Email
                        </button> -->

                        <a
                            v-if="candidateData.portfolio_link"
                            :href="candidateData.portfolio_link"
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
                            :disabled="!props.candidate.resume_file === null"
                            type="button"
                            @click="handleDownloadResume"
                            class="inline-flex items-center rounded-lg bg-[#1a1917] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#33312e] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.98]"
                        >
                            <svg
                                v-show="props.candidate.resume_file"
                                class="mr-1.5 h-4 w-4 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                                />
                            </svg>
                            {{
                                props.candidate.resume_file
                                    ? 'Download Resume'
                                    : 'No Uploaded Resume To Download'
                            }}
                        </button>
                    </div>
                </div>
                <div
                    class="grid grid-cols-1 gap-4 rounded-xl border border-[#e4e2dd] bg-[#fbfaf8] p-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <!-- Email -->
                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Email Address
                        </span>
                        <a
                            @click.prevent="handleEmail"
                            class="block truncate text-sm font-medium text-[#1a1917] hover:underline"
                        >
                            {{ candidateData.email }}
                        </a>
                    </div>
                    <div v-if="candidateData.portfolio_link" class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Portfolio
                        </span>
                        <a
                            v-if="candidateData.portfolio_link"
                            :href="candidateData.portfolio_link"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block truncate text-sm font-medium text-[#1a1917] hover:underline"
                        >
                            {{ portfolioDomain }}
                        </a>
                    </div>

                    <div class="space-y-1">
                        <span
                            class="block text-[11px] font-semibold tracking-wider text-[#736f66] uppercase"
                        >
                            Position Applied To
                        </span>
                        <span
                            class="block font-mono text-sm font-medium text-[#1a1917]"
                        >
                            {{ candidateData.position_title }}
                        </span>
                    </div>
                </div>

                <div v-if="formattedCoverLetter" class="space-y-4 pt-2">
                    <h2
                        v-if="formattedCoverLetter.length !== 0"
                        class="text-xs font-semibold tracking-wider text-[#736f66] uppercase"
                    >
                        Cover Letter
                    </h2>

                    <div
                        v-if="formattedCoverLetter"
                        class="max-w-none space-y-4 text-sm leading-relaxed text-[#3b3834]"
                    >
                        <p
                            v-for="(paragraph, index) in formattedCoverLetter"
                            :key="index"
                            class="whitespace-pre-line"
                        >
                            {{ paragraph }}
                        </p>
                    </div>
                </div>
                <button
                    v-if="type === 'job-seeker'"
                    type="button"
                    @click="navigateToEditProfile(props.candidate.id)"
                    class="inline-flex items-center rounded-lg bg-[#1a1917] px-4 py-2 text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#33312e] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.98]"
                >
                    Edit
                </button>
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
