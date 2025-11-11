<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Choosing Your First Avocado Tree - Efres Seedlings</title>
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
            console.log('Choosing avocado tree blog page loaded');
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
                <span class="text-gray-900">Choosing Your First Avocado Tree</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-8">
        <!-- Article Header -->
        <header class="mb-12">
            <div class="text-emerald-700 font-semibold text-sm mb-4">Avocado · Plant Selection</div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-display">Choosing Your First Avocado Tree</h1>
            <div class="flex items-center space-x-6 text-sm text-gray-600 mb-8">
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i>
                    <span>4 min read</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-calendar mr-2"></i>
                    <span>Published on March 10, 2024</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    <span>By Efres Santos</span>
                </div>
            </div>
            <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden mb-8">
                <img src="/images/choosing-avocado-tree.jpg" alt="Avocado tree selection" class="w-full h-full object-cover">
            </div>
        </header>

        <!-- Article Body -->
        <article class="prose prose-lg max-w-none">
            <div class="text-xl text-gray-600 leading-relaxed mb-8">
                Grafted vs seedling, rootstock selection, and after-care for strong early fruiting. Learn how to choose the perfect avocado tree for your garden.
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Grafted vs Seedling: Which Should You Choose?</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                This is one of the most important decisions when selecting an avocado tree. Understanding the differences will help you make the right choice for your needs and timeline.
            </p>

            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Grafted Trees</h3>
                    <div class="space-y-3 text-gray-700">
                        <div class="flex items-start">
                            <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                            <span><strong>Faster fruiting:</strong> 2-3 years vs 7-15 years</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                            <span><strong>Predictable quality:</strong> True to parent variety</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                            <span><strong>Disease resistance:</strong> Better rootstock selection</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check text-emerald-600 mt-1 mr-3"></i>
                            <span><strong>Size control:</strong> Can be kept smaller</span>
                        </div>
                    </div>
                    <div class="mt-4 p-3 bg-emerald-100 rounded-lg">
                        <p class="text-sm text-emerald-800"><strong>Best for:</strong> Most home gardeners who want reliable, early fruiting</p>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Seedling Trees</h3>
                    <div class="space-y-3 text-gray-700">
                        <div class="flex items-start">
                            <i class="fas fa-leaf text-blue-600 mt-1 mr-3"></i>
                            <span><strong>Unique varieties:</strong> May produce new characteristics</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-leaf text-blue-600 mt-1 mr-3"></i>
                            <span><strong>Lower cost:</strong> Generally less expensive</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-leaf text-blue-600 mt-1 mr-3"></i>
                            <span><strong>Hardiness:</strong> Often more vigorous growth</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-leaf text-blue-600 mt-1 mr-3"></i>
                            <span><strong>Longer wait:</strong> 7-15 years to first fruit</span>
                        </div>
                    </div>
                    <div class="mt-4 p-3 bg-blue-100 rounded-lg">
                        <p class="text-sm text-blue-800"><strong>Best for:</strong> Patient gardeners or those interested in breeding new varieties</p>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Popular Avocado Varieties for the Philippines</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Different avocado varieties perform better in tropical climates. Here are the top choices for Philippine growing conditions:
            </p>

            <div class="space-y-6 mb-8">
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Hass Avocado</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-700 mb-4">The world's most popular avocado variety, known for its rich, nutty flavor and creamy texture.</p>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Fruit size:</strong> Medium (150-300g)</li>
                                <li>• <strong>Skin:</strong> Dark purple-black when ripe</li>
                                <li>• <strong>Fruiting:</strong> Year-round in tropical climates</li>
                                <li>• <strong>Tree size:</strong> Medium, manageable</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Growing Tips</h4>
                            <p class="text-sm text-gray-600">Requires well-draining soil and regular watering. Performs well in Davao's climate with proper care.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Fuerte Avocado</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-700 mb-4">A classic variety with excellent flavor and good disease resistance. Great for beginners.</p>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Fruit size:</strong> Medium to large (200-400g)</li>
                                <li>• <strong>Skin:</strong> Smooth, green, thin</li>
                                <li>• <strong>Fruiting:</strong> Winter to spring</li>
                                <li>• <strong>Tree size:</strong> Large, spreading</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Growing Tips</h4>
                            <p class="text-sm text-gray-600">More cold-tolerant than Hass. Needs space to grow but is very productive once established.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Reed Avocado</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-700 mb-4">Large, round fruit with excellent flavor. Known for its consistent production and disease resistance.</p>
                            <ul class="space-y-2 text-gray-700">
                                <li>• <strong>Fruit size:</strong> Large (300-500g)</li>
                                <li>• <strong>Skin:</strong> Thick, green, pebbled</li>
                                <li>• <strong>Fruiting:</strong> Summer to fall</li>
                                <li>• <strong>Tree size:</strong> Medium, upright</li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Growing Tips</h4>
                            <p class="text-sm text-gray-600">Excellent for tropical climates. Produces heavy crops and handles heat well.</p>
                        </div>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Rootstock Selection</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                The rootstock determines how well your avocado tree will perform in your specific soil and climate conditions. Here's what to look for:
            </p>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Key Rootstock Characteristics</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Disease Resistance</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Phytophthora root rot:</strong> Most common avocado disease</li>
                            <li>• <strong>Duke 7:</strong> Excellent resistance</li>
                            <li>• <strong>Torres:</strong> Good resistance</li>
                            <li>• <strong>Mexicola:</strong> Moderate resistance</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Soil Adaptation</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li>• <strong>Clay soils:</strong> Duke 7, Thomas</li>
                            <li>• <strong>Sandy soils:</strong> Mexicola, Topa Topa</li>
                            <li>• <strong>Alkaline soils:</strong> Duke 7, Zutano</li>
                            <li>• <strong>Acidic soils:</strong> Most varieties</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">After-Care for Strong Early Fruiting</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                Proper care in the first few years is crucial for establishing a healthy, productive avocado tree. Follow these guidelines for best results:
            </p>

            <div class="space-y-6 mb-8">
                <div class="border-l-4 border-green-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Watering Schedule</h3>
                    <p class="text-gray-700 mb-3">Avocados need consistent moisture but cannot tolerate waterlogged conditions.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• <strong>First year:</strong> Water 2-3 times per week</li>
                        <li>• <strong>Second year:</strong> Water weekly</li>
                        <li>• <strong>Established trees:</strong> Water every 10-14 days</li>
                        <li>• <strong>Dry season:</strong> Increase frequency</li>
                    </ul>
                </div>

                <div class="border-l-4 border-blue-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Fertilization</h3>
                    <p class="text-gray-700 mb-3">Feed your avocado tree regularly with balanced nutrition for optimal growth and fruiting.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• <strong>First year:</strong> Light feeding every 2-3 months</li>
                        <li>• <strong>NPK ratio:</strong> 8-3-9 or similar avocado-specific fertilizer</li>
                        <li>• <strong>Organic options:</strong> Compost, well-rotted manure</li>
                        <li>• <strong>Micronutrients:</strong> Zinc and iron are important</li>
                    </ul>
                </div>

                <div class="border-l-4 border-purple-500 pl-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pruning for Structure</h3>
                    <p class="text-gray-700 mb-3">Proper pruning in the early years creates a strong framework for future fruit production.</p>
                    <ul class="text-gray-700 space-y-1">
                        <li>• <strong>First year:</strong> Remove lower branches, maintain single trunk</li>
                        <li>• <strong>Second year:</strong> Select 3-4 main scaffold branches</li>
                        <li>• <strong>Ongoing:</strong> Remove crossing branches, maintain open center</li>
                        <li>• <strong>Timing:</strong> Prune after harvest or in late winter</li>
                    </ul>
                </div>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-6 mt-12">Common Mistakes to Avoid</h2>
            <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-8">
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Planting too deep:</strong> Avocado roots need oxygen; plant with root ball slightly above soil level</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Overwatering:</strong> Leads to root rot; let soil dry slightly between waterings</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Wrong variety for climate:</strong> Choose varieties suited to your specific growing conditions</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Inadequate spacing:</strong> Avocados need room to grow; plant at least 6-8 meters apart</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-times text-red-600 mt-1 mr-3"></i>
                        <span><strong>Poor drainage:</strong> Ensure excellent drainage; consider raised beds if needed</span>
                    </li>
                </ul>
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
                        <img src="/images/preparing-site-durian.jpg" alt="Durian" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Durian</div>
                        <h3 class="mt-2 font-semibold text-gray-900">Preparing Your Site for Durian</h3>
                        <p class="text-gray-600 text-sm mt-2">Drainage, windbreaks, and spacing tips for durian success.</p>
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
