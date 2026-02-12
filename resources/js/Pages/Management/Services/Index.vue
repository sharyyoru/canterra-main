<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import ServiceCard from '@/Components/ServiceCard.vue';

defineProps({
    services: Array,
});
</script>

<template>
    <Head title="Services - Management" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-display font-bold">Our Services</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
                    Comprehensive property management solutions for every need
                </p>
            </div>
        </section>

        <!-- Services Grid -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div v-if="services?.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <ServiceCard 
                        v-for="service in services" 
                        :key="service._id" 
                        :service="service" 
                    />
                </div>

                <div v-else class="text-center py-12">
                    <p class="text-gray-500">No services available at the moment.</p>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
