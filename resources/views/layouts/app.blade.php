<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenHaven | @yield('title', 'Landscaping & Gardening')</title>

    <meta name="description" content="Premium gardening and landscaping services in Pakistan. We transform spaces for homeowners, offices, and communities.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-800 bg-earth-100/30 selection:bg-primary-500 selection:text-white flex flex-col min-h-screen">
    
    <!-- Navigation Bar -->
    <nav class="fixed w-full z-50 glass transition-all duration-300 h-20 items-center flex" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="flex justify-between items-center h-full">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 font-heading font-bold text-2xl text-primary-800">
                        <svg class="w-8 h-8 text-primary-500" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 3c-2.3 0-5 1.5-7.5 4.5C7.5 4.5 4.8 3 2.5 3 2.2 3 2 3.2 2 3.5v11c0 4.1 3.4 7.5 7.5 7.5h1c4.1 0 7.5-3.4 7.5-7.5V3.5c0-.3-.2-.5-.5-.5zm-8 17c-3 0-5.5-2.5-5.5-5.5V5.2c1.8.8 4.2 2.6 6.5 5.8 2.3-3.2 4.7-5 6.5-5.8v9.3c0 3-2.5 5.5-5.5 5.5h-2z" />
                        </svg>
                        GreenHaven
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex flex-1 justify-center items-center space-x-8">
                    <a href="{{ url('/') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">Home</a>
                    <a href="{{ url('/about') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">About</a>
                    <a href="{{ url('/services') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">Services</a>
                    <a href="{{ url('/shop') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">Shop</a>
                    <a href="{{ url('/gallery') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">Gallery</a>
                </div>

                <!-- Contact/CTA Desktop -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ url('/contact') }}" class="font-medium text-gray-600 hover:text-primary-600 transition-colors">Contact</a>
                    <a href="{{ url('/services#book') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 rounded-full font-medium transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Book Now
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button type="button" id="mobile-menu-button" class="text-gray-600 hover:text-primary-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div class="md:hidden absolute top-20 left-0 w-full bg-white shadow-xl hidden flex-col border-t border-gray-100" id="mobile-menu">
            <a href="{{ url('/') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600">Home</a>
            <a href="{{ url('/about') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 border-t border-gray-50">About</a>
            <a href="{{ url('/services') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 border-t border-gray-50">Services</a>
            <a href="{{ url('/shop') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 border-t border-gray-50">Shop</a>
            <a href="{{ url('/gallery') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 border-t border-gray-50">Gallery</a>
            <a href="{{ url('/contact') }}" class="block px-6 py-4 text-base font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 border-t border-gray-50">Contact</a>
            <div class="px-6 py-5 border-t border-gray-50">
                <a href="{{ url('/services#book') }}" class="block text-center bg-primary-600 text-white px-4 py-3 rounded-xl font-medium shadow-md">
                    Book Now
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary-950 text-primary-50 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand Info -->
                <div class="space-y-4">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 font-heading font-bold text-2xl text-white">
                        <svg class="w-7 h-7 text-primary-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 3c-2.3 0-5 1.5-7.5 4.5C7.5 4.5 4.8 3 2.5 3 2.2 3 2 3.2 2 3.5v11c0 4.1 3.4 7.5 7.5 7.5h1c4.1 0 7.5-3.4 7.5-7.5V3.5c0-.3-.2-.5-.5-.5zm-8 17c-3 0-5.5-2.5-5.5-5.5V5.2c1.8.8 4.2 2.6 6.5 5.8 2.3-3.2 4.7-5 6.5-5.8v9.3c0 3-2.5 5.5-5.5 5.5h-2z" />
                        </svg>
                        GreenHaven
                    </a>
                    <p class="text-primary-200/80 leading-relaxed text-sm">
                        Creating exceptional outdoor experiences. Whether it's a cozy home garden or a sprawling commercial landscape, we bring nature closer to you.
                    </p>
                    <div class="flex space-x-4 pt-2">
                        <!-- Social Icons -->
                        <a href="#" class="w-8 h-8 rounded-full bg-primary-800 flex items-center justify-center hover:bg-primary-600 transition-colors text-white">
                            <!-- FB Icon -->
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-primary-800 flex items-center justify-center hover:bg-primary-600 transition-colors text-white">
                            <!-- Insta Icon -->
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-heading font-semibold mb-6 text-white">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/about') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Our Story</a></li>
                        <li><a href="{{ url('/services') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Services</a></li>
                        <li><a href="{{ url('/shop') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Shop Products</a></li>
                        <li><a href="{{ url('/gallery') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Project Gallery</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-heading font-semibold mb-6 text-white">Our Services</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/services#landscaping') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Landscape Design</a></li>
                        <li><a href="{{ url('/services#maintenance') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Garden Maintenance</a></li>
                        <li><a href="{{ url('/services#indoor') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Indoor Plants Setup</a></li>
                        <li><a href="{{ url('/services#irrigation') }}" class="text-primary-200/80 hover:text-white transition-colors text-sm">Irrigation Systems</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-heading font-semibold mb-6 text-white">Get in Touch</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-primary-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="text-primary-200/80 text-sm">123 Green Avenue, Johar Town, Lahore, Pakistan</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span class="text-primary-200/80 text-sm">+92 300 1234567</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="text-primary-200/80 text-sm">hello@greenhaven.pk</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-primary-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-primary-200/60 text-sm">
                    &copy; {{ date('Y') }} GreenHaven. All rights reserved.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="text-primary-200/60 hover:text-white text-sm transition-colors">Privacy Policy</a>
                    <a href="#" class="text-primary-200/60 hover:text-white text-sm transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                menu.classList.toggle('flex');
            });

            // Make navbar solid on scroll
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if(window.scrollY > 20) {
                    navbar.classList.add('shadow-md');
                } else {
                    navbar.classList.remove('shadow-md');
                }
            });
        });
    </script>
</body>
</html>
