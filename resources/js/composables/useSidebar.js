import { ref } from 'vue'

const isMobileOpen = ref(false)

export function useSidebar() {
    const open = () => (isMobileOpen.value = true)
    const close = () => (isMobileOpen.value = false)
    const toggle = () => (isMobileOpen.value = !isMobileOpen.value)
    return { isMobileOpen, open, close, toggle }
}
