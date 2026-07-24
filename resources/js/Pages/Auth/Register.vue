<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Crear Cuenta</h1>
            <p class="text-sm text-gray-500">Regístrate para empezar a usar Nexus</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <InputLabel for="name" value="Nombre" class="text-gray-700 font-semibold mb-1" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full rounded-2xl border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.02)] focus:border-blue-500 focus:ring-blue-500 py-3"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Tu nombre"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Correo electrónico" class="text-gray-700 font-semibold mb-1" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-2xl border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.02)] focus:border-blue-500 focus:ring-blue-500 py-3"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="ejemplo@correo.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Contraseña" class="text-gray-700 font-semibold mb-1" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-2xl border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.02)] focus:border-blue-500 focus:ring-blue-500 py-3"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <InputLabel
                    for="password_confirmation"
                    value="Confirmar Contraseña"
                    class="text-gray-700 font-semibold mb-1"
                />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full rounded-2xl border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.02)] focus:border-blue-500 focus:ring-blue-500 py-3"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />

                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <div class="pt-4">
                <PrimaryButton
                    class="w-full justify-center bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 rounded-2xl py-3 text-base shadow-lg shadow-blue-500/30"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Registrarme
                </PrimaryButton>
            </div>

            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">¿Ya tienes cuenta? <Link :href="route('login')" class="text-blue-600 font-bold hover:underline">Inicia Sesión</Link></p>
            </div>
        </form>
    </GuestLayout>
</template>
