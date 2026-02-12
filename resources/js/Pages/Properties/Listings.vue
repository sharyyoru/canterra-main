<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import PropertyCard from '@/Components/PropertyCard.vue';

const props = defineProps({
    properties: Array,
    amenities: Array,
    filters: Object,
    propertyTypes: Array,
});

const localFilters = ref({ ...props.filters });
const showFilters = ref(false);

const applyFilters = () => {
    const query = {};
    Object.entries(localFilters.value).forEach(([key, value]) => {
        if (value !== null && value !== '' && value !== undefined) {
            query[key] = value;
        }
    });
    router.get('/properties/listings', query, { preserveScroll: true });
};

const clearFilters = () => {
    localFilters.value = {};
    router.get('/properties/listings', {}, { preserveScroll: true });
};

const sortOptions = [
    { value: 'newest', label: 'Newest First' },
    { value: 'price_asc', label: 'Price: Low to High' },
    { value: 'price_desc', label: 'Price: High to Low' },
    { value: 'featured', label: 'Featured' },
];
</script>

<template>
    <Head title="Property Listings" />
    
    <MainLayout variant="properties">
        <!-- Header -->
        <section class="bg-canterra-blue text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl md:text-4xl font-display font-bold">Property Listings</h1>
                <p class="mt-2 text-blue-100">
                    {{ properties?.length || 0 }} properties available
                </p>
            </div>
        </section>

        <section class="py-8 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:flex lg:gap-8">
                    <!-- Filters Sidebar -->
                    <aside class="lg:w-72 flex-shrink-0">
                        <!-- Mobile filter toggle -->
                        <button 
                            @click="showFilters = !showFilters"
                            class="lg:hidden w-full btn btn-outline mb-4"
                        >
                            {{ showFilters ? 'Hide Filters' : 'Show Filters' }}
                        </button>

                        <div :class="['lg:block', showFilters ? 'block' : 'hidden']">
                            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                                <h3 class="font-semibold text-lg mb-4">Filters</h3>

                                <!-- Search -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                                    <input 
                                        v-model="localFilters.address"
                                        type="text"
                                        placeholder="Address or title..."
                                        class="input text-sm"
                                    />
                                </div>

                                <!-- Property Type -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                                    <select v-model="localFilters.type" class="input text-sm">
                                        <option value="">All Types</option>
                                        <option v-for="type in propertyTypes" :key="type.value" :value="type.value">
                                            {{ type.label }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Price Range -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input 
                                            v-model="localFilters.min_price"
                                            type="number"
                                            placeholder="Min"
                                            class="input text-sm"
                                        />
                                        <input 
                                            v-model="localFilters.max_price"
                                            type="number"
                                            placeholder="Max"
                                            class="input text-sm"
                                        />
                                    </div>
                                </div>

                                <!-- Space Range -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Space (sq ft)</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input 
                                            v-model="localFilters.min_space"
                                            type="number"
                                            placeholder="Min"
                                            class="input text-sm"
                                        />
                                        <input 
                                            v-model="localFilters.max_space"
                                            type="number"
                                            placeholder="Max"
                                            class="input text-sm"
                                        />
                                    </div>
                                </div>

                                <!-- Sort -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                                    <select v-model="localFilters.sort" class="input text-sm">
                                        <option v-for="option in sortOptions" :key="option.value" :value="option.value">
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Featured Only -->
                                <div class="mb-6">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input 
                                            v-model="localFilters.featured"
                                            type="checkbox"
                                            value="1"
                                            class="rounded border-gray-300 text-canterra-blue focus:ring-canterra-blue"
                                        />
                                        <span class="text-sm text-gray-700">Featured Only</span>
                                    </label>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <button @click="applyFilters" class="btn btn-primary flex-1 text-sm py-2">
                                        Apply
                                    </button>
                                    <button @click="clearFilters" class="btn btn-outline flex-1 text-sm py-2">
                                        Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <!-- Properties Grid -->
                    <div class="flex-1 mt-6 lg:mt-0">
                        <div v-if="properties?.length" class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
                            <PropertyCard 
                                v-for="property in properties" 
                                :key="property._id" 
                                :property="property" 
                            />
                        </div>

                        <div v-else class="text-center py-16 bg-white rounded-xl">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">No properties found</h3>
                            <p class="text-gray-500 mt-2">Try adjusting your filters</p>
                            <button @click="clearFilters" class="btn btn-primary mt-4">
                                Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
