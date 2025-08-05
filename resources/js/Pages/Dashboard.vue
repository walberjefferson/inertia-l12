<script setup>
import AppShell from '@/Components/AppShell/AppShell.vue';
import {Head} from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard"/>

    <AppShell>
        <template #header>
            <div class="min-w-0 flex-1">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 sm:truncate">Dashboard</h2>
            </div>
        </template>

        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
            <div class="p-6 text-gray-900">
                Você está autenticado.
            </div>
        </div>
    </AppShell>
</template>
