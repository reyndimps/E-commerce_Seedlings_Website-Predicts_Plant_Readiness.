<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Plant Reservations - Efres Seedlings</title>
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
    </script>
    <script src="/js/auth-handler.js"></script>
    <script>
        // Immediate auth state check - no delays
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Reservation cart page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            
            // Check if elements exist
            const authLink = document.getElementById('authLink');
            const accountMenu = document.getElementById('accountMenuContainer');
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

                    <!-- Reservation icon/link (de-emphasized on this page) -->
                    <a href="/reservation" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 relative">
                        <i class="fas fa-shopping-bag text-xl transition-transform duration-200"></i>
                        <span class="font-medium text-medium tracking-normal">RESERVATIONS</span>
                        <span id="reservationCount" class="absolute -top-2 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
                    </a>
                    <!-- Account (Login / Account dropdown) -->
                    <a id="authLink" href="/login" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group">
                        <i id="authIcon" class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span id="authText" class="font-medium text-medium tracking-normal">LOGIN</span>
                    </a>
                    <!-- Account dropdown (visible when logged in) -->
                    <div id="accountMenuContainer" class="dropdown hidden">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2">
                            <i class="fas fa-user text-xl"></i>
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
                        <a href="/shop-plants" class="nav-link text-emerald-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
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
     <!-- Breadcrumb -->
     <div class="bg-gray-50 py-4">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/shop-plants" class="text-gray-500 hover:text-emerald-600">Plants</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900">Your Cart</span>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen py-4">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex items-start justify-between gap-6">
                <div>
                    <a href="/shop-plants" class="text-md text-gray-500 hover:text-gray-800"><i class="fas fa-angle-left mr-2"></i>Back to Plants</a>
                    <h1 class="text-4xl font-bold text-gray-900 mt-3 mb-2 font-display">Your Cart</h1>
                    <p class="mt-2 text-gray-600">Review your reserved plants and adjust quantities before completing your reservation.</p>
                </div>
                <div class="hidden md:flex items-center text-sm text-gray-600 bg-white border border-gray-200 rounded-xl px-4 py-3 shadow-sm">
                    <div class="flex items-center gap-2 pr-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center">1</span>
                        <span>Cart</span>
                    </div>
                    <span class="w-8 h-px bg-gray-200 mx-2"></span>
                    <div class="flex items-center gap-2 pr-3">
                        <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 text-xs flex items-center justify-center">2</span>
                        <span>Payment</span>
                    </div>
                    <span class="w-8 h-px bg-gray-200 mx-2"></span>
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 text-xs flex items-center justify-center">3</span>
                        <span>Review</span>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-10">
                <!-- Items -->
                <section class="lg:col-span-2">
                    <div class="bg-white rounded-2xl overflow-hidden">
                        <div id="reservationContent" class="divide-y divide-gray-300 max-h-[520px] overflow-y-auto pr-1"></div>
                    </div>
                </section>

                <!-- Summary -->
                <aside class="lg:col-span-1 lg:pl-10 lg:border-l lg:border-gray-500">
                    <div class="bg-white rounded-2xl overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-300"><h3 class="text-lg font-semibold text-gray-900">Cart Totals</h3></div>
                        <div class="px-6 py-5 space-y-3">
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal</span><span id="summarySubtotal" class="text-gray-900">₱0.00</span></div>
                            <div class="border-t border-gray-300 my-2"></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Reservation fee</span><span id="summaryFee" class="text-gray-900">₱0.00</span></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Downpayment (20%)</span><span id="summaryDownpayment" class="text-gray-900">₱0.00</span></div>
                            <div class="border-t border-gray-500 my-2"></div>
                            <div class="flex justify-between text-base font-semibold"><span class="text-gray-900">Total Ammount</span><span id="summaryTotal" class="text-gray-900">₱0.00</span></div>
                        </div>
                        <div class="px-6 pb-6 space-y-3">
                            <a href="/reservation-payment" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg transition">Proceed to Payment</a>
                            <a href="/shop-plants" class="pt-3 block w-full text-center text-gray-600 hover:text-gray-900 text-sm mt-3"><i class="fas fa-angle-left mr-2"></i>Continue Viewing Plants</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

      <!-- Footer -->
      @include('partials.footer')
      
    <script>
        (function(){
            var gs = document.getElementById('globalSearch');
            if (gs) gs.addEventListener('keydown', function(e){
                if (e.key === 'Enter'){
                    var term = (gs.value||'').trim();
                    if (term) window.location.href = '/shop-plants?q=' + encodeURIComponent(term);
                }
            });
        })();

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
                console.log('Updating reservation count...');
                const response = await fetch('/api/payments/user/count');
                const data = await response.json();
                console.log('API response:', data);
                
                if (data.success) {
                    const countElement = document.getElementById('reservationCount');
                    if (countElement) {
                        countElement.textContent = data.count;
                        console.log('Updated reservation count to:', data.count);
                        // Always show badge, even when 0
                        countElement.style.display = 'flex';
                    } else {
                        console.log('reservationCount element not found');
                    }
                } else {
                    console.log('API returned success: false');
                }
            } catch (error) {
                console.error('Error updating reservation count:', error);
            }
        }

        // Function to update cart count from localStorage (for backward compatibility)
        function updateCartCount() {
            try {
                const token = localStorage.getItem('auth_token');
                // Only use localStorage count if user is not authenticated
                if (!token) {
                    const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    const totalQty = items.reduce((sum, item) => sum + (item.quantity || 1), 0);
                    const countElement = document.getElementById('reservationCount');
                    if (countElement) {
                        countElement.textContent = totalQty;
                        // Always show badge, even when 0
                        countElement.style.display = 'flex';
                    }
                }
                // If user is authenticated, let updateReservationCount() handle it
            } catch (error) {
                console.error('Error updating cart count:', error);
            }
        }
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

        function toggleMobileDropdown(menuName) {
            const submenu = document.getElementById(menuName + '-submenu');
            const arrow = document.getElementById(menuName + '-arrow');
            
            submenu.classList.toggle('hidden');
            
            // Toggle arrow rotation
            if (submenu.classList.contains('hidden')) {
                arrow.style.transform = 'rotate(0deg)';
            } else {
                arrow.style.transform = 'rotate(180deg)';
            }
        }

        // Close mobile menu when clicking on a navigation link
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', function() {
                const menu = document.getElementById('mobileMenu');
                const menuIcon = document.getElementById('menuIcon');
                
                menu.classList.add('hidden');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            });
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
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

        // Simple quantity controls
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Add quantity change logic here
                console.log('Quantity changed');
            });
        });

        // Remove item functionality
        document.querySelectorAll('.fa-times').forEach(btn => {
            btn.addEventListener('click', function() {
                // Add remove item logic here
                btn.closest('.reservation-card').style.opacity = '0.5';
                setTimeout(() => {
                    btn.closest('.reservation-card').remove();
                }, 200);
            });
        });

        // Ensure items have stock by fetching from API when missing
        async function ensureStocks(items){
            try {
                const missing = items.filter(it => typeof it.stock === 'undefined');
                if (!missing.length) return items;
                const updated = await Promise.all(items.map(async it => {
                    if (typeof it.stock !== 'undefined') return it;
                    try {
                        const res = await fetch(`/api/plants/${it.id}`);
                        const data = await res.json();
                        const plant = data && (data.plant || data.data || {});
                        // Use display_stock if available, fallback to stock
                        const stockVal = (typeof plant.display_stock === 'number') ? plant.display_stock : 
                                       (typeof plant.stock === 'number') ? plant.stock : 
                                       (parseInt(plant.display_stock || plant.stock, 10) || 0);
                        return { ...it, stock: stockVal };
                    } catch (_) { return { ...it }; }
                }));
                // Save back to storage
                localStorage.setItem('reservedPlants', JSON.stringify(updated));
                return updated;
            } catch (_) { return items; }
        }

        // Helper function to get correct image source for reservation items
        function getReservationImageSrc(imagePath) {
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

        // Global stock tracking
        let globalStockTracker = {};
        
        // Initialize stock tracker from current cart items
        function initializeStockTracker(items) {
            globalStockTracker = {};
            items.forEach(item => {
                if (typeof item.stock === 'number') {
                    globalStockTracker[item.id] = {
                        originalStock: item.stock,
                        currentStock: item.stock,
                        reserved: item.quantity || 1
                    };
                }
            });
        }
        
        // Update stock display for a specific item
        function updateStockDisplay(itemId, newStock) {
            const stockElement = document.querySelector(`[data-item-id="${itemId}"] .stock-display`);
            if (stockElement) {
                stockElement.textContent = `${newStock} stocks`;
            }
        }
        
        // Calculate available stock for an item
        function getAvailableStock(itemId) {
            const tracker = globalStockTracker[itemId];
            if (!tracker) return null;
            
            // Calculate total reserved quantity for this item across all cart items
            const list = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            const totalReserved = list
                .filter(item => String(item.id) === String(itemId))
                .reduce((sum, item) => sum + (item.quantity || 1), 0);
            
            return Math.max(0, tracker.originalStock - totalReserved);
        }

        // Render reservations from localStorage
        async function renderReservations(){
            const container = document.getElementById('reservationContent');
            const summaryCount = document.getElementById('summaryCount');
            const summaryEmpty = document.getElementById('summaryEmpty');
            if (!container) return;
            let items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            // Backfill stock if missing
            items = await ensureStocks(items);
            
            // Initialize stock tracker
            initializeStockTracker(items);

            if (!items.length) {
                container.innerHTML = `
                    <div class="text-center pt-2 py-3.5">
                        <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-calendar-times text-emerald-600 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-900 mb-3">Your reservation is currently empty.</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">Browse our premium seedlings to make your first reservation.</p>
                    </div>`;
                if (summaryCount) summaryCount.textContent = '0 plants';
                if (summaryEmpty) summaryEmpty.classList.remove('hidden');
                return;
            }

            const rows = items.map((item, idx) => {
                const availableStock = getAvailableStock(item.id);
                return `
                <div class="relative p-6 border-t border-b border-gray-200" data-item-id="${item.id}">
                    ${typeof item.stock !== 'undefined' ? `
                    <div class="absolute top-4 right-4 text-sm text-gray-600 bg-gray-100 px-2 py-1 rounded-full">
                    <span class="font-semibold text-gray-800 stock-display">${availableStock !== null ? availableStock : (Number(item.stock)||0)} stocks</span>
                    </div>` : ''}
                    <button class="absolute top-1/2 left-4 transform -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors" aria-label="Remove item" onclick="removeReservationItem(${item.id})">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                    <div class="flex items-start gap-6 ml-8">
                        <div class="w-20 h-20 bg-gray-50 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="${getReservationImageSrc(item.image)}" 
                                 alt="${item.seed_type}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=200&h=200&fit=crop&crop=center'">
                        </div>
                        <div class="flex-1">
                            <div class="mb-4">
                                <h4 class="text-lg font-semibold text-gray-900">${item.seed_type || 'Plant'}${item.varieties ? ' · ' + item.varieties : ''}</h4>
                                <p class="text-sm text-gray-600">Status: ${item.status || 'Available'}</p>
                            </div>
                            <div class="flex items-center justify-between -mt-4">
                                <div class="flex flex-col">
                                    <div class="inline-flex items-center rounded-lg border border-gray-300 overflow-hidden">
                                        <button class="qty-btn px-3 py-2 text-gray-700 hover:bg-gray-100" data-action="dec" data-id="${item.id}" data-stock="${typeof item.stock==='number'?item.stock:''}">-</button>
                                        <input type="text" min="1" class="qty-input w-12 text-center outline-none px-2 py-2 text-gray-900 font-semibold" value="${item.quantity || 1}" data-id="${item.id}" data-stock="${typeof item.stock==='number'?item.stock:''}" id="qty-${item.id}">
                                        <button class="qty-btn px-3 py-2 text-gray-700 hover:bg-gray-100" data-action="inc" data-id="${item.id}" data-stock="${typeof item.stock==='number'?item.stock:''}">+</button>
                                    </div>
                                </div>
                                <div class="flex flex-col text-center">
                                    <label class="text-sm font-medium text-gray-700 mb-2">Unit Price</label>
                                    <div class="text-emerald-700 font-semibold -mt-2 text-lg">₱${(item.price || 0).toFixed(2)}</div>
                                </div>
                                <div class="flex flex-col text-right">
                                    <label class="text-sm font-medium text-gray-700 mb-2">Item Total</label>
                                    <div class="text-lg font-semibold -mt-2 text-gray-900" id="line-${item.id}">₱${(((item.price || 0) * (item.quantity || 1))).toFixed(2)}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                `;
            }).join('');

            container.innerHTML = rows;
            const totalQty = items.reduce((s, it) => s + (it.quantity || 1), 0);
            const totalAmt = items.reduce((s, it) => s + (it.price || 0) * (it.quantity || 1), 0);
            const downpayment = items.reduce((s, it) => s + 0.2 * ((it.price || 0) * (it.quantity || 1)), 0);
            const reservationFee = items.length > 0 ? 20 : 0;
            if (summaryCount) summaryCount.textContent = `${totalQty}`;
            const summarySubtotal = document.getElementById('summarySubtotal');
            const summaryTotal = document.getElementById('summaryTotal');
            const summaryDown = document.getElementById('summaryDownpayment');
            const summaryFee = document.getElementById('summaryFee');
            if (summarySubtotal) summarySubtotal.textContent = `₱${totalAmt.toFixed(2)}`;
            if (summaryDown) summaryDown.textContent = `₱${downpayment.toFixed(2)}`;
            if (summaryFee) summaryFee.textContent = `₱${reservationFee.toFixed(2)}`;
            if (summaryTotal) summaryTotal.textContent = `₱${(downpayment + reservationFee).toFixed(2)}`;
            if (summaryEmpty) summaryEmpty.classList.add('hidden');

            // Set initial button states for all items
            items.forEach(item => {
                const maxStock = typeof item.stock === 'number' ? item.stock : null;
                updateQuantityButtonStates(item.id, item.quantity || 1, maxStock);
            });

            // Wire quantity buttons
            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const action = this.getAttribute('data-action');
                    const stockAttr = this.getAttribute('data-stock');
                    const maxStock = stockAttr ? parseInt(stockAttr, 10) : null;
                    const list = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    const item = list.find(p => String(p.id) === String(id));
                    if (!item) return;
                    const current = item.quantity || 1;
                    let nextQty = action === 'inc' ? current + 1 : Math.max(1, current - 1);
                    
                    // Enforce stock limit for increment
                    if (typeof maxStock === 'number' && action === 'inc') {
                        if (current >= maxStock) {
                            return; // Don't increment if already at max
                        }
                        nextQty = Math.min(nextQty, maxStock);
                    }
                    
                    item.quantity = nextQty;
                    localStorage.setItem('reservedPlants', JSON.stringify(list));
                    
                    // Update stock display in real-time
                    const availableStock = getAvailableStock(id);
                    if (availableStock !== null) {
                        updateStockDisplay(id, availableStock);
                        // Update the maxStock for button states
                        const newMaxStock = availableStock;
                        updateQuantityButtonStates(id, item.quantity, newMaxStock);
                    } else {
                        updateQuantityButtonStates(id, item.quantity, maxStock);
                    }
                    
                    // Update inline
                    const qtyEl = document.getElementById(`qty-${id}`);
                    const lineEl = document.getElementById(`line-${id}`);
                    if (qtyEl) qtyEl.value = item.quantity;
                    if (lineEl) lineEl.textContent = `₱${((item.price || 0) * item.quantity).toFixed(2)}`;
                    
                    // Update summary
                    const newTotalQty = list.reduce((s, it) => s + (it.quantity || 1), 0);
                    const newTotalAmt = list.reduce((s, it) => s + (it.price || 0) * (it.quantity || 1), 0);
                    const newDown = list.reduce((s, it) => s + 0.2 * ((it.price || 0) * (it.quantity || 1)), 0);
                    const newFee = list.length > 0 ? 20 : 0;
                    if (summaryCount) summaryCount.textContent = `${newTotalQty}`;
                    const subEl = document.getElementById('summarySubtotal');
                    const feeEl = document.getElementById('summaryFee');
                    const downEl = document.getElementById('summaryDownpayment');
                    if (subEl) subEl.textContent = `₱${newTotalAmt.toFixed(2)}`;
                    if (feeEl) feeEl.textContent = `₱${newFee.toFixed(2)}`;
                    if (downEl) downEl.textContent = `₱${newDown.toFixed(2)}`;
                    if (summaryTotal) summaryTotal.textContent = `₱${(newDown + newFee).toFixed(2)}`;
                });
            });

            // Typable quantity inputs
            document.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('input', function() {
                    const id = this.getAttribute('data-id');
                    const stockAttr = this.getAttribute('data-stock');
                    const maxStock = stockAttr ? parseInt(stockAttr, 10) : null;
                    const list = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    const item = list.find(p => String(p.id) === String(id));
                    if (!item) return;
                    let val = parseInt(this.value, 10);
                    if (isNaN(val) || val < 1) val = 1;
                    
                    // Enforce stock limit
                    if (typeof maxStock === 'number') {
                        if (val > maxStock) {
                            val = maxStock;
                        }
                        val = Math.min(val, maxStock);
                    }
                    
                    item.quantity = val;
                    this.value = val; // Update input field with corrected value
                    localStorage.setItem('reservedPlants', JSON.stringify(list));
                    
                    // Update stock display in real-time
                    const availableStock = getAvailableStock(id);
                    if (availableStock !== null) {
                        updateStockDisplay(id, availableStock);
                        // Update the maxStock for button states
                        const newMaxStock = availableStock;
                        updateQuantityButtonStates(id, item.quantity, newMaxStock);
                    } else {
                        updateQuantityButtonStates(id, item.quantity, maxStock);
                    }
                    
                    const lineEl = document.getElementById(`line-${id}`);
                    if (lineEl) lineEl.textContent = `₱${((item.price || 0) * item.quantity).toFixed(2)}`;
                    
                    // Update summary
                    const newTotalQty = list.reduce((s, it) => s + (it.quantity || 1), 0);
                    const newTotalAmt = list.reduce((s, it) => s + (it.price || 0) * (it.quantity || 1), 0);
                    const newDown = list.reduce((s, it) => s + 0.2 * ((it.price || 0) * (it.quantity || 1)), 0);
                    const newFee = list.length > 0 ? 20 : 0;
                    if (summaryCount) summaryCount.textContent = `${newTotalQty}`;
                    const subEl = document.getElementById('summarySubtotal');
                    const feeEl = document.getElementById('summaryFee');
                    const downEl = document.getElementById('summaryDownpayment');
                    if (subEl) subEl.textContent = `₱${newTotalAmt.toFixed(2)}`;
                    if (feeEl) feeEl.textContent = `₱${newFee.toFixed(2)}`;
                    if (downEl) downEl.textContent = `₱${newDown.toFixed(2)}`;
                    if (summaryTotal) summaryTotal.textContent = `₱${(newTotalAmt + newFee).toFixed(2)}`;
                });
            });
        }

        // Remove one item from reservation
        function removeReservationItem(id){
            const list = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            const next = list.filter(p => String(p.id) !== String(id));
            localStorage.setItem('reservedPlants', JSON.stringify(next));
            
            // Update stock display for all remaining items
            next.forEach(item => {
                const availableStock = getAvailableStock(item.id);
                if (availableStock !== null) {
                    updateStockDisplay(item.id, availableStock);
                }
            });
            
            renderReservations();
        }

        // Helper function to update quantity button states
        function updateQuantityButtonStates(id, currentQuantity, maxStock) {
            const incBtn = document.querySelector(`[data-id="${id}"][data-action="inc"]`);
            const decBtn = document.querySelector(`[data-id="${id}"][data-action="dec"]`);
            
            if (incBtn && typeof maxStock === 'number') {
                if (currentQuantity >= maxStock) {
                    incBtn.disabled = true;
                    incBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    incBtn.classList.remove('hover:bg-gray-100');
                } else {
                    incBtn.disabled = false;
                    incBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    incBtn.classList.add('hover:bg-gray-100');
                }
            }
            
            if (decBtn) {
                if (currentQuantity <= 1) {
                    decBtn.disabled = true;
                    decBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    decBtn.classList.remove('hover:bg-gray-100');
                } else {
                    decBtn.disabled = false;
                    decBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    decBtn.classList.add('hover:bg-gray-100');
                }
            }
        }


        // Initial render
        renderReservations();
    </script>
</body>
</html>

