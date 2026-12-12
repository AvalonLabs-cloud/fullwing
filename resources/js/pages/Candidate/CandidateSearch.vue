<script setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import CandidateIndexComponent from '@/components/CandidateIndexComponent.vue';
import Pagination from '@/components/Pagination.vue';
const props = defineProps(['candidates', 'type', 'user', 'userType']);
console.log('Candidates:', props.candidates);
</script>

<template>
    <EmployerDashBoardLayout :user="props.user" :type="props.userType">
        <CandidateIndexComponent
            :candidates="props.candidates.data"
            :type="props.type"
        />
        <Pagination :links="props.candidates.links" />
    </EmployerDashBoardLayout>
</template>
