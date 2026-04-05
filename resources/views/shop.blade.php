@extends('layouts.app')

@section('title', 'GreenHaven Shop')

@section('content')
    <!-- Shop Header -->
    <section class="bg-earth-100 py-16 border-b border-earth-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-gray-900 mb-4">The Botanical Shop</h1>
            <p class="text-lg text-gray-600 max-w-2xl">Discover our curated collection of premium indoor plants, artisanal planters, and professional gardening tools.</p>
        </div>
    </section>

    <!-- Shop Content -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Sidebar / Filters -->
                <div class="w-full md:w-64 shrink-0">
                    <div class="sticky top-28 space-y-8">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-gray-900 mb-4">Categories</h3>
                            <ul class="space-y-3">
                                <li>
                                    <a href="#" class="flex justify-between items-center text-primary-600 font-medium group">
                                        <span class="group-hover:translate-x-1 transition-transform">Indoor Plants</span>
                                        <span class="bg-primary-50 text-primary-700 text-xs py-0.5 px-2 rounded-full">24</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between items-center text-gray-600 hover:text-primary-600 font-medium group transition-colors">
                                        <span class="group-hover:translate-x-1 transition-transform">Outdoor Plants</span>
                                        <span class="bg-gray-100 text-gray-600 text-xs py-0.5 px-2 rounded-full">18</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between items-center text-gray-600 hover:text-primary-600 font-medium group transition-colors">
                                        <span class="group-hover:translate-x-1 transition-transform">Pots & Planters</span>
                                        <span class="bg-gray-100 text-gray-600 text-xs py-0.5 px-2 rounded-full">32</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between items-center text-gray-600 hover:text-primary-600 font-medium group transition-colors">
                                        <span class="group-hover:translate-x-1 transition-transform">Gardening Tools</span>
                                        <span class="bg-gray-100 text-gray-600 text-xs py-0.5 px-2 rounded-full">15</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex justify-between items-center text-gray-600 hover:text-primary-600 font-medium group transition-colors">
                                        <span class="group-hover:translate-x-1 transition-transform">Soil & Fertilizers</span>
                                        <span class="bg-gray-100 text-gray-600 text-xs py-0.5 px-2 rounded-full">9</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div>
                            <h3 class="font-heading font-bold text-lg text-gray-900 mb-4">Price Range</h3>
                            <div class="space-y-4">
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <span class="text-gray-600">Under Rs. 1,000</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <span class="text-gray-600">Rs. 1,000 - Rs. 3,000</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <span class="text-gray-600">Rs. 3,000 - Rs. 5,000</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                    <span class="text-gray-600">Over Rs. 5,000</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-6">
                        <p class="text-gray-500 text-sm">Showing 1-9 of 24 products</p>
                        <select class="border-gray-200 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500 px-3 py-2">
                            <option>Sort by: Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest Arrivals</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Product Item -->
                        @for($i = 1; $i <= 9; $i++)
                        <div class="group flex flex-col">
                            <div class="bg-gray-50 rounded-2xl overflow-hidden aspect-[4/5] relative mb-4">
                                @php
                                    $images = [
                                        'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?auto=format&fit=crop&q=80&w=400',
                                        'https://images.unsplash.com/photo-1545239351-ef35f43d514b?auto=format&fit=crop&q=80&w=400',
                                        'https://images.unsplash.com/photo-1604762512696-263f35f299f0?auto=format&fit=crop&q=80&w=400',
                                        'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&q=80&w=400',
                                        'https://images.unsplash.com/photo-1509423350716-97f9360b4e09?auto=format&fit=crop&q=80&w=400',
                                        'https://images.unsplash.com/photo-1592150621744-aca64f48394a?auto=format&fit=crop&q=80&w=400'
                                    ];
                                    $names = ['Monstera Deliciosa', 'Fiddle Leaf Fig', 'Snake Plant', 'ZZ Plant', 'Rubber Tree', 'Ceramic Planter'];
                                    $prices = ['2,500', '4,200', '1,500', '2,100', '3,400', '1,800'];
                                    
                                    $idx = ($i - 1) % 6;
                                @endphp
                                <img src="{{ $images[$idx] }}" alt="{{ $names[$idx] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                @if($i == 1 || $i == 4)
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary-700">
                                    Top Rated
                                </div>
                                @endif
                                
                                <div class="absolute top-4 left-4 bg-earth-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-sm" style="{{ $i != 2 ? 'display: none;' : '' }}">
                                    Sale
                                </div>

                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                                    <button class="w-full bg-white/95 backdrop-blur-sm text-gray-900 py-3 rounded-xl font-medium shadow-lg hover:bg-primary-600 hover:text-white transition-colors flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                            <div class="flex flex-col grow">
                                <h4 class="font-heading font-semibold text-gray-900 text-lg hover:text-primary-600 transition-colors">
                                    <a href="#">{{ $names[$idx] }}</a>
                                </h4>
                                <div class="flex justify-between items-end mt-1">
                                    <p class="text-sm text-gray-500">Indoor Collection</p>
                                    <div class="text-right">
                                        @if($i == 2)
                                        <span class="text-xs text-gray-400 line-through mr-1">Rs. 5,000</span>
                                        @endif
                                        <span class="font-bold text-gray-900">Rs. {{ $prices[$idx] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        <nav class="flex items-center gap-2">
                            <button class="w-10 h-10 rounded-full flex items-center justify-center border border-gray-200 text-gray-400 hover:text-primary-600 hover:border-primary-600 transition-colors cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            <button class="w-10 h-10 rounded-full flex items-center justify-center bg-primary-600 text-white font-medium shadow-md">1</button>
                            <button class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-100 text-gray-700 font-medium transition-colors">2</button>
                            <button class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-100 text-gray-700 font-medium transition-colors">3</button>
                            <button class="w-10 h-10 rounded-full flex items-center justify-center border border-gray-200 text-gray-700 hover:text-primary-600 hover:border-primary-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
