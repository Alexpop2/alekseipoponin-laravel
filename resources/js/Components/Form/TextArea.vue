<script setup>
defineProps({
    id: { type: String, required: true },
    label: { type: String, required: true },
    error: { type: String, default: '' },
});
const model = defineModel({ type: String, default: '' });
</script>

<template>
    <div>
        <label :for="id" class="block text-sm font-medium text-stone-700">{{ label }}</label>
        <textarea
            :id="id"
            v-model="model"
            rows="5"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            class="mt-1 block w-full resize-y rounded-lg border border-line bg-white px-3 py-2 text-[15px] text-ink outline-none focus:border-ink focus:ring-1 focus:ring-ink"
            v-bind="$attrs"
        ></textarea>
        <p v-if="error" :id="`${id}-error`" class="mt-1 text-sm text-red-700">{{ error }}</p>
    </div>
</template>
