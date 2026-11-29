<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import AppLayout from '../Layouts/AppLayout.vue';
import PersonCard from '../Components/PersonCard.vue';
import SectionPanel from '../Components/SectionPanel.vue';
import FloatingMenu from '../Components/FloatingMenu.vue';
import AboutSection from '../Sections/AboutSection.vue';
import ResumeSection from '../Sections/ResumeSection.vue';
import ProjectsSection from '../Sections/ProjectsSection.vue';
import ContactSection from '../Sections/ContactSection.vue';
import { useIsDesktop } from '../Composables/useIsDesktop.js';

const sections = [
    { id: 'about', component: AboutSection },
    { id: 'resume', component: ResumeSection },
    { id: 'projects', component: ProjectsSection },
    { id: 'contact', component: ContactSection },
];

const section = ref('about');
const isDesktop = useIsDesktop();

function go(id) {
    section.value = id;
    if (!isDesktop.value) {
        document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// On mobile, the menu follows scrolling.
let observer;
watch(isDesktop, async (desktop) => {
    observer?.disconnect();
    if (desktop) return;
    await nextTick();
    observer = new IntersectionObserver(
        (entries) => {
            const visible = entries.filter((e) => e.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
            if (visible) section.value = visible.target.id;
        },
        { rootMargin: '-40% 0px -50% 0px' },
    );
    sections.forEach(({ id }) => {
        const el = document.getElementById(id);
        if (el) observer.observe(el);
    });
}, { immediate: true });
onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <AppLayout>
        <div class="relative mx-auto w-full max-w-6xl lg:flex lg:h-[min(85vh,720px)]">
            <PersonCard />
            <div class="lg:relative lg:my-auto lg:h-[92%] lg:flex-1">
                <SectionPanel v-for="s in sections" :id="s.id" :key="s.id" :active="section === s.id" :is-desktop="isDesktop">
                    <component :is="s.component" :active="section === s.id" @navigate="go" />
                </SectionPanel>
            </div>
        </div>
        <FloatingMenu :model-value="section" @update:model-value="go" />
    </AppLayout>
</template>
