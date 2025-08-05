<template>
    <nav class="flex flex-1 flex-col">
        <ul role="list" class="flex flex-1 flex-col gap-y-7">
            <li>
                <ul role="list" class="-mx-2 space-y-1">
                    <NavItem
                        v-for="item in items"
                        :key="item.label"
                        :label="item.label"
                        :href="item.href"
                        :icon="item.icon"
                        :active="item.active"
                    />
                </ul>
            </li>
        </ul>
    </nav>
</template>

<script setup>
import { computed } from 'vue'
import NavItem from './NavItem.vue'

const items = computed(() => [
    { label: 'Dashboard', href: route('dashboard'), active: route().current('dashboard'),  icon: 'pi pi-home' },
    { label: 'Usuários',   href: route('users.index'), active: route().current('users.*'), icon: 'pi pi-user' },
])
</script>
