<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import SectionHeading from '../Components/SectionHeading.vue';
import Tile from '../Components/Tile.vue';
import OsmMap from '../Components/OsmMap.vue';
import TextInput from '../Components/Form/TextInput.vue';
import TextArea from '../Components/Form/TextArea.vue';
import content from '../content.js';

defineProps({ active: Boolean });
defineEmits(['navigate']);

const { contact } = content;
const page = usePage();
const flash = computed(() => page.props.flash?.message);

const form = useForm({ name: '', email: '', message: '', website: '' });

function submit() {
    form.post('/mail', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}
</script>

<template>
    <SectionHeading id="contact-heading">Contact</SectionHeading>

    <div class="grid grid-cols-1 gap-2.5 md:grid-cols-2">
        <Tile class="h-56 p-0! md:col-span-2">
            <OsmMap :lat="contact.map.lat" :lng="contact.map.lng" :zoom="contact.map.zoom" :visible="active" />
        </Tile>

        <Tile class="flex flex-col justify-center">
            <span class="text-xs text-muted">Location</span>
            <span class="font-medium text-ink">{{ contact.location }}</span>
        </Tile>
        <Tile class="flex flex-col justify-center">
            <span class="text-xs text-muted">Email</span>
            <a :href="`mailto:${contact.email}`" class="font-medium break-all text-ink hover:underline">{{ contact.email }}</a>
        </Tile>

        <Tile class="p-4! md:col-span-2">
            <h3 class="mb-3 text-sm font-semibold text-ink">Send a message</h3>

            <p v-if="flash" role="status" class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800">
                <i class="fa-solid fa-check mr-1" aria-hidden="true"></i>{{ flash }}
            </p>

            <form class="space-y-3" novalidate @submit.prevent="submit">
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <TextInput id="name" v-model="form.name" label="Your name" :error="form.errors.name" autocomplete="name" maxlength="100" required />
                    <TextInput id="email" v-model="form.email" type="email" label="Your email" :error="form.errors.email" autocomplete="email" maxlength="254" required />
                </div>
                <TextArea id="message" v-model="form.message" label="Message" :error="form.errors.message" maxlength="5000" required />

                <!-- Honeypot: hidden from people, filled by bots. -->
                <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" />
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-ink px-5 py-2 text-sm font-medium text-paper transition-opacity hover:bg-stone-700 disabled:opacity-40"
                    >
                        {{ form.processing ? 'Sending…' : 'Send' }}
                    </button>
                </div>
            </form>
        </Tile>
    </div>
</template>
