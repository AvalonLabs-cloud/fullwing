<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <ApplicationListComponent :applications="props.applications" />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from "@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue";
import ApplicationListComponent from "@/components/ApplicationListComponent.vue";
const props = defineProps([
    'applications',
    'type',
    'user',

])
</script>

<style></style>
