<script setup>
import Tile from './Tile.vue';

defineProps({ album: { type: Object, required: true } });
</script>

<template>
    <Tile as="a" :href="album.href" dark class="group flex items-stretch gap-4 p-0! sm:gap-6">
        <img :src="album.cover" :alt="`Cover of ${album.title}`" width="1200" height="1200" class="ml-3 size-24 shrink-0 self-center rounded object-cover sm:ml-0 sm:h-auto sm:min-h-32 sm:w-36 sm:self-stretch sm:rounded-none" loading="lazy" />
        <div class="min-w-0 flex-1 self-center py-3 pr-4 sm:flex sm:items-center sm:justify-between sm:gap-6 sm:pr-5">
            <div>
                <span class="text-xs text-stone-400">{{ album.kind }}</span>
                <h3 class="text-xl font-semibold leading-tight text-paper sm:text-2xl">{{ album.title }}</h3>
                <p class="mt-1 max-w-xl text-sm text-stone-400">{{ album.summary }}</p>
            </div>
            <span class="mt-2 inline-block rounded-full border border-white/40 px-3 py-1 text-xs whitespace-nowrap text-paper transition-colors group-hover:bg-paper group-hover:text-ink sm:mt-0">
                <i class="fa-solid fa-music mr-1" aria-hidden="true"></i>Listen
            </span>
        </div>
    </Tile>
</template>
