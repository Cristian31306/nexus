<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-900">
                Información del Perfil
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Actualiza tu nombre y correo electrónico.
            </p>
        </header>

        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-6 space-y-5"
        >
            <div>
                <InputLabel for="name" value="Nombre completo" class="text-gray-600 font-bold" />
                <TextInput
                    id="name"
                    type="text"
                    class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel for="email" value="Correo electrónico" class="text-gray-600 font-bold" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <p class="mt-2 text-sm text-gray-800">
                    Tu correo no ha sido verificado.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="text-blue-600 underline font-semibold"
                    >
                        Reenviar correo de verificación.
                    </Link>
                </p>

                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-emerald-600"
                >
                    Se ha enviado un nuevo enlace.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <PrimaryButton :disabled="form.processing" class="w-full justify-center py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold">
                    Guardar Cambios
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm font-semibold text-emerald-600 absolute bottom-[-24px] w-full text-center left-0"
                    >
                        ¡Guardado!
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
