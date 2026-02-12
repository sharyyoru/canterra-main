<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    service: {
        type: Object,
        required: true,
    },
});

const getSlug = (slug) => {
    return typeof slug === 'object' ? slug.current : slug;
};
</script>

<template>
    <Link 
        :href="`/management/services/${getSlug(service.slug)}`"
        class="card group p-6 hover:border-canterra-blue border-2 border-transparent transition-colors"
    >
        <!-- Icon -->
        <div class="w-14 h-14 bg-canterra-blue/10 rounded-xl flex items-center justify-center mb-4">
            <img 
                v-if="service.icon"
                :src="service.icon"
                :alt="service.title"
                class="w-8 h-8"
            />
            <svg v-else class="w-8 h-8 text-canterra-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>

        <h3 class="font-semibold text-xl text-gray-900 group-hover:text-canterra-blue transition-colors">
            {{ service.title }}
        </h3>
        
        <p class="text-gray-600 mt-2 line-clamp-3">
            {{ service.description }}
        </p>

        <!-- Features Preview -->
        <ul v-if="service.features?.length" class="mt-4 space-y-2">
            <li 
                v-for="(feature, index) in service.features.slice(0, 3)" 
                :key="index"
                class="flex items-center gap-2 text-sm text-gray-600"
            >
                <svg class="w-4 h-4 text-canterra-gold" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                {{ feature }}
            </li>
        </ul>

        <div class="mt-4 text-canterra-blue font-medium text-sm group-hover:underline">
            Learn More &rarr;
        </div>
    </Link>
</template>
