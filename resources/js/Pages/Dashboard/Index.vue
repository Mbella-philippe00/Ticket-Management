<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';   
import { Head } from '@inertiajs/vue3';

defineProps({
    ticketCount: Number,
    assetCount: Number,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 text-center text-lg">
                        Welcome to HelpDesk Pro! You are logged in!    
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-2">Total Tickets</h3>
                            <p class="text-3xl font-extrabold text-blue-600">{{ ticketCount || 0 }}</p>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-bold mb-2">Total Assets</h3>
                            <p class="text-3xl font-extrabold text-green-600">{{ assetCount || 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>