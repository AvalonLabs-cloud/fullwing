<template>
    <EmployerDashBoardLayout :type="'job-seeker'" :user="props.user">
        <CompanyListComponent
            :companies="props.companies"
            :filter-list="props.filterList"
        />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import CompanyListComponent from '@/components/CompanyListComponent.vue';
const props = defineProps(['companies', 'type', 'user', 'filterList']);
</script>

<style></style>
