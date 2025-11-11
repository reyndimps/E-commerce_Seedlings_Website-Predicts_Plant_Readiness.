<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Settings - Efres Seedlings</title>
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
            console.log('Settings page loaded');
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
            
            // Update reservation count
            updateReservationCount();
        });
    </script>
    <style>body{font-family:'Inter',sans-serif}.font-display{font-family:'Playfair Display',serif}</style>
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
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .settings-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .settings-tab {
            position: relative;
            transition: all 0.3s ease;
            border-radius: 8px 8px 0 0;
        }
        .settings-tab.active {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-color: #15803d !important;
            color: #15803d !important;
        }
        .settings-tab:hover:not(.active) {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        }
        .form-section {
            background: #f8fafc;
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }
        .form-section:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-color: #e2e8f0;
        }
        .form-input {
            transition: all 0.2s ease;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 0.75rem 1rem;
            height: 2.75rem;
            font-size: 0.875rem;
            font-weight: 400;
            color: #374151;
            width: 100%;
        }
        .form-input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
            outline: none;
            background: #ffffff;
        }
        .form-input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }
        textarea.form-input {
            height: auto;
            min-height: 2.75rem;
            resize: vertical;
        }
        .status-badge {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border: 1px solid #86efac;
            color: #15803d;
        }
        .nav-link {
            font-weight: 500;
            letter-spacing: 0.025em;
        }
        .section-title {
            font-weight: 600;
            color: #1f2937;
            font-size: 1.125rem;
        }
        .section-subtitle {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 400;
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
                        <span id="reservationCount" class="absolute -top-2 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
                    </a>
                    <!-- Account (Login / Account dropdown) -->
                    <a id="authLink" href="/login" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group">
                        <i id="authIcon" class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span id="authText" class="font-medium text-medium tracking-normal">LOGIN</span>
                    </a>
                    <!-- Account dropdown (visible when logged in) -->
                    <div id="accountMenuContainer" class="dropdown hidden">
                        <button class="flex items-center space-x-2 text-emerald-600 hover:text-emerald-700 transition-all duration-200 px-3 py-2 rounded-full group">
                            <i class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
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
                            <a href="/settings" class="group flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors {{ request()->is('settings') ? 'bg-emerald-50 text-emerald-700' : '' }}">
                                <i class="fas fa-cog w-5 mr-3 text-gray-500 transition-colors group-hover:text-emerald-700 {{ request()->is('settings') ? 'text-emerald-700' : '' }}"></i>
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
    <!-- Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-8 space-y-8">
        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Account Settings</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Manage your account preferences, notifications, and personal information to customize your Efres Seedlings experience.</p>
        </div>
            <!-- Tab Content -->
            <div class="p-2">
        <!-- Settings Content -->
        <div class="bg-white rounded-xl">
            <div class="p-2">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Account</h2>
                    <p class="section-subtitle">Set your account information and preferences.</p>
                    
                </div>
                
                <form class="space-y-8">
                    <!-- Personal Information Section -->
                    <div class="border-b border-gray-200 pb-8">
                        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                            <!-- Left Column - Section Title -->
                            <div class="lg:col-span-2">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-emerald-600 text-sm"></i>
                            </div>
                                    <h3 class="section-title">Personal Information</h3>
                                </div>
                                <p class="-mt-3 text-sm text-gray-500">Basic account details and contact information.</p> 
                                </div>
                                
                            <!-- Right Column - Form Fields -->
                            <div class="lg:col-span-3">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                            <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2">Full Name</label>
                                        <input id="userName" class="form-input w-full max-w-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500" type="text" name="name" placeholder="Enter your full name" value="">
                            </div>
                            <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2">Email Address</label>
                                        <input id="userEmail" class="form-input w-full max-w-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500" type="email" name="email" placeholder="Enter your email" value="">
                            </div>
                            <div>
                                        <label class="block text-sm font-medium text-gray-600 mb-2">Phone Number</label>
                                        <input id="userPhone" class="form-input w-full max-w-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500" type="tel" name="phone" placeholder="Enter your phone number" value="">
                                    </div>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- Address Information Section -->
                    <div class="border-b border-gray-200 pb-8">
                        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                            <!-- Left Column - Section Title -->
                            <div class="lg:col-span-2">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-emerald-600 text-sm"></i>
                            </div>
                                    <h3 class="section-title">Address Information</h3>
                                </div>
                                <p class="-mt-3 text-sm text-gray-500">Your complete address for deliveries and contact.</p>
                            </div>
                            
                            <!-- Right Column - Form Fields -->
                            <div class="lg:col-span-3">
                            <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Address</label>
                                 <textarea id="userAddress" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500" name="address" placeholder="Enter your complete address" rows="3"></textarea>
                                <p class="text-xs text-gray-500 mt-1">Enter your complete address including street, city, state, and postal code</p>
                                </div>
                            </div>
                        </div>
                        </div>

                    <!-- Change Password Section -->
                    <div class="border-b border-gray-200 pb-8">
                        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                            <!-- Left Column - Section Title -->
                            <div class="lg:col-span-2">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-key text-emerald-600 text-sm"></i>
                                    </div>
                                    <h3 class="section-title">Change Password</h3>
                                </div>
                                <p class="-mt-3 text-sm text-gray-500">Update your password securely. You will remain on this page.</p>
                            </div>
                            
                            <!-- Right Column - Form Fields -->
                            <div class="lg:col-span-3">
                                <div class="grid grid-cols-1 gap-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div >
                                        <label class="block text-sm font-medium text-gray-600 mb-2">Current Password</label>
                                        <div class="relative">
                                            <input id="currentPasswordField" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" name="current_password" placeholder="Enter current password">
                                            <button type="button" onclick="toggleVisibility('currentPasswordField', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2">New Password</label>
                                            <div class="relative">
                                                <input id="newPasswordField" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" name="new_password" placeholder="Enter new password">
                                                <button type="button" onclick="toggleVisibility('newPasswordField', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2">Confirm New Password</label>
                                            <div class="relative">
                                                <input id="confirmPasswordField" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" name="confirm_password" placeholder="Confirm new password">
                                                <button type="button" onclick="toggleVisibility('confirmPasswordField', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-end mt-4">
                                    <button type="button" id="changePasswordBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors"><i class="fas fa-key mr-2"></i>Change Password</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 pt-6 border-gray-200">
                        <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
                </div>
                        </div>
  </section>
  </main>

      <!-- Footer -->
      @include('partials.footer')

<!-- Success/Error Messages -->
<div id="messageContainer" class="fixed top-32 right-4 z-50"></div>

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

 // Load settings function
document.addEventListener('DOMContentLoaded', function() {
    setupEventListeners();
    loadSettings();
});

function setupEventListeners() {
    // Tab navigation
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            switchTab(tabName);
        });
    });

    // Form submission
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            saveSettings();
        });
    }
    
    // Change password button
    const changePasswordBtn = document.getElementById('changePasswordBtn');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', changePassword);
    }
    
    // Save changes button
    const saveBtn = document.querySelector('button[type="submit"]');
    if (saveBtn) {
        saveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            saveSettings();
        });
    }
}

