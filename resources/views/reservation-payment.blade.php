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
            console.log('Reservation payment page loaded');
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
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }
        .modal-content {
            animation: modalSlideIn 0.3s ease-out;
        }
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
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
                        <a href="/shop-plants" class="nav-link text-emerald-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        @include('partials.mobile-search')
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
                <span class="text-gray-900">Reservation Payment</span>
            </nav>
        </div>
    </div>

    <main class="min-h-screen py-6">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header + Stepper -->
            <div class="mb-8 flex items-start justify-between gap-6">
                <div>
                    <a href="/reservation-cart" class="text-md text-gray-500 hover:text-gray-800"><i class="fas fa-angle-left mr-2"></i>Back to Cart</a>
                    <h1 class="text-4xl font-bold text-gray-900 mt-3 mb-2 font-display">Reservation Payment</h1>
                    <p class="text-gray-600">Pay the downpayment to confirm your reservation. We’ll hold your selected plants under your name.</p>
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
                        <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 text-xs flex items-center justify-center">3</span>
                        <span>Review</span>
                    </li>
                </ol>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Payment Details -->
                <section class="lg:col-span-2">
                    <div class="bg-white">
                        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Payment details</h2>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-lock"></i><span>Card is secure</span></div>
                        </div>
                        <div class="p-6">
                            <!-- Tabs mimic -->
                            <div class="flex items-center gap-6 border-b border-gray-200 mb-6">
                                <button class="py-2 border-b-2 border-gray-900 text-gray-900 text-sm font-semibold">GCash</button>
                                <button class="py-2 text-gray-400 text-sm cursor-not-allowed">Other</button>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-6">
                                <!-- Left: QR/Illustration -->
                                <div class="space-y-4">
                                    <div class="h-72 rounded-xl bg-white border border-gray-200 flex items-center justify-center overflow-hidden">
                                        <img src="/images/gcash-qr.jpg" alt="GCash QR Code" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <p class="text-sm text-gray-700">Send downpayment to <span class="font-semibold">63+ 912 252 484</span> (Efres Seedlings). Upload your receipt for faster verification.</p>
                                </div>

                                <!-- Right: Inputs -->
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm text-gray-700 mb-1">GCash name <span class="text-red-500">*</span></label>
                                        <input id="payerName" type="text" placeholder="Juan Dela Cruz" maxlength="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-700 mb-1">Reference number (optional)</label>
                                        <input id="refNumber" type="text" placeholder="XXXXXX" maxlength="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-700 mb-1">Upload receipt image <span class="text-red-500">*</span></label>
                                        <div id="receiptDropzone" class="flex flex-col items-center justify-center w-full h-32 rounded-lg border-2 border-dashed border-gray-300 bg-white text-gray-500 hover:border-emerald-400 transition-colors cursor-pointer relative overflow-hidden">
                                            <div id="uploadContent" class="flex flex-col items-center justify-center">
                                                <i class="fas fa-cloud-upload-alt mb-2"></i>
                                                <p class="text-sm"><span class="font-medium">Click to upload</span> or drag and drop</p>
                                                <p class="text-xs text-gray-400">PNG, JPG up to 5MB</p>
                                            </div>
                                            <div id="imagePreview" class="hidden w-full h-full relative">
                                                <img id="receiptThumb" class="w-full h-full object-contain bg-gray-50" alt="Receipt preview">
                                                <div class="absolute top-2 right-2">
                                                    <button type="button" id="removeImage" class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <input id="receiptImage" type="file" accept="image/*" class="hidden" required>
                                        </div>
                                        <div id="receiptInfo" class="mt-2 hidden">
                                            <p id="receiptName" class="text-xs text-gray-600"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
        
                <!-- Order Summary -->
                <aside class="lg:pl-10 lg:border-l lg:border-gray-500 mt-8">
                    <div class="bg-white">
                        <div class="px-6 py-5 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Payment summary</h3>
                        </div>
                        
                        <!-- Reserved Plants List -->
                        <div id="reservedPlantsList" class="px-6 py-4 border-b border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Reserved Plants</h4>
                            <div id="plantsList" class="space-y-3 max-h-48 overflow-y-auto">
                                <!-- Plants will be dynamically loaded here -->
                            </div>
                        </div>
                        
                        <!-- Financial Summary -->
                        <div class="px-6 py-5 space-y-3">
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Subtotal</span><span id="paymentSubtotal" class="text-gray-900 font-medium">₱0.00</span></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Reservation fee</span><span id="paymentFee" class="text-gray-900 font-medium">₱0.00</span></div>
                            <div class="border-t border-gray-300 my-2"></div>
                            <div class="flex justify-between text-sm"><span class="text-gray-600">Downpayment (20%)</span><span id="paymentDownpayment" class="text-gray-900 font-medium">₱0.00</span></div>
                            <div class="border-t border-gray-500 my-2"></div>
                            <div class="flex justify-between text-base font-semibold"><span class="text-gray-900">Total Amount</span><span id="sumTotal" class="text-emerald-600">₱0.00</span></div>
                        </div>
                        <div class="px-6 pb-6 space-y-3">
                            <button id="confirmBtn" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg transition">Confirm payment</button>
                            <p class="text-xs text-gray-500">We'll verify at the counter. Keep your GCash SMS as proof.</p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- Payment Confirmation Modal -->
    <div id="paymentConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 modal-backdrop hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full modal-content">
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 text-center mb-2">Confirm Payment</h3>
                <p class="text-gray-600 text-center mb-4">Are you sure you want to proceed with this payment? This action cannot be undone.</p>
                <div class="flex space-x-3">
                    <button id="cancelPayment" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button id="confirmPayment" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        Confirm Payment
                    </button>
                </div>
            </div>
        </div>
    </div>

        <!-- Footer -->
        @include('partials.footer')

    <!-- Scripts -->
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

        // Compute totals from reservedPlants (same logic as cart)
        function computeTotals(){
            const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            const subtotal = items.reduce((s, it) => s + (it.price || 0) * (it.quantity || 1), 0);
            const down = subtotal * 0.20;
            const fee = items.length > 0 ? 20 : 0;
            const total = down + fee;
            const el = (id, val) => { const n = document.getElementById(id); if (n) n.textContent = `₱${val.toFixed(2)}`; };
            el('paymentSubtotal', subtotal);
            el('paymentDownpayment', down);
            el('paymentFee', fee);
            el('sumTotal', total);
        }
        computeTotals();

        // Helper function to get correct image source for reservation items
        function getReservationImageSrc(imagePath) {
            if (!imagePath) {
                return '/images/nursery1.jpg'; // Use local fallback instead of external
            }
            
            // Check if it's a public images path (starts with 'images/')
            if (imagePath.startsWith('images/')) {
                return `/${imagePath}`;
            }
            
            // Otherwise, assume it's a storage path
            return `/storage/${imagePath}`;
        }

        // Render reserved plants list
        function renderReservedPlants() {
            const plantsList = document.getElementById('plantsList');
            if (!plantsList) return;
            
            const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            if (items.length === 0) {
                plantsList.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">No plants reserved</p>';
                return;
            }
            
            plantsList.innerHTML = items.map(item => `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="${getReservationImageSrc(item.image)}" 
                                 alt="${item.seed_type}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='/images/nursery1.jpg'">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h5 class="text-sm font-medium text-gray-900 truncate">${item.seed_type}</h5>
                            <p class="text-xs text-gray-600">${item.varieties}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-semibold text-gray-900">${item.quantity || 1}x</span>
                    </div>
                </div>
            `).join('');
        }
        
        // Initialize plants list
        renderReservedPlants();
        
        
        // Debug: Test notification API
        console.log('Testing notification API on payment page...');
        fetch('/api/notifications', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Payment page - Notification API response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Payment page - Notification API response data:', data);
        })
        .catch(error => {
            console.error('Payment page - Notification API error:', error);
        });

        // Receipt image preview
        (function(){
            const drop = document.getElementById('receiptDropzone');
            const input = document.getElementById('receiptImage');
            const uploadContent = document.getElementById('uploadContent');
            const imagePreview = document.getElementById('imagePreview');
            const receiptInfo = document.getElementById('receiptInfo');
            const receiptName = document.getElementById('receiptName');
            const removeBtn = document.getElementById('removeImage');
            
            if (!drop || !input) return;
            
            const handleFiles = (file) => {
                if (!file) { 
                    resetUpload();
                    return; 
                }
                if (!file.type.startsWith('image/')) { 
                    alert('Please upload an image file.'); 
                    return; 
                }
                if (file.size > 5 * 1024 * 1024) { 
                    alert('Please upload an image smaller than 5MB.'); 
                    return; 
                }
                
                const url = URL.createObjectURL(file);
                const img = document.getElementById('receiptThumb');
                if (img) img.src = url;
                if (receiptName) receiptName.textContent = `${file.name} (${Math.round(file.size/1024)} KB)`;
                
                // Show image preview and hide upload content
                if (uploadContent) uploadContent.classList.add('hidden');
                if (imagePreview) imagePreview.classList.remove('hidden');
                if (receiptInfo) receiptInfo.classList.remove('hidden');
            };
            
            const resetUpload = () => {
                if (uploadContent) uploadContent.classList.remove('hidden');
                if (imagePreview) imagePreview.classList.add('hidden');
                if (receiptInfo) receiptInfo.classList.add('hidden');
                if (input) input.value = '';
            };
            
            // Click to upload
            drop.addEventListener('click', (e) => {
                if (e.target !== removeBtn) {
                    input.click();
                }
            });
            
            // File input change
            input.addEventListener('change', function(){
                if (this.files && this.files[0]) handleFiles(this.files[0]);
            });
            
            // Remove image button
            if (removeBtn) {
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    resetUpload();
                });
            }
            
            // Drag and drop events
            ['dragenter','dragover'].forEach(evt => drop.addEventListener(evt, (e) => {
                e.preventDefault(); 
                e.stopPropagation();
                drop.classList.remove('border-gray-300');
                drop.classList.add('border-emerald-400','bg-emerald-50');
            }));
            
            ['dragleave','drop'].forEach(evt => drop.addEventListener(evt, (e) => {
                e.preventDefault(); 
                e.stopPropagation();
                drop.classList.add('border-gray-300');
                drop.classList.remove('border-emerald-400','bg-emerald-50');
            }));
            
            drop.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    input.files = dt.files;
                    handleFiles(dt.files[0]);
                }
            });
        })();

        // Form validation and confirmation modal
        document.getElementById('confirmBtn').addEventListener('click', function() {
            const payerName = document.getElementById('payerName').value.trim();
            const referenceNumber = document.getElementById('refNumber').value.trim();
            const receiptImage = document.getElementById('receiptImage').files[0];
            
            // Validation
            if (!payerName) {
                alert('Please enter your GCash name.');
                document.getElementById('payerName').focus();
                return;
            }
            
            if (payerName.length > 50) {
                alert('GCash name must not exceed 50 characters.');
                document.getElementById('payerName').focus();
                return;
            }
            
            if (referenceNumber.length > 50) {
                alert('Reference number must not exceed 50 characters.');
                document.getElementById('refNumber').focus();
                return;
            }
            
            if (!receiptImage) {
                alert('Please upload your receipt image.');
                return;
            }
            
            // Get reserved plants from localStorage
            const reservedPlants = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            if (reservedPlants.length === 0) {
                alert('No plants reserved. Please add plants to your cart first.');
                return;
            }
            
            // Show confirmation modal
            const modal = document.getElementById('paymentConfirmationModal');
            modal.classList.remove('hidden');
        });

        // Handle modal cancel button
        document.getElementById('cancelPayment').addEventListener('click', function() {
            const modal = document.getElementById('paymentConfirmationModal');
            modal.classList.add('hidden');
        });
        
        // Handle modal close on background click
        document.getElementById('paymentConfirmationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });

        // Handle modal confirm button
        document.getElementById('confirmPayment').addEventListener('click', async function() {
            const payerName = document.getElementById('payerName').value.trim();
            const referenceNumber = document.getElementById('refNumber').value.trim();
            const receiptImage = document.getElementById('receiptImage').files[0];
            
            // Get reserved plants from localStorage
            const reservedPlants = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
            
            // Prepare form data
            const formData = new FormData();
            formData.append('gcash_name', payerName);
            formData.append('reference_number', referenceNumber);
            formData.append('receipt_image', receiptImage);
            formData.append('reserved_plants', JSON.stringify(reservedPlants));
            
            // Debug: Log the data being sent
            console.log('Sending payment data:', {
                gcash_name: payerName,
                reference_number: referenceNumber,
                receipt_image: receiptImage?.name,
                reserved_plants: reservedPlants
            });
            
            try {
                // Show loading state on modal button
                const modalConfirmBtn = document.getElementById('confirmPayment');
                const modalCancelBtn = document.getElementById('cancelPayment');
                const originalModalText = modalConfirmBtn.textContent;
                modalConfirmBtn.textContent = 'Processing...';
                modalConfirmBtn.disabled = true;
                modalCancelBtn.disabled = true;
                
                // Show loading state on main button
                const confirmBtn = document.getElementById('confirmBtn');
                const originalText = confirmBtn.textContent;
                confirmBtn.textContent = 'Processing...';
                confirmBtn.disabled = true;
                
                // Hide modal
                const modal = document.getElementById('paymentConfirmationModal');
                modal.classList.add('hidden');
                
                // Send payment data to API
                const response = await fetch('/api/payments', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin' // Ensure cookies/session are sent
                });
                
                const result = await response.json();
                
                if (result.success) {
                    console.log('Payment successful, redirecting to review page...');
                    // Store payment ID for reference
                    localStorage.setItem('lastPaymentId', result.payment_id);
                    // Flag to show success modal on the review page
                    localStorage.setItem('show_reservation_success', '1');
                    // Clear reserved plants from localStorage
                    localStorage.removeItem('reservedPlants');
                    // Redirect to review page immediately
                    window.location.href = '/reservation-review';
                } else {
                    // Show detailed error message
                    let errorMessage = result.message || 'Unknown error';
                    if (result.errors) {
                        const errorDetails = Object.values(result.errors).flat().join(', ');
                        errorMessage += ': ' + errorDetails;
                    }
                    alert('Payment submission failed: ' + errorMessage);
                }
                
            } catch (error) {
                console.error('Payment submission error:', error);
                alert('Payment submission failed. Please try again.');
            } finally {
                // Reset button states
                confirmBtn.textContent = originalText;
                confirmBtn.disabled = false;
                
                // Reset modal button states
                modalConfirmBtn.textContent = originalModalText;
                modalConfirmBtn.disabled = false;
                modalCancelBtn.disabled = false;
            }
        });

        // Modal no interactive controls needed here anymore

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
    </script>
</body>
</html>


