<template>
    <!-- Compartment 1 & 2: Hamburger + Brand Identity -->
      <div class="flex items-center gap-3">
        <!-- Hamburger Menu Button (Mobile & Tablet only) -->
        <button
          type="button"
          class="md:hidden w-10 h-10 rounded-xl flex items-center justify-center text-neutral-700 hover:text-neutral-950 hover:bg-neutral-100 transition-colors focus:outline-none focus:ring-2 focus:ring-neutral-900/10"
          :aria-expanded="isSidebarOpen"
          aria-label="Toggle navigation menu"
          @click="toggleSidebar"
        >
          <!-- Hamburger to X Icon Transformation -->
          <svg class="w-5 h-5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
          <div class="w-8 h-8 rounded-lg bg-neutral-900 flex items-center justify-center text-white shrink-0 shadow-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </div>
          <span class="text-xl font-bold tracking-tight text-neutral-900">Fullwing</span>
        </div>
      </div>

</template>

<script lang="ts" setup>
import { ref, onMounted, onUnmounted, h } from 'vue';
const props = defineProps({
    isSidebarOpen: {
        required: true,
    }
})

const emits = defineEmits(['toggleSideBar'])

const isSidebarOpen = ref(false);

const toggleSidebar = () => {
   emits('toggleSideBar')
};


</script>

<style>

</style>
