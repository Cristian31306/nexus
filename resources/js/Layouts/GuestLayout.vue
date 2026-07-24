<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-gray-50 pt-16 sm:justify-center sm:pt-0"
    >
        <div>
            <Link href="/">
                <img src="/images/logo.png" alt="Nexus Logo" class="h-28 w-28 rounded-3xl object-cover shadow-[0_8px_30px_rgb(0,0,0,0.08)] mb-6" />
            </Link>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-[0_4px_25px_rgb(0,0,0,0.03)] overflow-hidden sm:rounded-[2.5rem] rounded-[2.5rem] border border-gray-100"
        >
            <slot />
        </div>
    </div>
</template>
