<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <PositionForm :form-type="props.formType" :initial-data="props.job" />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionForm from '@/components/PositionForm.vue';
const props = defineProps(['job', 'user', 'type', 'formType']);
</script>

<style></style>
