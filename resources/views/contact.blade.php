@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <!-- Contact Header -->
    <section class="bg-earth-100 py-16 border-b border-earth-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center">
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-gray-900 mb-4">Get in Touch</h1>
            <p class="text-lg text-gray-600 max-w-2xl">Have a question or a project in mind? Reach out to our team, we'd love to hear from you.</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-16 bg-white relative">
        <!-- Floating Element -->
        <div class="absolute top-20 right-0 w-64 h-64 bg-primary-100/50 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-20 left-0 w-80 h-80 bg-earth-200/40 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Contact Info -->
                <div>
                    <h2 class="text-3xl font-heading font-bold text-gray-900 mb-6">Contact Information</h2>
                    <p class="text-gray-600 mb-10 text-lg">We operate primarily in Lahore but our teams can be deployed across major cities in Pakistan for large commercial projects.</p>
                    
                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center text-primary-600 shrink-0 mt-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-1">Office Location</h4>
                                <p class="text-gray-600">123 Green Avenue, Johar Town<br>Lahore, Pakistan 54000</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center text-primary-600 shrink-0 mt-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-1">Phone</h4>
                                <p class="text-gray-600">+92 300 1234567<br>+92 42 12345678</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center text-primary-600 shrink-0 mt-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 mb-1">Email</h4>
                                <p class="text-gray-600">hello@greenhaven.pk<br>support@greenhaven.pk</p>
                            </div>
                        </div>
                    </div>

                    <!-- Follow Us -->
                    <div class="mt-12 pt-8 border-t border-gray-100">
                        <h4 class="text-lg font-bold text-gray-900 mb-4">Follow Our Work</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary-600 hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 md:p-10 relative">
                        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-8">Send a Message</h2>
                        
                        <form action="#" method="POST" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:border-primary-500 focus:bg-white focus:ring-2 focus:ring-primary-500 transition-all shadow-sm" placeholder="Your name">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input type="email" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:border-primary-500 focus:bg-white focus:ring-2 focus:ring-primary-500 transition-all shadow-sm" placeholder="email@example.com">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                <input type="text" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:border-primary-500 focus:bg-white focus:ring-2 focus:ring-primary-500 transition-all shadow-sm" placeholder="How can we help?">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                                <textarea rows="5" class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl focus:border-primary-500 focus:bg-white focus:ring-2 focus:ring-primary-500 transition-all shadow-sm resize-none" placeholder="Your message..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-gray-900 hover:bg-primary-600 text-white font-bold py-4 rounded-xl shadow-md hover:shadow-lg transition-all flex justify-center items-center gap-2 group">
                                Send Message
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Optional Custom Map Placement block -->
            <div class="mt-24 h-96 bg-gray-200 rounded-3xl overflow-hidden relative border border-gray-100 shadow-inner">
                <div class="absolute inset-0 flex items-center justify-center text-gray-500 text-sm">
                    <!-- Placeholder for actual Google Map iframe -->
                    Map placeholder
                </div>
            </div>
        </div>
    </section>
@endsection
