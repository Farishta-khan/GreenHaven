@extends('layouts.app')

@section('title', 'Expert Landscaping & Gardening')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-primary-950 flex border-b-8 border-primary-500 overflow-hidden min-h-[90vh] md:min-h-[80vh]">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-20">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="leaf-pattern" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M30 0C30 16.568 16.568 30 0 30C16.568 30 30 43.432 30 60C30 43.432 43.432 30 60 30C43.432 30 30 16.568 30 0Z" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#leaf-pattern)" class="text-primary-700"/>
            </svg>
        </div>
        
        <!-- Animated Gradient Orbs -->
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-[600px] h-[600px] bg-primary-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/4 w-[500px] h-[500px] bg-earth-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex items-center pt-24 pb-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-800/50 border border-primary-700/50 backdrop-blur-sm">
                        <span class="flex h-2 w-2 rounded-full bg-primary-400"></span>
                        <span class="text-primary-100 text-sm font-medium tracking-wide uppercase">Pakistan's Premium Landscapers</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-heading font-bold text-white leading-tight">
                        Bring <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-primary-200">Nature</span> <br/> Closer to Home
                    </h1>
                    
                    <p class="text-lg md:text-xl text-primary-100/80 max-w-lg leading-relaxed font-light">
                        Expert landscaping, garden maintenance, and premium plants for your residential or commercial space. We create outdoor magic.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="{{ url('/services') }}" class="inline-flex justify-center items-center px-8 py-4 text-primary-950 bg-primary-400 hover:bg-primary-300 rounded-full font-semibold text-lg transition-transform hover:-translate-y-1 shadow-[0_0_20px_rgba(74,222,128,0.3)] hover:shadow-[0_0_25px_rgba(74,222,128,0.5)]">
                            Explore Services
                        </a>
                        <a href="{{ url('/shop') }}" class="inline-flex justify-center items-center px-8 py-4 text-white border-2 border-primary-700 hover:bg-primary-800 rounded-full font-semibold text-lg transition-all hover:border-primary-600 group">
                            Visit Shop 
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
                
                <!-- Hero Imagery block -->
                <div class="relative hidden lg:block h-full min-h-[500px]">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/20 to-earth-500/20 rounded-3xl backdrop-blur-sm border border-white/10 p-4 transform rotate-3 transition-transform hover:rotate-0 duration-500 ease-out">
                        <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Beautiful Garden Landscape" class="w-full h-full object-cover rounded-2xl shadow-2xl" />
                    </div>
                    
                    <!-- Floating badge -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-4 animate-bounce shrink-0" style="animation-duration: 3s">
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 leading-none">100%</p>
                            <p class="text-sm text-gray-500">Eco-Friendly</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Factor Section bg-white -->
    <section class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 divide-x divide-gray-100">
                <div class="text-center px-4">
                    <div class="mx-auto w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center mb-4 text-primary-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-900">Always on Time</h3>
                    <p class="text-sm text-gray-500 mt-1">Reliable scheduling</p>
                </div>
                <div class="text-center px-4">
                    <div class="mx-auto w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center mb-4 text-primary-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-900">Expert Team</h3>
                    <p class="text-sm text-gray-500 mt-1">Trained professionals</p>
                </div>
                <div class="text-center px-4">
                    <div class="mx-auto w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center mb-4 text-primary-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-900">Premium Quality</h3>
                    <p class="text-sm text-gray-500 mt-1">Best plants & supplies</p>
                </div>
                <div class="text-center px-4">
                    <div class="mx-auto w-12 h-12 bg-primary-50 rounded-xl flex items-center justify-center mb-4 text-primary-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-heading font-semibold text-gray-900">Eco-Conscious</h3>
                    <p class="text-sm text-gray-500 mt-1">Sustainable practices</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Highlight -->
    <section class="py-24 bg-earth-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase text-sm">What We Do</span>
                <h2 class="mt-3 text-4xl font-heading font-bold text-gray-900">Our Expertise</h2>
                <div class="mt-4 w-24 h-1 bg-primary-500 mx-auto rounded-full"></div>
                <p class="mt-6 text-gray-600 text-lg">We offer comprehensive garden and landscape services tailored to your space, climate, and personal style.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?auto=format&fit=crop&q=80&w=600" alt="Landscape Design" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                            <h3 class="text-2xl font-heading font-bold text-white">Landscape Design</h3>
                        </div>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-600 mb-6 line-clamp-3">Custom 3D designs turning your front or back yard into a spectacular, functional outdoor living space perfect for entertaining.</p>
                        <a href="{{ url('/services#landscaping') }}" class="inline-flex items-center font-semibold text-primary-600 group-hover:text-primary-700">
                            Read more <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1416879598555-5205ea8bb9c4?auto=format&fit=crop&q=80&w=600" alt="Garden Maintenance" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                            <h3 class="text-2xl font-heading font-bold text-white">Garden Maintenance</h3>
                        </div>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-600 mb-6 line-clamp-3">Regular upkeep, lawn mowing, pruning, and health checks to keep your garden vibrant and lush all year round.</p>
                        <a href="{{ url('/services#maintenance') }}" class="inline-flex items-center font-semibold text-primary-600 group-hover:text-primary-700">
                            Read more <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&q=80&w=600" alt="Indoor Plants" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-6">
                            <h3 class="text-2xl font-heading font-bold text-white">Indoor Setup</h3>
                        </div>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-600 mb-6 line-clamp-3">Purify your indoor air and elevate aesthetics with our curated selection of indoor plants for homes, cafes, and offices.</p>
                        <a href="{{ url('/services#indoor') }}" class="inline-flex items-center font-semibold text-primary-600 group-hover:text-primary-700">
                            Read more <svg class="w-4 h-4 ml-1 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Teaser Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-2xl">
                    <span class="text-primary-600 font-semibold tracking-wider uppercase text-sm">GreenHaven Shop</span>
                    <h2 class="mt-3 text-4xl font-heading font-bold text-gray-900">Featured Additions</h2>
                    <p class="mt-4 text-gray-600 text-lg">Bring piece of nature inside. Browse our best-selling exotic plants, tools, and planters.</p>
                </div>
                <a href="{{ url('/shop') }}" class="hidden md:inline-flex items-center px-6 py-3 bg-gray-900 text-white rounded-full hover:bg-primary-600 transition-colors">
                    View Entire Shop
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Product 1 -->
                <div class="group">
                    <div class="bg-gray-50 rounded-2xl overflow-hidden aspect-[4/5] relative mb-4">
                        <img src="https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?auto=format&fit=crop&q=80&w=400" alt="Monstera Deliciosa" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary-700">
                            Best Seller
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <button class="w-full bg-white/95 backdrop-blur-sm text-gray-900 py-3 rounded-xl font-medium shadow-lg hover:bg-primary-600 hover:text-white transition-colors">
                                Quick Add
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-heading font-semibold text-gray-900 text-lg">Monstera Deliciosa</h4>
                            <p class="text-sm text-gray-500">Indoor Plant</p>
                        </div>
                        <span class="font-bold text-gray-900">Rs. 2,500</span>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="group">
                    <div class="bg-gray-50 rounded-2xl overflow-hidden aspect-[4/5] relative mb-4">
                        <img src="https://images.unsplash.com/photo-1545239351-ef35f43d514b?auto=format&fit=crop&q=80&w=400" alt="Fiddle Leaf Fig" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <button class="w-full bg-white/95 backdrop-blur-sm text-gray-900 py-3 rounded-xl font-medium shadow-lg hover:bg-primary-600 hover:text-white transition-colors">
                                Quick Add
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-heading font-semibold text-gray-900 text-lg">Fiddle Leaf Fig</h4>
                            <p class="text-sm text-gray-500">Indoor Plant</p>
                        </div>
                        <span class="font-bold text-gray-900">Rs. 4,200</span>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="group">
                    <div class="bg-gray-50 rounded-2xl overflow-hidden aspect-[4/5] relative mb-4">
                        <img src="https://images.unsplash.com/photo-1592150621744-aca64f48394a?auto=format&fit=crop&q=80&w=400" alt="Ceramic Planter Set" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <button class="w-full bg-white/95 backdrop-blur-sm text-gray-900 py-3 rounded-xl font-medium shadow-lg hover:bg-primary-600 hover:text-white transition-colors">
                                Quick Add
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-heading font-semibold text-gray-900 text-lg">Ceramic Planter Set</h4>
                            <p class="text-sm text-gray-500">Accessories</p>
                        </div>
                        <span class="font-bold text-gray-900">Rs. 1,800</span>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="group">
                    <div class="bg-gray-50 rounded-2xl overflow-hidden aspect-[4/5] relative mb-4">
                        <img src="https://images.unsplash.com/photo-1545648589-32a2fcdb419b?auto=format&fit=crop&q=80&w=400" alt="Snake Plant" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <button class="w-full bg-white/95 backdrop-blur-sm text-gray-900 py-3 rounded-xl font-medium shadow-lg hover:bg-primary-600 hover:text-white transition-colors">
                                Quick Add
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-heading font-semibold text-gray-900 text-lg">Snake Plant</h4>
                            <p class="text-sm text-gray-500">Air Purifier</p>
                        </div>
                        <span class="font-bold text-gray-900">Rs. 1,500</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="{{ url('/shop') }}" class="inline-flex items-center px-6 py-3 bg-gray-900 text-white rounded-full hover:bg-primary-600 transition-colors">
                    View Entire Shop
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials / CTA -->
    <section class="py-24 bg-primary-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="leaf-pattern-2" width="60" height="60" patternUnits="userSpaceOnUse">
                        <path d="M30 0C30 16.568 16.568 30 0 30C16.568 30 30 43.432 30 60C30 43.432 43.432 30 60 30C43.432 30 30 16.568 30 0Z" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#leaf-pattern-2)" class="text-white"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="max-w-3xl mx-auto">
                <svg class="w-12 h-12 text-primary-400 mx-auto mb-6 opacity-80" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                </svg>
                <h3 class="text-2xl md:text-4xl font-heading font-medium text-white leading-relaxed mb-8">
                    "GreenHaven completely transformed our barren backyard into a thriving, lush paradise. Their attention to detail and plant selection was impeccable."
                </h3>
                <div class="flex items-center justify-center gap-4">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Aisha K." class="w-14 h-14 rounded-full border-2 border-primary-500">
                    <div class="text-left">
                        <p class="font-bold text-white">Aisha K.</p>
                        <p class="text-primary-300 text-sm">Homeowner, DHA</p>
                    </div>
                </div>
            </div>

            <div class="mt-20 flex flex-col items-center">
                <h2 class="text-3xl font-heading font-bold text-white mb-6">Ready to bring your space to life?</h2>
                <a href="{{ url('/contact') }}" class="inline-flex items-center px-8 py-4 bg-white text-primary-900 rounded-full font-bold text-lg hover:bg-primary-50 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Get a Free Consultation
                </a>
            </div>
        </div>
    </section>

@endsection
