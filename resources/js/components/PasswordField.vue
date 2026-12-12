<template>
    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label
                for="password"
                class="block text-sm font-medium text-neutral-800"
                >Password</label
            >
        </div>
        <div class="relative">
            <input
                id="password"
                v-model="form.password"
                @change="form.validate('password')"
                :type="showPassword ? 'text' : 'password'"
                name="password"
                placeholder="••••••••••••"
                :class="[
                    'w-full h-12 pl-4 pr-16 rounded-xl border bg-white text-sm sm:text-base placeholder-neutral-400 focus:outline-none transition-colors',
                    form.errors.password
                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                ]"
            />
            <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-semibold text-neutral-600 hover:text-neutral-900 transition-colors focus:outline-none"
            >
                {{ showPassword ? "Hide" : "Show" }}
            </button>
        </div>
        <p class="text-xs text-neutral-500 mt-1.5 font-normal">
            Must be at least 8 characters with letters and numbers.
        </p>
        <p
            v-if="form.invalid('password')"
            class="text-xs text-red-600 mt-1 font-medium"
        >
            {{ form.errors.password }}
        </p>
    </div>
</template>

<script lang="ts" setup>
import { ref } from "vue";
defineProps({
    form: {
        type: Object,
        required: true,
    },
});
const showPassword = ref(false);
</script>

<style></style>
