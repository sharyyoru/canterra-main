<script setup>
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import PropertyCard from '@/Components/PropertyCard.vue';
import BlogCard from '@/Components/BlogCard.vue';

defineProps({
    featuredProperties: Array,
    recentBlogs: Array,
});
</script>

<template>
    <Head title="Properties" />
    
    <MainLayout variant="properties">
        <!-- Hero -->
        <section class="relative bg-canterra-blue text-white py-24">
            <div class="absolute inset-0 bg-gradient-to-r from-canterra-blue to-blue-900"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="max-w-3xl">
                    <span class="text-blue-200 font-semibold">Canterra Properties</span>
                    <h1 class="mt-2 text-4xl md:text-5xl font-display font-bold">
                        Find Your Perfect Property
                    </h1>
                    <p class="mt-6 text-xl text-blue-100">
                        Discover exceptional residential and commercial properties in prime locations. 
                        Your dream space awaits.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <Link href="/properties/listings" class="btn bg-white text-canterra-blue hover:bg-gray-100">
                            Browse All Listings
                        </Link>
                        <Link href="/contact" class="btn border-2 border-white text-white hover:bg-white hover:text-canterra-blue">
                            Contact Us
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Properties -->
        <section v-if="featuredProperties?.length" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Featured Properties</h2>
                    <p class="section-subtitle mx-auto">
                        Handpicked selections from our exclusive portfolio
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <PropertyCard 
                        v-for="property in featuredProperties" 
                        :key="property._id" 
                        :property="property" 
                    />
                </div>

                <div class="mt-12 text-center">
                    <Link href="/properties/listings" class="btn btn-primary">
                        View All Properties
                    </Link>
                </div>
            </div>
        </section>

        <!-- Property Types -->
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Browse by Type</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <Link 
                        href="/properties/listings?type=residential"
                        class="group relative overflow-hidden rounded-2xl aspect-[2/1]"
                    >
                        <div class="absolute inset-0 bg-gradient-to-r from-canterra-blue/90 to-canterra-blue/70"></div>
                        <div class="absolute inset-0 p-8 flex flex-col justify-end text-white">
                            <h3 class="text-2xl font-display font-bold group-hover:underline">Residential</h3>
                            <p class="mt-2 text-blue-100">Homes, apartments, and villas</p>
                        </div>
                    </Link>

                    <Link 
                        href="/properties/listings?type=commercial"
                        class="group relative overflow-hidden rounded-2xl aspect-[2/1]"
                    >
                        <div class="absolute inset-0 bg-gradient-to-r from-canterra-dark/90 to-canterra-dark/70"></div>
                        <div class="absolute inset-0 p-8 flex flex-col justify-end text-white">
                            <h3 class="text-2xl font-display font-bold group-hover:underline">Commercial</h3>
                            <p class="mt-2 text-gray-300">Offices, retail, and industrial spaces</p>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Blog Section -->
        <section v-if="recentBlogs?.length" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="section-title">Property Insights</h2>
                    <p class="section-subtitle mx-auto">
                        Tips and trends in the real estate market
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <BlogCard 
                        v-for="blog in recentBlogs" 
                        :key="blog._id" 
                        :blog="blog"
                        base-path="/properties/blog"
                    />
                </div>
            </div>
        </section>
    </MainLayout>
</template>
