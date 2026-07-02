@extends('layouts.app')

@section('content')
<style>
        /* ================================================
        HERO SLIDER STYLES
        ================================================ */

        /* Slide base transitions */
        .hero-slide {
            transition-property: opacity, transform;
            transition-duration: 1200ms;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }

        /* Ken Burns (subtle zoom) on the active slide's image */
        .hero-slide.opacity-100 img {
            animation: kenBurns 6s ease-in-out forwards;
        }

        @keyframes kenBurns {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.08);
            }
        }

        /* Slide image cover */
        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Progress bar glow */
        #heroProgressBar {
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
        }

        /* Dot active state pulse */
        .hero-dot.bg-gold-400 {
            box-shadow: 0 0 6px rgba(212, 175, 55, 0.6);
        }

        /* Smooth transform utilities for slide effects */
        .translate-x-full {
            transform: translateX(100%);
        }
        .-translate-x-full {
            transform: translateX(-100%);
        }
        .translate-x-0 {
            transform: translateX(0);
        }
        .translate-y-full {
            transform: translateY(100%);
        }
        .-translate-y-full {
            transform: translateY(-100%);
        }
        .translate-y-0 {
            transform: translateY(0);
        }
        .rotate-12 {
            transform: rotate(12deg);
        }
        .-rotate-12 {
            transform: rotate(-12deg);
        }
        .rotate-0 {
            transform: rotate(0deg);
        }
        .scale-90 {
            transform: scale(0.9);
        }
        .scale-95 {
            transform: scale(0.95);
        }
        .scale-100 {
            transform: scale(1);
        }
        .scale-105 {
            transform: scale(1.05);
        }

        /* Ensure compound transforms work */
        .hero-slide {
            transform-origin: center center;
        }

        /* ── RESPONSIVE DEVICE FRAME ─────────────────────
        The container sizes are handled by Tailwind utility 
        classes on the element itself. These are fallback 
        media queries for edge cases.
        ─────────────────────────────────────────────── */

        /* Very small phones (< 360px) */
        @media (max-width: 359px) {
            .hero-slide .absolute.bottom-0 p {
                font-size: 0.65rem;
            }
            
            #heroSliderDots {
                gap: 3px;
            }
            
            .hero-dot {
                width: 4px !important;
                height: 4px !important;
            }
        }

        /* Touch feedback for dots */
        @media (hover: none) {
            .hero-dot:active {
                transform: scale(1.5);
            }
        }

        /* Disable Ken Burns on reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .hero-slide img {
                animation: none !important;
            }
            
            .hero-slide {
                transition-duration: 0.01ms !important;
            }
        }

        /* Glass morphism consistency */
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .dark .glass {
            background: rgba(26, 26, 26, 0.85);
        }

        /* Gradient gold */
        .bg-gradient-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F4E4A6 50%, #D4AF37 100%);
        }

        .text-gradient-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F4E4A6 50%, #D4AF37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes bounce-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .animate-bounce-subtle {
            animation: bounce-subtle 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.5; }
        }

        .animate-glow {
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease forwards;
        }

        /* Particle animation */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #D4AF37;
            border-radius: 50%;
            opacity: 0.4;
            animation: particleFloat 8s ease-in-out infinite;
        }

        @keyframes particleFloat {
            0%, 100% {
                transform: translate(0, 0) scale(1);
                opacity: 0.4;
            }
            25% {
                transform: translate(30px, -40px) scale(1.5);
                opacity: 0.7;
            }
            50% {
                transform: translate(-20px, -80px) scale(1);
                opacity: 0.3;
            }
            75% {
                transform: translate(40px, -40px) scale(1.3);
                opacity: 0.6;
            }
        }

        /* Hero pattern background */
        .hero-pattern {
            background-color: #fafafa;
        }

        .dark .hero-pattern {
            background-color: #0f0f0f;
        }

    </style>

    
    <!-- ==================== HERO SECTION ==================== -->
    <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden hero-pattern pt-24 lg:pt-0">
        
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-64 h-64 bg-gold-400/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-float" style="animation-delay: -3s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gold-400/5 rounded-full blur-3xl"></div>
            <div class="absolute inset-0 bg-[linear-gradient(rgba(212,175,55,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(212,175,55,0.03)_1px,transparent_1px)] bg-[size:100px_100px]"></div>
            <div class="particle" style="top: 20%; left: 15%; animation-delay: 0s;"></div>
            <div class="particle" style="top: 60%; left: 85%; animation-delay: -2s;"></div>
            <div class="particle" style="top: 80%; left: 25%; animation-delay: -4s;"></div>
            <div class="particle" style="top: 30%; left: 75%; animation-delay: -1s;"></div>
            <div class="particle" style="top: 70%; left: 50%; animation-delay: -3s;"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-0">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <!-- Hero Content -->
                <div class="text-center lg:text-left order-2 lg:order-1">
                    <!-- Badge -->
                    <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-50 dark:bg-gold-900/20 border border-gold-200 dark:border-gold-800 mb-6 animate-fade-in">
                        <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                        <span class="text-sm font-medium text-gold-600 dark:text-gold-400">Premium Tech Devices</span>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-6xl font-bold leading-tight mb-6 animate-slide-up">
                        <span class="text-gray-900 dark:text-white">The Best Place to Buy</span>
                        <br>
                        <span class="text-gradient-gold">Trusted Devices</span>
                    </h1>

                    <!-- Subheading -->
                    <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-xl mx-auto lg:mx-0 animate-slide-up" style="animation-delay: 0.1s;">
                        Experience excellence with our curated selection of laptops, phones, and accessories. 
                        <span class="font-semibold text-gold-500">What you order is what you get.</span>
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start animate-slide-up" style="animation-delay: 0.2s;">
                        <a href="{{ route('products') }}" class="group inline-flex items-center justify-center px-8 py-4 bg-gradient-gold rounded-2xl text-white font-semibold text-lg btn-shine hover:glow-gold-strong transition-all duration-300 hover:-translate-y-1">
                            <span>Browse Products</span>
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="https://wa.me/2349051756261?text=Hello%2C%20I%27m%20interested%20in%20your%20products" target="_blank" class="group inline-flex items-center justify-center px-8 py-4 border-2 border-gold-400 rounded-2xl text-gold-500 font-semibold text-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 hover:-translate-y-1">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            <span>Chat with Us</span>
                        </a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-6 mt-10 animate-slide-up" style="animation-delay: 0.3s;">
                        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Verified Products</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Affordable Prices</span>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Fast Delivery</span>
                        </div>
                    </div>
                </div>

                <!-- =============================================== -->
                <!-- Hero Image / 3D Device Display with Slider      -->
                <!-- =============================================== -->
                <div class="relative order-1 lg:order-2 flex justify-center">
                    <div class="relative">
                        <!-- Main Device Frame — compact & screen-fitted -->
                        <div class="relative w-56 h-80 sm:w-64 sm:h-[22rem] md:w-72 md:h-[26rem] lg:w-80 lg:h-[28rem] xl:w-[22rem] xl:h-[32rem] animate-float">
                            
                            <!-- Glow Effect Behind Card -->
                            <div class="absolute inset-0 bg-gradient-gold rounded-3xl blur-3xl opacity-30 animate-glow"></div>
                            
                            <!-- Device Card -->
                            <div class="relative w-full h-full glass rounded-3xl p-3 sm:p-4 border border-gold-200/50 dark:border-gold-800/50 shadow-2xl flex flex-col">
                                
                                <!-- ====== SLIDER SCREEN ====== -->
                                <div class="relative flex-1 bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl overflow-hidden" id="heroSliderContainer">
                                    
                                    <!-- Slider Track — images injected by JS -->
                                    <div id="heroSliderTrack" class="absolute inset-0">
                                        {{-- Blade loop: server-render the initial slides --}}
                                        @foreach($files as $index => $file)
                                        <div class="hero-slide absolute inset-0 flex items-center justify-center opacity-0 transition-all duration-[1200ms]"
                                            data-index="{{ $index }}">
                                            <img
                                                src="{{ asset('images/gallery/'.$file) }}"
                                                alt="{{ pathinfo($file, PATHINFO_FILENAME) }}"
                                                class="w-full h-full object-cover"
                                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                            />
                                            <!-- Optional image overlay with name -->
                                            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-3 sm:p-4">
                                                <p class="text-white text-xs sm:text-sm font-semibold truncate capitalize tracking-wide">
                                                    {{ pathinfo($file, PATHINFO_FILENAME) }}
                                                </p>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>

                                    <!-- Progress Bar -->
                                    <div class="absolute top-0 inset-x-0 z-20 h-1 bg-white/10">
                                        <div id="heroProgressBar" class="h-full bg-gradient-gold rounded-full transition-none" style="width:0%"></div>
                                    </div>

                                    <!-- Navigation Dots -->
                                    <div id="heroSliderDots" class="absolute bottom-12 sm:bottom-14 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5 sm:gap-2">
                                        @foreach($files as $index => $file)
                                        <button
                                            class="hero-dot w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/70 focus:outline-none"
                                            data-slide="{{ $index }}"
                                            aria-label="Go to slide {{ $index + 1 }}">
                                        </button>
                                        @endforeach
                                    </div>

                                    <!-- Pause / Play toggle -->
                                    <button id="heroSliderToggle" class="absolute top-3 right-3 z-20 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-black/40 backdrop-blur-sm flex items-center justify-center text-white/80 hover:text-white transition-colors focus:outline-none" aria-label="Pause slideshow">
                                        <!-- Pause icon (shown when playing) -->
                                        <svg id="heroPauseIcon" class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        <!-- Play icon (shown when paused) -->
                                        <svg id="heroPlayIcon" class="w-3.5 h-3.5 sm:w-4 sm:h-4 hidden" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>

                                    <!-- Slide Counter -->
                                    <div class="absolute top-3 left-3 z-20 px-2 py-0.5 rounded-full bg-black/40 backdrop-blur-sm">
                                        <span id="heroSlideCounter" class="text-[10px] sm:text-xs text-white/80 font-medium">1 / {{ count($files) }}</span>
                                    </div>
                                </div>

                                <!-- Device Info Skeleton -->
                                <div class="mt-3 space-y-2 flex-shrink-0">
                                    <div class="h-2.5 sm:h-3 bg-gray-200 dark:bg-gray-700 rounded-full w-3/4"></div>
                                    <div class="h-2.5 sm:h-3 bg-gold-400/30 rounded-full w-1/2"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Badge — Top Right -->
                        <div class="absolute -top-3 -right-3 sm:-top-4 sm:-right-4 glass rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-xl animate-bounce-subtle z-20">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-gradient-gold flex items-center justify-center">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="hidden sm:block">
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white">100% Original</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Guaranteed</p>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Badge — Bottom Left -->
                        <div class="absolute -bottom-3 -left-3 sm:-bottom-4 sm:-left-4 glass rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-xl animate-bounce-subtle z-20" style="animation-delay: -1s;">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-gradient-gold flex items-center justify-center">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="hidden sm:block">
                                    <p class="text-xs font-semibold text-gray-900 dark:text-white">Best Prices</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Affordable</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce hidden lg:block">
            <div class="w-6 h-10 border-2 border-gold-400 rounded-full flex justify-center pt-2">
                <div class="w-1.5 h-3 bg-gold-400 rounded-full animate-pulse"></div>
            </div>
        </div>
    </section>

        <!-- ==================== CATEGORIES SECTION ==================== -->
        <section id="categories" class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center mb-16 reveal">
                    <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Shop by Category</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                        Explore Our <span class="text-gradient-gold">Collection</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Discover premium tech devices handpicked for quality and value
                    </p>
                </div>

                <!-- Category Cards -->
                <div class="grid md:grid-cols-3 gap-8 stagger-children">
                    
                    <!-- Laptops -->
                    <a href="{{ route('products', ['category' => 'laptops']) }}" class="group relative overflow-hidden rounded-3xl bg-white dark:bg-dark-700 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-br from-gold-400/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative p-8 lg:p-10">
                            <!-- Icon -->
                            <div class="w-20 h-20 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            
                            <!-- Content -->
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">Laptops</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">High-performance laptops for work, gaming, and everyday use.</p>
                            
                            <!-- Stats -->
                            <div class="flex items-center space-x-4 mb-6">
                                <span class="px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-medium">50+ Products</span>
                                <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-sm font-medium">All Brands</span>
                            </div>
                            
                            <!-- CTA -->
                            <div class="flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Explore Laptops</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Decorative Corner -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full"></div>
                    </a>

                    <!-- Phones -->
                    <a href="{{ route('products', ['category' => 'phones']) }}" class="group relative overflow-hidden rounded-3xl bg-white dark:bg-dark-700 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-br from-gold-400/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative p-8 lg:p-10">
                            <!-- Icon -->
                            <div class="w-20 h-20 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            
                            <!-- Content -->
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">Phones</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">Latest smartphones from top brands at unbeatable prices.</p>
                            
                            <!-- Stats -->
                            <div class="flex items-center space-x-4 mb-6">
                                <span class="px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-medium">100+ Products</span>
                                <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-sm font-medium">All Brands</span>
                            </div>
                            
                            <!-- CTA -->
                            <div class="flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Explore Phones</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Decorative Corner -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full"></div>
                    </a>

                    <!-- Accessories -->
                    <a href="{{ route('products', ['category' => 'accessories']) }}" class="group relative overflow-hidden rounded-3xl bg-white dark:bg-dark-700 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-br from-gold-400/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative p-8 lg:p-10">
                            <!-- Icon -->
                            <div class="w-20 h-20 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                            </div>
                            
                            <!-- Content -->
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">Accessories</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">Essential accessories to complement your devices perfectly.</p>
                            
                            <!-- Stats -->
                            <div class="flex items-center space-x-4 mb-6">
                                <span class="px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-medium">200+ Products</span>
                                <span class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-sm font-medium">All Types</span>
                            </div>
                            
                            <!-- CTA -->
                            <div class="flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Explore Accessories</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Decorative Corner -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full"></div>
                    </a>
                </div>
            </div>
        </section>

        <!-- ==================== FEATURED PRODUCTS SECTION ==================== -->
        <section id="featured" class="py-20 lg:py-32 bg-white dark:bg-dark-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center mb-16 reveal">
                    <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Featured Products</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                        Handpicked <span class="text-gradient-gold">For You</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Our most popular devices loved by thousands of customers
                    </p>
                </div>

                <!-- Products Grid -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 stagger-children" id="featuredProducts">
                    
                    <!-- Product Card 1 -->
                    <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <!-- Badge -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            <span class="px-3 py-1 rounded-full bg-gradient-gold text-white text-xs font-semibold shadow-lg">Hot Deal</span>
                        </div>
                        
                        <!-- Wishlist Button -->
                        <button class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300 group/heart">
                            <svg class="w-5 h-5 text-gray-400 group-hover/heart:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Product Image -->
                        <div class="relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400" alt="MacBook Pro" class="w-full h-full object-cover img-zoom" loading="lazy">
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full">Laptops</span>
                                <span class="text-xs text-gray-400">Apple</span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">MacBook Pro M3 14-inch</h3>
                            
                            <!-- Specs -->
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                                <span>16GB RAM</span>
                                <span>•</span>
                                <span>512GB SSD</span>
                            </div>
                            
                            <!-- Rating -->
                            <div class="flex items-center space-x-1 mb-4">
                                <div class="flex text-gold-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                <span class="text-xs text-gray-400">(128)</span>
                            </div>
                            
                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-gradient-gold">₦1,250,000</span>
                                </div>
                                <a href="product.html?id=1" class="p-3 rounded-xl bg-gradient-gold text-white hover:glow-gold transition-all duration-300 group/btn">
                                    <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <!-- Badge -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            <span class="px-3 py-1 rounded-full bg-green-500 text-white text-xs font-semibold shadow-lg">New</span>
                        </div>
                        
                        <!-- Wishlist Button -->
                        <button class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300 group/heart">
                            <svg class="w-5 h-5 text-gray-400 group-hover/heart:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Product Image -->
                        <div class="relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=400" alt="iPhone 15 Pro" class="w-full h-full object-cover img-zoom" loading="lazy">
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full">Phones</span>
                                <span class="text-xs text-gray-400">Apple</span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">iPhone 15 Pro Max 256GB</h3>
                            
                            <!-- Specs -->
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                                <span>8GB RAM</span>
                                <span>•</span>
                                <span>256GB</span>
                            </div>
                            
                            <!-- Rating -->
                            <div class="flex items-center space-x-1 mb-4">
                                <div class="flex text-gold-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                <span class="text-xs text-gray-400">(256)</span>
                            </div>
                            
                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-gradient-gold">₦950,000</span>
                                </div>
                                <a href="product.html?id=2" class="p-3 rounded-xl bg-gradient-gold text-white hover:glow-gold transition-all duration-300 group/btn">
                                    <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 3 -->
                    <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <!-- Wishlist Button -->
                        <button class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300 group/heart">
                            <svg class="w-5 h-5 text-gray-400 group-hover/heart:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Product Image -->
                        <div class="relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <img src="https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400" alt="Samsung Galaxy S24" class="w-full h-full object-cover img-zoom" loading="lazy">
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full">Phones</span>
                                <span class="text-xs text-gray-400">Samsung</span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">Samsung Galaxy S24 Ultra</h3>
                            
                            <!-- Specs -->
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                                <span>12GB RAM</span>
                                <span>•</span>
                                <span>512GB</span>
                            </div>
                            
                            <!-- Rating -->
                            <div class="flex items-center space-x-1 mb-4">
                                <div class="flex text-gold-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current text-gray-300" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                <span class="text-xs text-gray-400">(89)</span>
                            </div>
                            
                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-gradient-gold">₦850,000</span>
                                </div>
                                <a href="product.html?id=3" class="p-3 rounded-xl bg-gradient-gold text-white hover:glow-gold transition-all duration-300 group/btn">
                                    <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 4 -->
                    <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <!-- Badge -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            <span class="px-3 py-1 rounded-full bg-red-500 text-white text-xs font-semibold shadow-lg">-15%</span>
                        </div>
                        
                        <!-- Wishlist Button -->
                        <button class="absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300 group/heart">
                            <svg class="w-5 h-5 text-gray-400 group-hover/heart:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Product Image -->
                        <div class="relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400" alt="Sony WH-1000XM5" class="w-full h-full object-cover img-zoom" loading="lazy">
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full">Accessories</span>
                                <span class="text-xs text-gray-400">Sony</span>
                            </div>
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">Sony WH-1000XM5 Wireless</h3>
                            
                            <!-- Specs -->
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-4">
                                <span>30hr Battery</span>
                                <span>•</span>
                                <span>ANC</span>
                            </div>
                            
                            <!-- Rating -->
                            <div class="flex items-center space-x-1 mb-4">
                                <div class="flex text-gold-400">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                <span class="text-xs text-gray-400">(312)</span>
                            </div>
                            
                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400 line-through">₦235,000</span>
                                    <span class="text-2xl font-bold text-gradient-gold ml-2">₦199,750</span>
                                </div>
                                <a href="product.html?id=4" class="p-3 rounded-xl bg-gradient-gold text-white hover:glow-gold transition-all duration-300 group/btn">
                                    <svg class="w-5 h-5 group-hover/btn:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- View All CTA -->
                <div class="text-center mt-12 reveal">
                    <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-gold rounded-2xl text-white font-semibold text-lg btn-shine hover:glow-gold-strong transition-all duration-300 hover:-translate-y-1 group">
                        <span>View All Products</span>
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ==================== WHY CHOOSE US SECTION ==================== -->
        <section id="why-choose-us" class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800 relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-gold-400/5 to-transparent"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    
                    <!-- Left Content -->
                    <div class="reveal">
                        <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Why Choose Us</span>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-6">
                            The <span class="text-gradient-gold">Zubeg Difference</span>
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                            We're not just another tech store. We're your trusted partner in finding the perfect device that fits your needs and budget.
                        </p>

                        <!-- Features List -->
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4 group">
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">100% Authentic Products</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Every device is verified and guaranteed original. What you order is what you get.</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Unbeatable Prices</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Premium quality devices at the most competitive prices in the market.</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Fast & Reliable Delivery</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Swift delivery to your doorstep with real-time tracking and support.</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-4 group">
                                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Expert Support</h3>
                                    <p class="text-gray-600 dark:text-gray-300">Dedicated tech experts ready to help you make the perfect choice.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Stats Cards -->
                    <div class="grid sm:grid-cols-2 gap-6 stagger-children">
                        <div class="glass rounded-3xl p-8 text-center hover:glow-gold transition-all duration-300 hover:-translate-y-2">
                            <div class="text-5xl font-bold text-gradient-gold mb-2">50+</div>
                            <p class="text-gray-600 dark:text-gray-300 font-medium">Happy Customers</p>
                        </div>
                        <div class="glass rounded-3xl p-8 text-center hover:glow-gold transition-all duration-300 hover:-translate-y-2">
                            <div class="text-5xl font-bold text-gradient-gold mb-2">30+</div>
                            <p class="text-gray-600 dark:text-gray-300 font-medium">Products Available</p>
                        </div>
                        <div class="glass rounded-3xl p-8 text-center hover:glow-gold transition-all duration-300 hover:-translate-y-2">
                            <div class="text-5xl font-bold text-gradient-gold mb-2">4.9</div>
                            <p class="text-gray-600 dark:text-gray-300 font-medium">Customer Rating</p>
                        </div>
                        <div class="glass rounded-3xl p-8 text-center hover:glow-gold transition-all duration-300 hover:-translate-y-2">
                            <div class="text-5xl font-bold text-gradient-gold mb-2">24/7</div>
                            <p class="text-gray-600 dark:text-gray-300 font-medium">Support Available</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== SERVICES SECTION ==================== -->
        <section id="services" class="py-20 lg:py-32 bg-white dark:bg-dark-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center mb-16 reveal">
                    <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Our Services</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                        What We <span class="text-gradient-gold">Offer</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Comprehensive tech solutions tailored to your needs
                    </p>
                </div>

                <!-- Services Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 stagger-children">
                    
                    <!-- Service 1 -->
                    <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-50 to-white dark:from-dark-700 dark:to-dark-800 p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full transform translate-x-10 -translate-y-10 group-hover:translate-x-0 group-hover:translate-y-0 transition-transform duration-500"></div>
                        
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">Device Sales</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">Browse and purchase from our extensive collection of laptops, phones, and accessories at unbeatable prices.</p>
                            
                            <a href="{{ route('products') }}" class="inline-flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Shop Now</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Service 2 -->
                    <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-50 to-white dark:from-dark-700 dark:to-dark-800 p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full transform translate-x-10 -translate-y-10 group-hover:translate-x-0 group-hover:translate-y-0 transition-transform duration-500"></div>
                        
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">Expert Recommendations</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">Not sure what to buy? Our tech experts will guide you to the perfect device based on your needs and budget.</p>
                            
                            <a href="https://wa.me/2349051756261?text=Hello%2C%20I%20need%20help%20choosing%20a%20device" target="_blank" class="inline-flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Get Advice</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Service 3 -->
                    <div class="group relative overflow-hidden rounded-3xl bg-gradient-to-br from-gray-50 to-white dark:from-dark-700 dark:to-dark-800 p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-gold-400/10 to-transparent rounded-bl-full transform translate-x-10 -translate-y-10 group-hover:translate-x-0 group-hover:translate-y-0 transition-transform duration-500"></div>
                        
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-gold flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-gold-500 transition-colors duration-300">After-Sales Support</h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-6">Enjoy dedicated support after your purchase. We're here to help with setup, troubleshooting, and more.</p>
                            
                            <a href="{{ route('contact') }}" class="inline-flex items-center text-gold-500 font-semibold group-hover:text-gold-600 transition-colors duration-300">
                                <span>Contact Support</span>
                                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== TESTIMONIALS SECTION ==================== -->
        <section id="testimonials" class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Section Header -->
                <div class="text-center mb-16 reveal">
                    <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Testimonials</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                        What Our <span class="text-gradient-gold">Customers Say</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Real stories from real customers who trust Zubeg Ideal Tech Hub
                    </p>
                </div>

                <!-- Testimonials Slider -->
                <div class="relative">
                    <div id="testimonialsSlider" class="flex gap-6 overflow-x-auto hide-scrollbar snap-x snap-mandatory pb-4">
                        
                        <!-- Testimonial 1 -->
                        <div class="flex-shrink-0 w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start">
                            <div class="glass rounded-3xl p-8 h-full hover:glow-gold transition-all duration-300">
                                <!-- Rating -->
                                <div class="flex text-gold-400 mb-4">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                
                                <!-- Quote -->
                                <p class="text-gray-600 dark:text-gray-300 mb-6 italic">"I was skeptical about buying tech online, but Zubeg changed my mind. The MacBook I ordered arrived exactly as described. Excellent service!"</p>
                                
                                <!-- Author -->
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg">
                                        A
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-900 dark:text-white">Adebayo Johnson</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Lagos, Nigeria</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="flex-shrink-0 w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start">
                            <div class="glass rounded-3xl p-8 h-full hover:glow-gold transition-all duration-300">
                                <!-- Rating -->
                                <div class="flex text-gold-400 mb-4">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                
                                <!-- Quote -->
                                <p class="text-gray-600 dark:text-gray-300 mb-6 italic">"The iPhone 15 Pro I bought was brand new and sealed. Their prices are truly cheaper than anywhere else. Highly recommended!"</p>
                                
                                <!-- Author -->
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg">
                                        C
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-900 dark:text-white">Chioma Okafor</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Abuja, Nigeria</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="flex-shrink-0 w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start">
                            <div class="glass rounded-3xl p-8 h-full hover:glow-gold transition-all duration-300">
                                <!-- Rating -->
                                <div class="flex text-gold-400 mb-4">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                
                                <!-- Quote -->
                                <p class="text-gray-600 dark:text-gray-300 mb-6 italic">"What impressed me most was their customer service. They helped me choose the perfect laptop for my work. Super fast delivery too!"</p>
                                
                                <!-- Author -->
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg">
                                        E
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-900 dark:text-white">Emmanuel Nwankwo</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Port Harcourt, Nigeria</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial 4 -->
                        <div class="flex-shrink-0 w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] snap-start">
                            <div class="glass rounded-3xl p-8 h-full hover:glow-gold transition-all duration-300">
                                <!-- Rating -->
                                <div class="flex text-gold-400 mb-4">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                </div>
                                
                                <!-- Quote -->
                                <p class="text-gray-600 dark:text-gray-300 mb-6 italic">"I've bought multiple accessories from Zubeg. Every single item has been original and exactly as described. They've earned a customer for life!"</p>
                                
                                <!-- Author -->
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg">
                                        F
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-900 dark:text-white">Fatima Bello</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Kano, Nigeria</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slider Navigation -->
                    <div class="flex justify-center mt-8 gap-2">
                        <button id="prevTestimonial" class="p-3 rounded-xl bg-white dark:bg-dark-700 shadow-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button id="nextTestimonial" class="p-3 rounded-xl bg-white dark:bg-dark-700 shadow-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================== NEWSLETTER SECTION ==================== -->
        <section id="newsletter" class="py-20 lg:py-32 bg-white dark:bg-dark-900 relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute inset-0 bg-gradient-to-r from-gold-400/5 via-transparent to-gold-400/5"></div>
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl"></div>
            
            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="glass rounded-3xl p-8 lg:p-12 text-center reveal">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-gold flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                        Stay <span class="text-gradient-gold">Updated</span>
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 max-w-xl mx-auto">
                        Subscribe to get exclusive deals, new arrivals, and tech tips delivered to your inbox.
                    </p>
                    
                    <form id="newsletterForm" class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                        <div class="flex-1 relative">
                            <input type="text" 
                                name="name" 
                                id="subscriberName"
                                placeholder="Your Name" 
                                required 
                                class="w-full px-6 py-4 rounded-xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400">
                        </div>
                        <div class="flex-1 relative">
                            <input type="email" 
                                name="email" 
                                id="subscriberEmail"
                                placeholder="Your Email" 
                                required 
                                class="w-full px-6 py-4 rounded-xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400">
                        </div>
                        <button type="submit" 
                            id="subscribeBtn"
                            class="px-8 py-4 bg-gradient-gold rounded-xl text-white font-semibold btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <span id="subscribeBtnText">Subscribe</span>
                            <i id="subscribeBtnIcon" class="fas fa-paper-plane hidden"></i>
                            <i id="subscribeBtnSpinner" class="fas fa-spinner fa-spin hidden"></i>
                        </button>
                    </form>
                    
                    <!-- Error Message -->
                    <div id="newsletterError" class="hidden mt-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 max-w-lg mx-auto">
                        <p class="text-red-600 dark:text-red-400 font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-exclamation-circle"></i>
                            <span id="errorMessage">Something went wrong. Please try again.</span>
                        </p>
                    </div>
                    
                    <!-- Success Message -->
                    <div id="newsletterSuccess" class="hidden mt-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 max-w-lg mx-auto">
                        <p class="text-green-600 dark:text-green-400 font-medium flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            <span>🎉 Thank you for subscribing! Check your inbox for a welcome message.</span>
                        </p>
                    </div>
        
                    
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-6">
                        By subscribing, you agree to receive marketing communications from Zubeg Ideal Tech Hub.
                    </p>
                </div>
            </div>
        </section>

        <!-- ==================== GOOGLE REVIEW SECTION ==================== -->
        <section id="google-review" class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Love Our Service? <span class="text-gradient-gold">Share Your Experience</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8 max-w-xl mx-auto">
                    Your feedback helps us improve and helps others make informed decisions. We'd love to hear from you!
                </p>
                
                <a href="https://g.page/r/CXw0lfIyPvGWEBM/review" id="googleReviewBtn" class="inline-flex items-center justify-center px-8 py-4 bg-white dark:bg-dark-700 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 group border border-gray-100 dark:border-dark-600">
                    <svg class="w-8 h-8 mr-3" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-semibold text-lg group-hover:text-gold-500 transition-colors duration-300">Leave a Google Review</span>
                    <svg class="w-5 h-5 ml-2 text-gray-400 group-hover:text-gold-500 group-hover:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
        </section>
