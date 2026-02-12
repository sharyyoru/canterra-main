<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import ContactForm from '@/Components/ContactForm.vue';

defineProps({
    siteSettings: Object,
    featuredProperties: Array,
    recentProjects: Array,
});

const stats = ref([
    { value: 0, target: 320, suffix: '+', label: 'Properties Managed' },
    { value: 0, target: 5.0, suffix: '', label: 'Client Rating', decimal: true },
    { value: 0, target: 98, suffix: '%', label: 'Client Satisfaction' },
]);

onMounted(() => {
    stats.value.forEach((stat, index) => {
        const increment = stat.target / 50;
        const interval = setInterval(() => {
            if (stat.value < stat.target) {
                stat.value = Math.min(stat.value + increment, stat.target);
            } else {
                clearInterval(interval);
            }
        }, 30);
    });
});
</script>

<template>
    <Head title="Home" />
    
    <div class="min-h-screen bg-dark-950">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-dark-950/80 backdrop-blur-xl border-b border-dark-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <Link href="/" class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">C</span>
                        </div>
                        <span class="text-white font-bold text-xl">Canterra</span>
                    </Link>
                    
                    <div class="hidden md:flex items-center gap-8">
                        <Link href="/management" class="text-dark-300 hover:text-white transition-colors">Management</Link>
                        <Link href="/properties" class="text-dark-300 hover:text-white transition-colors">Properties</Link>
                        <Link href="/about" class="text-dark-300 hover:text-white transition-colors">About</Link>
                        <Link href="/contact" class="text-dark-300 hover:text-white transition-colors">Contact</Link>
                    </div>
                    
                    <Link href="/contact" class="bg-accent hover:bg-accent-600 text-white px-5 py-2.5 rounded-full font-medium transition-all hover:shadow-lg hover:shadow-accent/25">
                        Let's Talk
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center pt-16 overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 bg-gradient-to-br from-dark-950 via-dark-900 to-dark-950"></div>
            <div class="absolute top-1/4 right-0 w-[600px] h-[600px] bg-accent/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-primary/10 rounded-full blur-[100px]"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Left Content -->
                    <div class="space-y-8">
                        <div class="inline-flex items-center gap-2 bg-dark-800 rounded-full px-4 py-2">
                            <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                            <span class="text-dark-300 text-sm">Premium Real Estate Solutions</span>
                        </div>
                        
                        <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                            <span class="text-white">Unlocking </span>
                            <span class="text-accent">Potential</span>
                            <span class="text-white">,</span>
                            <br />
                            <span class="text-white">Maximizing </span>
                            <span class="text-primary">Value</span>
                        </h1>
                        
                        <p class="text-dark-400 text-lg max-w-lg">
                            Strategic property management and exclusive real estate services designed to maximize your investments and deliver exceptional results.
                        </p>
                        
                        <div class="flex flex-wrap gap-4">
                            <Link href="/properties/listings" class="group bg-accent hover:bg-accent-600 text-white px-8 py-4 rounded-full font-semibold transition-all hover:shadow-xl hover:shadow-accent/25 flex items-center gap-2">
                                Get Started
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </Link>
                            <Link href="/management" class="border border-dark-700 hover:border-dark-500 text-white px-8 py-4 rounded-full font-semibold transition-all hover:bg-dark-800">
                                How It Works
                            </Link>
                        </div>
                        
                        <!-- Stats -->
                        <div class="flex flex-wrap gap-8 pt-8 border-t border-dark-800">
                            <div v-for="(stat, index) in stats" :key="index" class="space-y-1">
                                <div class="text-3xl font-bold text-white">
                                    {{ stat.decimal ? stat.value.toFixed(1) : Math.floor(stat.value) }}{{ stat.suffix }}
                                </div>
                                <div class="text-dark-500 text-sm">{{ stat.label }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Content - 3D Visual -->
                    <div class="relative hidden lg:block">
                        <div class="relative w-full aspect-square">
                            <!-- Concentric circles effect -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-[400px] h-[400px] rounded-full border border-accent/20 animate-spin-slow"></div>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-[320px] h-[320px] rounded-full border border-accent/30"></div>
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-[240px] h-[240px] rounded-full bg-gradient-to-br from-accent to-accent-700 shadow-2xl shadow-accent/50 flex items-center justify-center">
                                    <div class="text-center text-white">
                                        <div class="text-sm opacity-80">Your Property</div>
                                        <div class="text-2xl font-bold">Progress</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Floating badges -->
                            <div class="absolute top-10 right-10 bg-dark-800 rounded-2xl p-4 shadow-xl border border-dark-700">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary/20 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-white font-semibold">Profit Crafted</div>
                                        <div class="text-dark-400 text-sm">Goals Achieved</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="absolute bottom-20 left-0 bg-dark-800 rounded-2xl p-4 shadow-xl border border-dark-700">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-accent/20 rounded-xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-white font-semibold">Smart Budget</div>
                                        <div class="text-dark-400 text-sm">Maximized Returns</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="py-24 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-accent font-semibold">Our Services</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mt-2">
                        Crafting Financial Strategies<br />
                        <span class="text-dark-400">for Your Business Success</span>
                    </h2>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Management Card -->
                    <Link href="/management" class="group relative overflow-hidden rounded-3xl bg-dark-900 p-8 border border-dark-800 hover:border-accent/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl group-hover:bg-accent/10 transition-all"></div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-accent/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-accent/20 transition-all">
                                <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-3">Canterra Management</h3>
                            <p class="text-dark-400 mb-6">Professional property management, consulting, and development services that maximize your investment potential.</p>
                            <div class="inline-flex items-center text-accent font-medium group-hover:gap-3 gap-2 transition-all">
                                Explore Services
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>
                        </div>
                    </Link>
                    
                    <!-- Properties Card -->
                    <Link href="/properties" class="group relative overflow-hidden rounded-3xl bg-dark-900 p-8 border border-dark-800 hover:border-primary/50 transition-all duration-300">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-all"></div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primary/20 transition-all">
                                <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-3">Canterra Properties</h3>
                            <p class="text-dark-400 mb-6">Exclusive residential and commercial properties in prime locations. Discover your perfect investment opportunity.</p>
                            <div class="inline-flex items-center text-primary font-medium group-hover:gap-3 gap-2 transition-all">
                                View Listings
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-accent/10 via-transparent to-primary/10"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="bg-dark-900 rounded-3xl p-12 md:p-16 border border-dark-800 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-96 h-96 bg-accent/10 rounded-full blur-[100px]"></div>
                    <div class="relative z-10 max-w-2xl">
                        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                            Ready to Maximize Your <span class="text-accent">Property's Potential</span>?
                        </h2>
                        <p class="text-dark-400 text-lg mb-8">
                            Let's discuss how we can help you achieve your real estate goals. Our experts are ready to craft a personalized strategy for your success.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <Link href="/contact" class="bg-accent hover:bg-accent-600 text-white px-8 py-4 rounded-full font-semibold transition-all hover:shadow-xl hover:shadow-accent/25">
                                Schedule Consultation
                            </Link>
                            <Link href="/properties/listings" class="border border-dark-600 hover:border-dark-400 text-white px-8 py-4 rounded-full font-semibold transition-all">
                                Browse Properties
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 border-t border-dark-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">C</span>
                        </div>
                        <span class="text-white font-bold text-xl">Canterra</span>
                    </div>
                    <div class="flex gap-6 text-dark-400">
                        <Link href="/management" class="hover:text-white transition-colors">Management</Link>
                        <Link href="/properties" class="hover:text-white transition-colors">Properties</Link>
                        <Link href="/about" class="hover:text-white transition-colors">About</Link>
                        <Link href="/contact" class="hover:text-white transition-colors">Contact</Link>
                    </div>
                    <div class="text-dark-500 text-sm">
                        © 2024 Canterra. All rights reserved.
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<style>
@keyframes spin-slow {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}
.animate-spin-slow {
    animation: spin-slow 20s linear infinite;
}
</style>
