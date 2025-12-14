<template>
    <MainLayout>
        <!-- Page Header -->
        <div class="bg-blue-600 text-white py-12">
            <div class="max-w-6xl mx-auto px-4">
                <h1 class="text-5xl font-bold mb-3">About AutoHub PH</h1>
                <p class="text-xl">Your trusted car dealer from 2020</p>
            </div>
        </div>

        <!-- Our Story -->
        <div class="max-w-6xl mx-auto py-16 px-4">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">Our Story</h2>
                <div class="text-lg text-gray-700 space-y-4">
                    <p>
                        AutoHub PH started in 2010 with a simple dream: to help Filipinos get quality cars at an honest price.
                        Starting from a small showroom in Muntinlupa, we have grown to become one of the most trusted car dealerships in Metro Manila.
                    </p>
                    <p>
                        We believe that buying a car should be fun and stress-free.
                        That's why we have transparent pricing, no hidden charges, and a friendly approach.
                        We don't just sell cars - we treat our customers like family.
                    </p>
                    <p>
                        For over 14 years, we have helped thousands of Filipino families get their dream car.
                        Thank you for your trust and support through the years!
                    </p>
                </div>
            </div>

            <!-- Our Values -->
            <h2 class="text-3xl font-bold mb-8 text-center">Our Core Values</h2>
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-6xl mb-4">🎯</div>
                    <h3 class="text-2xl font-bold mb-3">Loyalty</h3>
                    <p class="text-gray-600">Transparent pricing, no hidden fees. We do what we say.</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-6xl mb-4">⭐</div>
                    <h3 class="text-2xl font-bold mb-3">Quality</h3>
                    <p class="text-gray-600">All vehicles undergo strict inspections to ensure quality.</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="text-6xl mb-4">❤️</div>
                    <h3 class="text-2xl font-bold mb-3">Caring</h3>
                    <p class="text-gray-600">Your satisfaction is our priority. We treat you like family.</p>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-12 text-center text-white">
                <h2 class="text-4xl font-bold mb-4">Are you ready to get your dream car?</h2>
                <p class="text-xl mb-8">Visit us in Muntinlupa or call us today!</p>
                <div class="flex justify-center gap-4 flex-wrap">
                    <Link
                        href="/contact"
                        class="bg-white text-blue-600 px-8 py-4 rounded-lg text-xl font-bold inline-block hover:bg-gray-100"
                    >
                        Contact Us
                    </Link>
                    <a
                        href="tel:+639171234567"
                        class="bg-green-600 text-white px-8 py-4 rounded-lg text-xl font-bold inline-block hover:bg-green-700"
                    >
                        📱 Call/Viber: 0917-123-4567
                    </a>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue'
import { Link } from '@inertiajs/vue3'
</script>
