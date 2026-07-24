<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-lg font-bold text-red-600">
                Eliminar Cuenta
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Una vez eliminada la cuenta, todos sus recursos y datos serán borrados permanentemente.
            </p>
        </header>

        <button @click="confirmUserDeletion" class="w-full justify-center py-3.5 rounded-2xl bg-red-50 text-red-600 font-bold border border-red-100 hover:bg-red-100 transition">
            Eliminar Cuenta
        </button>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-6 bg-white rounded-3xl max-w-sm mx-auto">
                <h2 class="text-xl font-bold text-gray-900 mb-2 text-center">
                    ¿Estás seguro?
                </h2>
                <p class="text-sm text-gray-500 text-center mb-6">
                    Esta acción es irreversible. Por favor, ingresa tu contraseña para confirmar.
                </p>

                <div class="mt-6">
                    <InputLabel for="password" value="Contraseña" class="sr-only" />
                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-full rounded-2xl bg-gray-50 border-gray-200"
                        placeholder="Contraseña"
                        @keyup.enter="deleteUser"
                    />
                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-8 pt-4 border-t border-gray-100 flex flex-col gap-3">
                    <button class="w-full justify-center py-3.5 rounded-2xl bg-red-600 hover:bg-red-700 text-white font-bold transition" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" @click="deleteUser">
                        Sí, Eliminar Cuenta
                    </button>
                    
                    <SecondaryButton @click="closeModal" class="w-full justify-center py-3.5 rounded-2xl border-gray-200 text-gray-600 font-bold hover:bg-gray-50">
                        Cancelar
                    </SecondaryButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
