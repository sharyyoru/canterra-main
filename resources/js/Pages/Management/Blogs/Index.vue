<script setup>
import { Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import BlogCard from '@/Components/BlogCard.vue';

const props = defineProps({
    blogs: Array,
    pagination: Object,
});

const loadPage = (page) => {
    router.get('/management/blog', { page }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Blog - Management" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-display font-bold">Management Blog</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
                    Expert insights on property management and industry trends
                </p>
            </div>
        </section>

        <!-- Blog Grid -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="blogs?.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <BlogCard 
                        v-for="blog in blogs" 
                        :key="blog._id" 
                        :blog="blog"
                        base-path="/management/blog"
                    />
                </div>

                <div v-else class="text-center py-12">
                    <p class="text-gray-500">No blog posts available at the moment.</p>
                </div>

                <!-- Pagination -->
                <div v-if="pagination" class="mt-12 flex justify-center gap-4">
                    <button
                        v-if="pagination.currentPage > 1"
                        @click="loadPage(pagination.currentPage - 1)"
                        class="btn btn-outline"
                    >
                        Previous
                    </button>
                    <span class="flex items-center text-gray-600">
                        Page {{ pagination.currentPage }}
                    </span>
                    <button
                        v-if="pagination.hasMore"
                        @click="loadPage(pagination.currentPage + 1)"
                        class="btn btn-outline"
                    >
                        Next
                    </button>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
