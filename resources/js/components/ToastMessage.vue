<script setup>
import { onBeforeUnmount, watch } from 'vue';

const DURATION = 8000;

const props = defineProps({
    message: { type: String, default: '' },
    type: { type: String, default: 'success' },
    labels: { type: Object, required: true },
});
const emit = defineEmits(['close']);

let timer;

watch(
    () => props.message,
    (message) => {
        clearTimeout(timer);

        // Erros ficam na tela até serem fechados.
        if (message && props.type === 'success') {
            timer = setTimeout(() => emit('close'), DURATION);
        }
    },
);

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <Teleport to="body">
        <div role="status" class="fixed top-4 right-4 z-50 w-[calc(100%-2rem)] max-w-md">
            <Transition
                enter-active-class="transition duration-300 motion-reduce:transition-none"
                enter-from-class="translate-x-12 opacity-0"
                leave-active-class="transition duration-200 motion-reduce:transition-none"
                leave-to-class="translate-x-12 opacity-0"
            >
                <div
                    v-if="message"
                    class="relative flex items-center gap-4 overflow-hidden rounded-xl p-5 text-white shadow-2xl ring-1 shadow-black/60 ring-white/25"
                    :class="type === 'success' ? 'bg-emerald-700' : 'bg-red-700'"
                >
                    <span
                        aria-hidden="true"
                        class="flex size-12 shrink-0 items-center justify-center rounded-full bg-white text-2xl font-bold"
                        :class="type === 'success' ? 'text-emerald-700' : 'text-red-700'"
                    >
                        {{ type === 'success' ? '✓' : '!' }}
                    </span>
                    <div class="grow">
                        <p class="text-lg font-semibold">{{ type === 'success' ? labels.successTitle : labels.errorTitle }}</p>
                        <p>{{ message }}</p>
                    </div>
                    <button type="button" class="cursor-pointer self-start text-xl leading-none" :aria-label="labels.close" @click="emit('close')">✕</button>
                    <span
                        v-if="type === 'success'"
                        aria-hidden="true"
                        class="countdown absolute bottom-0 left-0 h-1.5 w-full origin-left bg-white/70"
                        :style="{ animationDuration: `${DURATION}ms` }"
                    ></span>
                </div>
            </Transition>
        </div>
    </Teleport>
</template>

<style scoped>
.countdown {
    animation: countdown linear forwards;
}

@keyframes countdown {
    to {
        transform: scaleX(0);
    }
}
</style>
