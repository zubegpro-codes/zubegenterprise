@extends('layouts.app')

@section('title', 'Products - Zubeg')

@section('content')
    <!-- ==================== PAGE HEADER ==================== -->
    <section class="pt-32 pb-12 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm mb-6 animate-fade-in">
                <a href="{{ route('homepage') }}" class="text-gray-500 dark:text-gray-400 hover:text-gold-500 transition-colors duration-300">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gold-500 font-medium" id="breadcrumbCurrent">All Products</span>
            </nav>

            <!-- Page Title -->
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="animate-slide-up">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-2">
                        <span id="pageTitle">All Products</span>
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300">
                        <span id="productCount">0</span> products available
                    </p>
                </div>

                <!-- Search Bar -->
                <div class="w-full lg:w-96 animate-slide-up" style="animation-delay: 0.1s;">
                    <div class="relative">
                        <input 
                            type="text" 
                            id="searchInput" 
                            placeholder="Search products... (Press / to focus)" 
                            class="w-full px-6 py-4 pl-14 rounded-2xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 text-gray-900 dark:text-white placeholder-gray-400 shadow-lg"
                        >
                        <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <button id="clearSearch" class="absolute right-5 top-1/2 -translate-y-1/2 p-1 rounded-full hover:bg-gray-100 dark:hover:bg-dark-600 transition-colors duration-300 hidden">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== MAIN CONTENT ==================== -->
    <section class="pb-20 page-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- ==================== FILTERS SIDEBAR ==================== -->
                <aside class="w-full lg:w-72 flex-shrink-0">
                    <!-- Mobile Filter Toggle -->
                    <button id="mobileFilterToggle" class="lg:hidden w-full flex items-center justify-between px-6 py-4 rounded-2xl bg-white dark:bg-dark-700 shadow-lg border border-gray-100 dark:border-dark-600 mb-4">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                            </svg>
                            <span class="font-semibold text-gray-900 dark:text-white">Filters</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span id="activeFiltersCount" class="hidden px-2 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-xs font-medium">0</span>
                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-300" id="filterArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>

                    <!-- Filter Panel -->
                    <div id="filterPanel" class="hidden lg:block space-y-6">
                        
                        <!-- Categories Filter -->
                        <div class="bg-white dark:bg-dark-700 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-dark-600">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                                <svg class="w-5 h-5 text-gold-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                Categories
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="category" value="all" class="custom-checkbox" checked>
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">All Products</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="category" value="laptops" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">Laptops</span>
                                    <span class="ml-auto text-sm text-gray-400" id="laptopCount">0</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="category" value="phones" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">Phones</span>
                                    <span class="ml-auto text-sm text-gray-400" id="phoneCount">0</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="category" value="accessories" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">Accessories</span>
                                    <span class="ml-auto text-sm text-gray-400" id="accessoryCount">0</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Range Filter -->
                        <div class="bg-white dark:bg-dark-700 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-dark-600">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                                <svg class="w-5 h-5 text-gold-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Price Range
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <input type="range" id="priceRange" min="0" max="5000000" value="5000000" step="50000" class="w-full accent-gold-500">
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500 dark:text-gray-400">₦0</span>
                                    <span class="font-semibold text-gold-500" id="priceRangeValue">₦5,000,000</span>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Min Price</label>
                                        <input type="number" id="minPrice" placeholder="0" class="w-full px-3 py-2 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 text-sm focus:border-gold-400 focus:ring-1 focus:ring-gold-400/20 outline-none transition-all duration-300">
                                    </div>
                                    <div>
                                        <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Max Price</label>
                                        <input type="number" id="maxPrice" placeholder="5000000" class="w-full px-3 py-2 rounded-xl bg-gray-50 dark:bg-dark-600 border border-gray-200 dark:border-dark-500 text-sm focus:border-gold-400 focus:ring-1 focus:ring-gold-400/20 outline-none transition-all duration-300">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Brands Filter -->
                        <div class="bg-white dark:bg-dark-700 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-dark-600">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                                <svg class="w-5 h-5 text-gold-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Brands
                            </h3>
                            <div class="space-y-3 max-h-48 overflow-y-auto custom-scrollbar" id="brandFilters">
                                <!-- Brand checkboxes will be dynamically generated -->
                                <div class="text-gray-400 text-sm">Loading brands...</div>
                            </div>
                        </div>

                        <!-- Condition Filter -->
                        <div class="bg-white dark:bg-dark-700 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-dark-600">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                                <svg class="w-5 h-5 text-gold-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                                Condition
                            </h3>
                            <div class="space-y-3">
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="condition" value="new" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">Brand New</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="condition" value="uk-used" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">UK Used</span>
                                </label>
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="condition" value="refurbished" class="custom-checkbox">
                                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">Refurbished</span>
                                </label>
                            </div>
                        </div>

                        <!-- Clear Filters Button -->
                        <button id="clearFilters" class="w-full px-6 py-3 rounded-2xl border-2 border-gold-400 text-gold-500 font-semibold hover:bg-gold-50 dark:hover:bg-gold-900/20 transition-all duration-300">
                            Clear All Filters
                        </button>
                    </div>
                </aside>

                <!-- ==================== PRODUCTS GRID ==================== -->
                <main class="flex-1">
                    
                    <!-- Sort & View Options -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                        <!-- Active Filters Tags -->
                        <div id="activeFiltersTags" class="flex flex-wrap gap-2">
                            <!-- Active filter tags will be dynamically added here -->
                        </div>

                        <!-- Sort & View -->
                        <div class="flex items-center space-x-4">
                            <!-- Sort Dropdown -->
                            <div class="relative">
                                <select id="sortSelect" class="appearance-none px-4 py-3 pr-10 rounded-xl bg-white dark:bg-dark-700 border border-gray-200 dark:border-dark-600 text-gray-900 dark:text-white text-sm font-medium focus:border-gold-400 focus:ring-2 focus:ring-gold-400/20 outline-none transition-all duration-300 cursor-pointer shadow-lg">
                                    <option value="newest">Newest First</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="name-asc">Name: A to Z</option>
                                    <option value="name-desc">Name: Z to A</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>

                            <!-- View Toggle -->
                            <div class="flex items-center bg-white dark:bg-dark-700 rounded-xl p-1 shadow-lg border border-gray-100 dark:border-dark-600">
                                <button id="gridViewBtn" class="p-2 rounded-lg bg-gold-100 dark:bg-gold-900/30 text-gold-500 transition-all duration-300" aria-label="Grid view">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                    </svg>
                                </button>
                                <button id="listViewBtn" class="p-2 rounded-lg text-gray-400 hover:text-gold-500 transition-all duration-300" aria-label="List view">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Products Container -->
                    <div id="productsContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        <!-- Products will be dynamically loaded here -->
                    </div>

                    <!-- Loading State -->
                    <div id="loadingState" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @for ($i = 0; $i < 6; $i++)
                        <div class="rounded-3xl overflow-hidden bg-white dark:bg-dark-700 shadow-lg animate-pulse">
                            <div class="h-56 bg-gray-200 dark:bg-dark-600"></div>
                            <div class="p-6 space-y-3">
                                <div class="h-4 bg-gray-200 dark:bg-dark-600 rounded-full w-1/3"></div>
                                <div class="h-6 bg-gray-200 dark:bg-dark-600 rounded-full w-3/4"></div>
                                <div class="h-4 bg-gray-200 dark:bg-dark-600 rounded-full w-1/2"></div>
                                <div class="h-8 bg-gray-200 dark:bg-dark-600 rounded-full w-1/3 mt-4"></div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="hidden text-center py-20">
                        <div class="w-24 h-24 rounded-full bg-gold-100 dark:bg-gold-900/30 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No Products Found</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6 max-w-md mx-auto">
                          We couldn’t find any products matching your criteria 😕. Try adjusting your filters or search terms 🔍. OR
                          📲 Just click the WhatsApp button, it might be in stock but not yet uploaded!
                        </p>
                        <button id="resetFiltersBtn" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold hover:shadow-lg transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset All Filters
                        </button>
                    </div>

                    <!-- Load More Button -->
                    <div id="loadMoreContainer" class="text-center mt-12 hidden">
                        <button id="loadMoreBtn" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-gold-400 to-gold-600 rounded-2xl text-white font-semibold hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                            <span>Load More Products</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-3">
                            Showing <span id="showingCount">0</span> of <span id="totalCount">0</span> products
                        </p>
                    </div>
                </main>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
