import { onBeforeUnmount, onMounted, ref } from 'vue';

// True at Tailwind's `lg` breakpoint and up (panels switch instead of stacking).
export function useIsDesktop() {
    const isDesktop = ref(false);
    let mq;
    const update = () => (isDesktop.value = mq.matches);

    onMounted(() => {
        mq = window.matchMedia('(min-width: 1024px)');
        update();
        mq.addEventListener('change', update);
    });
    onBeforeUnmount(() => mq?.removeEventListener('change', update));

    return isDesktop;
}
