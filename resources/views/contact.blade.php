{{-- resources/views/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Contact Us - Zubeg Ideal Tech Hub')

@push('styles')
<style>
    .form-input {
        transition: all 0.3s ease;
    }
    .form-input:focus {
        border-color: #D4AF37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }
    .form-input.error {
        border-color: #EF4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
    .form-input.valid {
        border-color: #22C55E;
    }
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                    padding-top 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                    padding-bottom 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                    opacity 0.3s ease;
        padding-top: 0;
        padding-bottom: 0;
        opacity: 0;
    }

    .faq-answer.open {
        max-height: 500px;
        padding-top: 0;
        padding-bottom: 1.5rem;
        opacity: 1;
    }
    /* Rotate the arrow icon when open */
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }

    /* Highlight active FAQ item */
    .faq-item.active {
        border-color: #D4AF37 !important;
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.1);
    }

    /* Smooth icon rotation */
    .faq-icon {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .map-gradient {
        background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
    }
    .dark .map-gradient {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    }
    .whatsapp-pulse {
        animation: whatsapp-pulse 2s infinite;
    }
    @keyframes whatsapp-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.4); }
        50% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
    }
    .animate-bounce-subtle {
        animation: bounce-subtle 2s infinite;
    }
    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }
    .stagger-children > * {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.4s ease;
    }
    .stagger-children.active > *:nth-child(1) { transition-delay: 0.1s; opacity: 1; transform: translateY(0); }
    .stagger-children.active > *:nth-child(2) { transition-delay: 0.2s; opacity: 1; transform: translateY(0); }
    .stagger-children.active > *:nth-child(3) { transition-delay: 0.3s; opacity: 1; transform: translateY(0); }
    .stagger-children.active > *:nth-child(4) { transition-delay: 0.4s; opacity: 1; transform: translateY(0); }


</style>
@endpush

