<script setup>
import Checkbox from 'primevue/checkbox';
import AuthLogin from '@/Layouts/AuthLogin.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Button from 'primevue/button';
import TextInput from 'primevue/inputtext';
import {Head, Link, useForm} from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form
        .transform((data) => ({
            ...data,
            remember: data.remember ? 'on' : '',
        })).post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthLogin>
        <Head title="Log in"/>

        <template #title>
            <h2 class="mt-6 text-center text-2xl/9 font-bold tracking-tight text-gray-900 dark:text-gray-100">Acessar Sistema</h2>
        </template>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>


        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="Email"/>

                <TextInput
                    id="email"
                    inputmode="email"
                    placeholder="Digite seu e-mail"
                    v-model="form.email"
                    required
                    fluid
                />

                <InputError class="mt-2" :message="form.errors.email"/>
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password"/>

                <TextInput
                    id="password"
                    type="password"
                    v-model="form.password"
                    placeholder="Digite sua senha"
                    required
                    fluid
                />

                <InputError class="mt-2" :message="form.errors.password"/>
            </div>

            <div class="mt-4 block">
                <div class="flex items-center gap-2">
                    <Checkbox v-model="form.remember" inputId="remember" name="remember" :binary="true"/>
                    <label for="remember" class="text-sm text-gray-600 dark:text-gray-400"> Lembrar-me </label>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-end">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-800"
                >
                    Perdeu a senha?
                </Link>

                <Button
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                    type="submit"
                >
                    Entrar
                </Button>
            </div>
        </form>

        <template #footer>
            <p v-if="canRegister" class="mt-10 text-center text-sm/6 text-gray-500">
                Não tem cadastro?
                <Link :href="route('register')" class="font-semibold text-indigo-600 hover:text-indigo-500">Registre-se</Link>
            </p>
        </template>

    </AuthLogin>
</template>
