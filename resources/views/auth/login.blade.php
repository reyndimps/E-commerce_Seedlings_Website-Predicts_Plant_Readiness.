<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Sign In - Efres Seedlings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                    <a href="/reservation" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group">
                        <span class="relative inline-flex">
                            <i class="fas fa-shopping-bag text-xl group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="absolute -top-2 -right-3 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
                        </span>
                        <span class="font-medium text-medium tracking-normal">RESERVATION</span>
                    </a>

                    <!-- Account (dynamic) -->
                    <a href="/login" class="flex items-center space-x-2 text-emerald-600 font-semibold transition-all duration-200 group">
                        <i class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="font-medium text-medium tracking-normal">LOGIN</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden flex items-center space-x-4">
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
                        <a href="/shop-plants" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plant<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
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

                <!-- Notifications -->
                @include('partials.notifications')
                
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

                    <!-- About with submenu (moved up) -->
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
                    
                    <a href="/#plants" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-seedling mr-3 text-sm w-5"></i>Plant
                    </a>
                    <a href="/services" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-briefcase mr-3 text-sm w-5"></i>Services
                    </a>
                    <a href="/blogs" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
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

    <!-- Main Content -->
    <main class="py-12 flex items-center justify-center">
        <div class="max-w-md w-full mx-auto px-6">
            <!-- Page Title -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Welcome Back</h1>
                <p class="text-xl text-gray-600">Sign in to access your account</p>
            </div>

            <!-- Success Messages -->
            @if(session('password_reset_success'))
                <div id="successNotification" class="fixed top-32 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 bg-green-500 text-white">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Password has been reset successfully!</span>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200 transition-colors">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if(session('status'))
                <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-emerald-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-emerald-800">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                There were errors with your submission
                            </h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Simple Login Form -->
            <form id="loginForm" method="POST" action="/login" class="space-y-6">
                @csrf
                        <!-- Email Field -->
                        <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                                <i class="fas fa-envelope mr-2 text-emerald-600"></i>Email Address
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                placeholder="Enter your email" 
                                value="{{ old('email') }}"
                                maxlength="50"
                                required
                        class="w-full px-4 py-3 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-all duration-200"
                            />
                        </div>

                        <!-- Password Field -->
                <div>
                            <div class="flex justify-between mb-2">
                        <label for="password" class="text-sm font-medium text-gray-700">
                                    <i class="fas fa-lock mr-2 text-emerald-600"></i>Password
                                </label>
                        <a href="/forgot-password" class="text-sm text-emerald-600 hover:text-emerald-700 hover:underline">
                                    Forgot password?
                                </a>
                            </div>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    placeholder="Enter your password" 
                                    maxlength="50"
                                    required
                            class="w-full px-4 py-3 pr-12 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-all duration-200"
                                />
                                <button 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                                    onclick="togglePassword()"
                                >
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                        </div>

                        <!-- Sign In Button -->
                <div class="pt-4">
                            <button
                                type="submit"
                        class="w-full px-4 py-3 text-white font-semibold bg-emerald-600 rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all duration-200 shadow-md hover:shadow-lg">
                                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                            </button>
                        </div>

                    <!-- Sign Up Link -->
                <p class="text-sm text-center text-gray-600">
                        Don't have an account yet? 
                    <a href="/register" class="text-emerald-600 hover:text-emerald-700 hover:underline font-medium">
                            Sign up here
                    </a>
                </p>
            </form>
        </div>
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Scripts -->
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
             
        // Simple authentication check without API calls
        function checkAuthAndRedirect() {
            // Let the server-side authentication handle redirects
            // No need for client-side API calls that might cause issues
            return false;
        }

        // Enhanced navigation prevention
        function preventBackNavigation() {
            // Push multiple states to make back button less effective
            for (let i = 0; i < 5; i++) {
                window.history.pushState(null, '', window.location.href);
            }
        }

        // Prevent navigation manipulation
        preventBackNavigation();
        
        window.addEventListener('popstate', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            // Prevent back navigation on login page
            preventBackNavigation();
            
            return false;
        });

        // Handle page visibility changes - simplified
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Let server-side authentication handle redirects
            }
        });

        // Prevent caching
        window.addEventListener('beforeunload', function() {
            sessionStorage.removeItem('adminSessionActive');
        });

        // Handle form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            localStorage.clear(); // Clear any old tokens
            sessionStorage.clear();
        });

        // Count badge behavior: always visible; 0 when logged out

        function updateCartCount() {
            try {
                const token = localStorage.getItem('auth_token');
                let totalQty = 0;
                if (token) {
                    const items = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                    totalQty = items.reduce((s, i) => s + (i.quantity || 1), 0);
                }
                const countElement = document.getElementById('reservationCount');
                if (countElement) {
                    countElement.textContent = totalQty;
                    countElement.style.display = 'flex';
                }
            } catch (e) { console.error(e); }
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

        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        updateCartCount();

        // Show success notification if present
        const successNotification = document.getElementById('successNotification');
        if (successNotification) {
            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (successNotification.parentElement) {
                    successNotification.remove();
                }
            }, 5000);
        }

        // Use web-based form submission for proper session authentication
        // The form will submit to the /login POST route automatically
        // No JavaScript intervention needed for normal web authentication
    </script>
</body>
</html> 