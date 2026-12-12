<template>
 <EmployerDashBoardLayout :type="props.type" :user="props.user">
   <PositionForm :form-type="'store'" :category="props.category"/>
 </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import PositionForm from '@/components/PositionForm.vue';
const props = defineProps([
    'type',
    'user',
    'category'
])

</script>

<style>

</style>
