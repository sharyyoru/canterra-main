<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import PropertyCard from '@/Components/PropertyCard.vue';
import ContactForm from '@/Components/ContactForm.vue';

const props = defineProps({
    property: Object,
    similarProperties: Array,
});

const currentImage = ref(0);
const allImages = [
    props.property?.mainImage,
    ...(props.property?.gallery || []),
].filter(Boolean);

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0,
    }).format(price);
};

const nextImage = () => {
    currentImage.value = (currentImage.value + 1) % allImages.length;
};

const prevImage = () => {
    currentImage.value = currentImage.value === 0 ? allImages.length - 1 : currentImage.value - 1;
};
</script>

<template>
    <Head :title="property?.title || 'Property'" />
    
    <MainLayout variant="properties">
        <div class="bg-gray-50 pb-20">
            <!-- Image Gallery -->
            <section class="bg-canterra-dark">
                <div class="max-w-7xl mx-auto">
                    <div class="relative aspect-[16/9] md:aspect-[21/9]">
                        <img 
                            v-if="allImages.length"
                            :src="allImages[currentImage]"
                            :alt="property.title"
                            class="w-full h-full object-cover"
                        />
                        <div v-else class="w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500">No image available</span>
                        </div>

                        <!-- Navigation arrows -->
                        <template v-if="allImages.length > 1">
                            <button 
                                @click="prevImage"
                                class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button 
                                @click="nextImage"
                                class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/80 rounded-full flex items-center justify-center hover:bg-white transition"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <!-- Dots indicator -->
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                                <button 
                                    v-for="(_, index) in allImages"
                                    :key="index"
                                    @click="currentImage = index"
                                    :class="[
                                        'w-2 h-2 rounded-full transition',
                                        currentImage === index ? 'bg-white' : 'bg-white/50'
                                    ]"
                                />
                            </div>
                        </template>

                        <!-- Status badges -->
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span v-if="property.isFeatured" class="px-3 py-1 bg-canterra-gold text-white text-sm font-semibold rounded">
                                Featured
                            </span>
                            <span v-if="property.isSoldOut" class="px-3 py-1 bg-red-600 text-white text-sm font-semibold rounded">
                                Sold Out
                            </span>
                            <span v-if="property.isRented" class="px-3 py-1 bg-blue-600 text-white text-sm font-semibold rounded">
                                Rented
                            </span>
                        </div>
                    </div>

                    <!-- Thumbnail strip -->
                    <div v-if="allImages.length > 1" class="flex gap-2 p-4 overflow-x-auto bg-gray-900">
                        <button 
                            v-for="(image, index) in allImages"
                            :key="index"
                            @click="currentImage = index"
                            :class="[
                                'flex-shrink-0 w-20 h-14 rounded overflow-hidden border-2 transition',
                                currentImage === index ? 'border-canterra-gold' : 'border-transparent opacity-60 hover:opacity-100'
                            ]"
                        >
                            <img :src="image" class="w-full h-full object-cover" />
                        </button>
                    </div>
                </div>
            </section>

            <!-- Property Details -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm p-8">
                            <!-- Title and Price -->
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <span class="text-sm font-medium text-canterra-blue uppercase">
                                        {{ property.propertyType }}
                                    </span>
                                    <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-900 mt-1">
                                        {{ property.title }}
                                    </h1>
                                    <p class="text-gray-500 mt-2 flex items-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ property.address }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-3xl font-bold text-canterra-blue">
                                        {{ formatPrice(property.price) }}
                                    </p>
                                    <p v-if="property.space" class="text-gray-500 mt-1">
                                        {{ property.space }} sq ft
                                    </p>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mt-8">
                                <h2 class="text-xl font-semibold mb-4">Description</h2>
                                <div class="prose text-gray-600">
                                    <p>{{ property.description }}</p>
                                </div>
                            </div>

                            <!-- Amenities -->
                            <div v-if="property.amenities?.length" class="mt-8">
                                <h2 class="text-xl font-semibold mb-4">Amenities</h2>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <div 
                                        v-for="amenity in property.amenities"
                                        :key="amenity._id"
                                        class="flex items-center gap-2 text-gray-700"
                                    >
                                        <svg class="w-5 h-5 text-canterra-gold" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ amenity.name }}
                                    </div>
                                </div>
                            </div>

                            <!-- Location -->
                            <div v-if="property.location" class="mt-8">
                                <h2 class="text-xl font-semibold mb-4">Location</h2>
                                <p class="text-gray-600">{{ property.location }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                            <h3 class="text-xl font-semibold mb-4">Interested in this property?</h3>
                            <p class="text-gray-600 text-sm mb-6">
                                Fill out the form below and we'll get back to you as soon as possible.
                            </p>
                            <ContactForm 
                                source="property_detail"
                                :property-id="property._id"
                                :property-title="property.title"
                            />
                        </div>
                    </div>
                </div>
            </section>

            <!-- Similar Properties -->
            <section v-if="similarProperties?.length" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
                <h2 class="section-title mb-8">Similar Properties</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <PropertyCard 
                        v-for="prop in similarProperties" 
                        :key="prop._id" 
                        :property="prop" 
                    />
                </div>
            </section>
        </div>
    </MainLayout>
</template>
