<template>
    <li>
        <Link :href="href"
           :class="[
         'group flex items-center gap-x-3 rounded-md p-2',
         active ? 'bg-gray-800 text-white font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white'
       ]">
            <template v-if="icon">
                <span :class="icon"></span>
            </template>
            {{ label }}
        </Link>
    </li>
</template>

<script setup>
import {Link} from "@inertiajs/vue3";

const props = defineProps({
    label: String,
    href: String,
    active: Boolean,
    icon: String
})
</script>
