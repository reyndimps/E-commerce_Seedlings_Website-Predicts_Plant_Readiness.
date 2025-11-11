<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Plant - Efres Seedlings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        // Inject initial auth state from server
        window.initialAuthState = {
            authenticated: {{ auth()->check() ? 'true' : 'false' }},
            @if(auth()->check())
            user: {!! json_encode(auth()->user()) !!}
            @else
            user: null
            @endif
        };
        
        // Redirect admin users to admin dashboard
        @if(auth()->check() && auth()->user()->role === 'admin')
        window.location.replace('/admin-dashboard');
        @endif
    </script>
    <script src="/js/auth-handler.js"></script>
    <script>
        // Immediate auth state check - no delays
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Shop-plants page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            
            // Check if elements exist
            const accountMenu = document.getElementById('accountMenuContainer');
            const logoutElInitial = document.getElementById('logoutLink') || document.getElementById('logoutBtn');
            console.log('Account menu element:', accountMenu);
            
            // Immediate auth state check based on server state
            if (window.initialAuthState && window.initialAuthState.authenticated) {
                console.log('User is authenticated - showing account menu immediately');
                if (accountMenu) {
                    accountMenu.classList.remove('hidden');
                    accountMenu.style.display = 'block';
                }
                
                // Update user info if available
                const userNameDisplay = document.getElementById('userNameDisplay');
                const userEmailDisplay = document.getElementById('userEmailDisplay');
                if (window.initialAuthState.user) {
                    if (userNameDisplay) userNameDisplay.textContent = window.initialAuthState.user.name || 'Welcome!';
                    if (userEmailDisplay) userEmailDisplay.textContent = window.initialAuthState.user.email || 'Customer Account';
                }
            } else {
                console.log('User not authenticated - showing login link');
                if (accountMenu) {
                    accountMenu.classList.add('hidden');
                    accountMenu.style.display = 'none';
                }
            }

            // Ensure logout button behaves like reservation page
            const ensureLogout = function() {
                const logoutEl = document.getElementById('logoutLink') || document.getElementById('logoutBtn');
                if (!logoutEl) return;
                const cloned = logoutEl.cloneNode(true);
                logoutEl.parentNode.replaceChild(cloned, logoutEl);
                cloned.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (window.AuthHandler && window.AuthHandler.handleLogout) {
                        window.AuthHandler.handleLogout();
                    } else {
                        fetch('/logout', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content || '' },
                            keepalive: true
                        }).finally(() => window.location.replace('/'));
                    }
                });
            };
            ensureLogout();
        });
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        .top-banner {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        }
        .nav-link {
            font-weight: 500;
            letter-spacing: 0.025em;
        }
        .dropdown {
            position: relative;
        }
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }
        .dropdown-arrow {
            transition: transform 0.3s ease;
        }
        .dropdown:hover .dropdown-arrow {
            transform: rotate(180deg);
        }
        .plant-card {
            transition: all 0.3s ease;
        }
        .plant-card:hover {
            transform: translateY(-2px);
        }
        .category-link {
            transition: all 0.2s ease;
            border-bottom: 1px solid #f3f4f6;
        }
        .category-link:hover {
            color: #059669;
        }
        .category-link.active {
            color: #059669;
            font-weight: 600;
        }
        .filter-section {
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
        }
        .filter-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-available {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-reserved {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-not-available {
            background-color: #f3f4f6;
            color: #6b7280;
        }
        .heart-icon {
            transition: all 0.2s ease;
        }
        .heart-icon:hover {
            color: #ef4444;
            transform: scale(1.1);
        }
        .filter-dropdown {
            max-height: 300px;
            overflow-y: auto;
        }
        .view-toggle-btn {
            transition: all 0.2s ease;
        }
        .view-toggle-btn.active {
            background-color: #059669;
            color: white;
        }
    </style>
</head>
<body class="bg-white">

    <!-- Top Header Banner -->
    <div class="top-banner text-white py-2 text-sm font-medium">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center space-x-8 text-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-map-marker-alt text-emerald-200"></i>
                    <span class="hidden sm:inline">Available in Cawa-cawa Purok 9, Catalunan Pequeno, Davao City</span>
                    <span class="sm:hidden">Davao City Location</span>
                </div>
                <div class="hidden md:block w-px h-4 bg-emerald-300/30"></div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-phone text-emerald-200"></i>
                    <span class="font-semibold">For inquiries: +63 9510366119</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
       <!-- Top Row: Logo and Actions -->
       <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center -mb-4">
                            <img src="/images/logo-efres.png" alt="Efres Seedlings" class="h-48 w-auto">
                        </a>
                    </div>
                </div>

                <!-- Right Side Actions -->
                <div class="hidden lg:flex items-center space-x-8">
                
                    <!-- Notifications -->
                   @include('partials.notifications')

                    <!-- Reservation first -->
                    <a href="/reservation" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group relative">
                        <i class="fas fa-shopping-bag text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium text-medium tracking-normal">RESERVATIONS</span>
                        <span id="reservationCount" class="absolute -top-2 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md" style="display: flex; visibility: visible;">0</span>
                    </a>
                    <!-- Account (Login / Account dropdown) -->
                    <a id="authLink" href="/login" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group">
                        <i id="authIcon" class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span id="authText" class="font-medium text-medium tracking-normal">LOGIN</span>
                    </a>
                    <!-- Account dropdown (visible when logged in) -->
                    <div id="accountMenuContainer" class="dropdown hidden" style="display: none;">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2 ">
                            <i class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="text-medium font-medium tracking-normal">ACCOUNT</span>
                            <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                        </button>
                        <div class="dropdown-menu mt-2 bg-white/95 backdrop-blur border border-gray-200 rounded-xl shadow-xl w-64 p-2">
                            <div class="px-3 py-2 border-b border-gray-100 text-center">
                                <p class="text-sm font-medium text-gray-900" id="userNameDisplay">Welcome!</p>
                                <p class="text-xs text-gray-500" id="userEmailDisplay">Customer Account</p>
                            </div>
                            <a href="/shop-plants?filter=favorites" class="group flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                <i class="fas fa-heart w-5 mr-3 text-gray-500 transition-colors group-hover:text-emerald-700"></i>
                                <span class="text-sm font-medium">FAVORITES</span>  
                            </a>
                            <a href="/reservation-cart" class="group flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                <i class="fas fa-shopping-cart w-5 mr-3 text-gray-500 transition-colors group-hover:text-emerald-700"></i>
                                <span class="text-sm font-medium">MY CART</span>
                            </a>
                            <a href="/settings" class="group flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                                <i class="fas fa-cog w-5 mr-3 text-gray-500 transition-colors group-hover:text-emerald-700"></i>
                                <span class="text-sm font-medium">SETTINGS</span>
                            </a>
                            <div class="h-px bg-gray-100 my-1"></div>
                                <button id="logoutLink" class="w-full text-left flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5 mr-3"></i>
                                    <span class="text-sm font-medium">LOGOUT</span>
                                </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden flex items-center space-x-4">
                    <!-- Mobile Search -->
                    <button class="flex items-center justify-center w-10 h-10 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-full transition-all duration-200">
                        <i class="fas fa-search text-sm"></i>
                    </button>
                    <!-- Mobile Menu Toggle -->
                    <button onclick="toggleMobileMenu()" class="flex items-center justify-center w-10 h-10 text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-full transition-all duration-200 focus:outline-none">
                        <i id="menuIcon" class="fas fa-bars text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Navigation Links -->
        <div class="hidden lg:block border-t border-gray-300/50">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-left items-left py-4">
                    <div class="flex items-center space-x-12">
                        <a href="/" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Home<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/about" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">About<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/shop-plants" class="nav-link text-emerald-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <div class="relative">
                            <input id="globalSearch" type="text" placeholder="Search plants..." class="w-96 px-4 py-2.5 pl-11 pr-4 text-sm bg-gray-50/80 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400 text-sm"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white/95 backdrop-blur-md border-t border-gray-100">
            <div class="px-4 py-6 space-y-4">
                <!-- Mobile Search -->
                @include('partials.mobile-search')
                
                <!-- Mobile Navigation Links -->
                <div class="space-y-2">
                    <!-- Home with submenu -->
                    <div class="mobile-dropdown">
                        <button class="w-full flex items-center justify-between py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200" onclick="toggleMobileDropdown('home')">
                            <div class="flex items-center">
                                <i class="fas fa-home mr-3 text-sm w-5"></i>Home
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" id="home-arrow"></i>
                        </button>
                        <div id="home-submenu" class="hidden ml-8 mt-2 space-y-1">
                            <a href="/#home" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Homepage</a>
                            <a href="/#hero" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Featured</a>
                            <a href="/#testimonials" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Testimonials</a>
                        </div>
                    </div>

                    <a href="/shop-plants" class="block py-3 px-4 text-emerald-600 bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-seedling mr-3 text-sm w-5"></i>Plant
                    </a>
                    <a href="/visit-us" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-map-marker-alt mr-3 text-sm w-5"></i>Visit Us
                    </a>

                    <!-- About with submenu -->
                    <div class="mobile-dropdown">
                        <button class="w-full flex items-center justify-between py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200" onclick="toggleMobileDropdown('about')">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle mr-3 text-sm w-5"></i>About
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200" id="about-arrow"></i>
                        </button>
                        <div id="about-submenu" class="hidden ml-8 mt-2 space-y-1">
                            <a href="/#about" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Our Story</a>
                            <a href="/#team" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Our Team</a>
                            <a href="/#mission" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Mission & Vision</a>
                            <a href="/#certifications" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Certifications</a>
                        </div>
                    </div>

                    <a href="/#contact" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-envelope mr-3 text-sm w-5"></i>Contact
                    </a>
                </div>
                
                <!-- Mobile Actions -->
                <div class="pt-6 mt-6 border-t border-gray-200 flex space-x-4">
                    <a href="/login" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded-xl font-semibold text-center transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-user mr-2"></i>Login
                    </a>
                    <a href="/reservation" class="flex items-center justify-center w-14 h-12 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-200 relative border border-gray-200">
                        <i class="fas fa-shopping-bag"></i>
                        <span id="reservationCount" class="absolute -top-1 -right-1 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md" style="display: flex; visibility: visible;">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @include('partials.auth-toggle')

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Seedlings Available</h1>
                <p class="text-xl text-gray-600">Discover our carefully cultivated selection of tropical and subtropical fruit tree seedlings</p>
            </div>

            <div class="grid lg:grid-cols-4 gap-8">
                
                <!-- Sidebar Filters -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        <!-- Plants Selection -->
                        <div class="filter-section">
                            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wide">PLANTS SELECTION</h3>
                            <div class="space-y-1">
                                <a href="#" class="category-link block py-2 text-sm text-gray-700 active" data-category="all">
                                    All Plants
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="favorites">
                                    Favorites
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="mango">
                                    Mango Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="avocado">
                                    Avocado Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="cacao">
                                    Cacao Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="durian">
                                    Durian Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="lanzones">
                                    Lanzones Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="rambutan">
                                    Rambutan Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="guava">
                                    Guava Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="calamansi">
                                    Calamansi Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="pomelo">
                                    Pomelo Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="dalandan">
                                    Dalandan Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="langka">
                                    Langka Seedlings
                                </a>
                                <a href="#" class="category-link block py-2 text-sm text-gray-700" data-category="lemon">
                                    Lemon Seedlings
                                </a>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wide">PRICE RANGE</h3>
                            
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="all" checked>
                                    <span class="ml-3 text-sm text-gray-700">All Prices</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="0-50">
                                    <span class="ml-3 text-sm text-gray-700">₱0 - ₱50</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="50-100">
                                    <span class="ml-3 text-sm text-gray-700">₱50 - ₱100</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="100-200">
                                    <span class="ml-3 text-sm text-gray-700">₱100 - ₱200</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="200+">
                                    <span class="ml-3 text-sm text-gray-700">₱200+</span>
                                </label>
                            </div>
                        </div>

                        <!-- Availability -->
                        <div class="filter-section">
                            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wide">AVAILABILITY</h3>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="availability" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="all" checked>
                                    <span class="ml-3 text-sm text-gray-700">All</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="availability" class="w-3 h-3 text-emerald-600 border-gray-300 focus:ring-emerald-500" value="Available">
                                    <span class="ml-3 text-sm text-gray-700">Available</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="availability" class="w-3 h-3 text-gray-600 border-gray-300 focus:ring-gray-500" value="Not Available">
                                    <span class="ml-3 text-sm text-gray-700">Not Available</span>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="lg:col-span-3">
                    

                    <!-- Top Controls -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
                        <div class="mb-4 sm:mb-0">
                            <p class="text-gray-600">
                                <span id="productCount">0</span> products
                            </p>
                        </div>
                        
                        
                        <div class="flex items-center space-x-4">
                            <!-- Sort Dropdown -->
                            <div class="relative">
                                <select id="sortSelect" class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="featured">Featured</option>
                                    <option value="name-asc">Name A-Z</option>
                                    <option value="name-desc">Name Z-A</option>
                                    <option value="price-asc">Price Low to High</option>
                                    <option value="price-desc">Price High to Low</option>
                                    <option value="newest">Newest First</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>

                            <!-- View Toggle -->
                            <div class="flex bg-gray-100 rounded-lg p-1">
                                <button class="view-toggle-btn px-3 py-2 rounded-md active" data-view="grid">
                                    <i class="fas fa-th text-sm"></i>
                                </button>
                                <button class="view-toggle-btn px-3 py-2 rounded-md" data-view="list">
                                    <i class="fas fa-list text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Loading State -->
                    <div id="loadingState" class="hidden text-center py-12">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600"></div>
                        <p class="mt-2 text-gray-600">Loading plants...</p>
                    </div>

                    <!-- Plants Grid -->
                    <div id="plantsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Plants will be dynamically loaded here -->
                    </div>

                    <!-- Plants List View -->
                    <div id="plantsList" class="hidden space-y-4">
                        <!-- List view plants will be loaded here -->
                    </div>

                    <!-- Show More Button -->
                    <div id="showMoreContainer" class="mt-12 flex justify-center">
                        <button id="showMoreBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 inline-flex items-center justify-center">
                            <i class="fas fa-plus mr-2"></i>Show More Plants
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('partials.footer')

    
    <script>
        // Global search redirect to shop-plants
        function bindGlobalSearch(el){
            if (!el) return;
            el.addEventListener('keydown', function(e){
                if (e.key === 'Enter') {
                    const term = (e.target.value || '').trim();
                    if (term) {
                        // If we're already on shop-plants page, just apply filters
                        if (window.location.pathname === '/shop-plants') {
                            applyFilters();
                        } else {
                            // Redirect to shop-plants with search term
                            window.location.href = '/shop-plants?q=' + encodeURIComponent(term);
                        }
                    }
                }
            });
        }
        bindGlobalSearch(document.getElementById('globalSearch'));
        bindGlobalSearch(document.getElementById('globalSearchMobile'));

        // Function to update reservation count
        async function updateReservationCount() {
            try {
                console.log('Updating reservation count...');
                let data = { success: true, count: 0 };
                const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
                if (response.ok) data = await response.json();
                console.log('API response:', data);
                
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = data.count || 0;
                    console.log('Updated reservation count to:', data.count || 0);
                    // Always show badge even when 0
                    countElement.style.display = 'flex';
                    countElement.style.visibility = 'visible';
                } else {
                    console.log('reservationCount element not found');
                }
            } catch (error) {
                console.error('Error updating reservation count:', error);
                // Even on error, show the badge with 0
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = '0';
                    countElement.style.display = 'flex';
                    countElement.style.visibility = 'visible';
                }
            }
        }

        // Function to update cart count from localStorage (for backward compatibility)
        function updateCartCount() {
            try {
                const token = localStorage.getItem('auth_token');
                let totalQty = 0;
                if (token) {
                    const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    totalQty = items.reduce((sum, item) => sum + (item.quantity || 1), 0);
                }
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = totalQty;
                    // Always show badge, even for 0
                    countElement.style.display = 'flex';
                    countElement.style.visibility = 'visible';
                }
            } catch (error) {
                console.error('Error updating cart count:', error);
                // Even on error, show the badge with 0
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = '0';
                    countElement.style.display = 'flex';
                    countElement.style.visibility = 'visible';
                }
            }
        }

        (function() {
            try {
                // Update reservation count on page load
                updateReservationCount();
                updateCartCount();

                // Listen for storage changes to update count across tabs
                window.addEventListener('storage', function(e) {
                    if (e.key === 'reservedPlants') {
                        updateCartCount();
                    }
                    if (e.key === 'plantFavorites') {
                        try {
                            favorites = JSON.parse(localStorage.getItem('plantFavorites') || '[]');
                        } catch { favorites = []; }
                        // Re-apply active filters and re-render
                        applyFilters();
                    }
                });

            } catch (e) {
                console.error('Error in auth script:', e);
            }
        })();

        // Global variables
        let plants = [];
        let filteredPlants = [];
        let currentView = 'grid';
        let displayedPlants = 15; // Show 15 plants initially (3x5 grid)
        let plantsPerLoad = 15; // Load 15 more plants each time
        let favorites = JSON.parse(localStorage.getItem('plantFavorites') || '[]');

        // Helper function to get correct image source
        function getPlantImageSrc(imagePath) {
            if (!imagePath) {
                return 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=400&fit=crop&crop=center';
            }
            
            // Check if it's a public images path (starts with 'images/')
            if (imagePath.startsWith('images/')) {
                return `/${imagePath}`;
            }
            
            // Otherwise, assume it's a storage path
            return `/storage/${imagePath}`;
        }

        // Fetch plants from database
        async function fetchPlantsFromDatabase() {
            try {
                showLoading(true);
                console.log('Fetching plants from /api/plants/all...');
                const response = await fetch('/api/plants/all');
                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('API Response:', data);
                
                if (data.success && data.plants) {
                    console.log('Found', data.plants.length, 'plants');
                    return data.plants
                        .filter(plant => parseInt(plant.display_stock || 0) > 0) // Only show plants with display_stock > 0
                        .map(plant => {
                            const originalStock = parseInt(plant.stock ?? 0);
                            const displayStock = parseInt(plant.display_stock ?? originalStock);
                            return ({
                                id: plant.id,
                                seed_type: plant.seed_type,
                                varieties: plant.varieties,
                                price: parseFloat(plant.price),
                                stock: displayStock, // Use display_stock if available, fallback to stock
                                description: plant.description || `Premium ${plant.seed_type} seedlings for your garden.`,
                                image: plant.image,
                                status: plant.status,
                                batch_number: plant.batch_number || ''
                            });
                        });
                } else {
                    console.error('Failed to fetch plants:', data);
                    return [];
                }
            } catch (error) {
                console.error('Error fetching plants:', error);
                return [];
            } finally {
                showLoading(false);
            }
        }

        function showLoading(show) {
            const loadingState = document.getElementById('loadingState');
            if (show) {
                loadingState.classList.remove('hidden');
            } else {
                loadingState.classList.add('hidden');
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', async function() {
            console.log('DOM loaded, initializing plants...');
            // Load plants from database
            plants = await fetchPlantsFromDatabase();
            console.log('Loaded plants:', plants);
            filteredPlants = [...plants];
            console.log('Filtered plants:', filteredPlants);
            
            // Sort by favorites first
            sortByFavorites();
            
            // Restore persisted UI state (sort and view)
            const savedSort = localStorage.getItem('plants_sort');
            const savedView = localStorage.getItem('plants_view');
            if (savedSort) {
                const sortSelect = document.getElementById('sortSelect');
                if (sortSelect) {
                    sortSelect.value = savedSort;
                    sortPlants(savedSort);
                }
            }
            if (savedView === 'list' || savedView === 'grid') {
                currentView = savedView;
                document.querySelectorAll('.view-toggle-btn').forEach(b => b.classList.remove('active'));
                const btn = document.querySelector(`.view-toggle-btn[data-view="${currentView}"]`);
                if (btn) btn.classList.add('active');
            }
            
            // Check for URL parameters to set initial filter
            checkUrlParameters();
            
            renderPlants();
            updateProductCount();
            setupEventListeners();
        });

        // Check URL parameters and apply initial filters
        function checkUrlParameters() {
            const urlParams = new URLSearchParams(window.location.search);
            const filter = urlParams.get('filter');
            const q = urlParams.get('q');
            
            if (filter === 'favorites') {
                // Activate favorites filter
                activateFavoritesFilter();
            }

            // Search query from URL
            if (q) {
                const globalSearchInput = document.getElementById('globalSearch');
                const globalSearchMobileInput = document.getElementById('globalSearchMobile');
                
                if (globalSearchInput) {
                    globalSearchInput.value = q;
                }
                if (globalSearchMobileInput) {
                    globalSearchMobileInput.value = q;
                }
                // Apply filters after setting the search term
                setTimeout(() => {
                    applyFilters();
                }, 100);
            }
        }

        // Activate favorites filter
        function activateFavoritesFilter() {
            // Update active category link
            document.querySelectorAll('.category-link').forEach(link => {
                link.classList.remove('active');
                if (link.dataset.category === 'favorites') {
                    link.classList.add('active');
                }
            });
            
            // Filter to show only favorites
            filterByStatus('favorites');
        }

        function setupEventListeners() {
            // Navigation functions
            window.toggleMobileMenu = function() {
                const menu = document.getElementById('mobileMenu');
                const menuIcon = document.getElementById('menuIcon');
                
                menu.classList.toggle('hidden');
                
                if (menu.classList.contains('hidden')) {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                }
            };

            window.toggleMobileDropdown = function(menuName) {
                const submenu = document.getElementById(menuName + '-submenu');
                const arrow = document.getElementById(menuName + '-arrow');
                
                submenu.classList.toggle('hidden');
                
                if (submenu.classList.contains('hidden')) {
                    arrow.style.transform = 'rotate(0deg)';
                } else {
                    arrow.style.transform = 'rotate(180deg)';
                }
            };

            // Category links
            document.querySelectorAll('.category-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Update active state
                    document.querySelectorAll('.category-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter plants
                    const category = this.dataset.category;
                    filterByStatus(category);
                });
            });

            // Category filters
            document.querySelectorAll('.category-filter').forEach(checkbox => {
                checkbox.addEventListener('change', applyFilters);
            });

            // Price filters
            document.querySelectorAll('input[name="price"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    console.log('Price filter changed to:', this.value);
                    applyFilters();
                });
            });
            
            // Availability filters
            document.querySelectorAll('input[name="availability"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    console.log('Availability filter changed to:', this.value);
                    applyFilters();
                });
            });

            // Search - listen to global search inputs
            const globalSearchInput = document.getElementById('globalSearch');
            const globalSearchMobileInput = document.getElementById('globalSearchMobile');
            
            if (globalSearchInput) {
                globalSearchInput.addEventListener('input', function() {
                    applyFilters();
                });
            }
            
            if (globalSearchMobileInput) {
                globalSearchMobileInput.addEventListener('input', function() {
                    applyFilters();
                });
            }

            // Sort
            document.getElementById('sortSelect').addEventListener('change', function() {
                localStorage.setItem('plants_sort', this.value);
                sortPlants(this.value);
            });

            // View toggle
            document.querySelectorAll('.view-toggle-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.view-toggle-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    currentView = this.dataset.view;
                    localStorage.setItem('plants_view', currentView);
                    renderPlants();
                });
            });

            // Show More button
            document.getElementById('showMoreBtn').addEventListener('click', function() {
                displayedPlants += plantsPerLoad;
                renderPlants();
            });

            // Header scroll effect
            window.addEventListener('scroll', function() {
                const header = document.querySelector('nav');
                if (window.scrollY > 100) {
                    header.classList.add('shadow-lg');
                    header.classList.remove('shadow-sm');
                } else {
                    header.classList.add('shadow-sm');
                    header.classList.remove('shadow-lg');
                }
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dropdown => {
                    if (!dropdown.closest('.dropdown').contains(e.target)) {
                        dropdown.style.opacity = '0';
                        dropdown.style.visibility = 'hidden';
                    }
                });
            });

            // Toggle filter sections
            window.toggleFilter = function(filterId) {
                const content = document.getElementById(filterId + '-content');
                const arrow = document.getElementById(filterId + '-arrow');
                
                content.classList.toggle('hidden');
                
                if (content.classList.contains('hidden')) {
                    arrow.style.transform = 'rotate(0deg)';
                } else {
                    arrow.style.transform = 'rotate(180deg)';
                }
            };
        }

        function filterByStatus(status) {
            if (status === 'all') {
                filteredPlants = [...plants];
            } else if (status === 'favorites') {
                // Show only liked plants
                filteredPlants = plants.filter(p => isFavorite(p.id));
            } else {
                // Filter by specific plant seed type
                filteredPlants = plants.filter(plant => plant.seed_type.toLowerCase() === status);
            }
            
            // Sort by favorites first
            sortByFavorites();
            
            // Reset displayed plants count
            displayedPlants = 15;
            renderPlants();
            updateProductCount();
        }

        function applyFilters() {
            let filtered = [...plants];
            
            // Search filter - use global search input
            const globalSearchInput = document.getElementById('globalSearch') || document.getElementById('globalSearchMobile');
            const searchTerm = globalSearchInput ? globalSearchInput.value.toLowerCase().trim() : '';
            if (searchTerm) {
                filtered = filtered.filter(plant => {
                    const seedType = plant.seed_type.toLowerCase();
                    const description = plant.description.toLowerCase();
                    const batchNumber = plant.batch_number.toLowerCase();
                    
                    // Priority 1: Exact seed type match (e.g., "mango" matches "mango")
                    if (seedType === searchTerm) return true;
                    
                    // Priority 2: Seed type contains search term (e.g., "mango" in "mango seedlings")
                    if (seedType.includes(searchTerm)) return true;
                    
                    // Priority 3: Description contains search term
                    if (description.includes(searchTerm)) return true;
                    
                    // Priority 4: Batch number contains search term
                    if (batchNumber.includes(searchTerm)) return true;
                    
                    return false;
                });
            }
            
            // Favorites category (from sidebar)
            const activeCategory = document.querySelector('.category-link.active')?.dataset.category;
            if (activeCategory === 'favorites') {
                filtered = filtered.filter(p => isFavorite(p.id));
            }

            // Seed type filters (if any category filters exist)
            const selectedCategories = Array.from(document.querySelectorAll('.category-filter:checked'))
                .map(checkbox => checkbox.value);
            
            if (selectedCategories.length > 0) {
                filtered = filtered.filter(plant => 
                    selectedCategories.includes(plant.seed_type.toLowerCase())
                );
            }
            
            // Price filter
            const selectedPrice = document.querySelector('input[name="price"]:checked');
            if (selectedPrice && selectedPrice.value !== 'all') {
                const priceRange = selectedPrice.value;
                console.log('Applying price filter:', priceRange);
                filtered = filtered.filter(plant => {
                    const price = plant.price;
                    let matches = false;
                    switch(priceRange) {
                        case '0-50': 
                            matches = price >= 0 && price <= 50;
                            break;
                        case '50-100': 
                            matches = price > 50 && price <= 100;
                            break;
                        case '100-200': 
                            matches = price > 100 && price <= 200;
                            break;
                        case '200+': 
                            matches = price > 200;
                            break;
                        default: 
                            matches = true;
                    }
                    console.log(`Plant ${plant.seed_type} (₱${price}) matches ${priceRange}:`, matches);
                    return matches;
                });
            }
            
            // Availability filter
            const selectedAvailability = document.querySelector('input[name="availability"]:checked');
            if (selectedAvailability && selectedAvailability.value !== 'all') {
                const availabilityValue = selectedAvailability.value;
                console.log('Applying availability filter:', availabilityValue);
                filtered = filtered.filter(plant => {
                    const matches = plant.status === availabilityValue;
                    console.log(`Plant ${plant.seed_type} status "${plant.status}" matches "${availabilityValue}":`, matches);
                    return matches;
                });
            }

            filteredPlants = filtered;
            
            // Sort by favorites first
            sortByFavorites();
            
            // Reset displayed plants count
            displayedPlants = 15;
            renderPlants();
            updateProductCount();
        }

        function sortPlants(sortBy) {
            switch(sortBy) {
                case 'name-asc':
                    filteredPlants.sort((a, b) => {
                        const aFav = isFavorite(a.id);
                        const bFav = isFavorite(b.id);
                        if (aFav && !bFav) return -1;
                        if (!aFav && bFav) return 1;
                        return a.seed_type.localeCompare(b.seed_type);
                    });
                    break;
                case 'name-desc':
                    filteredPlants.sort((a, b) => {
                        const aFav = isFavorite(a.id);
                        const bFav = isFavorite(b.id);
                        if (aFav && !bFav) return -1;
                        if (!aFav && bFav) return 1;
                        return b.seed_type.localeCompare(a.seed_type);
                    });
                    break;
                case 'price-asc':
                    filteredPlants.sort((a, b) => {
                        const aFav = isFavorite(a.id);
                        const bFav = isFavorite(b.id);
                        if (aFav && !bFav) return -1;
                        if (!aFav && bFav) return 1;
                        return a.price - b.price;
                    });
                    break;
                case 'price-desc':
                    filteredPlants.sort((a, b) => {
                        const aFav = isFavorite(a.id);
                        const bFav = isFavorite(b.id);
                        if (aFav && !bFav) return -1;
                        if (!aFav && bFav) return 1;
                        return b.price - a.price;
                    });
                    break;
                case 'newest':
                    filteredPlants.sort((a, b) => {
                        const aFav = isFavorite(a.id);
                        const bFav = isFavorite(b.id);
                        if (aFav && !bFav) return -1;
                        if (!aFav && bFav) return 1;
                        return b.id - a.id;
                    });
                    break;
                default:
                    // Featured - sort by favorites first, then keep original order
                    sortByFavorites();
                    break;
            }
            
            renderPlants();
        }

        function getStatusBadgeClass(status) {
            switch(status) {
                case 'Available': return 'status-available';
                case 'Reserved': return 'status-reserved';
                case 'Not Available': return 'status-not-available';
                default: return 'status-available';
            }
        }

        function toggleFavorite(plantId) {
            const index = favorites.indexOf(plantId);
            if (index > -1) {
                favorites.splice(index, 1);
            } else {
                favorites.push(plantId);
            }
            
            // Save to localStorage
            localStorage.setItem('plantFavorites', JSON.stringify(favorites));
            
            // Re-sort and re-render
            sortByFavorites();
            renderPlants();
        }

        function isFavorite(plantId) {
            return favorites.includes(plantId);
        }

        function sortByFavorites() {
            filteredPlants.sort((a, b) => {
                const aFav = isFavorite(a.id);
                const bFav = isFavorite(b.id);
                
                if (aFav && !bFav) return -1;
                if (!aFav && bFav) return 1;
                return 0;
            });
        }

        function getPlantIcon(category) {
            const icons = {
                'mango': 'fas fa-seedling text-orange-500',
                'avocado': 'fas fa-seedling text-emerald-600',
                'cacao': 'fas fa-coffee text-amber-600',
                'durian': 'fas fa-apple-alt text-green-600',
                'lanzones': 'fas fa-circle text-yellow-500',
                'rambutan': 'fas fa-cherry text-red-500',
                'guava': 'fas fa-circle text-pink-500',
                'calamansi': 'fas fa-lemon text-lime-500',
                'pomelo': 'fas fa-circle text-orange-400',
                'dalandan': 'fas fa-circle text-orange-500',
                'langka': 'fas fa-seedling text-green-500',
                'lemon': 'fas fa-lemon text-yellow-500'
            };
            return icons[category] || 'fas fa-seedling text-emerald-600';
        }

        function getPlantGradient(category) {
            const gradients = {
                'mango': 'from-orange-100 to-orange-200',
                'avocado': 'from-emerald-100 to-emerald-200',
                'cacao': 'from-amber-100 to-amber-200',
                'durian': 'from-green-100 to-green-200',
                'lanzones': 'from-yellow-100 to-yellow-200',
                'rambutan': 'from-red-100 to-red-200',
                'guava': 'from-pink-100 to-pink-200',
                'calamansi': 'from-lime-100 to-lime-200',
                'pomelo': 'from-yellow-100 to-orange-200',
                'dalandan': 'from-orange-100 to-orange-300',
                'langka': 'from-green-100 to-yellow-200',
                'lemon': 'from-yellow-100 to-yellow-200'
            };
            return gradients[category] || 'from-emerald-100 to-emerald-200';
        }

        function renderPlants() {
            const gridContainer = document.getElementById('plantsGrid');
            const listContainer = document.getElementById('plantsList');
            
            if (currentView === 'grid') {
                gridContainer.classList.remove('hidden');
                listContainer.classList.add('hidden');
                renderGridView();
            } else {
                gridContainer.classList.add('hidden');
                listContainer.classList.remove('hidden');
                renderListView();
            }
            
            updateShowMoreButton();
        }

        function updateShowMoreButton() {
            const showMoreContainer = document.getElementById('showMoreContainer');
            const showMoreBtn = document.getElementById('showMoreBtn');
            
            if (displayedPlants >= filteredPlants.length) {
                showMoreContainer.classList.add('hidden');
            } else {
                showMoreContainer.classList.remove('hidden');
                const remainingPlants = filteredPlants.length - displayedPlants;
                showMoreBtn.innerHTML = `<i class="fas fa-plus mr-2"></i>Show More Plants (${remainingPlants} remaining)`;
            }
        }

        function renderGridView() {
            const container = document.getElementById('plantsGrid');
            const plantsToShow = filteredPlants.slice(0, displayedPlants);
            
            container.innerHTML = plantsToShow.map(plant => `
                <div class="plant-card group cursor-pointer relative" onclick="handlePlantClick(${plant.id})">
                    <!-- Heart Icon -->
                    <div class="absolute top-4 right-4 z-10">
                        <button class="heart-icon w-10 h-10 bg-white/95 rounded-full flex items-center justify-center ${isFavorite(plant.id) ? 'text-red-500' : 'text-gray-500'} hover:text-red-500 shadow-lg transition-all duration-200" onclick="event.stopPropagation(); toggleFavorite(${plant.id})">
                            <i class="${isFavorite(plant.id) ? 'fas' : 'far'} fa-heart text-base"></i>
                        </button>
                    </div>
                    
                    <!-- Plant Image -->
                    <div class="relative mb-4 bg-gray-50 rounded-xl overflow-hidden aspect-square">
                        <img src="${getPlantImageSrc(plant.image)}" 
                             alt="${plant.seed_type}" 
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                             onerror="this.src='https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=400&fit=crop&crop=center'">
                        
                        <!-- Status Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${getStatusBadgeClass(plant.status)} ${plant.status === 'Available' ? 'bg-emerald-100 text-emerald-800' : plant.status === 'Reserved' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800'}">${plant.status}</span>
                        </div>
                        ${plant.batch_number ? `
                        <div class="absolute bottom-3 left-3">
                            <span class="-ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium text-gray-800">${plant.batch_number}</span>
                        </div>` : ''}
                        <div class="absolute bottom-3 right-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 shadow-md text-emerald-700">
                                <i class="fas fa-seedling mr-1 text-emerald-600"></i>${((plant.display_stock ?? plant.stock ?? 0)).toLocaleString()}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Plant Info -->
                    <div class="space-y-2">
                        <h3 class="text-lg font-medium text-gray-900 group-hover:text-emerald-600 transition-colors duration-200">${plant.seed_type} Plant</h3>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 font-semibold text-sm">from <span class="pl-1 text-lg">₱${plant.price.toFixed(2)}</span></span>
                            <span class="text-md text-gray-700 font-medium">${plant.varieties}</span>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function renderListView() {
            const container = document.getElementById('plantsList');
            const plantsToShow = filteredPlants.slice(0, displayedPlants);
            
            container.innerHTML = plantsToShow.map(plant => `
                <div class="plant-card group cursor-pointer border-b border-gray-200 pb-6" onclick="handlePlantClick(${plant.id})">
                    <div class="flex items-center space-x-6">
                        <!-- Plant Image -->
                        <div class="w-32 h-32 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 relative">
                            <img src="${getPlantImageSrc(plant.image)}" 
                                 alt="${plant.seed_type}" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                 onerror="this.src='https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=200&h=200&fit=crop&crop=center'">
                            <!-- Status Badge - centered over image -->
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium shadow-sm ${plant.status === 'Available' ? 'bg-emerald-100 text-emerald-800' : plant.status === 'Reserved' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800'}">${plant.status}</span>
                            </div>
                            <div class="absolute bottom-2 right-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/90 shadow-md text-emerald-700">
                                    <i class="fas fa-seedling mr-1 text-emerald-600"></i>${((plant.display_stock ?? plant.stock ?? 0)).toLocaleString()}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Plant Info -->
                        <div class="flex-1">
                            <!-- Title row with price on right -->
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-medium text-gray-900 group-hover:text-emerald-600 transition-colors duration-200">${plant.seed_type} Plant</h3>
                                <span class="text-gray-700 font-semibold text-sm">from <span class="pl-1 text-lg">₱${plant.price.toFixed(2)}</span></span>
                            </div>
                            <!-- Variety below plant name with spacing -->
                            <div class="mt-1 mb-2">
                                <span class="text-md text-gray-700 font-medium">${plant.varieties.replace(/\s*\(Philippines\)/gi, '')}</span>
                            </div>
                            ${plant.batch_number ? `<div class="text-xs text-gray-500">Batch: ${plant.batch_number}</div>` : ''}
                            <p class="text-sm text-gray-600">${plant.description || `Premium ${plant.seed_type} seedlings for your garden.`}</p>
                        </div>

                        <div class="text-right">
                            <button class="-mt-10 heart-icon w-10 h-10 bg-white/95 rounded-full flex items-center justify-center ${isFavorite(plant.id) ? 'text-red-500' : 'text-gray-500'} hover:text-red-500 shadow-lg transition-all duration-200" onclick="event.stopPropagation(); toggleFavorite(${plant.id})">
                                <i class="${isFavorite(plant.id) ? 'fas' : 'far'} fa-heart text-base"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function updateProductCount() {
            document.getElementById('productCount').textContent = filteredPlants.length;
        }

        // Initialize default price filter
        document.querySelector('input[name="price"][value="all"]').checked = true;

        // Handle plant card clicks
        window.handlePlantClick = function(plantId) {
            // Redirect to plant details page
            window.location.href = `/plants-cart?id=${plantId}`;
        };

        async function checkAuthenticationAndRedirect(plantId) {
            try {
                // Fast path: rely on client token used across the site
                const token = localStorage.getItem('auth_token');
                if (token) {
                    window.location.href = `/reservation-cart?plant=${plantId}`;
                    return;
                }
                // Check authentication status by calling a simple endpoint
                const response = await fetch('/check-auth', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin' // Include session cookies
                });

                const data = await response.json();
                
                if (data.authenticated) {
                    // User is authenticated, go to reservation cart (optionally pass plant id)
                    window.location.href = `/reservation-cart?plant=${plantId}`;
                } else {
                    // User is not authenticated, redirect to login
                    window.location.href = '/login';
                }
            } catch (error) {
                // If there's an error, redirect to login
                console.error('Authentication check failed:', error);
                window.location.href = '/login';
            }
        }

        function addToReservation(plantId) {
            const list = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            // If exists, increment quantity
            const existing = list.find(p => String(p.id) === String(plantId));
            if (existing) {
                existing.quantity = (existing.quantity || 1) + 1;
                // Update batch_number if it's missing but available in plant data
                const plant = plants.find(p => String(p.id) === String(plantId));
                if (plant && plant.batch_number && !existing.batch_number) {
                    existing.batch_number = plant.batch_number;
                }
                localStorage.setItem('reservedPlants', JSON.stringify(list));
                
                // Update stock display if on cart page
                if (typeof updateStockDisplay === 'function' && typeof getAvailableStock === 'function') {
                    const availableStock = getAvailableStock(plantId);
                    if (availableStock !== null) {
                        updateStockDisplay(plantId, availableStock);
                    }
                }
                return;
            }
            const plant = plants.find(p => String(p.id) === String(plantId));
            const entry = plant ? {
                id: plant.id,
                seed_type: plant.seed_type,
                varieties: plant.varieties,
                price: plant.price,
                image: plant.image,
                status: plant.status,
                stock: plant.stock, // Include stock information
                batch_number: plant.batch_number || '', // Include batch number
                quantity: 1
            } : { id: plantId };
            list.push(entry);
            localStorage.setItem('reservedPlants', JSON.stringify(list));
            
            // Update stock display if on cart page
            if (typeof updateStockDisplay === 'function' && typeof getAvailableStock === 'function') {
                const availableStock = getAvailableStock(plantId);
                if (availableStock !== null) {
                    updateStockDisplay(plantId, availableStock);
                }
            }
        }
    </script>
</body>
</html>
