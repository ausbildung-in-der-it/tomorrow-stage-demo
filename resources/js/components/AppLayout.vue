<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    title?: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-background">
        <Head :title="title" />

        <header class="sticky top-0 z-50 border-b border-border/50 bg-background/80 backdrop-blur-lg">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-8 py-5">
                <Link
                    href="/"
                    class="flex items-center gap-3 transition-opacity hover:opacity-80"
                >
                    <div
                        class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="size-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"
                            />
                            <path
                                d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"
                            />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight"
                        >LernNuggets</span
                    >
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-8 py-12">
            <slot />
        </main>
    </div>
</template>
