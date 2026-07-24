<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

// Icons SVG components can be abstracted, but we will inline them for simplicity
</script>

<template>
    <div class="bg-gray-100 min-h-screen flex justify-center">
        <!-- Contenedor Principal Simulando Móvil -->
        <div class="w-full max-w-md bg-[#f8fafc] relative min-h-screen pb-20 shadow-2xl overflow-x-hidden">
            
            <!-- Header (Slot) -->
            <header v-if="$slots.header" class="px-5 pt-8 pb-4 flex justify-between items-center sticky top-0 z-40 bg-[#f8fafc]/90 backdrop-blur-md">
                <slot name="header" />
            </header>

            <!-- Page Content -->
            <main class="px-5">
                <slot />
            </main>

            <!-- Bottom Navigation Bar -->
            <nav class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-100 flex justify-between items-center px-6 py-3 pb-safe z-50 rounded-t-3xl shadow-[0_-4px_20px_rgba(0,0,0,0.05)]">
                
                <!-- Panel -->
                <Link :href="route('dashboard')" class="flex flex-col items-center gap-1 w-16" :class="route().current('dashboard') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" :fill="route().current('dashboard') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-[10px] font-medium">Panel</span>
                </Link>

                <!-- Mercado -->
                <Link :href="route('market')" class="flex flex-col items-center gap-1 w-16" :class="route().current('market') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" :fill="route().current('market') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="text-[10px] font-medium">Mercado</span>
                </Link>

                <!-- Vehículo -->
                <Link :href="route('vehicle')" class="flex flex-col items-center gap-1 w-16" :class="route().current('vehicle') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" :fill="route().current('vehicle') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.745 3.745 0 002 12v4c0 .6.4 1 1 1h2m14 0a2 2 0 11-4 0 2 2 0 014 0zm-10 0a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="text-[10px] font-medium">Vehículo</span>
                </Link>

                <!-- Finanzas -->
                <Link :href="route('finances')" class="flex flex-col items-center gap-1 w-16" :class="route().current('finances') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" :fill="route().current('finances') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-[10px] font-medium">Finanzas</span>
                </Link>

                <!-- Perfil -->
                <Link :href="route('profile.edit')" class="flex flex-col items-center gap-1 w-16" :class="route().current('profile.edit') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" :fill="route().current('profile.edit') ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="text-[10px] font-medium">Perfil</span>
                </Link>

            </nav>
        </div>
    </div>
</template>
<style>
/* Safe area padding for iPhones with notch/dynamic island */
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom, 20px);
}
</style>
