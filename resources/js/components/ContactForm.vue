<script setup>
import { reactive, ref } from 'vue';
import ToastMessage from './ToastMessage.vue';

const props = defineProps({
    privacyUrl: { type: String, required: true },
    action: { type: String, required: true },
    labels: { type: Object, required: true },
});

const empty = () => ({ name: '', email: '', message: '', consent: false, website: '' });

const form = reactive(empty());
const errors = ref({});
const feedback = ref('');
const feedbackType = ref('success');
const sending = ref(false);

const fields = [
    { key: 'name', label: props.labels.name, type: 'text', autocomplete: 'name' },
    { key: 'email', label: props.labels.email, type: 'email', autocomplete: 'email' },
];

async function submit() {
    sending.value = true;
    errors.value = {};
    feedback.value = '';
    feedbackType.value = 'error';

    try {
        const response = await fetch(props.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(form),
        });
        const data = await response.json();

        if (response.ok) {
            Object.assign(form, empty());
            feedbackType.value = 'success';
            feedback.value = data.message;
        } else if (response.status === 422) {
            errors.value = data.errors;
        } else if (response.status === 429) {
            feedback.value = props.labels.tooMany;
        } else {
            throw new Error(data.message);
        }
    } catch {
        feedback.value = props.labels.failed;
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <form class="space-y-4" novalidate @submit.prevent="submit">
        <div v-for="field in fields" :key="field.key">
            <label :for="field.key" class="mb-1 block text-sm">{{ field.label }}</label>
            <input
                :id="field.key"
                v-model="form[field.key]"
                :type="field.type"
                :autocomplete="field.autocomplete"
                :aria-invalid="!!errors[field.key]"
                class="w-full rounded-lg border border-line bg-panel px-3 py-2 aria-invalid:border-red-400"
            />
            <p v-if="errors[field.key]" class="mt-1 text-sm text-red-400">{{ errors[field.key][0] }}</p>
        </div>

        <div>
            <label for="message" class="mb-1 block text-sm">{{ labels.message }}</label>
            <textarea
                id="message"
                v-model="form.message"
                rows="5"
                :aria-invalid="!!errors.message"
                class="w-full rounded-lg border border-line bg-panel px-3 py-2 aria-invalid:border-red-400"
            ></textarea>
            <p v-if="errors.message" class="mt-1 text-sm text-red-400">{{ errors.message[0] }}</p>
        </div>

        <div>
            <label class="flex items-start gap-3 text-sm text-muted">
                <input v-model="form.consent" type="checkbox" :aria-invalid="!!errors.consent" class="mt-1 size-4 accent-[#f2a93b]" />
                <span>
                    {{ labels.consent }}
                    <a :href="privacyUrl" target="_blank" class="text-highlight underline">{{ labels.privacy }}</a>.
                </span>
            </label>
            <p v-if="errors.consent" class="mt-1 text-sm text-red-400">{{ errors.consent[0] }}</p>
        </div>

        <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />

        <button type="submit" :disabled="sending" :aria-busy="sending" class="btn btn-primary relative w-full overflow-hidden sm:w-auto">
            <span v-if="sending" class="progress" aria-hidden="true"></span>
            <span :class="{ invisible: sending }">{{ labels.send }}</span>
            <span v-if="sending" class="loader" aria-hidden="true"><i></i><i></i><i></i></span>
            <span v-if="sending" class="sr-only">{{ labels.sending }}</span>
        </button>
        <ToastMessage :message="feedback" :type="feedbackType" :labels="labels" @close="feedback = ''" />
    </form>
</template>
