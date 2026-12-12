<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <JobSeekerReccomedationPageComponent
            :Jobs="Jobs"
            :type="type"
            :filterList="props.filterList"
        />
    </EmployerDashBoardLayout>
</template>
<script setup lang="ts">
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import JobSeekerReccomedationPageComponent from '@/components/JobSeekerReccomedationPageComponent.vue';

interface Props {
    Jobs?: any;
    type: 'employer' | 'job_seeker';
    user: any;
    filterList?: any;
}
const props = defineProps<Props>();
console.log('application page props', props.filterList);
</script>
