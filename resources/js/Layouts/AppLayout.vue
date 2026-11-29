<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({ title: { type: String, default: '' } });
</script>

<template>
    <Head :title="title" />
    <main class="min-h-screen px-4 pt-4 pb-28 sm:px-6 lg:flex lg:items-center lg:py-0">
        <slot />
    </main>
</template>
