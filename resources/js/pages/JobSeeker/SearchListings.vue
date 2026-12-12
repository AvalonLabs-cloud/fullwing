<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <PositionIndex
            :Jobs="Jobs"
            :type="type"
            :filterList="props.filterList"
        />
    </EmployerDashBoardLayout>
</template>
<script setup lang="ts">
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionIndex from '@/components/PositionIndex.vue';

interface Props {
    Jobs?: any;
    type: 'employer' | 'job_seeker';
    user: any;
    filterList?: any;
}
const props = defineProps<Props>();
console.log('search listings', props.filterList);
</script>
