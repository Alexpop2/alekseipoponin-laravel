<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
import MusicTile from '../Components/MusicTile.vue';
import ProjectTile from '../Components/ProjectTile.vue';
import content from '../content.js';

defineProps({ active: Boolean });
defineEmits(['navigate']);

const byId = Object.fromEntries(content.projects.map((p) => [p.id, p]));
</script>

<template>
    <SectionHeading id="projects-heading">Projects</SectionHeading>

    <div class="grid grid-cols-1 gap-2.5 md:grid-cols-4">
        <ProjectTile :project="byId.opend2k" size="featured" class="md:col-span-4 md:h-[320px]" />
        <MusicTile :album="content.music" class="md:col-span-4" />
        <ProjectTile :project="byId.ninacare" size="band" class="md:col-span-4" />
        <ProjectTile :project="byId.imemo" size="wide" class="md:col-span-3" />
        <ProjectTile :project="byId.afjournal" size="small" />
    </div>
</template>
