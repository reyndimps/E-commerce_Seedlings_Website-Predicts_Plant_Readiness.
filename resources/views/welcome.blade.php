<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Efres Seedlings</title>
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
            <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #065f46 0%, #047857 50%, #10b981 100%);
        }
        .hero-bg {
            background: linear-gradient(135deg, rgba(6, 95, 70, 0.4) 0%, rgba(4, 120, 87, 0.4) 50%, rgba(16, 185, 129, 0.3) 100%), 
                        url('/images/background.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .slide-up {
            animation: slideUp 0.8s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 1s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .bg-pattern {
            background-image: radial-gradient(circle at 25% 25%, rgba(16, 185, 129, 0.1) 0%, transparent 50%),
                              radial-gradient(circle at 75% 75%, rgba(6, 95, 70, 0.1) 0%, transparent 50%);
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
        .nav-link {
            font-weight: 500;
            letter-spacing: 0.025em;
        }
        .top-banner {
            background: linear-gradient(90deg, #059669 0%, #10b981 100%);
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
                        <button class="account-btn flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2 ">
                            <i class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="text-medium font-medium tracking-normal">ACCOUNT</span>
                            <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                        </button>
                        <div class="account-dropdown dropdown-menu mt-2 bg-white/95 backdrop-blur border border-gray-200 rounded-xl shadow-xl w-64 p-2">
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
                        <a href="/" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Home<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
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
                            <a href="#home" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Homepage</a>
                            <a href="#hero" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Featured</a>
                            <a href="#testimonials" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Testimonials</a>
                        </div>
                    </div>

                    <a href="/shop-plants" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-seedling mr-3 text-sm w-5"></i>Plant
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
                            <a href="#about" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Our Story</a>
                            <a href="#team" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Our Team</a>
                            <a href="#mission" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Mission & Vision</a>
                            <a href="#certifications" class="block py-2 px-4 text-sm text-gray-600 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">Certifications</a>
                        </div>
                    </div>

                    <a href="#contact" class="block py-3 px-4 text-gray-700 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl font-medium transition-all duration-200">
                        <i class="fas fa-envelope mr-3 text-sm w-5"></i>Contact
                    </a>
                </div>
                
                <!-- Mobile Actions -->
                <div class="pt-6 mt-6 border-t border-gray-200 flex space-x-4">
                    <a href="/login" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded-xl font-semibold text-center transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-user mr-2"></i>LOGIN
                    </a>
                    <a href="/reservation" class="flex items-center justify-center w-14 h-12 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-all duration-200 relative border border-gray-200">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="absolute -top-1 -right-1 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-bg text-white relative overflow-hidden h-[78vh] flex items-end">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/40 to-emerald-700/20"></div>
        <div class="relative z-10 w-full">
            <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8 pb-16">
                <div class="text-left slide-up max-w-3xl ml-0 lg:ml-8">
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-6 leading-tight drop-shadow-lg font-display">
                    Visit Our <span class="text-emerald-300">Farm Nursery</span>
                </h1>
                    <p class="text-base md:text-lg lg:text-xl text-emerald-100 mb-8 leading-relaxed drop-shadow-md max-w-xl">
                    Premium fruit tree seedlings grown with care at our onsite farm nursery. 
                    Visit us to personally select your plants including Cacao, Lemon, Durian, Bayabas, Avocado and more.
                </p>
                
                <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/shop-plants" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-4 rounded-full font-semibold text-base transition-all shadow-xl hover:shadow-emerald-500/25 transform hover:-translate-y-1 inline-flex items-center justify-center">
                        <i class="fas fa-seedling mr-2"></i>View Plants
                    </a>
                </div>
            </div>
         </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50/50">
            <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1: Direct from Nursery -->
                <div class="text-center group">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-seedling text-emerald-600 text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Fresh From the Nursery</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Handpicked premium seedlings directly from our onsite farm nursery</p>
                </div>

                <!-- Feature 2: Personal Selection -->
                <div class="text-center group">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-hand-point-up text-emerald-600 text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Personal Plant Selection</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Choose your perfect plants by personally inspecting each seedling</p>
                </div>

                <!-- Feature 3: Online Plant Catalog -->
                <div class="text-center group">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-laptop text-emerald-600 text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Online Plant Catalog</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Browse our complete plant inventory and check availability online</p>
                </div>

                <!-- Feature 4: Digital Plant Management -->
                <div class="text-center group">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-chart-line text-emerald-600 text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Digital Plant Tracking</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">Track plant progress and manage your nursery collection digitally</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nursery at a Glance -->
    <section class="py-28 bg-white">
        <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="order-2 lg:order-1">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Nursery at a Glance</h2>
                    <p class="text-gray-600 text-lg mb-6">We cultivate healthy, field‑ready seedlings with careful varietal selection, sustainable practices, and consistent hardening so plants thrive once you bring them home.</p>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-leaf text-emerald-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold">Curated Varieties</h4>
                                <p class="text-gray-600">Popular fruit trees including Mango, Avocado, Cacao, Durian and more, selected for vigor and flavor.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-sun text-emerald-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold">Sun‑grown & Hardened</h4>
                                <p class="text-gray-600">Seedlings are gradually hardened to handle real‑world sun, wind, and rain conditions.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-emerald-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold">Healthy Roots</h4>
                                <p class="text-gray-600">Balanced media and careful watering build strong, fibrous root systems for fast establishment.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="relative">
                        <!-- Main Large Image (Center) -->
                    <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200">
                        <img src="/images/nursery.jpg" alt="Nursery" class="w-full h-80 object-cover">
                    </div>
                        
                        <!-- Small Image Top Left -->
                        <div class="absolute -top-32 -left-8 w-72 h-48 rounded-xl overflow-hidden shadow-lg border-2 border-white z-10">
                            <img src="/images/nursery1.jpg" alt="Nursery operations" class="w-full h-full object-cover">
                </div>

                        <!-- Small Image Bottom Right -->
                        <div class="absolute -bottom-32 -right-8 w-72 h-48 rounded-xl overflow-hidden shadow-lg border-2 border-white z-10">
                            <img src="/images/nursery2.jpg" alt="Plant care" class="w-full h-full object-cover">
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Grow -->
    <section class="py-14 bg-gray-50">
        <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8">
            <div class="mb-20 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900">What We Grow</h2>
                <p class="text-gray-600 mt-3 max-w-3xl mx-auto">Explore a snapshot of our nursery selection. Stock changes seasonally—visit the Plant page to see what’s currently available.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- First 8 plants - always visible -->
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/Mango-fruit.png" alt="Mango fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Mango</h3>
                    <p class="text-sm text-gray-600 mt-2">Sweet, juicy tropical fruit with rich orange flesh and distinctive aroma. Known as the "king of fruits" for its exceptional flavor.</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/avocado-fruit.png" alt="Avocado fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Avocado</h3>
                    <p class="text-sm text-gray-600 mt-2">Creamy, buttery fruit rich in healthy fats and nutrients. Perfect for salads, smoothies, and guacamole.</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/cacao-fruit.png" alt="Cacao fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Cacao</h3>
                    <p class="text-sm text-gray-600 mt-2">Source of chocolate! Pods contain sweet, white pulp and bitter beans that become cocoa powder and chocolate.</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/durian-fruit.png" alt="Durian fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Durian</h3>
                    <p class="text-sm text-gray-600 mt-2">The "King of Fruits" with creamy, custard-like flesh and strong aroma. Love it or hate it - there's no in-between!</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/lanzones-fruit.png" alt="Lanzones fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
            </div>
                    <h3 class="font-semibold text-gray-900">Lanzones</h3>
                    <p class="text-sm text-gray-600 mt-2">Small, translucent fruits with sweet, juicy segments. Peel away the thin skin to reveal the delicious flesh inside.</p>
        </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/rambutan-fruit.png" alt="Rambutan fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Rambutan</h3>
                    <p class="text-sm text-gray-600 mt-2">Hairy red fruit with sweet, translucent flesh similar to lychee. The spiky exterior hides a delicious tropical treat.</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/guava-fruit.png" alt="Guava fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Guava</h3>
                    <p class="text-sm text-gray-600 mt-2">Fragrant fruit with pink or white flesh, packed with vitamin C. Sweet and slightly tart, perfect for juices and jams.</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                    <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                        <img src="/images/calamansi-fruit.png" alt="Calamansi fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                    </div>
                    <h3 class="font-semibold text-gray-900">Calamansi</h3>
                    <p class="text-sm text-gray-600 mt-2">Small, round citrus with tangy juice and aromatic rind. Essential in Filipino cuisine for its unique sour flavor.</p>
                </div>

                <!-- Additional 4 plants - hidden by default -->
                <div id="additionalPlants" class="hidden sm:grid-cols-2 lg:grid-cols-4 gap-6 col-span-full">
                    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                        <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                            <img src="/images/pomelo-fruit.png" alt="Pomelo fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                        </div>
                        <h3 class="font-semibold text-gray-900">Pomelo</h3>
                        <p class="text-sm text-gray-600 mt-2">Largest citrus fruit with thick rind and sweet, mild flesh. Less acidic than grapefruit, perfect for fresh eating.</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                        <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                            <img src="/images/dalandan-fruit.png" alt="Dalandan fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                        </div>
                        <h3 class="font-semibold text-gray-900">Dalandan</h3>
                        <p class="text-sm text-gray-600 mt-2">Sweet orange variety with thin, easy-to-peel skin and juicy segments. Popular in the Philippines for its refreshing taste.</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                        <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                            <img src="/images/langka-fruit.png" alt="Langka fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                        </div>
                        <h3 class="font-semibold text-gray-900">Langka (Jackfruit)</h3>
                        <p class="text-sm text-gray-600 mt-2">Massive tropical fruit with sweet, yellow flesh and distinctive aroma. Can weigh up to 50kg and is used in both sweet and savory dishes.</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                        <div class="mb-2 h-24 rounded-lg overflow-visible bg-white relative">
                            <img src="/images/lemon-fruit.png" alt="Lemon fruit" class="absolute w-auto h-48 top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 object-contain mb-2">
                        </div>
                        <h3 class="font-semibold text-gray-900">Lemon</h3>
                        <p class="text-sm text-gray-600 mt-2">Bright yellow citrus with tart, acidic juice and fragrant zest. Essential for cooking, baking, and refreshing beverages.</p>
                    </div>
                </div>
            </div>

            <!-- Show More Button -->
            <div class="text-center mt-10">
                <button id="showMoreBtn" onclick="toggleAdditionalPlants()" class="inline-flex items-center px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-full transition-all duration-200 hover:scale-105 shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Show More Plants
                    </button>
            </div>
        </div>
    </section>

    <!-- Care & Quality -->
    <section class="py-10 bg-white">
        <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8">
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                    <div class="mb-3"><i class="fas fa-clipboard-check text-emerald-600 text-2xl"></i></div>
                    <h4 class="font-semibold text-gray-900">Carefully Inspected</h4>
                    <p class="text-sm text-gray-600 mt-2">Each batch is checked for vigor, uniformity, and healthy foliage before release.</p>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                    <div class="mb-3"><i class="fas fa-recycle text-emerald-600 text-2xl"></i></div>
                    <h4 class="font-semibold text-gray-900">Sustainable Practices</h4>
                    <p class="text-sm text-gray-600 mt-2">Water‑wise routines and media reuse programs keep our nursery efficient and eco‑friendly.</p>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                    <div class="mb-3"><i class="fas fa-truck-loading text-emerald-600 text-2xl"></i></div>
                    <h4 class="font-semibold text-gray-900">Ready for Transport</h4>
                    <p class="text-sm text-gray-600 mt-2">Seedlings are hardened and packed neatly so they arrive fresh and ready to plant.</p>
                </div>
            </div>
        </div>
    </section>

        <div class="bg-white py-6 sm:py-8 lg:py-12 relative z-10">
            <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-8">
                <div class="mb-4 flex items-center justify-between gap-8 sm:mb-8 md:mb-12">
                    <div class="flex items-center gap-12">
                        <h2 class="text-2xl font-bold text-gray-800 lg:text-3xl dark:text-white">Gallery</h2>

                        <p class="hidden max-w-screen-sm text-gray-500 dark:text-gray-300 md:block">
                            A quick look around our nursery: hardened blocks, shaded benches, and lush seedlings
                            cared for daily at Efres Seedlings in Davao City.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6 xl:gap-8">
                    <!-- image - start -->
                    <a href="#"
                        class="group relative flex h-48 items-end overflow-hidden rounded-lg bg-gray-100 shadow-lg md:h-80">
                        <img src="images/nursery3.jpg" loading="lazy" alt="Photo by Minh Pham" class="absolute inset-0 h-full w-full object-cover object-center transition duration-200 group-hover:scale-110" />

                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-800 via-transparent to-transparent opacity-50">
                        </div>
                    </a>
                    <!-- image - end -->

                    <!-- image - start -->
                    <a href="#"
                        class="group relative flex h-48 items-end overflow-hidden rounded-lg bg-gray-100 shadow-lg md:col-span-2 md:h-80">
                        <img src="images/nursery4.jpg" loading="lazy" alt="Photo by Magicle" class="absolute inset-0 h-full w-full object-cover object-center transition duration-200 group-hover:scale-110" />

                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-800 via-transparent to-transparent opacity-50">
                        </div>
                    </a>
                    <!-- image - end -->

                    <!-- image - start -->
                    <a href="#"
                        class="group relative flex h-48 items-end overflow-hidden rounded-lg bg-gray-100 shadow-lg md:col-span-2 md:h-80">
                        <img src="images/nursery5.jpg" loading="lazy" alt="Photo by Martin Sanchez" class="absolute inset-0 h-full w-full object-cover object-center transition duration-200 group-hover:scale-110" />

                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-800 via-transparent to-transparent opacity-50">
                        </div>
                    </a>
                    <!-- image - end -->

                    <!-- image - start -->
                    <a href="#"
                        class="group relative flex h-48 items-end overflow-hidden rounded-lg bg-gray-100 shadow-lg md:h-80">
                        <img src="images/nursery6.jpg" loading="lazy" alt="Photo by Lorenzo Herrera" class="absolute inset-0 h-full w-full object-cover object-center transition duration-200 group-hover:scale-110" />

                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-800 via-transparent to-transparent opacity-50">
                        </div>
                    </a>
                    <!-- image - end -->
                </div>
            </div>
        </div>

    <!-- Footer -->
        @include('partials.footer')

    <script>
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

        // Global search redirect to shop-plants
        function bindGlobalSearch(el){
            if (!el) return;
            el.addEventListener('keydown', function(e){
                if (e.key === 'Enter') {
                    const term = (e.target.value || '').trim();
                    if (term) window.location.href = '/shop-plants?q=' + encodeURIComponent(term);
                }
            });
        }
        bindGlobalSearch(document.getElementById('globalSearch'));
        bindGlobalSearch(document.getElementById('globalSearchMobile'));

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


        // Plants Carousel - Responsive with 1 featured + 3 regular cards per slide
        class PlantsCarousel {
            constructor() {
                this.carousel = document.getElementById('plantsCarousel');
                this.slides = document.querySelectorAll('#plantsCarousel > div');
                this.prevBtn = document.getElementById('prevBtn');
                this.nextBtn = document.getElementById('nextBtn');
                this.dots = document.querySelectorAll('#carouselDots button');
                
                this.currentSlide = 0;
                this.isAnimating = false;
                this.autoSlideInterval = null;
                this.totalSlides = this.slides.length;
                
                this.init();
            }
            
            init() {
                this.setupEventListeners();
                this.addHoverEffects();
                this.updateCarousel();
                this.updateDots();
                this.animateCards();
                this.startAutoSlide();
            }
            
            setupEventListeners() {
                // Navigation buttons
                this.prevBtn.addEventListener('click', () => this.handleNavigation('prev'));
                this.nextBtn.addEventListener('click', () => this.handleNavigation('next'));
                
                // Dot indicators
                this.dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => this.handleNavigation('dot', index));
                });
                
                // Pause auto-slide on hover
                this.carousel.addEventListener('mouseenter', () => this.stopAutoSlide());
                this.carousel.addEventListener('mouseleave', () => this.startAutoSlide());
                
                // Touch/swipe support
                this.setupTouchEvents();
            }
            
            setupTouchEvents() {
                let startX = 0;
                let endX = 0;
                
                this.carousel.addEventListener('touchstart', (e) => {
                    startX = e.touches[0].clientX;
                    this.stopAutoSlide();
                });
                
                this.carousel.addEventListener('touchend', (e) => {
                    endX = e.changedTouches[0].clientX;
                    const diff = startX - endX;
                    
                    if (Math.abs(diff) > 50) {
                        if (diff > 0) {
                            this.handleNavigation('next');
                        } else {
                            this.handleNavigation('prev');
                        }
                    }
                    
                    setTimeout(() => this.startAutoSlide(), 6000);
                });
            }
            
            addHoverEffects() {
                // Featured card hover effects
                document.querySelectorAll('.featured-card').forEach(card => {
                    card.addEventListener('mouseenter', () => {
                        if (this.isCurrentSlide(card)) {
                            card.style.transform = 'scale(1.05) translateY(-8px)';
                            card.style.boxShadow = '0 30px 60px -12px rgba(16,185,129,0.4)';
                        }
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        if (this.isCurrentSlide(card)) {
                            card.style.transform = 'scale(1) translateY(-8px)';
                            card.style.boxShadow = '0 25px 50px -12px rgba(16,185,129,0.3)';
                        }
                    });
                });
                
                // Regular card hover effects
                document.querySelectorAll('.regular-card').forEach(card => {
                    card.addEventListener('mouseenter', () => {
                        if (this.isCurrentSlide(card)) {
                            card.style.transform = 'translateY(-4px)';
                            card.style.boxShadow = '0 20px 40px -12px rgba(16,185,129,0.25)';
                        }
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        if (this.isCurrentSlide(card)) {
                            card.style.transform = 'translateY(0)';
                            card.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.1)';
                        }
                    });
                });
            }
            
            isCurrentSlide(card) {
                const slide = card.closest('#plantsCarousel > div');
                return Array.from(this.slides).indexOf(slide) === this.currentSlide;
            }
            
            handleNavigation(type, index = null) {
                if (this.isAnimating) return;
                
                this.stopAutoSlide();
                
                switch (type) {
                    case 'next':
                        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                        break;
                    case 'prev':
                        this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                        break;
                    case 'dot':
                        if (index !== null && index !== this.currentSlide) {
                            this.currentSlide = index;
                        } else {
                            this.startAutoSlide();
                            return;
                        }
                        break;
                }
                
                this.updateCarousel();
                this.updateDots();
                this.animateCards();
                
                // Restart auto-slide after delay
                setTimeout(() => this.startAutoSlide(), 6000);
            }
            
            updateCarousel() {
                if (this.isAnimating) return;
                this.isAnimating = true;
                
                const translateX = -this.currentSlide * 100;
                this.carousel.style.transform = `translateX(${translateX}%)`;
                
                // Reset all cards
                document.querySelectorAll('.featured-card, .regular-card').forEach(card => {
                    card.style.transform = '';
                    card.style.boxShadow = '';
                    card.style.zIndex = '1';
                });
                
                    setTimeout(() => {
                    this.isAnimating = false;
                }, 100);
            }
            
            animateCards() {
                const currentSlideElement = this.slides[this.currentSlide];
                if (!currentSlideElement) return;
                
                // Animate featured card
                const featuredCard = currentSlideElement.querySelector('.featured-card');
                if (featuredCard) {
                    featuredCard.style.transform = 'scale(1) translateY(-8px)';
                    featuredCard.style.boxShadow = '0 25px 50px -12px rgba(16,185,129,0.3)';
                    featuredCard.style.zIndex = '10';
                    featuredCard.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    
                    // Entrance animation for featured card
                    featuredCard.animate([
                        { opacity: 0, transform: 'scale(0.9) translateY(20px)' },
                        { opacity: 1, transform: 'scale(1) translateY(-8px)' }
                    ], { 
                        duration: 800, 
                        easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                        fill: 'forwards'
                    });
                }
                
                // Animate regular cards with stagger
                const regularCards = currentSlideElement.querySelectorAll('.regular-card');
                regularCards.forEach((card, index) => {
                    card.style.transition = 'all 0.4s ease-out';
                    setTimeout(() => {
                        card.animate([
                            { opacity: 0, transform: 'translateY(20px)' },
                            { opacity: 1, transform: 'translateY(0)' }
                        ], { 
                            duration: 600, 
                            easing: 'ease-out',
                            fill: 'forwards'
                        });
                    }, index * 150);
                });
            }
            
            updateDots() {
                this.dots.forEach((dot, index) => {
                    if (index === this.currentSlide) {
                        dot.classList.remove('bg-gray-300', 'hover:bg-gray-400');
                        dot.classList.add('bg-emerald-600');
                    } else {
                        dot.classList.remove('bg-emerald-600');
                        dot.classList.add('bg-gray-300', 'hover:bg-gray-400');
                    }
                });
            }
            
            startAutoSlide() {
                this.autoSlideInterval = setInterval(() => {
                    this.handleNavigation('next');
                }, 5000);
            }
            
            stopAutoSlide() {
                if (this.autoSlideInterval) {
                    clearInterval(this.autoSlideInterval);
                    this.autoSlideInterval = null;
                }
            }
        }
        
        // Initialize carousel when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new PlantsCarousel();
        });
        
        // Add click functionality to plant cards
        plantCards.forEach(card => {
            card.addEventListener('click', () => {
                const plantType = card.getAttribute('data-plant');
                // You can add navigation to specific plant details here
                console.log(`Clicked on ${plantType} plant`);
            });
        });

        // Toggle additional plants visibility
        function toggleAdditionalPlants() {
            const additionalPlants = document.getElementById('additionalPlants');
            const showMoreBtn = document.getElementById('showMoreBtn');
            
            if (additionalPlants.classList.contains('hidden')) {
                additionalPlants.classList.remove('hidden');
                additionalPlants.classList.add('grid');
                showMoreBtn.innerHTML = '<i class="fas fa-minus mr-2"></i>Show Less';
            } else {
                additionalPlants.classList.add('hidden');
                additionalPlants.classList.remove('grid');
                showMoreBtn.innerHTML = '<i class="fas fa-plus mr-2"></i>Show More Plants';
            }
        }
        </script>
    </body>
</html>
