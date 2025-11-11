<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Establishing Young Cacao: Shade, Water, and Care - Efres Seedlings</title>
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
            console.log('Establishing young cacao blog page loaded');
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
                <span class="text-gray-900">Establishing Young Cacao</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-8">
        <!-- Article Header -->
        <header class="mb-12">
            <div class="text-emerald-700 font-semibold text-sm mb-4">Cacao · Care Guide</div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-display">Establishing Young Cacao: Shade, Water, and Care</h1>
            <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>5 min read</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-calendar mr-2"></i>
                    <span>Published on March 15, 2024</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>By Efres Santos</span>
                </div>
            </div>
            <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden mb-8">
                <img src="/images/establishing-young-cacao.jpg" alt="Young cacao trees" class="w-full h-full object-cover">
            </div>
        </header>

        <!-- Article Body -->
        <article class="prose prose-lg max-w-none">
            <div class="text-xl text-gray-600 leading-relaxed mb-8">
                Learn the essentials for successful cacao establishment: ideal shade levels, watering cadence, and soil improvement techniques to maximize survival and growth.
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Understanding Cacao's Natural Habitat</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Cacao trees (Theobroma cacao) are native to the understory of tropical rainforests, where they thrive under the protection of taller canopy trees. This natural environment provides the key to successful cacao cultivation: consistent shade, high humidity, and protection from direct sunlight and strong winds.
            </p>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Optimal Shade Management</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Young cacao seedlings require 50-70% shade during their first two years. This can be achieved through:
            </p>
            
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Shade Options for Young Cacao</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                        <span><strong>Banana plants:</strong> Provide temporary shade and can be removed as cacao matures</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                        <span><strong>Gliricidia sepium:</strong> Nitrogen-fixing shade tree that can be pruned regularly</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                        <span><strong>Shade cloth:</strong> 50-70% shade cloth for precise control</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                        <span><strong>Existing trees:</strong> Utilize mature trees already on your property</span>
                    </li>
                </ul>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Watering Requirements</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Cacao trees need consistent moisture but cannot tolerate waterlogged conditions. Here's how to water effectively:
            </p>

            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Watering Schedule</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• <strong>First 6 months:</strong> Water every 2-3 days</li>
                        <li>• <strong>6-12 months:</strong> Water 2-3 times per week</li>
                        <li>• <strong>After 1 year:</strong> Water weekly or as needed</li>
                        <li>• <strong>Dry season:</strong> Increase frequency</li>
                    </ul>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Watering Tips</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Water deeply to encourage root growth</li>
                        <li>• Avoid wetting the leaves</li>
                        <li>• Check soil moisture 2-3 inches deep</li>
                        <li>• Mulch around the base to retain moisture</li>
                    </ul>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Soil Preparation and Improvement</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Cacao prefers well-draining, slightly acidic soil (pH 6.0-6.5) rich in organic matter. Here's how to prepare your planting site:
            </p>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Soil Preparation Steps</h3>
                <ol class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <span class="bg-amber-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">1</span>
                        <span>Test soil pH and amend if necessary with lime (to raise pH) or sulfur (to lower pH)</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-amber-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">2</span>
                        <span>Dig planting holes 2x2x2 feet and mix native soil with compost (50:50 ratio)</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-amber-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">3</span>
                        <span>Add slow-release fertilizer or well-rotted manure to the planting mix</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-amber-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-semibold mr-3 mt-0.5">4</span>
                        <span>Ensure proper drainage by creating raised beds if needed</span>
                    </li>
                </ol>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Ongoing Care and Maintenance</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Once established, cacao trees require regular attention to thrive and produce quality beans:
            </p>

            <div class="space-y-6 mb-8">
                <div class="border-l-4 border-blue-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pruning</h3>
                    <p class="text-gray-700">Remove dead or diseased branches, maintain a single trunk for the first 2-3 years, and shape the canopy for optimal light penetration.</p>
                </div>
                <div class="border-l-4 border-green-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Fertilization</h3>
                    <p class="text-gray-700">Apply balanced fertilizer (NPK 15-15-15) every 3 months, increasing amounts as the tree grows. Organic options include compost and well-rotted manure.</p>
                </div>
                <div class="border-l-4 border-purple-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pest and Disease Management</h3>
                    <p class="text-gray-700">Monitor for common issues like black pod disease, mirid bugs, and mealybugs. Use integrated pest management practices and organic treatments when possible.</p>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Common Mistakes to Avoid</h2>
            <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-8">
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Too much direct sunlight:</strong> Young cacao cannot handle full sun exposure</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Overwatering:</strong> Leads to root rot and fungal diseases</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Poor drainage:</strong> Cacao roots will suffocate in waterlogged soil</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Inadequate spacing:</strong> Plant trees at least 3-4 meters apart</span>
                    </li>
                </ul>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Timeline to First Harvest</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                With proper care, cacao trees typically begin flowering in 2-3 years and produce their first harvestable pods in 3-4 years. The timeline depends on variety, growing conditions, and care quality.
            </p>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Expected Timeline</h3>
                <div class="space-y-3 text-gray-700">
                    <div class="flex justify-between items-center">
                        <span><strong>0-6 months:</strong> Establishment phase</span>
                        <span class="text-emerald-600 font-semibold">Focus on survival</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span><strong>6-24 months:</strong> Growth phase</span>
                        <span class="text-emerald-600 font-semibold">Focus on development</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span><strong>2-3 years:</strong> Flowering begins</span>
                        <span class="text-emerald-600 font-semibold">First flowers</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span><strong>3-4 years:</strong> First harvest</span>
                        <span class="text-emerald-600 font-semibold">Production begins</span>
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
                        <img src="/images/choosing-avocado-tree.jpg" alt="Avocado" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Avocado</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Choosing Your First Avocado Tree</h3>
                        <p class="text-gray-600 text-sm mt-2">Grafted vs seedling, rootstock selection, and after-care for strong early fruiting.</p>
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
                        <p class="text-gray-600 text-sm mt-2">Drainage, windbreaks, and spacing tips to set your orchard up for success.</p>
                        <a href="/blog/preparing-site-durian" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                    </div>
                </article>
                <article class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="h-44 bg-gray-100">
                        <img src="/images/soil-basics-ph-organic-matter.jpg" alt="Soil" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Soil</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Soil Basics: pH and Organic Matter</h3>
                        <p class="text-gray-600 text-sm mt-2">Understand how pH and organic content impact nutrient uptake and growth.</p>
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


        // Listen for auth state changes to update reservation counts
        window.addEventListener('authStateChanged', function(event) {
            updateReservationCount();
            updateCartCount();
        });

        // Immediate execution on page load to show badge right away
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
            } catch (e) {
                console.error('Error in reservation count script:', e);
            }
        })();
    </script>
</body>
</html>
