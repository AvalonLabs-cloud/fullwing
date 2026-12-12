<template>
      <Notification />
    <div
        class="min-h-screen bg-[#fbfaf8] font-['Open_Sans',sans-serif] text-[#1a1917] antialiased selection:bg-neutral-900 selection:text-white flex flex-col">
        <NavBar :navigation-type="props.type" :user="props.user"/>
        <main class="flex-1 pt-16 md:pl-64 transition-all duration-300">

            <slot>

            </slot>

        </main>
        <footer
            class="md:pl-64 border-t border-[#e4e2dd] bg-[#fbfaf8] py-4 px-6 text-xs text-neutral-400 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ currentYear() }} Fullwing Platform. Crafted by Abadom Emmanuel. the most skilled developer you will ever meet.</span>
        </footer>
    </div>
</template>

<script setup lang="ts">
import NavBar from '@/components/NavBar.vue';
import Notification from "@/components/Notification.vue";
import { Notivue } from 'notivue';
const props = defineProps([
    'type',
    'user',
])

const currentYear = () =>  {
  return new Date().getFullYear();
}


</script>

<style scoped>
/* Accessibility: Honor reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    * {
        transition: none !important;
        animation: none !important;
    }
}
</style>
