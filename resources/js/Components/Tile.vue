<script setup>
defineProps({
    dark: { type: Boolean, default: false },
    as: { type: String, default: 'div' },
});
</script>

<template>
    <component
        :is="as"
        class="relative overflow-hidden rounded-[10px] border p-3"
        :class="dark ? 'border-ink bg-ink text-paper' : 'border-line bg-white text-stone-800'"
    >
        <slot />
    </component>
</template>
