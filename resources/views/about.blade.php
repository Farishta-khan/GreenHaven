@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <!-- Page Header -->
    <section class="bg-primary-950 py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4ce88?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Background leaves" class="w-full h-full object-cover">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-heading font-bold mb-4">Our Story</h1>
            <p class="text-lg text-primary-200 max-w-2xl mx-auto">Cultivating beauty, sustaining nature, and creating spectacular outdoor spaces since 2010.</p>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-3xl font-heading font-bold text-gray-900 mb-6">A Passion for Greenery</h2>
                    <p class="text-gray-600 mb-6 text-lg leading-relaxed">
                        GreenHaven started with a simple vision: to bring people closer to nature by transforming their immediate environments. Whether it's a small apartment balcony or a sprawling corporate campus, we believe every space can benefit from the touch of nature.
                    </p>
                    <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                        Based in Pakistan, our team of experienced horticulturists, landscape architects, and impassioned gardeners work tirelessly to source the best plants, employ sustainable practices, and deliver designs that wow.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-8 pt-6 border-t border-gray-100">
                        <div>
                            <span class="block text-4xl font-bold text-primary-600 mb-2">10+</span>
                            <span class="text-sm text-gray-500 font-medium uppercase tracking-wider">Years Experience</span>
                        </div>
                        <div>
                            <span class="block text-4xl font-bold text-primary-600 mb-2">500+</span>
                            <span class="text-sm text-gray-500 font-medium uppercase tracking-wider">Projects Completed</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1592424040212-32a8dd936ab8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Team working" class="rounded-3xl shadow-xl w-full">
                    <div class="absolute -bottom-8 -left-8 bg-earth-100 p-8 rounded-3xl shadow-lg max-w-xs hidden md:block">
                        <h4 class="font-heading font-bold text-gray-900 text-xl mb-2">Our Mission</h4>
                        <p class="text-gray-700 text-sm">To design and nurture environments that enrich lives and endure for generations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="py-24 bg-earth-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-primary-600 font-semibold tracking-wider uppercase text-sm">The Experts</span>
                <h2 class="mt-3 text-4xl font-heading font-bold text-gray-900">Meet Our Team</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <!-- Team Member -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-shadow">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Ali Hasan" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-earth-100">
                    <h3 class="text-xl font-heading font-bold text-gray-900">Ali Hasan</h3>
                    <p class="text-primary-600 font-medium text-sm mb-4">Founder & Chief Landscape Architect</p>
                    <p class="text-gray-500 text-sm">With a Master's in Botany, Ali leads the design division bringing architectural visions to life.</p>
                </div>
                
                <!-- Team Member -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-shadow">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sara Ahmed" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-earth-100">
                    <h3 class="text-xl font-heading font-bold text-gray-900">Sara Ahmed</h3>
                    <p class="text-primary-600 font-medium text-sm mb-4">Lead Horticulturist</p>
                    <p class="text-gray-500 text-sm">Sara oversees plant health and nursery operations, ensuring every plant installed thrives.</p>
                </div>

                <!-- Team Member -->
                <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-md transition-shadow">
                    <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="Bilal Khan" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-earth-100">
                    <h3 class="text-xl font-heading font-bold text-gray-900">Bilal Khan</h3>
                    <p class="text-primary-600 font-medium text-sm mb-4">Maintenance Manager</p>
                    <p class="text-gray-500 text-sm">Bilal runs our dedicated maintenance teams, keeping our clients' gardens pristine year-round.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
