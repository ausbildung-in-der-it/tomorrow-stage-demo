<script setup lang="ts">
import { marked } from 'marked';
import { computed } from 'vue';

const props = defineProps<{
    content: string;
}>();

const html = computed(() => {
    return marked.parse(props.content, {
        breaks: true,
        gfm: true,
    }) as string;
});
</script>

<template>
    <div class="prose prose-neutral dark:prose-invert max-w-none" v-html="html" />
</template>