@section('content')
    <!-- ==================== HERO SECTION ==================== -->
    <section class="relative pt-32 pb-20 lg:pb-32 hero-pattern overflow-hidden">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-64 h-64 bg-gold-400/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-float" style="animation-delay: -3s;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm mb-8 animate-fade-in">
                <a href="{{ route('homepage') }}" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gold-500 font-medium">Contact Us</span>
            </nav>

            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gold-50 dark:bg-gold-900/20 border border-gold-200 dark:border-gold-800 mb-6 animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="text-sm font-medium text-gold-600 dark:text-gold-400">We're Here to Help</span>
                </span>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white mb-6 animate-slide-up">
                    Get in <span class="text-gradient-gold">Touch</span>
                </h1>
                
                <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-300 mb-8 animate-slide-up" style="animation-delay: 0.1s;">
                    Have questions about our products or need assistance? We're always happy to hear from you!
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up" style="animation-delay: 0.2s;">
                    <a href="https://wa.me/2349051756261?text=Hello%2C%20I%20have%20a%20question" target="_blank" class="inline-flex items-center justify-center px-8 py-4 bg-green-500 hover:bg-green-600 rounded-2xl text-white font-semibold text-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-xl whatsapp-pulse">
                        <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Chat on WhatsApp
                    </a>
                    <a href="tel:+2349051756261" class="inline-flex items-center justify-center px-8 py-4 border-2 border-gold-400 rounded-2xl text-gold-500 font-semibold text-lg hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300 hover:-translate-y-1">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        Call Us Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CONTACT CARDS ==================== -->
    <section class="py-16 lg:py-20 bg-gray-50 dark:bg-dark-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 stagger-children" id="contactCards">
                
                <!-- Phone Card -->
                <div class="group bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Phone</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Call us directly</p>
                    <a href="tel:+2349051756261" class="text-gold-500 font-semibold hover:text-gold-600 transition-colors duration-300">
                        +234 905 175 6261
                    </a>
                </div>

                <!-- WhatsApp Card -->
                <div class="group bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-green-500 flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">WhatsApp</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Chat with us instantly</p>
                    <a href="https://wa.me/2349051756261" target="_blank" class="text-green-500 font-semibold hover:text-green-600 transition-colors duration-300">
                        Message Us
                    </a>
                </div>

                <!-- Email Card -->
                <div class="group bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Email</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Send us an email</p>
                    <a href="mailto:info@zubegtech.com" class="text-gold-500 font-semibold hover:text-gold-600 transition-colors duration-300">
                        info@zubegtech.com
                    </a>
                </div>

                <!-- Location Card -->
                <div class="group bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Location</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">Visit our store</p>
                    <span class="text-gold-500 font-semibold">Lagos, Nigeria</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CONTACT FORM & INFO ==================== -->
    <section class="py-20 lg:py-32 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">
                
                <!-- Contact Form -->
                <div class="reveal">
                    <div class="mb-10">
                        <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">Send a Message</span>
                        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                            Drop Us a <span class="text-gradient-gold">Line</span>
                        </h2>
                        <p class="text-gray-600 dark:text-gray-300">
                            Fill out the form and we'll continue the conversation on WhatsApp.
                        </p>
                    </div>

                    <form id="contactForm" class="space-y-6" novalidate>
                        @csrf
                        
                        <!-- Name & Email -->
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    minlength="2"
                                    maxlength="100"
                                    placeholder="John Doe"
                                    class="form-input w-full px-5 py-4 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300"
                                >
                                <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    required
                                    maxlength="255"
                                    placeholder="john@example.com"
                                    class="form-input w-full px-5 py-4 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300"
                                >
                                <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                        </div>

                        <!-- Phone & Subject -->
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Phone Number
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    maxlength="20"
                                    placeholder="+234 XXX XXX XXXX"
                                    class="form-input w-full px-5 py-4 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300"
                                >
                                <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Subject <span class="text-red-500">*</span>
                                </label>
                                <select 
                                    id="subject" 
                                    name="subject" 
                                    required
                                    class="form-input w-full px-5 py-4 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white outline-none transition-all duration-300 cursor-pointer"
                                >
                                    <option value="" disabled selected>Select a subject</option>
                                    @foreach($subjects as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="message" 
                                name="message" 
                                required
                                rows="5"
                                minlength="10"
                                maxlength="2000"
                                placeholder="Tell us how we can help you..."
                                class="form-input w-full px-5 py-4 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white placeholder-gray-400 outline-none transition-all duration-300 resize-none"
                            ></textarea>
                            <div class="flex justify-between items-center mt-1">
                                <p class="error-message text-red-500 text-sm hidden"></p>
                                <span id="charCount" class="text-sm text-gray-400 ml-auto">0 / 2000</span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            id="submitBtn"
                            class="w-full flex items-center justify-center px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-2xl text-white font-semibold text-lg btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span id="submitText">Send to WhatsApp</span>
                            <svg id="submitSpinner" class="hidden w-6 h-6 ml-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <svg id="submitIcon" class="w-6 h-6 ml-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </button>

                        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            You'll be redirected to WhatsApp to complete your message
                        </p>
                    </form>

                    <!-- Error Message -->
                    <div id="errorMessage" class="hidden mt-8 p-6 rounded-2xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-red-700 dark:text-red-400">Something went wrong!</h4>
                                <p id="errorText" class="text-red-600 dark:text-red-300 mt-1"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Info & Map -->
                <div class="space-y-8 reveal" style="transition-delay: 0.2s;">
                    
                    <!-- Business Hours -->
                    <div class="bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg border border-gray-100 dark:border-dark-600">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Business Hours</h3>
                                <p class="text-gray-500 dark:text-gray-400">When we're available</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-dark-600">
                                <span class="text-gray-600 dark:text-gray-300">Monday - Friday</span>
                                <span class="font-semibold text-gray-900 dark:text-white">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-gray-100 dark:border-dark-600">
                                <span class="text-gray-600 dark:text-gray-300">Saturday</span>
                                <span class="font-semibold text-gray-900 dark:text-white">10:00 AM - 4:00 PM</span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="text-gray-600 dark:text-gray-300">Sunday</span>
                                <span class="font-semibold text-red-500">Closed</span>
                            </div>
                        </div>

                        <div class="mt-6 p-4 rounded-xl bg-gold-50 dark:bg-gold-900/20 border border-gold-200 dark:border-gold-800">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm text-gold-700 dark:text-gold-300">
                                    <span class="font-semibold">WhatsApp:</span> Available 24/7 for quick inquiries
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Map here will be changed very soon  -->
                    <!-- ==================== LOCATION CARD - PREMIUM ENHANCED ==================== -->
                    <div class="group bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600 overflow-hidden relative">
                        
                        <!-- ===== Bouncing Location Badge - Top Left ===== -->
                        <div class="absolute top-4 left-4 z-20 animate-bounce-subtle">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:shadow-gold-400/30 transition-all duration-500">
                                <svg class="w-6 h-6 text-white drop-shadow-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <!-- Pulse ring behind badge -->
                            <div class="absolute inset-0 w-12 h-12 rounded-xl bg-gold-400 opacity-30 animate-ping"></div>
                        </div>

                        <!-- ===== Map Section ===== -->
                        <div class="relative h-56 sm:h-60 w-full overflow-hidden">
                            
                            <!-- Google Maps Embed - Akinremi Street, Ikeja, Lagos -->
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.3407015679!2d3.3440899!3d6.6050699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b922c40e0f2f7%3A0x7c7be5c77b06fd0a!2sAkinremi%20St%2C%20Ikeja%2C%20Lagos!5e0!3m2!1sen!2sng!4v1700000000000!5m2!1sen!2sng" 
                                width="100%" 
                                height="100%" 
                                style="border:0; filter: grayscale(30%) contrast(1.05);" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                                class="transition-all duration-700 group-hover:scale-110 group-hover:filter-none"
                                title="Zubeg Ideal Tech Hub Location - Akinremi Street, Ikeja, Lagos"
                            ></iframe>
                            
                            <!-- Dark overlay for better contrast -->
                            <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-transparent pointer-events-none opacity-60 group-hover:opacity-30 transition-opacity duration-500"></div>
                            
                            <!-- Bottom gradient fade into card -->
                            <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white dark:from-dark-700 to-transparent pointer-events-none"></div>
                            
                            <!-- Open in Google Maps Button - Top Right -->
                            <a 
                                href="https://www.google.com/maps/search/Akinremi+Street,+Ikeja,+Lagos,+Nigeria" 
                                target="_blank" 
                                class="absolute top-4 right-4 z-10 flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-white/90 dark:bg-dark-800/90 backdrop-blur-md shadow-lg text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gold-50 dark:hover:bg-gold-900/40 hover:text-gold-500 border border-white/50 dark:border-dark-600 transition-all duration-300 hover:scale-105"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                <span>View on Maps</span>
                            </a>

                            <!-- Floating Pin Marker on Map -->
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-full z-10 pointer-events-none opacity-0 group-hover:opacity-100 transition-all duration-500">
                                <div class="relative">
                                    <div class="w-8 h-8 bg-gold-500 rounded-full flex items-center justify-center shadow-lg animate-bounce-subtle">
                                        <div class="w-3 h-3 bg-white rounded-full"></div>
                                    </div>
                                    <div class="w-3 h-3 bg-gold-500 rotate-45 absolute -bottom-1 left-1/2 -translate-x-1/2"></div>
                                    <!-- Pin shadow -->
                                    <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-6 h-2 bg-black/20 rounded-full blur-sm"></div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== Details Section Below Map ===== -->
                        <div class="p-6 sm:p-8">
                            
                            <!-- Title with Gold Accent Line -->
                            <div class="flex items-center space-x-3 mb-1">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Our Location</h3>
                                <div class="flex-1 h-px bg-gradient-to-r from-gold-400/50 to-transparent"></div>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-5">Visit us or schedule a pickup</p>
                            
                            <!-- Address Info Cards -->
                            <div class="space-y-3 mb-6">
                                
                                <!-- Street Address -->
                                <div class="flex items-start space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-dark-600/50 hover:bg-gold-50 dark:hover:bg-gold-900/10 transition-all duration-300 group/item cursor-default">
                                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center flex-shrink-0 group-hover/item:from-gold-400/30 group-hover/item:to-gold-600/30 transition-all duration-300">
                                        <svg class="w-4.5 h-4.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">Akinremi Street</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Ikeja, Lagos, Nigeria</p>
                                    </div>
                                </div>

                                <!-- Business Hours -->
                                <div class="flex items-start space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-dark-600/50 hover:bg-gold-50 dark:hover:bg-gold-900/10 transition-all duration-300 group/item cursor-default">
                                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center flex-shrink-0 group-hover/item:from-gold-400/30 group-hover/item:to-gold-600/30 transition-all duration-300">
                                        <svg class="w-4.5 h-4.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Mon – Sat: 9AM – 6PM</p>
                                            <!-- Open/Closed Status Badge -->
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" id="storeStatus">
                                                <!-- Will be set by JavaScript below -->
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Sunday: Closed</p>
                                    </div>
                                </div>

                                <!-- Phone / WhatsApp -->
                                <a href="tel:+2349051756261" class="flex items-start space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-dark-600/50 hover:bg-gold-50 dark:hover:bg-gold-900/10 transition-all duration-300 group/item">
                                    <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-gold-400/20 to-gold-600/20 flex items-center justify-center flex-shrink-0 group-hover/item:from-gold-400/30 group-hover/item:to-gold-600/30 transition-all duration-300">
                                        <svg class="w-4.5 h-4.5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gold-500 group-hover/item:text-gold-600 transition-colors duration-300">+234 905 175 6261</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Tap to call or WhatsApp</p>
                                    </div>
                                    <!-- Arrow indicator -->
                                    <div class="ml-auto flex items-center self-center">
                                        <svg class="w-4 h-4 text-gray-400 group-hover/item:text-gold-500 group-hover/item:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </a>
                            </div>

                            <!-- Divider -->
                            <div class="h-px bg-gradient-to-r from-transparent via-gray-200 dark:via-dark-600 to-transparent mb-5"></div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-3">
                                
                                <!-- Get Directions -->
                                <a 
                                    href="https://www.google.com/maps/dir//Akinremi+Street,+Ikeja,+Lagos,+Nigeria" 
                                    target="_blank" 
                                    class="group/btn relative flex items-center justify-center px-4 py-3 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-white text-sm font-semibold overflow-hidden hover:shadow-lg hover:shadow-gold-400/20 hover:-translate-y-0.5 transition-all duration-300"
                                >
                                    <!-- Shine effect -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></div>
                                    <svg class="w-4 h-4 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                    <span class="relative z-10">Directions</span>
                                </a>

                                <!-- WhatsApp Chat -->
                                <a 
                                    href="https://wa.me/2349051756261?text=Hello%2C%20I%20want%20to%20visit%20your%20store%20at%20Akinremi%20Street%2C%20Ikeja" 
                                    target="_blank" 
                                    class="group/btn relative flex items-center justify-center px-4 py-3 rounded-xl bg-green-500 hover:bg-green-600 text-white text-sm font-semibold overflow-hidden hover:shadow-lg hover:shadow-green-400/20 hover:-translate-y-0.5 transition-all duration-300"
                                >
                                    <!-- Shine effect -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover/btn:translate-x-full transition-transform duration-700"></div>
                                    <svg class="w-4 h-4 mr-2 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path>
                                    </svg>
                                    <span class="relative z-10">Chat Us</span>
                                </a>
                            </div>
                        </div>
                    </div>



                    <!-- Social Links -->
                    <div class="bg-white dark:bg-dark-700 rounded-3xl p-8 shadow-lg border border-gray-100 dark:border-dark-600">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Follow Us</h3>
                        <div class="flex flex-wrap gap-4">
                            <a href="https://www.instagram.com/zubeg_ideal_tech_hub" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-500 text-white hover:scale-110 transition-transform duration-300 shadow-lg" aria-label="Instagram">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="https://www.facebook.com/people/Zubeg-techbro-with-vibes/61552373290240/" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-600 text-white hover:scale-110 transition-transform duration-300 shadow-lg" aria-label="Facebook">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/></svg>
                            </a>
                            <a href="#" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-sky-500 text-white hover:scale-110 transition-transform duration-300 shadow-lg" aria-label="Twitter">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                            </a>
                            <a href="https://www.youtube.com/channel/UCOdle8fy3zWRaAGbtgbSQoA" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-red-600 text-white hover:scale-110 transition-transform duration-300 shadow-lg" aria-label="YouTube">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                            </a>
                            <a href="#" class="flex items-center justify-center w-14 h-14 rounded-2xl bg-black text-white hover:scale-110 transition-transform duration-300 shadow-lg" aria-label="TikTok">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FAQ SECTION ==================== -->
    <section class="py-20 lg:py-32 bg-gray-50 dark:bg-dark-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <span class="inline-block px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold mb-4">FAQ</span>
                <h2 id="FAQStart" class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Frequently Asked <span class="text-gradient-gold">Questions</span>
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Find quick answers to common questions
                </p>
            </div>

            <div class="space-y-4 stagger-children" id="faqContainer">
                
                @php
                    $faqs = [
                        ['question' => 'Are your products original and authentic?', 'answer' => 'Absolutely! We guarantee 100% authenticity on all our products. We source our devices directly from authorized distributors and reputable suppliers. Our tagline "What you order is what you get" reflects our commitment to transparency and quality.'],
                        ['question' => 'How do I place an order?', 'answer' => 'Ordering is simple! Browse our products, click on any item you\'re interested in, and tap the "Buy via WhatsApp" button. This will open a conversation with our team with your selected product details pre-filled. Our team will guide you through the payment and delivery process.'],
                        ['question' => 'Do you offer delivery services?', 'answer' => 'Yes! We deliver nationwide across Nigeria. Delivery within Lagos typically takes 1-2 business days, while other states may take 3-5 business days. Delivery fees vary based on location and will be communicated before you complete your order.'],
                        ['question' => 'What payment methods do you accept?', 'answer' => 'We accept bank transfers to our official business account, and we also support payment on delivery (POD) for orders within Lagos. All payment details will be shared via WhatsApp during your order process.'],
                        ['question' => 'What is your return/exchange policy?', 'answer' => 'We offer a 7-day return policy for products in their original condition with packaging. If you receive a defective product, please contact us immediately via WhatsApp for a quick resolution. We\'re committed to ensuring your complete satisfaction.'],
                        ['question' => 'Do your products come with warranty?', 'answer' => 'Yes! All brand new products come with manufacturer warranty. UK used devices typically have a 30-day warranty from us. Warranty details vary by product and will be communicated at the time of purchase.'],
                    ];
                @endphp

                @foreach($faqs as $index => $faq)
                <div class="faq-item bg-white dark:bg-dark-700 rounded-2xl shadow-lg border border-gray-100 dark:border-dark-600 overflow-hidden transition-all duration-300">
                    <button class="faq-toggle w-full flex items-center justify-between p-6 text-left focus:outline-none" aria-expanded="false" aria-controls="faq-answer-{{ $index }}">
                        <span class="font-semibold text-gray-900 dark:text-white pr-4 text-base sm:text-lg">{{ $faq['question'] }}</span>
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center transition-all duration-300">
                            <svg class="faq-icon w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>
                    <div class="faq-answer px-6" id="faq-answer-{{ $index }}" role="region">
                        <p class="leading-relaxed">{{ $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach

            </div>

            <!-- Still Have Questions CTA -->
            <div class="mt-12 text-center reveal">
                <p class="text-gray-600 dark:text-gray-300 mb-4">Still have questions?</p>
                <a href="https://wa.me/2349051756261?text=Hello%2C%20I%20have%20a%20question" target="_blank" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-2xl text-white font-semibold text-lg btn-shine hover:glow-gold transition-all duration-300 hover:-translate-y-1">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Chat with Us
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ==================== CONTACT FORM ELEMENTS ====================
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    const submitIcon = document.getElementById('submitIcon');
    const errorMessage = document.getElementById('errorMessage');
    const errorText = document.getElementById('errorText');
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');


    // ==================== CHARACTER COUNT ====================
    if (messageTextarea && charCount) {
        messageTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length + ' / 2000';
        });
    }


    // ==================== EMAIL VALIDATION ====================
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }


    // ==================== INPUT ERROR HELPERS ====================
    function showInputError(input, message) {
        input.classList.add('error');
        input.classList.remove('valid');
        var errorEl = input.parentElement.querySelector('.error-message');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.classList.remove('hidden');
        }
    }

    function showInputValid(input) {
        input.classList.remove('error');
        input.classList.add('valid');
        var errorEl = input.parentElement.querySelector('.error-message');
        if (errorEl) {
            errorEl.classList.add('hidden');
        }
    }

    function validateField(input) {
        var value = input.value.trim();

        if (input.required && !value) {
            showInputError(input, 'Please fill in this field');
            return false;
        }

        if (input.type === 'email' && value && !validateEmail(value)) {
            showInputError(input, 'Please enter a valid email');
            return false;
        }

        if (input.minLength && value.length < input.minLength) {
            showInputError(input, 'Minimum ' + input.minLength + ' characters');
            return false;
        }

        showInputValid(input);
        return true;
    }


    // ==================== REAL-TIME VALIDATION ====================
    if (contactForm) {
        contactForm.querySelectorAll('input, select, textarea').forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(input);
            });
            input.addEventListener('input', function() {
                if (input.classList.contains('error')) {
                    validateField(input);
                }
            });
        });
    }


    // ==================== CONTACT FORM SUBMISSION ====================
    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            if (errorMessage) {
                errorMessage.classList.add('hidden');
            }

            // Validate all fields
            var isValid = true;
            contactForm.querySelectorAll('input, select, textarea').forEach(function(input) {
                if (!validateField(input)) {
                    isValid = false;
                }
            });

            if (!isValid) {
                var firstError = contactForm.querySelector('.error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }

            // Loading state
            submitBtn.disabled = true;
            submitText.textContent = 'Processing...';
            submitSpinner.classList.remove('hidden');
            submitIcon.classList.add('hidden');

            try {
                var formData = new FormData(contactForm);

                var csrfToken = '';
                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfInput = document.querySelector('input[name="_token"]');
                if (csrfMeta) {
                    csrfToken = csrfMeta.content;
                } else if (csrfInput) {
                    csrfToken = csrfInput.value;
                }

                var response = await fetch(contactForm.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                var data = await response.json();

                if (response.ok && data.success && data.whatsapp_url) {
                    // Redirect to WhatsApp
                    window.open(data.whatsapp_url, '_blank');

                    // Reset form
                    contactForm.reset();
                    if (charCount) {
                        charCount.textContent = '0 / 2000';
                    }
                    contactForm.querySelectorAll('input, select, textarea').forEach(function(input) {
                        input.classList.remove('error', 'valid');
                    });
                } else {
                    throw new Error(data.message || 'Something went wrong');
                }

            } catch (error) {
                if (errorMessage) {
                    errorMessage.classList.remove('hidden');
                }
                if (errorText) {
                    errorText.textContent = error.message || 'Please try again or contact us directly via WhatsApp.';
                }
                if (errorMessage) {
                    errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } finally {
                submitBtn.disabled = false;
                submitText.textContent = 'Send to WhatsApp';
                submitSpinner.classList.add('hidden');
                submitIcon.classList.remove('hidden');
            }
        });
    }


    // ==========================================================
    // ==================== FAQ ACCORDION =======================
    // ==========================================================
    // THIS IS THE ONLY FAQ HANDLER - NO DUPLICATES
    // ==========================================================

    function initFaqAccordion() {
        var faqToggles = document.querySelectorAll('.faq-toggle');

        if (!faqToggles.length) {
            console.warn('No FAQ toggle buttons found.');
            return;
        }

        faqToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Get parent FAQ item
                var faqItem = this.closest('.faq-item');
                if (!faqItem) return;

                // Get answer panel
                var answer = faqItem.querySelector('.faq-answer');
                if (!answer) return;

                // Get icon
                var icon = this.querySelector('.faq-icon');

                // Check if currently open
                var isCurrentlyOpen = faqItem.classList.contains('active');

                // ===== STEP 1: CLOSE ALL OTHER FAQ ITEMS =====
                var allFaqItems = document.querySelectorAll('.faq-item');
                allFaqItems.forEach(function(item) {
                    if (item === faqItem) return;

                    item.classList.remove('active');

                    var itemAnswer = item.querySelector('.faq-answer');
                    if (itemAnswer) {
                        itemAnswer.classList.remove('open');
                    }

                    var itemIcon = item.querySelector('.faq-icon');
                    if (itemIcon) {
                        itemIcon.style.transform = 'rotate(0deg)';
                    }

                    var itemToggle = item.querySelector('.faq-toggle');
                    if (itemToggle) {
                        itemToggle.setAttribute('aria-expanded', 'false');
                    }
                });

                // ===== STEP 2: TOGGLE CURRENT FAQ ITEM =====
                if (isCurrentlyOpen) {
                    // Close it
                    faqItem.classList.remove('active');
                    answer.classList.remove('open');
                    if (icon) {
                        icon.style.transform = 'rotate(0deg)';
                    }
                    this.setAttribute('aria-expanded', 'false');
                } else {
                    // Open it
                    faqItem.classList.add('active');
                    answer.classList.add('open');
                    if (icon) {
                        icon.style.transform = 'rotate(180deg)';
                    }
                    this.setAttribute('aria-expanded', 'true');

                    // Smooth scroll to opened FAQ
                    var self = faqItem;
                    setTimeout(function() {
                        var navbar = document.getElementById('navbar');
                        var navbarHeight = navbar ? navbar.offsetHeight : 80;
                        var faqItemTop = self.getBoundingClientRect().top + window.pageYOffset - navbarHeight - 20;

                        window.scrollTo({
                            top: faqItemTop,
                            behavior: 'smooth'
                        });
                    }, 150);
                }
            });
        });

        console.log('✅ FAQ Accordion initialized with ' + faqToggles.length + ' items');
    }

    // Initialize FAQ
    initFaqAccordion();


    // ==================== SCROLL REVEAL ====================
    var revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal, .stagger-children').forEach(function(el) {
        revealObserver.observe(el);
    });


    // ==================== DONE ====================
    console.log('✅ Contact page fully initialized!');

});


(function() {
    var statusEl = document.getElementById('storeStatus');
    if (!statusEl) return;

    var now = new Date();
    var day = now.getDay();    // 0=Sunday, 1=Monday ... 6=Saturday
    var hour = now.getHours(); // 0-23

    // Check if store is currently open
    // Open: Monday(1) to Saturday(6), 9AM to 6PM
    var isOpen = (day >= 1 && day <= 6) && (hour >= 9 && hour < 18);

    if (isOpen) {
        statusEl.textContent = 'Open Now';
        statusEl.classList.add('bg-green-100', 'dark:bg-green-900/30', 'text-green-600', 'dark:text-green-400');
    } else {
        statusEl.textContent = 'Closed';
        statusEl.classList.add('bg-red-100', 'dark:bg-red-900/30', 'text-red-600', 'dark:text-red-400');
    }
})();
</script>
@endpush