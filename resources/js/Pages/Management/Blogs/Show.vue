<script setup>
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import BlogCard from '@/Components/BlogCard.vue';

defineProps({
    blog: Object,
    relatedBlogs: Array,
});

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head :title="`${blog.title} - Blog`" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <Link href="/management/blog" class="text-canterra-gold hover:underline text-sm mb-4 inline-block">
                    &larr; Back to Blog
                </Link>
                <div class="flex justify-center gap-2 mb-4">
                    <span 
                        v-for="category in blog.categories" 
                        :key="category"
                        class="px-3 py-1 bg-canterra-gold/20 text-canterra-gold text-sm font-medium rounded capitalize"
                    >
                        {{ category }}
                    </span>
                </div>
                <h1 class="text-3xl md:text-5xl font-display font-bold">{{ blog.title }}</h1>
                <div class="mt-6 flex items-center justify-center gap-4 text-gray-300">
                    <div v-if="blog.author" class="flex items-center gap-2">
                        <img 
                            v-if="blog.author.image"
                            :src="blog.author.image"
                            :alt="blog.author.name"
                            class="w-10 h-10 rounded-full object-cover"
                        />
                        <span>{{ blog.author.name }}</span>
                    </div>
                    <span v-if="blog.publishedAt">{{ formatDate(blog.publishedAt) }}</span>
                </div>
            </div>
        </section>

        <!-- Featured Image -->
        <div v-if="blog.mainImage" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
            <div class="aspect-[16/9] rounded-xl overflow-hidden shadow-lg">
                <img :src="blog.mainImage" :alt="blog.title" class="w-full h-full object-cover" />
            </div>
        </div>

        <!-- Content -->
        <section class="py-16">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="prose prose-lg">
                    <p v-if="blog.excerpt" class="text-xl text-gray-600 lead">
                        {{ blog.excerpt }}
                    </p>
                    <!-- Sanity block content would be rendered here -->
                </div>

                <!-- Author Bio -->
                <div v-if="blog.author?.bio" class="mt-12 p-6 bg-gray-50 rounded-xl">
                    <div class="flex items-start gap-4">
                        <img 
                            v-if="blog.author.image"
                            :src="blog.author.image"
                            :alt="blog.author.name"
                            class="w-16 h-16 rounded-full object-cover"
                        />
                        <div>
                            <p class="font-semibold">{{ blog.author.name }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ blog.author.bio }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Posts -->
        <section v-if="relatedBlogs?.length" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="section-title mb-8">Related Articles</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <BlogCard 
                        v-for="relatedBlog in relatedBlogs" 
                        :key="relatedBlog._id" 
                        :blog="relatedBlog"
                        base-path="/management/blog"
                    />
                </div>
            </div>
        </section>
    </MainLayout>
</template>
