<script setup>
import { ref } from 'vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    lead: Object,
    notes: Array,
    statuses: Object,
});

const noteForm = useForm({
    note: '',
});

const updateStatus = (status) => {
    router.patch(`/admin/leads/${props.lead.id}/status`, { status }, {
        preserveScroll: true,
    });
};

const addNote = () => {
    noteForm.post(`/admin/leads/${props.lead.id}/notes`, {
        preserveScroll: true,
        onSuccess: () => noteForm.reset(),
    });
};

const getStatusColor = (status) => {
    const colors = {
        new: 'bg-blue-100 text-blue-800 border-blue-200',
        contacted: 'bg-yellow-100 text-yellow-800 border-yellow-200',
        qualified: 'bg-green-100 text-green-800 border-green-200',
        converted: 'bg-purple-100 text-purple-800 border-purple-200',
        lost: 'bg-red-100 text-red-800 border-red-200',
    };
    return colors[status] || 'bg-gray-100 text-gray-800 border-gray-200';
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head :title="`Lead: ${lead.name}`" />
    
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link href="/admin/leads" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ lead.name }}</h1>
                    <p class="text-gray-600">Lead Details</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Contact Information -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="font-semibold text-lg mb-4">Contact Information</h2>
                        <dl class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm text-gray-500">Name</dt>
                                <dd class="font-medium">{{ lead.name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Email</dt>
                                <dd>
                                    <a :href="`mailto:${lead.email}`" class="text-canterra-blue hover:underline">
                                        {{ lead.email }}
                                    </a>
                                </dd>
                            </div>
                            <div v-if="lead.phone">
                                <dt class="text-sm text-gray-500">Phone</dt>
                                <dd>
                                    <a :href="`tel:${lead.phone}`" class="text-canterra-blue hover:underline">
                                        {{ lead.phone }}
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Source</dt>
                                <dd class="capitalize">{{ lead.source?.replace('_', ' ') }}</dd>
                            </div>
                            <div v-if="lead.property_title" class="sm:col-span-2">
                                <dt class="text-sm text-gray-500">Interested Property</dt>
                                <dd class="font-medium">{{ lead.property_title }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Message -->
                    <div v-if="lead.message" class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="font-semibold text-lg mb-4">Message</h2>
                        <p class="text-gray-600 whitespace-pre-wrap">{{ lead.message }}</p>
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="font-semibold text-lg mb-4">Notes</h2>
                        
                        <!-- Add Note Form -->
                        <form @submit.prevent="addNote" class="mb-6">
                            <textarea
                                v-model="noteForm.note"
                                rows="3"
                                class="input"
                                placeholder="Add a note..."
                            ></textarea>
                            <button 
                                type="submit"
                                class="btn btn-primary mt-2"
                                :disabled="noteForm.processing || !noteForm.note"
                            >
                                Add Note
                            </button>
                        </form>

                        <!-- Notes List -->
                        <div v-if="notes?.length" class="space-y-4">
                            <div 
                                v-for="note in notes"
                                :key="note.id"
                                class="border-l-4 border-canterra-blue pl-4 py-2"
                            >
                                <p class="text-gray-600">{{ note.note }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ formatDate(note.created_at) }}
                                </p>
                            </div>
                        </div>
                        <p v-else class="text-gray-500 text-sm">No notes yet</p>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Status -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="font-semibold text-lg mb-4">Status</h2>
                        <div class="space-y-2">
                            <button
                                v-for="(label, value) in statuses"
                                :key="value"
                                @click="updateStatus(value)"
                                :class="[
                                    'w-full px-4 py-2 text-sm font-medium rounded-lg border transition',
                                    lead.status === value 
                                        ? getStatusColor(value) 
                                        : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'
                                ]"
                            >
                                {{ label }}
                            </button>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="font-semibold text-lg mb-4">Timeline</h2>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-2 h-2 bg-canterra-blue rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm font-medium">Lead Created</p>
                                    <p class="text-xs text-gray-500">{{ formatDate(lead.created_at) }}</p>
                                </div>
                            </div>
                            <div v-if="lead.updated_at !== lead.created_at" class="flex gap-3">
                                <div class="w-2 h-2 bg-gray-400 rounded-full mt-2"></div>
                                <div>
                                    <p class="text-sm font-medium">Last Updated</p>
                                    <p class="text-xs text-gray-500">{{ formatDate(lead.updated_at) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
