<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
defineProps({ active: Boolean });
defineEmits(['navigate']);
</script>

<template>
    <SectionHeading id="about-heading">About</SectionHeading>
    <p class="text-stone-600">Placeholder for About.</p>
</template>
