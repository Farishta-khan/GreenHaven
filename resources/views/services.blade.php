@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
    <!-- Page Header -->
    <section class="bg-primary-900 py-20 relative overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-4">Services & Booking</h1>
            <p class="text-lg text-primary-200 max-w-2xl mx-auto">From complete redesigns to regular upkeep, we offer a full spectrum of landscaping services.</p>
        </div>
    </section>

    <!-- Detailed Services -->
    <section class="py-24 bg-white" id="landscaping">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Service Block -->
            <div class="grid md:grid-cols-2 gap-12 items-center mb-24">
                <div class="order-2 md:order-1">
                    <span class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                    </span>
                    <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">Landscape Design & Installation</h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        Our flagship service transforms bare land into breathing sanctuaries. This process involves a deep consultation, 3D visualization, material selection, earthworks, and meticulous planting.
                    </p>
                    <ul class="space-y-3 text-gray-600 mb-8">
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Customized 2D & 3D plans</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Hardscaping (patios, paths, walls)</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Soil preparation & lawn laying</li>
                    </ul>
                    <a href="#book" class="font-bold text-primary-600 hover:text-primary-700 border-b-2 border-primary-200 hover:border-primary-600 pb-1 transition-colors">Book a consultation →</a>
                </div>
                <div class="order-1 md:order-2">
                    <img src="https://images.unsplash.com/photo-1558904541-efa843a96f09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Landscape" class="rounded-3xl shadow-lg w-full">
                </div>
            </div>

            <!-- Service Block -->
            <div class="grid md:grid-cols-2 gap-12 items-center mb-24" id="maintenance">
                <div>
                    <img src="https://images.unsplash.com/photo-1416879598555-5205ea8bb9c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Maintenance" class="rounded-3xl shadow-lg w-full">
                </div>
                <div>
                    <span class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 15.536c-1.171 1.952-3.07 1.952-4.242 0-1.172-1.953-1.172-5.119 0-7.072 1.171-1.952 3.07-1.952 4.242 0M8 10.5h4m-4 3h4m9-1.5a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">Garden Maintenance</h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        A great garden requires ongoing care. Our maintenance teams provide regular, seasonal, or one-off services to keep your plants healthy, weeds down, and edges crisp.
                    </p>
                    <ul class="space-y-3 text-gray-600 mb-8">
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Lawn mowing & edging</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Fertilizing & pest control</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Seasonal pruning & cleanups</li>
                    </ul>
                    <a href="#book" class="font-bold text-primary-600 hover:text-primary-700 border-b-2 border-primary-200 hover:border-primary-600 pb-1 transition-colors">Schedule maintenance →</a>
                </div>
            </div>
            
            <!-- Service Block -->
            <div class="grid md:grid-cols-2 gap-12 items-center" id="indoor">
                <div class="order-2 md:order-1">
                    <span class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </span>
                    <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">Indoor & Corporate Plant Setup</h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        Elevate the aesthetics and air quality of your interior spaces. We design, supply, and optionally maintain plant installations for homes, offices, and commercial spaces.
                    </p>
                    <ul class="space-y-3 text-gray-600 mb-8">
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Plant selection based on lighting</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Premium planters & pots</li>
                        <li class="flex items-start"><svg class="w-5 h-5 text-primary-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Living walls & vertical gardens</li>
                    </ul>
                    <a href="#book" class="font-bold text-primary-600 hover:text-primary-700 border-b-2 border-primary-200 hover:border-primary-600 pb-1 transition-colors">Get an interior quote →</a>
                </div>
                <div class="order-1 md:order-2">
                    <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Indoor Setup" class="rounded-3xl shadow-lg w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form Section -->
    <section class="py-24 bg-earth-100" id="book">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="md:flex">
                    <!-- Form side -->
                    <div class="p-8 md:p-12 md:w-2/3">
                        <h2 class="text-3xl font-heading font-bold text-gray-900 mb-2">Book a Service</h2>
                        <p class="text-gray-500 mb-8">Fill the form below and our team will get back to you within 24 hours.</p>
                        
                        <form action="#" method="POST" class="space-y-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="John">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Doe">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                    <input type="tel" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="0300 1234567">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Service Required</label>
                                    <select class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors bg-white">
                                        <option>Landscape Design</option>
                                        <option>Garden Maintenance</option>
                                        <option>Indoor Plants</option>
                                        <option>Free Consultation</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Address / Location</label>
                                <input type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Your property address in Pakistan">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Message (Optional)</label>
                                <textarea rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Tell us more about your project..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all font-heading text-lg">
                                Submit Request
                            </button>
                        </form>
                    </div>
                    
                    <!-- Info Side -->
                    <div class="bg-primary-900 text-white p-8 md:p-12 md:w-1/3 flex flex-col justify-between">
                        <div>
                            <h3 class="font-heading font-bold text-xl mb-6">What happens next?</h3>
                            <ul class="space-y-6">
                                <li class="flex gap-4">
                                    <span class="w-8 h-8 bg-primary-700 rounded-full flex items-center justify-center font-bold shrink-0">1</span>
                                    <p class="text-primary-100 text-sm mt-1">We review your request & requirements</p>
                                </li>
                                <li class="flex gap-4">
                                    <span class="w-8 h-8 bg-primary-700 rounded-full flex items-center justify-center font-bold shrink-0">2</span>
                                    <p class="text-primary-100 text-sm mt-1">Our expert coordinates a site visit</p>
                                </li>
                                <li class="flex gap-4">
                                    <span class="w-8 h-8 bg-primary-700 rounded-full flex items-center justify-center font-bold shrink-0">3</span>
                                    <p class="text-primary-100 text-sm mt-1">You receive a detailed quote and plan</p>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="mt-12 pt-8 border-t border-primary-700">
                            <p class="text-sm text-primary-200 mb-2">Need immediate help?</p>
                            <p class="font-bold text-lg">+92 300 1234567</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
