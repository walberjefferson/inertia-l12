<script setup>
import AuthenticatedLayout from '@/Components/AppShell/AppShell.vue';
import {Head, router, useForm} from '@inertiajs/vue3';
import InputError from "@/Components/InputError.vue";
import TextInput from "@/Components/TextInput.vue";
import InputLabel from "@/Components/InputLabel.vue";
import Button from "primevue/button";

const props = defineProps({
    user: {
        type: Object,
    },
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
});

const back = () => {
    router.get(route('users.index'))
};
const updateUser = () => {
    form.put(route('users.update', props.user.id), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            // if (form.errors.password) {
            //     form.reset('password', 'password_confirmation');
            //     passwordInput.value.focus();
            // }
            // if (form.errors.current_password) {
            //     form.reset('current_password');
            //     currentPasswordInput.value.focus();
            // }
        },
    });
};
</script>

<template>
    <Head title="Editar Usuário"/>

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Editar Usuário</h2>
        </template>


        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <form @submit.prevent="updateUser" class="mt-6 space-y-6">
                <div>
                    <InputLabel for="name" value="Name"/>

                    <TextInput
                        id="name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        class="mt-1 block w-full"
                        autocomplete="name"
                    />

                    <InputError :message="form.errors.name" class="mt-2"/>
                </div>

                <div>
                    <InputLabel for="email" value="E-mail"/>

                    <TextInput
                        id="email"
                        ref="emailInput"
                        v-model="form.email"
                        type="email"
                        class="mt-1 block w-full"
                    />

                    <InputError :message="form.errors.email" class="mt-2"/>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <Button type="submit" label="Save" :disabled="form.processing" icon="pi pi-check"/>
                    <Button label="Cancel" icon="pi pi-times" severity="warn" @click="back"/>
                </div>
            </form>
        </div>

    </AuthenticatedLayout>
</template>
