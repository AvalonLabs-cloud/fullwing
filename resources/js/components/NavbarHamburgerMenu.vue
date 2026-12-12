<template>
    <!-- Compartment 1 & 2: Hamburger + Brand Identity -->
    <div class="flex items-center gap-3">
        <!-- Hamburger Menu Button (Mobile & Tablet only) -->
        <button
            type="button"
            class="flex h-10 w-10 items-center justify-center rounded-xl text-neutral-700 transition-colors hover:bg-neutral-100 hover:text-neutral-950 focus:ring-2 focus:ring-neutral-900/10 focus:outline-none md:hidden"
            :aria-expanded="isSidebarOpen"
            aria-label="Toggle navigation menu"
            @click="toggleSidebar"
        >
            <!-- Hamburger to X Icon Transformation -->
            <svg
                class="h-5 w-5 transition-transform duration-200"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    v-if="!props.isSidebarOpen"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"
                />
                <path
                    v-else
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 18L18 6M6 6l12 12"
                />
            </svg>
        </button>

        <!-- Brand Emblem & Application Name -->
        <div class="flex items-center gap-2.5 select-none">
            <div
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-neutral-900 text-white shadow-sm"
            >
                <svg
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2.5"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                    />
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight text-neutral-900"
                >Fullwing</span
            >
        </div>
    </div>
</template>

<script lang="ts" setup>
import { ref, onMounted, onUnmounted, h } from 'vue';
const props = defineProps({
    isSidebarOpen: {
        required: true,
    },
});

const emits = defineEmits(['toggleSideBar']);

const isSidebarOpen = ref(false);

const toggleSidebar = () => {
    emits('toggleSideBar');
};
</script>

<style></style>
