<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>My Reservations - Efres Seedlings</title>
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
    <!-- Auth handler disabled for this page to prevent conflicts -->
    <!-- <script src="/js/auth-handler.js"></script> -->
    <script>
        // Immediate auth state check - no delays
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Reservation page loaded');
            console.log('Initial auth state:', window.initialAuthState);
            
            // Check if elements exist
            const accountMenu = document.getElementById('accountMenuContainer');
            const logoutBtn = document.getElementById('logoutBtn');
            console.log('Account menu element:', accountMenu);
            console.log('Logout button element:', logoutBtn);
            
            // Immediate auth state check based on server state
            if (window.initialAuthState && window.initialAuthState.authenticated) {
                console.log('User is authenticated - showing account menu immediately');
                // Hide login button
                const authLink = document.getElementById('authLink');
                if (authLink) {
                    authLink.style.display = 'none';
                }
                // Show account menu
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
                // Show login button
                const authLink = document.getElementById('authLink');
                if (authLink) {
                    authLink.style.display = 'flex';
                }
                // Hide account menu
                if (accountMenu) {
                    accountMenu.classList.add('hidden');
                    accountMenu.style.display = 'none';
                }
            }
            
            // Ensure logout button is properly set up
            if (logoutBtn) {
                console.log('Logout button found, ensuring event listener is set up');
                // Remove any existing listeners to avoid duplicates
                const newLogoutBtn = logoutBtn.cloneNode(true);
                logoutBtn.parentNode.replaceChild(newLogoutBtn, logoutBtn);
                
                newLogoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Logout button clicked on reservation page');
                    // Confirm logout action
                    if (confirm('Are you sure you want to logout?')) {
                        handleLogout();
                    }
                });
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
        .status-claimed {
            background-color: #e0f2fe;
            color: #075985;
        }
        .status-rejected {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .underline-animation {
            position: relative;
        }
        .underline-animation::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #059669;
            transition: width 0.3s ease-out;
        }
        .underline-animation:hover::after {
            width: 100%;
        }
        .reservation-card {
            transition: all 0.3s ease;
        }
        .reservation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .progress-step {
            transition: all 0.3s ease;
        }
        .progress-step.active {
            transform: scale(1.05);
        }
        @media (max-width: 768px) {
            .progress-tracker {
                flex-direction: column;
                space-y: 4;
            }
            .progress-step {
                margin-bottom: 1rem;
            }
            .reservation-header {
                flex-direction: column;
                align-items: flex-start;
                space-y: 2;
            }
        }
    </style>
