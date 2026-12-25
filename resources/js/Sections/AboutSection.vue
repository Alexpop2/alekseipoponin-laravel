<script setup>
import SectionHeading from '../Components/SectionHeading.vue';
import Tile from '../Components/Tile.vue';
import Chip from '../Components/Chip.vue';
import content from '../content.js';

defineProps({ active: Boolean });
const emit = defineEmits(['navigate']);

const { person, current, stack } = content;
const opend2k = content.projects.find((p) => p.id === 'opend2k');
const findMe = person.links.filter((l) => l.href.startsWith('http'));
</script>

<template>
    <SectionHeading id="about-heading">About</SectionHeading>

    <div class="grid auto-rows-[minmax(64px,auto)] grid-cols-1 gap-2.5 min-[420px]:grid-cols-2 md:grid-cols-3">
        <Tile class="min-[420px]:col-span-2 md:col-span-3">
            <p class="text-[15px] leading-relaxed text-stone-700">
                {{ person.bioShort }} {{ person.bioAlbum.before }}
                <a :href="person.bioAlbum.href" class="font-medium text-ink underline underline-offset-2 hover:no-underline">{{ person.bioAlbum.title }}</a>.
            </p>
        </Tile>

        <Tile dark class="flex flex-col justify-between md:row-span-2">
            <span class="text-xs text-stone-400">Currently</span>
            <a :href="current.url" target="_blank" rel="noopener" class="text-xl font-semibold hover:underline">{{ current.company }}</a>
            <span class="text-xs text-stone-400">{{ person.title }} · since {{ current.since }}</span>
        </Tile>

        <Tile
            as="button"
            type="button"
            class="group min-h-[170px] p-0! text-left min-[420px]:row-span-2 md:col-span-2"
            @click="emit('navigate', 'projects')"
        >
            <img
                :src="opend2k.aboutImage.src"
                :alt="opend2k.aboutImage.alt"
                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                loading="lazy"
            />
            <span class="absolute inset-x-0 bottom-0 bg-gradient-to-b from-transparent to-black/80 px-3 pt-8 pb-2.5 text-white">
                <span class="block font-semibold">{{ opend2k.title }}</span>
                <span class="block text-xs text-stone-200">Dune 2000, rebuilt natively · open source</span>
            </span>
        </Tile>

        <Tile class="map-paper md:col-span-2">
            <span class="block text-xs text-muted">Based in</span>
            <span class="font-semibold text-ink">{{ person.location }}</span>
            <span class="absolute top-[42%] right-[28%] h-3 w-3 rounded-full border-2 border-white bg-ink shadow-[0_0_0_5px_rgba(0,0,0,0.12)]" aria-hidden="true"></span>
        </Tile>

        <Tile class="flex flex-col justify-between">
            <span class="text-xs text-muted">Find me</span>
            <span class="flex flex-wrap gap-x-3 gap-y-1 text-sm font-medium">
                <a v-for="l in findMe" :key="l.label" :href="l.href" target="_blank" rel="noopener" class="hover:underline">
                    <i :class="l.icon" class="mr-1" aria-hidden="true"></i>{{ l.label }}
                </a>
            </span>
        </Tile>

        <Tile class="flex flex-wrap items-center gap-1.5 min-[420px]:col-span-2 md:col-span-3">
            <span class="mr-1 text-xs text-muted">Stack</span>
            <Chip v-for="s in stack" :key="s">{{ s }}</Chip>
        </Tile>
    </div>
</template>

<style scoped>
.map-paper {
    background:
        repeating-linear-gradient(0deg, #eceae6 0 1px, transparent 1px 16px),
        repeating-linear-gradient(90deg, #eceae6 0 1px, #f9f8f6 1px 16px);
}
</style>
