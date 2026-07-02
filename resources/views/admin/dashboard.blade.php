<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Dashboard | Zubeg Ideal Tech Hub</title>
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
        
        .glass-light {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        /* Gold Glow */
        .gold-glow {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
        }
        
        .gold-glow-sm {
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
        }
        
        /* Sidebar */
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar.open {
            transform: translateX(0);
        }
        
        @media (min-width: 1024px) {
            .sidebar {
                transform: translateX(0);
            }
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Active Sidebar Item */
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.2) 0%, transparent 100%);
            border-left: 3px solid #D4AF37;
        }
        
        .sidebar-item.active i,
        .sidebar-item.active span {
            color: #D4AF37;
        }
        
        /* Mobile Card Table */
        .mobile-card {
            display: none;
        }
        
        @media (max-width: 768px) {
            .desktop-table {
                display: none;
            }
            .mobile-card {
                display: block;
            }
        }
        
        /* Status Badges */
        .status-active {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }
        
        .status-inactive {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        }
        
        .status-pending {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        }
        
        /* Modal */
        .modal {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            transform: scale(0.9) translateY(20px);
            transition: all 0.3s ease;
        }
        
        .modal.active .modal-content {
            transform: scale(1) translateY(0);
        }
        
        /* Button Shine */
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
        
        /* Input Focus */
        .admin-input:focus {
            outline: none;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }
        
        /* Progress Bar */
        .progress-bar {
            transition: width 1s ease-in-out;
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
        
        .fade-in {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        /* Notification Badge Pulse */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Touch-friendly */
        button, a, input, select, textarea {
            min-height: 44px;
        }
        
        /* Light Mode */
        .light .glass {
            background: rgba(255, 255, 255, 0.9);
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
        
        .light .text-gray-300 {
            color: #374151;
        }
        /* Image Upload Styles */
        #imageDropZone.dragover {
            border-color: #d4af37;
            background-color: rgba(212, 175, 55, 0.1);
        }

        .image-preview-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.75rem;
            overflow: hidden;
            background: #1a1a2e;
        }

        .image-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-preview-item .remove-image {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 24px;
            height: 24px;
            background: rgba(239, 68, 68, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .image-preview-item:hover .remove-image {
            opacity: 1;
        }

        .image-preview-item .remove-image i {
            color: white;
            font-size: 10px;
        }

        .image-preview-item.primary::after {
            content: 'Primary';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to right, #d4af37, #b8860b);
            color: #1a1a2e;
            font-size: 10px;
            font-weight: 600;
            text-align: center;
            padding: 2px;
        }

        .image-preview-item .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-preview-item .loading-overlay i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="dark bg-dark-900 text-white min-h-screen">
    

    <!-- ==================== MAIN DASHBOARD ==================== -->
    <div id="dashboardContainer" >
        
        <!-- Sidebar Overlay (Mobile) -->
        <div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 bg-black/50 z-40 lg:hidden" onclick="closeSidebar()"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar fixed left-0 top-0 h-full w-[280px] bg-dark-800 border-r border-dark-600 z-50 flex flex-col">
            <!-- Logo -->
            <div class="p-4 md:p-6 border-b border-dark-600 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center gold-glow-sm flex-shrink-0">
                        <i class="fas fa-bolt text-dark-900"></i>
                    </div>
                    <div>
                        <h1 class="font-bold gold-text"><a href="{{ route('homepage') }}">Zubeg</a></h1>
                        <p class="text-xs text-gray-400">Admin Panel</p>
                    </div>
                </div>
                <button onclick="closeSidebar()" class="lg:hidden text-gray-400 hover:text-white p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 py-4 md:py-6 overflow-y-auto">
                <p class="text-xs text-gray-500 uppercase tracking-wider px-6 mb-3">Main Menu</p>
                
                <ul class="space-y-1 px-3">
                    <li>
                        <button onclick="showSection('dashboard')" data-section="dashboard" class="sidebar-item active w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-th-large w-5 text-center"></i>
                            <span>Dashboard</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('products')" data-section="products" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-box w-5 text-center"></i>
                            <span>Products</span>
                            <span class="ml-auto bg-gold-500/20 text-gold-500 text-xs px-2 py-0.5 rounded-full" id="productCountBadge">0</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('sales')" data-section="sales" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-chart-line w-5 text-center"></i>
                            <span>Sales</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('inventory')" data-section="inventory" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-warehouse w-5 text-center"></i>
                            <span>Inventory</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('staff')" data-section="staff" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-users w-5 text-center"></i>
                            <span>Staff</span>
                        </button>
                    </li>
                    <li>
                        <button onclick="showSection('subscribers')" data-section="subscribers" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-envelope w-5 text-center"></i>
                            <span>Subscribers</span>
                            <span class="ml-auto pulse bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center" id="subscriberCountBadge">0</span>
                        </button>
                    </li>
                </ul>
                
                <p class="text-xs text-gray-500 uppercase tracking-wider px-6 mb-3 mt-6">Settings</p>
                
                <ul class="space-y-1 px-3">
                    <li>
                        <button onclick="toggleTheme()" class="sidebar-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-dark-700 transition-all">
                            <i class="fas fa-moon w-5 text-center" id="themeIcon"></i>
                            <span>Dark Mode</span>
                            <div class="ml-auto w-10 h-5 bg-dark-600 rounded-full relative">
                                <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-gold-500 rounded-full transition-transform duration-300" id="themeToggle"></div>
                            </div>
                        </button>
                    </li>
                </ul>
            </nav>
            
            <!-- User Profile -->
            <div class="p-4 border-t border-dark-600">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user text-dark-900"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-sm truncate" id="adminName">Admin</p>
                        <p class="text-xs text-gray-400">Super Admin</p>
                    </div>
                    @auth
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-gray-400 hover:text-red-400 transition-colors p-2" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                    </form>
                    @endauth
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="lg:ml-[280px] min-h-screen transition-all">
            <!-- Top Header -->
            <header class="sticky top-0 z-30 glass border-b border-dark-600 px-4 md:px-6 py-3 md:py-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 md:gap-4">
                        <button onclick="openSidebar()" class="lg:hidden text-gray-400 hover:text-gold-500 transition-colors p-2 -ml-2">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h2 class="text-lg md:text-xl font-semibold" id="pageTitle">Dashboard</h2>
                            <p class="text-xs md:text-sm text-gray-400 hidden sm:block" id="pageSubtitle">Welcome back!</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2 md:gap-4">
                        <!-- Notifications -->
                        <button class="relative text-gray-400 hover:text-gold-500 transition-colors p-2">
                            <i class="fas fa-bell text-lg md:text-xl"></i>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        
                        <!-- Add Button - Desktop -->
                        <button onclick="handleQuickAdd()" class="hidden sm:flex btn-gold bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 px-3 md:px-4 py-2 rounded-xl font-medium hover:from-gold-400 hover:to-gold-500 transition-all items-center gap-2 text-sm">
                            <i class="fas fa-plus"></i>
                            <span class="hidden md:inline">Add New</span>
                        </button>
                        
                        <!-- Add Button - Mobile FAB -->
                        <button onclick="handleQuickAdd()" class="sm:hidden fixed bottom-6 right-6 z-30 w-14 h-14 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 rounded-full shadow-lg gold-glow flex items-center justify-center">
                            <i class="fas fa-plus text-xl"></i>
                        </button>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="p-4 md:p-6">
                
                <!-- ==================== DASHBOARD SECTION ==================== -->
                <section id="dashboardSection" class="section">
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
                        <!-- Total Products -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6 fade-in">
                            <div class="flex items-center justify-between mb-3 md:mb-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg md:rounded-xl bg-blue-500/20 flex items-center justify-center">
                                    <i class="fas fa-box text-blue-400 text-lg md:text-xl"></i>
                                </div>
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i class="fas fa-arrow-up"></i>12%
                                </span>
                            </div>
                            <h3 class="text-xl md:text-3xl font-bold" id="statProducts">0</h3>
                            <p class="text-gray-400 text-xs md:text-sm mt-1">Products</p>
                        </div>
                        
                        <!-- Total Sales -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6 fade-in" style="animation-delay: 0.1s">
                            <div class="flex items-center justify-between mb-3 md:mb-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg md:rounded-xl bg-green-500/20 flex items-center justify-center">
                                    <i class="fas fa-naira-sign text-green-400 text-lg md:text-xl"></i>
                                </div>
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i class="fas fa-arrow-up"></i>24%
                                </span>
                            </div>
                            <h3 class="text-xl md:text-3xl font-bold truncate" id="statSales">₦0</h3>
                            <p class="text-gray-400 text-xs md:text-sm mt-1">Sales</p>
                        </div>
                        
                        <!-- Staff -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6 fade-in" style="animation-delay: 0.2s">
                            <div class="flex items-center justify-between mb-3 md:mb-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg md:rounded-xl bg-purple-500/20 flex items-center justify-center">
                                    <i class="fas fa-users text-purple-400 text-lg md:text-xl"></i>
                                </div>
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i class="fas fa-arrow-up"></i>5%
                                </span>
                            </div>
                            <h3 class="text-xl md:text-3xl font-bold" id="statStaff">0</h3>
                            <p class="text-gray-400 text-xs md:text-sm mt-1">Staff</p>
                        </div>
                        
                        <!-- Subscribers -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6 fade-in" style="animation-delay: 0.3s">
                            <div class="flex items-center justify-between mb-3 md:mb-4">
                                <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg md:rounded-xl bg-gold-500/20 flex items-center justify-center">
                                    <i class="fas fa-envelope text-gold-400 text-lg md:text-xl"></i>
                                </div>
                                <span class="text-green-400 text-xs flex items-center gap-1">
                                    <i class="fas fa-arrow-up"></i>18%
                                </span>
                            </div>
                            <h3 class="text-xl md:text-3xl font-bold" id="statSubscribers">0</h3>
                            <p class="text-gray-400 text-xs md:text-sm mt-1">Subscribers</p>
                        </div>
                    </div>
                    
                    <!-- Charts Row -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6 md:mb-8">
                        <!-- Category Stats -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6">
                            <h3 class="font-semibold text-base md:text-lg mb-4 md:mb-6">Products by Category</h3>
                            <div id="categoryStats" class="space-y-4">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                        
                        <!-- Quick Stats -->
                        <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6">
                            <h3 class="font-semibold text-base md:text-lg mb-4 md:mb-6">Sales Overview</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 md:p-4 bg-dark-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                                            <i class="fas fa-calendar-day text-green-400"></i>
                                        </div>
                                        <span class="text-sm md:text-base">Today</span>
                                    </div>
                                    <span class="font-bold text-green-400" id="todaySalesSum">₦0</span>
                                </div>
                                <div class="flex items-center justify-between p-3 md:p-4 bg-dark-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                                            <i class="fas fa-calendar-week text-blue-400"></i>
                                        </div>
                                        <span class="text-sm md:text-base">This Week</span>
                                    </div>
                                    <span class="font-bold text-blue-400" id="weekSalesSum">₦0</span>
                                </div>
                                <div class="flex items-center justify-between p-3 md:p-4 bg-dark-700/50 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-gold-500/20 flex items-center justify-center">
                                            <i class="fas fa-calendar text-gold-400"></i>
                                        </div>
                                        <span class="text-sm md:text-base">This Month</span>
                                    </div>
                                    <span class="font-bold text-gold-400" id="monthSalesSum">₦0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Sales -->
                    <div class="glass rounded-xl md:rounded-2xl p-4 md:p-6">
                        <div class="flex items-center justify-between mb-4 md:mb-6">
                            <h3 class="font-semibold text-base md:text-lg">Recent Sales</h3>
                            <button onclick="showSection('sales')" class="text-gold-500 hover:text-gold-400 text-sm transition-colors">
                                View All <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                        
                        <!-- Desktop Table -->
                        <div class="desktop-table overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs text-gold-500 uppercase border-b border-dark-600">
                                        <th class="pb-3 font-semibold">Product</th>
                                        <th class="pb-3 font-semibold">Customer</th>
                                        <th class="pb-3 font-semibold">Amount</th>
                                        <th class="pb-3 font-semibold">Date</th>
                                    </tr>
                                </thead>
                                <tbody id="recentSalesTable" class="text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Mobile Cards -->
                        <div class="mobile-card space-y-3" id="recentSalesMobile">
                            <!-- Populated by JS -->
                        </div>
                    </div>
                </section>
                
                <!-- ==================== PRODUCTS SECTION ==================== -->
                <section id="productsSection" class="section hidden">
                    <!-- Filters -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-4 md:mb-6">
                        <div class="relative flex-1">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            <input type="text" id="productSearch" placeholder="Search products..." 
                                class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 pl-10 pr-4 text-sm focus:border-gold-500 transition-all"
                                oninput="filterProducts()">
                        </div>
                        <select id="categoryFilter" onchange="filterProducts()" class="admin-input bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm focus:border-gold-500">
                            <option value="">All Categories</option>
                            <option value="laptops">Laptops</option>
                            <option value="phones">Phones</option>
                            <option value="accessories">Accessories</option>
                        </select>
                    </div>
                    
                    <!-- Desktop Table -->
                    <div class="desktop-table glass rounded-xl md:rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs text-gold-500 uppercase bg-dark-700/50">
                                        <th class="p-4 font-semibold">Product</th>
                                        <th class="p-4 font-semibold">Category</th>
                                        <th class="p-4 font-semibold">Price</th>
                                        <th class="p-4 font-semibold">Stock</th>
                                        <th class="p-4 font-semibold">Status</th>
                                        <th class="p-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="productsTable" class="text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="mobile-card space-y-3" id="productsMobile">
                        <!-- Populated by JS -->
                    </div>
                </section>
                
                <!-- ==================== SALES SECTION ==================== -->
                <section id="salesSection" class="section hidden">
                    <!-- Sales Summary -->
                    <div class="grid grid-cols-3 gap-2 md:gap-4 mb-4 md:mb-6">
                        <div class="glass rounded-xl p-3 md:p-4 text-center">
                            <p class="text-gray-400 text-xs md:text-sm">Today</p>
                            <p class="text-lg md:text-2xl font-bold text-green-400" id="todaySales">₦0</p>
                        </div>
                        <div class="glass rounded-xl p-3 md:p-4 text-center">
                            <p class="text-gray-400 text-xs md:text-sm">This Week</p>
                            <p class="text-lg md:text-2xl font-bold text-blue-400" id="weekSales">₦0</p>
                        </div>
                        <div class="glass rounded-xl p-3 md:p-4 text-center">
                            <p class="text-gray-400 text-xs md:text-sm">This Month</p>
                            <p class="text-lg md:text-2xl font-bold text-gold-400" id="monthSales">₦0</p>
                        </div>
                    </div>
                    
                    <!-- Filters -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-4 md:mb-6">
                        <div class="relative flex-1">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            <input type="text" id="salesSearch" placeholder="Search sales..." 
                                class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 pl-10 pr-4 text-sm"
                                oninput="filterSales()">
                        </div>
                        <input type="date" id="salesDateFilter" onchange="filterSales()" 
                            class="admin-input bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                    </div>
                    
                    <!-- Desktop Table -->
                    <div class="desktop-table glass rounded-xl md:rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs text-gold-500 uppercase bg-dark-700/50">
                                        <th class="p-4 font-semibold">ID</th>
                                        <th class="p-4 font-semibold">Product</th>
                                        <th class="p-4 font-semibold">Customer</th>
                                        <th class="p-4 font-semibold">Amount</th>
                                        <th class="p-4 font-semibold">Date</th>
                                        <th class="p-4 font-semibold">Sold By</th>
                                        <th class="p-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="salesTable" class="text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="mobile-card space-y-3" id="salesMobile">
                        <!-- Populated by JS -->
                    </div>
                </section>
                
                <!-- ==================== INVENTORY SECTION ==================== -->
                <section id="inventorySection" class="section hidden">
                    <!-- Legend -->
                    <div class="flex flex-wrap items-center gap-3 md:gap-6 mb-4 md:mb-6">
                        <span class="flex items-center gap-2 text-xs md:text-sm">
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>In Stock
                        </span>
                        <span class="flex items-center gap-2 text-xs md:text-sm">
                            <span class="w-3 h-3 rounded-full bg-yellow-500"></span>Low Stock
                        </span>
                        <span class="flex items-center gap-2 text-xs md:text-sm">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>Out of Stock
                        </span>
                    </div>
                    
                    <!-- Low Stock Alert -->
                    <div id="lowStockAlert" class="hidden glass rounded-xl p-3 md:p-4 mb-4 md:mb-6 border border-yellow-500/30 bg-yellow-500/10">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-triangle text-yellow-500 text-lg md:text-xl"></i>
                            <div>
                                <p class="font-medium text-yellow-500 text-sm md:text-base">Low Stock Alert</p>
                                <p class="text-xs md:text-sm text-gray-400" id="lowStockMessage">Some products are running low.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Desktop Table -->
                    <div class="desktop-table glass rounded-xl md:rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs text-gold-500 uppercase bg-dark-700/50">
                                        <th class="p-4 font-semibold">Product</th>
                                        <th class="p-4 font-semibold">Category</th>
                                        <th class="p-4 font-semibold">Stock</th>
                                        <th class="p-4 font-semibold">Sold</th>
                                        <th class="p-4 font-semibold">Level</th>
                                        <th class="p-4 font-semibold text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="inventoryTable" class="text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="mobile-card space-y-3" id="inventoryMobile">
                        <!-- Populated by JS -->
                    </div>
                </section>
                
                <!-- ==================== STAFF SECTION ==================== -->
                <section id="staffSection" class="section hidden">
                    <!-- Search -->
                    <div class="mb-4 md:mb-6">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            <input type="text" id="staffSearch" placeholder="Search staff..." 
                                class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 pl-10 pr-4 text-sm"
                                oninput="filterStaff()">
                        </div>
                    </div>
                    
                    <!-- Staff Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="staffGrid">
                        <!-- Populated by JS -->
                    </div>
                </section>
                
                <!-- ==================== SUBSCRIBERS SECTION ==================== -->
                <section id="subscribersSection" class="section hidden">
                    <!-- Filters -->
                    <div class="flex flex-col sm:flex-row gap-3 mb-4 md:mb-6">
                        <div class="relative flex-1">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            <input type="text" id="subscriberSearch" placeholder="Search subscribers..." 
                                class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 pl-10 pr-4 text-sm"
                                oninput="filterSubscribers()">
                        </div>
                        <button onclick="exportSubscribers()" class="bg-dark-700 border border-gold-500/30 text-gold-500 px-4 py-3 rounded-xl font-medium hover:bg-gold-500/10 transition-all flex items-center justify-center gap-2 text-sm">
                            <i class="fas fa-download"></i>
                            <span>Export CSV</span>
                        </button>
                    </div>
                    
                    <!-- Desktop Table -->
                    <div class="desktop-table glass rounded-xl md:rounded-2xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-xs text-gold-500 uppercase bg-dark-700/50">
                                        <th class="p-4 font-semibold">#</th>
                                        <th class="p-4 font-semibold">Name</th>
                                        <th class="p-4 font-semibold">Email</th>
                                        <th class="p-4 font-semibold">Date</th>
                                        <th class="p-4 font-semibold text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="subscribersTable" class="text-sm">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="mobile-card space-y-3" id="subscribersMobile">
                        <!-- Populated by JS -->
                    </div>
                </section>
                
            </div>
        </main>
    </div>
    
    <!-- ==================== MODALS ==================== -->
    
    <!-- Product Modal -->
    <div id="productModal" class="modal fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/70">
        <div class="modal-content glass rounded-t-2xl sm:rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="sticky top-0 glass border-b border-dark-600 p-4 md:p-6 flex items-center justify-between">
                <h3 class="text-lg md:text-xl font-semibold gold-text" id="productModalTitle">Add Product</h3>
                <button onclick="closeModal('productModal')" class="text-gray-400 hover:text-white p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="productForm" class="p-4 md:p-6 overflow-y-auto max-h-[70vh]" enctype="multipart/form-data">
                <input type="hidden" id="productId">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Product Name *</label>
                        <input type="text" id="productName" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., MacBook Pro 14">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Category *</label>
                        <select id="productCategory" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                            <option value="">Select</option>
                            <option value="laptops">Laptops</option>
                            <option value="phones">Phones</option>
                            <option value="accessories">Accessories</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Brand *</label>
                        <input type="text" id="productBrand" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., Apple">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Price (₦) *</label>
                        <input type="number" id="productPrice" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., 850000">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Stock *</label>
                        <input type="number" id="productStock" required min="0"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., 10">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">RAM</label>
                        <input type="text" id="productRAM"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., 16GB">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Storage</label>
                        <input type="text" id="productStorage"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                            placeholder="e.g., 512GB SSD">
                    </div>
                    
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Condition *</label>
                        <select id="productCondition" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                            <option value="new">Brand New</option>
                            <option value="uk-used">UK Used</option>
                            <option value="refurbished">Refurbished</option>
                        </select>
                    </div>
                    
                    <!-- Image Upload Section -->
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            Product Images <span class="text-gray-500">(Max 5 images, 2MB each)</span>
                        </label>
                        
                        <!-- Drag & Drop Zone -->
                        <div id="imageDropZone" 
                            class="border-2 border-dashed border-dark-500 rounded-xl p-6 text-center cursor-pointer hover:border-gold-500 transition-all bg-dark-700/50"
                            onclick="document.getElementById('productImages').click()">
                            <input type="file" id="productImages" multiple accept="image/*" class="hidden" onchange="handleImageSelect(event)">
                            <div id="dropZoneContent">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-500 mb-3"></i>
                                <p class="text-gray-400 text-sm">Drag & drop images here or click to browse</p>
                                <p class="text-gray-500 text-xs mt-1">Supports: JPG, PNG, GIF, WebP</p>
                            </div>
                        </div>
                        
                        <!-- Image Preview Grid -->
                        <div id="imagePreviewGrid" class="grid grid-cols-5 gap-3 mt-4 hidden">
                            <!-- Images will be added here dynamically -->
                        </div>
                        
                        <!-- Image Count -->
                        <p id="imageCount" class="text-xs text-gray-500 mt-2 hidden">
                            <span id="currentImageCount">0</span>/5 images selected
                        </p>
                    </div>
                    
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                        <textarea id="productDescription" rows="2"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm resize-none"
                            placeholder="Product description..."></textarea>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeProductModal()" 
                        class="flex-1 bg-dark-600 text-white py-3 rounded-xl font-medium">
                        Cancel
                    </button>
                    <button type="submit" id="productSubmitBtn"
                        class="btn-gold flex-1 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 py-3 rounded-xl font-medium">
                        <i class="fas fa-save mr-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sale Modal -->
    <div id="saleModal" class="modal fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/70">
        <div class="modal-content glass rounded-t-2xl sm:rounded-2xl w-full max-w-md">
            <div class="border-b border-dark-600 p-4 md:p-6 flex items-center justify-between">
                <h3 class="text-lg md:text-xl font-semibold gold-text">Record Sale</h3>
                <button onclick="closeModal('saleModal')" class="text-gray-400 hover:text-white p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="saleForm" class="p-4 md:p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Product *</label>
                    <select id="saleProduct" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                        <option value="">Select Product</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Customer Name *</label>
                    <input type="text" id="saleCustomer" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                        placeholder="Customer name">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Phone</label>
                    <input type="tel" id="salePhone"
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                        placeholder="08012345678">
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Quantity *</label>
                        <input type="number" id="saleQuantity" required min="1" value="1"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Amount (₦) *</label>
                        <input type="number" id="saleAmount" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Sold By *</label>
                    <select id="saleSoldBy" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                        <option value="">Select Staff</option>
                    </select>
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('saleModal')" 
                        class="flex-1 bg-dark-600 text-white py-3 rounded-xl font-medium">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="btn-gold flex-1 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 py-3 rounded-xl font-medium">
                        <i class="fas fa-check mr-2"></i>Record
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Staff Modal -->
    <div id="staffModal" class="modal fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/70">
        <div class="modal-content glass rounded-t-2xl sm:rounded-2xl w-full max-w-md">
            <div class="border-b border-dark-600 p-4 md:p-6 flex items-center justify-between">
                <h3 class="text-lg md:text-xl font-semibold gold-text" id="staffModalTitle">Add Staff</h3>
                <button onclick="closeModal('staffModal')" class="text-gray-400 hover:text-white p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="staffForm" class="p-4 md:p-6 space-y-4">
                <input type="hidden" id="staffId">
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Full Name *</label>
                    <input type="text" id="staffName" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                        placeholder="John Doe">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                    <input type="email" id="staffEmail" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                        placeholder="john@example.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Phone *</label>
                    <input type="tel" id="staffPhone" required
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm"
                        placeholder="08012345678">
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Role *</label>
                        <select id="staffRole" required
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                            <option value="">Select Role</option>
                            <option value="super_admin">🔱 Super Admin</option>
                            <option value="admin">🛡️ Admin</option>
                            <option value="staff">👤 Staff</option>
                            <option value="manager">👔 Manager</option>
                            <option value="sales">💼 Sales</option>
                            <option value="support">🎧 Support</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                        <select id="staffStatus"
                            class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('staffModal')" 
                        class="flex-1 bg-dark-600 text-white py-3 rounded-xl font-medium">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="btn-gold flex-1 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 py-3 rounded-xl font-medium">
                        <i class="fas fa-save mr-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Stock Modal -->
    <div id="stockModal" class="modal fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/70">
        <div class="modal-content glass rounded-t-2xl sm:rounded-2xl w-full max-w-sm">
            <div class="border-b border-dark-600 p-4 md:p-6 flex items-center justify-between">
                <h3 class="text-lg md:text-xl font-semibold gold-text">Update Stock</h3>
                <button onclick="closeModal('stockModal')" class="text-gray-400 hover:text-white p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="stockForm" class="p-4 md:p-6 space-y-4">
                <input type="hidden" id="stockProductId">
                
                <div class="text-center mb-4">
                    <p class="text-gray-400 text-sm">Product:</p>
                    <p class="font-semibold" id="stockProductName">-</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Current Stock</label>
                    <input type="number" id="currentStock" readonly
                        class="w-full bg-dark-800 border border-dark-500 rounded-xl py-3 px-4 text-sm text-gray-400">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">New Stock *</label>
                    <input type="number" id="newStock" required min="0"
                        class="admin-input w-full bg-dark-700 border border-dark-500 rounded-xl py-3 px-4 text-sm">
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('stockModal')" 
                        class="flex-1 bg-dark-600 text-white py-3 rounded-xl font-medium">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="btn-gold flex-1 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 py-3 rounded-xl font-medium">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/70">
        <div class="modal-content glass rounded-2xl w-full max-w-sm p-6 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-500/20 flex items-center justify-center">
                <i class="fas fa-trash text-red-500 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">Confirm Delete</h3>
            <p class="text-gray-400 mb-6 text-sm" id="deleteMessage">Are you sure you want to delete this?</p>
            <div class="flex gap-3">
                <button onclick="closeModal('deleteModal')" 
                    class="flex-1 bg-dark-600 text-white py-3 rounded-xl font-medium">
                    Cancel
                </button>
                <button onclick="confirmDelete()" 
                    class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white py-3 rounded-xl font-medium">
                    Delete
                </button>
            </div>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div id="toast" class="toast fixed bottom-20 sm:bottom-6 left-4 right-4 sm:left-auto sm:right-6 z-[70] sm:w-auto">
        <div class="glass rounded-xl px-4 md:px-6 py-3 md:py-4 flex items-center gap-3 gold-glow-sm">
            <i class="fas fa-check-circle text-green-500 text-lg md:text-xl" id="toastIcon"></i>
            <p class="text-sm md:text-base" id="toastMessage">Success!</p>
        </div>
    </div>

<script>
    // ==========================================
    // API CONFIGURATION
    // ==========================================
    const API_BASE = '/api';

    // API Helper
    async function apiCall(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        };

        if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`${API_BASE}${endpoint}`, options);
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Request failed');
            }
            
            return result;
        } catch (error) {
            console.error('API Error:', error);
            showToast(error.message || 'Something went wrong', 'error');
            throw error;
        }
    }

    // ==========================================
    // DATA MANAGEMENT
    // ==========================================
    let productsData = [];
    let salesData = [];
    let staffData = [];
    let subscribersData = [];

    async function loadAllData() {
        try {
            const [products, sales, staff, subscribers] = await Promise.all([
                apiCall('/products'),
                apiCall('/sales'),
                apiCall('/staff'),
                apiCall('/subscribers')
            ]);

            productsData = products;
            salesData = sales;
            staffData = staff;
            subscribersData = subscribers;

            updateAll();
        } catch (error) {
            console.error('Failed to load data:', error);
        }
    }

    const getProducts = () => productsData;
    const getSales = () => salesData;
    const getStaff = () => staffData;
    const getSubscribers = () => subscribersData;

    // ==========================================
    // SIDEBAR & NAVIGATION
    // ==========================================
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('active');
        document.body.style.overflow = '';
    }

    let currentSection = 'dashboard';

    function showSection(section) {
        currentSection = section;
        
        document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
        document.getElementById(section + 'Section').classList.remove('hidden');
        
        document.querySelectorAll('.sidebar-item').forEach(item => {
            item.classList.remove('active');
            if (item.dataset.section === section) item.classList.add('active');
        });
        
        const titles = {
            dashboard: { title: 'Dashboard', subtitle: 'Welcome back!' },
            products: { title: 'Products', subtitle: 'Manage inventory' },
            sales: { title: 'Sales', subtitle: 'Track sales' },
            inventory: { title: 'Inventory', subtitle: 'Stock levels' },
            staff: { title: 'Staff', subtitle: 'Manage team' },
            subscribers: { title: 'Subscribers', subtitle: 'Email list' }
        };
        
        document.getElementById('pageTitle').textContent = titles[section].title;
        document.getElementById('pageSubtitle').textContent = titles[section].subtitle;
        
        closeSidebar();
    }

    function handleQuickAdd() {
        switch(currentSection) {
            case 'products': openModal('productModal'); break;
            case 'sales': openSaleModal(); break;
            case 'staff': openModal('staffModal'); break;
            default: openModal('productModal');
        }
    }

    // ==========================================
    // MODAL MANAGEMENT
    // ==========================================
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) closeModal(this.id);
        });
    });

    // ==========================================
    // FORMAT NUMBER FUNCTIONS
    // ==========================================
    function formatNumber(n) {
        if (n === null || n === undefined || isNaN(n)) return '0';
        return parseFloat(n).toLocaleString('en-NG', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function formatNumberShort(num) {
        if (num === null || num === undefined || isNaN(num)) return '0';
        
        num = parseFloat(num);
        
        if (num === 0) return '0';
        
        if (num >= 1000000000) {
            return (num / 1000000000).toFixed(3).replace(/\.?0+$/, '') + 'B';
        } else if (num >= 1000000) {
            return (num / 1000000).toFixed(3).replace(/\.?0+$/, '') + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(3).replace(/\.?0+$/, '') + 'K';
        } else {
            return Math.round(num).toString();
        }
    }

    // ==========================================
    // UPDATE ALL DATA
    // ==========================================
    async function updateAll() {
        const products = getProducts();
        const sales = getSales();
        const staff = getStaff();
        const subscribers = getSubscribers();
        
        // Stats
        document.getElementById('statProducts').textContent = products.length;
        document.getElementById('statStaff').textContent = staff.length;
        document.getElementById('statSubscribers').textContent = subscribers.length;
        
        const totalSales = sales.reduce((sum, s) => sum + parseFloat(s.amount), 0);
        document.getElementById('statSales').textContent = '₦' + formatNumberShort(totalSales);
        
        // Badges
        document.getElementById('productCountBadge').textContent = products.length;
        document.getElementById('subscriberCountBadge').textContent = subscribers.length;
        
        // Sales Summary
        const today = new Date().toISOString().split('T')[0];
        const weekAgo = new Date(Date.now() - 7 * 86400000).toISOString().split('T')[0];
        const monthStart = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
        
        const todaySales = sales.filter(s => s.created_at.split('T')[0] === today).reduce((sum, s) => sum + parseFloat(s.amount), 0);
        const weekSales = sales.filter(s => s.created_at.split('T')[0] >= weekAgo).reduce((sum, s) => sum + parseFloat(s.amount), 0);
        const monthSales = sales.filter(s => s.created_at.split('T')[0] >= monthStart).reduce((sum, s) => sum + parseFloat(s.amount), 0);
        
        ['todaySales', 'todaySalesSum'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '₦' + formatNumberShort(todaySales);
        });
        ['weekSales', 'weekSalesSum'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '₦' + formatNumberShort(weekSales);
        });
        ['monthSales', 'monthSalesSum'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '₦' + formatNumberShort(monthSales);
        });
        
        updateCategoryStats(products);
        renderRecentSales(sales);
        renderProducts();
        renderSales();
        renderInventory();
        renderStaff();
        renderSubscribers();
    }

    function updateCategoryStats(products) {
        const cats = { laptops: 0, phones: 0, accessories: 0 };
        products.forEach(p => { if (cats[p.category] !== undefined) cats[p.category]++; });
        const total = products.length || 1;
        
        const colors = { 
            laptops: 'from-blue-500 to-blue-600', 
            phones: 'from-green-500 to-green-600', 
            accessories: 'from-purple-500 to-purple-600' 
        };
        
        let html = '';
        Object.entries(cats).forEach(([key, count]) => {
            const pct = Math.round((count / total) * 100);
            html += `
                <div>
                    <div class="flex justify-between text-sm mb-2">
                        <span class="capitalize">${key}</span>
                        <span class="text-gray-400">${count} (${pct}%)</span>
                    </div>
                    <div class="h-2 bg-dark-600 rounded-full overflow-hidden">
                        <div class="progress-bar h-full bg-gradient-to-r ${colors[key]} rounded-full" style="width: ${pct}%"></div>
                    </div>
                </div>
            `;
        });
        document.getElementById('categoryStats').innerHTML = html;
    }

    // ==========================================
    // IMAGE UPLOAD HANDLING
    // ==========================================
    let selectedImages = [];
    let existingImages = [];
    let imagesToRemove = [];

    function initImageUpload() {
        const dropZone = document.getElementById('imageDropZone');
        
        if (!dropZone) return;

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.classList.remove('dragover'), false);
        });

        dropZone.addEventListener('drop', handleDrop, false);
    }

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    function handleDrop(e) {
        const files = e.dataTransfer.files;
        handleFiles(files);
    }

    function handleImageSelect(e) {
        const files = e.target.files;
        handleFiles(files);
    }

    function handleFiles(files) {
        const totalImages = selectedImages.length + existingImages.length;
        const remainingSlots = 5 - totalImages;
        
        if (remainingSlots <= 0) {
            showToast('Maximum 5 images allowed', 'error');
            return;
        }

        const filesToAdd = Array.from(files).slice(0, remainingSlots);
        
        filesToAdd.forEach(file => {
            if (!file.type.startsWith('image/')) {
                showToast(`${file.name} is not an image`, 'error');
                return;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                showToast(`${file.name} exceeds 2MB limit`, 'error');
                return;
            }
            
            selectedImages.push(file);
        });

        updateImagePreviews();
    }

    function updateImagePreviews() {
        const previewGrid = document.getElementById('imagePreviewGrid');
        const imageCount = document.getElementById('imageCount');
        const currentCount = document.getElementById('currentImageCount');
        
        const totalImages = existingImages.length + selectedImages.length;
        
        if (totalImages > 0) {
            previewGrid.classList.remove('hidden');
            imageCount.classList.remove('hidden');
            currentCount.textContent = totalImages;
        } else {
            previewGrid.classList.add('hidden');
            imageCount.classList.add('hidden');
        }
        
        let html = '';
        
        existingImages.forEach((img, index) => {
            html += `
                <div class="image-preview-item ${index === 0 ? 'primary' : ''}" data-type="existing" data-path="${img.path}">
                    <img src="${img.url}" alt="Product image">
                    <div class="remove-image" onclick="removeExistingImage('${img.path}')">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            `;
        });
        
        selectedImages.forEach((file, index) => {
            const isPrimary = existingImages.length === 0 && index === 0;
            html += `
                <div class="image-preview-item ${isPrimary ? 'primary' : ''}" data-type="new" data-index="${index}" id="preview-${index}">
                    <img src="${URL.createObjectURL(file)}" alt="Preview">
                    <div class="remove-image" onclick="removeNewImage(${index})">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            `;
        });
        
        const emptySlots = 5 - totalImages;
        for (let i = 0; i < emptySlots; i++) {
            html += `
                <div class="image-preview-item border-2 border-dashed border-dark-500 flex items-center justify-center cursor-pointer hover:border-gold-500 transition-all"
                    onclick="document.getElementById('productImages').click()">
                    <i class="fas fa-plus text-gray-500"></i>
                </div>
            `;
        }
        
        previewGrid.innerHTML = html;
    }

    function removeNewImage(index) {
        selectedImages.splice(index, 1);
        updateImagePreviews();
    }

    function removeExistingImage(path) {
        existingImages = existingImages.filter(img => img.path !== path);
        imagesToRemove.push(path);
        updateImagePreviews();
    }

    function resetImageUpload() {
        selectedImages = [];
        existingImages = [];
        imagesToRemove = [];
        document.getElementById('productImages').value = '';
        updateImagePreviews();
        
        const previewGrid = document.getElementById('imagePreviewGrid');
        const imageCount = document.getElementById('imageCount');
        previewGrid.classList.add('hidden');
        imageCount.classList.add('hidden');
    }

    function closeProductModal() {
        resetImageUpload();
        closeModal('productModal');
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('productModalTitle').textContent = 'Add Product';
    }

    // ==========================================
    // RENDER FUNCTIONS
    // ==========================================
    function renderRecentSales(sales) {
        const recent = sales.slice(-5).reverse();
        
        let html = '';
        if (recent.length === 0) {
            html = '<tr><td colspan="4" class="text-center text-gray-500 py-8">No sales yet</td></tr>';
        } else {
            recent.forEach(s => {
                html += `
                    <tr class="border-b border-dark-600/50">
                        <td class="py-3">${s.product_name}</td>
                        <td class="py-3 text-gray-400">${s.customer}</td>
                        <td class="py-3 text-green-400 font-medium">₦${formatNumber(s.amount)}</td>
                        <td class="py-3 text-gray-400">${formatDate(s.created_at)}</td>
                    </tr>
                `;
            });
        }
        document.getElementById('recentSalesTable').innerHTML = html;
        
        let mobileHtml = '';
        if (recent.length === 0) {
            mobileHtml = '<div class="text-center text-gray-500 py-8">No sales yet</div>';
        } else {
            recent.forEach(s => {
                mobileHtml += `
                    <div class="glass rounded-xl p-4">
                        <div class="flex justify-between items-start mb-2">
                            <p class="font-medium">${s.product_name}</p>
                            <p class="text-green-400 font-bold">₦${formatNumber(s.amount)}</p>
                        </div>
                        <div class="flex justify-between text-sm text-gray-400">
                            <span>${s.customer}</span>
                            <span>${formatDate(s.created_at)}</span>
                        </div>
                    </div>
                `;
            });
        }
        document.getElementById('recentSalesMobile').innerHTML = mobileHtml;
    }

    // ==========================================
    // RENDER PRODUCTS
    // ==========================================
    function renderProducts() {
        const products = getProducts();
        const search = document.getElementById('productSearch')?.value.toLowerCase() || '';
        const category = document.getElementById('categoryFilter')?.value || '';
        
        const filtered = products.filter(p => {
            const matchSearch = p.name.toLowerCase().includes(search) || p.brand.toLowerCase().includes(search);
            const matchCat = !category || p.category === category;
            return matchSearch && matchCat;
        });
        
        let html = '';
        if (filtered.length === 0) {
            html = '<tr><td colspan="6" class="text-center text-gray-500 py-12"><i class="fas fa-box-open text-3xl mb-3 opacity-50"></i><p>No products found</p></td></tr>';
        } else {
            filtered.forEach(p => {
                const status = p.stock === 0 ? { class: 'status-inactive', text: 'Out of Stock' } : 
                            p.stock <= 3 ? { class: 'status-pending', text: 'Low Stock' } : 
                            { class: 'status-active', text: 'In Stock' };
                
                const imageUrl = p.primary_image || 'https://via.placeholder.com/40';
                const imageCount = p.images ? p.images.length : 0;
                
                html += `
                    <tr class="border-b border-dark-600/50 hover:bg-dark-700/30">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <img src="${imageUrl}" alt="" class="w-10 h-10 rounded-lg object-cover bg-dark-600" onerror="this.src='https://via.placeholder.com/40'">
                                    ${imageCount > 1 ? `<span class="absolute -bottom-1 -right-1 bg-gold-500 text-dark-900 text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">${imageCount}</span>` : ''}
                                </div>
                                <div>
                                    <p class="font-medium">${p.name}</p>
                                    <p class="text-xs text-gray-400">${p.brand}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4"><span class="px-2 py-1 rounded-full text-xs bg-dark-600 capitalize">${p.category}</span></td>
                        <td class="p-4 text-gold-400 font-medium">₦${formatNumber(p.price)}</td>
                        <td class="p-4">${p.stock}</td>
                        <td class="p-4"><span class="px-2 py-1 rounded-full text-xs text-white ${status.class}">${status.text}</span></td>
                        <td class="p-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="viewProductImages(${p.id})" class="w-8 h-8 rounded-lg bg-purple-500/20 text-purple-400 hover:bg-purple-500/30 flex items-center justify-center" title="View Images"><i class="fas fa-images text-sm"></i></button>
                                <button onclick="editProduct(${p.id})" class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 flex items-center justify-center"><i class="fas fa-edit text-sm"></i></button>
                                <button onclick="deleteProduct(${p.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 flex items-center justify-center"><i class="fas fa-trash text-sm"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }
        document.getElementById('productsTable').innerHTML = html;
        
        let mobileHtml = '';
        if (filtered.length === 0) {
            mobileHtml = '<div class="text-center text-gray-500 py-12"><i class="fas fa-box-open text-3xl mb-3 opacity-50"></i><p>No products found</p></div>';
        } else {
            filtered.forEach(p => {
                const status = p.stock === 0 ? { class: 'status-inactive', text: 'Out' } : 
                            p.stock <= 3 ? { class: 'status-pending', text: 'Low' } : 
                            { class: 'status-active', text: 'In Stock' };
                
                const imageUrl = p.primary_image || 'https://via.placeholder.com/64';
                
                mobileHtml += `
                    <div class="glass rounded-xl p-4">
                        <div class="flex gap-3">
                            <img src="${imageUrl}" alt="" class="w-16 h-16 rounded-lg object-cover bg-dark-600 flex-shrink-0" onerror="this.src='https://via.placeholder.com/64'">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-medium truncate">${p.name}</p>
                                        <p class="text-xs text-gray-400">${p.brand} • ${p.category}</p>
                                    </div>
                                    <span class="px-2 py-1 rounded-full text-xs text-white ${status.class} flex-shrink-0">${status.text}</span>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-gold-400 font-bold">₦${formatNumber(p.price)}</p>
                                    <div class="flex gap-2">
                                        <button onclick="editProduct(${p.id})" class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center"><i class="fas fa-edit text-sm"></i></button>
                                        <button onclick="deleteProduct(${p.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center"><i class="fas fa-trash text-sm"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
        }
        document.getElementById('productsMobile').innerHTML = mobileHtml;
    }

    function viewProductImages(id) {
        const p = getProducts().find(x => x.id === id);
        if (!p || !p.image_urls || p.image_urls.length === 0) {
            showToast('No images available', 'error');
            return;
        }
        window.open(p.image_urls[0], '_blank');
    }

    function filterProducts() { renderProducts(); }

    // ==========================================
    // RENDER SALES
    // ==========================================
    function escapeString(str) {
        if (!str) return '';
        return str.replace(/'/g, "\\'").replace(/"/g, '\\"').replace(/\n/g, ' ');
    }

    function sendWhatsAppMessage(phone, productName, saleId, amount, customerName) {
        if (!phone) {
            showToast('No phone number available for this customer', 'error');
            return;
        }
        
        let cleanPhone = phone.replace(/[\s\-\(\)]/g, '');
        
        if (!cleanPhone.startsWith('+')) {
            if (cleanPhone.startsWith('0')) {
                cleanPhone = '234' + cleanPhone.substring(1);
            } else if (!cleanPhone.startsWith('234')) {
                cleanPhone = '234' + cleanPhone;
            }
        } else {
            cleanPhone = cleanPhone.substring(1);
        }
        
        const message = `Hello ${customerName}! 👋

            ✅ *ORDER CONFIRMATION*

            Your order has been received and payment confirmed!

            📦 *Order Details:*
            • Order ID: ${saleId}
            • Product: ${productName}
            • Amount Paid: ₦${amount}

            🚚 Your order is now *READY TO BE WAYBILLED*!

            Please reply with your delivery details:
            📍 *Location/Address:*
            🏛️ *State:*
            🏘️ *Local Government:*
            🗺️ *Landmark:*

            Thank you for shopping with us! 🙏`;

        const encodedMessage = encodeURIComponent(message);
        const whatsappUrl = `https://wa.me/${cleanPhone}?text=${encodedMessage}`;
        window.open(whatsappUrl, '_blank');
    }

    function renderSales() {
        const sales = getSales();
        const search = document.getElementById('salesSearch')?.value.toLowerCase() || '';
        const dateFilter = document.getElementById('salesDateFilter')?.value || '';
        
        const filtered = sales.filter(s => {
            const matchSearch = s.product_name.toLowerCase().includes(search) || s.customer.toLowerCase().includes(search);
            const matchDate = !dateFilter || s.created_at.split('T')[0] === dateFilter;
            return matchSearch && matchDate;
        }).reverse();
        
        let html = '';
        if (filtered.length === 0) {
            html = '<tr><td colspan="8" class="text-center text-gray-500 py-12"><i class="fas fa-chart-line text-3xl mb-3 opacity-50"></i><p>No sales found</p></td></tr>';
        } else {
            filtered.forEach(s => {
                html += `
                    <tr class="border-b border-dark-600/50 hover:bg-dark-700/30">
                        <td class="p-4 text-gold-400 font-mono text-xs">${s.sale_id}</td>
                        <td class="p-4">${s.product_name}</td>
                        <td class="p-4 text-gray-400">${s.customer}</td>
                        <td class="p-4 text-green-400 font-medium">₦${formatNumber(s.amount)}</td>
                        <td class="p-4 text-gray-400">${formatDate(s.created_at)}</td>
                        <td class="p-4 text-gray-400">${s.sold_by}</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="sendWhatsAppMessage('${s.phone || ''}', '${escapeString(s.product_name)}', '${s.sale_id}', '${formatNumber(s.amount)}', '${s.customer}')" 
                                    class="w-8 h-8 rounded-lg bg-green-500/20 text-green-400 hover:bg-green-500/30 inline-flex items-center justify-center" 
                                    title="Send WhatsApp Message"
                                    ${!s.phone ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                                    <i class="fab fa-whatsapp text-sm"></i>
                                </button>
                                <button onclick="deleteSale(${s.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 inline-flex items-center justify-center">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }
        document.getElementById('salesTable').innerHTML = html;
        
        let mobileHtml = '';
        if (filtered.length === 0) {
            mobileHtml = '<div class="text-center text-gray-500 py-12"><i class="fas fa-chart-line text-3xl mb-3 opacity-50"></i><p>No sales found</p></div>';
        } else {
            filtered.forEach(s => {
                mobileHtml += `
                    <div class="glass rounded-xl p-4">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-medium">${s.product_name}</p>
                                <p class="text-xs text-gray-400">${s.customer} • ${s.phone || 'N/A'}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button onclick="sendWhatsAppMessage('${s.phone || ''}', '${escapeString(s.product_name)}', '${s.sale_id}', '${formatNumber(s.amount)}', '${s.customer}')" 
                                    class="w-8 h-8 rounded-lg bg-green-500/20 text-green-400 flex items-center justify-center"
                                    title="Send WhatsApp Message"
                                    ${!s.phone ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                                    <i class="fab fa-whatsapp text-sm"></i>
                                </button>
                                <button onclick="deleteSale(${s.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <span class="text-gold-400 font-mono text-xs">${s.sale_id}</span>
                                <span class="text-gray-500 mx-2">•</span>
                                <span class="text-gray-400">${formatDate(s.created_at)}</span>
                            </div>
                            <p class="text-green-400 font-bold">₦${formatNumber(s.amount)}</p>
                        </div>
                    </div>
                `;
            });
        }
        document.getElementById('salesMobile').innerHTML = mobileHtml;
    }

    function filterSales() { renderSales(); }

    // ==========================================
    // RENDER INVENTORY (FIXED WITH IMAGES)
    // ==========================================
    function renderInventory() {
        const products = getProducts();
        const sales = getSales();
        
        // Calculate sold quantities per product
        const soldMap = {};
        sales.forEach(s => {
            const key = s.product_name;
            soldMap[key] = (soldMap[key] || 0) + (parseInt(s.quantity) || 1);
        });
        
        // Check for low stock items
        const lowStockItems = products.filter(p => {
            const stock = parseInt(p.stock) || 0;
            return stock > 0 && stock <= 10;
        });
        
        const outOfStockItems = products.filter(p => {
            const stock = parseInt(p.stock) || 0;
            return stock === 0;
        });
        
        // Show/hide low stock alert
        const lowStockAlert = document.getElementById('lowStockAlert');
        const lowStockMessage = document.getElementById('lowStockMessage');
        
        if (lowStockAlert) {
            if (lowStockItems.length > 0 || outOfStockItems.length > 0) {
                lowStockAlert.classList.remove('hidden');
                let message = '';
                if (outOfStockItems.length > 0) {
                    message += `${outOfStockItems.length} product(s) out of stock. `;
                }
                if (lowStockItems.length > 0) {
                    message += `${lowStockItems.length} product(s) running low.`;
                }
                if (lowStockMessage) lowStockMessage.textContent = message;
            } else {
                lowStockAlert.classList.add('hidden');
            }
        }
        
        // Desktop Table
        let html = '';
        if (products.length === 0) {
            html = '<tr><td colspan="6" class="text-center text-gray-500 py-12"><i class="fas fa-box-open text-3xl mb-3 opacity-50"></i><p>No inventory items</p></td></tr>';
        } else {
            products.forEach(p => {
                const stock = parseInt(p.stock) || 0;
                const sold = soldMap[p.name] || 0;
                
                // Determine stock status
                let statusColor, statusText, statusBg;
                if (stock === 0) {
                    statusColor = 'text-red-400';
                    statusText = 'Out of Stock';
                    statusBg = 'bg-red-500';
                } else if (stock <= 10) {
                    statusColor = 'text-yellow-400';
                    statusText = 'Low Stock';
                    statusBg = 'bg-yellow-500';
                } else {
                    statusColor = 'text-green-400';
                    statusText = 'In Stock';
                    statusBg = 'bg-green-500';
                }
                
                // Calculate stock percentage for progress bar
                const stockPercentage = Math.min((stock / 100) * 100, 100);
                
                // Handle image - FIXED HERE
                const imageUrl = p.primary_image || p.image || p.image_url || '';
                const imageHtml = imageUrl 
                    ? `<img src="${imageUrl}" alt="${p.name}" class="w-10 h-10 rounded-lg object-cover" onerror="this.src='https://via.placeholder.com/40'">`
                    : `<div class="w-10 h-10 rounded-lg bg-dark-600 flex items-center justify-center"><i class="fas fa-image text-gray-500 text-xs"></i></div>`;
                
                html += `
                    <tr class="border-b border-dark-600/50 hover:bg-dark-700/30">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                ${imageHtml}
                                <div>
                                    <p class="font-medium">${p.name}</p>
                                    <p class="text-xs text-gray-400">₦${formatNumber(p.price)}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-xs bg-dark-600 text-gray-300">${p.category || 'Uncategorized'}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-bold ${statusColor}">${stock}</span>
                        </td>
                        <td class="p-4">
                            <span class="text-blue-400">${sold}</span>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-dark-600 rounded-full overflow-hidden">
                                    <div class="h-full ${statusBg} rounded-full transition-all duration-300" style="width: ${stockPercentage}%"></div>
                                </div>
                                <span class="text-xs ${statusColor}">${statusText}</span>
                            </div>
                        </td>
                        <td class="p-4 text-center">
                            <button onclick="openStockModal(${p.id})" 
                                class="px-3 py-1.5 rounded-lg bg-gold-500/20 text-gold-400 hover:bg-gold-500/30 text-xs font-medium transition-all">
                                <i class="fas fa-plus mr-1"></i>Restock
                            </button>
                        </td>
                    </tr>
                `;
            });
        }
        document.getElementById('inventoryTable').innerHTML = html;
        
        // Mobile Cards
        let mobileHtml = '';
        if (products.length === 0) {
            mobileHtml = '<div class="text-center text-gray-500 py-12"><i class="fas fa-box-open text-3xl mb-3 opacity-50"></i><p>No inventory items</p></div>';
        } else {
            products.forEach(p => {
                const stock = parseInt(p.stock) || 0;
                const sold = soldMap[p.name] || 0;
                
                // Determine stock status
                let statusColor, statusText, statusBg, borderColor;
                if (stock === 0) {
                    statusColor = 'text-red-400';
                    statusText = 'Out of Stock';
                    statusBg = 'bg-red-500';
                    borderColor = 'border-red-500/30';
                } else if (stock <= 10) {
                    statusColor = 'text-yellow-400';
                    statusText = 'Low Stock';
                    statusBg = 'bg-yellow-500';
                    borderColor = 'border-yellow-500/30';
                } else {
                    statusColor = 'text-green-400';
                    statusText = 'In Stock';
                    statusBg = 'bg-green-500';
                    borderColor = 'border-green-500/30';
                }
                
                const stockPercentage = Math.min((stock / 100) * 100, 100);
                
                // Handle image - FIXED HERE
                const imageUrl = p.primary_image || p.image || p.image_url || '';
                const imageHtml = imageUrl 
                    ? `<img src="${imageUrl}" alt="${p.name}" class="w-12 h-12 rounded-lg object-cover" onerror="this.src='https://via.placeholder.com/48'">`
                    : `<div class="w-12 h-12 rounded-lg bg-dark-600 flex items-center justify-center"><i class="fas fa-image text-gray-500"></i></div>`;
                
                mobileHtml += `
                    <div class="glass rounded-xl p-4 border ${borderColor}">
                        <div class="flex items-start gap-3 mb-3">
                            ${imageHtml}
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium">${p.name}</p>
                                        <p class="text-xs text-gray-400">${p.category || 'Uncategorized'}</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-xs ${statusBg}/20 ${statusColor}">${statusText}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex gap-4">
                                <div>
                                    <p class="text-xs text-gray-500">Stock</p>
                                    <p class="font-bold ${statusColor}">${stock}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Sold</p>
                                    <p class="font-bold text-blue-400">${sold}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Price</p>
                                    <p class="font-bold text-green-400">₦${formatNumber(p.price)}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="w-full h-2 bg-dark-600 rounded-full overflow-hidden">
                                <div class="h-full ${statusBg} rounded-full transition-all duration-300" style="width: ${stockPercentage}%"></div>
                            </div>
                        </div>
                        
                        <button onclick="openStockModal(${p.id})" 
                            class="w-full py-2 rounded-lg bg-gold-500/20 text-gold-400 hover:bg-gold-500/30 text-sm font-medium transition-all">
                            <i class="fas fa-plus mr-2"></i>Restock
                        </button>
                    </div>
                `;
            });
        }
        document.getElementById('inventoryMobile').innerHTML = mobileHtml;
    }

    // ==========================================
    // RENDER STAFF
    // ==========================================
    function renderStaff() {
        const staff = getStaff();
        const search = document.getElementById('staffSearch')?.value.toLowerCase() || '';
        
        const filtered = staff.filter(s => s.name.toLowerCase().includes(search) || s.email.toLowerCase().includes(search));
        
        const roleIcons = { admin: 'fa-shield-halved', manager: 'fa-user-tie', sales: 'fa-chart-line', support: 'fa-headset' };
        const roleColors = { 
            admin: 'from-gold-500 to-gold-600', 
            manager: 'from-purple-500 to-purple-600', 
            sales: 'from-green-500 to-green-600', 
            support: 'from-blue-500 to-blue-600' 
        };
        
        let html = '';
        if (filtered.length === 0) {
            html = '<div class="col-span-full text-center text-gray-500 py-12"><i class="fas fa-users text-3xl mb-3 opacity-50"></i><p>No staff found</p></div>';
        } else {
            filtered.forEach(s => {
                html += `
                    <div class="glass rounded-xl p-4 md:p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br ${roleColors[s.role] || roleColors.sales} flex items-center justify-center text-white">
                                <i class="fas ${roleIcons[s.role] || 'fa-user'}"></i>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs text-white ${s.status === 'active' ? 'status-active' : 'status-inactive'}">${s.status}</span>
                        </div>
                        <h4 class="font-semibold text-lg mb-1">${s.name}</h4>
                        <p class="text-gold-500 text-sm capitalize mb-3">${s.role}</p>
                        <div class="space-y-1 text-sm text-gray-400 mb-4">
                            <p class="truncate"><i class="fas fa-envelope w-4 mr-2"></i>${s.email}</p>
                            <p><i class="fas fa-phone w-4 mr-2"></i>${s.phone}</p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-dark-600">
                            <div>
                                <p class="text-xl font-bold text-gold-400">${s.sales_count || 0}</p>
                                <p class="text-xs text-gray-400">Sales</p>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="editStaff(${s.id})" class="w-9 h-9 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteStaff(${s.id})" class="w-9 h-9 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            });
        }
        document.getElementById('staffGrid').innerHTML = html;
    }

    function filterStaff() { renderStaff(); }

    // ==========================================
    // RENDER SUBSCRIBERS
    // ==========================================
    function renderSubscribers() {
        const subscribers = getSubscribers();
        const search = document.getElementById('subscriberSearch')?.value.toLowerCase() || '';
        
        const filtered = subscribers.filter(s => s.name.toLowerCase().includes(search) || s.email.toLowerCase().includes(search)).reverse();
        
        let html = '';
        if (filtered.length === 0) {
            html = '<tr><td colspan="5" class="text-center text-gray-500 py-12">No subscribers</td></tr>';
        } else {
            filtered.forEach((s, i) => {
                html += `
                    <tr class="border-b border-dark-600/50 hover:bg-dark-700/30">
                        <td class="p-4 text-gray-400">${i + 1}</td>
                        <td class="p-4 font-medium">${s.name}</td>
                        <td class="p-4"><a href="mailto:${s.email}" class="text-gold-400 hover:text-gold-300">${s.email}</a></td>
                        <td class="p-4 text-gray-400">${formatDate(s.created_at)}</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="mailto:${s.email}" class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 inline-flex items-center justify-center"><i class="fas fa-envelope text-sm"></i></a>
                                <button onclick="deleteSubscriber(${s.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 inline-flex items-center justify-center"><i class="fas fa-trash text-sm"></i></button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }
        document.getElementById('subscribersTable').innerHTML = html;
        
        let mobileHtml = '';
        if (filtered.length === 0) {
            mobileHtml = '<div class="text-center text-gray-500 py-12">No subscribers</div>';
        } else {
            filtered.forEach(s => {
                mobileHtml += `
                    <div class="glass rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <p class="font-medium">${s.name}</p>
                            <div class="flex gap-2">
                                <a href="mailto:${s.email}" class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center"><i class="fas fa-envelope text-sm"></i></a>
                                <button onclick="deleteSubscriber(${s.id})" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center"><i class="fas fa-trash text-sm"></i></button>
                            </div>
                        </div>
                        <p class="text-gold-400 text-sm truncate">${s.email}</p>
                        <p class="text-xs text-gray-400 mt-1">${formatDate(s.created_at)}</p>
                    </div>
                `;
            });
        }
        document.getElementById('subscribersMobile').innerHTML = mobileHtml;
    }

    function filterSubscribers() { renderSubscribers(); }

    // ==========================================
    // PRODUCT CRUD
    // ==========================================
    async function editProduct(id) {
        const p = getProducts().find(x => x.id === id);
        if (!p) return;
        
        resetImageUpload();
        
        document.getElementById('productModalTitle').textContent = 'Edit Product';
        document.getElementById('productId').value = p.id;
        document.getElementById('productName').value = p.name;
        document.getElementById('productCategory').value = p.category;
        document.getElementById('productBrand').value = p.brand;
        document.getElementById('productPrice').value = p.price;
        document.getElementById('productStock').value = p.stock;
        document.getElementById('productRAM').value = p.ram || '';
        document.getElementById('productStorage').value = p.storage || '';
        document.getElementById('productCondition').value = p.condition;
        document.getElementById('productDescription').value = p.description || '';
        
        if (p.images && p.image_urls) {
            existingImages = p.images.map((path, index) => ({
                path: path,
                url: p.image_urls[index]
            }));
            updateImagePreviews();
        }
        
        openModal('productModal');
    }

    let deleteTarget = { type: null, id: null };

    function deleteProduct(id) {
        deleteTarget = { type: 'product', id };
        document.getElementById('deleteMessage').textContent = 'Delete this product and all its images?';
        openModal('deleteModal');
    }

    document.getElementById('productForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('productSubmitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
        submitBtn.disabled = true;
        
        const id = document.getElementById('productId').value;
        
        const formData = new FormData();
        formData.append('name', document.getElementById('productName').value);
        formData.append('category', document.getElementById('productCategory').value);
        formData.append('brand', document.getElementById('productBrand').value);
        formData.append('price', document.getElementById('productPrice').value);
        formData.append('stock', document.getElementById('productStock').value);
        formData.append('ram', document.getElementById('productRAM').value || '');
        formData.append('storage', document.getElementById('productStorage').value || '');
        formData.append('condition', document.getElementById('productCondition').value);
        formData.append('description', document.getElementById('productDescription').value || '');
        
        selectedImages.forEach((file, index) => {
            formData.append('images[]', file);
        });
        
        if (id) {
            existingImages.forEach((img, index) => {
                formData.append('existing_images[]', img.path);
            });
            
            imagesToRemove.forEach((path, index) => {
                formData.append('remove_images[]', path);
            });
            
            formData.append('_method', 'PUT');
        }
        
        try {
            const url = id ? `/api/products/${id}` : '/api/products';
            const method = 'POST';
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Failed to save product');
            }
            
            showToast(id ? 'Product updated!' : 'Product added!');
            await loadAllData();
            closeProductModal();
            
        } catch (error) {
            console.error('Error:', error);
            showToast(error.message || 'Failed to save product', 'error');
        } finally {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });

    // ==========================================
    // SALE CRUD
    // ==========================================
    async function openSaleModal() {
        const products = getProducts().filter(p => p.stock > 0);
        let opts = '<option value="">Select Product</option>';
        products.forEach(p => opts += `<option value="${p.id}" data-price="${p.price}">${p.name} (${p.stock} in stock)</option>`);
        document.getElementById('saleProduct').innerHTML = opts;
        
        const staff = getStaff().filter(s => s.status === 'active');
        let staffOpts = '<option value="">Select Staff</option>';
        staff.forEach(s => staffOpts += `<option value="${s.name}">${s.name}</option>`);
        document.getElementById('saleSoldBy').innerHTML = staffOpts;
        
        openModal('saleModal');
    }

    document.getElementById('saleProduct').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        if (opt.dataset.price) document.getElementById('saleAmount').value = opt.dataset.price;
    });

    function deleteSale(id) {
        deleteTarget = { type: 'sale', id };
        document.getElementById('deleteMessage').textContent = 'Delete this sale record?';
        openModal('deleteModal');
    }

    document.getElementById('saleForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const data = {
            product_id: parseInt(document.getElementById('saleProduct').value),
            customer: document.getElementById('saleCustomer').value,
            phone: document.getElementById('salePhone').value,
            quantity: parseInt(document.getElementById('saleQuantity').value),
            amount: parseFloat(document.getElementById('saleAmount').value),
            sold_by: document.getElementById('saleSoldBy').value
        };
        
        try {
            await apiCall('/sales', 'POST', data);
            await loadAllData();
            closeModal('saleModal');
            this.reset();
            showToast('Sale recorded!');
        } catch (error) {
            // Error handled in apiCall
        }
    });

    // ==========================================
    // STAFF CRUD
    // ==========================================
    async function editStaff(id) {
        const s = getStaff().find(x => x.id === id);
        if (!s) return;
        
        document.getElementById('staffModalTitle').textContent = 'Edit Staff';
        document.getElementById('staffId').value = s.id;
        document.getElementById('staffName').value = s.name;
        document.getElementById('staffEmail').value = s.email;
        document.getElementById('staffPhone').value = s.phone;
        document.getElementById('staffRole').value = s.role;
        document.getElementById('staffStatus').value = s.status;
        
        openModal('staffModal');
    }

    function deleteStaff(id) {
        deleteTarget = { type: 'staff', id };
        document.getElementById('deleteMessage').textContent = 'Remove this staff member?';
        openModal('deleteModal');
    }

    document.getElementById('staffForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const id = document.getElementById('staffId').value;
        const data = {
            name: document.getElementById('staffName').value,
            email: document.getElementById('staffEmail').value,
            phone: document.getElementById('staffPhone').value,
            role: document.getElementById('staffRole').value,
            status: document.getElementById('staffStatus').value
        };
        
        try {
            if (id) {
                await apiCall(`/staff/${id}`, 'PUT', data);
                showToast('Staff updated!');
            } else {
                await apiCall('/staff', 'POST', data);
                showToast('Staff added!');
            }
            
            await loadAllData();
            closeModal('staffModal');
            this.reset();
            document.getElementById('staffId').value = '';
            document.getElementById('staffModalTitle').textContent = 'Add Staff';
        } catch (error) {
            // Error handled in apiCall
        }
    });

    // ==========================================
    // STOCK UPDATE
    // ==========================================
    function openStockModal(id) {
        const p = getProducts().find(x => x.id === id);
        if (!p) return;
        
        document.getElementById('stockProductId').value = p.id;
        document.getElementById('stockProductName').textContent = p.name;
        document.getElementById('currentStock').value = p.stock;
        document.getElementById('newStock').value = p.stock;
        
        openModal('stockModal');
    }

    document.getElementById('stockForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const id = parseInt(document.getElementById('stockProductId').value);
        const newStock = parseInt(document.getElementById('newStock').value);
        
        try {
            await apiCall(`/products/${id}/stock`, 'PATCH', { stock: newStock });
            await loadAllData();
            closeModal('stockModal');
            showToast('Stock updated!');
        } catch (error) {
            // Error handled in apiCall
        }
    });

    // ==========================================
    // SUBSCRIBER CRUD
    // ==========================================
    function deleteSubscriber(id) {
        deleteTarget = { type: 'subscriber', id };
        document.getElementById('deleteMessage').textContent = 'Remove this subscriber?';
        openModal('deleteModal');
    }

    async function exportSubscribers() {
        try {
            window.location.href = `${API_BASE}/subscribers/export`;
            showToast('Exported!');
        } catch (error) {
            showToast('Export failed', 'error');
        }
    }

    // ==========================================
    // DELETE CONFIRMATION
    // ==========================================
    async function confirmDelete() {
        const { type, id } = deleteTarget;
        
        try {
            if (type === 'product') {
                await apiCall(`/products/${id}`, 'DELETE');
            } else if (type === 'sale') {
                await apiCall(`/sales/${id}`, 'DELETE');
            } else if (type === 'staff') {
                await apiCall(`/staff/${id}`, 'DELETE');
            } else if (type === 'subscriber') {
                await apiCall(`/subscribers/${id}`, 'DELETE');
            }
            
            await loadAllData();
            closeModal('deleteModal');
            showToast('Deleted!');
            deleteTarget = { type: null, id: null };
        } catch (error) {
            // Error handled in apiCall
        }
    }

    // ==========================================
    // THEME TOGGLE
    // ==========================================
    function toggleTheme() {
        const html = document.documentElement;
        const body = document.body;
        const isDark = html.classList.contains('dark');
        
        if (isDark) {
            html.classList.remove('dark');
            html.classList.add('light');
            body.classList.remove('bg-dark-900', 'text-white');
            body.classList.add('bg-gray-100', 'text-gray-900');
            document.getElementById('themeIcon').classList.replace('fa-moon', 'fa-sun');
            document.getElementById('themeToggle').style.transform = 'translateX(20px)';
        } else {
            html.classList.remove('light');
            html.classList.add('dark');
            body.classList.remove('bg-gray-100', 'text-gray-900');
            body.classList.add('bg-dark-900', 'text-white');
            document.getElementById('themeIcon').classList.replace('fa-sun', 'fa-moon');
            document.getElementById('themeToggle').style.transform = 'translateX(0)';
        }
        
        localStorage.setItem('zubegTheme', isDark ? 'light' : 'dark');
    }

    function loadTheme() {
        if (localStorage.getItem('zubegTheme') === 'light') toggleTheme();
    }

    // ==========================================
    // UTILITIES
    // ==========================================
    function formatDate(d) {
        return new Date(d).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    function showToast(msg, type = 'success') {
        const toast = document.getElementById('toast');
        const icon = document.getElementById('toastIcon');
        document.getElementById('toastMessage').textContent = msg;
        
        icon.className = type === 'success' 
            ? 'fas fa-check-circle text-green-500 text-lg md:text-xl'
            : 'fas fa-exclamation-circle text-red-500 text-lg md:text-xl';
        
        toast.classList.add('active');
        setTimeout(() => toast.classList.remove('active'), 3000);
    }

    // ==========================================
    // INITIALIZATION
    // ==========================================
    document.addEventListener('DOMContentLoaded', async function() {
        initImageUpload();
        loadTheme();
        await loadAllData();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal.active').forEach(m => closeModal(m.id));
            closeSidebar();
        }
    });

    async function testAPI() {
        console.log('Testing API...');
        try {
            const response = await fetch('/api/staff');
            const data = await response.json();
            console.log('Staff data:', data);
            console.log('Staff count:', data.length);
        } catch (error) {
            console.error('API Test Error:', error);
        }
    }

    setTimeout(testAPI, 2000);
</script>
</body>
</html>