<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({
    page: Object,
    aboutUs: [Object, Array],
    vision: [Object, Array],
});
</script>

<template>
    <Head title="About Us" />
    
    <MainLayout variant="landing">
        <!-- Hero -->
        <section class="bg-canterra-dark text-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-display font-bold">About Canterra</h1>
                <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto">
                    Building excellence in real estate management and development
                </p>
            </div>
        </section>

        <!-- About Content -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <h2 class="section-title">Who We Are</h2>
                        <div class="mt-6 prose prose-lg text-gray-600">
                            <p>
                                Canterra is a leading real estate company specializing in premium property management 
                                and exclusive property listings. With years of experience in the industry, we've built 
                                a reputation for excellence, integrity, and client satisfaction.
                            </p>
                            <p>
                                Our team of experts brings together diverse skills in property management, real estate 
                                development, and customer service to deliver exceptional results for our clients.
                            </p>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="aspect-[4/3] rounded-2xl bg-gradient-to-br from-canterra-blue to-canterra-dark overflow-hidden">
                            <img 
                                src="/images/about-team.jpg" 
                                alt="Canterra Team"
                                class="w-full h-full object-cover mix-blend-overlay opacity-60"
                            />
                        </div>
                        <div class="absolute -bottom-8 -left-8 w-48 h-48 bg-canterra-gold/20 rounded-2xl -z-10"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vision -->
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="section-title">Our Vision</h2>
                    <div class="mt-6 prose prose-lg text-gray-600 mx-auto">
                        <p>
                            To be the most trusted name in real estate, delivering unparalleled service and creating 
                            lasting value for our clients, communities, and stakeholders. We envision a future where 
                            every property interaction is seamless, transparent, and rewarding.
                        </p>
                    </div>
                </div>

                <!-- Values -->
                <div class="mt-16 grid sm:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-canterra-blue/10 rounded-xl flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-canterra-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold">Integrity</h3>
                        <p class="mt-2 text-gray-600">Honest and transparent in all our dealings</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-canterra-gold/10 rounded-xl flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-canterra-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold">Excellence</h3>
                        <p class="mt-2 text-gray-600">Committed to the highest standards</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-canterra-blue/10 rounded-xl flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-canterra-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold">Client Focus</h3>
                        <p class="mt-2 text-gray-600">Your success is our priority</p>
                    </div>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
