<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to Zubeg Ideal Tech Hub - Access your account or admin dashboard.">
    <title>Login | Zubeg Ideal Tech Hub</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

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
                        'float-delayed': 'float 6s ease-in-out infinite 3s',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'shimmer': 'shimmer 2s linear infinite',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'slide-right': 'slideRight 0.6s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'scale-in': 'scaleIn 0.5s ease-out',
                        'bounce-subtle': 'bounceSubtle 2s infinite',
                        'rotate-slow': 'rotateSlow 20s linear infinite',
                        'pulse-gold': 'pulseGold 2s infinite',
                        'typing': 'typing 3s steps(30) infinite',
                        'gradient-shift': 'gradientShift 8s ease infinite',
                        'morph': 'morph 8s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(5deg)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(212, 175, 55, 0.3)' },
                            '100%': { boxShadow: '0 0 60px rgba(212, 175, 55, 0.6)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideRight: {
                            '0%': { opacity: '0', transform: 'translateX(-40px)' },
                            '100%': { opacity: '1', transform: 'translateX(0)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.8)' },
                            '100%': { opacity: '1', transform: 'scale(1)' },
                        },
                        bounceSubtle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        rotateSlow: {
                            '0%': { transform: 'rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg)' },
                        },
                        pulseGold: {
                            '0%, 100%': { boxShadow: '0 0 0 0 rgba(212, 175, 55, 0.4)' },
                            '50%': { boxShadow: '0 0 0 20px rgba(212, 175, 55, 0)' },
                        },
                        gradientShift: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                        morph: {
                            '0%, 100%': { borderRadius: '60% 40% 30% 70% / 60% 30% 70% 40%' },
                            '50%': { borderRadius: '30% 60% 70% 40% / 50% 60% 30% 60%' },
                        },
                    }
                }
            }
        }
    </script>

    <!-- Custom Styles -->
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #D4AF37, #C9A227);
            border-radius: 4px;
        }

        /* Gold text gradient */
        .text-gradient-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F7DC6F 50%, #C9A227 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .glass-white {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .dark .glass-white {
            background: rgba(26, 26, 29, 0.95);
        }

        /* Gold glow */
        .glow-gold {
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.4);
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
            transition: left 0.6s ease;
        }
        .btn-shine:hover::before {
            left: 100%;
        }

        /* Animated gradient background */
        .gradient-bg {
            background: linear-gradient(-45deg, #0A0A0B, #1A1A1D, #2D2A1F, #1A1A1D, #0A0A0B);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        /* Floating shapes */
        .floating-shape {
            position: absolute;
            opacity: 0.1;
            filter: blur(1px);
        }

        /* Morphing blob */
        .morph-blob {
            animation: morph 8s ease-in-out infinite;
            background: linear-gradient(135deg, #D4AF37, #F7DC6F, #C9A227);
        }

        /* Input focus effects */
        .input-fancy {
            transition: all 0.3s ease;
        }
        .input-fancy:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
        }
        .input-fancy:focus + label,
        .input-fancy:not(:placeholder-shown) + label {
            transform: translateY(-2.5rem) scale(0.85);
            color: #D4AF37;
        }

        /* Floating label */
        .floating-label {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            transition: all 0.3s ease;
            pointer-events: none;
            color: #9CA3AF;
        }

        /* Password strength indicator */
        .strength-bar {
            transition: all 0.3s ease;
        }

        /* Social button hover */
        .social-btn {
            transition: all 0.3s ease;
        }
        .social-btn:hover {
            transform: translateY(-3px);
        }

        /* Particle effect */
        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(212, 175, 55, 0.6);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        /* Checkbox custom */
        .checkbox-gold:checked {
            background-color: #D4AF37;
            border-color: #D4AF37;
        }

        /* Grid pattern */
        .grid-pattern {
            background-image: 
                linear-gradient(rgba(212, 175, 55, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212, 175, 55, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        /* Animated border */
        .animated-border {
            position: relative;
        }
        .animated-border::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(90deg, #D4AF37, #F7DC6F, #C9A227, #D4AF37);
            background-size: 300% 100%;
            border-radius: inherit;
            z-index: -1;
            animation: gradientShift 3s linear infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .animated-border:focus-within::before {
            opacity: 1;
        }

        /* Success checkmark animation */
        @keyframes checkmark {
            0% { stroke-dashoffset: 100; }
            100% { stroke-dashoffset: 0; }
        }
        .checkmark-animated {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: checkmark 0.5s ease forwards;
        }

        /* Loading dots */
        .loading-dots span {
            animation: bounce 1.4s infinite ease-in-out both;
        }
        .loading-dots span:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes bounce {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* Error shake */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
    </style>
</head>

<body class="font-sans antialiased min-h-screen overflow-x-hidden">
    <!-- ==================== MAIN CONTAINER ==================== -->
    <div class="min-h-screen mt-50 flex">
        
        <!-- ==================== LEFT SIDE - BRANDING ==================== -->
        <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 gradient-bg relative overflow-hidden">
            
            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 grid-pattern"></div>
            
            <!-- Animated Shapes -->
            <div class="absolute top-20 left-20 w-72 h-72 morph-blob opacity-20 animate-float"></div>
            <div class="absolute bottom-32 right-20 w-96 h-96 morph-blob opacity-10 animate-float-delayed"></div>
            <div class="absolute top-1/2 left-1/3 w-48 h-48 morph-blob opacity-15 animate-float" style="animation-delay: -2s;"></div>
            
            <!-- Floating Particles -->
            <div class="particle" style="top: 10%; left: 20%; animation-delay: 0s;"></div>
            <div class="particle" style="top: 30%; left: 70%; animation-delay: -2s;"></div>
            <div class="particle" style="top: 60%; left: 15%; animation-delay: -4s;"></div>
            <div class="particle" style="top: 80%; left: 60%; animation-delay: -1s;"></div>
            <div class="particle" style="top: 45%; left: 85%; animation-delay: -3s;"></div>
            <div class="particle" style="top: 15%; left: 50%; animation-delay: -5s;"></div>
            <div class="particle" style="top: 70%; left: 40%; animation-delay: -2.5s;"></div>

            <!-- Rotating Ring -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                <div class="w-[500px] h-[500px] border border-gold-400/10 rounded-full animate-rotate-slow"></div>
                <div class="absolute inset-8 border border-gold-400/20 rounded-full animate-rotate-slow" style="animation-direction: reverse; animation-duration: 15s;"></div>
                <div class="absolute inset-16 border border-gold-400/10 rounded-full animate-rotate-slow" style="animation-duration: 25s;"></div>
            </div>
            
            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center items-center w-full px-12 xl:px-20">
                
                <!-- Logo -->
                <div class="mb-12 animate-scale-in">
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-2xl glow-gold animate-bounce-subtle">
                        <span class="text-white font-bold text-5xl font-serif">Z</span>
                    </div>
                </div>
                
                <!-- Heading -->
                <h1 class="text-4xl xl:text-5xl font-bold text-white text-center mb-6 animate-slide-up">
                    Welcome to <span class="text-gradient-gold">Zubeg</span>
                </h1>
                <p class="text-xl text-gray-400 text-center max-w-md mb-12 animate-slide-up" style="animation-delay: 0.1s;">
                    Your premium destination for trusted tech devices at unbeatable prices
                </p>
                
                <!-- Features -->
                <div class="space-y-6 w-full max-w-md animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="flex items-center space-x-4 glass rounded-2xl p-5 hover:bg-white/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">100% Authentic Products</h3>
                            <p class="text-gray-400 text-sm">What you order is what you get</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4 glass rounded-2xl p-5 hover:bg-white/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Best Prices Guaranteed</h3>
                            <p class="text-gray-400 text-sm">Premium quality at affordable rates</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4 glass rounded-2xl p-5 hover:bg-white/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center">
                            <svg class="w-7 h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold">Fast & Secure</h3>
                            <p class="text-gray-400 text-sm">Swift delivery with tracking</p>
                        </div>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="flex items-center justify-center space-x-12 mt-16 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gradient-gold">5K+</div>
                        <div class="text-gray-500 text-sm">Happy Customers</div>
                    </div>
                    <div class="w-px h-12 bg-gray-700"></div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gradient-gold">350+</div>
                        <div class="text-gray-500 text-sm">Products</div>
                    </div>
                    <div class="w-px h-12 bg-gray-700"></div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gradient-gold">4.9</div>
                        <div class="text-gray-500 text-sm">Rating</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== RIGHT SIDE - LOGIN FORM ==================== -->
        <div class="w-full lg:w-1/2 xl:w-2/5 flex items-center justify-center p-6 sm:p-12 bg-white dark:bg-dark-900 relative">
            
            <!-- Dark Mode Toggle -->
            <button id="darkModeToggle" class="absolute top-6 right-6 p-3 rounded-xl bg-gray-100 dark:bg-dark-700 hover:bg-gray-200 dark:hover:bg-dark-600 transition-all duration-300 group z-10" aria-label="Toggle dark mode">
                <svg class="w-5 h-5 text-gold-500 hidden dark:block group-hover:rotate-45 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <svg class="w-5 h-5 text-gray-600 block dark:hidden group-hover:-rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </button>

            <!-- Back to Home -->
            <a href="{{ url('/') }}" class="absolute top-6 left-6 flex items-center space-x-2 text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300 group z-10">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span class="text-sm font-medium">Back to Home</span>
            </a>
            
            <!-- Form Container -->
            <div class="w-full max-w-md">
                
                <!-- Mobile Logo -->
                <div class="lg:hidden flex justify-center mb-8">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-xl">
                        <span class="text-white font-bold text-3xl font-serif">Z</span>
                    </div>
                </div>

                <!-- Header -->
                <div class="text-center mb-10 animate-slide-up">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Welcome Back!') }}</h2>
                    <p class="text-gray-500 dark:text-gray-400">{{ __('Sign in to continue to your account') }}</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-6" autocomplete="off">
                    @csrf
                    
                    <!-- Email Field -->
                    <div class="animate-slide-up" style="animation-delay: 0.1s;">
                        <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Email Address') }}
                        </label>
                        <div class="relative animated-border rounded-xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                autofocus
                                placeholder="you@example.com"
                                class="input-fancy w-full pl-12 pr-4 py-4 rounded-xl border-2 @error('email') border-red-500 @else border-gray-200 dark:border-dark-600 @enderror bg-gray-50 dark:bg-dark-700 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300"
                            >
                        </div>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="animate-slide-up" style="animation-delay: 0.15s;">
                        <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Password') }}
                        </label>
                        <div class="relative animated-border rounded-xl">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="input-fancy w-full pl-12 pr-14 py-4 rounded-xl border-2 @error('password') border-red-500 @else border-gray-200 dark:border-dark-600 @enderror bg-gray-50 dark:bg-dark-700 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300"
                            >
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <svg class="w-5 h-5 text-gray-400 hover:text-gold-500 transition-colors duration-300" id="eyeOff" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                                <svg class="w-5 h-5 text-gray-400 hover:text-gold-500 transition-colors duration-300 hidden" id="eyeOn" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between animate-slide-up" style="animation-delay: 0.2s;">
                        <label class="flex items-center cursor-pointer group">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                id="remember"
                                {{ old('remember') ? 'checked' : '' }}
                                class="w-5 h-5 rounded border-2 border-gray-300 dark:border-dark-600 text-gold-500 focus:ring-gold-400 focus:ring-offset-0 transition-all duration-300 checkbox-gold"
                            >
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400 group-hover:text-gold-500 transition-colors duration-300">
                                {{ __('Remember Me') }}
                            </span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-gold-500 hover:text-gold-600 font-medium transition-colors duration-300">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <div class="animate-slide-up" style="animation-delay: 0.25s;">
                        <button 
                            type="submit" 
                            id="loginBtn"
                            class="w-full py-4 px-6 bg-gradient-to-r from-gold-400 to-gold-600 text-white font-semibold rounded-xl btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-0.5 flex items-center justify-center space-x-2"
                        >
                            <span id="loginBtnText">{{ __('Login') }}</span>
                            <svg id="loginBtnIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                            <div id="loginBtnSpinner" class="hidden loading-dots flex space-x-1">
                                <span class="w-2 h-2 bg-white rounded-full"></span>
                                <span class="w-2 h-2 bg-white rounded-full"></span>
                                <span class="w-2 h-2 bg-white rounded-full"></span>
                            </div>
                        </button>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 animate-slide-up">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-green-600 dark:text-green-400 text-sm">{{ session('status') }}</p>
                            </div>
                        </div>
                    @endif
                </form>

                <!-- Divider -->
                <div class="relative my-8 animate-slide-up" style="animation-delay: 0.3s;">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200 dark:border-dark-600"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white dark:bg-dark-900 text-gray-500 dark:text-gray-400">Or continue with</span>
                    </div>
                </div>

                <!-- Social Login -->
                <div class="grid grid-cols-3 gap-4 animate-slide-up" style="animation-delay: 0.35s;">
                    <button class="social-btn flex items-center justify-center p-4 rounded-xl border-2 border-gray-200 dark:border-dark-600 hover:border-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                    </button>
                    <button class="social-btn flex items-center justify-center p-4 rounded-xl border-2 border-gray-200 dark:border-dark-600 hover:border-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        <svg class="w-6 h-6 text-gray-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.152 6.896c-.948 0-2.415-1.078-3.96-1.04-2.04.027-3.91 1.183-4.961 3.014-2.117 3.675-.546 9.103 1.519 12.09 1.013 1.454 2.208 3.09 3.792 3.039 1.52-.065 2.09-.987 3.935-.987 1.831 0 2.35.987 3.96.948 1.637-.026 2.676-1.48 3.676-2.948 1.156-1.688 1.636-3.325 1.662-3.415-.039-.013-3.182-1.221-3.22-4.857-.026-3.04 2.48-4.494 2.597-4.559-1.429-2.09-3.623-2.324-4.39-2.376-2-.156-3.675 1.09-4.61 1.09zM15.53 3.83c.843-1.012 1.4-2.427 1.245-3.83-1.207.052-2.662.805-3.532 1.818-.78.896-1.454 2.338-1.273 3.714 1.338.104 2.715-.688 3.559-1.701"/>
                        </svg>
                    </button>
                    <button class="social-btn flex items-center justify-center p-4 rounded-xl border-2 border-gray-200 dark:border-dark-600 hover:border-gold-400 hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                        <svg class="w-6 h-6 text-gray-900 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </button>
                </div>

                <!-- Sign Up Link -->
                @if (Route::has('register'))
                    <p class="text-center mt-8 text-gray-600 dark:text-gray-400 animate-slide-up" style="animation-delay: 0.4s;">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-gold-500 hover:text-gold-600 font-semibold transition-colors duration-300">
                            Create Account
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </div>



<script>
    /**
     * ============================================
     * ZUBEG IDEAL TECH HUB - LOGIN PAGE
     * ============================================
     */

    // ==================== DOM ELEMENTS ====================
    const darkModeToggle = document.getElementById('darkModeToggle');
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOff = document.getElementById('eyeOff');
    const eyeOn = document.getElementById('eyeOn');
    const loginBtn = document.getElementById('loginBtn');
    const loginBtnText = document.getElementById('loginBtnText');
    const loginBtnIcon = document.getElementById('loginBtnIcon');
    const loginBtnSpinner = document.getElementById('loginBtnSpinner');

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

    function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('darkMode', isDark);
    }

    initDarkMode();
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', toggleDarkMode);
    }

    // ==================== PASSWORD TOGGLE ====================
    if (togglePassword) {
        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            eyeOff.classList.toggle('hidden');
            eyeOn.classList.toggle('hidden');
        });
    }

    // ==================== FORM SUBMISSION ANIMATION ====================
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            // Show loading animation
            loginBtn.disabled = true;
            loginBtnText.textContent = 'Signing in...';
            loginBtnIcon.classList.add('hidden');
            loginBtnSpinner.classList.remove('hidden');
        });
    }

    // ==================== INPUT FOCUS EFFECTS ====================
    [emailInput, passwordInput].forEach(input => {
        if (input) {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('ring-2', 'ring-gold-400/30');
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('ring-2', 'ring-gold-400/30');
            });
        }
    });

    // ==================== CONSOLE BRANDING ====================
    console.log(
        '%c🔐 Zubeg Ideal Tech Hub - Login Page',
        'font-size: 20px; font-weight: bold; color: #D4AF37;'
    );
    console.log('✅ Login Page initialized successfully!');
</script>
</body>
</html>