function switchTab(tabName) {
    // Hide all content
    document.querySelectorAll('.settings-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show selected content
    document.getElementById(tabName).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.classList.remove('active', 'border-green-500', 'text-green-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Activate selected tab
    const activeTab = document.querySelector(`[data-tab="${tabName}"]`);
    activeTab.classList.add('active', 'border-green-500', 'text-green-600');
    activeTab.classList.remove('border-transparent', 'text-gray-500');
}

async function loadSettings() {
    try {
        // 1) Use server-injected auth state immediately
        if (window.initialAuthState && window.initialAuthState.authenticated && window.initialAuthState.user) {
            populateUserInfo(window.initialAuthState.user);
        }

        // 2) Verify and refresh via session-based API
        const response = await fetch('/api/auth/me', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
        if (response.ok) {
            const data = await response.json();
            if (data && (data.user || data.success)) {
                const user = data.user || data.data || null;
                if (user) {
                    populateUserInfo(user);
                    try { localStorage.setItem('user_data', JSON.stringify(user)); } catch (e) {}
                }
            }
        } else if (response.status === 401) {
            // Not authenticated - redirect to login
            setTimeout(() => { window.location.href = '/login'; }, 500);
        }
    } catch (error) {
        console.log('Error loading settings:', error);
    }
}

function populateUserInfo(user) {
    // Populate user account information
    const nameField = document.getElementById('userName');
    const emailField = document.getElementById('userEmail');
    const phoneField = document.getElementById('userPhone');
    const addressField = document.getElementById('userAddress');
    
    if (nameField) nameField.value = user.name || '';
    if (emailField) emailField.value = user.email || '';
    if (phoneField) phoneField.value = user.phone || user.phone_number || '';
    if (addressField) addressField.value = user.address || user.full_address || '';
}

function populateAdminInfo(user) {
    // Populate admin account information (legacy function)
    populateUserInfo(user);
}

function populateSettingsForm(settings) {
    // Populate form fields with loaded settings
    Object.keys(settings).forEach(key => {
        const element = document.getElementById(key);
        if (element) {
            if (element.type === 'checkbox') {
                element.checked = settings[key];
            } else {
                element.value = settings[key];
            }
        }
    });
}

async function saveSettings() {
    try {
        const token = localStorage.getItem('auth_token');
        if (!token) {
            showMessage('Please log in to save settings', 'error');
            return;
        }

        // Collect user profile data
        const userData = {
            name: document.getElementById('userName').value,
            email: document.getElementById('userEmail').value,
            phone: document.getElementById('userPhone').value,
            address: document.getElementById('userAddress').value,
        };
        
        // Save user profile
        const response = await fetch('/api/auth/update-profile', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`,
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify(userData)
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                // Update localStorage with new user data
                if (data.user) {
                    localStorage.setItem('user_data', JSON.stringify(data.user));
                }
                showMessage('Profile updated successfully!', 'success');
            } else {
                showMessage('Failed to save profile: ' + (data.message || 'Unknown error'), 'error');
            }
        } else if (response.status === 401) {
            // Silent redirect on unauthorized without showing a toast
            setTimeout(() => { window.location.href = '/login'; }, 500);
        } else {
            const errorData = await response.json().catch(() => ({}));
            showMessage('Failed to save profile: ' + (errorData.message || 'Server error'), 'error');
        }
    } catch (error) {
        console.error('Error saving settings:', error);
        showMessage('Network error. Please check your connection and try again.', 'error');
    }
}

function collectFormData() {
    const settings = {};
    
    // Get all form inputs
    document.querySelectorAll('input, select, textarea').forEach(element => {
        if (element.id) {
            if (element.type === 'checkbox') {
                settings[element.id] = element.checked;
            } else if (element.type === 'number') {
                settings[element.id] = parseFloat(element.value) || 0;
            } else {
                settings[element.id] = element.value;
            }
        }
    });
    
    return settings;
}

async function changePassword() {
    const currentPassword = document.querySelector('input[name="current_password"]').value;
    const newPassword = document.querySelector('input[name="new_password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    
    // Basic validation
    if (!currentPassword || !newPassword || !confirmPassword) {
        showMessage('Please fill in all password fields', 'error');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showMessage('New passwords do not match', 'error');
        return;
    }
    
    if (newPassword.length < 8) {
        showMessage('New password must be at least 8 characters long', 'error');
        return;
    }
    
    try {
        // Prefer personal access token if available; fallback to Sanctum session cookie
        const token = (function(){ try { return localStorage.getItem('auth_token') || ''; } catch (_) { return ''; } })();

        // Only fetch CSRF cookie when we don't have a token (session-based auth)
        if (!token) {
            try { await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin' }); } catch (e) {}
        }

        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        // Add CSRF token for session flow
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;
        // Add XSRF header required by Sanctum when using session cookies
        if (!token) {
            const getCookie = function(name){
                const match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([.$?*|{}()\[\]\\\/\+^])/g, '\\$1') + '=([^;]*)'));
                return match ? match[1] : '';
            };
            const xsrf = getCookie('XSRF-TOKEN');
            if (xsrf) headers['X-XSRF-TOKEN'] = decodeURIComponent(xsrf);
        }
        // Add Bearer token for token flow
        if (token) headers['Authorization'] = `Bearer ${token}`;

        // Use session-authenticated web route to avoid Sanctum redirects
        const response = await fetch('/settings/change-password', {
            method: 'POST',
            headers,
            credentials: 'same-origin',
            body: JSON.stringify({
                current_password: currentPassword,
                new_password: newPassword,
                new_password_confirmation: confirmPassword
            })
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            showMessage('Password changed successfully!', 'success');
            // Clear password fields
            document.querySelector('input[name="current_password"]').value = '';
            document.querySelector('input[name="new_password"]').value = '';
            document.querySelector('input[name="confirm_password"]').value = '';
        } else if (response.status === 401) {
            // Silent redirect on unauthorized without showing a toast
            setTimeout(() => { window.location.href = '/login'; }, 500);
        } else if (response.status === 422 && data && (data.errors || data.message)) {
            // Validation errors (e.g., incorrect current_password or confirmation)
            const firstError = (function(){
                if (data.errors) {
                    const k = Object.keys(data.errors)[0];
                    if (k && data.errors[k] && data.errors[k][0]) return data.errors[k][0];
                }
                return data.message;
            })();
            showMessage(firstError || 'Validation failed', 'error');
        } else {
            showMessage(data?.message || 'Failed to change password', 'error');
        }
    } catch (error) {
        console.error('Error changing password:', error);
        showMessage('Network error. Please check your connection and try again.', 'error');
    }
}

function resetToDefaults() {
    if (confirm('Are you sure you want to reset all settings to default values? This action cannot be undone.')) {
        // Reset preference settings to defaults
        document.getElementById('timezone').value = 'Asia/Manila';
        document.getElementById('dateFormat').value = 'MM/DD/YYYY';
        document.getElementById('language').value = 'en';
        
        // Reset farm settings to defaults
        document.getElementById('defaultPlantPrice').value = '25.00';
        document.getElementById('batchNumberFormat').value = 'BATCH-YYYY-NNN';
        document.getElementById('lowStockThreshold').value = '10';
        document.getElementById('monitoringInterval').value = '7';
        document.getElementById('predictionThreshold').value = '75';
        
        // Reset checkboxes
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            const defaultChecked = ['autoGenerateBatch', 'enableGrowthReminders', 'autoCalculateReadiness', 
                                   'emailGrowthReminders', 'emailLowStock', 'emailNewReservations',
                                   'dashboardGrowthAlerts', 'dashboardPerformanceTips', 'requireStrongPasswords',
                                   'enableAuditLogging', 'emailNotifications'];
            checkbox.checked = defaultChecked.includes(checkbox.id);
        });
        
        showMessage('Settings reset to default values', 'info');
    }
}

function toggleVisibility(fieldId, btn) {
    var input = document.getElementById(fieldId);
    if (!input) return;
    var icon = btn && btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
    } else {
        input.type = 'password';
        if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    }
}



function showMessage(message, type) {
    const container = document.getElementById('messageContainer');
    const messageDiv = document.createElement('div');
    
    const bgColor = type === 'success' ? 'bg-green-700' : 
                   type === 'error' ? 'bg-red-500' : 
                   type === 'info' ? 'bg-blue-500' : 'bg-gray-500';
    
    messageDiv.className = `${bgColor} text-white px-4 py-2 rounded-lg shadow-lg mb-2 opacity-0 transition-opacity duration-300`;
    messageDiv.textContent = message;
    
    container.appendChild(messageDiv);
    
    // Fade in
    setTimeout(() => messageDiv.classList.remove('opacity-0'), 10);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        messageDiv.classList.add('opacity-0');
        setTimeout(() => container.removeChild(messageDiv), 300);
    }, 5000);
}

// Function to update reservation count
async function updateReservationCount() {
    try {
        const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
        const data = await response.json();
        if (data.success) {
            const countElement = document.getElementById('reservationCount');
            if (countElement) {
                countElement.textContent = data.count;
                countElement.style.display = 'flex';
            }
        }
    } catch (error) {}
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

// Update reservation count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateReservationCount();
    updateCartCount();

    // Listen for storage changes to update count across tabs
    window.addEventListener('storage', function(e) {
        if (e.key === 'reservedPlants') {
            updateCartCount();
        }
    });
});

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

            } catch (e) {
                console.error('Error in auth script:', e);
            }
        })();

            (function(){
                var form = document.getElementById('visitContactForm');
                if (!form) return;
                form.addEventListener('submit', function(e){
                    e.preventDefault();
                    var name = document.getElementById('vc_name').value.trim();
                    var email = document.getElementById('vc_email').value.trim();
                    var subject = document.getElementById('vc_subject').value.trim();
                    var message = document.getElementById('vc_message').value.trim();
                    if (!name || !email || !subject || !message) { return; }
                    var mailto = 'mailto:efresseedlings@gmail.com'
                        + '?subject=' + encodeURIComponent('[Visit Inquiry] ' + subject)
                        + '&body=' + encodeURIComponent('Name: ' + name + '\nEmail: ' + email + '\n\n' + message);
                    window.location.href = mailto;
                });
            })();
    </script>
</script>

<style>
.settings-tab.active {
    border-color: #10b981 !important;
    color: #059669 !important;
}

.settings-content {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.transition-colors {
    transition: all 0.2s ease-in-out;
}

/* Custom scrollbar for textareas */
textarea::-webkit-scrollbar {
    width: 6px;
}

textarea::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .grid-cols-1.lg\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
    
    .flex.space-x-3 {
        flex-direction: column;
        space-x: 0;
    }
    
    .flex.space-x-3 > * {
        margin-bottom: 0.75rem;
    }
    
    .flex.space-x-3 > *:last-child {
        margin-bottom: 0;
    }
}
</style>
