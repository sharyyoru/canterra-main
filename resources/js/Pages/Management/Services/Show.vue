<script setup>
import { Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import ServiceCard from '@/Components/ServiceCard.vue';
import ContactForm from '@/Components/ContactForm.vue';

defineProps({
    service: Object,
    otherServices: Array,
});
</script>

<template>
    <Head :title="`${service.title} - Services`" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <Link href="/management/services" class="text-canterra-gold hover:underline text-sm mb-4 inline-block">
                    &larr; All Services
                </Link>
                <h1 class="text-4xl md:text-5xl font-display font-bold">{{ service.title }}</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl">
                    {{ service.description }}
                </p>
            </div>
        </section>

        <!-- Content -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-2">
                        <!-- Image -->
                        <div v-if="service.image" class="aspect-[16/9] rounded-xl overflow-hidden mb-8">
                            <img :src="service.image" :alt="service.title" class="w-full h-full object-cover" />
                        </div>

                        <!-- Features -->
                        <div v-if="service.features?.length" class="mb-8">
                            <h2 class="text-2xl font-semibold mb-4">Key Features</h2>
                            <ul class="space-y-3">
                                <li 
                                    v-for="(feature, index) in service.features"
                                    :key="index"
                                    class="flex items-start gap-3"
                                >
                                    <svg class="w-6 h-6 text-canterra-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-gray-700">{{ feature }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Body Content -->
                        <div v-if="service.body" class="prose prose-lg">
                            <!-- Render Sanity block content here -->
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div>
                        <div class="bg-gray-50 rounded-xl p-6 sticky top-24">
                            <h3 class="text-xl font-semibold mb-4">Get Started</h3>
                            <p class="text-gray-600 text-sm mb-6">
                                Interested in this service? Contact us for a consultation.
                            </p>
                            <ContactForm source="management" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Other Services -->
        <section v-if="otherServices?.length" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="section-title mb-8">Other Services</h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <ServiceCard 
                        v-for="svc in otherServices" 
                        :key="svc._id" 
                        :service="svc" 
                    />
                </div>
            </div>
        </section>
    </MainLayout>
</template>
