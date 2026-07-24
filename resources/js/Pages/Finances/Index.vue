<script setup>
import { ref, computed, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    finances: Array,
    notes: Array
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(value);
};

const totalIncomes = computed(() => {
    return props.finances.filter(f => f.type === 'income').reduce((acc, f) => acc + f.amount, 0);
});

const totalExpenses = computed(() => {
    return props.finances.filter(f => f.type === 'expense').reduce((acc, f) => acc + f.amount, 0);
});

const balance = computed(() => totalIncomes.value - totalExpenses.value);

const showFinanceModal = ref(false);
const financeForm = useForm({
    type: 'expense',
    amount: '',
    category: '',
    description: ''
});

const submitFinance = () => {
    financeForm.post(route('finances.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showFinanceModal.value = false;
            financeForm.reset();
        }
    });
};

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    const action = params.get('action');
    if (action === 'new_expense' || action === 'new_note') {
        financeForm.type = 'expense';
        if (action === 'new_note') {
            financeForm.category = 'Nota Rápida';
        }
        showFinanceModal.value = true;
    }
});
</script>

<template>
    <Head title="Centro Financiero" />

    <AuthenticatedLayout>
        <!-- Mobile Native Header -->
        <template #header>
            <div class="flex items-center w-full relative">
                <Link :href="route('dashboard')" class="absolute left-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </Link>
                <h2 class="w-full text-center font-bold text-xl text-blue-600 tracking-tight">
                    Centro Financiero
                </h2>
                <button class="absolute right-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                </button>
            </div>
        </template>

        <div class="pt-4 pb-24 space-y-6">
            
            <!-- Main Balance Card -->
            <div class="bg-gradient-to-br from-[#4F84F8] to-[#3B6BE0] rounded-[32px] p-6 text-white relative overflow-hidden shadow-xl shadow-blue-500/20">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-sm font-medium text-white/80">Balance actual</span>
                    <div class="bg-white/20 rounded-full px-3 py-1 text-xs font-semibold backdrop-blur-sm flex items-center gap-1">
                        Este mes
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
                <div class="text-4xl font-extrabold mb-1 tracking-tight">{{ formatCurrency(balance) }}</div>
                <div class="text-xs text-white/70 mb-6">Disponible</div>

                <!-- Decorative Sparkline -->
                <div class="absolute bottom-0 left-0 w-full h-16 opacity-50">
                    <svg viewBox="0 0 100 30" class="w-full h-full" preserveAspectRatio="none">
                        <path d="M0,25 L10,20 L20,28 L30,15 L40,18 L50,10 L60,25 L70,12 L80,15 L90,5 L100,10" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M0,25 L10,20 L20,28 L30,15 L40,18 L50,10 L60,25 L70,12 L80,15 L90,5 L100,10 L100,30 L0,30 Z" fill="url(#gradient)" opacity="0.3"/>
                        <defs>
                            <linearGradient id="gradient" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="white" stop-opacity="1"/>
                                <stop offset="100%" stop-color="white" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>

            <!-- 3 Mini Cards (Ingresos, Gastos, Ahorro) -->
            <div class="flex gap-3">
                <div class="bg-white rounded-3xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 border border-gray-50 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-500 mb-2 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <span class="text-[10px] text-gray-500 font-medium">Ingresos</span>
                    <span class="font-bold text-emerald-500 text-sm mt-1">{{ formatCurrency(totalIncomes) }}</span>
                </div>

                <div class="bg-white rounded-3xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 border border-gray-50 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-full bg-red-50 text-red-500 mb-2 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                    <span class="text-[10px] text-gray-500 font-medium">Gastos</span>
                    <span class="font-bold text-red-500 text-sm mt-1">{{ formatCurrency(totalExpenses) }}</span>
                </div>

                <div class="bg-white rounded-3xl p-4 shadow-[0_4px_15px_rgba(0,0,0,0.03)] flex-1 border border-gray-50 flex flex-col justify-between">
                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 mb-2 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] text-gray-500 font-medium">Ahorro</span>
                    <span class="font-bold text-blue-500 text-sm mt-1">{{ formatCurrency(balance) }}</span>
                </div>
            </div>

            <!-- Movimientos Recientes -->
            <div>
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Movimientos recientes</h2>
                    <span class="text-xs font-semibold text-blue-600">Ver todos</span>
                </div>
                
                <div class="bg-white rounded-3xl shadow-[0_4px_15px_rgba(0,0,0,0.02)] border border-gray-50 overflow-hidden">
                    <div v-for="finance in finances" :key="finance.id" class="p-4 border-b border-gray-50 last:border-0 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <!-- Dynamically colored icons based on category (simulated logic) -->
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center border"
                                :class="{
                                    'bg-blue-50 text-blue-500 border-blue-100': finance.type === 'income',
                                    'bg-purple-50 text-purple-500 border-purple-100': finance.category.toLowerCase().includes('mercado'),
                                    'bg-orange-50 text-orange-500 border-orange-100': finance.category.toLowerCase().includes('transporte') || finance.category.toLowerCase().includes('gasolina'),
                                    'bg-red-50 text-red-500 border-red-100': finance.type === 'expense' && !finance.category.toLowerCase().includes('mercado') && !finance.category.toLowerCase().includes('transporte') && !finance.category.toLowerCase().includes('gasolina')
                                }">
                                <svg v-if="finance.type === 'income'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <svg v-else-if="finance.category.toLowerCase().includes('mercado')" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm leading-tight">{{ finance.category }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">{{ new Date(finance.created_at).toLocaleDateString() }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-sm block" :class="finance.type === 'income' ? 'text-emerald-500' : 'text-gray-900'">
                                {{ finance.type === 'income' ? '+' : '-' }}{{ formatCurrency(finance.amount) }}
                            </span>
                        </div>
                    </div>
                    
                    <div v-if="finances.length === 0" class="p-8 text-center text-gray-500 text-sm">
                        No hay movimientos registrados.
                    </div>
                </div>
            </div>

        </div>

        <!-- FAB (Floating Action Button) -->
        <button @click="showFinanceModal = true" class="fixed bottom-24 right-5 w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-500/40 z-50 hover:bg-blue-700 transition-colors transform hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>

        <!-- Add Finance Modal -->
        <Modal :show="showFinanceModal" @close="showFinanceModal = false">
            <div class="p-6 bg-white rounded-3xl max-w-sm mx-auto">
                <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Registrar Movimiento</h2>
                <form @submit.prevent="submitFinance" class="space-y-5">
                    
                    <div>
                        <InputLabel value="Tipo" class="text-gray-600 font-bold mb-3" />
                        <div class="flex gap-3">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" value="expense" v-model="financeForm.type" class="peer sr-only">
                                <div class="rounded-xl border border-gray-200 px-4 py-3 text-center peer-checked:bg-red-50 peer-checked:border-red-500 peer-checked:text-red-600 font-medium text-sm text-gray-500 transition">
                                    Gasto
                                </div>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" value="income" v-model="financeForm.type" class="peer sr-only">
                                <div class="rounded-xl border border-gray-200 px-4 py-3 text-center peer-checked:bg-emerald-50 peer-checked:border-emerald-500 peer-checked:text-emerald-600 font-medium text-sm text-gray-500 transition">
                                    Ingreso
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <InputLabel for="category" value="Categoría" class="text-gray-600 font-bold" />
                        <TextInput id="category" type="text" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200" v-model="financeForm.category" required placeholder="Ej: Sueldo, Comida..." />
                        <InputError class="mt-2" :message="financeForm.errors.category" />
                    </div>

                    <div>
                        <InputLabel for="amount" value="Monto ($)" class="text-gray-600 font-bold" />
                        <TextInput id="amount" type="number" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200 text-lg font-bold" :class="financeForm.type === 'income' ? 'text-emerald-600' : 'text-red-600'" v-model="financeForm.amount" required placeholder="0" />
                        <InputError class="mt-2" :message="financeForm.errors.amount" />
                    </div>

                    <div class="mt-8 pt-4 border-t border-gray-100 flex flex-col gap-3">
                        <PrimaryButton class="w-full justify-center py-3.5 rounded-2xl text-white font-bold" :class="financeForm.type === 'income' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-red-600 hover:bg-red-700'" :disabled="financeForm.processing">
                            Guardar
                        </PrimaryButton>
                        <SecondaryButton @click="showFinanceModal = false" class="w-full justify-center py-3.5 rounded-2xl border-gray-200 text-gray-600 font-bold hover:bg-gray-50">Cancelar</SecondaryButton>
                    </div>
                </form>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>
