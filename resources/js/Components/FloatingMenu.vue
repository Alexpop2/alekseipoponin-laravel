<script setup>
defineProps({ modelValue: { type: String, required: true } });
const emit = defineEmits(['update:modelValue']);

const items = [
    { id: 'about', label: 'About', icon: 'fa-regular fa-user' },
    { id: 'resume', label: 'Resume', icon: 'fa-regular fa-rectangle-list' },
    { id: 'projects', label: 'Projects', icon: 'fa-solid fa-briefcase' },
    { id: 'contact', label: 'Contact', icon: 'fa-regular fa-envelope' },
];
</script>

<template>
    <nav
        aria-label="Sections"
        class="fixed inset-x-0 bottom-0 z-50 border-t border-line bg-paper/95 backdrop-blur lg:inset-x-auto lg:bottom-5 lg:left-1/2 lg:-translate-x-1/2 lg:rounded-xl lg:border lg:shadow-2xl"
    >
        <ul class="flex justify-around lg:justify-center">
            <li v-for="(item, i) in items" :key="item.id" class="min-w-0 flex-1 lg:flex-none" :class="{ 'lg:border-l lg:border-line': i > 0 }">
                <button
                    type="button"
                    class="flex w-full flex-col items-center px-2 py-2.5 text-sm sm:px-5 transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-ink"
                    :class="modelValue === item.id ? 'font-semibold text-ink' : 'text-stone-600'"
                    :aria-current="modelValue === item.id ? 'true' : undefined"
                    @click="emit('update:modelValue', item.id)"
                >
                    <i :class="item.icon" aria-hidden="true"></i>
                    <span class="mt-0.5">{{ item.label }}</span>
                </button>
            </li>
        </ul>
    </nav>
</template>
