@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative py-20 bg-gradient-to-br from-amber-50 to-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-serif font-bold text-amber-900 mb-6 fade-in">
            About Us
        </h1>
        <p class="text-xl text-gray-700 max-w-2xl mx-auto fade-in">
            A story of passion, craftsmanship, and the pursuit of perfection
        </p>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
            <div class="fade-in">
                <div class="bg-gradient-to-br from-amber-200 to-amber-400 rounded-2xl h-96 flex items-center justify-center shadow-2xl">
                    <svg class="w-48 h-48 text-amber-900 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
            <div class="fade-in">
                <h2 class="text-4xl md:text-5xl font-serif font-bold text-amber-900 mb-6">
                    Our Story
                </h2>
                <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                    Café Lumière was born from a dream to create more than just a coffee shop—a sanctuary where elegance, flavor, and community converge. Founded in the heart of the city, we set out to redefine the café experience.
                </p>
                <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                    Inspired by the grand cafés of Europe and the artisanal coffee culture of the modern age, we've crafted a space that honors tradition while embracing innovation. Every detail, from our hand-selected beans to our meticulously prepared pastries, reflects our commitment to excellence.
                </p>
                <p class="text-lg text-gray-700 leading-relaxed">
                    Today, Café Lumière stands as a beacon of quality and refinement, welcoming guests who appreciate the finer things in life.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Mission Section -->
<section class="py-20 bg-gradient-to-b from-amber-50 to-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-serif font-bold text-amber-900 mb-8">
            Our Mission
        </h2>
        <p class="text-xl text-gray-700 leading-relaxed mb-12">
            To provide an exceptional experience where every cup of coffee is a work of art, every pastry a moment of indulgence, and every visit a cherished memory. We believe in sourcing responsibly, crafting deliberately, and serving graciously.
        </p>
        
        <!-- Values Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            <div class="value-card bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Quality First</h3>
                <p class="text-gray-600">
                    We source only the finest ingredients and craft each item with meticulous attention to detail.
                </p>
            </div>

            <div class="value-card bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Sustainability</h3>
                <p class="text-gray-600">
                    We're committed to ethical sourcing and environmental responsibility in everything we do.
                </p>
            </div>

            <div class="value-card bg-white p-8 rounded-xl shadow-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-amber-900 mb-3">Community</h3>
                <p class="text-gray-600">
                    We're more than a café—we're a gathering place for connection, conversation, and culture.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Team Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-amber-900 mb-4">
                Meet Our Team
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                The passionate individuals behind your perfect cup
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Team Member 1 -->
            <div class="team-member text-center fade-in">
                <div class="w-48 h-48 bg-gradient-to-br from-amber-300 to-amber-500 rounded-full mx-auto mb-6 flex items-center justify-center shadow-lg">
                    <svg class="w-24 h-24 text-amber-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">Sophie Laurent</h3>
                <p class="text-amber-800 font-semibold mb-3">Master Barista & Founder</p>
                <p class="text-gray-600">
                    With over 15 years of experience, Sophie brings European excellence to every brew.
                </p>
            </div>

            <!-- Team Member 2 -->
            <div class="team-member text-center fade-in">
                <div class="w-48 h-48 bg-gradient-to-br from-rose-300 to-rose-500 rounded-full mx-auto mb-6 flex items-center justify-center shadow-lg">
                    <svg class="w-24 h-24 text-rose-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">Marcus Chen</h3>
                <p class="text-amber-800 font-semibold mb-3">Head Pastry Chef</p>
                <p class="text-gray-600">
                    Trained in Paris, Marcus creates pastries that are as beautiful as they are delicious.
                </p>
            </div>

            <!-- Team Member 3 -->
            <div class="team-member text-center fade-in">
                <div class="w-48 h-48 bg-gradient-to-br from-emerald-300 to-emerald-500 rounded-full mx-auto mb-6 flex items-center justify-center shadow-lg">
                    <svg class="w-24 h-24 text-emerald-900 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-serif font-bold text-amber-900 mb-2">Isabella Rodriguez</h3>
                <p class="text-amber-800 font-semibold mb-3">Guest Experience Manager</p>
                <p class="text-gray-600">
                    Isabella ensures every visit is memorable with her warm hospitality and attention to detail.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-amber-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center fade-in">
        <h2 class="text-4xl md:text-5xl font-serif font-bold mb-6">
            Join Our Story
        </h2>
        <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">
            Become part of the Café Lumière family. We'd love to serve you.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu') }}" class="inline-block bg-white text-amber-900 px-8 py-4 rounded-full hover:bg-amber-50 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                View Our Menu
            </a>
            <a href="{{ route('location') }}" class="inline-block bg-amber-800 text-white px-8 py-4 rounded-full hover:bg-amber-700 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-2 border-white">
                Visit Us
            </a>
        </div>
    </div>
</section>
@endsection
