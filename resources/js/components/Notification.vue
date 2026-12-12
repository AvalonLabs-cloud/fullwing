<script setup lang="ts">
import { Notivue, Notification } from 'notivue';
</script>

<template>
    <Notivue v-slot="item">
        <Notification :item="item" />
    </Notivue>
</template>
