<script setup>
defineProps({
    id: { type: String, required: true },
    active: { type: Boolean, default: false },
    isDesktop: { type: Boolean, default: false },
});
</script>

<template>
    <section
        :id="id"
        :aria-labelledby="`${id}-heading`"
        :inert="isDesktop && !active ? true : undefined"
        class="mt-4 scroll-mt-4 rounded-[14px] bg-paper p-5 shadow-xl transition-[opacity,visibility] duration-300 sm:p-8 lg:absolute lg:inset-0 lg:mt-0 lg:overflow-y-auto lg:rounded-l-none lg:shadow-none"
        :class="isDesktop && !active ? 'lg:invisible lg:opacity-0' : 'lg:visible lg:opacity-100'"
    >
        <slot />
    </section>
</template>
