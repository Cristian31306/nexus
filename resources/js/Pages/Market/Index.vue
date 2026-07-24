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
    products: Array,
    recent_purchases: Array
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(value);
};

const showModal = ref(false);
const selectedCategory = ref('Todos');

const categories = computed(() => {
    const cats = new Set(props.products.map(p => p.category));
    return ['Todos', ...Array.from(cats)];
});

const filteredProducts = computed(() => {
    if (selectedCategory.value === 'Todos') {
        return props.products;
    }
    return props.products.filter(p => p.category === selectedCategory.value);
});

const form = useForm({
    store_name: '',
    total_amount: ''
});

const submitPurchase = () => {
    form.post(route('market.store'), {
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
    <Head title="Mercado Inteligente" />

    <AuthenticatedLayout>
        <!-- Mobile Native Header -->
        <template #header>
            <div class="flex items-center w-full relative">
                <Link :href="route('dashboard')" class="absolute left-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </Link>
                <h2 class="w-full text-center font-bold text-xl text-blue-600 tracking-tight">
                    Mercado Inteligente
                </h2>
                <button class="absolute right-0 text-gray-800 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
            </div>
        </template>

        <div class="pt-2 pb-24 space-y-6">
            
            <!-- Fake Search Bar -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="w-full bg-white border-0 rounded-2xl py-3 pl-12 pr-12 text-sm text-gray-700 shadow-[0_2px_10px_rgba(0,0,0,0.03)] placeholder-gray-400 focus:ring-0" placeholder="Buscar productos..." readonly>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                </div>
            </div>

            <!-- Horizontal Scroll Filters -->
            <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide -mx-5 px-5">
                <button v-for="category in categories" :key="category" 
                    @click="selectedCategory = category"
                    class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-colors"
                    :class="selectedCategory === category ? 'bg-blue-600 text-white shadow-sm shadow-blue-500/30' : 'bg-white text-gray-600 border border-gray-100 shadow-[0_2px_8px_rgba(0,0,0,0.03)]'">
                    {{ category }}
                </button>
            </div>

            <!-- Productos Destacados (Base de Datos) -->
            <div>
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Productos</h2>
                    <span class="text-xs font-semibold text-gray-400">{{ filteredProducts.length }} resultados</span>
                </div>
                
                <div class="bg-white rounded-3xl shadow-[0_4px_15px_rgba(0,0,0,0.02)] border border-gray-50 overflow-hidden">
                    <div v-for="product in filteredProducts.slice(0, 10)" :key="product.id" class="p-4 border-b border-gray-50 last:border-0 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <!-- Placeholder Image -->
                            <div class="w-12 h-12 rounded-xl bg-orange-100/50 flex items-center justify-center text-orange-500 font-bold uppercase text-lg border border-orange-100">
                                {{ product.name.charAt(0) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm leading-tight">{{ product.name }}</h3>
                                <p class="text-xs text-gray-500 mt-0.5">{{ product.category }}</p>
                                <p class="text-[10px] text-gray-400 mt-1">Base de datos</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end justify-between h-full">
                            <span class="font-bold text-gray-900 text-sm mb-3">Ref</span>
                            <button class="text-gray-300 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compras Recientes -->
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-4">Compras recientes</h2>
                
                <div class="bg-white rounded-3xl shadow-[0_4px_15px_rgba(0,0,0,0.02)] border border-gray-50 overflow-hidden">
                    <div v-for="purchase in recent_purchases" :key="purchase.id" class="p-4 border-b border-gray-50 last:border-0 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm leading-tight">{{ purchase.store_name }}</h3>
                                <p class="text-[10px] text-gray-500 mt-1">{{ new Date(purchase.purchase_date).toLocaleDateString() }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-emerald-500 text-sm">{{ formatCurrency(purchase.total_amount) }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                    
                    <div v-if="recent_purchases.length === 0" class="p-8 text-center text-gray-500 text-sm">
                        No hay compras registradas.
                    </div>
                </div>
            </div>

        </div>

        <!-- FAB (Floating Action Button) -->
        <button @click="showModal = true" class="fixed bottom-24 right-5 w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-500/40 z-50 hover:bg-blue-700 transition-colors transform hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>

        <!-- Add Purchase Modal -->
        <Modal :show="showModal" @close="showModal = false">
            <div class="p-6 bg-white rounded-3xl max-w-sm mx-auto">
                <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Nueva Compra</h2>
                <form @submit.prevent="submitPurchase" class="space-y-5">
                    
                    <div>
                        <InputLabel for="store_name" value="Lugar / Supermercado" class="text-gray-600 font-bold" />
                        <TextInput id="store_name" type="text" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200" v-model="form.store_name" required placeholder="Ej: D1, Éxito..." />
                        <InputError class="mt-2" :message="form.errors.store_name" />
                    </div>

                    <div>
                        <InputLabel for="total_amount" value="Total Gastado ($)" class="text-gray-600 font-bold" />
                        <TextInput id="total_amount" type="number" class="mt-2 block w-full rounded-2xl bg-gray-50 border-gray-200 text-lg font-bold text-blue-600" v-model="form.total_amount" required placeholder="0" />
                        <InputError class="mt-2" :message="form.errors.total_amount" />
                    </div>

                    <div class="mt-8 pt-4 border-t border-gray-100 flex flex-col gap-3">
                        <PrimaryButton class="w-full justify-center py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Guardar Compra
                        </PrimaryButton>
                        <SecondaryButton @click="showModal = false" class="w-full justify-center py-3.5 rounded-2xl border-gray-200 text-gray-600 font-bold hover:bg-gray-50">Cancelar</SecondaryButton>
                    </div>
                </form>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>
<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
