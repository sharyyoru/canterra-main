<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    property: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0,
    }).format(price);
};

const getSlug = (slug) => {
    return typeof slug === 'object' ? slug.current : slug;
};
</script>

<template>
    <Link 
        :href="`/properties/listing/${getSlug(property.slug)}`"
        class="card group overflow-hidden"
    >
        <!-- Image -->
        <div class="relative aspect-[4/3] overflow-hidden">
            <img 
                :src="property.mainImage || '/images/placeholder-property.jpg'"
                :alt="property.title"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />
            
            <!-- Badges -->
            <div class="absolute top-3 left-3 flex gap-2">
                <span 
                    v-if="property.isFeatured"
                    class="px-2 py-1 bg-canterra-gold text-white text-xs font-semibold rounded"
                >
                    Featured
                </span>
                <span 
                    v-if="property.isSoldOut"
                    class="px-2 py-1 bg-red-600 text-white text-xs font-semibold rounded"
                >
                    Sold Out
                </span>
                <span 
                    v-if="property.isRented"
                    class="px-2 py-1 bg-blue-600 text-white text-xs font-semibold rounded"
                >
                    Rented
                </span>
            </div>

            <!-- Type Badge -->
            <span 
                class="absolute top-3 right-3 px-2 py-1 bg-white/90 text-gray-800 text-xs font-medium rounded capitalize"
            >
                {{ property.propertyType }}
            </span>
        </div>

        <!-- Content -->
        <div class="p-5">
            <h3 class="font-semibold text-lg text-gray-900 group-hover:text-canterra-blue transition-colors line-clamp-1">
                {{ property.title }}
            </h3>
            
            <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                {{ property.address }}
            </p>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-xl font-bold text-canterra-blue">
                    {{ formatPrice(property.price) }}
                </span>
                <span v-if="property.space" class="text-sm text-gray-500">
                    {{ property.space }} sq ft
                </span>
            </div>

            <!-- Amenities Preview -->
            <div v-if="property.amenities?.length" class="mt-3 flex flex-wrap gap-2">
                <span 
                    v-for="amenity in property.amenities.slice(0, 3)" 
                    :key="amenity._id"
                    class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded"
                >
                    {{ amenity.name }}
                </span>
                <span 
                    v-if="property.amenities.length > 3"
                    class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded"
                >
                    +{{ property.amenities.length - 3 }}
                </span>
            </div>
        </div>
    </Link>
</template>
