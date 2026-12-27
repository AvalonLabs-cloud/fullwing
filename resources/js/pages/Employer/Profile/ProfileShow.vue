<template>
    <EmployerDashBoardLayout :user="props.user" :type="props.type">
        <EmployerProfile
            :user="user"
            :company="company"
            :profile_pic="props.profile_pic"
            :showUserProfileComponentIndustryField="false"
        />
    </EmployerDashBoardLayout>
</template>

<script lang="ts" setup>
import EmployerDashBoardLayout from '@/components/EmpoyerDashBoardLayout/EmployerDashBoardLayout.vue';
import EmployerProfile from '@/components/EmployerProfile.vue';
const props = defineProps(['user', 'company', 'type', 'profile_pic']);
</script>

<style></style>
