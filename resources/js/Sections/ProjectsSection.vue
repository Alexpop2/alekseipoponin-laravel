<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
defineProps({ active: Boolean });
defineEmits(['navigate']);
</script>

<template>
    <SectionHeading id="projects-heading">Projects</SectionHeading>
    <p class="text-stone-600">Placeholder for Projects.</p>
</template>
