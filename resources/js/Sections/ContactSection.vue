<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
defineProps({ active: Boolean });
defineEmits(['navigate']);
</script>

<template>
    <SectionHeading id="contact-heading">Contact</SectionHeading>
    <p class="text-stone-600">Placeholder for Contact.</p>
</template>
