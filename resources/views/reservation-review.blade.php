<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Reservation Review - Efres Seedlings</title>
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
    <script>
        // Immediate auth state check - no delays
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Reservation review page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            console.log('Current auth check:', {{ auth()->check() ? 'true' : 'false' }});
            console.log('Current user:', {!! json_encode(auth()->user()) !!});
            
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
            
            // Setup logout button
            const logoutBtn = document.getElementById('logoutLink');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Logout button clicked on reservation review page');
                    // Confirm logout action
                    if (confirm('Are you sure you want to logout?')) {
                        handleLogout();
                    }
                });
            }
        });
        
        // Fallback logout function (same as reservation page)
        function handleLogout() {
            // Prevent multiple logout attempts
            if (window.loggingOut) return;
            window.loggingOut = true;
            
            // Show loading state on logout button
            const logoutBtn = document.getElementById('logoutLink');
            if (logoutBtn) {
                const originalContent = logoutBtn.innerHTML;
                logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin w-5 mr-3"></i><span class="text-sm font-medium">Logging out...</span>';
                logoutBtn.disabled = true;
            }
            
            // Clear client-side storage immediately
            try {
                localStorage.clear();
                sessionStorage.clear();
            } catch (e) {
                console.log('Storage clear failed:', e);
            }
            
            // Send logout request but don't wait for it
            fetch('/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                keepalive: true,
                body: JSON.stringify({})
            }).catch(() => {
                // Silent fail - we're redirecting anyway
            });
            
            // Immediate redirect for better user experience
            setTimeout(() => {
                window.location.replace('/');
            }, 100);
        }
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
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-verified {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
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

                    <!-- Reservation icon/link -->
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
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2 rounded-full hover:bg-gray-50">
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

    <!-- Breadcrumb -->
    <div class="bg-gray-50 py-4">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="/shop-plants" class="text-gray-500 hover:text-emerald-600">Plants</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="/reservation-cart" class="text-gray-500 hover:text-emerald-600">Your Cart</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="/reservation-payment" class="text-gray-500 hover:text-emerald-600">Payment</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900">Review</span>
            </nav>
        </div>
    </div>

    <main class="min-h-screen py-6">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header + Stepper -->
            <div class="mb-6 flex items-start justify-between gap-6">
                <div>
                    <a href="/shop-plants" class="text-md text-gray-500 hover:text-gray-800"><i class="fas fa-angle-left mr-2"></i>Back to Plants</a>
                    <h1 class="text-4xl font-bold text-gray-900 mt-3 mb-2 font-display">Reservation Review</h1>
                    <p class="text-gray-600">Review your payment status and reserved plants</p>
                </div>
                <ol class="hidden md:flex items-center text-sm text-gray-600 bg-white border border-gray-200 rounded-xl px-4 py-3 shadow-sm">
                    <li class="flex items-center gap-2 pr-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center">1</span>
                        <span>Cart</span>
                    </li>
                    <span class="w-8 h-px bg-gray-200 mx-2"></span>
                    <li class="flex items-center gap-2 pr-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center">2</span>
                        <span>Payment</span>
                    </li>
                    <span class="w-8 h-px bg-gray-200 mx-2"></span>
                    <li class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center">3</span>
                        <span>Review</span>
                    </li>
                </ol>
            </div>

            <!-- Order Confirmation Banner -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-4">
                    <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Your reservation is Pending.</h2>
                <p class="text-gray-600">Efres Seedlings will start working on this right away. We'll email you as soon as it's ready for pickup.</p>
            </div>

            <!-- Order Progress Tracker -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 mb-8">
                <div class="flex items-center justify-center space-x-8">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-emerald-600 text-white rounded-full flex items-center justify-center text-sm font-semibold">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="ml-3 text-center">
                            <p class="text-sm font-semibold text-gray-900">Plant Reserved</p>
                            <p class="text-xs text-gray-600" id="orderDate">on Sep 27</p>
                        </div>
                    </div>
                    <div class="w-12 h-0.5 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 border-2 bg-gray-200 border-gray-300 rounded-full flex items-center justify-center text-sm font-semibold text-gray-400">
                            2
                        </div>
                        <div class="ml-3 text-center">
                            <p class="text-sm font-semibold text-gray-900">Wait for Email Confirmation</p>
                            <p class="text-xs text-gray-600">within 24 hours</p>
                        </div>
                    </div>
                    <div class="w-12 h-0.5 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 border-2 bg-gray-200 border-gray-300 rounded-full flex items-center justify-center text-sm font-semibold text-gray-400">
                            3
                        </div>
                        <div class="ml-3 text-center">
                            <p class="text-sm font-semibold text-gray-900">Pick Up at Site</p>
                            <p class="text-xs text-gray-600">Expected date</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View Order Button -->
            <div class="text-center mb-8">
                <a href="/reservation" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                    View your reservation
                 </a>
            </div>

            <!-- Delivery Information -->
            <div class="text-center mb-8">
                <p class="text-sm text-gray-600">
                    Pickup times are estimated. If you're experiencing difficulty with this reservation, please 
                    <a href="#" class="underline">contact the seller</a>. 
                    <a href="#" class="underline">See more info</a>.
                </p>
            </div>

            <!-- Order Details -->
            <div class="bg-white rounded-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Reservation details</h3>
    
                
                <!-- Reserved Plants List -->
                <div id="reservedPlantsList" class="space-y-4">
                    <!-- Plants will be dynamically loaded here -->
                </div>
            </div>
        </div>
    </main>

    <!-- Success Modal shown after redirect from payment -->
    <div id="postPaymentSuccessModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 bg-emerald-100 rounded-full mx-auto mb-4">
                    <i class="fas fa-check text-emerald-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 text-center mb-2">Payment Confirmed!</h3>
                <p class="text-gray-600 text-center mb-1">Your reservation has been submitted.</p>
                <p class="text-gray-500 text-center text-sm">We'll verify your payment and contact you soon.</p>
            </div>
        </div>
    </div>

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

        // Load payment data from database
        async function loadPaymentData() {
            try {
                const lastPaymentId = localStorage.getItem('lastPaymentId');
                console.log('Loading payment data for ID:', lastPaymentId);
                console.log('Auth state on review page:', window.initialAuthState);
                
                if (!lastPaymentId) {
                    console.log('No payment ID found, trying to load from localStorage fallback');
                    // Try to load from localStorage as fallback
                    renderReservedPlants();
                    return;
                }
                
                const response = await fetch(`/api/payments/${lastPaymentId}`, {
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });
                
                console.log('Payment API response status:', response.status);
                const result = await response.json();
                console.log('Payment API response:', result);
                
                if (result.success && result.data) {
                    const payment = result.data;
                    
                    // Update order date
                    const date = new Date(payment.created_at);
                    const day = date.getDate();
                    const month = date.toLocaleDateString('en-US', { month: 'short' });
                    const orderDateEl = document.getElementById('orderDate');
                    if (orderDateEl) {
                        orderDateEl.textContent = `on ${month} ${day}`;
                    }
                    
                    // Render reserved plants from database
                    renderReservedPlantsFromDatabase(payment.reserved_plants || []);
                } else {
                    console.log('Payment API failed, trying localStorage fallback');
                    renderReservedPlants();
                }
            } catch (error) {
                console.error('Error loading payment data:', error);
                console.log('Falling back to localStorage data');
                renderReservedPlants();
            }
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

        // Backfill missing image/batch/type from Plant API when not present on item
        async function ensureReservationItemDetails(items) {
            const updated = await Promise.all((items || []).map(async (it) => {
                try {
                    if (it && (!it.image || !it.batch_number || !it.seed_type) && it.id) {
                        const res = await fetch(`/api/plants/${it.id}`);
                        const data = await res.json();
                        const plant = data && (data.plant || data.data || {});
                        return {
                            ...it,
                            image: it.image || plant.image || it.image,
                            batch_number: it.batch_number || plant.batch_number || it.batch_number,
                            seed_type: it.seed_type || plant.seed_type || it.seed_type,
                            varieties: it.varieties || plant.varieties || it.varieties,
                        };
                    }
                } catch (_) { /* ignore */ }
                return it;
            }));
            return updated;
        }

        // Render reserved plants from database
        async function renderReservedPlantsFromDatabase(items) {
            const plantsList = document.getElementById('reservedPlantsList');
            if (!plantsList) return;
            
            if (items.length === 0) {
                plantsList.innerHTML = `
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-seedling text-gray-400 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No plants reserved</h3>
                        <p class="text-gray-600 mb-4">You haven't reserved any plants yet.</p>
                        <a href="/shop-plants" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            <i class="fas fa-seedling mr-2"></i>Browse Plants
                        </a>
                    </div>
                `;
                return;
            }
            
            // Backfill any missing details
            items = await ensureReservationItemDetails(items);

            // Calculate totals for all plants combined
            const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const downpayment = subtotal * 0.20;
            const reservationFee = 20.00;
            const totalAmount = downpayment + reservationFee;
            
            // Render all plants in a single container
            plantsList.innerHTML = `
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <!-- Plants List -->
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Reserved Plants</h4>
                        <div class="space-y-4">
                            ${items.map(item => `
                                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                                    <!-- Plant Image -->
                                    <div class="w-20 h-20 bg-gray-100 flex-shrink-0 rounded-lg overflow-hidden">
                                        <img src="${getReservationImageSrc(item.image)}" 
                                             alt="${item.seed_type}" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=400&fit=crop&crop=center'">
                                    </div>
                                    
                                    <!-- Plant Details -->
                                    <div class="flex-1">
                                        <h5 class="font-semibold text-gray-900">${item.seed_type} ${item.varieties ? '· ' + item.varieties : ''}</h5>
                                        <p class="text-sm text-gray-600">Batch: ${item.batch_number || 'N/A'}</p>
                                        <p class="text-sm text-gray-600">Quantity: ${item.quantity || 1}${(item.quantity || 1) > 1 ? ' pcs' : ''}</p>
                                    </div>
                                    
                                    <!-- Price -->
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">₱${((item.price || 0) * (item.quantity || 1)).toFixed(2)}</p>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    
                    <!-- Pickup Location and Payment Summary -->
                    <div class="border-t border-gray-200 p-6">
                        <div class="grid grid-cols-2 gap-8">
                            <!-- Pickup Location -->
                            <div>
                                <h5 class="font-semibold text-gray-900 mb-3">Pickup Location</h5>
                                <div class="text-sm text-gray-600">
                                    <p>Efres Seedlings</p>
                                    <p>Cawa-cawa Purok 9</p>
                                    <p>Catalunan Pequeno, Davao City</p>
                                    <p>Philippines</p>
                                </div>
                            </div>
                            
                            <!-- Payment Summary -->
                            <div>
                                <h5 class="font-semibold text-gray-900 mb-3">Paid with GCash</h5>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subtotal</span>
                                        <span class="font-semibold">₱${subtotal.toFixed(2)}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Reservation fee</span>
                                        <span class="font-semibold">₱${reservationFee.toFixed(2)}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Downpayment (20%)</span>
                                        <span class="font-semibold">₱${downpayment.toFixed(2)}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total -->
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-900">Total Payment</span>
                                <span class="font-bold text-lg text-gray-900">₱${totalAmount.toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Fallback function for localStorage (for backward compatibility)
        function renderReservedPlants() {
            const plantsList = document.getElementById('reservedPlantsList');
            if (!plantsList) return;
            
            const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            renderReservedPlantsFromDatabase(items);
        }
        
        // Initialize payment data (which will also render plants)
        loadPaymentData();
        
        // Debug: Check authentication state
        console.log('Debug: Checking authentication state...');
        fetch('/check-auth', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            console.log('Auth check response:', data);
        })
        .catch(error => {
            console.error('Auth check error:', error);
        });
        
        // Debug: Test notification API
        console.log('Testing notification API...');
        fetch('/api/notifications', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Notification API response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Notification API response data:', data);
        })
        .catch(error => {
            console.error('Notification API error:', error);
        });

        // Show success modal if coming from payment
        (function(){
            try {
                if (localStorage.getItem('show_reservation_success') === '1') {
                    localStorage.removeItem('show_reservation_success');
                    const modal = document.getElementById('postPaymentSuccessModal');
                    if (modal) {
                        modal.classList.remove('hidden');
                        setTimeout(() => { modal.classList.add('hidden'); }, 2200);
                    }
                }
            } catch (e) {}
        })();

        // Authentication toggle
        (function() {
            try {
                const token = localStorage.getItem('auth_token');
                const link = document.getElementById('authLink');
                const text = document.getElementById('authText');
                const icon = document.getElementById('authIcon');
                const accountMenu = document.getElementById('accountMenuContainer');
                const logoutBtn = document.getElementById('logoutLink');
                if (token) {
                    if (link) link.classList.add('hidden');
                    if (accountMenu) accountMenu.classList.remove('hidden');
                    if (logoutBtn) {
                        logoutBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            localStorage.removeItem('auth_token');
                            localStorage.removeItem('user_type');
                            localStorage.removeItem('user_data');
                            window.location.href = '/';
                        });
                    }
                } else {
                    if (link) link.classList.remove('hidden');
                    if (text) text.textContent = 'LOGIN';
                    if (icon) { icon.classList.remove('fa-sign-out-alt'); icon.classList.add('fa-user'); }
                    if (accountMenu) accountMenu.classList.add('hidden');
                }

                // Update reservation count on page load
                updateReservationCount();
                updateCartCount();

                // Listen for storage changes to update count across tabs
                window.addEventListener('storage', function(e) {
                    if (e.key === 'reservedPlants') {
                        updateCartCount();
                    }
                });

            } catch (e) {}
        })();

        // Function to update reservation count
        async function updateReservationCount() {
            try {
                console.log('Updating reservation count...');
                const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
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
    </script>
</body>
</html>
