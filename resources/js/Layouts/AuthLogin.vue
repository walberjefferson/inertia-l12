<script setup>
import { onMounted, onBeforeUnmount } from 'vue'

onMounted(() => {
    // Adiciona classes no <html> e <body>
    document.documentElement.classList.add('h-full', 'bg-gray-50', 'dark:bg-gray-900')
    document.body.classList.add('h-full')
})

onBeforeUnmount(() => {
    // Remove classes ao sair do componente
    document.documentElement.classList.remove('h-full', 'bg-gray-50', 'dark:bg-gray-900')
    document.body.classList.remove('h-full')
})
</script>

<template>
    <div class="flex min-h-full flex-col justify-center items-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="Your Company" class="mx-auto h-10 w-auto" />
            <slot name="title" />
        </div>

        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-12 shadow sm:rounded-lg sm:px-12 sm:max-w-md dark:bg-gray-800">
            <slot />
        </div>

        <slot name="footer"></slot>
    </div>
</template>

<style scoped>

</style>
