@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center bg-gradient-to-br from-amber-50 to-stone-100">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzAwMCIgc3Ryb2tlLW9wYWNpdHk9IjAuMDMiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')] opacity-40"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="hero-title text-5xl md:text-7xl font-serif font-bold text-amber-900 mb-6">
            Café Lumière
        </h1>
        <p class="hero-subtitle text-xl md:text-2xl text-gray-700 mb-8 font-light">
            Where elegance meets flavor
        </p>
        <p class="hero-description text-lg text-gray-600 mb-12 max-w-2xl mx-auto">
            Experience the finest artisanal coffee and European-inspired pastries in an atmosphere of refined sophistication
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu') }}" class="cta-button inline-block bg-amber-900 text-white px-8 py-4 rounded-full hover:bg-amber-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                View Our Menu
            </a>
            <a href="{{ route('location') }}" class="cta-button-secondary inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-gray-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-amber-900">
                Visit Us
            </a>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-amber-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Featured Items Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-amber-900 mb-4">
                Featured Selections
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Handcrafted with passion, served with elegance
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Featured Item 1 -->
            <div class="featured-card group bg-stone-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="h-64 bg-gradient-to-br from-amber-200 to-amber-300 flex items-center justify-center">
                    <svg class="w-24 h-24 text-amber-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">Artisan Coffee</h3>
                    <p class="text-gray-600 mb-4">
                        Sourced from the finest coffee regions, expertly roasted and brewed to perfection
                    </p>
                    <a href="{{ route('menu') }}" class="text-amber-900 font-semibold hover:text-amber-700 transition-colors inline-flex items-center">
                        Explore Coffee Menu
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Featured Item 2 -->
            <div class="featured-card group bg-stone-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="h-64 bg-gradient-to-br from-rose-200 to-rose-300 flex items-center justify-center">
                    <svg class="w-24 h-24 text-rose-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">Fresh Pastries</h3>
                    <p class="text-gray-600 mb-4">
                        European-inspired pastries baked fresh daily with premium ingredients
                    </p>
                    <a href="{{ route('menu') }}" class="text-amber-900 font-semibold hover:text-amber-700 transition-colors inline-flex items-center">
                        View Pastries
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Featured Item 3 -->
            <div class="featured-card group bg-stone-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="h-64 bg-gradient-to-br from-emerald-200 to-emerald-300 flex items-center justify-center">
                    <svg class="w-24 h-24 text-emerald-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">All-Day Dining</h3>
                    <p class="text-gray-600 mb-4">
                        From breakfast delights to gourmet lunch options, savor every moment
                    </p>
                    <a href="{{ route('menu') }}" class="text-amber-900 font-semibold hover:text-amber-700 transition-colors inline-flex items-center">
                        Full Menu
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Preview Section -->
<section class="py-20 bg-gradient-to-b from-amber-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="fade-in">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-amber-900 mb-6">
                    Our Story
                </h2>
                <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                    At Café Lumière, we believe that exceptional coffee and pastries are more than just refreshments—they're experiences to be savored. Our journey began with a simple vision: to create a space where elegance and flavor unite.
                </p>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                    Every cup is crafted with precision, every pastry baked with care, and every guest welcomed with warmth.
                </p>
                <a href="{{ route('about') }}" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-full hover:bg-amber-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Learn More About Us
                </a>
            </div>
            <div class="fade-in">
                <div class="bg-gradient-to-br from-amber-200 to-amber-400 rounded-2xl h-96 flex items-center justify-center shadow-2xl">
                    <svg class="w-48 h-48 text-amber-900 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-amber-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">
            Visit Us Today
        </h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Experience the perfect blend of elegance and flavor. We're open daily and ready to serve you.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('location') }}" class="inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-amber-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Find Our Location
            </a>
            <a href="{{ route('contact') }}" class="inline-block bg-amber-800 text-white px-8 py-4 rounded-full hover:bg-amber-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-white">
                Get in Touch
            </a>
        </div>
    </div>
</section>
@endsection
