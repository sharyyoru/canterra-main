<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    project: {
        type: Object,
        required: true,
    },
});

const getSlug = (slug) => {
    return typeof slug === 'object' ? slug.current : slug;
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
    });
};
</script>

<template>
    <Link 
        :href="`/management/projects/${getSlug(project.slug)}`"
        class="card group overflow-hidden"
    >
        <!-- Image -->
        <div class="relative aspect-[16/10] overflow-hidden">
            <img 
                :src="project.mainImage || '/images/placeholder-project.jpg'"
                :alt="project.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
            
            <!-- Type Badge -->
            <span 
                v-if="project.projectType"
                class="absolute top-3 left-3 px-2 py-1 bg-canterra-gold text-white text-xs font-semibold rounded capitalize"
            >
                {{ project.projectType }}
            </span>
        </div>

        <!-- Content -->
        <div class="p-5">
            <h3 class="font-semibold text-xl text-gray-900 group-hover:text-canterra-blue transition-colors line-clamp-1">
                {{ project.title }}
            </h3>
            
            <p class="text-gray-600 mt-2 line-clamp-2">
                {{ project.description }}
            </p>

            <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                <span v-if="project.location" class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    {{ project.location }}
                </span>
                <span v-if="project.completedAt" class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ formatDate(project.completedAt) }}
                </span>
            </div>
        </div>
    </Link>
</template>
