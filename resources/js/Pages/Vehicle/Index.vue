<script setup>
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    logs: Array,
    maintenances: Array,
    metrics: Object
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(value);
};

// Calculate last log stats
const lastLog = props.logs.length > 0 ? props.logs[0] : null;
const currentKm = lastLog ? lastLog.current_km : 0;

const showModal = ref(false);

const form = useForm({
    current_km: '',
    fuel_cost: '',
    gallons: '',
    notes: ''
});

const submitLog = () => {
    form.post(route('vehicle.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false;
            form.reset();
        }
    });
};

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('action') === 'new') {
        showModal.value = true;
    }
});
</script>

<template>
    <Head title="Pulsar NS 200" />

    <AuthenticatedLayout>
        <!-- Mobile Native Header -->
        <template #header>
            <div class="flex items-center w-full relative">
                <Link :href="route('dashboard')" class="absolute left-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </Link>
                <h2 class="w-full text-center font-bold text-xl text-blue-600 tracking-tight">
                    Pulsar NS 200
                </h2>
                <button class="absolute right-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                </button>
            </div>
        </template>

        <div class="pt-2 pb-24">
            
            <!-- Hero Section (Bike Image Placeholder & Circular Odómetro) -->
            <div class="bg-gradient-to-b from-[#EEF2FF] to-white -mx-5 px-5 pt-8 pb-4 mb-6 rounded-b-[40px]">
                
                <!-- Odometer metrics row -->
                <div class="flex items-center justify-between mt-12 mb-6">
                    <!-- Rendimiento -->
                    <div class="bg-white rounded-2xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] w-24 flex flex-col items-center">
                        <span class="text-[10px] text-gray-500 font-medium mb-2">Rendimiento</span>
                        <span class="font-bold text-gray-900 text-lg leading-none">{{ metrics.rendimiento > 0 ? metrics.rendimiento.toFixed(1) : '--' }}</span>
                        <span class="text-[10px] text-gray-400 mt-1">km/Gal</span>
                    </div>

                    <!-- Circular Odometer Main -->
                    <div class="w-32 h-32 rounded-full border-[6px] border-blue-600 bg-white flex flex-col items-center justify-center shadow-lg shadow-blue-500/20 relative z-10 -mt-10">
                        <span class="font-extrabold text-3xl text-gray-900">{{ currentKm.toLocaleString() }}</span>
                        <span class="text-xs font-bold text-gray-500">km</span>
                        <span class="text-[10px] text-gray-400 mt-1 uppercase tracking-wider">NS200</span>
                    </div>

                    <!-- Combustible -->
                    <div class="bg-white rounded-2xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] w-24 flex flex-col items-center">
                        <span class="text-[10px] text-gray-500 font-medium mb-2">Combustible</span>
                        <svg class="w-6 h-6 text-blue-600 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.745 3.745 0 002 12v4c0 .6.4 1 1 1h2m14 0a2 2 0 11-4 0 2 2 0 014 0zm-10 0a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-[10px] text-gray-400">Gasto Real</span>
                    </div>
                </div>

                <!-- Secondary Metrics -->
                <div class="flex justify-between gap-3">
                    <div class="bg-white rounded-2xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 text-center border border-gray-50">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 mx-auto mb-2 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <span class="text-[10px] text-gray-500 block">Última ruta</span>
                        <span class="font-bold text-gray-900">{{ metrics.last_route_km }} <span class="text-[10px] font-normal">km</span></span>
                    </div>
                    
                    <div class="bg-white rounded-2xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 text-center border border-gray-50">
                        <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 mx-auto mb-2 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] text-gray-500 block">Costo / km</span>
                        <span class="font-bold text-gray-900">{{ formatCurrency(metrics.cost_per_km) }}</span>
                    </div>

                    <div class="bg-white rounded-2xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 text-center border border-gray-50">
                        <div class="w-8 h-8 rounded-full bg-orange-50 text-orange-600 mx-auto mb-2 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <span class="text-[10px] text-gray-500 block">Próx. revisión</span>
                        <span class="font-bold text-gray-900">{{ metrics.next_maintenance ? Math.max(0, metrics.next_maintenance.next_due_km - currentKm).toLocaleString() : '--' }} <span class="text-[10px] font-normal">km</span></span>
                    </div>
                </div>

            </div>

            <!-- Próximos Mantenimientos -->
            <div class="mb-8">
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Próximos mantenimientos</h2>
                    <span class="text-xs font-semibold text-blue-600">Ver todos</span>
                </div>
                
                <div v-if="maintenances.length === 0" class="bg-emerald-50 rounded-3xl p-6 border border-emerald-100 flex flex-col items-center text-center">
                    <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="font-bold text-emerald-700">¡Todo al día!</h3>
                    <p class="text-xs text-emerald-600/70 mt-1">No hay mantenimientos programados.</p>
                </div>

                <div v-else class="bg-white rounded-3xl shadow-[0_4px_15px_rgba(0,0,0,0.02)] border border-gray-50 overflow-hidden">
                    <div v-for="maint in maintenances" :key="maint.id" class="p-5 border-b border-gray-50 last:border-0">
                        <div class="flex justify-between mb-2">
                            <p class="font-bold text-gray-900">{{ maint.item_name }}</p>
                            <p class="text-[10px] font-bold text-orange-600 bg-orange-100 px-2 py-1 rounded-full">Próximo: {{ maint.next_due_km.toLocaleString() }} km</p>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5 mb-1 overflow-hidden mt-3">
                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bitácora de Tanqueos -->
            <div>
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Bitácora de tanqueos</h2>
                    <span class="text-xs font-semibold text-blue-600">Ver todo</span>
                </div>
                
                <div class="bg-white rounded-3xl shadow-[0_4px_15px_rgba(0,0,0,0.02)] border border-gray-50 overflow-hidden">
                    <div v-for="log in logs" :key="log.id" class="p-4 border-b border-gray-50 last:border-0 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center border border-red-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm leading-tight">{{ log.current_km.toLocaleString() }} km</h3>
                                <p class="text-[10px] text-gray-500 mt-1">{{ new Date(log.created_at).toLocaleDateString() }} - {{ log.notes || 'Tanqueo' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-900 text-sm">{{ formatCurrency(log.fuel_cost) }}</span>
                        </div>
                    </div>
                    
                    <div v-if="logs.length === 0" class="p-8 text-center text-gray-500 text-sm">
                        No hay tanqueos registrados.
                    </div>
                </div>
            </div>

        </div>

        <!-- FAB (Floating Action Button) -->
        <button @click="showModal = true" class="fixed bottom-24 right-5 w-14 h-14 bg-purple-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-purple-500/40 z-50 hover:bg-purple-700 transition-colors transform hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>

        <!-- Add Vehicle Log Modal -->
        <Modal :show="showModal" @close="showModal = false">
            <div class="p-6 bg-white rounded-3xl max-w-sm mx-auto">
                <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Registrar Tanqueo</h2>
                <form @submit.prevent="submitLog" class="space-y-5">
                    
                    <div>
                        <InputLabel for="current_km" value="Odómetro Actual" class="text-gray-600 font-bold" />
                        <TextInput id="current_km" type="number" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200 text-lg font-bold text-purple-600" v-model="form.current_km" required placeholder="0" />
                        <InputError class="mt-2" :message="form.errors.current_km" />
                    </div>

                    <div class="flex gap-4">
                        <div class="flex-1">
                            <InputLabel for="fuel_cost" value="Costo ($)" class="text-gray-600 font-bold" />
                            <TextInput id="fuel_cost" type="number" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200" v-model="form.fuel_cost" required placeholder="Ej: 20000" />
                            <InputError class="mt-2" :message="form.errors.fuel_cost" />
                        </div>
                        <div class="flex-1">
                            <InputLabel for="gallons" value="Galones" class="text-gray-600 font-bold" />
                            <TextInput id="gallons" type="number" step="0.01" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200" v-model="form.gallons" placeholder="Ej: 2.5" />
                            <InputError class="mt-2" :message="form.errors.gallons" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="notes" value="Notas (Opcional)" class="text-gray-600 font-bold" />
                        <TextInput id="notes" type="text" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200" v-model="form.notes" placeholder="Ej: Corriente full..." />
                        <InputError class="mt-2" :message="form.errors.notes" />
                    </div>

                    <div class="mt-8 pt-4 border-t border-gray-100 flex flex-col gap-3">
                        <PrimaryButton class="w-full justify-center py-3.5 rounded-2xl bg-purple-600 hover:bg-purple-700 text-white font-bold" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Guardar Tanqueo
                        </PrimaryButton>
                        <SecondaryButton @click="showModal = false" class="w-full justify-center py-3.5 rounded-2xl border-gray-200 text-gray-600 font-bold hover:bg-gray-50">Cancelar</SecondaryButton>
                    </div>
                </form>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>
