<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Visit Us - Efres Seedlings</title>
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
            console.log('Visit-us page loaded');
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
        body{font-family:'Inter',sans-serif}.font-display{font-family:'Playfair Display',serif}
        .top-banner{background:linear-gradient(90deg,#059669 0%,#10b981 100%)}
        .dropdown{position:relative}
        .dropdown-menu{position:absolute;top:100%;left:50%;transform:translateX(-50%);opacity:0;visibility:hidden;transition:all .3s ease;z-index:1000}
        .dropdown:hover .dropdown-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0)}
        .dropdown-arrow{transition:transform .3s ease}
        .dropdown:hover .dropdown-arrow{transform:rotate(180deg)}
    </style>
</head>
<body class="bg-white">
    <!-- Top Header Banner -->
    <div class="top-banner text-white py-2 text-sm font-medium">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center space-x-8 text-center">
                <div class="flex items-center space-x-2"><i class="fas fa-map-marker-alt text-emerald-200"></i><span class="hidden sm:inline">Available in Cawa-cawa Purok 9, Catalunan Pequeno, Davao City</span><span class="sm:hidden">Davao City Location</span></div>
                <div class="hidden md:block w-px h-4 bg-emerald-300/30"></div>
                <div class="flex items-center space-x-2"><i class="fas fa-phone text-emerald-200"></i><span class="font-semibold">For inquiries: +63 9510366119</span></div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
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
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        @include('partials.search-layout')
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @include('partials.auth-toggle')

    <!-- Main Content -->
    <main class="max-w-[1400px] mx-auto px-4 py-12 space-y-12">

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Visit Our Farm Nursery</h1>
        <p class="text-xl text-gray-600">See our premium seedlings up close and get expert advice from our team.</p>
    </div>

    <!-- Map + Info -->
    <section class="max-w-[1400px] mx-auto px-4 py-4">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Map -->
            <div class="rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                <iframe src="https://www.google.com/maps?q=7.08423,125.51977&hl=en&z=15&output=embed" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <!-- Details -->
            <div class="flex items-center">
                <div class="space-y-6 w-full">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">Location</h2>
                        <p class="text-gray-700">Cawa-cawa Purok 9, Catalunan Pequeno, Davao City</p>
                        <p class="text-gray-500 text-sm">Coordinates: 7.08423° N, 125.51977° E</p>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">Operating Hours</h2>
                        <ul class="text-gray-700 space-y-1">
                            <li>Monday - Saturday: 7:00 AM - 5:00 PM</li>
                            <li>Sunday: 8:00 AM - 3:00 PM</li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">Contact</h2>
                        <p class="text-gray-700">For inquiries: +63 9510366119</p>
                        <p class="text-gray-700">efresseedlings@gmail.com</p>
                    </div>
                    <div class="text-sm text-emerald-800">
                        <i class="fas fa-info-circle mr-2"></i>Message us before your visit if you're looking for specific varieties or buying in bulk.
                    </div>
                </div>
            </div>
        </div>  
    </section>

    <!-- Contact Form -->
    <section class="bg-white">
        <div class="max-w-[1400px] mx-auto px-4">
            <div class="rounded-xl border border-gray-200 p-6 md:p-8 bg-white">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900">Email Us Directly</h3>
                    <p class="text-gray-600 mt-1">Send us a message and we'll get back to you shortly.</p>
                </div>
                <form id="visitContactForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input id="vc_name" type="text" required placeholder="Your full name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input id="vc_email" type="email" required placeholder="you@example.com" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <input id="vc_subject" type="text" required placeholder="How can we help?" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea id="vc_message" rows="6" required placeholder="Write your message here..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                    </div>
                    <div class="md:col-span-2 flex items-center justify-between">
                        <p class="text-sm text-gray-600">We'll reply from <span class="font-medium">efresseedlings@gmail.com</span>.</p>
                        <button type="submit" class="px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-sm">Send Message</button>
                    </div>
                </form>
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

            (function(){
                var form = document.getElementById('visitContactForm');
                if (!form) return;
                
                form.addEventListener('submit', function(e){
                    e.preventDefault();
                    
                    var name = document.getElementById('vc_name').value.trim();
                    var email = document.getElementById('vc_email').value.trim();
                    var subject = document.getElementById('vc_subject').value.trim();
                    var message = document.getElementById('vc_message').value.trim();
                    
                    if (!name || !email || !subject || !message) { 
                        alert('Please fill in all fields.');
                        return; 
                    }
                    
                    // Disable submit button and show loading
                    var submitBtn = form.querySelector('button[type="submit"]');
                    var originalText = submitBtn.textContent;
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Sending...';
                    
                    // Send AJAX request using FormData (includes CSRF token automatically)
                    var formData = new FormData();
                    formData.append('name', name);
                    formData.append('email', email);
                    formData.append('subject', subject);
                    formData.append('message', message);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                    
                    fetch('/contact', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            form.reset(); // Clear form
                        } else {
                            if (data.errors) {
                                var errorMsg = Object.values(data.errors).flat().join('\n');
                                alert('Please fix the following errors:\n' + errorMsg);
                            } else {
                                alert(data.message || 'An error occurred. Please try again.');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    })
                    .finally(() => {
                        // Re-enable submit button
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    });
                });
            })();
    </script>
    @include('partials.auth-toggle')
</body>
 </html>



