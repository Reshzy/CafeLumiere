@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-amber-50 to-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-serif font-bold text-amber-900 mb-6 fade-in">
            Our Menu
        </h1>
        <p class="text-xl text-gray-700 max-w-2xl mx-auto fade-in">
            Discover our carefully curated selection of artisanal coffee, fresh pastries, and gourmet cuisine
        </p>
    </div>
</section>

<!-- Menu Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @foreach($menuItems as $category => $items)
            <!-- Category Section -->
            <div class="mb-16 fade-in">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-serif font-bold text-amber-900 mb-3">
                        {{ $category }}
                    </h2>
                    <div class="w-24 h-1 bg-amber-900 mx-auto rounded-full"></div>
                </div>

                <!-- Menu Items Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($items as $item)
                        <div class="menu-item bg-stone-50 rounded-xl p-6 shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-stone-200">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-xl font-semibold text-amber-900 flex-1">
                                    {{ $item['name'] }}
                                </h3>
                                <span class="text-lg font-bold text-amber-800 ml-4">
                                    {{ $item['price'] }}
                                </span>
                            </div>
                            <p class="text-gray-600 leading-relaxed">
                                {{ $item['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-gradient-to-b from-amber-50 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-3xl md:text-4xl font-serif font-bold text-amber-900 mb-4">
            Ready to Experience Café Lumière?
        </h2>
        <p class="text-lg text-gray-700 mb-8">
            Visit us today and let us serve you something extraordinary
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('location') }}" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-full hover:bg-amber-800 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Find Us
            </a>
            <a href="{{ route('contact') }}" class="inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-gray-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-amber-900">
                Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Special Note -->
<section class="py-12 bg-amber-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-lg text-amber-100">
            <strong class="text-white">Note:</strong> Menu items and prices are subject to change. Special dietary requirements? Just ask our friendly staff.
        </p>
    </div>
</section>
@endsection
