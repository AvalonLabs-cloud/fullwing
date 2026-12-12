<template>
    <div class="relative flex items-center justify-center py-2">
        <div class="w-full border-t border-[#e4e2dd]"></div>
        <span
            class="absolute bg-white px-3 text-xs font-medium tracking-wider text-[#6b6963] uppercase"
            >or continue with</span
        >
    </div>

    <!-- Google OAuth Button -->
    <button
        type="button"
        @click="continueWithGoogle"
        class="flex h-12 w-full items-center justify-center gap-3 rounded-xl border border-[#e4e2dd] bg-white text-sm font-medium text-neutral-800 shadow-xs transition-colors duration-150 hover:bg-neutral-50"
    >
        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24">
            <path
                fill="#4285F4"
                d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.14z"
            />
            <path
                fill="#34A853"
                d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"
            />
            <path
                fill="#FBBC05"
                d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15z"
            />
            <path
                fill="#EA4335"
                d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"
            />
        </svg>
        <span>Continue with Google</span>
    </button>
</template>

<script lang="ts" setup>
import GoogleAuthController from '@/actions/App/Http/Controllers/GoogleAuthController';
const continueWithGoogle = () => {
    window.location.href = GoogleAuthController.redirect.url();
};
</script>

<style></style>
