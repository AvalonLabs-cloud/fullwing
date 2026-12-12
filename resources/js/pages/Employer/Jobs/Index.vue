<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <PositionIndex
            :Jobs="Jobs"
            @post-job="navigatePostJob"
            :filter-list="props.filterList"
            :type="props.type"
        />
    </EmployerDashBoardLayout>
</template>
<script setup lang="ts">
import PositionController from '@/actions/App/Http/Controllers/PositionController';
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionIndex from '@/components/PositionIndex.vue';
import { router } from '@inertiajs/vue3';
const navigatePostJob = () => {
    router.get(PositionController.create.url());
};

interface Props {
    Jobs?: any;
    type?: any;
    user?: any;
    filterList?: any;
}
const props = defineProps<Props>();
</script>
