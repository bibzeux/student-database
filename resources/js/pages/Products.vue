<template>
    <MainLayout>
        <!-- Page Header -->
        <div class="bg-blue-600 text-white py-12">
            <div class="max-w-6xl mx-auto px-4">
                <h1 class="text-5xl font-bold mb-3">Our cars and services</h1>
                <p class="text-xl">Find the perfect car for you</p>
            </div>
        </div>

        <!-- Cars Section -->
        <div class="max-w-6xl mx-auto py-16 px-4">
            <h2 class="text-3xl font-bold mb-8">Available Cars</h2>

            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div
                    v-for="car in cars"
                    :key="car.id"
                    class="bg-white rounded-lg shadow-lg overflow-hidden"
                >
                    <div class="h-48 flex items-center justify-center">
                        <img :src="car.image" alt="" class="object-cover h-full w-full"/>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ car.name }}</h3>
                        <p class="text-3xl text-blue-600 font-bold mb-1">{{ car.price }}</p>
                        <p class="text-sm text-gray-500 mb-3">{{ car.note }}</p>
                        <p class="text-gray-600 mb-4">{{ car.description }}</p>
                        <Link
                            href="/contact"
                            class="block w-full bg-blue-600 text-white text-center py-2 rounded font-bold hover:bg-blue-700"
                        >
                            Inquire Now
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Services Section -->
            <h2 class="text-3xl font-bold mb-8">Our Services</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div v-for="service in services" :key="service.id" class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold mb-4">{{ service.icon }} {{ service.title }}</h3>
                    <p class="text-lg text-gray-600">{{ service.description }}</p>
                </div>
            </div>

            <!-- Payment Options -->
            <div class="mt-12 bg-green-50 border-2 border-green-500 rounded-lg p-8">
                <h3 class="text-2xl font-bold mb-4 text-center">💰 Flexible Payment Options</h3>
                <div class="grid md:grid-cols-3 gap-4 text-center">
                    <div v-for="payment in payments" :key="payment.id">
                        <p class="font-bold text-lg mb-2">{{ payment.title }}</p>
                        <p class="text-gray-600">{{ payment.description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
import { Link } from '@inertiajs/vue3'
import toyotaVios from '@/assets/cars/toyota.jpg'
import mitsubishiXpander from '@/assets/cars/mitsubishi.jpeg'
import hondaCity from '@/assets/cars/honda city.jpeg'
import toyotaFortuner from '@/assets/cars/toyota fortuner.jpeg'
import isuzuDmax from '@/assets/cars/isuzu.jpeg'
import suzukiJimny from '@/assets/cars/suzuki.jpeg'


// Cars data
const cars = [
    {
        id: 1,
        name: 'Toyota Vios 2024',
        price: '₱1,199,000',
        note: '*Approx. price, may vary',
        description: 'Most popular sedan in the Philippines! Fuel efficient, low maintenance. Perfect for Metro Manila traffic.',
        image: toyotaVios
    },
    {
        id: 2,
        name: 'Mitsubishi Xpander 2024',
        price: '₱1,255,000',
        note: '*Starting price',
        description: '7-seater! Perfect for big Filipino families. Ground clearance is high, so safe from floods.',
        image: mitsubishiXpander
    },
    {
        id: 3,
        name: 'Honda City 2024',
        price: '₱1,050,000',
        note: '*Base model',
        description: 'Sleek and sporty! Honda quality with great resale value. Economical in gas and reliable.',
        image: hondaCity
    },
    {
        id: 4,
        name: 'Toyota Fortuner 2024',
        price: '₱2,199,000',
        note: '*4x2 variant',
        description: 'Premium SUV! Tall, large, and prestigious. Perfect for provincial trips and family adventures.',
        image: toyotaFortuner
    },
    {
        id: 5,
        name: 'Isuzu D-Max 2024',
        price: '₱1,345,000',
        note: '*Starting price',
        description: 'Solid pickup! Perfect for business, construction, and provincial use. Diesel power!',
        image: isuzuDmax
    },
    {
        id: 6,
        name: 'Suzuki Jimny 2024',
        price: '₱1,369,000',
        note: '*GLX MT',
        description: 'Off-road champion! Cute but brave. Perfect for beach trips and mountain adventures!',
        image: suzukiJimny
    }
]

// Services data
const services = [
    {
        id: 1,
        title: 'Complete Documentation',
        description: 'We will help with all the paperwork - LTO registration, insurance, and more. Hassle-free!',
        icon: '🔧'
    },
    {
        id: 2,
        title: 'In-House Financing',
        description: 'Low down payment options! It can be an installment that fits the budget. Bank and in-house financing available.',
        icon: '💳'
    },
    {
        id: 3,
        title: 'Trade-In Accepted',
        description: 'Got an old car? You can trade-in! Fair appraisal and high prices.',
        icon: '🔄'
    },
    {
        id: 4,
        title: 'Test Drive Available',
        description: 'Free test drive! Try it before you buy. Schedule your test drive today!',
        icon: '🚗'
    }
]

// Payment options data
const payments = [
    { id: 1, title: 'Cash Payment', description: 'There is a special discount for cash buyers!' },
    { id: 2, title: 'Bank Financing', description: 'BDO, BPI, Metrobank, at many more' },
    { id: 3, title: 'In-House Financing', description: 'As low as ₱15,000 monthly!' }
]
</script>
