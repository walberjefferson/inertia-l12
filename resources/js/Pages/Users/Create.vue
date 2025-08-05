<script setup>
import AuthenticatedLayout from '@/Components/AppShell/AppShell.vue';
import {Head, router, useForm} from '@inertiajs/vue3';
import InputError from "@/Components/InputError.vue";
import TextInput from "primevue/inputtext";
import InputLabel from "@/Components/InputLabel.vue";
import Button from "primevue/button";
import {ref} from "vue";

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const back = () => {
    router.get(route('users.index'))
};
const createUser = () => {
    form.post(route('users.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            console.log(form.errors)
            if (form.errors.password) {
                passwordInput.value.focus();
            }
            if (form.errors.password_confirmation) {
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <Head title="Editar Usuário"/>

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Cadastrar Usuário</h2>
        </template>


        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <form @submit.prevent="createUser" class="mt-6 space-y-6">
                <div>
                    <InputLabel for="name" value="Name"/>

                    <TextInput
                        id="name"
                        itemref="nameInput"
                        v-model="form.name"
                        type="text"
                        class="mt-1"
                        fluid
                        required
                        autocomplete="name"
                    />

                    <InputError :message="form.errors.name" class="mt-2"/>
                </div>

                <div>
                    <InputLabel for="email" value="E-mail"/>

                    <TextInput
                        id="email"
                        itemref="emailInput"
                        v-model="form.email"
                        type="email"
                        fluid
                        required
                        class="mt-1"
                    />

                    <InputError :message="form.errors.email" class="mt-2"/>
                </div>

                <div>
                    <InputLabel for="password" value="Senha"/>

                    <TextInput
                        id="password"
                        itemref="passwordInput"
                        v-model="form.password"
                        type="password"
                        required
                        fluid
                        class="mt-1"
                    />

                    <InputError :message="form.errors.password" class="mt-2"/>
                </div>

                <div>
                    <InputLabel for="password_confirmation" value="Confirmação da Senha"/>

                    <TextInput
                        id="password_confirmation"
                        itemref="currentPasswordInput"
                        type="password"
                        class="mt-1"
                        fluid
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />

                    <InputError class="mt-2" :message="form.errors.password_confirmation"/>
                </div>

                <div class="flex items-center justify-end gap-4">
                    <Button type="submit" label="Save" :disabled="form.processing" icon="pi pi-check"/>
                    <Button label="Cancel" icon="pi pi-times" severity="warn" @click="back"/>
                </div>
            </form>
        </div>

    </AuthenticatedLayout>
</template>
