<template>
    <EmployerDashBoardLayout :type="'job-seeker'">
        <CandidateEditComponent
            :application="{
                id: 8021,
                req_code: 'REQ-8021-DES',
                role_title: 'Senior Product Designer',
                company_name: 'Klarity Studio',
                workplace_model: 'London, Hybrid',
                evaluation_stage: 'Stage 2 of 4',
                full_name: 'Alexandra Chen',
                email: 'alexandra@example.com',
                phone: '+1 (555) 234-8901',
                residence: 'London, United Kingdom',
                resume_filename: 'alexandra_chen_portfolio_cv.pdf',
                resume_filesize: '1.4 MB',
                portfolio_url: 'https://chen.design/work',
                cover_letter: `Hi Klarity Team,\n\nOver the past four years, I have focused heavily on building scalable multi-tenant design systems and data-intensive tooling. What draws me most to Klarity is your deliberate balance of mechanical performance and typographic rigor.\n\nIn my most recent role, I unified three fragmented platform products into a consolidated component architecture that reduced customer onboarding cycle times by 32%. I would relish the opportunity to bring that rigorous design thinking and cross-functional momentum to the Core Platforms division in London.\n\nLooking forward to connecting with the team.\n\nWarm regards,\nAlexandra`,
            }"
        />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import CandidateEditComponent from '@/components/CandidateEditComponent.vue';
</script>

<style></style>
