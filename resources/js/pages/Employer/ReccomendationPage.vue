<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <CompanyCandidateReccomendation
            :candidates="props.candidates"
            :filterList="props.filterList"
        />
    </EmployerDashBoardLayout>
</template>
<script setup lang="ts">
import CompanyCandidateReccomendation from '@/components/CompanyCandidateReccomendation.vue';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import JobSeekerReccomedationPageComponent from '@/components/JobSeekerReccomedationPageComponent.vue';

interface Props {
    candidates?: any;
    type: 'employer' | 'job_seeker';
    user: any;
    filterList?: any;
}
const props = defineProps<Props>();
</script>
