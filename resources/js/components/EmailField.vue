<template>
    <!-- Email Address Field -->
    <div>
        <label
            for="email"
            class="mb-1.5 block text-sm font-medium text-neutral-800"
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
                    'h-12 w-full rounded-xl border bg-white px-4 text-sm placeholder-neutral-400 transition-colors focus:outline-none sm:text-base',
                    form.errors.email
                        ? 'border-red-500 focus:border-red-500 focus:ring-1 focus:ring-red-500'
                        : 'border-[#e4e2dd] focus:border-[#1a1917] focus:ring-1 focus:ring-[#1a1917]',
                ]"
            />
        </div>
        <p
            v-if="form.invalid('email')"
            class="mt-1.5 text-xs font-medium text-red-600"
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
