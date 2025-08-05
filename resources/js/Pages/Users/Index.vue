<script setup>
import AuthenticatedLayout from '@/Components/AppShell/AppShell.vue';
import {Head, Link, router, useForm} from '@inertiajs/vue3';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';

import {useConfirm} from "primevue/useconfirm";
import {useToast} from "primevue/usetoast";

const confirm = useConfirm();
const toast = useToast();

defineProps({
    users: {
        type: Object,
    },
});

const edit = (id) => {
    return router.get(route('users.edit', id));
}

const form = useForm({});

const deleteUser = (id) => {
    confirm.require({
        message: 'Deseja realmente excluir este registro?',
        icon: 'pi pi-info-circle',
        rejectProps: {
            label: 'Cancelar',
            severity: 'secondary',
            outlined: true
        },
        acceptProps: {
            label: 'Remover',
            severity: 'danger'
        },
        accept: () => {
            form.delete(route('users.destroy', id), {
                preserveScroll: true,
                onSuccess: () => toast.add({
                    severity: 'success',
                    summary: 'Excluido',
                    detail: 'Usuário excluido com sucesso.',
                    life: 3000
                }),
            })
        },
    });
};
</script>

<template>
    <Head title="Users"/>

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Usuários</h2>
        </template>

        <template #header_button>
            <Link :href="route('users.create')" class="">Cadastrar</Link>
        </template>


        <DataTable :value="users" paginator :rows="10" :rowsPerPageOptions="[10, 20, 50]" fluid>
            <Column header="#">
                <template #body="slotProps">
                    {{ slotProps.index + 1 }}
                </template>
            </Column>
            <Column field="name" header="Name"></Column>
            <Column field="email" header="E-mail"></Column>
            <Column :exportable="false" style="width: 10%">
                <template #body="slotProps">
                    <Button icon="pi pi-pencil" variant="outlined" rounded class="mr-2"
                            @click.prevent="edit(slotProps.data.id)"/>
                    <Button icon="pi pi-trash" variant="outlined" rounded severity="danger"
                            @click.prevent="deleteUser(slotProps.data.id)"/>
                </template>
            </Column>
        </DataTable>
    </AuthenticatedLayout>
</template>
