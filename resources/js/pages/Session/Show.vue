<script setup lang="ts">
import {
    ArrowLeft,
    CheckCircle2,
    Clock,
    ExternalLink,
    Lightbulb,
    Quote,
    Sparkles,
} from 'lucide-vue-next';
import { computed } from 'vue';
import AppLayout from '@/components/AppLayout.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';

interface Nugget {
    emoji: string;
    title: string;
    content: string;
    key_insight: string;
    example: string;
}

interface Source {
    title: string;
    url: string;
}

interface ContentData {
    introduction: string;
    learning_objectives: string[];
    nuggets: Nugget[];
    key_takeaways: string[];
    sources: Source[];
}

interface SessionData {
    id: number;
    topic: string;
    author: string;
    status: string;
    content: ContentData | null;
    created_at: string;
}

const props = defineProps<{
    session: SessionData;
}>();

const nuggets = computed<Nugget[]>(() => {
    if (!props.session.content?.nuggets) {
        return [];
    }

    const n = props.session.content.nuggets;

    return Array.isArray(n) ? n : Object.values(n);
});

const objectives = computed<string[]>(() => {
    if (!props.session.content?.learning_objectives) {
        return [];
    }

    const o = props.session.content.learning_objectives;

    return Array.isArray(o) ? o : Object.values(o);
});

const takeaways = computed<string[]>(() => {
    if (!props.session.content?.key_takeaways) {
        return [];
    }

    const t = props.session.content.key_takeaways;

    return Array.isArray(t) ? t : Object.values(t);
});

const sources = computed<Source[]>(() => {
    if (!props.session.content?.sources) {
        return [];
    }

    const s = props.session.content.sources;

    return Array.isArray(s) ? s : Object.values(s);
});
</script>

<template>
    <AppLayout :title="session.topic">
        <div class="space-y-14">
            <!-- Back -->
            <Button
                variant="ghost"
                size="sm"
                as-child
                class="-ml-2 text-muted-foreground"
            >
                <a href="/">
                    <ArrowLeft class="mr-1 size-4" />
                    Alle Lerneinheiten
                </a>
            </Button>

            <!-- Header -->
            <div class="space-y-5">
                <div
                    class="flex items-center gap-3 text-sm text-muted-foreground"
                >
                    <Badge
                        variant="secondary"
                        class="gap-1.5 rounded-full px-3"
                    >
                        <Clock class="size-3" :stroke-width="2" />
                        ~5 min
                    </Badge>
                    <Separator
                        orientation="vertical"
                        class="h-4"
                    />
                    <span>{{ session.author }}</span>
                    <Separator
                        orientation="vertical"
                        class="h-4"
                    />
                    <span>
                        {{
                            new Date(
                                session.created_at,
                            ).toLocaleDateString('de-DE', {
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric',
                            })
                        }}
                    </span>
                </div>
                <h1
                    class="text-4xl font-bold tracking-tight sm:text-5xl"
                >
                    {{ session.topic }}
                </h1>
                <p
                    v-if="session.content?.introduction"
                    class="max-w-3xl text-xl leading-relaxed text-muted-foreground"
                >
                    {{ session.content.introduction }}
                </p>
            </div>

            <Separator />

            <!-- Learning Objectives -->
            <Card v-if="objectives.length > 0">
                <CardHeader>
                    <CardTitle
                        class="flex items-center gap-2 text-lg"
                    >
                        <CheckCircle2
                            class="size-5 text-primary"
                            :stroke-width="1.75"
                        />
                        Was du lernen wirst
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="space-y-3">
                        <li
                            v-for="(obj, i) in objectives"
                            :key="i"
                            class="flex items-start gap-3 text-lg"
                        >
                            <span
                                class="mt-0.5 text-muted-foreground"
                                >{{ i + 1 }}.</span
                            >
                            <span>{{ obj }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>

            <!-- Knowledge Nuggets -->
            <div v-if="nuggets.length > 0" class="space-y-8">
                <Card
                    v-for="(nugget, i) in nuggets"
                    :key="i"
                    class="overflow-hidden"
                >
                    <CardHeader class="pb-4">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex size-10 items-center justify-center rounded-lg bg-primary/10"
                            >
                                <Sparkles
                                    class="size-5 text-primary"
                                    :stroke-width="1.75"
                                />
                            </div>
                            <div>
                                <p
                                    class="text-xs font-medium uppercase tracking-widest text-muted-foreground"
                                >
                                    Nugget {{ i + 1 }}
                                </p>
                                <CardTitle class="text-2xl">
                                    {{ nugget.title }}
                                </CardTitle>
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-6">
                        <p
                            class="text-lg leading-relaxed text-foreground/80"
                        >
                            {{ nugget.content }}
                        </p>

                        <!-- Key Insight -->
                        <div
                            class="flex gap-3 rounded-xl border-l-4 border-primary bg-primary/5 p-5"
                        >
                            <Quote
                                class="mt-0.5 size-5 shrink-0 text-primary"
                                :stroke-width="1.75"
                            />
                            <p class="text-base font-medium italic">
                                {{ nugget.key_insight }}
                            </p>
                        </div>

                        <!-- Example -->
                        <div class="rounded-xl bg-muted p-5">
                            <div
                                class="mb-2 flex items-center gap-2"
                            >
                                <Lightbulb
                                    class="size-4 text-muted-foreground"
                                    :stroke-width="1.75"
                                />
                                <span
                                    class="text-sm font-semibold uppercase tracking-wider text-muted-foreground"
                                    >Beispiel</span
                                >
                            </div>
                            <p
                                class="leading-relaxed text-foreground/80"
                            >
                                {{ nugget.example }}
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Key Takeaways -->
            <Card
                v-if="takeaways.length > 0"
                class="border-primary/20 bg-primary/5"
            >
                <CardHeader>
                    <CardTitle
                        class="flex items-center gap-2 text-lg"
                    >
                        <Lightbulb
                            class="size-5 text-primary"
                            :stroke-width="1.75"
                        />
                        Das Wichtigste auf einen Blick
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-4">
                        <div
                            v-for="(takeaway, i) in takeaways"
                            :key="i"
                            class="flex items-start gap-4"
                        >
                            <span
                                class="flex size-7 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-foreground"
                            >
                                {{ i + 1 }}
                            </span>
                            <p class="text-lg leading-relaxed">
                                {{ takeaway }}
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Sources -->
            <div v-if="sources.length > 0" class="space-y-4">
                <h3
                    class="text-sm font-semibold uppercase tracking-wider text-muted-foreground"
                >
                    Quellen
                </h3>
                <div class="flex flex-wrap gap-2">
                    <Badge
                        v-for="(source, i) in sources"
                        :key="i"
                        variant="outline"
                        class="rounded-full"
                        as-child
                    >
                        <a
                            :href="source.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5"
                        >
                            <ExternalLink class="size-3" />
                            {{ source.title }}
                        </a>
                    </Badge>
                </div>
            </div>

            <Separator />

            <!-- Back -->
            <div class="flex justify-center pb-8">
                <Button
                    variant="outline"
                    as-child
                    class="rounded-full px-6"
                >
                    <a href="/">
                        <ArrowLeft class="mr-2 size-4" />
                        Alle Lerneinheiten
                    </a>
                </Button>
            </div>
        </div>
    </AppLayout>
</template>
