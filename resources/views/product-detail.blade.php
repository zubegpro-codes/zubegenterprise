@extends('layouts.app')

@section('title', 'Product Detail - Zubeg')

@section('content')
    <!-- ==================== BREADCRUMB ==================== -->
    <section class="pt-32 pb-4 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm animate-fade-in">
                <a href="{{ route('home') }}" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="{{ route('products') }}" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300">Products</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="#" id="breadcrumbCategory" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300 capitalize">Category</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gold-500 font-medium truncate max-w-[200px]" id="breadcrumbProduct">Loading...</span>
            </nav>
        </div>
    </section>

    <!-- ==================== PRODUCT DETAIL ==================== -->
    <section class="py-8 lg:py-12 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Loading State -->
            <div id="loadingState" class="grid lg:grid-cols-2 gap-12">
                <div class="space-y-4">
                    <div class="aspect-square bg-gray-200 dark:bg-dark-600 rounded-3xl animate-pulse"></div>
                    <div class="flex gap-4">
                        <div class="w-20 h-20 bg-gray-200 dark:bg-dark-600 rounded-xl animate-pulse"></div>
                        <div class="w-20 h-20 bg-gray-200 dark:bg-dark-600 rounded-xl animate-pulse"></div>
                        <div class="w-20 h-20 bg-gray-200 dark:bg-dark-600 rounded-xl animate-pulse"></div>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="h-8 bg-gray-200 dark:bg-dark-600 rounded-full w-3/4 animate-pulse"></div>
                    <div class="h-6 bg-gray-200 dark:bg-dark-600 rounded-full w-1/2 animate-pulse"></div>
                    <div class="h-12 bg-gray-200 dark:bg-dark-600 rounded-full w-1/3 animate-pulse"></div>
                    <div class="space-y-2">
                        <div class="h-4 bg-gray-200 dark:bg-dark-600 rounded-full w-full animate-pulse"></div>
                        <div class="h-4 bg-gray-200 dark:bg-dark-600 rounded-full w-5/6 animate-pulse"></div>
                    </div>
                    <div class="h-14 bg-gray-200 dark:bg-dark-600 rounded-2xl w-full animate-pulse"></div>
                </div>
            </div>

            <!-- Product Not Found -->
            <div id="notFoundState" class="hidden text-center py-20">
                <div class="w-24 h-24 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Product Not Found</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">Sorry, we couldn't find the product you're looking for.</p>
                <a href="{{ route('products') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold hover:shadow-lg transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Products
                </a>
            </div>

            <!-- Product Content -->
            <div id="productContent" class="hidden">
                <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
                    
                    <!-- ==================== IMAGE GALLERY ==================== -->
                    <div class="space-y-4 animate-slide-up">
                        <div class="relative group">
                            <div class="aspect-square rounded-3xl overflow-hidden bg-gray-50 dark:bg-dark-700 border border-gray-100 dark:border-dark-600 shadow-xl">
                                <img id="mainImage" src="" alt="" class="w-full h-full object-cover cursor-zoom-in transition-transform duration-500 hover:scale-105">
                            </div>
                            
                            <button id="prevImageBtn" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 dark:bg-dark-700/90 backdrop-blur-sm shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110">
                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button id="nextImageBtn" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 dark:bg-dark-700/90 backdrop-blur-sm shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110">
                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>

                            <button id="expandImageBtn" class="absolute top-4 right-4 w-12 h-12 rounded-full bg-white/90 dark:bg-dark-700/90 backdrop-blur-sm shadow-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:scale-110">
                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                </svg>
                            </button>

                            <div id="productBadge" class="absolute top-4 left-4 hidden"></div>
                        </div>

                        <div class="flex gap-3 overflow-x-auto pb-2 hide-scrollbar" id="thumbnailsContainer"></div>
                    </div>

                    <!-- ==================== PRODUCT INFO ==================== -->
                    <div class="space-y-6 animate-slide-up" style="animation-delay: 0.1s;">
                        
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="#" id="productCategoryLink" class="px-4 py-2 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm font-semibold capitalize">
                                <span id="productCategory">Category</span>
                            </a>
                            <span class="text-gray-400">•</span>
                            <span id="productBrand" class="text-gray-600 dark:text-gray-300 font-medium">Brand</span>
                            <span class="text-gray-400">•</span>
                            <span id="productCondition" class="px-3 py-1 rounded-full text-sm font-medium capitalize"></span>
                        </div>

                        <h1 id="productTitle" class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white leading-tight">Product Title</h1>

                        <div class="flex items-center space-x-4">
                            <span id="stockStatus" class="font-medium flex items-center"></span>
                        </div>

                        <div class="flex items-baseline gap-4">
                            <span id="productPrice" class="text-3xl sm:text-4xl font-bold text-gradient-gold">₦0</span>
                        </div>

                        <p id="productDescription" class="text-gray-600 dark:text-gray-300 leading-relaxed">Product description...</p>

                        <div id="quickSpecs" class="grid grid-cols-2 gap-4 p-6 rounded-2xl bg-gray-50 dark:bg-dark-700 border border-gray-100 dark:border-dark-600"></div>

                        <hr class="border-gray-200 dark:border-dark-600">

                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <span class="text-gray-600 dark:text-gray-300 font-medium">Quantity:</span>
                                <div class="flex items-center border border-gray-200 dark:border-dark-600 rounded-xl overflow-hidden">
                                    <button id="decreaseQty" class="w-12 h-12 flex items-center justify-center hover:bg-gray-100 dark:hover:bg-dark-600 transition-colors duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                    <input type="number" id="quantityInput" value="1" min="1" max="10" class="w-16 h-12 text-center border-x border-gray-200 dark:border-dark-600 bg-transparent text-gray-900 dark:text-white font-semibold focus:outline-none">
                                    <button id="increaseQty" class="w-12 h-12 flex items-center justify-center hover:bg-gray-100 dark:hover:bg-dark-600 transition-colors duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="#" id="whatsappBuyBtn" target="_blank" class="flex-1 flex items-center justify-center space-x-3 px-8 py-4 bg-green-500 hover:bg-green-600 rounded-2xl text-white font-semibold text-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    <span>Buy via WhatsApp</span>
                                </a>

                                <a href="#" id="notwhatsapp" target="_blank" class="flex-1 flex items-center justify-center space-x-3 px-8 py-4 bg-red-500 hover:bg-red-600 rounded-2xl text-white font-semibold text-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                                    <span>I don't use whatsapp</span>
                                </a>

                                <button id="wishlistBtn" class="w-14 h-14 sm:w-auto sm:px-6 flex items-center justify-center rounded-2xl border-2 border-gray-200 dark:border-dark-600 hover:border-gold-400 transition-all duration-300 group">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </button>

                                <button id="shareBtn" class="w-14 h-14 sm:w-auto sm:px-6 flex items-center justify-center rounded-2xl border-2 border-gray-200 dark:border-dark-600 hover:border-gold-400 transition-all duration-300 group">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-gold-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Trust Badges -->
                        <div class="grid grid-cols-3 gap-4 pt-6">
                            <div class="flex flex-col items-center text-center p-4 rounded-2xl bg-gray-50 dark:bg-dark-700">
                                <div class="w-12 h-12 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center mb-2">
                                    <i class="fas fa-shield-halved text-gold-500 text-xl"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-300">100% Original</span>
                            </div>
                            <div class="flex flex-col items-center text-center p-4 rounded-2xl bg-gray-50 dark:bg-dark-700">
                                <div class="w-12 h-12 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center mb-2">
                                    <i class="fas fa-bolt text-gold-500 text-xl"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-300">Fast Delivery</span>
                            </div>
                            <div class="flex flex-col items-center text-center p-4 rounded-2xl bg-gray-50 dark:bg-dark-700">
                                <div class="w-12 h-12 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center mb-2">
                                    <i class="fas fa-headset text-gold-500 text-xl"></i>
                                </div>
                                <span class="text-xs font-medium text-gray-600 dark:text-gray-300">24/7 Support</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ==================== TABS ==================== -->
                <div class="mt-16 animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="flex border-b border-gray-200 dark:border-dark-600 overflow-x-auto">
                        <button class="tab-btn px-6 py-4 text-sm font-semibold border-b-2 border-gold-400 text-gold-500 whitespace-nowrap" data-tab="description">Description</button>
                        <button class="tab-btn px-6 py-4 text-sm font-semibold border-b-2 border-transparent text-gray-500 dark:text-gray-400 whitespace-nowrap" data-tab="specifications">Specifications</button>
                    </div>

                    <div class="py-8">
                        <div id="tab-description" class="tab-content">
                            <p id="fullDescription" class="text-gray-600 dark:text-gray-300 leading-relaxed">Full product description...</p>
                        </div>
                        <div id="tab-specifications" class="tab-content hidden">
                            <div class="grid sm:grid-cols-2 gap-4" id="specificationsGrid"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== RELATED PRODUCTS ==================== -->
    <section class="py-16 lg:py-24 bg-gray-50 dark:bg-dark-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    You May Also <span class="text-gradient-gold">Like</span>
                </h2>
                <p class="text-gray-600 dark:text-gray-300">Similar products you might be interested in</p>
            </div>
            <div id="relatedProducts" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
        </div>
    </section>

    <!-- ==================== LIGHTBOX ==================== -->
    <div id="lightbox" class="fixed inset-0 z-[100] bg-black/95 hidden items-center justify-center">
        <button id="closeLightbox" class="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <button id="lightboxPrev" class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button id="lightboxNext" class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-all">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
        <img id="lightboxImage" src="" alt="" class="max-w-[90vw] max-h-[90vh] object-contain">
        <p id="lightboxCounter" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white text-sm bg-black/50 px-4 py-2 rounded-full">1 / 1</p>
    </div>

    <!-- ==================== SHARE MODAL ==================== -->
    <div id="shareModal" class="fixed inset-0 z-[90] bg-black/60 hidden items-center justify-center p-4">
        <div class="bg-white dark:bg-dark-700 rounded-3xl w-full max-w-md p-8 relative">
            <button id="closeShareModal" class="absolute top-4 right-4 w-10 h-10 rounded-full hover:bg-gray-100 dark:hover:bg-dark-600 flex items-center justify-center">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Share this Product</h3>

            <div class="flex items-center gap-3 mb-6">
                <input type="text" id="shareUrl" readonly class="flex-1 px-4 py-3 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 text-sm text-gray-600 dark:text-gray-300">
                <button id="copyUrlBtn" class="px-4 py-3 rounded-xl bg-gold-500 text-white font-medium hover:bg-gold-600 transition-colors">Copy</button>
            </div>

            <div class="flex justify-center gap-4">
                <a id="shareWhatsApp" href="#" target="_blank" class="w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 flex items-center justify-center text-white transition-all hover:scale-110">
                    <i class="fab fa-whatsapp text-2xl"></i>
                </a>
                <a id="shareFacebook" href="#" target="_blank" class="w-14 h-14 rounded-full bg-blue-600 hover:bg-blue-700 flex items-center justify-center text-white transition-all hover:scale-110">
                    <i class="fab fa-facebook-f text-2xl"></i>
                </a>
                <a id="shareTwitter" href="#" target="_blank" class="w-14 h-14 rounded-full bg-sky-500 hover:bg-sky-600 flex items-center justify-center text-white transition-all hover:scale-110">
                    <i class="fab fa-twitter text-2xl"></i>
                </a>
                <button id="copyLinkBtn" class="w-14 h-14 rounded-full bg-gray-200 dark:bg-dark-600 hover:bg-gray-300 dark:hover:bg-dark-500 flex items-center justify-center transition-all hover:scale-110">
                    <i class="fas fa-link text-gray-600 dark:text-gray-300 text-xl"></i>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        /**
         * ============================================
         * ZUBEG - PRODUCT DETAIL PAGE SCRIPT
         * ============================================
         */

        (function() {
            'use strict';

            // ==================== CONFIG ====================
            const PRODUCT_ID = {{ $productId }};
            const WHATSAPP_NUMBER = '2349051756261';

            // ==================== DOM ELEMENTS ====================
            const loadingState = document.getElementById('loadingState');
            const notFoundState = document.getElementById('notFoundState');
            const productContent = document.getElementById('productContent');
            const mainImage = document.getElementById('mainImage');
            const thumbnailsContainer = document.getElementById('thumbnailsContainer');
            const prevImageBtn = document.getElementById('prevImageBtn');
            const nextImageBtn = document.getElementById('nextImageBtn');
            const expandImageBtn = document.getElementById('expandImageBtn');
            const productBadge = document.getElementById('productBadge');
            const breadcrumbCategory = document.getElementById('breadcrumbCategory');
            const breadcrumbProduct = document.getElementById('breadcrumbProduct');
            const productCategory = document.getElementById('productCategory');
            const productCategoryLink = document.getElementById('productCategoryLink');
            const productBrand = document.getElementById('productBrand');
            const productCondition = document.getElementById('productCondition');
            const productTitle = document.getElementById('productTitle');
            const stockStatus = document.getElementById('stockStatus');
            const productPrice = document.getElementById('productPrice');
            const productDescription = document.getElementById('productDescription');
            const quickSpecs = document.getElementById('quickSpecs');
            const fullDescription = document.getElementById('fullDescription');
            const specificationsGrid = document.getElementById('specificationsGrid');
            const quantityInput = document.getElementById('quantityInput');
            const decreaseQtyBtn = document.getElementById('decreaseQty');
            const increaseQtyBtn = document.getElementById('increaseQty');
            const whatsappBuyBtn = document.getElementById('whatsappBuyBtn');
            const wishlistBtn = document.getElementById('wishlistBtn');
            const shareBtn = document.getElementById('shareBtn');
            const relatedProducts = document.getElementById('relatedProducts');

            // Lightbox
            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            const lightboxCounter = document.getElementById('lightboxCounter');
            const closeLightboxBtn = document.getElementById('closeLightbox');
            const lightboxPrev = document.getElementById('lightboxPrev');
            const lightboxNext = document.getElementById('lightboxNext');

            // Share modal
            const shareModal = document.getElementById('shareModal');
            const closeShareModalBtn = document.getElementById('closeShareModal');
            const shareUrl = document.getElementById('shareUrl');
            const copyUrlBtn = document.getElementById('copyUrlBtn');
            const copyLinkBtn = document.getElementById('copyLinkBtn');
            const shareWhatsApp = document.getElementById('shareWhatsApp');
            const shareFacebook = document.getElementById('shareFacebook');
            const shareTwitter = document.getElementById('shareTwitter');

            // ==================== STATE ====================
            let currentProduct = null;
            let productImages = [];
            let currentImageIndex = 0;
            let quantity = 1;

            // ==================== FETCH PRODUCT ====================
            async function fetchProduct() {
                try {
                    currentProduct = await apiCall(`/products/${PRODUCT_ID}`);
                    
                    // Set images
                    productImages = currentProduct.image_urls || [];
                    if (productImages.length === 0) {
                        productImages = [currentProduct.primary_image || 'https://via.placeholder.com/600x600?text=No+Image'];
                    }

                    // Render
                    loadingState.classList.add('hidden');
                    renderProduct(currentProduct);
                    productContent.classList.remove('hidden');

                    // Fetch related
                    fetchRelatedProducts();

                    // Update page title
                    document.title = `${currentProduct.name} | Zubeg Ideal Tech Hub`;

                    console.log('✅ Product loaded:', currentProduct.name);

                } catch (error) {
                    console.error('❌ Error loading product:', error);
                    loadingState.classList.add('hidden');
                    notFoundState.classList.remove('hidden');
                }
            }

            async function fetchRelatedProducts() {
                try {
                    const related = await apiCall(`/products/${PRODUCT_ID}/related`);
                    renderRelatedProducts(related);
                } catch (error) {
                    console.error('Failed to load related products:', error);
                }
            }

            // ==================== RENDER PRODUCT ====================
            function renderProduct(product) {
                // Breadcrumb
                breadcrumbCategory.textContent = product.category;
                breadcrumbCategory.href = `/products?category=${product.category}`;
                breadcrumbProduct.textContent = product.name;

                // Category & Brand
                productCategory.textContent = product.category;
                productCategoryLink.href = `/products?category=${product.category}`;
                productBrand.textContent = product.brand;

                // Condition
                productCondition.textContent = (product.condition || 'new').replace('-', ' ');
                if (product.condition === 'new') {
                    productCondition.classList.add('bg-green-100', 'dark:bg-green-900/30', 'text-green-600', 'dark:text-green-400');
                } else if (product.condition === 'uk-used') {
                    productCondition.classList.add('bg-blue-100', 'dark:bg-blue-900/30', 'text-blue-600', 'dark:text-blue-400');
                } else {
                    productCondition.classList.add('bg-purple-100', 'dark:bg-purple-900/30', 'text-purple-600', 'dark:text-purple-400');
                }

                // Title
                productTitle.textContent = product.name;

                // Stock
                if (product.stock > 0) {
                    stockStatus.innerHTML = `
                        <span class="text-green-500 font-medium flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>In Stock (${product.stock} available)
                        </span>`;
                } else {
                    stockStatus.innerHTML = `
                        <span class="text-red-500 font-medium flex items-center">
                            <i class="fas fa-times-circle mr-2"></i>Out of Stock
                        </span>`;
                }

                // Price
                productPrice.textContent = formatPrice(product.price);

                // Description
                productDescription.textContent = product.description || 'No description available.';
                fullDescription.textContent = product.description || 'No description available.';

                // Images
                renderImages();

                // Quick Specs
                renderQuickSpecs(product);

                // Full Specifications
                renderSpecifications(product);

                // WhatsApp link
                updateWhatsAppLink();

                // Share URLs
                updateShareLinks(product);
            }

            // ==================== IMAGES ====================
            function renderImages() {
                // Main image
                mainImage.src = productImages[0];
                mainImage.alt = currentProduct.name;

                // Thumbnails
                if (productImages.length > 1) {
                    thumbnailsContainer.innerHTML = productImages.map((img, index) => `
                        <button class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden border-2 ${index === 0 ? 'border-gold-400' : 'border-gray-200 dark:border-dark-600'} hover:border-gold-400 transition-all duration-300" data-index="${index}">
                            <img src="${img}" alt="Thumbnail ${index + 1}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/80'">
                        </button>
                    `).join('');

                    thumbnailsContainer.querySelectorAll('button').forEach(btn => {
                        btn.addEventListener('click', () => setActiveImage(parseInt(btn.dataset.index)));
                    });
                } else {
                    thumbnailsContainer.innerHTML = '';
                }
            }

            function setActiveImage(index) {
                currentImageIndex = index;
                mainImage.src = productImages[index];

                thumbnailsContainer.querySelectorAll('button').forEach((btn, i) => {
                    if (i === index) {
                        btn.classList.add('border-gold-400');
                        btn.classList.remove('border-gray-200', 'dark:border-dark-600');
                    } else {
                        btn.classList.remove('border-gold-400');
                        btn.classList.add('border-gray-200', 'dark:border-dark-600');
                    }
                });
            }

            // ==================== SPECS ====================
            function renderQuickSpecs(product) {
                const specs = [];
                if (product.ram) specs.push({ label: 'RAM', value: product.ram });
                if (product.storage) specs.push({ label: 'Storage', value: product.storage });
                if (product.brand) specs.push({ label: 'Brand', value: product.brand });
                if (product.condition) specs.push({ label: 'Condition', value: product.condition.replace('-', ' ') });

                if (specs.length === 0) {
                    quickSpecs.classList.add('hidden');
                    return;
                }

                quickSpecs.innerHTML = specs.map(spec => `
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center">
                            <i class="fas fa-check-circle text-gold-500"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">${spec.label}</p>
                            <p class="font-semibold text-gray-900 dark:text-white capitalize">${spec.value}</p>
                        </div>
                    </div>
                `).join('');
            }

            function renderSpecifications(product) {
                const allSpecs = [
                    { label: 'Brand', value: product.brand },
                    { label: 'Category', value: product.category },
                    { label: 'Condition', value: (product.condition || '').replace('-', ' ') },
                ];

                if (product.ram) allSpecs.push({ label: 'RAM', value: product.ram });
                if (product.storage) allSpecs.push({ label: 'Storage', value: product.storage });

                specificationsGrid.innerHTML = allSpecs.map(spec => `
                    <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 dark:bg-dark-700">
                        <span class="text-gray-500 dark:text-gray-400">${spec.label}</span>
                        <span class="font-semibold text-gray-900 dark:text-white capitalize">${spec.value}</span>
                    </div>
                `).join('');
            }

            // ==================== WHATSAPP ====================
            function updateWhatsAppLink() {
                const message = `Hello, I want to buy:\n\n*${currentProduct.name}*\nPrice: ${formatPrice(currentProduct.price)}\nQuantity: ${quantity}\n\nPlease provide more details.`;
                whatsappBuyBtn.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
            }

            // ==================== SHARE ====================
            function updateShareLinks(product) {
                const url = window.location.href;
                const text = `Check out ${product.name} at Zubeg Ideal Tech Hub - ${formatPrice(product.price)}`;

                shareUrl.value = url;
                shareWhatsApp.href = `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`;
                shareFacebook.href = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                shareTwitter.href = `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`;
            }

            // ==================== RELATED PRODUCTS ====================
            function renderRelatedProducts(products) {
                if (products.length === 0) {
                    relatedProducts.innerHTML = '<p class="col-span-full text-center text-gray-500 py-8">No related products found.</p>';
                    return;
                }

                relatedProducts.innerHTML = products.map(product => {
                    const imageUrl = product.primary_image || 'https://via.placeholder.com/400x300?text=No+Image';
                    return `
                        <a href="/products/${product.id}" class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                            <div class="relative h-48 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                                <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover img-zoom" loading="lazy" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full capitalize">${product.category}</span>
                                    <span class="text-xs text-gray-400">${product.brand}</span>
                                </div>
                                <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">${product.name}</h3>
                                <span class="text-xl font-bold text-gradient-gold">${formatPrice(product.price)}</span>
                            </div>
                        </a>
                    `;
                }).join('');
            }

            // ==================== IMAGE NAVIGATION ====================
            if (prevImageBtn) {
                prevImageBtn.addEventListener('click', () => {
                    const newIndex = currentImageIndex > 0 ? currentImageIndex - 1 : productImages.length - 1;
                    setActiveImage(newIndex);
                });
            }

            if (nextImageBtn) {
                nextImageBtn.addEventListener('click', () => {
                    const newIndex = currentImageIndex < productImages.length - 1 ? currentImageIndex + 1 : 0;
                    setActiveImage(newIndex);
                });
            }

            // ==================== LIGHTBOX ====================
            function openLightbox() {
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                updateLightboxImage();
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                document.body.style.overflow = '';
            }

            function updateLightboxImage() {
                lightboxImage.src = productImages[currentImageIndex];
                lightboxCounter.textContent = `${currentImageIndex + 1} / ${productImages.length}`;
            }

            if (expandImageBtn) expandImageBtn.addEventListener('click', openLightbox);
            if (mainImage) mainImage.addEventListener('click', openLightbox);
            if (closeLightboxBtn) closeLightboxBtn.addEventListener('click', closeLightbox);

            if (lightbox) {
                lightbox.addEventListener('click', (e) => {
                    if (e.target === lightbox) closeLightbox();
                });
            }

            if (lightboxPrev) {
                lightboxPrev.addEventListener('click', () => {
                    currentImageIndex = currentImageIndex > 0 ? currentImageIndex - 1 : productImages.length - 1;
                    updateLightboxImage();
                    setActiveImage(currentImageIndex);
                });
            }

            if (lightboxNext) {
                lightboxNext.addEventListener('click', () => {
                    currentImageIndex = currentImageIndex < productImages.length - 1 ? currentImageIndex + 1 : 0;
                    updateLightboxImage();
                    setActiveImage(currentImageIndex);
                });
            }

            // ==================== QUANTITY ====================
            if (decreaseQtyBtn) {
                decreaseQtyBtn.addEventListener('click', () => {
                    if (quantity > 1) {
                        quantity--;
                        quantityInput.value = quantity;
                        updateWhatsAppLink();
                    }
                });
            }

            if (increaseQtyBtn) {
                increaseQtyBtn.addEventListener('click', () => {
                    const maxQty = currentProduct ? Math.min(currentProduct.stock, 10) : 10;
                    if (quantity < maxQty) {
                        quantity++;
                        quantityInput.value = quantity;
                        updateWhatsAppLink();
                    }
                });
            }

            if (quantityInput) {
                quantityInput.addEventListener('change', () => {
                    const val = parseInt(quantityInput.value);
                    const maxQty = currentProduct ? Math.min(currentProduct.stock, 10) : 10;
                    if (val >= 1 && val <= maxQty) {
                        quantity = val;
                    } else {
                        quantityInput.value = quantity;
                    }
                    updateWhatsAppLink();
                });
            }

            // ==================== WISHLIST ====================
            if (wishlistBtn) {
                wishlistBtn.addEventListener('click', () => {
                    const svg = wishlistBtn.querySelector('svg');
                    const isFilled = svg.getAttribute('fill') === 'currentColor';

                    if (isFilled) {
                        svg.setAttribute('fill', 'none');
                        svg.classList.remove('text-red-500');
                        svg.classList.add('text-gray-400');
                        showToast('Removed from wishlist', 'info');
                    } else {
                        svg.setAttribute('fill', 'currentColor');
                        svg.classList.remove('text-gray-400');
                        svg.classList.add('text-red-500');
                        wishlistBtn.classList.add('scale-110');
                        setTimeout(() => wishlistBtn.classList.remove('scale-110'), 200);
                        showToast('Added to wishlist!', 'success');
                    }
                });
            }

            // ==================== SHARE MODAL ====================
            if (shareBtn) {
                shareBtn.addEventListener('click', () => {
                    shareModal.classList.remove('hidden');
                    shareModal.classList.add('flex');
                });
            }

            if (closeShareModalBtn) {
                closeShareModalBtn.addEventListener('click', () => {
                    shareModal.classList.add('hidden');
                    shareModal.classList.remove('flex');
                });
            }

            if (shareModal) {
                shareModal.addEventListener('click', (e) => {
                    if (e.target === shareModal) {
                        shareModal.classList.add('hidden');
                        shareModal.classList.remove('flex');
                    }
                });
            }

            function copyToClipboard() {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    showToast('Link copied to clipboard!', 'success');
                    if (copyUrlBtn) {
                        copyUrlBtn.textContent = 'Copied!';
                        setTimeout(() => copyUrlBtn.textContent = 'Copy', 2000);
                    }
                });
            }

            if (copyUrlBtn) copyUrlBtn.addEventListener('click', copyToClipboard);
            if (copyLinkBtn) copyLinkBtn.addEventListener('click', copyToClipboard);

            // ==================== TABS ====================
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const tabId = btn.dataset.tab;

                    document.querySelectorAll('.tab-btn').forEach(b => {
                        b.classList.remove('text-gold-500', 'border-gold-400');
                        b.classList.add('text-gray-500', 'dark:text-gray-400', 'border-transparent');
                    });
                    btn.classList.add('text-gold-500', 'border-gold-400');
                    btn.classList.remove('text-gray-500', 'dark:text-gray-400', 'border-transparent');

                    document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
                    document.getElementById(`tab-${tabId}`)?.classList.remove('hidden');
                });
            });

            // ==================== KEYBOARD ====================
            document.addEventListener('keydown', (e) => {
                // Lightbox navigation
                if (lightbox && !lightbox.classList.contains('hidden')) {
                    if (e.key === 'Escape') closeLightbox();
                    if (e.key === 'ArrowLeft' && lightboxPrev) lightboxPrev.click();
                    if (e.key === 'ArrowRight' && lightboxNext) lightboxNext.click();
                }

                // Close share modal
                if (shareModal && !shareModal.classList.contains('hidden')) {
                    if (e.key === 'Escape') {
                        shareModal.classList.add('hidden');
                        shareModal.classList.remove('flex');
                    }
                }
            });

            // ==================== INITIALIZE ====================
            function init() {
                console.log('📦 Loading product #' + PRODUCT_ID);
                fetchProduct();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }

        })();
    </script>
@endpush