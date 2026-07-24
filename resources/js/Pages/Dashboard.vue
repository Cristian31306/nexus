<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    notes: Array
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', minimumFractionDigits: 0 }).format(value);
};
</script>

<template>
    <Head title="Panel" />

    <AuthenticatedLayout>
        <!-- Custom Top Header for Mobile Dashboard -->
        <template #header>
            <div class="flex items-center">
                <img src="/images/logo.png" alt="Nexus Logo" class="h-8 w-8 rounded-xl object-cover shadow-sm">
            </div>
            <div class="flex items-center gap-4">
                <button class="text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
                <Link :href="route('profile.edit')">
                    <div class="w-10 h-10 rounded-full bg-blue-100 overflow-hidden border-2 border-white shadow-sm flex items-center justify-center font-bold text-blue-600">
                        {{ $page.props.auth.user.name.charAt(0) }}
                    </div>
                </Link>
            </div>
        </template>

        <div class="pt-2 pb-6 space-y-6">
            
            <!-- Welcome Text -->
            <div>
                <p class="text-gray-500 text-lg">Hola de nuevo,</p>
                <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">{{ $page.props.auth.user.name.split(' ')[0] }}</h1>
                <p class="text-gray-400 mt-1 text-sm">¿Qué quieres hacer hoy?</p>
            </div>

            <!-- Fake Search Bar -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="w-full bg-white border-0 rounded-2xl py-3.5 pl-12 pr-12 text-sm text-gray-700 shadow-[0_2px_10px_rgba(0,0,0,0.03)] placeholder-gray-400 focus:ring-0" placeholder="Buscar en Nexus..." readonly>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                </div>
            </div>

            <!-- 2x2 Grid Modules -->
            <div class="grid grid-cols-2 gap-3">
                <!-- Market -->
                <Link :href="route('market')" class="bg-gradient-to-br from-[#4F84F8] to-[#3B6BE0] rounded-3xl p-5 text-white relative overflow-hidden shadow-lg shadow-blue-500/30">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-white/80">Mercado (Total)</span>
                        <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="text-xl font-bold mb-4">{{ formatCurrency(stats.market_month) }}</div>
                    <!-- decorative chart -->
                    <div class="absolute bottom-0 left-0 w-full opacity-30">
                        <svg viewBox="0 0 100 30" class="w-full h-8" preserveAspectRatio="none"><path d="M0,30 L0,15 Q10,20 20,10 T40,25 T60,5 T80,20 T100,10 L100,30 Z" fill="white"/></svg>
                    </div>
                </Link>

                <!-- Vehicle -->
                <Link :href="route('vehicle')" class="bg-gradient-to-br from-[#8C52FF] to-[#6A3FE6] rounded-3xl p-5 text-white relative overflow-hidden shadow-lg shadow-purple-500/30">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-white/80">Vehículo</span>
                        <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.745 3.745 0 002 12v4c0 .6.4 1 1 1h2m14 0a2 2 0 11-4 0 2 2 0 014 0zm-10 0a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="text-2xl font-bold">{{ stats.current_km.toLocaleString() }} <span class="text-sm font-medium">km</span></div>
                    <div class="text-[10px] text-white/70 mt-4">Odómetro NS200</div>
                </Link>

                <!-- Finances -->
                <Link :href="route('finances')" class="bg-gradient-to-br from-[#10B981] to-[#059669] rounded-3xl p-5 text-white relative overflow-hidden shadow-lg shadow-emerald-500/30">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-white/80">Finanzas (Mes)</span>
                        <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-xl font-bold mb-4">{{ formatCurrency(stats.incomes_month - stats.expenses_month) }}</div>
                    <div class="text-[10px] text-white/70">Ingresos - Gastos</div>
                </Link>

                <!-- Notes -->
                <Link :href="route('finances')" class="bg-gradient-to-br from-[#F97316] to-[#EA580C] rounded-3xl p-5 text-white relative overflow-hidden shadow-lg shadow-orange-500/30">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-medium text-white/80">Notas rápidas</span>
                        <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <div class="text-3xl font-bold mb-1">{{ notes.length }}</div>
                    <div class="text-[10px] text-white/70 mt-2">Ideas capturadas</div>
                </Link>
            </div>

            <!-- Acciones Rápidas -->
            <div class="pt-2">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Acciones rápidas</h2>
                <div class="flex justify-between px-2">
                    <Link :href="route('market', { action: 'new' })" class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-[0_4px_15px_rgba(0,0,0,0.03)] border border-gray-50">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-600 text-center leading-tight">Nueva<br>compra</span>
                    </Link>

                    <Link :href="route('finances', { action: 'new_expense' })" class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-purple-500 shadow-[0_4px_15px_rgba(0,0,0,0.03)] border border-gray-50">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-600 text-center leading-tight">Añadir<br>gasto</span>
                    </Link>

                    <Link :href="route('vehicle', { action: 'new' })" class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-red-500 shadow-[0_4px_15px_rgba(0,0,0,0.03)] border border-gray-50">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-600 text-center leading-tight">Tanquear</span>
                    </Link>

                    <Link :href="route('finances', { action: 'new_note' })" class="flex flex-col items-center gap-2">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-blue-500 shadow-[0_4px_15px_rgba(0,0,0,0.03)] border border-gray-50">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-gray-600 text-center leading-tight">Dictar<br>nota</span>
                    </Link>
                </div>
            </div>

            <!-- Actividad Reciente -->
            <div class="pt-4">
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Actividad reciente</h2>
                    <Link :href="route('market')" class="text-sm font-semibold text-blue-600">Ver todo</Link>
                </div>
                
                <div class="bg-white rounded-3xl p-5 shadow-[0_4px_15px_rgba(0,0,0,0.03)] border border-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Importación Histórica</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Hoy</p>
                        </div>
                    </div>
                    <div class="font-bold text-emerald-500 text-lg">
                        {{ formatCurrency(stats.market_month) }}
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
