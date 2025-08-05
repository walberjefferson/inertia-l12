<template>
    <!-- Mobile sidebar (Dialog) -->
    <SidebarMobile />

    <!-- Static sidebar for desktop -->
    <Sidebar />

    <div class="lg:pl-72">

        <!-- Topbar -->
        <Topbar @open-mobile="toggle" />


        <div v-if="$slots.header" class="border-b border-gray-200 px-4 py-4 sm:flex sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <slot name="header" />

            <div v-if="$slots.header_button" class="mt-4 flex sm:ml-4 sm:mt-0">
                <slot name="header_button" />
            </div>
        </div>

        <!-- Main content -->
        <main class="py-10">
            <div class="px-4 sm:px-6 lg:px-8">
                <slot />
            </div>
        </main>
    </div>
</template>

<script setup>
import { useSidebar } from '@/composables/useSidebar'
import Sidebar from './Sidebar.vue'
import SidebarMobile from './SidebarMobile.vue'
import Topbar from './Topbar.vue'

const { toggle } = useSidebar()

import { onMounted, onBeforeUnmount } from 'vue'

onMounted(() => {
    // Adiciona classes no <html> e <body>
    document.documentElement.classList.add('h-full', 'bg-gray-50', 'dark:bg-gray-100')
    document.body.classList.add('h-full')
})

onBeforeUnmount(() => {
    // Remove classes ao sair do componente
    document.documentElement.classList.remove('h-full', 'bg-gray-50', 'dark:bg-gray-100')
    document.body.classList.remove('h-full')
})
</script>
