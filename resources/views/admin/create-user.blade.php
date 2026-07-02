<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Create Account | Zubeg Ideal Tech Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#FFF9E5',
                            100: '#FFF0C2',
                            200: '#FFE08A',
                            300: '#FFD052',
                            400: '#F5C034',
                            500: '#D4AF37',
                            600: '#C9A227',
                            700: '#A88B1E',
                            800: '#8B7319',
                            900: '#6B5814',
                        },
                        dark: {
                            900: '#0A0A0B',
                            800: '#121214',
                            700: '#1A1A1D',
                            600: '#232328',
                            500: '#2C2C32',
                        }
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'playfair': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1A1A1D;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #D4AF37, #C9A227);
            border-radius: 3px;
        }
        
        /* Gold Gradient Text */
        .gold-text {
            background: linear-gradient(135deg, #F5C034 0%, #D4AF37 50%, #C9A227 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Glassmorphism */
        .glass {
            background: rgba(18, 18, 20, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        /* Gold Glow */
        .gold-glow {
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.3);
        }
        
        .gold-glow-sm {
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }
        
        /* Input Focus */
        .form-input:focus {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }
        
        .form-input.error {
            border-color: #EF4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }
        
        .form-input.success {
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        
        /* Button Shine Effect */
        .btn-gold {
            position: relative;
            overflow: hidden;
        }
        
        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-gold:hover::before {
            left: 100%;
        }
        
        /* Password Strength Bar */
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        
        /* Avatar Upload */
        .avatar-upload {
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .avatar-upload:hover {
            transform: scale(1.05);
        }
        
        .avatar-upload:hover .avatar-overlay {
            opacity: 1;
        }
        
        .avatar-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        /* Checkbox Custom */
        .custom-checkbox {
            position: relative;
            cursor: pointer;
        }
        
        .custom-checkbox input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        
        .checkmark {
            width: 20px;
            height: 20px;
            border: 2px solid #2C2C32;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        
        .custom-checkbox input:checked ~ .checkmark {
            background: linear-gradient(135deg, #D4AF37, #C9A227);
            border-color: #D4AF37;
        }
        
        .checkmark i {
            color: #0A0A0B;
            font-size: 10px;
            opacity: 0;
            transform: scale(0);
            transition: all 0.2s ease;
        }
        
        .custom-checkbox input:checked ~ .checkmark i {
            opacity: 1;
            transform: scale(1);
        }
        
        /* Floating Label */
        .input-group {
            position: relative;
        }
        
        .floating-label {
            position: absolute;
            left: 44px;
            top: 50%;
            transform: translateY(-50%);
            color: #6B7280;
            pointer-events: none;
            transition: all 0.2s ease;
            background: transparent;
            padding: 0 4px;
            font-size: 14px;
        }
        
        .form-input:focus ~ .floating-label,
        .form-input:not(:placeholder-shown) ~ .floating-label {
            top: 0;
            left: 12px;
            font-size: 11px;
            color: #D4AF37;
            background: #1A1A1D;
        }
        
        /* Step Indicator */
        .step-indicator {
            position: relative;
        }
        
        .step-indicator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 100%;
            width: 100%;
            height: 2px;
            background: #2C2C32;
            transform: translateY(-50%);
        }
        
        .step-indicator:last-child::after {
            display: none;
        }
        
        .step-indicator.active::after {
            background: linear-gradient(90deg, #D4AF37, #2C2C32);
        }
        
        .step-indicator.completed::after {
            background: #D4AF37;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.3s ease;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Success Animation */
        @keyframes checkmark {
            0% {
                stroke-dashoffset: 100;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }
        
        .success-checkmark {
            stroke-dasharray: 100;
            stroke-dashoffset: 100;
            animation: checkmark 0.5s ease forwards;
        }
        
        /* Toast */
        .toast {
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .toast.active {
            transform: translateY(0);
            opacity: 1;
        }
        
        /* Mobile Adjustments */
        @media (max-width: 640px) {
            .floating-label {
                font-size: 13px;
            }
            
            .form-input:focus ~ .floating-label,
            .form-input:not(:placeholder-shown) ~ .floating-label {
                font-size: 10px;
            }
        }
        
        /* Light Mode */
        .light .glass {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(212, 175, 55, 0.2);
        }
        
        .light .bg-dark-700 {
            background: #f3f4f6;
        }
        
        .light .bg-dark-800 {
            background: #ffffff;
        }
        
        .light .border-dark-600 {
            border-color: #e5e7eb;
        }
        
        .light .border-dark-500 {
            border-color: #d1d5db;
        }
        
        .light .text-gray-400 {
            color: #6b7280;
        }
        
        .light .form-input {
            background: #f9fafb;
            color: #111827;
        }
        
        .light .form-input:focus ~ .floating-label,
        .light .form-input:not(:placeholder-shown) ~ .floating-label {
            background: #f9fafb;
        }
    </style>
</head>
<body class="dark bg-dark-900 text-white min-h-screen">
    
    <!-- Background Effects -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-1/4 left-1/4 w-64 md:w-96 h-64 md:h-96 bg-gold-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-64 md:w-96 h-64 md:h-96 bg-gold-500/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gold-500/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        </div>
    </div>
    
    <!-- Main Container -->
    <div class="relative min-h-screen flex items-center justify-center p-4 py-8 md:py-12">
        <div class="w-full max-w-lg">
            
            <!-- Logo & Header -->
            <div class="text-center mb-6 md:mb-8 fade-in-up">
                <a href="index.html" class="inline-block">
                    <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 rounded-xl md:rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center gold-glow">
                        <i class="fas fa-bolt text-2xl md:text-3xl text-dark-900"></i>
                    </div>
                </a>
                <h1 class="text-2xl md:text-3xl font-bold gold-text font-playfair">Create Account</h1>
                <p class="text-gray-400 text-sm md:text-base mt-2">Join the Zubeg Admin Team</p>
            </div>
            
            <!-- Registration Form Card -->
            <div class="glass rounded-2xl md:rounded-3xl p-6 md:p-8 gold-glow fade-in-up" style="animation-delay: 0.1s;">
                
                <!-- Step Indicator -->
                <div class="flex items-center justify-center gap-2 mb-6 md:mb-8">
                    <div class="step-indicator active flex items-center gap-2" id="step1Indicator">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-dark-900 font-semibold text-sm" id="step1Circle">
                            1
                        </div>
                        <span class="text-sm text-gold-500 hidden sm:inline">Personal</span>
                    </div>
                    <div class="w-8 md:w-12 h-0.5 bg-dark-600" id="stepLine1"></div>
                    <div class="step-indicator flex items-center gap-2" id="step2Indicator">
                        <div class="w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 font-semibold text-sm" id="step2Circle">
                            2
                        </div>
                        <span class="text-sm text-gray-400 hidden sm:inline">Account</span>
                    </div>
                    <div class="w-8 md:w-12 h-0.5 bg-dark-600" id="stepLine2"></div>
                    <div class="step-indicator flex items-center gap-2" id="step3Indicator">
                        <div class="w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 font-semibold text-sm" id="step3Circle">
                            3
                        </div>
                        <span class="text-sm text-gray-400 hidden sm:inline">Security</span>
                    </div>
                </div>
                
                <form id="registrationForm" novalidate>
                    
                    <!-- Step 1: Personal Information -->
                    <div id="step1" class="step-content">
                        <!-- Avatar Upload -->
                        <div class="flex justify-center mb-6">
                            <label class="avatar-upload">
                                <input type="file" id="avatarInput" accept="image/*" class="hidden">
                                <div class="w-24 h-24 md:w-28 md:h-28 rounded-full bg-dark-600 border-2 border-dashed border-dark-500 flex items-center justify-center overflow-hidden" id="avatarPreview">
                                    <i class="fas fa-user text-3xl md:text-4xl text-gray-500" id="avatarIcon"></i>
                                    <img src="" alt="" class="w-full h-full object-cover hidden" id="avatarImage">
                                </div>
                                <div class="avatar-overlay rounded-full">
                                    <i class="fas fa-camera text-white text-lg"></i>
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-gradient-to-br from-gold-400 to-gold-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-plus text-dark-900 text-sm"></i>
                                </div>
                            </label>
                        </div>
                        <p class="text-center text-xs text-gray-400 mb-6">Upload profile photo (optional)</p>
                        
                        <!-- Full Name -->
                        <div class="input-group mb-4">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="text" id="fullName" name="fullName" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-4 text-white text-sm md:text-base transition-all"
                                placeholder=" ">
                            <label class="floating-label">Full Name *</label>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Please enter your full name</p>
                        </div>
                        
                        <!-- Email -->
                        <div class="input-group mb-4">
                            <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="email" id="email" name="email" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-4 text-white text-sm md:text-base transition-all"
                                placeholder=" ">
                            <label class="floating-label">Email Address *</label>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Please enter a valid email</p>
                        </div>
                        
                        <!-- Phone -->
                        <div class="input-group mb-6">
                            <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="tel" id="phone" name="phone" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-4 text-white text-sm md:text-base transition-all"
                                placeholder=" ">
                            <label class="floating-label">Phone Number *</label>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Please enter a valid phone number</p>
                        </div>
                        
                        <!-- Next Button -->
                        <button type="button" onclick="nextStep(1)" 
                            class="btn-gold w-full bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 font-semibold py-3.5 md:py-4 rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all transform active:scale-[0.98] text-sm md:text-base">
                            Continue
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                    
                    <!-- Step 2: Account Information -->
                    <div id="step2" class="step-content hidden">
                        <!-- Username -->
                        <div class="input-group mb-4">
                            <i class="fas fa-at absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="text" id="username" name="username" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-12 text-white text-sm md:text-base transition-all"
                                placeholder=" ">
                            <label class="floating-label">Username *</label>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 hidden" id="usernameStatus">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </span>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Username must be at least 4 characters</p>
                            <p class="text-gray-500 text-xs mt-1">This will be your login ID</p>
                        </div>
                        
                        <!-- Role -->
                        <div class="input-group mb-4">
                            <i class="fas fa-user-tag absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <select id="role" name="role" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-4 text-white text-sm md:text-base transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>Select Role *</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="sales">Sales Representative</option>
                                <option value="support">Customer Support</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Please select a role</p>
                        </div>
                        
                        <!-- Department (Optional) -->
                        <div class="input-group mb-6">
                            <i class="fas fa-building absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <select id="department" name="department"
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-4 text-white text-sm md:text-base transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>Select Department (Optional)</option>
                                <option value="sales">Sales</option>
                                <option value="support">Customer Support</option>
                                <option value="inventory">Inventory</option>
                                <option value="marketing">Marketing</option>
                                <option value="finance">Finance</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>
                        
                        <!-- Navigation Buttons -->
                        <div class="flex gap-3">
                            <button type="button" onclick="prevStep(2)" 
                                class="flex-1 bg-dark-600 text-white font-medium py-3.5 md:py-4 rounded-xl hover:bg-dark-500 transition-all text-sm md:text-base">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back
                            </button>
                            <button type="button" onclick="nextStep(2)" 
                                class="flex-1 btn-gold bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 font-semibold py-3.5 md:py-4 rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all text-sm md:text-base">
                                Continue
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 3: Security -->
                    <div id="step3" class="step-content hidden">
                        <!-- Password -->
                        <div class="input-group mb-2">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="password" id="password" name="password" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-12 text-white text-sm md:text-base transition-all"
                                placeholder=" "
                                oninput="checkPasswordStrength()">
                            <label class="floating-label">Password *</label>
                            <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-500 transition-colors p-1">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                            <p class="error-message text-red-400 text-xs mt-1 hidden">Password must be at least 8 characters</p>
                        </div>
                        
                        <!-- Password Strength Indicator -->
                        <div class="mb-4">
                            <div class="flex gap-1 mb-1">
                                <div class="strength-bar flex-1 bg-dark-600" id="strength1"></div>
                                <div class="strength-bar flex-1 bg-dark-600" id="strength2"></div>
                                <div class="strength-bar flex-1 bg-dark-600" id="strength3"></div>
                                <div class="strength-bar flex-1 bg-dark-600" id="strength4"></div>
                            </div>
                            <p class="text-xs text-gray-400" id="strengthText">Enter a password</p>
                        </div>
                        
                        <!-- Password Requirements -->
                        <div class="bg-dark-700/50 rounded-xl p-3 mb-4 text-xs">
                            <p class="text-gray-400 mb-2">Password must contain:</p>
                            <ul class="space-y-1">
                                <li class="flex items-center gap-2" id="req-length">
                                    <i class="fas fa-circle text-[6px] text-gray-500"></i>
                                    <span class="text-gray-500">At least 8 characters</span>
                                </li>
                                <li class="flex items-center gap-2" id="req-upper">
                                    <i class="fas fa-circle text-[6px] text-gray-500"></i>
                                    <span class="text-gray-500">One uppercase letter</span>
                                </li>
                                <li class="flex items-center gap-2" id="req-lower">
                                    <i class="fas fa-circle text-[6px] text-gray-500"></i>
                                    <span class="text-gray-500">One lowercase letter</span>
                                </li>
                                <li class="flex items-center gap-2" id="req-number">
                                    <i class="fas fa-circle text-[6px] text-gray-500"></i>
                                    <span class="text-gray-500">One number</span>
                                </li>
                                <li class="flex items-center gap-2" id="req-special">
                                    <i class="fas fa-circle text-[6px] text-gray-500"></i>
                                    <span class="text-gray-500">One special character (!@#$%^&*)</span>
                                </li>
                            </ul>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="input-group mb-6">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gold-500 z-10"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" required
                                class="form-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3.5 md:py-4 pl-12 pr-12 text-white text-sm md:text-base transition-all"
                                placeholder=" "
                                oninput="checkPasswordMatch()">
                            <label class="floating-label">Confirm Password *</label>
                            <button type="button" onclick="togglePassword('confirmPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-500 transition-colors p-1">
                                <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                            </button>
                            <p class="error-message text-red-400 text-xs mt-1 hidden" id="passwordMatchError">Passwords do not match</p>
                            <p class="text-green-400 text-xs mt-1 hidden" id="passwordMatchSuccess">
                                <i class="fas fa-check-circle mr-1"></i>Passwords match
                            </p>
                        </div>
                        
                        <!-- Terms & Conditions -->
                        <label class="custom-checkbox flex items-start gap-3 mb-6 cursor-pointer">
                            <input type="checkbox" id="terms" name="terms" required>
                            <span class="checkmark mt-0.5">
                                <i class="fas fa-check"></i>
                            </span>
                            <span class="text-sm text-gray-400">
                                I agree to the 
                                <a href="#" class="text-gold-500 hover:text-gold-400 transition-colors">Terms of Service</a> 
                                and 
                                <a href="#" class="text-gold-500 hover:text-gold-400 transition-colors">Privacy Policy</a>
                            </span>
                        </label>
                        
                        <!-- Navigation Buttons -->
                        <div class="flex gap-3">
                            <button type="button" onclick="prevStep(3)" 
                                class="flex-1 bg-dark-600 text-white font-medium py-3.5 md:py-4 rounded-xl hover:bg-dark-500 transition-all text-sm md:text-base">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back
                            </button>
                            <button type="submit" id="submitBtn"
                                class="flex-1 btn-gold bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 font-semibold py-3.5 md:py-4 rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all text-sm md:text-base disabled:opacity-50 disabled:cursor-not-allowed">
                                <span id="submitText">
                                    <i class="fas fa-user-plus mr-2"></i>
                                    Create Account
                                </span>
                                <span id="submitLoader" class="hidden">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Creating...
                                </span>
                            </button>
                        </div>
                    </div>
                    
                </form>
                
                <!-- Divider -->
                <div class="flex items-center gap-4 my-6">
                    <div class="flex-1 h-px bg-dark-600"></div>
                    <span class="text-gray-500 text-sm">or</span>
                    <div class="flex-1 h-px bg-dark-600"></div>
                </div>
                
                <!-- Social Sign Up -->
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" class="flex items-center justify-center gap-2 bg-dark-700 border border-dark-500 py-3 rounded-xl hover:border-gold-500/50 hover:bg-dark-600 transition-all text-sm">
                        <i class="fab fa-google text-lg"></i>
                        <span class="hidden sm:inline">Google</span>
                    </button>
                    <button type="button" class="flex items-center justify-center gap-2 bg-dark-700 border border-dark-500 py-3 rounded-xl hover:border-gold-500/50 hover:bg-dark-600 transition-all text-sm">
                        <i class="fab fa-microsoft text-lg"></i>
                        <span class="hidden sm:inline">Microsoft</span>
                    </button>
                </div>
                
                <!-- Login Link -->
                <p class="text-center text-sm text-gray-400 mt-6">
                    Already have an account? 
                    <a href="admin.html" class="text-gold-500 hover:text-gold-400 font-medium transition-colors">Sign In</a>
                </p>
            </div>
            
            <!-- Footer -->
            <p class="text-center text-xs text-gray-500 mt-6 fade-in-up" style="animation-delay: 0.2s;">
                © 2024 Zubeg Ideal Tech Hub. All rights reserved.
            </p>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 hidden">
        <div class="glass rounded-2xl p-8 max-w-sm w-full text-center gold-glow">
            <!-- Success Animation -->
            <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-500/20 flex items-center justify-center">
                <svg class="w-10 h-10 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <path class="success-checkmark" d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            <h3 class="text-2xl font-bold gold-text mb-2">Account Created!</h3>
            <p class="text-gray-400 mb-6">Your account has been created successfully. You can now sign in.</p>
            
            <a href="admin.html" class="btn-gold block w-full bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 font-semibold py-3 rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Go to Login
            </a>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div id="toast" class="toast fixed bottom-6 left-4 right-4 sm:left-auto sm:right-6 z-50 sm:w-auto">
        <div class="glass rounded-xl px-4 md:px-6 py-3 md:py-4 flex items-center gap-3 gold-glow-sm">
            <i class="fas fa-check-circle text-green-500 text-lg" id="toastIcon"></i>
            <p class="text-sm md:text-base" id="toastMessage">Success!</p>
        </div>
    </div>

    <script>
        // ==========================================
        // STEP NAVIGATION
        // ==========================================
        
        let currentStep = 1;
        
        function nextStep(step) {
            if (!validateStep(step)) return;
            
            document.getElementById(`step${step}`).classList.add('hidden');
            document.getElementById(`step${step + 1}`).classList.remove('hidden');
            
            // Update indicators
            updateStepIndicators(step + 1);
            currentStep = step + 1;
        }
        
        function prevStep(step) {
            document.getElementById(`step${step}`).classList.add('hidden');
            document.getElementById(`step${step - 1}`).classList.remove('hidden');
            
            // Update indicators
            updateStepIndicators(step - 1);
            currentStep = step - 1;
        }
        
        function updateStepIndicators(activeStep) {
            for (let i = 1; i <= 3; i++) {
                const circle = document.getElementById(`step${i}Circle`);
                const indicator = document.getElementById(`step${i}Indicator`);
                
                if (i < activeStep) {
                    // Completed
                    circle.className = 'w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-semibold text-sm';
                    circle.innerHTML = '<i class="fas fa-check text-xs"></i>';
                    indicator.classList.add('completed');
                    indicator.classList.remove('active');
                } else if (i === activeStep) {
                    // Active
                    circle.className = 'w-8 h-8 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-dark-900 font-semibold text-sm';
                    circle.innerHTML = i;
                    indicator.classList.add('active');
                    indicator.classList.remove('completed');
                } else {
                    // Inactive
                    circle.className = 'w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 font-semibold text-sm';
                    circle.innerHTML = i;
                    indicator.classList.remove('active', 'completed');
                }
            }
            
            // Update lines
            document.getElementById('stepLine1').className = activeStep > 1 ? 'w-8 md:w-12 h-0.5 bg-gradient-to-r from-green-500 to-green-400' : 'w-8 md:w-12 h-0.5 bg-dark-600';
            document.getElementById('stepLine2').className = activeStep > 2 ? 'w-8 md:w-12 h-0.5 bg-gradient-to-r from-green-500 to-green-400' : 'w-8 md:w-12 h-0.5 bg-dark-600';
        }
        
        // ==========================================
        // VALIDATION
        // ==========================================
        
        function validateStep(step) {
            let isValid = true;
            
            if (step === 1) {
                // Full Name
                const fullName = document.getElementById('fullName');
                if (!fullName.value.trim() || fullName.value.trim().length < 2) {
                    showError(fullName);
                    isValid = false;
                } else {
                    hideError(fullName);
                }
                
                // Email
                const email = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value)) {
                    showError(email);
                    isValid = false;
                } else {
                    hideError(email);
                }
                
                // Phone
                const phone = document.getElementById('phone');
                const phoneRegex = /^[0-9]{10,15}$/;
                if (!phoneRegex.test(phone.value.replace(/\D/g, ''))) {
                    showError(phone);
                    isValid = false;
                } else {
                    hideError(phone);
                }
            }
            
            if (step === 2) {
                // Username
                const username = document.getElementById('username');
                if (!username.value.trim() || username.value.trim().length < 4) {
                    showError(username);
                    isValid = false;
                } else {
                    hideError(username);
                }
                
                // Role
                const role = document.getElementById('role');
                if (!role.value) {
                    showError(role);
                    isValid = false;
                } else {
                    hideError(role);
                }
            }
            
            if (!isValid) {
                // Shake animation
                const stepContent = document.getElementById(`step${step}`);
                stepContent.classList.add('shake');
                setTimeout(() => stepContent.classList.remove('shake'), 300);
            }
            
            return isValid;
        }
        
        function showError(input) {
            input.classList.add('error');
            input.classList.remove('success');
            const error = input.parentElement.querySelector('.error-message');
            if (error) error.classList.remove('hidden');
        }
        
        function hideError(input) {
            input.classList.remove('error');
            input.classList.add('success');
            const error = input.parentElement.querySelector('.error-message');
            if (error) error.classList.add('hidden');
        }
        
        // ==========================================
        // PASSWORD STRENGTH
        // ==========================================
        
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            let strength = 0;
            
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            
            // Update requirements
            updateRequirement('req-length', hasLength);
            updateRequirement('req-upper', hasUpper);
            updateRequirement('req-lower', hasLower);
            updateRequirement('req-number', hasNumber);
            updateRequirement('req-special', hasSpecial);
            
            // Calculate strength
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasLower) strength++;
            if (hasNumber) strength++;
            if (hasSpecial) strength++;
            
            // Update strength bars
            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-400', 'bg-green-500'];
            const texts = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
            
            for (let i = 1; i <= 4; i++) {
                const bar = document.getElementById(`strength${i}`);
                if (i <= strength - 1) {
                    bar.className = `strength-bar flex-1 ${colors[strength - 1]}`;
                } else {
                    bar.className = 'strength-bar flex-1 bg-dark-600';
                }
            }
            
            const strengthText = document.getElementById('strengthText');
            if (password.length === 0) {
                strengthText.textContent = 'Enter a password';
                strengthText.className = 'text-xs text-gray-400';
            } else {
                strengthText.textContent = texts[strength - 1] || 'Very Weak';
                strengthText.className = `text-xs ${colors[strength - 1]?.replace('bg-', 'text-') || 'text-red-500'}`;
            }
            
            // Check password match if confirm password has value
            if (document.getElementById('confirmPassword').value) {
                checkPasswordMatch();
            }
        }
        
        function updateRequirement(id, met) {
            const el = document.getElementById(id);
            const icon = el.querySelector('i');
            const text = el.querySelector('span');
            
            if (met) {
                icon.className = 'fas fa-check text-[8px] text-green-500';
                text.className = 'text-green-500';
            } else {
                icon.className = 'fas fa-circle text-[6px] text-gray-500';
                text.className = 'text-gray-500';
            }
        }
        
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const matchError = document.getElementById('passwordMatchError');
            const matchSuccess = document.getElementById('passwordMatchSuccess');
            const confirmInput = document.getElementById('confirmPassword');
            
            if (confirmPassword.length === 0) {
                matchError.classList.add('hidden');
                matchSuccess.classList.add('hidden');
                confirmInput.classList.remove('error', 'success');
                return;
            }
            
            if (password === confirmPassword) {
                matchError.classList.add('hidden');
                matchSuccess.classList.remove('hidden');
                confirmInput.classList.remove('error');
                confirmInput.classList.add('success');
            } else {
                matchError.classList.remove('hidden');
                matchSuccess.classList.add('hidden');
                confirmInput.classList.add('error');
                confirmInput.classList.remove('success');
            }
        }
        
        // ==========================================
        // PASSWORD VISIBILITY TOGGLE
        // ==========================================
        
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + 'Icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // ==========================================
        // AVATAR UPLOAD
        // ==========================================
        
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('avatarImage').src = event.target.result;
                    document.getElementById('avatarImage').classList.remove('hidden');
                    document.getElementById('avatarIcon').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
        
        // ==========================================
        // FORM SUBMISSION
        // ==========================================
        
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate final step
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const terms = document.getElementById('terms');
            let isValid = true;
            
            // Password validation
            if (password.value.length < 8) {
                showError(password);
                isValid = false;
            } else {
                hideError(password);
            }
            
            // Confirm password
            if (password.value !== confirmPassword.value) {
                document.getElementById('passwordMatchError').classList.remove('hidden');
                confirmPassword.classList.add('error');
                isValid = false;
            }
            
            // Terms
            if (!terms.checked) {
                showToast('Please accept the terms and conditions', 'error');
                isValid = false;
            }
            
            if (!isValid) {
                document.getElementById('step3').classList.add('shake');
                setTimeout(() => document.getElementById('step3').classList.remove('shake'), 300);
                return;
            }
            
            // Show loading state
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitText').classList.add('hidden');
            document.getElementById('submitLoader').classList.remove('hidden');
            
            // Simulate API call
            setTimeout(() => {
                // Save user to localStorage
                const users = JSON.parse(localStorage.getItem('zubegUsers')) || [];
                
                const newUser = {
                    id: Date.now(),
                    fullName: document.getElementById('fullName').value,
                    email: document.getElementById('email').value,
                    phone: document.getElementById('phone').value,
                    username: document.getElementById('username').value,
                    password: document.getElementById('password').value, // In production, hash this!
                    role: document.getElementById('role').value,
                    department: document.getElementById('department').value || null,
                    avatar: document.getElementById('avatarImage').src || null,
                    status: 'active',
                    createdAt: new Date().toISOString()
                };
                
                users.push(newUser);
                localStorage.setItem('zubegUsers', JSON.stringify(users));
                
                // Also add to staff
                const staff = JSON.parse(localStorage.getItem('zubegStaff')) || [];
                staff.push({
                    id: newUser.id,
                    name: newUser.fullName,
                    email: newUser.email,
                    phone: newUser.phone,
                    role: newUser.role,
                    status: 'active',
                    dateJoined: new Date().toISOString().split('T')[0],
                    salesCount: 0
                });
                localStorage.setItem('zubegStaff', JSON.stringify(staff));
                
                // Reset button
                document.getElementById('submitBtn').disabled = false;
                document.getElementById('submitText').classList.remove('hidden');
                document.getElementById('submitLoader').classList.add('hidden');
                
                // Show success modal
                document.getElementById('successModal').classList.remove('hidden');
                
            }, 2000);
        });
        
        // ==========================================
        // USERNAME CHECK (Simulated)
        // ==========================================
        
        let usernameTimeout;
        document.getElementById('username').addEventListener('input', function() {
            clearTimeout(usernameTimeout);
            const status = document.getElementById('usernameStatus');
            
            if (this.value.length >= 4) {
                status.innerHTML = '<i class="fas fa-spinner fa-spin text-gold-500"></i>';
                status.classList.remove('hidden');
                
                usernameTimeout = setTimeout(() => {
                    // Simulate checking username availability
                    const users = JSON.parse(localStorage.getItem('zubegUsers')) || [];
                    const exists = users.some(u => u.username === this.value);
                    
                    if (exists) {
                        status.innerHTML = '<i class="fas fa-times-circle text-red-500"></i>';
                        this.classList.add('error');
                        this.classList.remove('success');
                    } else {
                        status.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                        this.classList.add('success');
                        this.classList.remove('error');
                    }
                }, 500);
            } else {
                status.classList.add('hidden');
            }
        });
        
        // ==========================================
        // TOAST NOTIFICATION
        // ==========================================
        
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toastIcon');
            document.getElementById('toastMessage').textContent = message;
            
            icon.className = type === 'success' 
                ? 'fas fa-check-circle text-green-500 text-lg'
                : 'fas fa-exclamation-circle text-red-500 text-lg';
            
            toast.classList.add('active');
            setTimeout(() => toast.classList.remove('active'), 3000);
        }
        
        // ==========================================
        // INPUT ANIMATIONS
        // ==========================================
        
        // Add focus/blur animations to inputs
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                if (this.value && !this.classList.contains('error')) {
                    this.classList.add('success');
                }
            });
        });
        
        // ==========================================
        // KEYBOARD NAVIGATION
        // ==========================================
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.tagName !== 'BUTTON' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault();
                
                if (currentStep === 1) nextStep(1);
                else if (currentStep === 2) nextStep(2);
                else if (currentStep === 3) document.getElementById('registrationForm').requestSubmit();
            }
        });
    </script>
</body>
</html>