</head>
<body class="bg-gray-50">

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
                    <a href="/reservation" class="flex items-center space-x-2 text-emerald-600 transition-all duration-200 relative">
                        <i class="fas fa-shopping-bag text-xl transition-transform duration-200"></i>
                        <span class="font-medium text-medium tracking-normal font-semibold">RESERVATION</span>
                        <span id="reservationCount" class="absolute -top-2 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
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
                            <i class="fas fa-chevron-down text-normal dropdown-arrow"></i>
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
                            <button id="logoutBtn" class="w-full text-left flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors">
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


    <!-- Main Content -->
    <main class="min-h-screen py-8">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2 font-display">My Reservations</h1>
                        <p class="text-gray-600">Track your plant reservations and their current status</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <div class="flex items-center space-x-4">
                            <label for="statusFilter" class="text-sm font-medium text-gray-700">Filter by status:</label>
                            <select id="statusFilter" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                                <option value="all">All Reservations</option>
                                <option value="pending">Pending</option>
                                <option value="verified">Confirmed</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            <a href="/reservation-cart" class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                My Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reservations List -->
            <div id="reservationsContainer" class="space-y-6">
                <!-- Loading state -->
                <div id="loadingState" class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 rounded-full mb-4">
                        <i class="fas fa-spinner fa-spin text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Loading your reservations...</h3>
                    <p class="text-gray-600">Please wait while we fetch your reservation data.</p>
                </div>

                <!-- Empty state -->
                <div id="emptyState" class="text-center py-12 hidden">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-calendar-times text-gray-400 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-2">No reservations yet</h3>
                    <p class="text-gray-600 mb-6 text-lg">You haven't made any plant reservations yet.</p>
                    <a href="/shop-plants" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-seedling mr-2"></i>Browse Plants
                    </a>
                </div>

                <!-- Reservations will be dynamically loaded here -->
                <div id="reservationsList" class="space-y-6">
                    <!-- Dynamic content -->
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="flex items-center justify-between mt-8 hidden">
                    <div class="flex items-center text-sm text-gray-700">
                        <span id="paginationInfo">Showing 1-5 of 10 reservations</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button id="prevPage" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-1"></i>Previous
                        </button>
                        <div id="pageNumbers" class="flex items-center space-x-1">
                            <!-- Page numbers will be dynamically generated -->
                        </div>
                        <button id="nextPage" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            Next<i class="fas fa-chevron-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Status Update Modal -->
    <div id="statusUpdateBackdrop" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-[1000]">
        <div class="bg-white w-full max-w-md mx-4 rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center mr-3">
                    <i class="fas fa-bell text-emerald-600"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Reservation Update</h3>
            </div>
            <div class="px-6 py-4" id="statusUpdateBody">
                <!-- Filled by JS: list of changed reservations -->
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                <button id="statusUpdateClose" class="px-4 py-2 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700">Got it</button>
            </div>
        </div>
    </div>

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

        // Global variables for pagination
        let allReservations = [];
        let filteredReservations = [];
        let currentPage = 1;
        const itemsPerPage = 3;

        // Load user reservations from database
        async function loadReservations() {
            try {
                console.log('Loading reservations...');
                // Always call using session auth (web guard)
                const response = await fetch('/api/user/payments', { credentials: 'same-origin' });
                console.log('Response status:', response.status);
                console.log('Response ok:', response.ok);
                
                const result = await response.json();
                console.log('API response:', result);
                
                if (result.success && result.data) {
                    const previousSnapshot = getLastSeenStatuses();
                    allReservations = result.data;
                    // Sort by creation date (newest first)
                    allReservations.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                    filteredReservations = [...allReservations];
                    currentPage = 1;
                    renderReservations();

                    // After rendering, detect changes and possibly show modal
                    const changes = diffReservationStatuses(previousSnapshot, allReservations);
                    if (changes.length > 0) {
                        showStatusUpdateModal(changes);
                    }

                    // Save the latest statuses as snapshot
                    saveLastSeenStatuses(allReservations);
                } else {
                    console.log('No data received or success=false');
                    showEmptyState();
                }
            } catch (error) {
                console.error('Error loading reservations:', error);
                console.error('Error details:', error.message);
                showEmptyState();
            }
        }

        // Render reservations with modern design and pagination
        function renderReservations() {
            const loadingState = document.getElementById('loadingState');
            const emptyState = document.getElementById('emptyState');
            const reservationsList = document.getElementById('reservationsList');
            const paginationContainer = document.getElementById('paginationContainer');
            
            if (loadingState) loadingState.classList.add('hidden');
            
            if (!filteredReservations || filteredReservations.length === 0) {
                showEmptyState();
                if (paginationContainer) paginationContainer.classList.add('hidden');
                return;
            }
            
            if (emptyState) emptyState.classList.add('hidden');
            
            // Calculate pagination
            const totalPages = Math.ceil(filteredReservations.length / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const currentReservations = filteredReservations.slice(startIndex, endIndex);
            
            // Render current page reservations
            const reservationsHTML = currentReservations.map(reservation => {
                const status = reservation.status;
                const statusConfig = getStatusConfig(status);
                const createdDate = new Date(reservation.created_at);
                const formattedDate = createdDate.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
                const formattedId = String(reservation.id || '').toString().padStart(6, '0');
                const displayCode = (reservation.reservation_code || '').toString().trim() || formattedId;
                const today = new Date();
                // Determine readiness based on expected_date of any reserved plant
                const isReadyForPickup = Array.isArray(reservation.reserved_plants)
                    && reservation.reserved_plants.some(function(p){
                        if (!p || !p.expected_date) return false;
                        const d = new Date(p.expected_date);
                        if (isNaN(d.getTime())) return false;
                        // Compare by date only
                        const dd = new Date(d.getFullYear(), d.getMonth(), d.getDate());
                        const td = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                        return dd.getTime() <= td.getTime();
                    });
                
                // Compute the earliest expected date across reserved plants (used when not yet ready)
                let expectedDateText = 'Expected: TBD';
                if (!isReadyForPickup && Array.isArray(reservation.reserved_plants)) {
                    const expectedDates = reservation.reserved_plants
                        .map(p => p && p.expected_date)
                        .filter(Boolean)
                            .map(date => new Date(date))
                        .filter(d => !isNaN(d.getTime()))
                            .sort((a, b) => a.getTime() - b.getTime());
                        
                        if (expectedDates.length > 0) {
                            const earliestDate = expectedDates[0];
                            expectedDateText = `Expected: ${earliestDate.toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'short', 
                                day: 'numeric' 
                            })}`;
                    }
                }
                
                const isClaimed = status === 'claimed';
                return `
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow reservation-card">
                        <!-- Reservation Header -->
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                            <div class="flex items-center justify-between reservation-header">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-gray-500"></i>
                                        <span class="text-sm font-medium text-gray-700">Reservation #${displayCode}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clock text-gray-500"></i>
                                        <span class="text-sm text-gray-600">${formattedDate}</span>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="status-badge ${statusConfig.class}">
                                        <i class="${statusConfig.icon} mr-2"></i>
                                        ${statusConfig.text}
                                    </span>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-gray-900">₱${parseFloat(reservation.total_amount).toFixed(2)}</div>
                                        <div class="text-xs text-gray-500">Total Amount</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Progress Tracker -->
                        <div class="px-6 py-4 bg-white">
                            <div class="flex items-center justify-center space-x-8 progress-tracker">
                                <div class="flex items-center progress-step ${status === 'verified' || status === 'claimed' ? 'active' : ''}">
                                    <div class="w-8 h-8 ${status === 'verified' || status === 'claimed' ? 'bg-emerald-600' : 'bg-emerald-600'} text-white rounded-full flex items-center justify-center text-sm font-semibold">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="ml-3 text-center">
                                        <p class="text-sm font-semibold text-gray-900">Payment ${status === 'verified' || status === 'claimed' ? 'Verified' : 'Submitted'}</p>
                                        <p class="text-xs text-gray-600">${formattedDate}</p>
                                    </div>
                                </div>
                                <div class="w-12 h-0.5 ${status === 'verified' || status === 'claimed' ? 'bg-emerald-600' : 'bg-gray-300'} hidden md:block"></div>
                                <div class="flex items-center progress-step ${status === 'verified' || status === 'claimed' ? 'active' : ''}">
                                    <div class="w-8 h-8 ${status === 'verified' || status === 'claimed' ? 'bg-emerald-600' : 'bg-gray-200'} ${status === 'verified' || status === 'claimed' ? 'text-white' : 'text-gray-400'} rounded-full flex items-center justify-center text-sm font-semibold">
                                        <i class="fas fa-seedling"></i>
                                    </div>
                                    <div class="ml-3 text-center">
                                        <p class="text-sm font-semibold text-gray-900">Plants Reserved</p>
                                        <p class="text-xs text-gray-600">${status === 'verified' || status === 'claimed' ? 'Confirmed' : 'Pending'}</p>
                                    </div>
                                </div>
                                <div class="w-12 h-0.5 ${isReadyForPickup || isClaimed ? 'bg-emerald-600' : 'bg-gray-300'} hidden md:block"></div>
                                <div class="flex items-center progress-step ${isReadyForPickup || isClaimed ? 'active' : ''}">
                                    <div class="w-8 h-8 ${isReadyForPickup || isClaimed ? 'bg-emerald-600' : 'bg-gray-200'} ${isReadyForPickup || isClaimed ? 'text-white' : 'text-gray-400'} rounded-full flex items-center justify-center text-sm font-semibold">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="ml-3 text-center">
                                        <p class="text-sm font-semibold text-gray-900">Ready for Pickup</p>
                                        <p class="text-xs text-gray-600">${isClaimed ? 'Claimed' : (isReadyForPickup ? 'Available' : expectedDateText)}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reserved Plants -->
                        <div class="px-6 py-4 border-t border-gray-100">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Reserved Plants</h4>
                            <div class="space-y-3">
                                ${renderReservedPlants(reservation.reserved_plants || [])}
                            </div>
                        </div>
                        
                        <!-- Payment Details -->
                        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <h5 class="font-semibold text-gray-900 mb-2">Payment Method</h5>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-mobile-alt text-emerald-600"></i>
                                        <span class="text-sm text-gray-700">GCash</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1">Paid by: ${reservation.gcash_name}</p>
                                    ${reservation.reference_number ? `<p class="text-xs text-gray-600">Ref: ${reservation.reference_number}</p>` : ''}
                                </div>
                                <div>
                                    <h5 class="font-semibold text-gray-900 mb-2">Pickup Location</h5>
                                    <div class="text-sm text-gray-700">
                                        <p>Efres Seedlings</p>
                                        <p>Cawa-cawa Purok 9</p>
                                        <p>Catalunan Pequeno, Davao City</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="px-6 py-4 border-t border-gray-100 bg-white">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    ${getStatusMessage(status, reservation)}
                                </div>
                                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                                    ${status === 'verified' || status === 'claimed' ? `
                                        <button onclick="downloadReceipt(${reservation.id})" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                            <i class="fas fa-download mr-2"></i>Download Receipt
                                        </button>
                                        <button onclick="getDirections()" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition">
                                            <i class="fas fa-map-marker-alt mr-2"></i>Get Directions
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
            
            if (reservationsList) {
                reservationsList.innerHTML = reservationsHTML;
            }

            // Render pagination
            renderPagination(totalPages);
        }

        // Render pagination controls
        function renderPagination(totalPages) {
            const paginationContainer = document.getElementById('paginationContainer');
            const paginationInfo = document.getElementById('paginationInfo');
            const prevButton = document.getElementById('prevPage');
            const nextButton = document.getElementById('nextPage');
            const pageNumbers = document.getElementById('pageNumbers');

            if (!paginationContainer) return;

            if (totalPages <= 1) {
                paginationContainer.classList.add('hidden');
                return;
            }

            paginationContainer.classList.remove('hidden');

            // Update pagination info
            const startItem = (currentPage - 1) * itemsPerPage + 1;
            const endItem = Math.min(currentPage * itemsPerPage, filteredReservations.length);
            if (paginationInfo) {
                paginationInfo.textContent = `Showing ${startItem}-${endItem} of ${filteredReservations.length} reservations`;
            }

            // Update prev/next buttons
            if (prevButton) {
                prevButton.disabled = currentPage === 1;
            }
            if (nextButton) {
                nextButton.disabled = currentPage === totalPages;
            }

            // Generate page numbers
            if (pageNumbers) {
                let pageHTML = '';
                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }

                // First page
                if (startPage > 1) {
                    pageHTML += `<button onclick="goToPage(1)" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">1</button>`;
                    if (startPage > 2) {
                        pageHTML += `<span class="px-2 text-gray-500">...</span>`;
                    }
                }

                // Page numbers
                for (let i = startPage; i <= endPage; i++) {
                    const isActive = i === currentPage;
                    pageHTML += `<button onclick="goToPage(${i})" class="px-3 py-2 text-sm font-medium ${isActive ? 'text-white bg-emerald-600 border-emerald-600' : 'text-gray-500 bg-white border-gray-300'} border rounded-lg hover:bg-gray-50">${i}</button>`;
                }

                // Last page
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        pageHTML += `<span class="px-2 text-gray-500">...</span>`;
                    }
                    pageHTML += `<button onclick="goToPage(${totalPages})" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">${totalPages}</button>`;
                }

                pageNumbers.innerHTML = pageHTML;
            }
        }

        // Go to specific page
        function goToPage(page) {
            const totalPages = Math.ceil(filteredReservations.length / itemsPerPage);
            if (page >= 1 && page <= totalPages) {
                currentPage = page;
                renderReservations();
            }
        }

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

        // Render individual reserved plants
        function renderReservedPlants(plants) {
            if (!plants || plants.length === 0) {
                return '<p class="text-sm text-gray-500">No plants reserved</p>';
            }
            
            return plants.map(plant => `
                <div class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="${getReservationImageSrc(plant.image)}" 
                                 alt="${plant.seed_type}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='/images/nursery1.jpg'">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h5 class="text-sm font-medium text-gray-900 truncate">${plant.seed_type}</h5>
                            <p class="text-xs text-gray-600">${plant.varieties || 'Standard variety'}</p>
                            ${(() => {
                                const alive = (plant.stock ?? plant.display_stock);
                                return (alive || alive === 0) 
                                    ? `<p class=\"text-[14px] text-emerald-700 mt-0.5\">Alive in batch: <span class=\"font-semibold\">${alive}</span></p>`
                                    : '';
                            })()}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-gray-900">${plant.quantity || 1}x</div>
                        <div class="text-xs text-gray-600">₱${parseFloat(plant.price || 0).toFixed(2)} each</div>
                    </div>
                </div>
            `).join('');
        }

        // Get status configuration
        function getStatusConfig(status) {
            const configs = {
                'pending': {
                    class: 'status-pending',
                    icon: 'fas fa-clock',
                    text: 'PENDING'
                },
                'verified': {
                    class: 'status-verified',
                    icon: 'fas fa-check-circle',
                    text: 'VERIFIED'
                },
                'claimed': {
                    class: 'status-claimed',
                    icon: 'fas fa-check-double',
                    text: 'CLAIMED'
                },
                'rejected': {
                    class: 'status-rejected',
                    icon: 'fas fa-times-circle',
                    text: 'REJECTED'
                }
            };
            return configs[status] || configs['pending'];
        }

        // Get status message
        function getStatusMessage(status, reservation = null) {
            const messages = {
                'pending': 'Your payment is being reviewed. We\'ll notify you once verified.',
                'verified': 'Your reservation is confirmed! You can now pick up your plants.',
                'claimed': 'Your reservation has been picked up and marked as fully paid. Thank you!',
                'rejected': 'Your payment was rejected. Please contact support for assistance.'
            };
            
            // If status is verified, check if plants are actually ready for pickup
            if (status === 'verified' && reservation && Array.isArray(reservation.reserved_plants)) {
                const today = new Date();
                const isReadyForPickup = reservation.reserved_plants.some(function(p){
                    if (!p || !p.expected_date) return false;
                    const d = new Date(p.expected_date);
                    if (isNaN(d.getTime())) return false;
                    // Compare by date only
                    const dd = new Date(d.getFullYear(), d.getMonth(), d.getDate());
                    const td = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                    return dd.getTime() <= td.getTime();
                });
                
                if (!isReadyForPickup) {
                    // Check if there are any "Not Available" plants with expected dates
                    const notAvailablePlants = reservation.reserved_plants.filter(p => p && p.status && p.status.toLowerCase() !== 'available');
                    if (notAvailablePlants.length > 0) {
                        const expectedDates = notAvailablePlants
                            .map(p => p.expected_date)
                            .filter(date => date)
                            .map(date => new Date(date))
                            .filter(date => !isNaN(date.getTime()))
                            .sort((a, b) => a.getTime() - b.getTime());
                        
                        if (expectedDates.length > 0) {
                            const earliestDate = expectedDates[0];
                            const formattedDate = earliestDate.toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            });
                            return `Your reservation is confirmed! Your plants will be ready for pickup on ${formattedDate}.`;
                        }
                    }
                    return 'Your reservation is confirmed! We\'ll notify you when your plants are ready for pickup.';
                }
            }
            
            return messages[status] || messages['pending'];
        }

        // Show empty state
        function showEmptyState() {
            const loadingState = document.getElementById('loadingState');
            const emptyState = document.getElementById('emptyState');
            
            if (loadingState) loadingState.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
        }

        // Load logo as data URL so it appears in downloaded HTML (works offline)
        async function getLogoDataUrl() {
            try {
                const response = await fetch('/images/logo.png', { cache: 'no-store' });
                if (!response.ok) return '';
                const blob = await response.blob();
                return await new Promise(function(resolve) {
                    const reader = new FileReader();
                    reader.onloadend = function() { resolve(reader.result || ''); };
                    reader.readAsDataURL(blob);
                });
            } catch (_) { return ''; }
        }

        // Download receipt functionality
        async function downloadReceipt(reservationId) {
            try {
                // Find the reservation data
                const reservation = allReservations.find(r => r.id === reservationId);
                if (!reservation) {
                    alert('Reservation not found');
                    return;
                }

                // Create receipt content
                const logoDataUrl = await getLogoDataUrl();
                const receiptContent = generateReceiptContent(reservation, logoDataUrl);
                
                // Create and download the receipt
                const blob = new Blob([receiptContent], { type: 'text/html' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `receipt-${reservationId}-${new Date().toISOString().split('T')[0]}.html`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
            } catch (error) {
                console.error('Error downloading receipt:', error);
                alert('Failed to download receipt. Please try again.');
            }
        }

        // Generate receipt content
        function generateReceiptContent(reservation, logoDataUrl) {
            const date = new Date(reservation.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            const formattedId = String(reservation.id || '').toString().padStart(6, '0');

            const plantsList = (reservation.reserved_plants || []).map(plant => 
                `<tr>
                    <td>${plant.seed_type} ${plant.varieties ? '(' + plant.varieties + ')' : ''}</td>
                    <td>${plant.quantity || 1}</td>
                    <td>₱${parseFloat(plant.price || 0).toFixed(2)}</td>
                    <td>₱${(parseFloat(plant.price || 0) * (plant.quantity || 1)).toFixed(2)}</td>
                </tr>`
            ).join('');

            return `
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Reservation #${reservation.id}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f9f9f9; }
        .receipt { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px solid #059669; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px; }
        .logo img { height: 40px; width: auto; display: inline-block; }
        .brand { font-size: 24px; font-weight: bold; color: #059669; margin-left: 10px; }
        .company-info { color: #666; font-size: 14px; }
        .receipt-title { font-size: 20px; font-weight: bold; margin: 20px 0; color: #333; }
        .receipt-info { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; }
        .info-left { text-align: left; }
        .info-right { text-align: right; }
        .info-row { font-size: 16px; color: #111827; line-height: 1.35; }
        .info-label { font-weight: 700; color: #1f2937; margin-right: 6px; }
        .info-value { font-weight: 600; color: #111827; }
        .info-id { font-variant-numeric: tabular-nums; letter-spacing: 0.5px; }
        .info-date { font-size: 15px; color: #374151; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: bold; color: #333; }
        .total-section { margin-top: 20px; padding-top: 20px; border-top: 2px solid #059669; }
        .total-row { display: flex; justify-content: space-between; margin: 8px 0; }
        .total-label { font-weight: bold; }
        .grand-total { font-size: 18px; font-weight: bold; color: #059669; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-verified { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
    </style>
    </head>
<body>
    <div class="receipt">
        <div class="header">
            <div class="logo">
                ${logoDataUrl ? `<img src="${logoDataUrl}" alt="Efres Seedlings Logo">` : ''}
                <span class="brand">Efres Seedlings</span>
            </div>
            <div class="company-info">
                Cawa-cawa Purok 9, Catalunan Pequeno, Davao City<br>
                Phone: +63 9510366119<br>
                Email: efresseedlings@gmail.com
            </div>
        </div>
        
        <div class="receipt-title">Plant Reservation Receipt</div>
        
        <div class="receipt-info">
            <div class="info-left">
                <div class="info-row"><span class="info-label">Receipt #:</span><span class="info-value info-id">${formattedId}</span></div>
            </div>
            <div class="info-right">
                <div class="info-row"><span class="info-label">Date:</span><span class="info-date">${date}</span></div>
            </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Plant</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    ${plantsList}
                </tbody>
            </table>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Subtotal:</span>
                <span>₱${parseFloat(reservation.subtotal).toFixed(2)}</span>
            </div>
            <div style="border-top: 1px solid #e5e7eb; margin: 10px 0;"></div>
            <div class="total-row">
                <span class="total-label">Reservation Fee:</span>
                <span>₱${parseFloat(reservation.reservation_fee).toFixed(2)}</span>
            </div>
            <div class="total-row">
                <span class="total-label">Downpayment (20%):</span>
                <span>₱${parseFloat(reservation.downpayment_amount).toFixed(2)}</span>
            </div>
            <div style="border-top: 1px solid #e5e7eb; margin: 10px 0;"></div>
            <div class="total-row grand-total">
                <span>Total Amount:</span>
                <span>₱${parseFloat(reservation.total_amount).toFixed(2)}</span>
            </div>
        </div>

        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
            <h4 style="margin: 0 0 10px 0; color: #333;">Payment Information</h4>
            <p style="margin: 5px 0; color: #666;"><strong>Method:</strong> GCash</p>
            <p style="margin: 5px 0; color: #666;"><strong>Paid by:</strong> ${reservation.gcash_name}</p>
            ${reservation.reference_number ? `<p style="margin: 5px 0; color: #666;"><strong>Reference:</strong> ${reservation.reference_number}</p>` : ''}
                </div>
        
        
        
        <div class="footer">
            <p>Thank you for choosing Efres Seedlings!</p>
            <p>Please bring this receipt when picking up your plants.</p>
            <p>Generated on ${new Date().toLocaleString()}</p>
        </div>
    </div>
</body>
</html>`;
        }

        // Get directions functionality
        function getDirections() {
            const address = "Cawa-cawa Purok 9, Catalunan Pequeno, Davao City, Philippines";
            const encodedAddress = encodeURIComponent(address);
            const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodedAddress}`;
            window.open(mapsUrl, '_blank');
        }

        // Filter reservations by status
        function filterReservations() {
            const filterValue = document.getElementById('statusFilter').value;
            
            if (filterValue !== 'all') {
                filteredReservations = allReservations.filter(reservation => 
                    reservation.status === filterValue
                );
            } else {
                filteredReservations = [...allReservations];
            }

            currentPage = 1; // Reset to first page when filtering
            renderReservations();
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadReservations();
            
            // Add filter event listener
            const statusFilter = document.getElementById('statusFilter');
            if (statusFilter) {
                statusFilter.addEventListener('change', filterReservations);
            }

            // Add pagination event listeners
            const prevButton = document.getElementById('prevPage');
            const nextButton = document.getElementById('nextPage');
            
            if (prevButton) {
                prevButton.addEventListener('click', function() {
                    if (currentPage > 1) {
                        currentPage--;
                        renderReservations();
                    }
                });
            }
            
            if (nextButton) {
                nextButton.addEventListener('click', function() {
                    const totalPages = Math.ceil(filteredReservations.length / itemsPerPage);
                    if (currentPage < totalPages) {
                        currentPage++;
                        renderReservations();
                    }
                });
            }
        });

        // --- Status change tracking helpers ---
        function getLastSeenStatuses() {
            try {
                return JSON.parse(localStorage.getItem('reservation_status_snapshot') || '[]');
            } catch (e) { return []; }
        }

        function saveLastSeenStatuses(reservations) {
            const minimal = (reservations || []).map(r => ({ id: r.id, status: r.status, updated_at: r.updated_at }));
            localStorage.setItem('reservation_status_snapshot', JSON.stringify(minimal));
        }

        function diffReservationStatuses(oldSnapshot, currentReservations) {
            const oldMap = new Map((oldSnapshot || []).map(r => [r.id, r.status]));
            const changes = [];
            (currentReservations || []).forEach(r => {
                const prev = oldMap.get(r.id);
                if (prev && prev !== r.status) {
                    changes.push({ id: r.id, newStatus: r.status, oldStatus: prev, created_at: r.created_at, total_amount: r.total_amount });
                }
            });
            return changes;
        }

        function showStatusUpdateModal(changes) {
            const backdrop = document.getElementById('statusUpdateBackdrop');
            const body = document.getElementById('statusUpdateBody');
            const closeBtn = document.getElementById('statusUpdateClose');

            if (!backdrop || !body) return;

            const items = changes.map(c => {
                const cfg = getStatusConfig(c.newStatus);
                const formattedId = String(c.id || '').toString().padStart(6, '0');
                return `
                    <div class="flex items-start space-x-3 p-3 border border-gray-100 rounded-xl mb-2">
                        <div class="w-8 h-8 rounded-full ${cfg.class.replace('status-', '') === 'verified' ? 'bg-emerald-100' : cfg.class.indexOf('rejected')>-1 ? 'bg-red-100' : 'bg-yellow-100'} flex items-center justify-center">
                            <i class="${cfg.icon} ${c.newStatus==='verified'?'text-emerald-600':c.newStatus==='rejected'?'text-red-600':'text-amber-600'}"></i>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm text-gray-800"><span class="font-semibold">Reservation #${formattedId}</span> is now <span class="uppercase">${c.newStatus}</span></div>
                            <div class="text-xs text-gray-500">Previously: ${c.oldStatus.toUpperCase()}</div>
                        </div>
                    </div>`;
            }).join('');

            body.innerHTML = `
                <p class="text-sm text-gray-600 mb-3">We detected updates to your reservation${changes.length>1?'s':''}:</p>
                ${items}
            `;

            backdrop.classList.remove('hidden');
            backdrop.classList.add('flex');

            const hide = () => {
                backdrop.classList.add('hidden');
                backdrop.classList.remove('flex');
            };
            closeBtn && closeBtn.addEventListener('click', hide, { once: true });
            backdrop.addEventListener('click', function(e){ if (e.target === backdrop) hide(); });
        }

        // Update reservation count on page load
        (function() {
            try {
                updateReservationCount();
                updateCartCount();

                // Listen for storage changes to update count across tabs
                window.addEventListener('storage', function(e) {
                    if (e.key === 'reservedPlants') {
                        updateCartCount();
                    }
                });
            } catch (e) {
                console.error('Error in reservation count update:', e);
            }
        })();

        // Fallback logout function (same as auth-handler.js)
        function handleLogout() {
            // Prevent multiple logout attempts
            if (window.loggingOut) return;
            window.loggingOut = true;
            
            // Show loading state on logout button
            const logoutBtn = document.getElementById('logoutBtn');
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

        // Function to update reservation count
        async function updateReservationCount() {
            try {
                console.log('Updating reservation count...');
                // Always call the endpoint; it relies on session auth
                let data = { success: true, count: 0 };
                const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
                if (response.ok) data = await response.json();
                console.log('API response:', data);
                
                if (data.success) {
                    const countElement = document.getElementById('reservationCount');
                    if (countElement) {
                        countElement.textContent = data.count;
                        console.log('Updated reservation count to:', data.count);
                        // Always show badge even when 0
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
                // Only update cart count if user is authenticated (based on server state)
                if (window.initialAuthState && window.initialAuthState.authenticated) {
                    const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    const totalQty = items.reduce((sum, item) => sum + (item.quantity || 1), 0);
                    const countElement = document.getElementById('reservationCount');
                    if (countElement) {
                        countElement.textContent = totalQty;
                        countElement.style.display = 'flex';
                    }
                }
            } catch (error) {
                console.error('Error updating cart count:', error);
            }
        }
    </script>
</body>
</html>
