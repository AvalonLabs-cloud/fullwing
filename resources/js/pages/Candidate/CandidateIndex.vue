<script setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import CandidateIndexComponent from '@/components/CandidateIndexComponent.vue';
import Pagination from '@/components/Pagination.vue';
const props = defineProps(['candidates', 'type', 'candidateIndexType', 'user']);
console.log(props.candidates);
</script>

<template>
    <EmployerDashBoardLayout :type="props.type" :user="props.user">
        <CandidateIndexComponent
            :candidates="props.candidates.data"
            :type="props.candidateIndexType"
        />
        <Pagination :links="props.candidates.links" />
    </EmployerDashBoardLayout>
</template>
