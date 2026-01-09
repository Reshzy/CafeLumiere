@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-amber-50 to-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-serif font-bold text-amber-900 mb-6 fade-in">
            Visit Us
        </h1>
        <p class="text-xl text-gray-700 max-w-2xl mx-auto fade-in">
            Find us in the heart of the city, where elegance awaits
        </p>
    </div>
</section>

<!-- Location Information -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Address & Details -->
            <div class="fade-in">
                <h2 class="text-4xl font-serif font-bold text-amber-900 mb-8">
                    Find Our Café
                </h2>
                
                <!-- Address Card -->
                <div class="bg-stone-50 rounded-xl p-8 shadow-lg mb-8">
                    <div class="flex items-start mb-6">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-amber-900 mb-2">Address</h3>
                            <p class="text-gray-700">
                                123 Elegant Street<br>
                                Downtown District<br>
                                City Center, 12345
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start mb-6">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-amber-900 mb-2">Phone</h3>
                            <p class="text-gray-700">(555) 123-4567</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-amber-900 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-semibold text-amber-900 mb-2">Email</h3>
                            <p class="text-gray-700">hello@cafelumiere.com</p>
                        </div>
                    </div>
                </div>

                <!-- Directions Button -->
                <a href="https://maps.google.com" target="_blank" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-full hover:bg-amber-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Get Directions
                </a>
            </div>

            <!-- Map Placeholder -->
            <div class="fade-in">
                <div class="bg-gradient-to-br from-stone-200 to-stone-300 rounded-xl h-full min-h-[500px] flex items-center justify-center shadow-lg relative overflow-hidden">
                    <!-- Map Grid Pattern -->
                    <div class="absolute inset-0 opacity-20">
                        <div class="grid grid-cols-8 grid-rows-8 h-full">
                            @for($i = 0; $i < 64; $i++)
                                <div class="border border-stone-400"></div>
                            @endfor
                        </div>
                    </div>
                    
                    <!-- Map Pin -->
                    <div class="relative z-10 text-center">
                        <svg class="w-24 h-24 text-amber-900 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                        <p class="text-xl font-semibold text-amber-900">Café Lumière</p>
                        <p class="text-gray-600">123 Elegant Street</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Opening Hours -->
<section class="py-20 bg-gradient-to-b from-amber-50 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-serif font-bold text-amber-900 mb-4">
                Opening Hours
            </h2>
            <p class="text-lg text-gray-600">
                We're here to serve you throughout the week
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-xl p-8 md:p-12 fade-in">
            <div class="space-y-4">
                <!-- Weekdays -->
                <div class="flex justify-between items-center py-4 border-b border-stone-200">
                    <span class="text-lg font-semibold text-gray-700">Monday - Friday</span>
                    <span class="text-lg text-amber-900 font-bold">7:00 AM - 8:00 PM</span>
                </div>
                
                <!-- Saturday -->
                <div class="flex justify-between items-center py-4 border-b border-stone-200">
                    <span class="text-lg font-semibold text-gray-700">Saturday</span>
                    <span class="text-lg text-amber-900 font-bold">8:00 AM - 9:00 PM</span>
                </div>
                
                <!-- Sunday -->
                <div class="flex justify-between items-center py-4">
                    <span class="text-lg font-semibold text-gray-700">Sunday</span>
                    <span class="text-lg text-amber-900 font-bold">8:00 AM - 7:00 PM</span>
                </div>
            </div>

            <!-- Special Note -->
            <div class="mt-8 bg-amber-50 rounded-lg p-6 border-l-4 border-amber-900">
                <p class="text-gray-700">
                    <strong class="text-amber-900">Note:</strong> Hours may vary on public holidays. Please call ahead to confirm.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Transportation & Parking -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl font-serif font-bold text-amber-900 mb-4">
                Getting Here
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Public Transport -->
            <div class="transport-card bg-stone-50 rounded-xl p-8 shadow-lg text-center fade-in">
                <div class="w-16 h-16 bg-amber-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Public Transport</h3>
                <p class="text-gray-600">
                    Accessible via Metro Line 3<br>
                    Exit at Downtown Station<br>
                    5-minute walk
                </p>
            </div>

            <!-- Parking -->
            <div class="transport-card bg-stone-50 rounded-xl p-8 shadow-lg text-center fade-in">
                <div class="w-16 h-16 bg-amber-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Parking</h3>
                <p class="text-gray-600">
                    Street parking available<br>
                    Public lot 2 blocks away<br>
                    Validated parking for guests
                </p>
            </div>

            <!-- Accessibility -->
            <div class="transport-card bg-stone-50 rounded-xl p-8 shadow-lg text-center fade-in">
                <div class="w-16 h-16 bg-amber-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Accessibility</h3>
                <p class="text-gray-600">
                    Wheelchair accessible<br>
                    Ground floor entrance<br>
                    Accessible restrooms
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-amber-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">
            We Can't Wait to See You
        </h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Stop by today and experience the Café Lumière difference
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu') }}" class="inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-amber-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                View Menu
            </a>
            <a href="{{ route('contact') }}" class="inline-block bg-amber-800 text-white px-8 py-4 rounded-full hover:bg-amber-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-white">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
