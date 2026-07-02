<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Zubeg Ideal Tech Hub - The best place to buy trusted devices at cheaper rate. Laptops, Phones, and Accessories.">
    <title>Zubeg Ideal Tech Hub | Premium Tech Devices</title>
    
    <!-- Tailwind CSS CDN -->
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

     <!-- ==================== FAVICON / SHORTCUT ICON ==================== -->
    
    <!-- Option A: If your file is favicon.ico in the public folder -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Option B: If your file is a PNG -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <!-- Option C: If your file is inside assets/images folder -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}">

    <!-- ==================== FULL FAVICON SET (RECOMMENDED) ==================== -->
    <!-- For best compatibility across all devices and browsers -->
    
    <!-- Standard favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    
    <!-- Apple Touch Icon (for iPhone/iPad home screen) -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">
    
    <!-- Android Chrome -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/android-chrome-192x192.png') }}">
    
    <!-- Microsoft Tile -->
    <meta name="msapplication-TileImage" content="{{ asset('assets/images/favicon-144x144.png') }}">
    <meta name="msapplication-TileColor" content="#D4AF37">
    
    <!-- Theme Color (browser address bar color on mobile) -->
    <meta name="theme-color" content="#D4AF37">
    
    <!-- Google Fonts - Inter & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#FBF7E4',
                            100: '#F7ECBF',
                            200: '#F0DC8A',
                            300: '#E8CA55',
                            400: '#D4AF37',
                            500: '#C9A227',
                            600: '#A88620',
                            700: '#876A1A',
                            800: '#655013',
                            900: '#44360D',
                        },
                        dark: {
                            900: '#0A0A0B',
                            800: '#121214',
                            700: '#1A1A1D',
                            600: '#242428',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'shimmer': 'shimmer 2s linear infinite',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(212, 175, 55, 0.3)' },
                            '100%': { boxShadow: '0 0 40px rgba(212, 175, 55, 0.6)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideDown: {
                            '0%': { opacity: '0', transform: 'translateY(-10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.9)' },
                            '100%': { opacity: '1', transform: 'scale(1)' },
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' },
                        },
                    },
                    backgroundImage: {
                        'gradient-gold': 'linear-gradient(135deg, #D4AF37 0%, #F7DC6F 50%, #D4AF37 100%)',
                        'gradient-gold-dark': 'linear-gradient(135deg, #C9A227 0%, #D4AF37 50%, #A88620 100%)',
                        'shimmer-gold': 'linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.4), transparent)',
                    },
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .dark ::-webkit-scrollbar-track {
            background: #1A1A1D;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #D4AF37, #C9A227);
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #C9A227, #A88620);
        }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(26, 26, 29, 0.8);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        /* Gold text gradient */
        .text-gradient-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F7DC6F 50%, #C9A227 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Gold border gradient */
        .border-gradient-gold {
            border: 2px solid transparent;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #D4AF37, #F7DC6F, #C9A227) border-box;
        }
        .dark .border-gradient-gold {
            background: linear-gradient(#1A1A1D, #1A1A1D) padding-box,
                        linear-gradient(135deg, #D4AF37, #F7DC6F, #C9A227) border-box;
        }

        /* Shimmer effect */
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.3), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s linear infinite;
        }

        /* Gold glow */
        .glow-gold {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
        }
        .glow-gold-strong {
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.5);
        }

        /* 3D Card effect */
        .card-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
        }
        .card-3d:hover {
            transform: translateY(-10px) rotateX(5deg);
        }

        /* Smooth image zoom */
        .img-zoom {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .img-zoom:hover {
            transform: scale(1.05);
        }

        /* Button shine effect */
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        .btn-shine:hover::before {
            left: 100%;
        }

        /* Parallax layers */
        .parallax-slow {
            transform: translateZ(-1px) scale(2);
        }

        /* Hide scrollbar for testimonials */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Reveal animation classes */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stagger children */
        .stagger-children > * {
            opacity: 0;
            transform: translateY(20px);
        }
        .stagger-children.active > *:nth-child(1) { transition-delay: 0.1s; }
        .stagger-children.active > *:nth-child(2) { transition-delay: 0.2s; }
        .stagger-children.active > *:nth-child(3) { transition-delay: 0.3s; }
        .stagger-children.active > *:nth-child(4) { transition-delay: 0.4s; }
        .stagger-children.active > *:nth-child(5) { transition-delay: 0.5s; }
        .stagger-children.active > *:nth-child(6) { transition-delay: 0.6s; }
        .stagger-children.active > * {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hero background pattern */
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 40% 80%, rgba(212, 175, 55, 0.05) 0%, transparent 30%);
        }
        .dark .hero-pattern {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 40% 80%, rgba(212, 175, 55, 0.08) 0%, transparent 30%);
        }

        /* Floating particles */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(212, 175, 55, 0.6);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        .faq-answer {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 300ms ease, padding 300ms ease;
            padding-top: 0;
            padding-bottom: 0;
        }

        .faq-answer.open {
            grid-template-rows: 1fr;
            padding-top: 0;
            padding-bottom: 1.5rem;
        }

        .faq-answer > p {
            overflow: hidden;
            /* Prevents content from being visible during collapse */
            min-height: 0;
        }

        .faq-icon {
            transition: transform 300ms ease;
        }

        .faq-icon.rotated {
            transform: rotate(180deg) !important;
        }
    </style>
