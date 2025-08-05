<template>
    <transition name="fade">
        <div v-if="isMobileOpen" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/80" @click="close" aria-hidden="true"></div>

            <div class="fixed inset-0 flex">
                <transition name="slide-left">
                    <div
                        v-if="isMobileOpen"
                        class="relative mr-16 flex w-full max-w-xs flex-1 transform bg-gray-900 ring-1 ring-white/10"
                    >
                        <button
                            type="button"
                            @click="close"
                            class="absolute left-full top-0 -m-2.5 p-2.5"
                            aria-label="Close sidebar"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6 text-white">
                                <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <!-- Sidebar content -->
                        <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6 pb-4">
                            <div class="flex h-16 shrink-0 items-center">
                                <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="h-8 w-auto" />
                            </div>

                            <NavList />

                            <div class="mt-auto">
                                <a href="#" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-gray-400 hover:bg-gray-800 hover:text-white">
                                    <i class="pi pi-cog size-6 shrink-0" />
                                    Configurações
                                </a>
                            </div>
                        </div>
                    </div>
                </transition>
            </div>
        </div>
    </transition>
</template>

<script setup>
import { useSidebar } from '@/composables/useSidebar'
import NavList from './NavList.vue'

const { isMobileOpen, close } = useSidebar()
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity .2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.slide-left-enter-active, .slide-left-leave-active { transition: transform .3s ease; }
.slide-left-enter-from, .slide-left-leave-to { transform: translateX(-100%); }
</style>
