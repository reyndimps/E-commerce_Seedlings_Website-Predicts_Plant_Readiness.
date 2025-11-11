<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Efres Seedlings')</title>
    <link rel="icon" href="/images/logo.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif}.font-display{font-family:'Playfair Display',serif}</style>
    @stack('styles')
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
                    <!-- Search Bar -->
                        @include('partials.search-layout')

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
            <div class="max-w-[1400px] mx-auto px-4 pb-2 sm:px-6 lg:px-8">
                <div class="flex justify-left items-left py-4">
                    <div class="flex items-center space-x-12">
                        <a href="/" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Home<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/about" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">About<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/shop-plants" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/services" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Services<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/blogs" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Blogs<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
                        <a href="/visit-us" class="nav-link text-gray-600 hover:text-gray-900 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Visit Us<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-200"></span></a>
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

    <main>@yield('content')</main>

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
    </script>
    
    @stack('scripts')
</body>
</html>


