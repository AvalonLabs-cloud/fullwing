<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Prop{
    links: any;
}

defineProps<Prop>();
</script>

<template>
    <nav
        v-if="links.length"
        aria-label="Pagination"
        class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 mt-8 pt-4 border-t border-[#e4e2dd]"
    >
        <template v-for="(link, index) in links" :key="index">
            <!-- Disabled State (Previous / Next / Ellipsis when URL is null) -->
            <span
                v-if="link.url === null"
                v-html="link.label"
                class="inline-flex items-center justify-center min-w-[38px] h-9 px-3 rounded-xl text-xs font-semibold text-neutral-400 bg-neutral-100/70 border border-[#e4e2dd] select-none cursor-not-allowed opacity-60"
            />

            <!-- Active / Clickable Link State -->
            <Link
                v-else
                :href="link.url"
                v-html="link.label"
                preserve-scroll
                class="inline-flex items-center justify-center min-w-[38px] h-9 px-3 rounded-xl text-xs font-semibold border transition-all duration-150 select-none shadow-xs active:scale-[0.98]"
                :class="
                    link.active
                        ? 'bg-[#1a1917] text-white border-[#1a1917] shadow-xs'
                        : 'bg-white text-neutral-700 border-[#e4e2dd] hover:bg-neutral-50 hover:text-neutral-900 hover:border-neutral-400'
                "
            />
        </template>
    </nav>
</template>

<style scoped>
@media (prefers-reduced-motion: reduce) {
  * {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
</style>
