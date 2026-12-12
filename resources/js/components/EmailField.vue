<template>
    <!-- Email Address Field -->
    <div>
        <label
            for="email"
            class="block text-sm font-medium text-neutral-800 mb-1.5"
            >Email address</label
        >
        <div class="relative">
            <input
                id="email"
                v-model="form.email"
                @change="form.validate('email')"
                type="email"
                name="email"
                placeholder="alex@company.com"
                :class="[
                    'w-full h-12 px-4 rounded-xl border bg-white text-sm sm:text-base placeholder-neutral-400 focus:outline-none transition-colors',
                    form.errors.email
                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                ]"
            />
        </div>
        <p
            v-if="form.invalid('email')"
            class="text-xs text-red-600 mt-1.5 font-medium"
        >
            {{ form.errors.email }}
        </p>
    </div>
</template>

<script lang="ts" setup>
defineProps({
    form: {
        type: Object,
        required: true,
    },
});
</script>

<style></style>
