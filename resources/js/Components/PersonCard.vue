<script setup>
import content from '../content.js';

const { person, current } = content;
</script>

<template>
    <aside
        class="relative z-10 mx-auto flex w-full max-w-[500px] flex-col overflow-hidden rounded-[14px] bg-paper shadow-[0_30px_60px_rgba(0,0,0,0.5)] lg:mx-0 lg:h-full lg:w-[440px] lg:shrink-0"
    >
        <div
            class="person-photo relative h-[420px] shrink-0 grayscale sm:h-[480px] lg:h-[62%]"
            :style="{ '--photo': `url('${person.photo}')` }"
            role="img"
            :aria-label="`Photo of ${person.name}`"
        >
            <div class="absolute inset-x-0 bottom-0 h-2/5 bg-gradient-to-b from-transparent to-paper"></div>
        </div>
        <div class="flex flex-1 flex-col items-center justify-center px-6 pt-1 pb-6 text-center">
            <h1 class="font-display text-3xl font-semibold tracking-[0.04em] text-ink">{{ person.name }}</h1>
            <p class="mt-1 text-stone-600">{{ person.title }}</p>
            <a
                :href="current.url"
                target="_blank"
                rel="noopener"
                class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-ink px-3 py-1 text-xs text-paper hover:bg-stone-700"
            >
                <span class="text-[8px]" aria-hidden="true">●</span> {{ current.company }} · {{ person.location }}
            </a>
            <ul class="mt-5 flex gap-5 text-lg text-stone-500">
                <li v-for="link in person.links" :key="link.label">
                    <a
                        :href="link.href"
                        :target="link.href.startsWith('http') ? '_blank' : undefined"
                        rel="noopener"
                        :aria-label="link.label"
                        class="transition-colors hover:text-ink"
                    >
                        <i :class="link.icon" aria-hidden="true"></i>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
</template>

<style scoped>
.person-photo {
    background:
        var(--photo) 50% 0 / auto 135% no-repeat,
        radial-gradient(70% 80% at 50% 30%, #d6d3d1, #a8a29e);
}
</style>
