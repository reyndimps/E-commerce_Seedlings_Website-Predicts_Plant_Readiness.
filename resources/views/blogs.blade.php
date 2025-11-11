<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Blogs - Efres Seedlings</title>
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
            console.log('Blogs page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            
            // Check if elements exist
            const authLink = document.getElementById('authLink');
            const accountMenu = document.getElementById('accountMenuContainer');
            const logoutElInitial = document.getElementById('logoutLink') || document.getElementById('logoutBtn');
            console.log('Auth link element:', authLink);
            console.log('Account menu element:', accountMenu);
            
            // Immediate auth state check based on server state
            if (window.initialAuthState && window.initialAuthState.authenticated) {
                console.log('User is authenticated - showing account menu immediately');
                if (authLink) authLink.classList.add('hidden');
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
                if (authLink) authLink.classList.remove('hidden');
                if (accountMenu) {
                    accountMenu.classList.add('hidden');
                    accountMenu.style.display = 'none';
                }
            }
        });

        // Ensure logout button behaves like reservation page
        document.addEventListener('DOMContentLoaded', function() {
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
                            <span class="font-medium text-medium tracking-normal">ACCOUNT</span>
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
                        <a href="/shop-plants" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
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
                    <a href="/" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-home mr-3 text-sm w-5"></i>Home
                    </a>
                    <a href="/about" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-info-circle mr-3 text-sm w-5"></i>About
                    </a>
                    <a href="/shop-plants" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-seedling mr-3 text-sm w-5"></i>Plants
                    </a>
                    <a href="/services" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-briefcase mr-3 text-sm w-5"></i>Services
                    </a>
                    <a href="/blogs" class="block py-3 px-4 text-emerald-600 bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-blog mr-3 text-sm w-5"></i>Blogs
                    </a>
                    <a href="/visit-us" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-map-marker-alt mr-3 text-sm w-5"></i>Visit Us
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

    <main class="max-w-[1400px] mx-auto px-4 py-12 space-y-12">

        <!-- Page Header -->
                <div class="mb-8">  
                <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Blogs</h1>
                <p class="text-xl text-gray-600">Tips, insights, and stories to help your tropical garden thrive.</p>
            </div>

        <!-- Featured Article -->
        <section class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
            <div class="md:flex">
                <div class="md:w-1/2 h-64 md:h-80 bg-gray-100">
                    <img src="images/establishing-young-cacao.jpg" alt="Featured" class="w-full h-full object-cover">
                </div>
                <div class="md:w-1/2 p-6 md:p-8">
                    <div class="text-emerald-700 font-semibold text-sm mb-2">Featured</div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Establishing Young Cacao: Shade, Water, and Care</h2>
                    <p class="text-gray-600">Learn the essentials for successful cacao establishment: ideal shade levels, watering cadence, and soil improvement techniques to maximize survival and growth.</p>
                    <div class="mt-6">
                        <div class="text-sm text-gray-500 mb-3">5 min read · Cacao · Care Guide</div>
                        <a href="/blog/establishing-young-cacao" class="inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Articles Grid -->
        <section class="grid md:grid-cols-3 gap-6">
            <article class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                <div class="h-44 bg-gray-100">
                    <img src="images/choosing-avocado-tree.jpg" alt="Avocado" class="w-full h-full object-cover">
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
                    <img src="images/preparing-site-durian.jpg" alt="Durian" class="w-full h-full object-cover">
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
                    <img src="images/soil-basics-ph-organic-matter.jpg" alt="Soil" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="text-emerald-700 font-semibold text-xs uppercase tracking-wide">Soil</div>
                    <h3 class="mt-2 font-semibold text-gray-900">Soil Basics: pH and Organic Matter</h3>
                    <p class="text-gray-600 text-sm mt-2">Understand how pH and organic content impact nutrient uptake and growth.</p>
                    <a href="/blog/soil-basics-ph-organic-matter" class="mt-4 inline-flex items-center text-emerald-700 hover:text-emerald-800 font-medium">Read more<i class="fas fa-arrow-right ml-2 text-xs"></i></a>
                </div>
            </article>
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

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            
            if (menu && menuIcon) {
                menu.classList.toggle('hidden');
                
                // Toggle menu icon
                if (menu.classList.contains('hidden')) {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                } else {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                }
            }
        }
        
        // Close mobile menu when clicking on a navigation link
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuLinks = document.querySelectorAll('#mobileMenu a');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const menu = document.getElementById('mobileMenu');
                    const menuIcon = document.getElementById('menuIcon');
                    
                    if (menu && menuIcon) {
                        menu.classList.add('hidden');
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                    }
                });
            });
        });
    </script>
    </body>
</html>


