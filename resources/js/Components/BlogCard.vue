<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    blog: {
        type: Object,
        required: true,
    },
    basePath: {
        type: String,
        default: '/management/blog',
    },
});

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const getSlug = (slug) => {
    return typeof slug === 'object' ? slug.current : slug;
};
</script>

<template>
    <Link 
        :href="`${basePath}/${getSlug(blog.slug)}`"
        class="card group overflow-hidden"
    >
        <!-- Image -->
        <div class="aspect-[16/9] overflow-hidden">
            <img 
                :src="blog.mainImage || '/images/placeholder-blog.jpg'"
                :alt="blog.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
        </div>

        <!-- Content -->
        <div class="p-5">
            <!-- Categories -->
            <div class="flex gap-2 mb-3">
                <span 
                    v-for="category in blog.categories" 
                    :key="category"
                    class="px-2 py-1 bg-canterra-blue/10 text-canterra-blue text-xs font-medium rounded capitalize"
                >
                    {{ category }}
                </span>
            </div>

            <h3 class="font-semibold text-lg text-gray-900 group-hover:text-canterra-blue transition-colors line-clamp-2">
                {{ blog.title }}
            </h3>
            
            <p v-if="blog.excerpt" class="text-sm text-gray-600 mt-2 line-clamp-2">
                {{ blog.excerpt }}
            </p>

            <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
                <div v-if="blog.author" class="flex items-center gap-2">
                    <img 
                        v-if="blog.author.image"
                        :src="blog.author.image"
                        :alt="blog.author.name"
                        class="w-6 h-6 rounded-full object-cover"
                    />
                    <span>{{ blog.author.name }}</span>
                </div>
                <time v-if="blog.publishedAt">{{ formatDate(blog.publishedAt) }}</time>
            </div>
        </div>
    </Link>
</template>
