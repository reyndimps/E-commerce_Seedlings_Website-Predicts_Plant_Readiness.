<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Soil Basics: pH and Organic Matter - Efres Seedlings</title>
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
            console.log('Soil basics blog page loaded');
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
                <span class="text-gray-900">Soil Basics: pH and Organic Matter</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-8">
        <!-- Article Header -->
        <header class="mb-12">
            <div class="text-emerald-700 font-semibold text-sm mb-4">Soil · Fundamentals</div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-display">Soil Basics: pH and Organic Matter</h1>
            <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>7 min read</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-calendar mr-2"></i>
                    <span>Published on March 5, 2024</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>By Efres Santos</span>
                </div>
            </div>
            <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden mb-8">
                <img src="/images/soil-basics-ph-organic-matter.jpg" alt="Soil analysis and organic matter" class="w-full h-full object-cover">
            </div>
        </header>

        <!-- Article Body -->
        <article class="prose prose-lg max-w-none">
            <div class="text-xl text-gray-600 leading-relaxed mb-8">
                Understand how pH and organic content impact nutrient uptake and growth. Learn the fundamentals of soil health for successful tropical fruit tree cultivation.
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Understanding Soil pH: The Foundation of Plant Health</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Soil pH is a measure of acidity or alkalinity on a scale from 0 to 14, with 7 being neutral. This seemingly simple number has profound effects on plant health, nutrient availability, and soil biology. For tropical fruit trees, getting the pH right is often the difference between thriving and struggling.
            </p>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">pH Scale and Plant Preferences</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Acidic Soils (pH 4.0-6.5)</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Mango:</strong> 5.5-7.5 (tolerant)</li>
                            <li>• <strong>Durian:</strong> 5.5-6.5 (preferred)</li>
                            <li>• <strong>Cacao:</strong> 6.0-6.5 (optimal)</li>
                            <li>• <strong>Avocado:</strong> 6.0-6.5 (preferred)</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Neutral to Alkaline (pH 6.5-8.0)</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Most tropical fruits:</strong> Can tolerate</li>
                            <li>• <strong>Nutrient availability:</strong> May be limited</li>
                            <li>• <strong>Iron deficiency:</strong> Common problem</li>
                            <li>• <strong>Soil amendments:</strong> Often needed</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">How pH Affects Nutrient Availability</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Different nutrients become available or unavailable at different pH levels. Understanding this relationship helps you diagnose plant problems and choose the right amendments.
            </p>

            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Nutrient Availability by pH</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Acidic Soils (pH 4.0-6.0)</h4>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Iron, Manganese, Zinc</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Phosphorus (limited)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Calcium, Magnesium</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Neutral Soils (pH 6.0-7.0)</h4>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Most nutrients available</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Phosphorus, Potassium</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Calcium, Magnesium</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Alkaline Soils (pH 7.0-8.5)</h4>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Calcium, Magnesium</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Phosphorus (limited)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-700">Iron, Manganese, Zinc</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Testing and Adjusting Soil pH</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Regular soil testing is essential for maintaining optimal growing conditions. Here's how to test and adjust your soil pH effectively.
            </p>

            <div class="space-y-6 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Soil Testing Methods</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Professional Testing</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Accuracy:</strong> Most reliable method</li>
                                <li>• <strong>Cost:</strong> ₱500-1,000 per sample</li>
                                <li>• <strong>Information:</strong> pH, nutrients, organic matter</li>
                                <li>• <strong>Frequency:</strong> Every 2-3 years</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Home Testing Kits</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Accuracy:</strong> Good for general guidance</li>
                                <li>• <strong>Cost:</strong> ₱200-500 per kit</li>
                                <li>• <strong>Information:</strong> Basic pH and nutrients</li>
                                <li>• <strong>Frequency:</strong> Every 6 months</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">pH Adjustment Methods</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Raising pH (Making Less Acidic)</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Agricultural lime:</strong> 2-5 tons/hectare</li>
                                <li>• <strong>Dolomite lime:</strong> Adds magnesium too</li>
                                <li>• <strong>Wood ash:</strong> 1-2 kg per square meter</li>
                                <li>• <strong>Timing:</strong> Apply 2-3 months before planting</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Lowering pH (Making More Acidic)</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Elemental sulfur:</strong> 1-2 kg per square meter</li>
                                <li>• <strong>Aluminum sulfate:</strong> Quick acting</li>
                                <li>• <strong>Organic matter:</strong> Compost, peat moss</li>
                                <li>• <strong>Timing:</strong> Apply 3-6 months before planting</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Organic Matter: The Life of the Soil</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Organic matter is the decomposed remains of plants and animals. It's the foundation of healthy soil, providing nutrients, improving structure, and supporting beneficial soil organisms. For tropical fruit trees, adequate organic matter is crucial for long-term success.
            </p>

            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Benefits of Organic Matter</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Physical Benefits</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Water retention:</strong> Holds 20x its weight in water</li>
                            <li>• <strong>Drainage:</strong> Improves soil structure</li>
                            <li>• <strong>Aeration:</strong> Creates pore spaces for roots</li>
                            <li>• <strong>Erosion control:</strong> Binds soil particles</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Chemical Benefits</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Nutrient storage:</strong> Cation exchange capacity</li>
                            <li>• <strong>pH buffering:</strong> Resists pH changes</li>
                            <li>• <strong>Nutrient release:</strong> Slow, steady supply</li>
                            <li>• <strong>Micronutrients:</strong> Source of trace elements</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Building Organic Matter in Your Soil</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Increasing organic matter is a long-term process that requires consistent effort. Here are the most effective methods for building soil organic matter in tropical conditions.
            </p>

            <div class="space-y-6 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Organic Matter Sources</h3>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Compost</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Application:</strong> 5-10 cm layer annually</li>
                                <li>• <strong>Benefits:</strong> Balanced nutrients</li>
                                <li>• <strong>Cost:</strong> Can make your own</li>
                                <li>• <strong>Timing:</strong> Any time of year</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Well-Rotted Manure</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Application:</strong> 2-5 cm layer annually</li>
                                <li>• <strong>Benefits:</strong> High nitrogen content</li>
                                <li>• <strong>Cost:</strong> ₱50-100 per bag</li>
                                <li>• <strong>Timing:</strong> Before planting season</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Cover Crops</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Application:</strong> Plant and till in</li>
                                <li>• <strong>Benefits:</strong> Nitrogen fixation</li>
                                <li>• <strong>Cost:</strong> Seed cost only</li>
                                <li>• <strong>Timing:</strong> Between crop cycles</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-50 border border-purple-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Organic Matter Targets</h3>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-exclamation-triangle text-xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Low (0-2%)</h4>
                            <p class="text-sm text-gray-600">Poor soil health, needs immediate improvement</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-minus text-xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">Moderate (2-5%)</h4>
                            <p class="text-sm text-gray-600">Adequate but can be improved</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-check text-xl"></i>
                            </div>
                            <h4 class="font-semibold text-gray-900 mb-2">High (5%+)</h4>
                            <p class="text-sm text-gray-600">Excellent soil health, maintain levels</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Practical Application for Tropical Fruit Trees</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Now that you understand the basics, here's how to apply this knowledge to your tropical fruit tree orchard for optimal results.
            </p>

            <div class="space-y-6 mb-8">
                <div class="border-l-4 border-emerald-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pre-Planting Soil Preparation</h3>
                    <p class="text-gray-700 mb-3">Prepare your soil 3-6 months before planting to allow amendments to integrate properly.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• Test soil pH and organic matter content</li>
                        <li>• Apply lime or sulfur based on test results</li>
                        <li>• Add 10-20 cm of compost or well-rotted manure</li>
                        <li>• Till to 60-80 cm depth to mix amendments</li>
                        <li>• Allow soil to settle for 2-3 months</li>
                    </ul>
                </div>

                <div class="border-l-4 border-blue-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Ongoing Soil Maintenance</h3>
                    <p class="text-gray-700 mb-3">Maintain soil health throughout the life of your trees with regular organic matter additions.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• Apply 5-10 cm of compost annually around tree base</li>
                        <li>• Use mulch to conserve moisture and add organic matter</li>
                        <li>• Test soil every 2-3 years to monitor changes</li>
                        <li>• Adjust pH as needed based on test results</li>
                        <li>• Consider cover crops between tree rows</li>
                    </ul>
                </div>

                <div class="border-l-4 border-purple-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Troubleshooting Common Problems</h3>
                    <p class="text-gray-700 mb-3">Recognize and address soil-related issues before they affect tree health.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• <strong>Yellow leaves:</strong> Check pH and iron availability</li>
                        <li>• <strong>Poor drainage:</strong> Add organic matter and sand</li>
                        <li>• <strong>Slow growth:</strong> Test for nutrient deficiencies</li>
                        <li>• <strong>Root rot:</strong> Improve drainage and reduce watering</li>
                        <li>• <strong>Nutrient burn:</strong> Reduce fertilizer, increase organic matter</li>
                    </ul>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Soil Health Monitoring</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Regular monitoring helps you catch problems early and maintain optimal growing conditions. Here's a simple monitoring schedule you can follow.
            </p>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Monitoring Schedule</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Monthly Checks</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Visual inspection of plant health</li>
                            <li>• Soil moisture levels</li>
                            <li>• Mulch condition and coverage</li>
                            <li>• Drainage after heavy rains</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Annual Checks</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• Professional soil test</li>
                            <li>• Organic matter content</li>
                            <li>• pH levels</li>
                            <li>• Nutrient availability</li>
                        </ul>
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
                        <img src="/images/preparing-site-durian.jpg" alt="Durian" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Durian</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Preparing Your Site for Durian</h3>
                        <p class="text-gray-600 text-sm mt-2">Drainage, windbreaks, and spacing tips for durian success.</p>
                        <a href="/blog/preparing-site-durian" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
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
