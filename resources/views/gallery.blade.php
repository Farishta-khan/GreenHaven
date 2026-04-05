@extends('layouts.app')

@section('title', 'Project Gallery')

@section('content')
    <!-- Gallery Header -->
    <section class="bg-gray-900 py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Landscape Background" class="w-full h-full object-cover">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-4">Our Masterpieces</h1>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">Explore our portfolio of completed landscape designs, residential gardens, and commercial outdoor spaces.</p>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button class="px-6 py-2 rounded-full bg-primary-600 text-white font-medium shadow-md">All Projects</button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium transition-colors">Residential</button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium transition-colors">Commercial</button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium transition-colors">Indoor</button>
                <button class="px-6 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium transition-colors">Maintenance</button>
            </div>

            <!-- Masonry-style Grid -->
            <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
                @php
                    $projects = [
                        ['img' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80', 'title' => 'DHA Modern Villa', 'cat' => 'Residential Design'],
                        ['img' => 'https://images.unsplash.com/photo-1558904541-efa843a96f09?auto=format&fit=crop&w=600&q=80', 'title' => 'Gulberg Corporate HQ', 'cat' => 'Commercial Landscape'],
                        ['img' => 'https://images.unsplash.com/photo-1416879598555-5205ea8bb9c4?auto=format&fit=crop&w=600&h=800&q=80', 'title' => 'Bahria Town Estate', 'cat' => 'Full Maintenance'],
                        ['img' => 'https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?auto=format&fit=crop&w=600&h=400&q=80', 'title' => 'Johar Town Residence', 'cat' => 'Backyard Remodel'],
                        ['img' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=600&h=700&q=80', 'title' => 'Cafe Zouk Setup', 'cat' => 'Indoor Plants'],
                        ['img' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?auto=format&fit=crop&w=600&q=80', 'title' => 'Model Town Park', 'cat' => 'Public Landscape'],
                    ];
                @endphp

                @foreach($projects as $p)
                <div class="relative group rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 break-inside-avoid">
                    <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                        <span class="text-primary-400 font-semibold text-sm mb-1 uppercase tracking-wider">{{ $p['cat'] }}</span>
                        <h3 class="text-white font-heading font-bold text-2xl">{{ $p['title'] }}</h3>
                        <div class="mt-4 translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <button class="w-10 h-10 rounded-full bg-white/20 hover:bg-primary-500 backdrop-blur-sm flex items-center justify-center text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-16 text-center">
                <button class="px-8 py-3 rounded-full border-2 border-primary-600 text-primary-600 font-bold hover:bg-primary-600 hover:text-white transition-colors">
                    Load More Projects
                </button>
            </div>
        </div>
    </section>
@endsection
