<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    variant: {
        type: String,
        default: 'landing', // landing, management, properties
    },
});

const page = usePage();
const siteSettings = page.props.siteSettings;
const mobileMenuOpen = ref(false);

const navLinks = {
    landing: [
        { name: 'Home', href: '/' },
        { name: 'About', href: '/about' },
        { name: 'Management', href: '/management' },
        { name: 'Properties', href: '/properties' },
        { name: 'Contact', href: '/contact' },
    ],
    management: [
        { name: 'Home', href: '/management' },
        { name: 'About', href: '/management/about' },
        { name: 'Services', href: '/management/services' },
        { name: 'Projects', href: '/management/projects' },
        { name: 'Blog', href: '/management/blog' },
        { name: 'Contact', href: '/management/contact' },
    ],
    properties: [
        { name: 'Home', href: '/properties' },
        { name: 'Listings', href: '/properties/listings' },
        { name: 'Blog', href: '/properties/blog' },
    ],
};

const currentLinks = navLinks[props.variant] || navLinks.landing;

const variantStyles = {
    landing: 'bg-white',
    management: 'bg-canterra-dark text-white',
    properties: 'bg-canterra-blue text-white',
};
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header :class="[variantStyles[variant], 'sticky top-0 z-50 shadow-sm']">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <!-- Logo -->
                    <Link href="/" class="flex items-center gap-2">
                        <span class="text-2xl font-display font-bold">
                            <template v-if="variant === 'landing'">
                                <span class="text-canterra-blue">Canterra</span>
                            </template>
                            <template v-else-if="variant === 'management'">
                                <span class="text-canterra-gold">Canterra</span>
                                <span class="text-sm font-normal ml-1">Management</span>
                            </template>
                            <template v-else>
                                <span class="text-white">Canterra</span>
                                <span class="text-sm font-normal text-blue-200 ml-1">Properties</span>
                            </template>
                        </span>
                    </Link>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center gap-8">
                        <Link 
                            v-for="link in currentLinks" 
                            :key="link.href"
                            :href="link.href"
                            class="text-sm font-medium hover:opacity-80 transition-opacity"
                            :class="variant === 'landing' ? 'text-gray-700 hover:text-canterra-blue' : ''"
                        >
                            {{ link.name }}
                        </Link>
                        
                        <Link 
                            v-if="variant !== 'properties'"
                            href="/properties/listings" 
                            class="btn btn-primary text-sm py-2"
                        >
                            View Properties
                        </Link>
                    </div>

                    <!-- Mobile menu button -->
                    <button 
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2 rounded-lg"
                        :class="variant === 'landing' ? 'text-gray-700' : 'text-white'"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path 
                                v-if="!mobileMenuOpen" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path 
                                v-else 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                stroke-width="2" 
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>

                <!-- Mobile menu -->
                <div v-show="mobileMenuOpen" class="md:hidden pb-4">
                    <div class="flex flex-col gap-2">
                        <Link 
                            v-for="link in currentLinks" 
                            :key="link.href"
                            :href="link.href"
                            class="px-3 py-2 rounded-lg text-sm font-medium"
                            :class="variant === 'landing' ? 'text-gray-700 hover:bg-gray-100' : 'hover:bg-white/10'"
                            @click="mobileMenuOpen = false"
                        >
                            {{ link.name }}
                        </Link>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-canterra-dark text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Brand -->
                    <div class="col-span-1 md:col-span-2">
                        <span class="text-2xl font-display font-bold text-canterra-gold">Canterra</span>
                        <p class="mt-4 text-gray-400 max-w-md">
                            {{ siteSettings?.siteDescription || 'Premium real estate management and property solutions for discerning clients.' }}
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="font-semibold text-white mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li><Link href="/management" class="text-gray-400 hover:text-white transition">Management</Link></li>
                            <li><Link href="/properties/listings" class="text-gray-400 hover:text-white transition">Properties</Link></li>
                            <li><Link href="/about" class="text-gray-400 hover:text-white transition">About Us</Link></li>
                            <li><Link href="/contact" class="text-gray-400 hover:text-white transition">Contact</Link></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h3 class="font-semibold text-white mb-4">Contact</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li v-if="siteSettings?.contactInfo?.email">
                                {{ siteSettings.contactInfo.email }}
                            </li>
                            <li v-if="siteSettings?.contactInfo?.phone">
                                {{ siteSettings.contactInfo.phone }}
                            </li>
                            <li v-if="siteSettings?.contactInfo?.address">
                                {{ siteSettings.contactInfo.address }}
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500">
                    <p>&copy; {{ new Date().getFullYear() }} Canterra. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>
