<script setup>
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ServiceCard from '@/Components/ServiceCard.vue';
import ProjectCard from '@/Components/ProjectCard.vue';
import BlogCard from '@/Components/BlogCard.vue';

defineProps({
    services: Array,
    projects: Array,
    recentBlogs: Array,
});
</script>

<template>
    <Head title="Management" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="relative bg-canterra-dark text-white py-24">
            <div class="absolute inset-0 bg-gradient-to-r from-canterra-dark to-gray-900"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="max-w-3xl">
                    <span class="text-canterra-gold font-semibold">Canterra Management</span>
                    <h1 class="mt-2 text-4xl md:text-5xl font-display font-bold">
                        Professional Property Management Services
                    </h1>
                    <p class="mt-6 text-xl text-gray-300">
                        Expert management solutions for residential and commercial properties. 
                        We handle everything so you don't have to.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <Link href="/management/services" class="btn btn-secondary">
                            Our Services
                        </Link>
                        <Link href="/management/contact" class="btn border-2 border-white text-white hover:bg-white hover:text-canterra-dark">
                            Get a Quote
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section v-if="services?.length" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Our Services</h2>
                    <p class="section-subtitle mx-auto">
                        Comprehensive property management solutions tailored to your needs
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <ServiceCard 
                        v-for="service in services" 
                        :key="service._id" 
                        :service="service" 
                    />
                </div>

                <div class="mt-12 text-center">
                    <Link href="/management/services" class="btn btn-outline">
                        View All Services
                    </Link>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section v-if="projects?.length" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Featured Projects</h2>
                    <p class="section-subtitle mx-auto">
                        A showcase of our successful property management projects
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <ProjectCard 
                        v-for="project in projects" 
                        :key="project._id" 
                        :project="project" 
                    />
                </div>

                <div class="mt-12 text-center">
                    <Link href="/management/projects" class="btn btn-primary">
                        View All Projects
                    </Link>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section v-if="recentBlogs?.length" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Latest Insights</h2>
                    <p class="section-subtitle mx-auto">
                        Expert advice and industry insights from our team
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <BlogCard 
                        v-for="blog in recentBlogs" 
                        :key="blog._id" 
                        :blog="blog"
                        base-path="/management/blog"
                    />
                </div>

                <div class="mt-12 text-center">
                    <Link href="/management/blog" class="btn btn-outline">
                        Read More Articles
                    </Link>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-canterra-dark text-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-display font-bold">
                    Ready to optimize your property management?
                </h2>
                <p class="mt-4 text-xl text-gray-300">
                    Let's discuss how we can help you maximize your property's potential.
                </p>
                <Link href="/management/contact" class="btn btn-secondary mt-8">
                    Contact Us Today
                </Link>
            </div>
        </section>
    </MainLayout>
</template>
