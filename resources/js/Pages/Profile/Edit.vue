<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Perfil" />

    <AuthenticatedLayout>
        <!-- Mobile Native Header -->
        <template #header>
            <div class="flex items-center w-full relative">
                <Link :href="route('dashboard')" class="absolute left-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </Link>
                <h2 class="w-full text-center font-bold text-xl text-blue-600 tracking-tight">
                    Mi Perfil
                </h2>
                <button class="absolute right-0 text-gray-800 p-2 opacity-0 pointer-events-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                </button>
            </div>
        </template>

        <div class="pt-4 pb-24 space-y-6">
            
            <!-- Avatar Header (Simulated) -->
            <div class="flex flex-col items-center justify-center pt-4 pb-2">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center text-4xl font-bold text-blue-600 shadow-md border-4 border-white mb-3">
                    {{ $page.props.auth.user.name.charAt(0) }}
                </div>
                <h3 class="text-xl font-bold text-gray-900">{{ $page.props.auth.user.name }}</h3>
                <p class="text-sm text-gray-500">{{ $page.props.auth.user.email }}</p>
                <Link :href="route('logout')" method="post" as="button" class="mt-4 px-6 py-2 bg-red-50 text-red-600 text-sm font-bold rounded-full border border-red-100 shadow-[0_2px_8px_rgba(0,0,0,0.03)] hover:bg-red-100 transition">
                    Cerrar Sesión
                </Link>
            </div>

            <div class="bg-white p-6 shadow-[0_4px_15px_rgba(0,0,0,0.02)] rounded-3xl border border-gray-50">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                    class="max-w-xl"
                />
            </div>

            <div class="bg-white p-6 shadow-[0_4px_15px_rgba(0,0,0,0.02)] rounded-3xl border border-gray-50">
                <UpdatePasswordForm class="max-w-xl" />
            </div>

            <div class="bg-white p-6 shadow-[0_4px_15px_rgba(0,0,0,0.02)] rounded-3xl border border-red-50">
                <DeleteUserForm class="max-w-xl" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
