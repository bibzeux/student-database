<template>
    <MainLayout>
        <!-- Page Header -->
        <div class="bg-blue-600 text-white py-12">
            <div class="max-w-6xl mx-auto px-4">
                <h1 class="text-5xl font-bold mb-3">Contact Us</h1>
                <p class="text-xl">We are here to answer your questions!</p>
            </div>
        </div>

        <div class="max-w-6xl mx-auto py-16 px-4">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div>
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-3xl font-bold mb-6">Send a message</h2>

                        <!-- Success Message -->
                        <div
                            v-if="$page.props.message"
                            class="bg-green-100 border border-green-400 text-green-800 rounded-lg p-4 mb-6"
                        >
                            ✅ Thank you! We will contact you within 24 hours!
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submitForm">
                            <!-- Name -->
                            <div class="mb-4">
                                <label class="block font-bold mb-2">Name</label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                                    placeholder="Juan dela Cruz"
                                    required
                                />
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label class="block font-bold mb-2">Email Address</label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                                    placeholder="juan@gmail.com"
                                    required
                                />
                            </div>

                            <!-- Phone -->
                            <div class="mb-4">
                                <label class="block font-bold mb-2">Mobile Number</label>
                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                                    placeholder="0917-123-4567"
                                    required
                                />
                                <p class="text-sm text-gray-500 mt-1">To contact you via call/text/Viber</p>
                            </div>

                            <!-- Interested Car -->
                            <div class="mb-4">
                                    <label class="block font-bold mb-2">What car are you interested in?</label>
                                <select
                                    v-model="form.interested_car"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                                >
                                    <option value="">Select the vehicle</option>
                                    <option value="Toyota Vios">Toyota Vios</option>
                                    <option value="Mitsubishi Xpander">Mitsubishi Xpander</option>
                                    <option value="Honda City">Honda City</option>
                                    <option value="Toyota Fortuner">Toyota Fortuner</option>
                                    <option value="Isuzu D-Max">Isuzu D-Max</option>
                                    <option value="Suzuki Jimny">Suzuki Jimny</option>
                                    <option value="Iba pa">More / General Inquiry</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div class="mb-6">
                                <label class="block font-bold mb-2">Message</label>
                                <textarea
                                    v-model="form.message"
                                    rows="5"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                                    placeholder="Ask about pricing, financing options, or schedule a test drive..."
                                    required
                                ></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button
                                type="submit"
                                class="w-full bg-blue-600 text-white py-4 rounded-lg text-xl font-bold hover:bg-blue-700"
                            >
                                📧 Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="space-y-6">
                    <!-- Location -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">📍 Visit Us</h3>
                        <p class="text-lg text-gray-700 mb-2 font-semibold">AutoHub PH Showroom</p>
                        <p class="text-lg text-gray-700 mb-2">123 Alabang (Vtx Station)</p>
                        <p class="text-lg text-gray-700 mb-2">Muntinlupa City, Metro Manila</p>
                        <p class="text-gray-600 mb-4">
                            ✓ Near vtx Station<br>
                            ✓ There is parking space for customers.<br>
                            ✓ Accessible via EDSA at Buendia
                        </p>
                        <a
                            href="https://maps.google.com"
                            target="_blank"
                            class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700"
                        >
                            📍 Open on Google Maps
                        </a>
                    </div>

                    <!-- Phone -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">📞 Call Us</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-gray-600 text-sm">Landline:</p>
                                <a
                                    href="tel:+6281234567"
                                    class="text-2xl text-blue-600 font-bold hover:underline"
                                >
                                    (02) 8123-4567
                                </a>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Mobile/Viber:</p>
                                <a
                                    href="tel:+639171234567"
                                    class="text-2xl text-blue-600 font-bold hover:underline"
                                >
                                    0917-123-4567
                                </a>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Smart:</p>
                                <a
                                    href="tel:+639981234567"
                                    class="text-2xl text-blue-600 font-bold hover:underline"
                                >
                                    0998-123-4567
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Messaging Apps -->
                    <div class="bg-green-600 text-white rounded-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">💬 Message Us</h3>
                        <div class="space-y-3">
                            <a
                                href="viber://contact?number=639171234567"
                                class="flex items-center gap-3 bg-white text-green-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100"
                            >
                                <span class="text-2xl">📱</span>
                                <span>Viber: 0917-123-4567</span>
                            </a>
                            <a
                                href="https://wa.me/639171234567"
                                target="_blank"
                                class="flex items-center gap-3 bg-white text-green-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100"
                            >
                                <span class="text-2xl">💬</span>
                                <span>WhatsApp: 0917-123-4567</span>
                            </a>
                            <a
                                href="https://m.me/autohubph"
                                target="_blank"
                                class="flex items-center gap-3 bg-white text-green-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-100"
                            >
                                <span class="text-2xl">📘</span>
                                <span>Facebook Messenger</span>
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">📧 Email Us</h3>
                        <a
                            href="mailto:info@bibautohubph.com"
                            class="text-xl text-blue-600 hover:underline font-semibold"
                        >
                            info@bibautohubph.com
                        </a>
                        <p class="text-gray-600 mt-2">We respond within 24 hours.</p>
                    </div>

                    <!-- Hours -->
                    <div class="bg-blue-600 text-white rounded-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">🕐 Business Hours</h3>
                        <div class="space-y-2 text-lg">
                            <div class="flex justify-between">
                                <span>Monday-Friday</span>
                                <span class="font-bold">9AM - 7PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday</span>
                                <span class="font-bold">9AM - 6PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Sunday</span>
                                <span class="font-bold">10AM - 5PM</span>
                            </div>
                        </div>
                        <p class="text-sm text-blue-100 mt-4">
                            *Open even on holidays! For emergencies, you can also text/call.
                        </p>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold mb-4">📱 Follow Us on Social Media</h3>
                        <div class="grid grid-cols-3 gap-4">
                            <a href="https://facebook.com" target="_blank" class="text-center p-4 bg-blue-100 rounded-lg hover:bg-blue-200">
                                <div class="text-4xl mb-2">📘</div>
                                <p class="text-sm font-semibold">Facebook</p>
                            </a>
                            <a href="https://instagram.com" target="_blank" class="text-center p-4 bg-pink-100 rounded-lg hover:bg-pink-200">
                                <div class="text-4xl mb-2">📷</div>
                                <p class="text-sm font-semibold">Instagram</p>
                            </a>
                            <a href="https://tiktok.com" target="_blank" class="text-center p-4 bg-gray-100 rounded-lg hover:bg-gray-200">
                                <div class="text-4xl mb-2">🎵</div>
                                <p class="text-sm font-semibold">TikTok</p>
                            </a>
                        </div>
                        <p class="text-gray-600 text-sm mt-4 text-center">
                            Lots of promotions and updates on social media!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/layouts/MainLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'

// Simple form data
const form = ref({
    name: '',
    email: '',
    phone: '',
    interested_car: '',
    message: ''
})

// Submit the form
const submitForm = () => {
    // Send to Laravel
    useForm(form.value).post('/contact', {
        onSuccess: () => {
            // Clear the form
            form.value = {
                name: '',
                email: '',
                phone: '',
                interested_car: '',
                message: ''
            }
        }
    })
}
</script>
