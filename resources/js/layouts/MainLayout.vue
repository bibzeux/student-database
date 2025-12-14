<template>
    <div>
        <!-- Top Menu -->
        <nav class="bg-blue-600 text-white p-4">
            <div class="max-w-6xl mx-auto flex justify-between items-center">
                <div class="text-2xl font-bold">Bib AutoHub PH</div>
                <div class="flex space-x-6 text-lg">
                    <Link href="/">Home</Link>
                    <Link href="/products">Products</Link>
                    <Link href="/about">About</Link>
                    <Link href="/contact">Contact</Link>
                </div>
            </div>
        </nav>

        <!-- Page Content Goes Here -->
        <div class="min-h-screen">
            <slot />
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white p-8 text-center">
            <p>© 2025 Bib AutoHub PH - Trusted Car Dealer Since 2020</p>
            <p class="mt-2">📞 (02) 8123-4567 | 📱 0917-123-4567 | 📧 info@bibautohubph.com</p>
            <p class="mt-2 text-gray-400">📍 Muntinlupa City, Metro Manila</p>
        </footer>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
