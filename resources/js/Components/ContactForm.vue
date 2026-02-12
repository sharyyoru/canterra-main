<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    source: {
        type: String,
        default: 'landing',
    },
    propertyId: {
        type: String,
        default: null,
    },
    propertyTitle: {
        type: String,
        default: null,
    },
});

const form = useForm({
    name: '',
    email: '',
    phone: '',
    message: '',
    source: props.source,
    property_id: props.propertyId,
    property_title: props.propertyTitle,
});

const submitted = ref(false);

const submit = () => {
    form.post('/leads', {
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = true;
            form.reset();
        },
    });
};
</script>

<template>
    <div>
        <!-- Success Message -->
        <div v-if="submitted" class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
            <svg class="w-12 h-12 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-lg font-semibold text-green-800">Thank You!</h3>
            <p class="text-green-600 mt-2">We've received your inquiry and will contact you shortly.</p>
            <button 
                @click="submitted = false"
                class="mt-4 text-green-700 underline hover:no-underline"
            >
                Send another message
            </button>
        </div>

        <!-- Form -->
        <form v-else @submit.prevent="submit" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="input"
                    :class="{ 'border-red-500': form.errors.name }"
                    required
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="input"
                    :class="{ 'border-red-500': form.errors.email }"
                    required
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    class="input"
                />
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea
                    id="message"
                    v-model="form.message"
                    rows="4"
                    class="input"
                    :placeholder="propertyTitle ? `I'm interested in ${propertyTitle}...` : 'How can we help you?'"
                ></textarea>
            </div>

            <button
                type="submit"
                class="btn btn-primary w-full"
                :disabled="form.processing"
            >
                <span v-if="form.processing">Sending...</span>
                <span v-else>Send Inquiry</span>
            </button>
        </form>
    </div>
</template>
