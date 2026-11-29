<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
import Tile from '../Components/Tile.vue';
import Chip from '../Components/Chip.vue';
import TimelineItem from '../Components/TimelineItem.vue';
import content from '../content.js';

defineProps({ active: Boolean });
defineEmits(['navigate']);

const { experience, education, skills, languages, also } = content;
</script>

<template>
    <SectionHeading id="resume-heading">Resume</SectionHeading>

    <div class="grid grid-cols-1 gap-2.5 md:grid-cols-2">
        <Tile class="p-4!">
            <h3 class="mb-3 text-sm font-semibold text-ink"><i class="fa-solid fa-briefcase mr-1.5 text-muted" aria-hidden="true"></i>Experience</h3>
            <ul>
                <TimelineItem v-for="job in experience" :key="job.years" :years="job.years" :title="job.company" :subtitle="job.role" :note="job.note" />
            </ul>
        </Tile>

        <Tile class="p-4!">
            <h3 class="mb-3 text-sm font-semibold text-ink"><i class="fa-solid fa-graduation-cap mr-1.5 text-muted" aria-hidden="true"></i>Education</h3>
            <ul>
                <TimelineItem v-for="e in education" :key="e.years" :years="e.years" :title="e.school" :subtitle="e.degree" />
            </ul>
        </Tile>

        <Tile class="p-4! md:col-span-2">
            <h3 class="mb-3 text-sm font-semibold text-ink"><i class="fa-solid fa-tags mr-1.5 text-muted" aria-hidden="true"></i>Skills</h3>
            <div class="flex flex-wrap gap-1.5">
                <Chip v-for="s in skills" :key="s">{{ s }}</Chip>
            </div>
        </Tile>

        <Tile class="p-4!">
            <h3 class="mb-3 text-sm font-semibold text-ink"><i class="fa-solid fa-language mr-1.5 text-muted" aria-hidden="true"></i>Languages</h3>
            <dl class="space-y-2">
                <div v-for="l in languages" :key="l.name">
                    <dt class="font-medium text-ink">{{ l.name }}</dt>
                    <dd class="text-sm text-muted">{{ l.level }}<template v-if="l.extra"> · {{ l.extra }}</template></dd>
                </div>
            </dl>
        </Tile>

        <Tile class="p-4!">
            <h3 class="mb-3 text-sm font-semibold text-ink"><i class="fa-solid fa-list-check mr-1.5 text-muted" aria-hidden="true"></i>Also</h3>
            <ul class="space-y-2 text-sm text-stone-700">
                <li v-for="a in also" :key="a" class="flex gap-2"><i class="fa-solid fa-check mt-1 text-muted" aria-hidden="true"></i>{{ a }}</li>
            </ul>
        </Tile>
    </div>
</template>
