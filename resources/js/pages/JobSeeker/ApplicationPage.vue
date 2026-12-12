<template>
  <EmployerDashBoardLayout :type="props.type" :user="props.user">
   <ApplicationForm :position="props.position" :user="props.user"/>
  </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import ApplicationForm from '@/components/ApplicationForm.vue';
const props = defineProps([
    'type',
    'user',
    'position'
])

</script>

<style>

</style>