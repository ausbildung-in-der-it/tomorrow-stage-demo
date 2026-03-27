<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Clock } from 'lucide-vue-next';
import AppLayout from '@/components/AppLayout.vue';
import LucideIcon from '@/components/LucideIcon.vue';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';

interface Session {
    id: number;
    topic: string;
    author: string;
    icon: string;
    status: string;
    created_at: string;
}

defineProps<{
    sessions: Session[];
}>();
</script>

<template>
    <AppLayout title="Home">
        <div class="space-y-16">
            <!-- Hero -->
            <div class="space-y-6 pt-8 text-center">
                <h1
                    class="text-5xl font-bold tracking-tight sm:text-6xl"
                >
                    Wissen in 5 Minuten
                </h1>
                <p
                    class="mx-auto max-w-xl text-xl leading-relaxed text-muted-foreground"
                >
                    Kompakte Lerneinheiten zu jedem Thema – von Hand
                    zusammengestellt, recherchiert und auf den Punkt
                    gebracht.
                </p>
            </div>

            <Separator />

            <!-- Sessions -->
            <div v-if="sessions.length > 0" class="space-y-8">
                <h2 class="text-2xl font-bold tracking-tight">
                    Lerneinheiten
                </h2>
                <div
                    class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <Link
                        v-for="session in sessions"
                        :key="session.id"
                        :href="`/sessions/${session.id}`"
                        class="group"
                    >
                        <Card
                            class="h-full transition-all duration-200 group-hover:-translate-y-1 group-hover:border-primary/30 group-hover:shadow-lg"
                        >
                            <CardHeader class="pb-3">
                                <div
                                    class="mb-2 flex size-10 items-center justify-center rounded-lg bg-primary/10"
                                >
                                    <LucideIcon
                                        :name="session.icon"
                                        class="size-5 text-primary"
                                        :stroke-width="1.75"
                                    />
                                </div>
                                <CardTitle
                                    class="text-xl leading-snug"
                                >
                                    {{ session.topic }}
                                </CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div
                                    class="flex items-center gap-1.5 text-sm text-muted-foreground"
                                >
                                    <Clock
                                        class="size-3.5"
                                        :stroke-width="1.75"
                                    />
                                    <span>~5 min</span>
                                    <span class="px-0.5"
                                        >&middot;</span
                                    >
                                    <span>{{
                                        session.author
                                    }}</span>
                                </div>
                            </CardContent>
                        </Card>
                    </Link>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-else
                class="py-20 text-center text-lg text-muted-foreground"
            >
                Noch keine Lerneinheiten vorhanden.
            </div>
        </div>
    </AppLayout>
</template>