/**
 * ============================================
 * ZUBEG - PRODUCTS PAGE SPECIFIC JAVASCRIPT
 * ============================================
 */

    (function() {
        'use strict';

        // ==================== DOM ELEMENTS ====================
        
        const productsContainer = document.getElementById('productsContainer');
        const loadingState = document.getElementById('loadingState');
        const emptyState = document.getElementById('emptyState');
        const loadMoreContainer = document.getElementById('loadMoreContainer');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        const searchInput = document.getElementById('searchInput');
        const clearSearch = document.getElementById('clearSearch');
        const sortSelect = document.getElementById('sortSelect');
        const gridViewBtn = document.getElementById('gridViewBtn');
        const listViewBtn = document.getElementById('listViewBtn');
        const mobileFilterToggle = document.getElementById('mobileFilterToggle');
        const filterPanel = document.getElementById('filterPanel');
        const filterArrow = document.getElementById('filterArrow');
        const activeFiltersCount = document.getElementById('activeFiltersCount');
        const activeFiltersTags = document.getElementById('activeFiltersTags');
        const clearFilters = document.getElementById('clearFilters');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');
        const priceRange = document.getElementById('priceRange');
        const priceRangeValue = document.getElementById('priceRangeValue');
        const minPriceInput = document.getElementById('minPrice');
        const maxPriceInput = document.getElementById('maxPrice');
        const brandFilters = document.getElementById('brandFilters');
        const pageTitle = document.getElementById('pageTitle');
        const breadcrumbCurrent = document.getElementById('breadcrumbCurrent');
        const productCount = document.getElementById('productCount');
        const showingCount = document.getElementById('showingCount');
        const totalCount = document.getElementById('totalCount');
        const laptopCount = document.getElementById('laptopCount');
        const phoneCount = document.getElementById('phoneCount');
        const accessoryCount = document.getElementById('accessoryCount');

        // ==================== STATE ====================
        
        let productsData = [];
        let filteredProducts = [];
        let displayedProducts = [];
        let currentView = 'grid';
        let currentPage = 1;
        const productsPerPage = 9;
        let isLoading = false;

        let currentFilters = {
            search: '',
            categories: ['all'],
            brands: [],
            conditions: [],
            minPrice: 0,
            maxPrice: 5000000,
            sort: 'newest'
        };

        // ==================== FETCH PRODUCTS ====================
        
        async function fetchProducts() {
            if (isLoading) return;
            
            isLoading = true;
            showLoadingState();

            try {
                productsData = await apiCall('/products');
                console.log(`✅ Loaded ${productsData.length} products`);

                filteredProducts = [...productsData];

                // Initialize
                initializeBrandFilters();
                updateCategoryCounts();
                updatePageFromParams();
                filterProducts();

            } catch (error) {
                console.error('❌ Error fetching products:', error);
                showErrorState();
            } finally {
                isLoading = false;
                hideLoadingState();
            }
        }

        function showLoadingState() {
            if (loadingState) loadingState.classList.remove('hidden');
            if (productsContainer) productsContainer.classList.add('hidden');
            if (emptyState) emptyState.classList.add('hidden');
        }

        function hideLoadingState() {
            if (loadingState) loadingState.classList.add('hidden');
        }

        function showErrorState() {
            if (productsContainer) {
                productsContainer.classList.remove('hidden');
                productsContainer.innerHTML = `
                    <div class="col-span-full text-center py-20">
                        <div class="w-24 h-24 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-exclamation-triangle text-red-500 text-4xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Failed to Load Products</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">Please check your connection and try again.</p>
                        <button onclick="location.reload()" class="px-6 py-3 bg-gradient-to-r from-gold-400 to-gold-600 rounded-xl text-white font-semibold hover:shadow-lg transition-all">
                            <i class="fas fa-redo mr-2"></i>Try Again
                        </button>
                    </div>
                `;
            }
        }

        // ==================== URL PARAMS ====================
        
        function getUrlParams() {
            const params = new URLSearchParams(window.location.search);
            return {
                category: params.get('category'),
                brand: params.get('brand'),
                search: params.get('search'),
                condition: params.get('condition')
            };
        }

        function updatePageFromParams() {
            const params = getUrlParams();

            // Category from URL
            if (params.category) {
                currentFilters.categories = [params.category];

                const categoryTitles = {
                    'laptops': 'Laptops',
                    'phones': 'Phones',
                    'accessories': 'Accessories'
                };

                if (categoryTitles[params.category]) {
                    if (pageTitle) pageTitle.textContent = categoryTitles[params.category];
                    if (breadcrumbCurrent) breadcrumbCurrent.textContent = categoryTitles[params.category];
                }

                document.querySelectorAll('input[name="category"]').forEach(cb => {
                    cb.checked = cb.value === params.category;
                });
            }

            // Brand from URL
            if (params.brand) {
                currentFilters.brands = [params.brand];
                const brandCheckbox = document.querySelector(`input[name="brand"][value="${params.brand}"]`);
                if (brandCheckbox) brandCheckbox.checked = true;
            }

            // Search from URL
            if (params.search) {
                currentFilters.search = params.search;
                if (searchInput) {
                    searchInput.value = params.search;
                    if (clearSearch) clearSearch.classList.remove('hidden');
                }
            }

            // Condition from URL
            if (params.condition) {
                currentFilters.conditions = [params.condition];
                const conditionCheckbox = document.querySelector(`input[name="condition"][value="${params.condition}"]`);
                if (conditionCheckbox) conditionCheckbox.checked = true;
            }
        }

        function updateUrlParams() {
            const params = new URLSearchParams();

            if (currentFilters.search) {
                params.set('search', currentFilters.search);
            }

            if (!currentFilters.categories.includes('all') && currentFilters.categories.length === 1) {
                params.set('category', currentFilters.categories[0]);
            }

            if (currentFilters.brands.length === 1) {
                params.set('brand', currentFilters.brands[0]);
            }

            if (currentFilters.conditions.length === 1) {
                params.set('condition', currentFilters.conditions[0]);
            }

            const newUrl = params.toString() 
                ? `${window.location.pathname}?${params.toString()}`
                : window.location.pathname;

            window.history.replaceState({}, '', newUrl);
        }

        // ==================== INITIALIZE FILTERS ====================
        
        function initializeBrandFilters() {
            if (!brandFilters) return;

            const brands = getUniqueValues(productsData, 'brand');

            if (brands.length === 0) {
                brandFilters.innerHTML = '<p class="text-gray-400 text-sm">No brands available</p>';
                return;
            }

            brandFilters.innerHTML = brands.map(brand => `
                <label class="flex items-center cursor-pointer group">
                    <input type="checkbox" name="brand" value="${brand}" class="custom-checkbox"
                        ${currentFilters.brands.includes(brand) ? 'checked' : ''}>
                    <span class="ml-3 text-gray-600 dark:text-gray-300 group-hover:text-gold-500 transition-colors duration-300">${brand}</span>
                </label>
            `).join('');

            // Add event listeners
            brandFilters.querySelectorAll('input[name="brand"]').forEach(checkbox => {
                checkbox.addEventListener('change', handleBrandChange);
            });
        }

        function updateCategoryCounts() {
            const counts = {
                laptops: productsData.filter(p => p.category === 'laptops').length,
                phones: productsData.filter(p => p.category === 'phones').length,
                accessories: productsData.filter(p => p.category === 'accessories').length
            };

            if (laptopCount) laptopCount.textContent = counts.laptops;
            if (phoneCount) phoneCount.textContent = counts.phones;
            if (accessoryCount) accessoryCount.textContent = counts.accessories;
        }

        // ==================== FILTER PRODUCTS ====================
        
        function filterProducts() {
            let result = [...productsData];

            // Search filter
            if (currentFilters.search) {
                const searchTerm = currentFilters.search.toLowerCase();
                result = result.filter(product =>
                    product.name?.toLowerCase().includes(searchTerm) ||
                    product.brand?.toLowerCase().includes(searchTerm) ||
                    product.category?.toLowerCase().includes(searchTerm) ||
                    product.description?.toLowerCase().includes(searchTerm)
                );
            }

            // Category filter
            if (!currentFilters.categories.includes('all') && currentFilters.categories.length > 0) {
                result = result.filter(product => currentFilters.categories.includes(product.category));
            }

            // Brand filter
            if (currentFilters.brands.length > 0) {
                result = result.filter(product => currentFilters.brands.includes(product.brand));
            }

            // Condition filter
            if (currentFilters.conditions.length > 0) {
                result = result.filter(product => currentFilters.conditions.includes(product.condition));
            }

            // Price filter
            result = result.filter(product => {
                const price = parseFloat(product.price) || 0;
                return price >= currentFilters.minPrice && price <= currentFilters.maxPrice;
            });

            // Sort
            switch (currentFilters.sort) {
                case 'price-low':
                    result.sort((a, b) => parseFloat(a.price) - parseFloat(b.price));
                    break;
                case 'price-high':
                    result.sort((a, b) => parseFloat(b.price) - parseFloat(a.price));
                    break;
                case 'name-asc':
                    result.sort((a, b) => (a.name || '').localeCompare(b.name || ''));
                    break;
                case 'name-desc':
                    result.sort((a, b) => (b.name || '').localeCompare(a.name || ''));
                    break;
                case 'newest':
                default:
                    result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
            }

            filteredProducts = result;
            currentPage = 1;

            renderProducts();
            updateActiveFilters();
            updateUrlParams();
        }

        // ==================== RENDER PRODUCTS ====================
        
        function createProductCard(product) {
            const imageUrl = product.primary_image || 'https://via.placeholder.com/400x400?text=No+Image';
            const imageCount = product.images ? product.images.length : 0;

            // Condition badge
            let conditionBadge = '';
            if (product.condition === 'new') {
                conditionBadge = '<span class="px-3 py-1 rounded-full bg-green-500 text-white text-xs font-semibold">New</span>';
            } else if (product.condition === 'uk-used') {
                conditionBadge = '<span class="px-3 py-1 rounded-full bg-blue-500 text-white text-xs font-semibold">UK Used</span>';
            } else if (product.condition === 'refurbished') {
                conditionBadge = '<span class="px-3 py-1 rounded-full bg-purple-500 text-white text-xs font-semibold">Refurbished</span>';
            }

            // Stock status
            const stockStatus = product.stock > 0
                ? `<span class="text-green-500 text-xs"><i class="fas fa-check-circle mr-1"></i>In Stock (${product.stock})</span>`
                : '<span class="text-red-500 text-xs"><i class="fas fa-times-circle mr-1"></i>Out of Stock</span>';

            // Specs
            const specsHTML = product.ram && product.storage
                ? `<div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-3">
                    <span>${product.ram}</span>
                    <span>•</span>
                    <span>${product.storage}</span>
                </div>`
                : '';

            if (currentView === 'grid') {
                return `
                    <div class="group relative bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-dark-600">
                        <!-- Badge -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            ${conditionBadge}
                        </div>

                        <!-- Image Count -->
                        ${imageCount > 1 ? `
                        <div class="absolute top-4 right-4 z-10">
                            <span class="px-2 py-1 rounded-full bg-black/50 text-white text-xs">
                                <i class="fas fa-images mr-1"></i>${imageCount}
                            </span>
                        </div>
                        ` : ''}

                        <!-- Wishlist Button -->
                        <button class="wishlist-btn absolute top-4 ${imageCount > 1 ? 'right-16' : 'right-4'} z-10 p-2 rounded-full bg-white/80 dark:bg-dark-600/80 backdrop-blur-sm hover:bg-white dark:hover:bg-dark-600 transition-all duration-300" data-id="${product.id}">
                            <svg class="w-5 h-5 text-gray-400 hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button>

                        <!-- Product Image -->
                        <a href="/products/${product.id}" class="block relative h-56 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-gold-400/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover img-zoom" loading="lazy" onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                        </a>

                        <!-- Product Info -->
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full capitalize">${product.category || 'N/A'}</span>
                                <span class="text-xs text-gray-400">${product.brand || 'N/A'}</span>
                            </div>

                            <a href="/products/${product.id}">
                                <h3 class="font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300 line-clamp-2">${product.name}</h3>
                            </a>

                            ${specsHTML}

                            <!-- Stock Status -->
                            <div class="mb-3">${stockStatus}</div>

                            <!-- Price & CTA -->
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-gradient-gold">${formatPrice(product.price)}</span>
                                <a href="/products/${product.id}" class="p-3 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-white hover:shadow-lg hover:scale-105 transition-all duration-300" title="View Details">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                // List view
                return `
                    <div class="group bg-white dark:bg-dark-700 rounded-3xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 border border-gray-100 dark:border-dark-600">
                        <div class="flex flex-col sm:flex-row">
                            <!-- Product Image -->
                            <a href="/products/${product.id}" class="relative w-full sm:w-64 h-56 sm:h-auto flex-shrink-0 bg-gray-50 dark:bg-dark-600 overflow-hidden">
                                <div class="absolute top-4 left-4 z-10">${conditionBadge}</div>
                                ${imageCount > 1 ? `
                                <div class="absolute top-4 right-4 z-10">
                                    <span class="px-2 py-1 rounded-full bg-black/50 text-white text-xs">
                                        <i class="fas fa-images mr-1"></i>${imageCount}
                                    </span>
                                </div>
                                ` : ''}
                                <img src="${imageUrl}" alt="${product.name}" class="w-full h-full object-cover img-zoom" loading="lazy" onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">
                            </a>

                            <!-- Product Info -->
                            <div class="flex-1 p-6 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center flex-wrap gap-2 mb-2">
                                        <span class="text-xs font-medium text-gold-500 bg-gold-50 dark:bg-gold-900/30 px-2 py-1 rounded-full capitalize">${product.category || 'N/A'}</span>
                                        <span class="text-xs text-gray-400">${product.brand || 'N/A'}</span>
                                    </div>

                                    <a href="/products/${product.id}">
                                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-gold-500 transition-colors duration-300">${product.name}</h3>
                                    </a>

                                    ${product.description ? `<p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-2">${product.description}</p>` : ''}

                                    ${specsHTML}

                                    <div class="mb-4">${stockStatus}</div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold text-gradient-gold">${formatPrice(product.price)}</span>
                                    <div class="flex items-center gap-3">
                                        <button class="wishlist-btn p-3 rounded-xl border border-gray-200 dark:border-dark-600 hover:border-gold-400 transition-all duration-300" data-id="${product.id}">
                                            <svg class="w-5 h-5 text-gray-400 hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                        <a href="/products/${product.id}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-gold-400 to-gold-600 text-white font-semibold hover:shadow-lg transition-all duration-300 btn-shine">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        function renderProducts() {
            if (!productsContainer) return;

            const endIndex = currentPage * productsPerPage;
            displayedProducts = filteredProducts.slice(0, endIndex);

            if (filteredProducts.length === 0) {
                productsContainer.classList.add('hidden');
                if (loadMoreContainer) loadMoreContainer.classList.add('hidden');
                if (emptyState) emptyState.classList.remove('hidden');
            } else {
                if (emptyState) emptyState.classList.add('hidden');
                productsContainer.classList.remove('hidden');

                // Update grid class based on view
                if (currentView === 'grid') {
                    productsContainer.className = 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6';
                } else {
                    productsContainer.className = 'flex flex-col gap-6';
                }

                productsContainer.innerHTML = displayedProducts.map(createProductCard).join('');

                // Show/hide load more
                if (loadMoreContainer) {
                    if (displayedProducts.length < filteredProducts.length) {
                        loadMoreContainer.classList.remove('hidden');
                    } else {
                        loadMoreContainer.classList.add('hidden');
                    }
                }

                // Initialize wishlist buttons
                if (typeof initWishlistButtons === 'function') {
                    initWishlistButtons();
                }
            }

            // Update counts
            if (productCount) productCount.textContent = filteredProducts.length;
            if (showingCount) showingCount.textContent = displayedProducts.length;
            if (totalCount) totalCount.textContent = filteredProducts.length;
        }

        // ==================== ACTIVE FILTERS ====================
        
        function updateActiveFilters() {
            let count = 0;
            const tags = [];

            // Search filter tag
            if (currentFilters.search) {
                count++;
                tags.push(`
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm">
                        <i class="fas fa-search mr-1 text-xs"></i>
                        "${currentFilters.search}"
                        <button class="ml-2 hover:text-gold-700" onclick="clearSearchFilter()">×</button>
                    </span>
                `);
            }

            // Category filter tags
            if (!currentFilters.categories.includes('all') && currentFilters.categories.length > 0) {
                count += currentFilters.categories.length;
                currentFilters.categories.forEach(cat => {
                    tags.push(`
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm capitalize">
                            <i class="fas fa-folder mr-1 text-xs"></i>
                            ${cat}
                            <button class="ml-2 hover:text-gold-700" onclick="removeCategoryFilter('${cat}')">×</button>
                        </span>
                    `);
                });
            }

            // Brand filter tags
            currentFilters.brands.forEach(brand => {
                count++;
                tags.push(`
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm">
                        <i class="fas fa-tag mr-1 text-xs"></i>
                        ${brand}
                        <button class="ml-2 hover:text-gold-700" onclick="removeBrandFilter('${brand}')">×</button>
                    </span>
                `);
            });

            // Condition filter tags
            currentFilters.conditions.forEach(condition => {
                count++;
                tags.push(`
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm capitalize">
                        <i class="fas fa-check-circle mr-1 text-xs"></i>
                        ${condition.replace('-', ' ')}
                        <button class="ml-2 hover:text-gold-700" onclick="removeConditionFilter('${condition}')">×</button>
                    </span>
                `);
            });

            // Price filter tag (if not default)
            if (currentFilters.minPrice > 0 || currentFilters.maxPrice < 5000000) {
                count++;
                tags.push(`
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-100 dark:bg-gold-900/30 text-gold-600 dark:text-gold-400 text-sm">
                        <i class="fas fa-naira-sign mr-1 text-xs"></i>
                        ${formatPrice(currentFilters.minPrice)} - ${formatPrice(currentFilters.maxPrice)}
                        <button class="ml-2 hover:text-gold-700" onclick="resetPriceFilter()">×</button>
                    </span>
                `);
            }

            // Update badge
            if (activeFiltersCount) {
                if (count > 0) {
                    activeFiltersCount.textContent = count;
                    activeFiltersCount.classList.remove('hidden');
                } else {
                    activeFiltersCount.classList.add('hidden');
                }
            }

            // Update tags
            if (activeFiltersTags) {
                activeFiltersTags.innerHTML = tags.join('');
            }
        }

        // ==================== FILTER HANDLERS ====================
        
        // Search
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                currentFilters.search = e.target.value.trim();
                if (clearSearch) {
                    clearSearch.classList.toggle('hidden', !e.target.value);
                }
                filterProducts();
            }, 300));
        }

        if (clearSearch) {
            clearSearch.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                currentFilters.search = '';
                clearSearch.classList.add('hidden');
                filterProducts();
            });
        }

        window.clearSearchFilter = function() {
            if (searchInput) searchInput.value = '';
            currentFilters.search = '';
            if (clearSearch) clearSearch.classList.add('hidden');
            filterProducts();
        };

        // Categories
        document.querySelectorAll('input[name="category"]').forEach(checkbox => {
            checkbox.addEventListener('change', handleCategoryChange);
        });

        function handleCategoryChange() {
            const checkbox = this;

            if (checkbox.value === 'all') {
                currentFilters.categories = ['all'];
                document.querySelectorAll('input[name="category"]').forEach(cb => {
                    cb.checked = cb.value === 'all';
                });
                if (pageTitle) pageTitle.textContent = 'All Products';
                if (breadcrumbCurrent) breadcrumbCurrent.textContent = 'All Products';
            } else {
                // Uncheck 'all'
                const allCheckbox = document.querySelector('input[name="category"][value="all"]');
                if (allCheckbox) allCheckbox.checked = false;

                if (checkbox.checked) {
                    currentFilters.categories = currentFilters.categories.filter(c => c !== 'all');
                    if (!currentFilters.categories.includes(checkbox.value)) {
                        currentFilters.categories.push(checkbox.value);
                    }
                } else {
                    currentFilters.categories = currentFilters.categories.filter(c => c !== checkbox.value);
                }

                // If no categories selected, select 'all'
                if (currentFilters.categories.length === 0) {
                    currentFilters.categories = ['all'];
                    if (allCheckbox) allCheckbox.checked = true;
                    if (pageTitle) pageTitle.textContent = 'All Products';
                    if (breadcrumbCurrent) breadcrumbCurrent.textContent = 'All Products';
                } else {
                    const titles = currentFilters.categories.map(c => c.charAt(0).toUpperCase() + c.slice(1)).join(' & ');
                    if (pageTitle) pageTitle.textContent = titles;
                    if (breadcrumbCurrent) breadcrumbCurrent.textContent = titles;
                }
            }

            filterProducts();
        }

        window.removeCategoryFilter = function(category) {
            currentFilters.categories = currentFilters.categories.filter(c => c !== category);
            const checkbox = document.querySelector(`input[name="category"][value="${category}"]`);
            if (checkbox) checkbox.checked = false;

            if (currentFilters.categories.length === 0) {
                currentFilters.categories = ['all'];
                const allCheckbox = document.querySelector('input[name="category"][value="all"]');
                if (allCheckbox) allCheckbox.checked = true;
                if (pageTitle) pageTitle.textContent = 'All Products';
                if (breadcrumbCurrent) breadcrumbCurrent.textContent = 'All Products';
            } else {
                const titles = currentFilters.categories.map(c => c.charAt(0).toUpperCase() + c.slice(1)).join(' & ');
                if (pageTitle) pageTitle.textContent = titles;
                if (breadcrumbCurrent) breadcrumbCurrent.textContent = titles;
            }

            filterProducts();
        };

        // Brands
        function handleBrandChange() {
            const checkbox = this;

            if (checkbox.checked) {
                if (!currentFilters.brands.includes(checkbox.value)) {
                    currentFilters.brands.push(checkbox.value);
                }
            } else {
                currentFilters.brands = currentFilters.brands.filter(b => b !== checkbox.value);
            }

            filterProducts();
        }

        window.removeBrandFilter = function(brand) {
            currentFilters.brands = currentFilters.brands.filter(b => b !== brand);
            const checkbox = document.querySelector(`input[name="brand"][value="${brand}"]`);
            if (checkbox) checkbox.checked = false;
            filterProducts();
        };

        // Conditions
        document.querySelectorAll('input[name="condition"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    if (!currentFilters.conditions.includes(this.value)) {
                        currentFilters.conditions.push(this.value);
                    }
                } else {
                    currentFilters.conditions = currentFilters.conditions.filter(c => c !== this.value);
                }
                filterProducts();
            });
        });

        window.removeConditionFilter = function(condition) {
            currentFilters.conditions = currentFilters.conditions.filter(c => c !== condition);
            const checkbox = document.querySelector(`input[name="condition"][value="${condition}"]`);
            if (checkbox) checkbox.checked = false;
            filterProducts();
        };

        // Price Range
        if (priceRange) {
            priceRange.addEventListener('input', (e) => {
                currentFilters.maxPrice = parseInt(e.target.value);
                if (priceRangeValue) priceRangeValue.textContent = formatPrice(currentFilters.maxPrice);
                if (maxPriceInput) maxPriceInput.value = currentFilters.maxPrice;
            });

            priceRange.addEventListener('change', filterProducts);
        }

        if (minPriceInput) {
            minPriceInput.addEventListener('change', () => {
                currentFilters.minPrice = parseInt(minPriceInput.value) || 0;
                filterProducts();
            });
        }

        if (maxPriceInput) {
            maxPriceInput.addEventListener('change', () => {
                currentFilters.maxPrice = parseInt(maxPriceInput.value) || 5000000;
                if (priceRange) priceRange.value = currentFilters.maxPrice;
                if (priceRangeValue) priceRangeValue.textContent = formatPrice(currentFilters.maxPrice);
                filterProducts();
            });
        }

        window.resetPriceFilter = function() {
            currentFilters.minPrice = 0;
            currentFilters.maxPrice = 5000000;
            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';
            if (priceRange) priceRange.value = 5000000;
            if (priceRangeValue) priceRangeValue.textContent = formatPrice(5000000);
            filterProducts();
        };

        // Sort
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => {
                currentFilters.sort = e.target.value;
                filterProducts();
            });
        }

        // Clear All Filters
        function resetAllFilters() {
            currentFilters = {
                search: '',
                categories: ['all'],
                brands: [],
                conditions: [],
                minPrice: 0,
                maxPrice: 5000000,
                sort: 'newest'
            };

            // Reset UI
            if (searchInput) searchInput.value = '';
            if (clearSearch) clearSearch.classList.add('hidden');
            if (sortSelect) sortSelect.value = 'newest';
            if (priceRange) priceRange.value = 5000000;
            if (priceRangeValue) priceRangeValue.textContent = formatPrice(5000000);
            if (minPriceInput) minPriceInput.value = '';
            if (maxPriceInput) maxPriceInput.value = '';

            document.querySelectorAll('input[name="category"]').forEach(cb => {
                cb.checked = cb.value === 'all';
            });

            document.querySelectorAll('input[name="brand"]').forEach(cb => {
                cb.checked = false;
            });

            document.querySelectorAll('input[name="condition"]').forEach(cb => {
                cb.checked = false;
            });

            if (pageTitle) pageTitle.textContent = 'All Products';
            if (breadcrumbCurrent) breadcrumbCurrent.textContent = 'All Products';

            filterProducts();
            
            // Show toast
            if (typeof showToast === 'function') {
                showToast('All filters cleared', 'info');
            }
        }

        if (clearFilters) {
            clearFilters.addEventListener('click', resetAllFilters);
        }

        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', resetAllFilters);
        }

        // ==================== MOBILE FILTER TOGGLE ====================
        
        if (mobileFilterToggle && filterPanel) {
            mobileFilterToggle.addEventListener('click', () => {
                const isHidden = filterPanel.classList.contains('hidden');

                if (isHidden) {
                    filterPanel.classList.remove('hidden');
                    if (filterArrow) filterArrow.style.transform = 'rotate(180deg)';
                } else {
                    filterPanel.classList.add('hidden');
                    if (filterArrow) filterArrow.style.transform = 'rotate(0deg)';
                }
            });
        }

        // ==================== VIEW TOGGLE ====================
        
        if (gridViewBtn) {
            gridViewBtn.addEventListener('click', () => {
                if (currentView !== 'grid') {
                    currentView = 'grid';
                    gridViewBtn.classList.add('bg-gold-100', 'dark:bg-gold-900/30', 'text-gold-500');
                    gridViewBtn.classList.remove('text-gray-400');
                    if (listViewBtn) {
                        listViewBtn.classList.remove('bg-gold-100', 'dark:bg-gold-900/30', 'text-gold-500');
                        listViewBtn.classList.add('text-gray-400');
                    }
                    renderProducts();
                }
            });
        }

        if (listViewBtn) {
            listViewBtn.addEventListener('click', () => {
                if (currentView !== 'list') {
                    currentView = 'list';
                    listViewBtn.classList.add('bg-gold-100', 'dark:bg-gold-900/30', 'text-gold-500');
                    listViewBtn.classList.remove('text-gray-400');
                    if (gridViewBtn) {
                        gridViewBtn.classList.remove('bg-gold-100', 'dark:bg-gold-900/30', 'text-gold-500');
                        gridViewBtn.classList.add('text-gray-400');
                    }
                    renderProducts();
                }
            });
        }

        // ==================== LOAD MORE ====================
        
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                currentPage++;
                renderProducts();

                // Smooth scroll to new products
                setTimeout(() => {
                    const newProductIndex = (currentPage - 1) * productsPerPage;
                    const newProduct = productsContainer?.children[newProductIndex];
                    if (newProduct) {
                        newProduct.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 100);
            });
        }

        // ==================== KEYBOARD SHORTCUTS ====================
        
        document.addEventListener('keydown', (e) => {
            // Focus search on '/'
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                if (searchInput) searchInput.focus();
            }

            // Clear search on Escape (when focused)
            if (e.key === 'Escape' && document.activeElement === searchInput) {
                searchInput.blur();
                if (searchInput.value) {
                    searchInput.value = '';
                    currentFilters.search = '';
                    if (clearSearch) clearSearch.classList.add('hidden');
                    filterProducts();
                }
            }

            // Toggle view with 'g' for grid, 'l' for list
            if (e.key === 'g' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
                if (gridViewBtn) gridViewBtn.click();
            }
            if (e.key === 'l' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
                if (listViewBtn) listViewBtn.click();
            }
        });

        // ==================== INITIALIZE ====================
        
        function init() {
            console.log('🛒 Initializing Products Page...');
            
            // Initialize scroll reveal
            if (typeof initScrollReveal === 'function') {
                initScrollReveal();
            }
            
            // Fetch products from API
            fetchProducts();

            console.log('✅ Products Page initialized!');
        }

        // Run on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }

    })();
</script>
@endpush


