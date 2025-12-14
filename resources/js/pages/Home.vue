<template>
    <MainLayout>
        <!-- Big Banner -->
        <div class="relative h-screen w-full">
            <!-- Background Image -->
            <div
                class="absolute inset-0 bg-no-repeat bg-center bg-cover"
                :style="{ backgroundImage: `url(${bannerImage})` }"
            ></div>

            <!-- Optional overlay for better readability -->
            <div class="absolute inset-0 bg-black opacity-40"></div>

            <!-- Centered Text -->
            <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-4">
                <h1 class="text-6xl md:text-7xl font-bold text-white mb-4">
                    Welcome to Bib AutoHub PH!
                </h1>
                <p class="text-2xl md:text-3xl text-white mb-8">
                    Your Trusted Car Dealer in Metro Manila Since 2020
                </p>
                <Link
                    href="/products"
                    class="bg-white text-blue-600 px-8 py-4 rounded-lg text-xl font-bold inline-block hover:bg-gray-100"
                >
                    View Our Vehicles
                </Link>
            </div>
        </div>

        <!-- Features -->
        <div class="max-w-6xl mx-auto py-16 px-4">
            <h2 class="text-4xl font-bold text-center mb-12">Why you choose us?</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-white rounded-lg shadow-lg">
                    <div class="text-6xl mb-4">✅</div>
                    <h3 class="text-2xl font-bold mb-3">Quality Vehicle</h3>
                    <p class="text-lg text-gray-600">
                        All vehicles are thoroughly inspected and guaranteed to be of high quality.
                    </p>
                </div>

                <div class="text-center p-8 bg-white rounded-lg shadow-lg">
                    <div class="text-6xl mb-4">💰</div>
                    <h3 class="text-2xl font-bold mb-3">Priced Right</h3>
                    <p class="text-lg text-gray-600">
                        No hidden charges! What you see is what you pay
                    </p>
                </div>

                <div class="text-center p-8 bg-white rounded-lg shadow-lg">
                    <div class="text-6xl mb-4">🤝</div>
                    <h3 class="text-2xl font-bold mb-3">Good Service</h3>
                    <p class="text-lg text-gray-600">
                        Friendly and professional staff ready to assist you
                    </p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="bg-gray-100 py-16">
            <div class="max-w-6xl mx-auto text-center px-4">
                <h2 class="text-4xl font-bold mb-6">Are You Ready to Buy a Car?</h2>
                <p class="text-xl text-gray-600 mb-8">
                    Visit us in Muntinlupa or call us today!
                </p>
                <div class="flex justify-center gap-4 flex-wrap">
                    <Link
                        href="/contact"
                        class="bg-blue-600 text-white px-8 py-4 rounded-lg text-xl font-bold inline-block hover:bg-blue-700"
                    >
                        Contact Us Now!
                    </Link>
                    <a
                        href="tel:+639171234567"
                        class="bg-green-600 text-white px-8 py-4 rounded-lg text-xl font-bold inline-block hover:bg-green-700"
                    >
                        📱 Call/Text: 0917-123-4567
                    </a>
                </div>
            </div>
        </div>

        <!-- Popular in PH -->
        <div class="max-w-6xl mx-auto py-16 px-4">
            <h2 class="text-4xl font-bold text-center mb-12">Popular in the Philippines</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-6xl mb-4">🚗</div>
                    <h3 class="text-2xl font-bold mb-2">Sedans</h3>
                    <p class="text-gray-600">Perfect for city driving and family use</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-6xl mb-4">🚙</div>
                    <h3 class="text-2xl font-bold mb-2">SUVs</h3>
                    <p class="text-gray-600">For floods, adventure, and big families</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-6xl mb-4">🚐</div>
                    <h3 class="text-2xl font-bold mb-2">Pickup Trucks</h3>
                    <p class="text-gray-600">For business and provincial driving</p>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
import { Link } from '@inertiajs/vue3'
import bannerImage from '@/assets/banner/carbanner.jpeg'
</script>
