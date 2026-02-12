<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import ProjectCard from '@/Components/ProjectCard.vue';

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="Projects - Management" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-display font-bold">Our Projects</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
                    A portfolio showcasing our commitment to excellence
                </p>
            </div>
        </section>

        <!-- Projects Grid -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="projects?.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <ProjectCard 
                        v-for="project in projects" 
                        :key="project._id" 
                        :project="project" 
                    />
                </div>

                <div v-else class="text-center py-12">
                    <p class="text-gray-500">No projects available at the moment.</p>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
