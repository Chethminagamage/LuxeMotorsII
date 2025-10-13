@extends('layouts.customer')

@section('title', 'Contact Us - LuxeMotors')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-black py-20 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.1"><circle cx="30" cy="30" r="1"/></g></svg>'); background-size: 60px 60px;"></div>
        </div>
        
        <div class="container mx-auto px-6 relative">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <div class="flex items-center space-x-2 text-sm text-white/80">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                    <span>/</span>
                    <span class="text-white font-medium">Contact Us</span>
                </div>
            </nav>

            <div class="text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-white">
                    Contact <span class="text-yellow-500">LuxeMotors</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 font-light max-w-3xl mx-auto leading-relaxed">
                    Get in touch with our team of luxury automotive experts. We're here to help you find your perfect vehicle.
                </p>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    {{-- Contact Form --}}
                    <div class="content-card">
                        <div class="bg-white rounded-xl p-8 shadow-lg">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">Get In Touch</h2>
                            <p class="text-gray-600 mb-8">Ready to find your dream vehicle? Send us a message and our team will get back to you within 24 hours.</p>
                            
                            <form action="#" method="POST" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                        <input type="text" id="first_name" name="first_name" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors">
                                    </div>
                                    <div>
                                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                        <input type="text" id="last_name" name="last_name" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="email" name="email" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors">
                                </div>
                                
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" id="phone" name="phone"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors">
                                </div>
                                
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                    <select id="subject" name="subject" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors">
                                        <option value="">Select a subject</option>
                                        <option value="vehicle_inquiry">Vehicle Inquiry</option>
                                        <option value="service_request">Service Request</option>
                                        <option value="test_drive">Schedule Test Drive</option>
                                        <option value="financing">Financing Options</option>
                                        <option value="general">General Question</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea id="message" name="message" rows="5" required
                                              placeholder="Tell us how we can help you..."
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-colors"></textarea>
                                </div>
                                
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-bold py-4 px-6 rounded-lg hover:from-yellow-600 hover:to-yellow-700 transform hover:scale-105 transition-all duration-300 shadow-lg">
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    {{-- Contact Information --}}
                    <div class="space-y-8">
                        {{-- Contact Details --}}
                        <div class="content-card">
                            <div class="bg-white rounded-xl p-8 shadow-lg">
                                <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                                
                                <div class="space-y-6">
                                    <div class="flex items-start space-x-4">
                                        <div class="bg-yellow-500 p-3 rounded-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 mb-1">Address</h4>
                                            <p class="text-gray-600">123 Luxury Drive<br>Beverly Hills, CA 90210<br>United States</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-4">
                                        <div class="bg-yellow-500 p-3 rounded-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 mb-1">Phone</h4>
                                            <p class="text-gray-600">+1 (555) 123-4567</p>
                                            <p class="text-sm text-gray-500">Mon-Fri 9AM-6PM PST</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-4">
                                        <div class="bg-yellow-500 p-3 rounded-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 mb-1">Email</h4>
                                            <p class="text-gray-600">info@luxemotors.com</p>
                                            <p class="text-sm text-gray-500">We'll respond within 24 hours</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Business Hours --}}
                        <div class="content-card">
                            <div class="bg-white rounded-xl p-8 shadow-lg">
                                <h3 class="text-2xl font-bold text-gray-900 mb-6">Business Hours</h3>
                                
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-900">Monday - Friday</span>
                                        <span class="text-gray-600">9:00 AM - 6:00 PM</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                        <span class="font-medium text-gray-900">Saturday</span>
                                        <span class="text-gray-600">10:00 AM - 4:00 PM</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2">
                                        <span class="font-medium text-gray-900">Sunday</span>
                                        <span class="text-gray-600">Closed</span>
                                    </div>
                                </div>
                                
                                <div class="mt-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                                    <p class="text-sm text-yellow-800">
                                        <span class="font-semibold">Note:</span> We're available for emergency assistance 24/7. 
                                        Call our emergency line at +1 (555) 123-4999.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Quick Actions --}}
                        <div class="content-card">
                            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl p-8 text-white">
                                <h3 class="text-2xl font-bold mb-6">Quick Actions</h3>
                                
                                <div class="space-y-4">
                                    <a href="{{ route('brands.index') }}" 
                                       class="flex items-center justify-between p-4 bg-white/10 rounded-lg hover:bg-white/20 transition-colors group">
                                        <span class="font-medium">Browse Our Collection</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                    
                                    <a href="{{ route('home') }}#search" 
                                       class="flex items-center justify-between p-4 bg-white/10 rounded-lg hover:bg-white/20 transition-colors group">
                                        <span class="font-medium">Search Vehicles</span>
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                    
                                    @auth('customer')
                                        <a href="{{ route('dashboard') }}" 
                                           class="flex items-center justify-between p-4 bg-white/10 rounded-lg hover:bg-white/20 transition-colors group">
                                            <span class="font-medium">My Dashboard</span>
                                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="flex items-center justify-between p-4 bg-yellow-500 rounded-lg hover:bg-yellow-600 transition-colors group">
                                            <span class="font-medium">Login / Register</span>
                                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Map Section (Optional - you can add Google Maps integration later) --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find Us</h2>
                <p class="text-lg text-gray-600">Visit our showroom to experience luxury automotive excellence firsthand</p>
            </div>
            
            <div class="content-card">
                <div class="bg-gray-100 rounded-xl h-96 flex items-center justify-center">
                    <div class="text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <p class="text-lg font-medium">Interactive Map</p>
                        <p class="text-sm">Google Maps integration coming soon</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Add smooth scroll animations for contact page content
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Animate content cards - only within the main content sections, not navigation
        const animateElements = document.querySelectorAll('section .content-card');
        animateElements.forEach(el => {
            // Skip navigation dropdowns
            if (el.closest('#userDropdown') || el.closest('.user-dropdown')) {
                return;
            }
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Form submission handler
        const contactForm = document.querySelector('form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Add form submission logic here
                alert('Thank you for your message! We will get back to you within 24 hours.');
            });
        }
    });
</script>
@endpush