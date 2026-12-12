<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <PositionShow
            :job="job"
            :type="type"
            :applicants="applicants"
            @delete-job="deleteJob"
        />
    </EmployerDashBoardLayout>
</template>

<script setup lang="ts">
import PositionController from '@/actions/App/Http/Controllers/PositionController';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionShow from '@/components/PositionShow.vue';
import { router } from '@inertiajs/vue3';
interface Prop {
    job: any;
    applicants?: any;
    type: 'employer' | 'job_seeker';
    user: any;
}
const props = defineProps<Prop>();

const deleteJob = (id: any) => {
    router.delete(PositionController.destroy.url(Number(id)));
};
</script>

<style scoped>
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
