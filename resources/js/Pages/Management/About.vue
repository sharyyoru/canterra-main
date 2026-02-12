<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({
    page: Object,
    aboutUs: [Object, Array],
});
</script>

<template>
    <Head title="About - Management" />
    
    <MainLayout variant="management">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-display font-bold">About Canterra Management</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
                    Professional property management with a personal touch
                </p>
            </div>
        </section>

        <!-- Content -->
        <section class="py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="prose prose-lg mx-auto">
                    <p>
                        Canterra Management is a leading property management company dedicated to maximizing 
                        the value and performance of real estate assets. With years of industry experience, 
                        we provide comprehensive management solutions tailored to each property's unique needs.
                    </p>
                    <h2>Our Approach</h2>
                    <p>
                        We believe in a proactive approach to property management. By anticipating challenges 
                        and implementing strategic solutions, we ensure smooth operations and optimal returns 
                        for property owners.
                    </p>
                    <h2>Why Choose Us</h2>
                    <ul>
                        <li>Experienced team of property management professionals</li>
                        <li>Transparent reporting and communication</li>
                        <li>Cost-effective maintenance and vendor management</li>
                        <li>Market-leading tenant retention strategies</li>
                        <li>24/7 emergency response capabilities</li>
                    </ul>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
