<script setup lang="ts">
interface Props {
    title: string;
    description: string;
    buttonText: string;
    badge?: string;
    disabled?: boolean;
    loading?: boolean;
}

withDefaults(defineProps<Props>(), {
    badge: '',
    disabled: false,
    loading: false,
});

defineEmits<{
    (e: 'click'): void;
}>();
</script>

<template>
    <div
        class="group relative flex flex-col justify-between rounded-2xl border border-[#e8e6e1] bg-white p-7 transition-all duration-200 hover:border-[#cfcbc3] hover:shadow-[0_4px_20px_-4px_rgba(26,25,23,0.05)]"
    >
        <!-- Top Content -->
        <div class="flex-1">
            <!-- Header row: Icon & Optional Badge -->
            <div class="mb-6 flex items-center justify-between gap-3">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#ece9e2] bg-[#f7f6f3] text-[#1a1917] transition-transform duration-200 group-hover:scale-[1.03]"
                >
                    <slot name="icon">
                        <svg
                            class="h-5 w-5 text-[#2d2c28]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.75"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M13 10V3L4 14h7v7l9-11h-7z"
                            />
                        </svg>
                    </slot>
                </div>

                <!-- <span
          v-if="badge"
          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f5f3ef] text-[#5c5a54] border border-[#eae7e0]"
        >
          {{ badge }}
        </span> -->
            </div>

            <!-- Title -->
            <h3
                class="mb-2 text-lg font-semibold tracking-tight text-[#1a1917]"
            >
                {{ title }}
            </h3>

            <!-- Description -->
            <p class="text-sm leading-relaxed text-[#73716b]">
                {{ description }}
            </p>
        </div>

        <!-- Action Button (Seamless footer, no rigid border line) -->
        <div class="mt-8">
            <button
                type="button"
                :disabled="disabled || loading"
                class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#1a1917] px-4 text-xs font-medium tracking-wide text-white transition-all duration-150 hover:bg-[#2d2c28] focus:ring-2 focus:ring-[#1a1917] focus:ring-offset-2 focus:outline-none active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50"
                @click="$emit('click')"
            >
                <svg
                    v-if="loading"
                    class="h-3.5 w-3.5 animate-spin text-white"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                    ></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                </svg>

                <span>{{ buttonText }}</span>

                <svg
                    v-if="!loading"
                    class="h-3.5 w-3.5 text-white/80 transition-transform duration-150 group-hover:translate-x-0.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M14 5l7 7m0 0l-7 7m7-7H3"
                    />
                </svg>
            </button>
        </div>
    </div>
</template>
