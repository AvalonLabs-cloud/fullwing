<template>
    <div>
        <div class="mb-1.5 flex items-center justify-between">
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
                    'h-12 w-full rounded-xl border bg-white pr-16 pl-4 text-sm placeholder-neutral-400 transition-colors focus:outline-none sm:text-base',
                    form.errors.password
                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                ]"
            />
            <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-semibold text-neutral-600 transition-colors hover:text-neutral-900 focus:outline-none"
            >
                {{ showPassword ? 'Hide' : 'Show' }}
            </button>
        </div>
        <p class="mt-1.5 text-xs font-normal text-neutral-500">
            Must be at least 8 characters with letters and numbers.
        </p>
        <p
            v-if="form.invalid('password')"
            class="mt-1 text-xs font-medium text-red-600"
        >
            {{ form.errors.password }}
        </p>
    </div>
</template>

<script lang="ts" setup>
import { ref } from 'vue';
defineProps({
    form: {
        type: Object,
        required: true,
    },
});
const showPassword = ref(false);
</script>

<style></style>
