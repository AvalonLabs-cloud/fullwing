<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Prop {
    links: any;
}

defineProps<Prop>();
</script>

<template>
    <nav
        v-if="links.length"
        aria-label="Pagination"
        class="mt-8 flex flex-wrap items-center justify-center gap-1.5 border-t border-[#e4e2dd] pt-4 sm:justify-start"
    >
        <template v-for="(link, index) in links" :key="index">
            <!-- Disabled State (Previous / Next / Ellipsis when URL is null) -->
            <span
                v-if="link.url === null"
                v-html="link.label"
                class="inline-flex h-9 min-w-[38px] cursor-not-allowed items-center justify-center rounded-xl border border-[#e4e2dd] bg-neutral-100/70 px-3 text-xs font-semibold text-neutral-400 opacity-60 select-none"
            />

            <!-- Active / Clickable Link State -->
            <Link
                v-else
                :href="link.url"
                v-html="link.label"
                preserve-scroll
                class="inline-flex h-9 min-w-[38px] items-center justify-center rounded-xl border px-3 text-xs font-semibold shadow-xs transition-all duration-150 select-none active:scale-[0.98]"
                :class="
                    link.active
                        ? 'border-[#1a1917] bg-[#1a1917] text-white shadow-xs'
                        : 'border-[#e4e2dd] bg-white text-neutral-700 hover:border-neutral-400 hover:bg-neutral-50 hover:text-neutral-900'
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