@endsection

@push('scripts')

<script>
    /**
    * ============================================
    * ZUBEG - HOMEPAGE SPECIFIC JAVASCRIPT
    * ============================================
    */

    /**
    * ==============================================
    * HERO SLIDER ENGINE
    * ==============================================
    * 
    * Features:
    *  - 6-second interval per slide
    *  - Smooth crossfade + subtle zoom transitions
    *  - Progress bar synced to interval
    *  - Dot navigation
    *  - Pause / play toggle
    *  - Touch swipe support (mobile)
    *  - Auto-updates when new images are added
    *    (polls the server every 30 seconds)
    *  - Fully responsive
    *  - Keyboard accessible
    */

    document.addEventListener('DOMContentLoaded', function () {

        // ── CONFIG ──────────────────────────────────
        const SLIDE_INTERVAL   = 6000;   // 6 seconds per slide
        const TRANSITION_MS    = 1200;   // crossfade duration (matches CSS)
        const POLL_INTERVAL    = 30000;  // check for new images every 30s
        const PROGRESS_STEP_MS = 50;     // progress bar update tick

        // ── DOM REFERENCES ──────────────────────────
        const track       = document.getElementById('heroSliderTrack');
        const dotsWrap    = document.getElementById('heroSliderDots');
        const progressBar = document.getElementById('heroProgressBar');
        const counter     = document.getElementById('heroSlideCounter');
        const toggleBtn   = document.getElementById('heroSliderToggle');
        const pauseIcon   = document.getElementById('heroPauseIcon');
        const playIcon    = document.getElementById('heroPlayIcon');
        const container   = document.getElementById('heroSliderContainer');

        if (!track) return; // bail if no slider on page

        // ── STATE ───────────────────────────────────
        let slides        = Array.from(track.querySelectorAll('.hero-slide'));
        let dots          = Array.from(dotsWrap.querySelectorAll('.hero-dot'));
        let current       = 0;
        let total         = slides.length;
        let isPaused      = false;
        let slideTimer    = null;
        let progressTimer = null;
        let progressValue = 0;
        let touchStartX   = 0;
        let touchEndX     = 0;

        // ── UTILITIES ───────────────────────────────

        /**
        * Transition effects — we cycle through four different
        * entrance animations to keep it visually engaging.
        */
        const effects = [
            // Fade + Scale up
            {
                enter:  'opacity-0 scale-95',
                active: 'opacity-100 scale-100',
                exit:   'opacity-0 scale-105'
            },
            // Slide from right
            {
                enter:  'opacity-0 translate-x-full',
                active: 'opacity-100 translate-x-0',
                exit:   'opacity-0 -translate-x-full'
            },
            // Slide from bottom
            {
                enter:  'opacity-0 translate-y-full',
                active: 'opacity-100 translate-y-0',
                exit:   'opacity-0 -translate-y-full'
            },
            // Rotate in
            {
                enter:  'opacity-0 rotate-12 scale-90',
                active: 'opacity-100 rotate-0 scale-100',
                exit:   'opacity-0 -rotate-12 scale-90'
            }
        ];

        /**
        * Remove all transition utility classes from a slide
        */
        function clearEffectClasses(slide) {
            const all = [
                'opacity-0', 'opacity-100',
                'scale-95', 'scale-100', 'scale-105',
                'translate-x-full', '-translate-x-full', 'translate-x-0',
                'translate-y-full', '-translate-y-full', 'translate-y-0',
                'rotate-12', '-rotate-12', 'rotate-0',
                'scale-90'
            ];
            slide.classList.remove(...all);
        }

        // ── CORE SLIDER LOGIC ───────────────────────

        /**
        * Show slide at given index
        */
        function goToSlide(index, direction = 'next') {
            if (total === 0) return;

            const prevIndex = current;
            current = ((index % total) + total) % total; // wrap around

            const effectIndex = current % effects.length;
            const effect = effects[effectIndex];

            slides.forEach((slide, i) => {
                clearEffectClasses(slide);

                if (i === current) {
                    // Entering slide
                    slide.classList.add(...effect.enter.split(' '));
                    slide.style.zIndex = '10';

                    // Force reflow then animate in
                    void slide.offsetWidth;
                    requestAnimationFrame(() => {
                        slide.classList.remove(...effect.enter.split(' '));
                        slide.classList.add(...effect.active.split(' '));
                    });
                } else if (i === prevIndex) {
                    // Exiting slide
                    slide.classList.add(...effect.exit.split(' '));
                    slide.style.zIndex = '5';
                } else {
                    // Hidden
                    slide.classList.add('opacity-0');
                    slide.style.zIndex = '1';
                }
            });

            // Update dots
            dots.forEach((dot, i) => {
                if (i === current) {
                    dot.classList.remove('bg-white/40', 'w-1.5', 'h-1.5', 'sm:w-2', 'sm:h-2');
                    dot.classList.add('bg-gold-400', 'w-4', 'h-1.5', 'sm:w-6', 'sm:h-2', 'rounded-full');
                } else {
                    dot.classList.remove('bg-gold-400', 'w-4', 'sm:w-6');
                    dot.classList.add('bg-white/40', 'w-1.5', 'h-1.5', 'sm:w-2', 'sm:h-2');
                }
            });

            // Update counter
            if (counter) {
                counter.textContent = `${current + 1} / ${total}`;
            }

            // Reset progress
            resetProgress();
        }

        function nextSlide() {
            goToSlide(current + 1, 'next');
        }

        function prevSlide() {
            goToSlide(current - 1, 'prev');
        }

        // ── PROGRESS BAR ────────────────────────────

        function resetProgress() {
            progressValue = 0;
            if (progressBar) {
                progressBar.style.transition = 'none';
                progressBar.style.width = '0%';
            }
        }

        function startProgress() {
            clearInterval(progressTimer);
            progressValue = 0;

            progressTimer = setInterval(() => {
                if (isPaused) return;

                progressValue += (PROGRESS_STEP_MS / SLIDE_INTERVAL) * 100;

                if (progressBar) {
                    progressBar.style.transition = `width ${PROGRESS_STEP_MS}ms linear`;
                    progressBar.style.width = Math.min(progressValue, 100) + '%';
                }
            }, PROGRESS_STEP_MS);
        }

        // ── AUTO-PLAY ───────────────────────────────

        function startAutoPlay() {
            stopAutoPlay();
            slideTimer = setInterval(() => {
                if (!isPaused) {
                    nextSlide();
                }
            }, SLIDE_INTERVAL);
            startProgress();
        }

        function stopAutoPlay() {
            clearInterval(slideTimer);
            clearInterval(progressTimer);
            slideTimer = null;
            progressTimer = null;
        }

        // ── PAUSE / PLAY TOGGLE ─────────────────────

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                isPaused = !isPaused;

                if (isPaused) {
                    pauseIcon.classList.add('hidden');
                    playIcon.classList.remove('hidden');
                    stopAutoPlay();
                } else {
                    playIcon.classList.add('hidden');
                    pauseIcon.classList.remove('hidden');
                    startAutoPlay();
                }
            });
        }

        // ── DOT NAVIGATION ──────────────────────────

        dots.forEach(dot => {
            dot.addEventListener('click', function () {
                const slideIndex = parseInt(this.dataset.slide, 10);
                goToSlide(slideIndex);
                // Reset autoplay timer so user has full 6s on new slide
                if (!isPaused) startAutoPlay();
            });
        });

        // ── TOUCH SWIPE SUPPORT ─────────────────────

        if (container) {
            container.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            container.addEventListener('touchend', function (e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, { passive: true });
        }

        function handleSwipe() {
            const diff = touchStartX - touchEndX;
            const threshold = 50; // minimum swipe distance

            if (Math.abs(diff) < threshold) return;

            if (diff > 0) {
                // Swipe left → next
                nextSlide();
            } else {
                // Swipe right → prev
                prevSlide();
            }

            if (!isPaused) startAutoPlay();
        }

        // ── KEYBOARD NAVIGATION ─────────────────────

        document.addEventListener('keydown', function (e) {
            // Only respond when slider is in viewport
            if (!isElementInViewport(container)) return;

            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                nextSlide();
                if (!isPaused) startAutoPlay();
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                prevSlide();
                if (!isPaused) startAutoPlay();
            } else if (e.key === ' ' || e.key === 'p') {
                // Space or P to toggle pause
                if (toggleBtn) toggleBtn.click();
            }
        });

        function isElementInViewport(el) {
            if (!el) return false;
            const rect = el.getBoundingClientRect();
            return (
                rect.top < window.innerHeight &&
                rect.bottom > 0 &&
                rect.left < window.innerWidth &&
                rect.right > 0
            );
        }

        // ── PAUSE ON TAB HIDDEN ─────────────────────

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopAutoPlay();
            } else if (!isPaused) {
                startAutoPlay();
            }
        });

        // ── PAUSE ON HOVER (desktop) ────────────────

        if (container) {
            container.addEventListener('mouseenter', function () {
                if (!isPaused) {
                    clearInterval(slideTimer);
                    clearInterval(progressTimer);
                }
            });

            container.addEventListener('mouseleave', function () {
                if (!isPaused) {
                    startAutoPlay();
                }
            });
        }

        // ── DYNAMIC IMAGE POLLING ───────────────────
        //
        // Polls the server every 30 seconds for new images.
        // When new images are found, they are seamlessly
        // appended to the slider without disrupting playback.
        //

        let knownFiles = new Set();

        // Record initial files
        slides.forEach(slide => {
            const img = slide.querySelector('img');
            if (img) knownFiles.add(img.getAttribute('src'));
        });

        async function pollForNewImages() {
            try {
                const response = await fetch('/api/hero-images', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) return;

                const data = await response.json();
                // data.images = [ { src: '/images/file.jpg', name: 'file' }, ... ]

                if (!data.images || !Array.isArray(data.images)) return;

                let hasNew = false;

                data.images.forEach(imgData => {
                    if (!knownFiles.has(imgData.src)) {
                        // New image detected — add it to slider
                        knownFiles.add(imgData.src);
                        addNewSlide(imgData.src, imgData.name);
                        hasNew = true;
                    }
                });

                if (hasNew) {
                    // Refresh references
                    slides = Array.from(track.querySelectorAll('.hero-slide'));
                    total  = slides.length;

                    // Rebuild dots
                    rebuildDots();

                    // Update counter
                    if (counter) {
                        counter.textContent = `${current + 1} / ${total}`;
                    }
                }
            } catch (err) {
                // Silently fail — don't disrupt user experience
                console.debug('Hero slider poll error:', err);
            }
        }

        function addNewSlide(src, name) {
            const newIndex = total; // will be total before increment

            const slideEl = document.createElement('div');
            slideEl.className = 'hero-slide absolute inset-0 flex items-center justify-center opacity-0 transition-all duration-[1200ms]';
            slideEl.dataset.index = newIndex;

            slideEl.innerHTML = `
                <img
                    src="${src}"
                    alt="${name}"
                    class="w-full h-full object-cover"
                    loading="lazy"
                />
                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-3 sm:p-4">
                    <p class="text-white text-xs sm:text-sm font-semibold truncate capitalize tracking-wide">
                        ${name}
                    </p>
                </div>
            `;

            track.appendChild(slideEl);
        }

        function rebuildDots() {
            dotsWrap.innerHTML = '';

            for (let i = 0; i < total; i++) {
                const dot = document.createElement('button');
                dot.className = `hero-dot rounded-full transition-all duration-300 hover:bg-white/70 focus:outline-none ${
                    i === current
                        ? 'bg-gold-400 w-4 h-1.5 sm:w-6 sm:h-2'
                        : 'bg-white/40 w-1.5 h-1.5 sm:w-2 sm:h-2'
                }`;
                dot.dataset.slide = i;
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);

                dot.addEventListener('click', function () {
                    const idx = parseInt(this.dataset.slide, 10);
                    goToSlide(idx);
                    if (!isPaused) startAutoPlay();
                });

                dotsWrap.appendChild(dot);
            }

            // Refresh dots array
            dots = Array.from(dotsWrap.querySelectorAll('.hero-dot'));
        }

        // Start polling
        setInterval(pollForNewImages, POLL_INTERVAL);

        // ── INITIALISE ──────────────────────────────

        if (total > 0) {
            // Show first slide immediately
            slides[0].classList.add('opacity-100');
            slides[0].style.zIndex = '10';

            // Activate first dot
            if (dots[0]) {
                dots[0].classList.remove('bg-white/40', 'w-1.5', 'h-1.5', 'sm:w-2', 'sm:h-2');
                dots[0].classList.add('bg-gold-400', 'w-4', 'h-1.5', 'sm:w-6', 'sm:h-2');
            }

            // Start autoplay
            if (total > 1) {
                startAutoPlay();
            }
        }

    }); // end DOMContentLoaded

    (function() {
        'use strict';

        // ==================== DOM ELEMENTS ====================
        
        const floatingWhatsApp = document.getElementById('floatingWhatsApp');
        const testimonialsSlider = document.getElementById('testimonialsSlider');
        const prevTestimonialBtn = document.getElementById('prevTestimonial');
        const nextTestimonialBtn = document.getElementById('nextTestimonial');
        const newsletterForm = document.getElementById('newsletterForm');
        const preloader = document.getElementById('preloader');

        // ==================== FLOATING WHATSAPP ====================
        
        function handleFloatingWhatsAppVisibility() {
            if (!floatingWhatsApp) return;
            
            const scrollY = window.scrollY;
            
            if (scrollY > 300) {
                floatingWhatsApp.classList.remove('scale-0');
                floatingWhatsApp.classList.add('scale-100');
            } else {
                floatingWhatsApp.classList.add('scale-0');
                floatingWhatsApp.classList.remove('scale-100');
            }
        }

        if (floatingWhatsApp) {
            window.addEventListener('scroll', throttle(handleFloatingWhatsAppVisibility, 100));
        }

        // ==================== TESTIMONIALS SLIDER ====================
        
        let testimonialAutoScroll;

        function getTestimonialScrollAmount() {
            if (!testimonialsSlider) return 320;
            
            const firstCard = testimonialsSlider.querySelector('.flex-shrink-0');
            if (firstCard) {
                return firstCard.offsetWidth + 24; // card width + gap
            }
            return 320;
        }

        function prevTestimonial() {
            if (!testimonialsSlider) return;
            
            testimonialsSlider.scrollBy({
                left: -getTestimonialScrollAmount(),
                behavior: 'smooth'
            });
        }

        function nextTestimonial() {
            if (!testimonialsSlider) return;
            
            testimonialsSlider.scrollBy({
                left: getTestimonialScrollAmount(),
                behavior: 'smooth'
            });
        }

        function startTestimonialAutoScroll() {
            if (!testimonialsSlider) return;
            
            testimonialAutoScroll = setInterval(() => {
                const maxScrollLeft = testimonialsSlider.scrollWidth - testimonialsSlider.clientWidth;
                
                if (testimonialsSlider.scrollLeft >= maxScrollLeft - 10) {
                    testimonialsSlider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    nextTestimonial();
                }
            }, 5000);
        }

        function stopTestimonialAutoScroll() {
            clearInterval(testimonialAutoScroll);
        }

        // Initialize testimonials
        if (testimonialsSlider) {
            if (prevTestimonialBtn) {
                prevTestimonialBtn.addEventListener('click', prevTestimonial);
            }
            
            if (nextTestimonialBtn) {
                nextTestimonialBtn.addEventListener('click', nextTestimonial);
            }
            
            // Auto-scroll
            startTestimonialAutoScroll();
            
            // Pause on hover
            testimonialsSlider.addEventListener('mouseenter', stopTestimonialAutoScroll);
            testimonialsSlider.addEventListener('mouseleave', startTestimonialAutoScroll);
            
            // Pause when page is hidden
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopTestimonialAutoScroll();
                } else {
                    startTestimonialAutoScroll();
                }
            });
        }

        // ==================== NEWSLETTER FORM ====================
        
        async function handleNewsletterSubmit(e) {
            e.preventDefault();
            
            const form = e.target;
            const nameInput = document.getElementById('subscriberName');
            const emailInput = document.getElementById('subscriberEmail');
            const submitBtn = document.getElementById('subscribeBtn');
            const btnText = document.getElementById('subscribeBtnText');
            const btnIcon = document.getElementById('subscribeBtnIcon');
            const btnSpinner = document.getElementById('subscribeBtnSpinner');
            const successDiv = document.getElementById('newsletterSuccess');
            const errorDiv = document.getElementById('newsletterError');
            const errorMessage = document.getElementById('errorMessage');
            
            const name = nameInput?.value.trim();
            const email = emailInput?.value.trim();
            
            // Reset messages
            if (successDiv) successDiv.classList.add('hidden');
            if (errorDiv) errorDiv.classList.add('hidden');
            
            // Validate
            if (!name || !email) {
                showNewsletterError('Please fill in all fields.');
                return;
            }
            
            if (!isValidEmail(email)) {
                showNewsletterError('Please enter a valid email address.');
                return;
            }
            
            // Show loading state
            if (submitBtn) submitBtn.disabled = true;
            if (btnText) btnText.textContent = 'Subscribing...';
            if (btnIcon) btnIcon.classList.add('hidden');
            if (btnSpinner) btnSpinner.classList.remove('hidden');
            
            try {
                const result = await apiCall('/subscribers', 'POST', { name, email });
                
                if (result.success) {
                    showNewsletterSuccess();
                    form.reset();
                    
                    // Track event (if analytics available)
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'newsletter_signup', {
                            'event_category': 'engagement',
                            'event_label': 'Newsletter'
                        });
                    }
                } else {
                    showNewsletterError(result.message || 'Failed to subscribe. Please try again.');
                }
                
            } catch (error) {
                console.error('Newsletter subscription error:', error);
                showNewsletterError(error.message || 'Network error. Please try again.');
            } finally {
                // Reset button state
                if (submitBtn) submitBtn.disabled = false;
                if (btnText) btnText.textContent = 'Subscribe';
                if (btnSpinner) btnSpinner.classList.add('hidden');
                if (btnIcon) btnIcon.classList.remove('hidden');
            }
        }

        function showNewsletterSuccess() {
            const successDiv = document.getElementById('newsletterSuccess');
            const errorDiv = document.getElementById('newsletterError');
            
            if (errorDiv) errorDiv.classList.add('hidden');
            if (successDiv) {
                successDiv.classList.remove('hidden');
                successDiv.classList.add('animate-fade-in');
                
                // Auto-hide after 10 seconds
                setTimeout(() => {
                    successDiv.classList.add('hidden');
                }, 10000);
            }
        }

        function showNewsletterError(message) {
            const successDiv = document.getElementById('newsletterSuccess');
            const errorDiv = document.getElementById('newsletterError');
            const errorMessage = document.getElementById('errorMessage');
            
            if (successDiv) successDiv.classList.add('hidden');
            if (errorMessage) errorMessage.textContent = message;
            if (errorDiv) {
                errorDiv.classList.remove('hidden');
                errorDiv.classList.add('animate-shake');
                setTimeout(() => errorDiv.classList.remove('animate-shake'), 500);
            }
        }

        // Initialize newsletter form
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', handleNewsletterSubmit);
        }

        // Real-time email validation
        const subscriberEmail = document.getElementById('subscriberEmail');
        if (subscriberEmail) {
            subscriberEmail.addEventListener('blur', async function() {
                const email = this.value.trim();
                
                if (!email || !isValidEmail(email)) return;
                
                try {
                    const result = await apiCall('/subscribers/check-email', 'POST', { email });
                    
                    if (result.exists) {
                        this.classList.add('border-yellow-500');
                        this.classList.remove('border-gray-200', 'dark:border-dark-600');
                        showNewsletterError('This email is already subscribed!');
                    } else {
                        this.classList.remove('border-yellow-500');
                        this.classList.add('border-gray-200', 'dark:border-dark-600');
                    }
                } catch (error) {
                    // Silently fail - not critical
                    console.error('Email check error:', error);
                }
            });
        }

        // ==================== PRODUCT CARD 3D EFFECTS ====================
        
        function initProductCardEffects() {
            const productCards = document.querySelectorAll('#featuredProducts > div');
            
            productCards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 20;
                    const rotateY = (centerX - x) / 20;
                    
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0)';
                });
            });
        }

        // ==================== PRELOADER ====================
        
        function hidePreloader() {
            if (preloader) {
                preloader.classList.add('opacity-0');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }
        }

        // ==================== LAZY LOADING ====================
        
        function initLazyLoading() {
            const lazyImages = document.querySelectorAll('img[loading="lazy"]');
            
            if ('IntersectionObserver' in window && lazyImages.length > 0) {
                const imageObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.classList.add('loaded');
                            imageObserver.unobserve(img);
                        }
                    });
                });
                
                lazyImages.forEach(img => imageObserver.observe(img));
            }
        }

        // ==================== REDUCED MOTION ====================
        
        function handleReducedMotion() {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            
            if (prefersReducedMotion) {
                document.documentElement.style.setProperty('--animation-duration', '0.01ms');
                stopTestimonialAutoScroll();
            }
        }

        // ==================== LOAD FEATURED PRODUCTS ====================
        
        async function loadFeaturedProducts() {
            const container = document.getElementById('featuredProducts');
            if (!container) return;
            
            try {
                const products = await apiCall('/products');
                
                // Get first 6 products
                const featured = products.slice(0, 6);
                
                if (featured.length === 0) {
                    container.innerHTML = `
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-4 opacity-50"></i>
                            <p>No products available</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = featured.map(product => createProductCard(product)).join('');
                
                // Initialize effects after rendering
                initProductCardEffects();
                initWishlistButtons();
                
            } catch (error) {
                console.error('Failed to load products:', error);
                container.innerHTML = `
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <i class="fas fa-exclamation-circle text-4xl mb-4 opacity-50"></i>
                        <p>Failed to load products</p>
                        <button onclick="loadFeaturedProducts()" class="mt-4 px-4 py-2 bg-gold-500 text-white rounded-lg">
                            Try Again
                        </button>
                    </div>
                `;
            }
        }

        function createProductCard(product) {
            const imageUrl = product.primary_image || 'https://via.placeholder.com/400x300?text=No+Image';
            const conditionBadge = product.condition === 'new' 
                ? '<span class="px-2 py-1 rounded-full bg-green-500 text-white text-xs font-semibold">New</span>'
                : product.condition === 'uk-used'
                ? '<span class="px-2 py-1 rounded-full bg-blue-500 text-white text-xs font-semibold">UK Used</span>'
                : '<span class="px-2 py-1 rounded-full bg-purple-500 text-white text-xs font-semibold">Refurbished</span>';
            
            const specsHTML = product.ram && product.storage 
                ? `<p class="text-xs text-gray-500 dark:text-gray-400">${product.ram} • ${product.storage}</p>` 
                : '';
            
            return `
                <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 border border-gray-100 dark:border-dark-600">
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 z-10">
                        ${conditionBadge}
                    </div>
                    
                    <!-- Wishlist Button -->
                    <button class="wishlist-btn absolute top-4 right-4 z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300" data-id="${product.id}">
                        <svg class="w-5 h-5 text-gray-400 hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                    
                    <!-- Product Image -->
                    <a href="/products/${product.id}" class="block relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover img-zoom" loading="lazy" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                    </a>
                    
                    <!-- Product Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full capitalize">${product.category}</span>
                            <span class="text-xs text-gray-400">${product.brand}</span>
                        </div>
                        
                        <a href="/products/${product.id}">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">${product.name}</h3>
                        </a>
                        
                        ${specsHTML}
                        
                        <!-- Stock Status -->
                        <p class="text-xs ${product.stock > 0 ? 'text-green-500' : 'text-red-500'} mb-3">
                            ${product.stock > 0 ? `<i class="fas fa-check-circle mr-1"></i>In Stock` : `<i class="fas fa-times-circle mr-1"></i>Out of Stock`}
                        </p>
                        
                        <!-- Price & CTA -->
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-gradient-gold">${formatPrice(product.price)}</span>
                            <a href="/products/${product.id}" class="p-3 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-white hover:shadow-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            `;
        }

        // Expose for retry button
        window.loadFeaturedProducts = loadFeaturedProducts;

        // ==================== CONSOLE BRANDING ====================
        
        function showConsoleBranding() {
            console.log(
                '%c🚀 Zubeg Ideal Tech Hub',
                'font-size: 24px; font-weight: bold; color: #D4AF37; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);'
            );
            console.log(
                '%cThe best place to buy trusted devices at cheaper rate',
                'font-size: 14px; color: #666;'
            );
            console.log(
                '%c💬 WhatsApp: +234 905 175 6261',
                'font-size: 12px; color: #25D366;'
            );
        }

        // ==================== INITIALIZE ====================
        
        function init() {
            handleFloatingWhatsAppVisibility();
            initLazyLoading();
            handleReducedMotion();
            loadFeaturedProducts();
            showConsoleBranding();
            
            console.log('✅ Zubeg Homepage initialized!');
        }

        // Run on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }

        // Hide preloader on full page load
        window.addEventListener('load', hidePreloader);

    })();
</script>
@endpush


