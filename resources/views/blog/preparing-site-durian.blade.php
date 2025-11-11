<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Preparing Your Site for Durian - Efres Seedlings</title>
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
            console.log('Preparing site durian blog page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            
            // Check if elements exist
            const accountMenu = document.getElementById('accountMenuContainer');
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
        .reservation-card {
            transition: all 0.3s ease;
        }
        .reservation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .quantity-btn {
            transition: all 0.2s ease;
        }
        .quantity-btn:hover {
            background-color: #065f46;
            transform: scale(1.05);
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
                    <div id="accountMenuContainer" class="dropdown hidden">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2 rounded-full hover:bg-gray-50">
                            <i class="fas fa-user text-xl"></i>
                            <span class="text-medium font-medium tracking-normal">ACCOUNT</span>
                            <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                        </button>
                        <div class="dropdown-menu mt-2 bg-white/95 backdrop-blur border border-gray-200 rounded-xl shadow-xl w-64 p-2">
                            <div class="px-3 py-2 text-center">
                                <p class="text-xs font-semibold text-gray-500 tracking-wide">MY ACCOUNT</p>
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
                        <a href="/shop-plants" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        @include('partials.search-layout')
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @include('partials.auth-toggle')

    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/blogs" class="text-gray-500 hover:text-emerald-600">Blogs</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900">Preparing Your Site for Durian</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-8">
        <!-- Article Header -->
        <header class="mb-12">
            <div class="text-emerald-700 font-semibold text-sm mb-4">Durian · Site Preparation</div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-display">Preparing Your Site for Durian</h1>
            <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>6 min read</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-calendar mr-2"></i>
                    <span>Published on March 8, 2024</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>By Efres Santos</span>
                </div>
            </div>
            <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden mb-8">
                <img src="/images/preparing-site-durian.jpg" alt="Durian orchard preparation" class="w-full h-full object-cover">
            </div>
        </header>

        <!-- Article Body -->
        <article class="prose prose-lg max-w-none">
            <div class="text-xl text-gray-600 leading-relaxed mb-8">
                Drainage, windbreaks, and spacing tips to set your orchard up for success. Learn how to prepare the perfect site for durian cultivation.
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Why Site Preparation Matters for Durian</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Durian trees are among the most demanding fruit trees when it comes to site conditions. Proper site preparation is crucial because durian trees can live for 100+ years and grow to massive sizes. Getting the foundation right from the start will determine your orchard's success for decades to come.
            </p>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Key Factors for Durian Success</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Environmental Requirements</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Temperature:</strong> 24-30°C (75-86°F)</li>
                            <li>• <strong>Humidity:</strong> 75-85% relative humidity</li>
                            <li>• <strong>Rainfall:</strong> 1,500-3,000mm annually</li>
                            <li>• <strong>Altitude:</strong> 0-800 meters above sea level</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Soil Requirements</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>pH:</strong> 5.5-6.5 (slightly acidic)</li>
                            <li>• <strong>Drainage:</strong> Excellent drainage essential</li>
                            <li>• <strong>Depth:</strong> Minimum 1.5 meters</li>
                            <li>• <strong>Texture:</strong> Loamy, well-aerated</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Drainage: The Foundation of Success</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Durian trees are extremely sensitive to waterlogged conditions. Poor drainage is the number one cause of durian tree failure. The roots need oxygen, and standing water will quickly kill the tree.
            </p>

            <div class="space-y-6 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Assessing Your Site's Drainage</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Simple Drainage Test</h4>
                            <ol class="space-y-2 text-gray-700">
                                <li>1. Dig a hole 60cm deep and 30cm wide</li>
                                <li>2. Fill with water and let it drain completely</li>
                                <li>3. Fill again and measure drainage time</li>
                                <li>4. Good drainage: 2-4 hours</li>
                                <li>5. Poor drainage: 8+ hours</li>
                            </ol>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Warning Signs</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Standing water after rain</li>
                                <li>• Waterlogged soil</li>
                                <li>• Clay soil with poor structure</li>
                                <li>• Low-lying areas</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Improving Drainage</h3>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Raised Beds</h4>
                            <p class="text-gray-700 text-sm">Create raised planting mounds 30-50cm high to improve drainage and aeration.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Drainage Ditches</h4>
                            <p class="text-gray-700 text-sm">Install drainage channels to direct water away from planting areas.</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Soil Amendment</h4>
                            <p class="text-gray-700 text-sm">Add sand, compost, and organic matter to improve soil structure.</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Wind Protection: Essential for Young Trees</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Durian trees have shallow root systems and large, heavy fruit. Strong winds can easily topple mature trees and damage young seedlings. Proper wind protection is essential for orchard success.
            </p>

            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Windbreak Options</h3>
                    <div class="space-y-4">
                        <div class="border-l-4 border-green-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Living Windbreaks</h4>
                            <p class="text-gray-700 text-sm">Plant fast-growing trees like Gliricidia, Leucaena, or bamboo around your orchard perimeter.</p>
                        </div>
                        <div class="border-l-4 border-blue-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Artificial Barriers</h4>
                            <p class="text-gray-700 text-sm">Use shade cloth, bamboo screens, or temporary fencing for immediate protection.</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <h4 class="font-semibold text-gray-900">Natural Features</h4>
                            <p class="text-gray-700 text-sm">Utilize existing hills, buildings, or mature trees as wind barriers.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Windbreak Design</h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check text-amber-600 mt-1 mr-3"></i>
                            <span><strong>Height:</strong> 2-3 times the height of durian trees</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-amber-600 mt-1 mr-3"></i>
                            <span><strong>Distance:</strong> 3-5 times the windbreak height from durian trees</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-amber-600 mt-1 mr-3"></i>
                            <span><strong>Density:</strong> 50-60% porosity for optimal protection</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-amber-600 mt-1 mr-3"></i>
                            <span><strong>Direction:</strong> Perpendicular to prevailing winds</span>
                        </li>
                    </ul>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Optimal Spacing for Maximum Production</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Durian trees can grow to 40-50 meters tall with a canopy spread of 15-20 meters. Proper spacing is crucial for light penetration, air circulation, and long-term orchard management.
            </p>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Recommended Spacing Guidelines</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-seedling text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Intensive Planting</h4>
                        <p class="text-2xl font-bold text-emerald-600 mb-2">8m x 8m</p>
                        <p class="text-sm text-gray-600">156 trees/hectare</p>
                        <p class="text-xs text-gray-500 mt-2">For high-density production with regular pruning</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-tree text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Standard Planting</h4>
                        <p class="text-2xl font-bold text-blue-600 mb-2">10m x 10m</p>
                        <p class="text-sm text-gray-600">100 trees/hectare</p>
                        <p class="text-xs text-gray-500 mt-2">Most common spacing for commercial orchards</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-mountain text-xl"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Extensive Planting</h4>
                        <p class="text-2xl font-bold text-purple-600 mb-2">12m x 12m</p>
                        <p class="text-sm text-gray-600">69 trees/hectare</p>
                        <p class="text-xs text-gray-500 mt-2">For large-scale plantations with minimal management</p>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Soil Preparation and Improvement</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Durian trees require deep, well-draining soil rich in organic matter. Proper soil preparation before planting will ensure healthy root development and vigorous growth.
            </p>

            <div class="space-y-6 mb-8">
                <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Soil Preparation Steps</h3>
                    <ol class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">1</span>
                            <span><strong>Soil Testing:</strong> Test pH, nutrient levels, and organic matter content</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">2</span>
                            <span><strong>Deep Plowing:</strong> Plow to 60-80cm depth to break up hardpan</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">3</span>
                            <span><strong>Organic Matter:</strong> Add 20-30 tons of compost per hectare</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">4</span>
                            <span><strong>pH Adjustment:</strong> Lime if pH is below 5.5, sulfur if above 6.5</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-green-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">5</span>
                            <span><strong>Planting Holes:</strong> Dig 1m x 1m x 1m holes 2-3 months before planting</span>
                        </li>
                    </ol>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Planting Hole Preparation</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Size:</strong> 1m x 1m x 1m minimum</li>
                            <li>• <strong>Backfill:</strong> Mix native soil with compost (70:30)</li>
                            <li>• <strong>Drainage:</strong> Add gravel at bottom if needed</li>
                            <li>• <strong>Fertilizer:</strong> Add slow-release fertilizer to backfill</li>
                            <li>• <strong>Settling:</strong> Allow 2-3 months for soil to settle</li>
                        </ul>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Soil Amendment Options</h3>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Compost:</strong> 20-30 tons/hectare</li>
                            <li>• <strong>Well-rotted manure:</strong> 10-15 tons/hectare</li>
                            <li>• <strong>Rice hulls:</strong> For drainage improvement</li>
                            <li>• <strong>Coconut coir:</strong> For water retention</li>
                            <li>• <strong>Sand:</strong> For heavy clay soils</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Site Layout and Planning</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Proper site layout ensures efficient orchard management, easy access for maintenance, and optimal growing conditions for your durian trees.
            </p>

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Essential Infrastructure</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Access Roads</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Main roads:</strong> 4-5 meters wide for trucks</li>
                            <li>• <strong>Secondary roads:</strong> 2-3 meters wide for tractors</li>
                            <li>• <strong>Spacing:</strong> Every 100-150 meters</li>
                            <li>• <strong>Drainage:</strong> Crown roads for water runoff</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Irrigation System</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Water source:</strong> Reliable year-round supply</li>
                            <li>• <strong>Storage:</strong> 50,000+ liters per hectare</li>
                            <li>• <strong>Distribution:</strong> Drip or micro-sprinkler systems</li>
                            <li>• <strong>Pressure:</strong> 2-3 bars for efficient operation</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Timeline for Site Preparation</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Proper site preparation takes time. Starting early ensures your durian trees have the best possible foundation for growth and production.
            </p>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Preparation Timeline</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-900">6-12 Months Before Planting</h4>
                            <p class="text-sm text-gray-600">Site assessment, soil testing, and planning</p>
                        </div>
                        <span class="bg-amber-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Phase 1</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-900">3-6 Months Before Planting</h4>
                            <p class="text-sm text-gray-600">Land clearing, drainage, and infrastructure</p>
                        </div>
                        <span class="bg-amber-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Phase 2</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-900">2-3 Months Before Planting</h4>
                            <p class="text-sm text-gray-600">Soil preparation and planting hole preparation</p>
                        </div>
                        <span class="bg-amber-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Phase 3</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-white rounded-lg">
                        <div>
                            <h4 class="font-semibold text-gray-900">1 Month Before Planting</h4>
                            <p class="text-sm text-gray-600">Final preparations and seedling selection</p>
                        </div>
                        <span class="bg-amber-600 text-white px-3 py-1 rounded-full text-sm font-semibold">Phase 4</span>
                    </div>
                </div>
            </div>

        </article>

        <!-- Related Articles -->
        <section class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Articles</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <article class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-44 bg-gray-100">
                        <img src="/images/establishing-young-cacao.jpg" alt="Cacao" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Cacao</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Establishing Young Cacao</h3>
                        <p class="text-gray-600 text-sm mt-2">Learn the essentials for successful cacao establishment and care.</p>
                        <a href="/blog/establishing-young-cacao" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                    </div>
                </article>
                <article class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-44 bg-gray-100">
                        <img src="/images/choosing-avocado-tree.jpg" alt="Avocado" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Avocado</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Choosing Your First Avocado Tree</h3>
                        <p class="text-gray-600 text-sm mt-2">Grafted vs seedling selection and after-care tips.</p>
                        <a href="/blog/choosing-avocado-tree" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                    </div>
                </article>
                <article class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-44 bg-gray-100">
                        <img src="/images/soil-basics-ph-organic-matter.jpg" alt="Soil" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Soil</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Soil Basics: pH and Organic Matter</h3>
                        <p class="text-gray-600 text-sm mt-2">Understand how pH and organic content impact growth.</p>
                        <a href="/blog/soil-basics-ph-organic-matter" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                    </div>
                </article>
            </div>
        </section>
    </main>

   
      <!-- Footer -->
      @include('partials.footer')
      
    <script>
                // Global search redirect to shop-plants
                (function(){
                     var gs = document.getElementById('globalSearch');
                     if (gs) gs.addEventListener('keydown', function(e){
                         if (e.key === 'Enter'){
                         var term = (gs.value||'').trim();
                    if (term) window.location.href = '/shop-plants?q=' + encodeURIComponent(term);
                    }
                });
             })();

        // Function to update reservation count 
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
                });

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

            } catch (e) {}
        })();

        // Function to update reservation count
        async function updateReservationCount() {
            try {
                let data = { success: true, count: 0 };
                const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
                if (response.ok) data = await response.json();
                
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = data.count || 0;
                    // Always show the badge, even when count is 0
                    countElement.style.display = 'flex';
                    countElement.style.visibility = 'visible';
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
    </script>
</body>
</html>