</head>

<body class="font-sans antialiased bg-white dark:bg-dark-900 text-gray-900 dark:text-white transition-colors duration-500">
    
    <!-- ==================== NAVIGATION ==================== -->
    <nav id="navbar" class="fixed top-0 left-0 lg:py-0 right-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass rounded-2xl lg:mt-1 mt-4 px-6 pb-4 pt-1 flex items-center justify-between shadow">
                
                <!-- Logo -->
                <a href="{{ route('homepage') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:glow-gold transition-all duration-300 overflow-hidden">
                        <img src="{{ asset('images/Copilot_20251124_133556.png') }}" alt="Zubeg Logo" class="w-full h-full object-contain">
                    </div>
                   <div class="hidden sm:block"> <h1 class="text-lg font-bold text-gradient-gold">Zubeg</h1> <p class="text-xs text-gray-500 dark:text-gray-400 -mt-1">Ideal Tech Hub</p> </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('homepage') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        Home
                    </a>
                    <a href="{{ route('products') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        Products
                    </a>

                     <a href="{{ route('events.index') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 relative">
                        Events
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full notification-dot"></span>
                    </a>
                    <a href="{{ route('contact') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        Contact
                    </a>

                     @auth
                        <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                            Logout
                        </a>
                        <span><a href="{{ route('admin.dashboard') }}"> {{ Auth::user()->name }}</a></span>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                     @else
                        <a href="{{ route('login') }}" class="nav-link px-4 py-2 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">ADMIN</a>
                    @endauth
                </div>

                <!-- Right Section -->
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle" class="p-3 rounded-xl bg-gray-100 dark:bg-dark-700 hover:bg-gray-200 dark:hover:bg-dark-600 transition-all duration-300 group" aria-label="Toggle dark mode">
                        <!-- Sun Icon -->
                        <svg class="w-5 h-5 text-gold-500 hidden dark:block group-hover:rotate-45 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <!-- Moon Icon -->
                        <svg class="w-5 h-5 text-gray-600 block dark:hidden group-hover:-rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                    </button>

                    <!-- WhatsApp CTA -->
                    <a href="https://wa.me/2349051756261?text=Hello%2C%20I%27m%20interested%20in%20your%20products" target="_blank" class="hidden sm:flex items-center space-x-2 px-5 py-3 bg-gradient-gold rounded-xl text-white font-semibold text-sm btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>Chat Now</span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="lg:hidden p-3 rounded-xl bg-gray-100 dark:bg-dark-700 hover:bg-gray-200 dark:hover:bg-dark-600 transition-all duration-300" aria-label="Toggle menu">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" id="menuIconOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-300 hidden" id="menuIconClose" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="lg:hidden hidden glass rounded-2xl mt-2 p-4 shadow-lg animate-slide-down">
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('homepage') }}" class="px-4 py-3 rounded-xl text-sm font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/20 transition-all duration-300">
                        Home
                    </a>
                    <a href="{{ route('products') }}" class="px-4 py-3 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        Products
                    </a>
                    <a href="{{ route('events.index') }}" class="px-4 py-3 rounded-xl text-sm font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/20 transition-all duration-300 flex items-center justify-between">
                        Events
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                    </a>
                    <a href="{{route('contact')}}" class="px-4 py-3 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gold-500 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        Contact
                    </a>
                    <a href="https://wa.me/2349051756261?text=Hello%2C%20I%27m%20interested%20in%20your%20products" target="_blank" class="flex items-center justify-center space-x-2 px-5 py-3 bg-gradient-gold rounded-xl text-white font-semibold text-sm mt-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>Chat on WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>


    <main class="py-4">
        @yield('content')
    </main>

 <!-- ==================== FOOTER ==================== -->
    <footer class="bg-gray-900 dark:bg-dark-900 pt-20 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                
                <!-- Brand Column -->
                <div class="lg:col-span-1">
                    <a href="{{ route('homepage') }}" class="flex items-center space-x-3 mb-6 group">
                        <div class="w-12 h-12 rounded-xl bg-gradient-gold flex items-center justify-center shadow-lg group-hover:glow-gold transition-all duration-300 overflow-hidden">
                            <img src="{{ asset('images/Copilot_20251124_133556.png') }}" alt="Zubeg Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gradient-gold">Zubeg</h3>
                            <p class="text-xs text-gray-400 -mt-1">Ideal Tech Hub</p>
                        </div>
                    </a>
                    <p class="text-gray-400 mb-6">
                        The best place to buy trusted devices at cheaper rate. What you order is what you get.
                    </p>
                    
                    <!-- Social Links -->
                    <div class="flex space-x-4">
                        <a href="https://www.instagram.com/zubeg_ideal_tech_hub" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-gold flex items-center justify-center transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-gold flex items-center justify-center transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>

                        <a href="https://www.facebook.com/people/Zubeg-techbro-with-vibes/61552373290240/" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-gold flex items-center justify-center transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/channel/UCOdle8fy3zWRaAGbtgbSQoA" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-gold flex items-center justify-center transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gradient-gold flex items-center justify-center transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Quick Links</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('homepage') }}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('products') }}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>All Products</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('events.index') }}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Event</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('products', ['category' => 'phones'])}}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Phones</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('products', ['category' => 'accessories'])}}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Accessories</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('contact')}}" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Support</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('contact') }}#FAQStart" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>FAQ</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Shipping Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Return Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Privacy Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-400 hover:text-gold-400 transition-colors duration-300 flex items-center group">
                                <svg class="w-4 h-4 mr-2 opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span>Terms of Service</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-6">Contact Us</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-gold flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Phone / WhatsApp</p>
                                <a href="tel:+2349051756261" class="text-white hover:text-gold-400 transition-colors duration-300 font-medium">+234 905 175 6261</a>
                            </div>
                        </li>
                        <li class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-gold flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Email</p>
                                <a href="mailto:zubegenterprise@gmail.com" class="text-white hover:text-gold-400 transition-colors duration-300 font-medium">zubegenterprise@gmail.com</a>
                            </div>
                        </li>
                        <li class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-gradient-gold flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Location</p>
                                <p class="text-white font-medium">Umuahia,Lagos, Nigeria</p>
                            </div>
                        </li>
                    </ul>
                    
                    <!-- WhatsApp CTA -->
                    <a href="https://wa.me/2349051756261?text=Hello%2C%20I%27m%20interested%20in%20your%20products" target="_blank" class="mt-6 inline-flex items-center justify-center w-full px-6 py-3 bg-gradient-gold rounded-xl text-white font-semibold btn-shine hover:glow-gold transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>Chat on WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <p class="text-gray-400 text-sm text-center md:text-left">
                        © <span id="currentYear"></span> Zubeg Ideal Tech Hub. All rights reserved.
                    </p>
                    <div class="flex items-center space-x-6">
                        <a href="#" class="text-gray-400 hover:text-gold-400 text-sm transition-colors duration-300">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-gold-400 text-sm transition-colors duration-300">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-gold-400 text-sm transition-colors duration-300">Cookies</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== FLOATING WHATSAPP BUTTON ==================== -->
    <a href="https://wa.me/2349051756261?text=Hello%2C%20I%27m%20interested%20in%20your%20products" target="_blank" id="floatingWhatsApp" class="fixed bottom-6 right-6 z-50 w-16 h-16 bg-green-500 rounded-full flex items-center justify-center shadow-2xl hover:bg-green-600 hover:scale-110 transition-all duration-300 group">
        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
        <!-- Tooltip -->
        <span class="absolute right-full mr-4 px-4 py-2 bg-gray-900 text-white text-sm rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap shadow-lg">
            Chat with us!
        </span>
        <!-- Pulse Effect -->
        <span class="absolute inset-0 rounded-full bg-green-500 animate-ping opacity-25"></span>
    </a>

    <!-- ==================== BACK TO TOP BUTTON ==================== -->
    <button id="backToTop" class="fixed bottom-6 left-6 z-50 w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-2xl opacity-0 invisible hover:glow-gold hover:scale-110 transition-all duration-300">
        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>


    <script>
    /**
     * ============================================
     * ZUBEG - GLOBAL/SHARED JAVASCRIPT
     * Functions used on ALL pages
     * ============================================
     */

        (function() {
            'use strict';

            // ==================== UTILITY FUNCTIONS ====================
            
            window.debounce = function(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            };

            window.throttle = function(func, limit) {
                let inThrottle;
                return function(...args) {
                    if (!inThrottle) {
                        func.apply(this, args);
                        inThrottle = true;
                        setTimeout(() => inThrottle = false, limit);
                    }
                };
            };

            window.formatPrice = function(price) {
                return '₦' + parseFloat(price || 0).toLocaleString('en-NG');
            };

            window.formatNumber = function(num) {
                return parseFloat(num || 0).toLocaleString('en-NG');
            };

            window.formatDate = function(dateString) {
                return new Date(dateString).toLocaleDateString('en-GB', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
            };

            window.isValidEmail = function(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            };

            window.getUniqueValues = function(arr, key) {
                return [...new Set(arr.map(item => item[key]))].filter(Boolean);
            };

            window.getCSRFToken = function() {
                return document.querySelector('meta[name="csrf-token"]')?.content || '';
            };

            // ==================== API HELPER ====================
            
            window.apiCall = async function(endpoint, method = 'GET', data = null) {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCSRFToken()
                    }
                };

                if (data && ['POST', 'PUT', 'PATCH'].includes(method)) {
                    options.body = JSON.stringify(data);
                }

                const response = await fetch(`/api${endpoint}`, options);
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Request failed');
                }

                return result;
            };

            // ==================== DOM ELEMENTS ====================
            
            const darkModeToggle = document.getElementById('darkModeToggle');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIconOpen = document.getElementById('menuIconOpen');
            const menuIconClose = document.getElementById('menuIconClose');
            const navbar = document.getElementById('navbar');
            const backToTopBtn = document.getElementById('backToTop');
            const currentYearSpan = document.getElementById('currentYear');

            // ==================== DARK MODE ====================
            
            function initDarkMode() {
                const savedMode = localStorage.getItem('darkMode');
                const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (savedMode === 'true' || (savedMode === null && systemPrefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }

            window.toggleDarkMode = function() {
                document.documentElement.classList.toggle('dark');
                const isDark = document.documentElement.classList.contains('dark');
                localStorage.setItem('darkMode', isDark);

                if (darkModeToggle) {
                    darkModeToggle.classList.add('scale-90');
                    setTimeout(() => darkModeToggle.classList.remove('scale-90'), 150);
                }
            };

            // Initialize immediately
            initDarkMode();

            if (darkModeToggle) {
                darkModeToggle.addEventListener('click', toggleDarkMode);
            }

            // ==================== MOBILE MENU ====================
            
            window.closeMobileMenu = function() {
                if (!mobileMenu) return;
                mobileMenu.classList.add('hidden');
                if (menuIconOpen) menuIconOpen.classList.remove('hidden');
                if (menuIconClose) menuIconClose.classList.add('hidden');
                document.body.style.overflow = '';
            };

            function toggleMobileMenu() {
                if (!mobileMenu) return;

                const isOpen = !mobileMenu.classList.contains('hidden');

                if (isOpen) {
                    closeMobileMenu();
                } else {
                    mobileMenu.classList.remove('hidden');
                    if (menuIconOpen) menuIconOpen.classList.add('hidden');
                    if (menuIconClose) menuIconClose.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }
            }

            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', toggleMobileMenu);
            }

            // Close on outside click
            document.addEventListener('click', (e) => {
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    if (!mobileMenu.contains(e.target) && !mobileMenuBtn?.contains(e.target)) {
                        closeMobileMenu();
                    }
                }
            });

            // Close on resize
            window.addEventListener('resize', debounce(() => {
                if (window.innerWidth >= 1024) closeMobileMenu();
            }, 250));

            // ==================== SCROLL EFFECTS ====================
            
            function handleScrollEffects() {
                const scrollY = window.scrollY;

                // Navbar
                if (navbar) {
                    if (scrollY > 100) {
                        navbar.classList.add('py-2', 'shadow-lg');
                        navbar.classList.remove('py-4');
                    } else {
                        navbar.classList.remove('py-2', 'shadow-lg');
                        navbar.classList.add('py-4');
                    }
                }

                // Back to top
                if (backToTopBtn) {
                    if (scrollY > 500) {
                        backToTopBtn.classList.remove('opacity-0', 'invisible');
                        backToTopBtn.classList.add('opacity-100', 'visible');
                    } else {
                        backToTopBtn.classList.add('opacity-0', 'invisible');
                        backToTopBtn.classList.remove('opacity-100', 'visible');
                    }
                }
            }

            window.addEventListener('scroll', throttle(handleScrollEffects, 100));

            if (backToTopBtn) {
                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // ==================== SCROLL REVEAL ====================
            
            window.initScrollReveal = function() {
                const revealElements = document.querySelectorAll('.reveal, .stagger-children');
                if (revealElements.length === 0) return;

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                        }
                    });
                }, { threshold: 0.1 });

                revealElements.forEach(el => observer.observe(el));
            };

            // ==================== SMOOTH SCROLL ====================
            
            function initSmoothScroll() {
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const href = this.getAttribute('href');
                        if (href === '#' || href === '#!') return;

                        const target = document.querySelector(href);
                        if (target) {
                            e.preventDefault();
                            closeMobileMenu();

                            const navbarHeight = navbar?.offsetHeight || 80;
                            const targetPosition = target.getBoundingClientRect().top + window.scrollY - navbarHeight - 20;

                            window.scrollTo({ top: targetPosition, behavior: 'smooth' });
                        }
                    });
                });
            }

            // ==================== TOAST NOTIFICATION ====================
            
            window.showToast = function(message, type = 'success') {
                const toast = document.getElementById('toast');
                const toastIcon = document.getElementById('toastIcon');
                const toastMessage = document.getElementById('toastMessage');

                if (!toast || !toastMessage) return;

                toastMessage.textContent = message;

                if (toastIcon) {
                    const icons = {
                        success: 'fas fa-check-circle text-green-500',
                        error: 'fas fa-exclamation-circle text-red-500',
                        warning: 'fas fa-exclamation-triangle text-yellow-500',
                        info: 'fas fa-info-circle text-blue-500'
                    };
                    toastIcon.className = icons[type] || icons.success;
                }

                toast.classList.add('active');
                setTimeout(() => toast.classList.remove('active'), 3000);
            };

            // ==================== KEYBOARD NAVIGATION ====================
            
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeMobileMenu();
                    document.querySelectorAll('.modal.active').forEach(m => m.classList.remove('active'));
                }
                if (e.key === 'Tab') {
                    document.body.classList.add('keyboard-navigation');
                }
            });

            document.addEventListener('mousedown', () => {
                document.body.classList.remove('keyboard-navigation');
            });

            // ==================== CURRENT YEAR ====================
            
            if (currentYearSpan) {
                currentYearSpan.textContent = new Date().getFullYear();
            }

            // ==================== WISHLIST (Reusable) ====================
            
            window.initWishlistButtons = function() {
                document.querySelectorAll('.wishlist-btn').forEach(btn => {
                    btn.onclick = function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const svg = this.querySelector('svg');
                        if (!svg) return;

                        const isFilled = svg.getAttribute('fill') === 'currentColor';

                        if (isFilled) {
                            svg.setAttribute('fill', 'none');
                            svg.classList.remove('text-red-500');
                            svg.classList.add('text-gray-400');
                        } else {
                            svg.setAttribute('fill', 'currentColor');
                            svg.classList.remove('text-gray-400');
                            svg.classList.add('text-red-500');
                            this.classList.add('scale-125');
                            setTimeout(() => this.classList.remove('scale-125'), 200);
                        }
                    };
                });
            };

            // ==================== INITIALIZE ====================
            
            function init() {
                handleScrollEffects();
                initScrollReveal();
                initSmoothScroll();
                console.log('✅ Zubeg Global JS loaded');
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }

        })();
    </script>



    

    @stack('scripts')
</body>
</html>
