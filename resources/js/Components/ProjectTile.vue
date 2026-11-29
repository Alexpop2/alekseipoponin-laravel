<script setup>
import { ref } from 'vue';
import Tile from './Tile.vue';

const props = defineProps({
    project: { type: Object, required: true },
    size: { type: String, default: 'small' }, // featured | band | wide | small
});

const open = ref(false);
const p = props.project;
const primary = p.links[0];
</script>

<template>
    <!-- Featured: big image with caption and buttons -->
    <Tile v-if="size === 'featured'" class="min-h-[300px] p-0! lg:min-h-0">
        <img :src="p.images[0].src" :alt="p.images[0].alt" class="absolute inset-0 h-full w-full object-cover" loading="lazy" />
        <span class="absolute top-2.5 left-3 rounded-full bg-ink px-2 py-0.5 text-[11px] text-paper">{{ p.kind }}</span>
        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-b from-transparent via-black/60 to-black/90 px-4 pt-14 pb-3 text-white">
            <h3 class="text-lg font-semibold">{{ p.title }}</h3>
            <p class="mt-0.5 max-w-xl text-sm text-stone-200">{{ p.summary }}</p>
            <div class="mt-2.5 flex flex-wrap gap-1.5">
                <a
                    v-for="l in p.links"
                    :key="l.label"
                    :href="l.href"
                    target="_blank"
                    rel="noopener"
                    class="rounded-full border border-white/60 px-2.5 py-0.5 text-xs transition-colors hover:bg-white hover:text-ink"
                >
                    <i v-if="l.icon" :class="l.icon" class="mr-1" aria-hidden="true"></i>{{ l.label }}
                </a>
            </div>
            <p v-if="p.credit" class="mt-2 text-[10px] text-stone-400">{{ p.credit }}</p>
        </div>
    </Tile>

    <!-- Band: current job, a horizontal dark strip -->
    <Tile v-else-if="size === 'band'" dark class="p-4! sm:p-5!">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <div class="shrink-0">
                <span class="text-xs text-stone-400">{{ p.kind }} · {{ p.years }}</span>
                <h3 class="text-2xl font-semibold leading-tight">{{ p.title }}</h3>
            </div>
            <div class="min-w-0 flex-1 text-sm sm:border-l sm:border-white/15 sm:pl-6">
                <p class="font-medium text-paper">{{ p.role }}</p>
                <p class="text-stone-400">{{ p.summary }}</p>
            </div>
            <a
                :href="primary.href"
                target="_blank"
                rel="noopener"
                class="self-start rounded-full border border-white/40 px-3 py-1 text-xs whitespace-nowrap transition-colors hover:bg-paper hover:text-ink sm:self-center"
            >
                Visit {{ primary.label }} <i class="fa-solid fa-arrow-up-right-from-square ml-0.5 text-[10px]" aria-hidden="true"></i>
            </a>
        </div>
    </Tile>

    <!-- Wide: screenshots + expandable details -->
    <Tile v-else-if="size === 'wide'" class="flex flex-col p-0!">
        <div class="grid h-40 shrink-0 grid-cols-2 gap-px bg-line">
            <img v-for="img in p.images" :key="img.src" :src="img.src" :alt="img.alt" class="h-full w-full bg-[#fafaf9] object-contain p-2" loading="lazy" />
        </div>
        <div class="p-3.5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold text-ink">{{ p.title }} <span class="text-xs font-normal text-muted">· {{ p.years }}</span></h3>
                    <p class="mt-0.5 text-sm text-stone-600">{{ p.summary }}</p>
                </div>
                <button
                    v-if="p.details"
                    type="button"
                    class="shrink-0 rounded-full border border-line px-2.5 py-0.5 text-xs text-stone-700 hover:border-ink"
                    :aria-expanded="open"
                    :aria-controls="`${p.id}-details`"
                    @click="open = !open"
                >
                    {{ open ? 'Less' : 'Details' }}
                </button>
            </div>
            <ul v-if="p.details" v-show="open" :id="`${p.id}-details`" class="mt-2 list-disc space-y-0.5 pl-5 text-sm text-stone-600">
                <li v-for="d in p.details" :key="d">{{ d }}</li>
            </ul>
            <div class="mt-2 flex flex-wrap gap-3 text-sm">
                <a v-for="l in p.links" :key="l.label" :href="l.href" target="_blank" rel="noopener" class="font-medium text-ink underline-offset-2 hover:underline">
                    {{ l.label }} <i class="fa-solid fa-arrow-up-right-from-square ml-0.5 text-[10px]" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </Tile>

    <!-- Small: whole tile is a link -->
    <Tile v-else as="a" :href="primary.href" target="_blank" rel="noopener" class="group flex min-h-[170px] flex-col p-0! hover:border-stone-400">
        <img :src="p.images[0].src" :alt="p.images[0].alt" class="min-h-0 w-full flex-1 bg-[#fafaf9] object-contain p-3 transition-transform group-hover:scale-[1.02]" loading="lazy" />
        <div class="border-t border-line px-3 py-2">
            <h3 class="text-sm font-semibold text-ink">{{ p.title }}</h3>
            <p class="text-xs text-muted">{{ p.summary }}</p>
        </div>
    </Tile>
</template>
