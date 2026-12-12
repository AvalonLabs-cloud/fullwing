<template>
    <EmployerDashBoardLayout :user="props.user" :type="props.type">
        <CompanyPageComponent
            :company="props.company_details"
            :positions="props.company_listings"
            :filter-list="props.filterList"
        />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import CompanyPageComponent from '@/components/CompanyPageComponent.vue';
const props = defineProps([
    'user',
    'type',
    'company_details',
    'company_listings',
    'filterList',
]);
</script>

<style></style>
