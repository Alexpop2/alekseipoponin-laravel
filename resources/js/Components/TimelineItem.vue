<script setup>
defineProps({
    years: { type: String, required: true },
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    note: { type: String, default: '' },
});
</script>

<template>
    <li class="relative border-l border-line pb-5 pl-5 last:pb-0">
        <span class="absolute top-1.5 -left-[5px] h-2.5 w-2.5 rounded-full border-2 border-paper bg-ink" aria-hidden="true"></span>
        <span class="inline-block rounded-full border border-line px-2 text-xs text-muted">{{ years }}</span>
        <p class="mt-1 font-medium leading-snug text-ink">{{ title }}</p>
        <p v-if="subtitle" class="text-sm text-stone-600">{{ subtitle }}</p>
        <p v-if="note" class="text-sm text-muted">{{ note }}</p>
    </li>
</template>
