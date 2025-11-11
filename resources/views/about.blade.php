<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>About Our Plants - Efres Seedlings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif}.font-display{font-family:'Playfair Display',serif}</style>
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
            console.log('About page loaded');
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
    <div class="text-white py-2 text-sm font-medium" style="background:linear-gradient(90deg,#059669 0%,#10b981 100%);">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center space-x-8 text-center">
                <div class="flex items-center space-x-2"><i class="fas fa-map-marker-alt text-emerald-200"></i><span class="hidden sm:inline">Available in Cawa-cawa Purok 9, Catalunan Pequeno, Davao City</span><span class="sm:hidden">Davao City Location</span></div>
                <div class="hidden md:block w-px h-4 bg-emerald-300/30"></div>
                <div class="flex items-center space-x-2"><i class="fas fa-phone text-emerald-200"></i><span class="font-semibold">For inquiries: +63 9510366119</span></div>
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
                        <a href="/about" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">About<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/shop-plants" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        @include('partials.search-layout')
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @include('partials.auth-toggle')
    
    <!-- Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-4 space-y-12">

        
        <!-- Meet the Owner -->
        <section class=" py-8 px-6 md:px-8">
            <div class="max-w-[1400px] mx-auto">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <!-- Owner Image - Bigger and more prominent -->
                    <div class="order-2 lg:order-1">
                        <div class="relative">
                            <div class="w-full h-[450px] lg:h-[550px] rounded-3xl bg-gray-100 overflow-hidden shadow-md border border-gray-200">
                                <img src="/images/owner.png" alt="Roldan Jay Bucao - Founder & Head Grower" class="w-full h-full object-contain">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Owner Content -->
                    <div class="order-1 lg:order-2 space-y-6">
                        <div>
                            <span class="inline-block text-sm font-semibold tracking-wider text-emerald-600 uppercase mb-4">Meet the owner</span>
                            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-3 font-display">Roldan Jay Bucao</h2>
                            <p class="text-xl text-emerald-600 font-medium mb-8">Founder & Head Grower</p>
                        </div>
                        
                        <div class="space-y-6">
                            <p class="text-lg text-gray-700 leading-relaxed">
                                With more than two decades of hands‑on nursery experience, Efres leads our
                                varietal selection, propagation, and hardening programs. His approach blends
                                proven horticultural practices with practical, field‑tested methods so that
                                every seedling is resilient, productive, and ready for local conditions.
                            </p>
                            
                            <!-- Quote Section -->
                            <div class="bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-500 p-6 rounded-r-2xl">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-quote-left text-emerald-600 text-lg"></i>
                                        </div>
                                    </div>
                                    <blockquote class="text-emerald-900 italic text-lg leading-relaxed">
                                        "We raise seedlings like athletes—trained gradually under real sun, wind,
                                        and rain—so they perform when transplanted to your farm."
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Actions -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-4">
                            <a href="mailto:efresseedlings@gmail.com" class="group flex items-center justify-center px-6 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                                <i class="fas fa-envelope mr-3 group-hover:scale-110 transition-transform"></i>
                                <span class="font-semibold">Email Efres</span>
                            </a>
                            <a href="tel:+639510366119" class="group flex items-center justify-center px-6 py-3 border-2 border-emerald-600 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                                <i class="fas fa-phone mr-3 group-hover:scale-110 transition-transform"></i>
                                <span class="font-semibold">Call Now</span>
                            </a>
                            <a href="/visit-us" class="group flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:border-emerald-600 hover:text-emerald-600 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                                <i class="fas fa-location-dot mr-3 group-hover:scale-110 transition-transform"></i>
                                <span class="font-semibold">Visit Nursery</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Hero / Intro -->
        <section class="grid lg:grid-cols-2 gap-10 items-center py-8">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">About our nursery</h1>
                <p class="text-gray-600 text-lg mb-6">We grow premium tropical fruit tree seedlings in Davao City. Every plant is carefully raised—from varietal selection to hardening—so you can enjoy stronger growth, earlier harvests, and better survival in the field.</p>
                
                <p class="text-gray-600 text-lg mb-6">Located in the heart of Davao City, our nursery benefits from the region's ideal tropical climate and rich volcanic soil. We specialize in growing healthy, vigorous seedlings that are specifically adapted to Philippine growing conditions. Our plants are nurtured using sustainable practices, organic fertilizers, and careful attention to each variety's unique requirements.</p>
                
                <p class="text-gray-600 text-lg mb-6">From the moment seeds are planted to when seedlings are ready for transplanting, we monitor every stage of growth. Our hardening process gradually exposes young plants to natural sunlight, wind, and varying temperatures, ensuring they develop strong root systems and resilient foliage. This preparation means your plants will thrive from day one in your garden or farm.</p>
                <div class="grid grid-cols-3 gap-6 mt-8">
                    <div class="rounded-xl border border-gray-200 p-4 text-center bg-white">
                        <div class="text-3xl font-bold text-gray-900">5000+</div>
                        <div class="text-sm text-gray-600">Plants grown yearly</div>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4 text-center bg-white">
                        <div class="text-3xl font-bold text-gray-900">25+</div>
                        <div class="text-sm text-gray-600">Years growing</div>
                    </div>
                    <div class="rounded-xl border border-gray-200 p-4 text-center bg-white">
                        <div class="text-3xl font-bold text-gray-900">20+</div>
                        <div class="text-sm text-gray-600">Varieties</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <!-- Main Large Image (Center) -->
                <div class="rounded-2xl overflow-hidden h-[500px]">
                    <img src="/images/about-hero.jpg" alt="Efres nursery" class="w-full h-full object-cover">
                </div>
                
                <!-- Image 1 - Top Left -->
                <div class="absolute -top-10 -left-10 w-3/4 h-80 rounded-xl overflow-hidden shadow-lg border-2 border-white z-10">
                    <img src="/images/nursery3.jpg" alt="Nursery operations" class="w-full h-full object-cover">
                </div>

                <!-- Image 2 - Bottom Right -->
                <div class="absolute -bottom-10 -right-10 w-3/4 h-80 rounded-xl overflow-hidden shadow-lg border-2 border-white z-10">
                    <img src="/images/nursery4.jpg" alt="Plant care" class="w-full h-full object-cover">
                </div>
            </div>
        </section>

        <!-- Our Commitment Section -->
        <section class="py-6">
            <div class="max-w-[1400px] mx-auto">
                <div class="p-4 md:p-8">
                    <div class="text-center mb-8">
                        <h3 class="text-4xl font-bold text-gray-900 mb-4 font-display">Our Commitment</h3>
                        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                            We're dedicated to providing you with the highest quality seedlings and exceptional service
                        </p>
                    </div>
                    
                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Sustainability -->
                        <div class="text-center">
                            <div class="w-64 h-48 mx-auto mb-4">
                                <img src="/images/sustainable-growing.jpg" alt="Sustainable Growing" class="w-full h-full object-cover rounded-full shadow-lg">
                            </div>
                            <h4 class="text-xl font-semibold text-gray-900 mb-3">Sustainable Growing</h4>
                            <p class="text-gray-600 text-lg">
                                Eco-friendly practices and organic methods ensure healthy plants and a better environment.
                            </p>
                        </div>
                        
                        <!-- Customer Support -->
                        <div class="text-center">
                            <div class="w-64 h-48 mx-auto mb-4">
                                <img src="/images/expert-guidance.jpg" alt="Expert Guidance" class="w-full h-full object-cover rounded-full shadow-lg">
                            </div>
                            <h4 class="text-xl font-semibold text-gray-900 mb-3">Expert Guidance</h4>
                            <p class="text-gray-600 text-lg">
                                Personal advice and support to help your plants thrive from day one.
                            </p>
                        </div>
                        
                        <!-- Quality Guarantee -->
                        <div class="text-center">
                            <div class="w-64 h-48 mx-auto mb-4">
                                <img src="/images/quality-guarantee.jpg" alt="Quality Guarantee" class="w-full h-full object-cover rounded-full shadow-lg">
                            </div>
                            <h4 class="text-xl font-semibold text-gray-900 mb-3">Quality Guarantee</h4>
                            <p class="text-gray-600 text-lg">
                                Every seedling comes with our promise of health, vigor, and successful growth.
                            </p>
                        </div>
                    </div>
                </div>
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
        
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            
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
    </script>
    @include('partials.auth-toggle')
</body>
</html>


