<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    leads: Array,
    filters: Object,
    statuses: Object,
    sources: Object,
});

const localFilters = ref({ ...props.filters });

const applyFilters = () => {
    router.get('/admin/leads', localFilters.value, { preserveScroll: true });
};

const clearFilters = () => {
    localFilters.value = {};
    router.get('/admin/leads');
};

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

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Leads - Admin" />
    
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Leads</h1>
                    <p class="text-gray-600">Manage and track all inquiries</p>
                </div>
                <a 
                    href="/admin/leads/export"
                    class="btn btn-outline"
                >
                    Export CSV
                </a>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm p-4">
                <div class="flex flex-wrap items-center gap-4">
                    <select 
                        v-model="localFilters.status"
                        @change="applyFilters"
                        class="input w-auto"
                    >
                        <option value="">All Statuses</option>
                        <option v-for="(label, value) in statuses" :key="value" :value="value">
                            {{ label }}
                        </option>
                    </select>

                    <select 
                        v-model="localFilters.source"
                        @change="applyFilters"
                        class="input w-auto"
                    >
                        <option value="">All Sources</option>
                        <option v-for="(label, value) in sources" :key="value" :value="value">
                            {{ label }}
                        </option>
                    </select>

                    <button 
                        v-if="localFilters.status || localFilters.source"
                        @click="clearFilters"
                        class="text-sm text-gray-500 hover:text-gray-700"
                    >
                        Clear filters
                    </button>
                </div>
            </div>

            <!-- Leads Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contact
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Source
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Property
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr 
                                v-for="lead in leads"
                                :key="lead.id"
                                class="hover:bg-gray-50"
                            >
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ lead.name }}</p>
                                        <p class="text-sm text-gray-500">{{ lead.email }}</p>
                                        <p v-if="lead.phone" class="text-sm text-gray-500">{{ lead.phone }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ sources[lead.source] || lead.source }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span v-if="lead.property_title" class="text-sm text-gray-600">
                                        {{ lead.property_title }}
                                    </span>
                                    <span v-else class="text-sm text-gray-400">-</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="['px-2 py-1 text-xs font-medium rounded', getStatusColor(lead.status)]">
                                        {{ statuses[lead.status] || lead.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ formatDate(lead.created_at) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link 
                                        :href="`/admin/leads/${lead.id}`"
                                        class="text-canterra-blue hover:underline text-sm"
                                    >
                                        View
                                    </Link>
                                </td>
                            </tr>

                            <tr v-if="!leads?.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No leads found
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
