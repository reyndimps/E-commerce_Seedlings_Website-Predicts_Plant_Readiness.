<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Our Services - Efres Seedlings</title>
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
            console.log('Services page loaded');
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
            
            // Update reservation count
            updateReservationCount();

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
                    @include('partials.mobile-search')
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
                        <a href="/services" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        @include('partials.search-layout')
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

                    <a href="/shop-plants" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-seedling mr-3 text-sm w-5"></i>Plants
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
                        <span class="absolute -top-1 -right-1 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
                    </a>
                </div>
            </div>
        </div>  
    </nav>
    @include('partials.auth-toggle')
    
    <!-- Services Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-12 space-y-12">

        <!-- How it works -->
        <section class="bg-white">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto text-center">
                    <h2 class="text-5xl font-bold font-display text-black">How does it work?</h2>
                    <p class="max-w-lg text-lg mx-auto mt-4 leading-relaxed text-gray-600">Experience our premium nursery services with a simple three-step process designed to help you select and care for the perfect plants.</p>
                </div>
            <div class="px-4 mx-auto max-w-7xl">
                <div class="relative mt-12 lg:mt-20">
                    <div class="absolute inset-x-0 hidden xl:px-44 top-2 md:block md:px-20 lg:px-28">
                        <img class="w-full" src="https://cdn.rareblocks.xyz/collection/celebration/images/steps/2/curved-dotted-line.svg" alt="" />
                    </div>

                    <div class="relative grid grid-cols-1 text-center gap-y-12 md:grid-cols-3 gap-x-12">
                        <div>
                            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-white border-2 border-emerald-200 rounded-full shadow">
                                <span class="text-xl font-semibold text-gray-700"> 1 </span>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold leading-tight text-black md:mt-10">Visit Our Nursery</h3>
                            <p class="mt-4 text-base text-gray-600">Come to our farm in Davao City to see our plants firsthand and get expert consultation from our experienced team.</p>
                        </div>

            <div>
                            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-white border-2 border-emerald-200 rounded-full shadow">
                                <span class="text-xl font-semibold text-gray-700"> 2 </span>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold leading-tight text-black md:mt-10">Select Your Plants</h3>
                            <p class="mt-4 text-base text-gray-600">Choose from our healthy, field-ready seedlings with personalized guidance from our nursery experts.</p>
            </div>

            <div>
                            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-white border-2 border-emerald-200 rounded-full shadow">
                                <span class="text-xl font-semibold text-gray-700"> 3 </span>
                            </div>
                            <h3 class="mt-6 text-xl font-semibold leading-tight text-black md:mt-10">Take Home & Grow</h3>
                            <p class="mt-4 text-base text-gray-600">Get detailed care instructions and ongoing support to ensure your plants thrive in their new environment.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

         <!-- Our Best Sellers -->
         <section class="bg-white pt-10">
            <div class="text-center">
                <span class="inline-block text-sm tracking-wide text-emerald-700 font-semibold mb-2">Customer Favorites</span>
                <h3 class="text-4xl font-bold text-gray-900 font-display">Our Best Sellers</h3>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">These premium varieties consistently top our sales charts for their exceptional quality, reliability, and customer satisfaction.</p>
            </div>

            <!-- Best Seller 1: Mango -->
            <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div class="order-2 lg:order-1">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-sm font-semibold mb-4">
                            <i class="fas fa-crown mr-2"></i>#1 Best Seller
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Mango (Mangifera indica)</h4>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Our Carabao mango seedlings are the crown jewel of our nursery. Grown from carefully selected mother trees, 
                            these seedlings produce the sweetest, most aromatic mangoes in the region. Each plant is hardened under 
                            real field conditions, ensuring 98% survival rate when transplanted to your farm.
                        </p>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-sun text-emerald-600 mr-2"></i>
                                <span>Full sun exposure</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-calendar text-emerald-600 mr-2"></i>
                                <span>3-4 years to fruit</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-ruler text-emerald-600 mr-2"></i>
                                <span>Up to 20m height</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-leaf text-emerald-600 mr-2"></i>
                                <span>Evergreen variety</span>
                            </div>
                        </div>
                        <a href="/shop-plants" class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-full transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>Reserve Now
                        </a>
                    </div>
                    <div class="order-1 lg:order-2">
                        <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 h-80 bg-gradient-to-br from-orange-50 to-orange-100">
                            <img src="/images/mango-seedlings.jpg" alt="Mango seedling" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Best Seller 2: Cacao -->
            <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 h-80 bg-gradient-to-br from-amber-50 to-amber-100">
                            <img src="/images/cacao-seedlings.jpg" alt="Cacao seedling" class="w-full h-full object-cover">
                        </div>
            </div>
            <div>
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-sm font-semibold mb-4">
                            <i class="fas fa-medal mr-2"></i>#2 Best Seller
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Cacao (Theobroma cacao)</h4>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Premium cacao seedlings selected for their exceptional flavor profile and high yield potential. 
                            Our varieties are specifically chosen for Philippine growing conditions, producing beans perfect 
                            for both local consumption and export markets. Each seedling is nurtured with organic practices 
                            and gradual hardening techniques.
                        </p>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-umbrella-beach text-amber-600 mr-2"></i>
                                <span>Partial shade preferred</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-tint text-amber-600 mr-2"></i>
                                <span>Consistent moisture</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-seedling text-amber-600 mr-2"></i>
                                <span>2-3 years to pod</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-chart-line text-amber-600 mr-2"></i>
                                <span>High yield variety</span>
                            </div>
                        </div>
                        <a href="/shop-plants" class="inline-flex items-center px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-full transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>Reserve Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- Best Seller 3: Durian -->
            <div class="bg-white rounded-2xl border border-gray-200 p-8 shadow-sm">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div class="order-2 lg:order-1">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm font-semibold mb-4">
                            <i class="fas fa-star mr-2"></i>#3 Best Seller
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 mb-3">Durian (Durio zibethinus)</h4>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            The "King of Fruits" in its finest form. Our durian seedlings are grafted from premium mother trees 
                            known for their exceptional taste and texture. These varieties are specifically adapted for Davao's 
                            climate, ensuring optimal growth and fruit quality. Each plant is carefully hardened to withstand 
                            field conditions and produce consistently high-quality fruits.
                        </p>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-mountain text-green-600 mr-2"></i>
                                <span>Deep, well-drained soil</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                                <span>Wind protection needed</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-clock text-green-600 mr-2"></i>
                                <span>5-7 years to fruit</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-gem text-green-600 mr-2"></i>
                                <span>Premium quality</span>
                            </div>
                        </div>
                        <a href="/shop-plants" class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-full transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>Reserve Now
                        </a>
                </div>
                    <div class="order-1 lg:order-2">
                        <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200 h-80 bg-gradient-to-br from-green-50 to-green-100">
                            <img src="/images/durian-seedlings.jpg" alt="Durian seedling" class="w-full h-full object-cover">
                </div>
                </div>
                </div>
            </div>
        </section>
    </main>

    
         <!-- Service Guarantee -->
         <section class="bg-white p-6 py-12">
            <div class="text-center mb-8">
                <h2 class="text-4xl font-bold text-gray-900 mb-4 font-display">Our Service Guarantee</h2>
                <p class="text-gray-600 text-base max-w-3xl mx-auto">We stand behind our expertise and the quality of our services. Your success is our commitment.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-2xl"></i>
            </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Satisfaction Guaranteed</h3>
                    <p class="text-gray-600">If you're not completely satisfied with our consultation services, we'll work with you until you are.</p>
            </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-2xl"></i>
                </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Ongoing Support</h3>
                    <p class="text-gray-600">Get continued guidance and support even after your initial consultation. We're here to help your plants thrive.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-award text-2xl"></i>
                </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Expert Knowledge</h3>
                    <p class="text-gray-600">25+ years of hands-on experience in tropical fruit tree cultivation and nursery management.</p>
                </div>
            </div>
        </section>
  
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
                console.error('Error in auth script:', e);
            }
        })();
    </script>
</body>
</html>


