<nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-2xl font-serif font-bold text-amber-900 hover:text-amber-800 transition-colors">
                Café Lumière
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="nav-link text-gray-700 hover:text-amber-900 transition-colors font-medium {{ request()->routeIs('home') ? 'text-amber-900' : '' }}">
                    Home
                </a>
                <a href="{{ route('menu') }}" class="nav-link text-gray-700 hover:text-amber-900 transition-colors font-medium {{ request()->routeIs('menu') ? 'text-amber-900' : '' }}">
                    Menu
                </a>
                <a href="{{ route('about') }}" class="nav-link text-gray-700 hover:text-amber-900 transition-colors font-medium {{ request()->routeIs('about') ? 'text-amber-900' : '' }}">
                    About Us
                </a>
                <a href="{{ route('location') }}" class="nav-link text-gray-700 hover:text-amber-900 transition-colors font-medium {{ request()->routeIs('location') ? 'text-amber-900' : '' }}">
                    Location
                </a>
                <a href="{{ route('contact') }}" class="nav-link text-gray-700 hover:text-amber-900 transition-colors font-medium {{ request()->routeIs('contact') ? 'text-amber-900' : '' }}">
                    Contact
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-700 hover:text-amber-900 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-gray-700 hover:text-amber-900 transition-colors font-medium py-2 {{ request()->routeIs('home') ? 'text-amber-900' : '' }}">
                Home
            </a>
            <a href="{{ route('menu') }}" class="block text-gray-700 hover:text-amber-900 transition-colors font-medium py-2 {{ request()->routeIs('menu') ? 'text-amber-900' : '' }}">
                Menu
            </a>
            <a href="{{ route('about') }}" class="block text-gray-700 hover:text-amber-900 transition-colors font-medium py-2 {{ request()->routeIs('about') ? 'text-amber-900' : '' }}">
                About Us
            </a>
            <a href="{{ route('location') }}" class="block text-gray-700 hover:text-amber-900 transition-colors font-medium py-2 {{ request()->routeIs('location') ? 'text-amber-900' : '' }}">
                Location
            </a>
            <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-amber-900 transition-colors font-medium py-2 {{ request()->routeIs('contact') ? 'text-amber-900' : '' }}">
                Contact
            </a>
        </div>
    </div>
</nav>
