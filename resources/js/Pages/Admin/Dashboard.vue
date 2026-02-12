<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    stats: Object,
});

const getStatusColor = (status) => {
    const colors = {
        new: 'bg-blue-100 text-blue-800',
        contacted: 'bg-yellow-100 text-yellow-800',
        qualified: 'bg-green-100 text-green-800',
        converted: 'bg-purple-100 text-purple-800',
        lost: 'bg-red-100 text-red-800',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};

const getSourceLabel = (source) => {
    const labels = {
        landing: 'Landing Page',
        management: 'Management',
        properties: 'Properties',
        property_detail: 'Property Detail',
    };
    return labels[source] || source;
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Admin Dashboard" />
    
    <AdminLayout>
        <div class="space-y-8">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Overview of your leads and performance</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Total Leads</p>
                            <p class="text-2xl font-bold text-gray-900">{{ stats?.total || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">New Leads</p>
                            <p class="text-2xl font-bold text-gray-900">{{ stats?.by_status?.new || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Contacted</p>
                            <p class="text-2xl font-bold text-gray-900">{{ stats?.by_status?.contacted || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Converted</p>
                            <p class="text-2xl font-bold text-gray-900">{{ stats?.by_status?.converted || 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Leads & Sources -->
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Recent Leads -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="font-semibold text-lg">Recent Leads</h2>
                        <Link href="/admin/leads" class="text-sm text-canterra-blue hover:underline">
                            View All
                        </Link>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <div 
                            v-for="lead in stats?.recent || []"
                            :key="lead.id"
                            class="p-4 hover:bg-gray-50 transition"
                        >
                            <Link :href="`/admin/leads/${lead.id}`" class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ lead.name }}</p>
                                    <p class="text-sm text-gray-500">{{ lead.email }}</p>
                                </div>
                                <div class="text-right">
                                    <span :class="['px-2 py-1 text-xs font-medium rounded', getStatusColor(lead.status)]">
                                        {{ lead.status }}
                                    </span>
                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ formatDate(lead.created_at) }}
                                    </p>
                                </div>
                            </Link>
                        </div>

                        <div v-if="!stats?.recent?.length" class="p-8 text-center text-gray-500">
                            No leads yet
                        </div>
                    </div>
                </div>

                <!-- Leads by Source -->
                <div class="bg-white rounded-xl shadow-sm">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="font-semibold text-lg">Leads by Source</h2>
                    </div>
                    <div class="p-6">
                        <div v-if="stats?.by_source" class="space-y-4">
                            <div 
                                v-for="(count, source) in stats.by_source"
                                :key="source"
                                class="flex items-center justify-between"
                            >
                                <span class="text-gray-600">{{ getSourceLabel(source) }}</span>
                                <span class="font-semibold">{{ count }}</span>
                            </div>
                        </div>
                        <div v-else class="text-center text-gray-500 py-4">
                            No data available
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
