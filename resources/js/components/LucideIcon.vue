<script setup lang="ts">
import {
    BookOpen,
    BrainCircuit,
    Code,
    Database,
    Globe,
    Layers,
    Lightbulb,
    MessageSquareCode,
    Network,
    Rocket,
    Server,
    Sparkles,
    Zap,
} from 'lucide-vue-next';
import type { Component } from 'vue';

const props = defineProps<{
    name: string;
}>();

const iconMap: Record<string, Component> = {
    'book-open': BookOpen,
    'brain-circuit': BrainCircuit,
    code: Code,
    database: Database,
    globe: Globe,
    layers: Layers,
    lightbulb: Lightbulb,
    'message-square-code': MessageSquareCode,
    network: Network,
    rocket: Rocket,
    server: Server,
    sparkles: Sparkles,
    zap: Zap,
};

const resolvedIcon = iconMap[props.name] ?? BookOpen;
</script>

<template>
    <component :is="resolvedIcon" />
</template>
