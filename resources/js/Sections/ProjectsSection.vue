<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
import ProjectTile from '../Components/ProjectTile.vue';
import content from '../content.js';

defineProps({ active: Boolean });
defineEmits(['navigate']);

const byId = Object.fromEntries(content.projects.map((p) => [p.id, p]));
</script>

<template>
    <SectionHeading id="projects-heading">Projects</SectionHeading>

    <div class="grid grid-cols-1 gap-2.5 md:grid-cols-4 md:auto-rows-[minmax(110px,auto)]">
        <ProjectTile :project="byId.opend2k" size="featured" class="md:col-span-3 md:row-span-3" />
        <ProjectTile :project="byId.ninacare" size="tall" class="md:row-span-3" />
        <ProjectTile :project="byId.imemo" size="wide" class="md:col-span-2 md:row-span-2" />
        <ProjectTile :project="byId.afjournal" size="small" class="md:row-span-2" />
        <ProjectTile :project="byId.coopnotes" size="small" class="md:row-span-2" />
    </div>
</template>
