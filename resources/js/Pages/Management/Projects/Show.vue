<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ProjectCard from '@/Components/ProjectCard.vue';

const props = defineProps({
    project: Object,
    otherProjects: Array,
});

const currentImage = ref(0);
const allImages = [
    props.project?.mainImage,
    ...(props.project?.gallery || []),
].filter(Boolean);

const formatDate = (dateString) => {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
    });
};
</script>

<template>
    <Head :title="`${project.title} - Projects`" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <Link href="/management/projects" class="text-canterra-gold hover:underline text-sm mb-4 inline-block">
                    &larr; All Projects
                </Link>
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <span v-if="project.projectType" class="px-3 py-1 bg-canterra-gold text-sm font-medium rounded capitalize">
                        {{ project.projectType }}
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-display font-bold">{{ project.title }}</h1>
                <div class="mt-4 flex flex-wrap gap-6 text-gray-300">
                    <span v-if="project.location" class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        {{ project.location }}
                    </span>
                    <span v-if="project.completedAt" class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Completed {{ formatDate(project.completedAt) }}
                    </span>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section v-if="allImages.length" class="bg-gray-100 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="aspect-[21/9] rounded-xl overflow-hidden">
                    <img 
                        :src="allImages[currentImage]"
                        :alt="project.title"
                        class="w-full h-full object-cover"
                    />
                </div>
                <div v-if="allImages.length > 1" class="flex gap-2 mt-4 overflow-x-auto pb-2">
                    <button 
                        v-for="(image, index) in allImages"
                        :key="index"
                        @click="currentImage = index"
                        :class="[
                            'flex-shrink-0 w-24 h-16 rounded overflow-hidden border-2 transition',
                            currentImage === index ? 'border-canterra-gold' : 'border-transparent opacity-60 hover:opacity-100'
                        ]"
                    >
                        <img :src="image" class="w-full h-full object-cover" />
                    </button>
                </div>
            </div>
        </section>

        <!-- Content -->
        <section class="py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="prose prose-lg">
                    <p class="text-xl text-gray-600">{{ project.description }}</p>
                </div>

                <div v-if="project.client" class="mt-8 p-6 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-500">Client</p>
                    <p class="font-semibold text-lg">{{ project.client }}</p>
                </div>
            </div>
        </section>

        <!-- Other Projects -->
        <section v-if="otherProjects?.length" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="section-title mb-8">Other Projects</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <ProjectCard 
                        v-for="proj in otherProjects" 
                        :key="proj._id" 
                        :project="proj" 
                    />
                </div>
            </div>
        </section>
    </MainLayout>
</template>
