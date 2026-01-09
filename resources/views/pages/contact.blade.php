@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-amber-50 to-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-serif font-bold text-amber-900 mb-6 fade-in">
            Contact Us
        </h1>
        <p class="text-xl text-gray-700 max-w-2xl mx-auto fade-in">
            We'd love to hear from you. Get in touch with us today.
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="fade-in">
                <h2 class="text-3xl font-serif font-bold text-amber-900 mb-6">
                    Send Us a Message
                </h2>
                <p class="text-gray-600 mb-8">
                    Have a question, comment, or special request? Fill out the form below and we'll get back to you as soon as possible.
                </p>

                <form id="contact-form" class="space-y-6">
                    @csrf
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-900 focus:border-transparent transition-all"
                            placeholder="John Doe"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-900 focus:border-transparent transition-all"
                            placeholder="john@example.com"
                        >
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-900 focus:border-transparent transition-all"
                            placeholder="(555) 123-4567"
                        >
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="subject" 
                            name="subject" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-900 focus:border-transparent transition-all"
                        >
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="reservation">Reservation</option>
                            <option value="catering">Catering Services</option>
                            <option value="feedback">Feedback</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                            Message <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="6" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-900 focus:border-transparent transition-all resize-none"
                            placeholder="Tell us what's on your mind..."
                        ></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full bg-amber-900 text-white px-8 py-4 rounded-full hover:bg-amber-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                    >
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="fade-in">
                <h2 class="text-3xl font-serif font-bold text-amber-900 mb-6">
                    Get In Touch
                </h2>
                <p class="text-gray-600 mb-8">
                    Prefer to reach out directly? Here are all the ways you can contact us.
                </p>

                <!-- Contact Cards -->
                <div class="space-y-6">
                    <!-- Address -->
                    <div class="bg-stone-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-amber-900 mb-2">Visit Us</h3>
                                <p class="text-gray-700">
                                    123 Elegant Street<br>
                                    Downtown District<br>
                                    City Center, 12345
                                </p>
                                <a href="{{ route('location') }}" class="text-amber-900 font-semibold hover:text-amber-700 transition-colors inline-flex items-center mt-2">
                                    Get Directions
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="bg-stone-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-amber-900 mb-2">Call Us</h3>
                                <p class="text-gray-700 mb-1">(555) 123-4567</p>
                                <p class="text-sm text-gray-600">Mon-Fri: 7am - 8pm</p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="bg-stone-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-amber-900 mb-2">Email Us</h3>
                                <p class="text-gray-700 mb-1">hello@cafelumiere.com</p>
                                <p class="text-sm text-gray-600">We'll respond within 24 hours</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-stone-50 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-amber-900 mb-3">Follow Us</h3>
                                <div class="flex space-x-3">
                                    <a href="#" class="w-10 h-10 bg-amber-900 rounded-full flex items-center justify-center text-white hover:bg-amber-800 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-amber-900 rounded-full flex items-center justify-center text-white hover:bg-amber-800 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </a>
                                    <a href="#" class="w-10 h-10 bg-amber-900 rounded-full flex items-center justify-center text-white hover:bg-amber-800 transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-gradient-to-b from-amber-50 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-serif font-bold text-amber-900 mb-4">
                Frequently Asked Questions
            </h2>
            <p class="text-lg text-gray-600">
                Quick answers to common questions
            </p>
        </div>

        <div class="space-y-6 fade-in">
            <!-- FAQ Item 1 -->
            <div class="bg-white rounded-xl p-6 shadow-md">
                <h3 class="text-xl font-semibold text-amber-900 mb-3">
                    Do you take reservations?
                </h3>
                <p class="text-gray-700">
                    We operate on a first-come, first-served basis for regular seating. However, we do accept reservations for private events and large groups. Please contact us directly to arrange.
                </p>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white rounded-xl p-6 shadow-md">
                <h3 class="text-xl font-semibold text-amber-900 mb-3">
                    Do you offer catering services?
                </h3>
                <p class="text-gray-700">
                    Yes! We offer catering for events, meetings, and special occasions. Our catering menu includes coffee service, pastries, and lunch options. Please contact us for more details and pricing.
                </p>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white rounded-xl p-6 shadow-md">
                <h3 class="text-xl font-semibold text-amber-900 mb-3">
                    Do you accommodate dietary restrictions?
                </h3>
                <p class="text-gray-700">
                    Absolutely! We offer vegetarian, vegan, and gluten-free options. Please inform our staff of any dietary requirements, and we'll be happy to accommodate you.
                </p>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white rounded-xl p-6 shadow-md">
                <h3 class="text-xl font-semibold text-amber-900 mb-3">
                    Is WiFi available?
                </h3>
                <p class="text-gray-700">
                    Yes, we offer complimentary high-speed WiFi to all our guests. Perfect for remote work or catching up on emails while enjoying your coffee.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-amber-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">
            Ready to Visit?
        </h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            We're always happy to welcome new guests. Stop by today or reach out with any questions.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('location') }}" class="inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-amber-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Find Our Location
            </a>
            <a href="{{ route('menu') }}" class="inline-block bg-amber-800 text-white px-8 py-4 rounded-full hover:bg-amber-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-white">
                View Menu
            </a>
        </div>
    </div>
</section>
@endsection
