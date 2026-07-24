<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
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
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-sm font-medium text-emerald-600">
            {{ status }}
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-2">Bienvenido de nuevo</h1>
            <p class="text-sm text-gray-500">Ingresa tus credenciales para acceder</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <InputLabel for="email" value="Correo electrónico" class="text-gray-700 font-semibold mb-1" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-2xl border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.02)] focus:border-blue-500 focus:ring-blue-500 py-3"
                    v-model="form.email"
                    required
                    autofocus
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
                    autocomplete="current-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                    <span class="ms-2 text-sm text-gray-600 font-medium">Recordarme</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm text-blue-600 font-semibold hover:text-blue-700"
                >
                    ¿Olvidaste tu contraseña?
                </Link>
            </div>

            <div class="pt-4">
                <PrimaryButton
                    class="w-full justify-center bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 rounded-2xl py-3 text-base shadow-lg shadow-blue-500/30"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Iniciar Sesión
                </PrimaryButton>
            </div>
            
            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">¿No tienes cuenta? <Link :href="route('register')" class="text-blue-600 font-bold hover:underline">Regístrate</Link></p>
            </div>
        </form>
    </GuestLayout>
</template>
