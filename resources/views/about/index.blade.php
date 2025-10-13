@extends('layouts.customer')

@section('title', 'About Us - LuxeMotors')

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
                    <span class="text-white font-medium">About Us</span>
                </div>
            </nav>

            <div class="text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 text-white">
                    About <span class="text-yellow-500">LuxeMotors</span>
                </h1>
                <p class="text-lg md:text-xl text-white/90 font-light max-w-3xl mx-auto leading-relaxed">
                    Redefining luxury automotive excellence since our inception, delivering world-class vehicles to discerning customers globally.
                </p>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            {{-- Company Story --}}
            <div class="max-w-4xl mx-auto mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Story</h2>
                    <div class="w-24 h-1 bg-yellow-500 mx-auto mb-6"></div>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Founded with a passion for automotive excellence, LuxeMotors has established itself as a premier destination for luxury vehicles. 
                        We believe that every journey should be extraordinary, and every vehicle should be a masterpiece.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <div class="bg-white rounded-lg p-8 shadow-lg">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Quality Assurance</h3>
                                    <p class="text-gray-600">Every vehicle undergoes rigorous inspection and certification processes to ensure peak performance and safety.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg p-8 shadow-lg">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Customer First</h3>
                                    <p class="text-gray-600">Our dedicated team provides personalized service and support throughout your luxury automotive journey.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg p-8 shadow-lg">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Innovation Drive</h3>
                                    <p class="text-gray-600">We continuously evolve our platform and services to deliver cutting-edge automotive solutions.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-xl">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2v16z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                To provide an unparalleled luxury automotive experience by connecting discerning customers with the world's finest vehicles through innovative technology and exceptional service.
                            </p>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-yellow-600">500+</div>
                                    <div class="text-sm text-gray-500">Vehicles</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-yellow-600">50+</div>
                                    <div class="text-sm text-gray-500">Brands</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-yellow-600">99%</div>
                                    <div class="text-sm text-gray-500">Satisfaction</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Values Section --}}
            <div class="bg-white rounded-2xl p-8 md:p-12 shadow-xl mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Values</h2>
                    <div class="w-24 h-1 bg-yellow-500 mx-auto mb-6"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        These core principles guide everything we do and shape the exceptional experience we deliver.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Excellence</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            We strive for perfection in every aspect of our service and vehicle selection.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Trust</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Building lasting relationships through transparency, reliability, and integrity.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Innovation</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Embracing cutting-edge technology to enhance the automotive experience.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3">Community</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Creating a community of automotive enthusiasts and luxury lifestyle advocates.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Team Section --}}
            <div class="mb-16">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Leadership Team</h2>
                    <div class="w-24 h-1 bg-yellow-500 mx-auto mb-6"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Meet the visionaries behind LuxeMotors who bring decades of automotive expertise and passion.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-24 h-24 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">JD</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">John Davidson</h3>
                        <p class="text-yellow-600 font-medium mb-3">Chief Executive Officer</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            With over 20 years in luxury automotive sales, John leads our vision of redefining the premium car buying experience.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-24 h-24 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">SM</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Sarah Mitchell</h3>
                        <p class="text-yellow-600 font-medium mb-3">Head of Operations</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Sarah ensures every operational aspect runs seamlessly, from inventory management to customer delivery experiences.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow duration-300">
                        <div class="w-24 h-24 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-2xl font-bold text-white">MC</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Michael Chen</h3>
                        <p class="text-yellow-600 font-medium mb-3">Technology Director</p>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Michael drives our digital innovation, creating cutting-edge platforms that enhance the luxury automotive experience.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Contact CTA --}}
            <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-8 md:p-12 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Ready to Experience Luxury?</h2>
                <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto">
                    Discover our curated collection of premium vehicles and let us help you find your perfect luxury automobile.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('brands.index') }}" class="bg-yellow-500 text-black px-8 py-4 rounded-lg font-semibold hover:bg-yellow-400 transition duration-300">
                        Browse Our Collection
                    </a>
                    <a href="mailto:info@luxemotors.com" class="border-2 border-yellow-500 text-yellow-500 px-8 py-4 rounded-lg font-semibold hover:bg-yellow-500 hover:text-black transition duration-300">
                        Contact Our Team
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Add smooth scroll animations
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

        // Animate elements on scroll - only content sections, not navigation elements
        const animateElements = document.querySelectorAll('section .bg-white, .container .bg-white');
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
    });
</script>
@endpush