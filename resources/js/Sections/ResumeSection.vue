<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
defineProps({ active: Boolean });
defineEmits(['navigate']);
</script>

<template>
    <SectionHeading id="resume-heading">Resume</SectionHeading>
    <p class="text-stone-600">Placeholder for Resume.</p>
</template>
