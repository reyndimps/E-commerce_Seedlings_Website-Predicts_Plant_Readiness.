<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Plant Details - Efres Seedlings</title>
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
            console.log('Plants-cart page loaded');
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
        .plant-image {
            transition: transform 0.3s ease;
        }
        .plant-image:hover {
            transform: scale(1.05);
        }
        .quantity-btn {
            transition: all 0.2s ease;
        }
        .quantity-btn:hover {
            transform: scale(1.1);
        }
        .reserve-btn {
            transition: all 0.3s ease;
        }
        .reserve-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
        }
        .thumbnail-image {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        .thumbnail-main-image {
            object-fit: contain;
            width: 100%;
            height: 100%;
        }
        .thumbnail-generated-image {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        .main-plant-image {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        .main-plant-image-contain {
            object-fit: contain;
            width: 100%;
            height: 100%;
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
                        <a href="/shop-plants" class="nav-link text-emerald-600 font-medium text-sm uppercase tracking-wide transition-all duration-200 relative group">Plants<span class="absolute inset-x-0 -bottom-1 h-0.5 bg-emerald-600 scale-x-100 transition-transform duration-200"></span></a>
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
                <span class="text-gray-900">Plant Details</span>
            </nav>
        </div>
    </div>

    <main class="min-h-screen py-4 bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex items-start justify-between gap-6">
                <div>
                    <a href="/shop-plants" class="text-md text-gray-500 hover:text-gray-800"><i class="fas fa-angle-left mr-2"></i>Back to Plants</a>
                    <h1 class="text-4xl font-bold text-gray-900 mt-3 mb-2 font-display">Plant Details</h1>
                    <p class="mt-2 text-gray-600">Review your reserved plants and adjust quantities before completing your reservation.</p>
                </div>
            </div>
        </div>

        <!-- plant details -->
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Gallery -->
                        <div class="grid grid-cols-[64px,1fr] gap-4 items-start">
                            <div class="space-y-3">
                                <button class="w-16 h-16 rounded-xl border border-gray-200 overflow-hidden bg-white">
                                    <img id="thumb1" src="" class="hidden" alt="thumb">
                                </button>
                                <button class="w-16 h-16 rounded-xl border border-gray-200 overflow-hidden bg-white">
                                    <img id="thumb2" src="" class="hidden" alt="thumb">
                                </button>
                                <button class="w-16 h-16 rounded-xl border border-gray-200 overflow-hidden bg-white">
                                    <img id="thumb3" src="" class="hidden" alt="thumb">
                                </button>
                                <button class="w-16 h-16 rounded-xl border border-gray-200 overflow-hidden bg-white">
                                    <img id="thumb4" src="" class="hidden" alt="thumb">
                                </button>
                            </div>
                            <div class="aspect-[4/3] rounded-2xl bg-gray-50 border border-gray-200 overflow-hidden">
                                <img id="plantImageMain" class="main-plant-image cover" src="" alt="Plant image" style="visibility: hidden;">
                            </div>
                        </div>
                        <!-- Details -->
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h2 id="plantTitle" class="text-3xl font-bold text-gray-900 font-display tracking-tight">Plant</h2>
                                <span id="statusBadge" class="text-xs px-2 py-1 rounded-full uppercase tracking-wide text-gray-600 bg-gray-100">—</span>
                            </div>
                            <p id="varietyUnderTitle" class="text-[15px] text-gray-500 mb-3">—</p>

                            <div class="flex items-end gap-3 mb-2 pt-2">
                                <span id="plantPrice" class="text-2xl font-bold text-gray-900">₱0.00</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700 mb-3">
                                <div class="sm:col-span-2"><span class="font-medium">Batch:</span> <span id="plantBatch">—</span></div>
                                <div><span class="font-medium">Date Planted:</span> <span id="datePlanted">—</span></div>
                                <div id="expectedReadyWrapper" class="hidden">
                                    <span class="font-medium">Expected on:</span>
                                    <span id="expectedReady">—</span>
                                </div>
                            </div>

                            <p id="plantDescription" class="text-gray-600 text-sm leading-6 mb-6 pt-2">
                                Premium quality plant grown with care at our nursery.
                            </p>

                            <div class="flex flex-wrap items-center gap-4">
                                <button id="addToCartBtn" class="h-[48px] px-20 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold inline-flex items-center gap-2" onclick="addCurrentPlantToReservation()">
                                    <span>Add to Cart</span>
                                    <i class="fas fa-shopping-bag text-sm"></i>
                                </button>
                                <button id="favoriteBtn" class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 hover:bg-emerald-200 inline-flex items-center justify-center" aria-label="favorite" onclick="toggleFavoriteForCurrentPlant()" title="Add to favorites">
                                    <i id="favoriteIcon" class="far fa-heart"></i>
                                </button>
                                <div class="ml-auto flex items-center gap-3 text-gray-500">
                                    <span class="text-sm">Share:</span>
                                    <i class="fab fa-facebook cursor-pointer hover:text-gray-700"></i>
                                    <i class="fab fa-twitter cursor-pointer hover:text-gray-700"></i>
                                    <i class="fab fa-pinterest cursor-pointer hover:text-gray-700"></i>
                                </div>
                            </div>

                            <div class="mt-8 pt-4 border-t border-gray-100 text-sm text-gray-600">
                                <div class="mb-2"><span class="font-medium text-gray-700">Category:</span> Fruits</div>
                                <div><span class="font-medium text-gray-700">Tags:</span> <span id="metaTags">—</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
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

        // Populate plant details from API
        const plantDescriptions = {
            'mango': 'Mango is a sun-loving tropical tree prized for its sweet, aromatic fruits. It thrives in warm climates with well-drained soil and benefits from regular pruning to keep a strong, productive canopy.',
            'avocado': 'Avocado is an evergreen tree known for nutrient-dense fruits rich in healthy fats. It prefers slightly acidic, well-drained soil and steady moisture without waterlogging.',
            'cacao': 'Cacao is an understory tree that flourishes in humid, partly shaded conditions. Its pods contain beans fermented and dried to make chocolate, requiring consistent moisture and shelter from harsh winds.',
            'durian': 'Durian is a vigorous tropical tree producing large, fragrant fruits. It thrives in deep, well-drained soils with ample organic matter and needs uniform rainfall or irrigation to avoid stress.',
            'lanzones': 'Lanzones (Langsat) is a compact tree that bears clusters of sweet, translucent fruit. It prefers fertile, well-drained soil and benefits from mulching to conserve soil moisture.',
            'rambutan': 'Rambutan produces hairy, bright-red fruits with a juicy, sweet flesh. It grows best in humid areas with regular rainfall and protection from prolonged dry spells.',
            'guava': 'Guava is a hardy, fast-growing fruit tree with fragrant blossoms and vitamin C–rich fruit. It tolerates a wide range of soils and responds well to light, regular pruning.',
            'calamansi': 'Calamansi is a compact citrus ideal for backyards and containers. It bears abundantly with full sun, balanced fertilization, and consistent watering in well-drained media.',
            'pomelo': 'Pomelo is the largest citrus, producing thick-rinded fruit with sweet, mild segments. It prefers full sun, good airflow, and soil that drains freely to prevent root issues.',
            'dalandan': 'Dalandan (Seville orange) is a robust citrus valued for its tangy juice. It thrives in sunny sites with moderate watering and periodic feeding for steady fruiting.',
            'langka': 'Langka (Jackfruit) is a prolific tropical tree producing giant, aromatic fruits. It needs space, sunlight, and fertile, well-drained soil to support strong growth and heavy yields.',
            'lemon': 'Lemon is a classic citrus bearing year-round with bright, zesty fruit. It favors full sun, regular feeding, and careful watering to keep roots healthy and productive.'
        };

        function cacheKeyFor(id){ return 'lastPlantDetail:'+ String(id); }
        function readCachedPlant(id){ try { return JSON.parse(localStorage.getItem(cacheKeyFor(id))||'null'); } catch { return null; } }
        function writeCachedPlant(id, plant){ try { localStorage.setItem(cacheKeyFor(id), JSON.stringify(plant)); } catch(e){} }

        // Generate image paths based on plant type
        function generatePlantImages(plantType) {
            const plantTypeLower = plantType.toLowerCase();
            const imagePaths = [];
            
            // Generate paths for the 4 images based on plant type
            // Try both .jpg and .jpeg extensions
            for (let i = 1; i <= 4; i++) {
                imagePaths.push(`/images/${plantTypeLower}_${i}.jpg`);
                imagePaths.push(`/images/${plantTypeLower}_${i}.jpeg`);
            }
            
            return imagePaths;
        }

        // Generate available image paths for a plant type (only existing images)
        async function generateAvailablePlantImages(plantType) {
            const plantTypeLower = plantType.toLowerCase();
            const availableImages = [];
            
            // Check for images 1-4, trying both .jpg and .jpeg
            for (let i = 1; i <= 4; i++) {
                const jpgPath = `/images/${plantTypeLower}_${i}.jpg`;
                const jpegPath = `/images/${plantTypeLower}_${i}.jpeg`;
                
                // Check if .jpg exists
                const jpgExists = await checkImageExists(jpgPath);
                if (jpgExists) {
                    availableImages.push(jpgPath);
                } else {
                    // Check if .jpeg exists
                    const jpegExists = await checkImageExists(jpegPath);
                    if (jpegExists) {
                        availableImages.push(jpegPath);
                    }
                }
            }
            
            return availableImages;
        }

        // Add some fallback images if needed (generic plant images)
        function getFallbackImages() {
            return [
                '/images/nursery1.jpg',
                '/images/nursery2.jpg', 
                '/images/nursery3.jpg',
                '/images/nursery4.jpg'
            ];
        }

        // Helper function to check if image exists
        function checkImageExists(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => resolve(true);
                img.onerror = () => resolve(false);
                img.src = src;
            });
        }

        // Helper function to try loading image with fallback
        function tryLoadImage(src, onSuccess, onError) {
            const img = new Image();
            img.onload = () => onSuccess(src);
            img.onerror = () => onError();
            img.src = src;
        }

        // Helper function to get correct image source with .jpeg support
        function getPlantImageSrc(imagePath) {
            if (!imagePath) {
                return null;
            }
            
            // Check if it's a public images path (starts with 'images/')
            if (imagePath.startsWith('images/')) {
                return `/${imagePath}`;
            }
            
            // Otherwise, assume it's a storage path
            return `/storage/${imagePath}`;
        }

        async function renderPlant(plant){
            if (!plant) return;
            
            // Generate image paths based on plant type
            const plantType = String(plant.seed_type || '').toLowerCase();
            let imagePaths = await generateAvailablePlantImages(plantType);
            
            // If we don't have enough images, add some fallback images
            if (imagePaths.length < 3) {
                const fallbackImages = getFallbackImages();
                const neededFallbacks = 3 - imagePaths.length;
                imagePaths.push(...fallbackImages.slice(0, neededFallbacks));
            }
            
            // Create array of all images: main image first (handle storage vs public), then the available generated images
            const allImages = [];
            if (plant.image) {
                const path = String(plant.image || '');
                const isPublic = path.startsWith('images/');
                const firstSrc = isPublic ? `/${path}` : `/storage/${path}`;
                allImages.push(firstSrc);
            }
            allImages.push(...imagePaths);
            
            // Main image with .jpeg fallback support
            const img = document.getElementById('plantImageMain');
            const mainSrc = allImages[0] || '';
            if (mainSrc) {
                // First image (thumb1) always uses contain - this is the main database image
                img.classList.remove('main-plant-image');
                img.classList.add('main-plant-image-contain');
                
                // Try to load main image with .jpeg fallback
                tryLoadImage(mainSrc,
                    (src) => {
                        // Image loaded successfully
                        img.src = src;
                        img.style.visibility = 'visible';
                    },
                    () => {
                        // Image failed to load, try .jpeg fallback if it was .jpg
                        if (mainSrc.endsWith('.jpg')) {
                            const jpegSrc = mainSrc.replace('.jpg', '.jpeg');
                            tryLoadImage(jpegSrc,
                                (src) => {
                                    img.src = src;
                                    img.style.visibility = 'visible';
                                },
                                () => {
                                    // Both .jpg and .jpeg failed, show placeholder
                                    img.style.visibility = 'visible';
                                }
                            );
                        } else {
                            // Not a .jpg file or already tried .jpeg, show placeholder
                            img.style.visibility = 'visible';
                        }
                    }
                );
            }
            img.alt = plant.seed_type || 'Plant image';
            
            // Load thumbnail images with .jpeg fallback support
            const thumbs = [document.getElementById('thumb1'), document.getElementById('thumb2'), document.getElementById('thumb3'), document.getElementById('thumb4')];
            const isDbUpload = plant.image && !String(plant.image).startsWith('images/');
            
            thumbs.forEach((thumb, index) => {
                if (thumb) {
                    const thumbSrc = allImages[index] || '';
                    if (thumbSrc) {
                        // Try to load the image with fallback for .jpeg
                        tryLoadImage(thumbSrc, 
                            (src) => {
                                // Image loaded successfully
                                thumb.src = src;
                                thumb.classList.remove('hidden');
                                
                                // Apply different CSS classes based on image type
                                if (index === 0 && isDbUpload) {
                                    // First thumbnail is main database image - use contain
                                    thumb.classList.remove('thumbnail-generated-image');
                                    thumb.classList.add('thumbnail-main-image');
                                } else {
                                    // Generated images (thumbnails 2, 3, 4) - use cover
                                    thumb.classList.remove('thumbnail-main-image');
                                    thumb.classList.add('thumbnail-generated-image');
                                }
                                
                                thumb.onclick = () => { 
                                    img.src = src; 
                                    
                                    // Apply correct CSS class to main image based on which thumbnail was clicked
                                    if (index === 0) {
                                        // First thumbnail (thumb1) - always use contain
                                        img.classList.remove('main-plant-image');
                                        img.classList.add('main-plant-image-contain');
                                    } else {
                                        // Other thumbnails (thumb2, thumb3, thumb4) - use cover
                                        img.classList.remove('main-plant-image-contain');
                                        img.classList.add('main-plant-image');
                                    }
                                    
                                    // Add visual feedback
                                    thumbs.forEach(t => t.parentElement.classList.remove('ring-2', 'ring-emerald-500'));
                                    thumb.parentElement.classList.add('ring-2', 'ring-emerald-500');
                                };
                            },
                            () => {
                                // Image failed to load, try .jpeg fallback if it was .jpg
                                if (thumbSrc.endsWith('.jpg')) {
                                    const jpegSrc = thumbSrc.replace('.jpg', '.jpeg');
                                    tryLoadImage(jpegSrc,
                                        (src) => {
                                            thumb.src = src;
                                            thumb.classList.remove('hidden');
                                            
                                            // Apply different CSS classes based on image type
                                            if (index === 0 && isDbUpload) {
                                                thumb.classList.remove('thumbnail-generated-image');
                                                thumb.classList.add('thumbnail-main-image');
                                            } else {
                                                thumb.classList.remove('thumbnail-main-image');
                                                thumb.classList.add('thumbnail-generated-image');
                                            }
                                            
                                            thumb.onclick = () => { 
                                                img.src = src; 
                                                
                                                // Apply correct CSS class to main image based on which thumbnail was clicked
                                                if (index === 0) {
                                                    img.classList.remove('main-plant-image');
                                                    img.classList.add('main-plant-image-contain');
                                                } else {
                                                    img.classList.remove('main-plant-image-contain');
                                                    img.classList.add('main-plant-image');
                                                }
                                                
                                                // Add visual feedback
                                                thumbs.forEach(t => t.parentElement.classList.remove('ring-2', 'ring-emerald-500'));
                                                thumb.parentElement.classList.add('ring-2', 'ring-emerald-500');
                                            };
                                        },
                                        () => {
                                            // Both .jpg and .jpeg failed, hide thumbnail
                                            thumb.classList.add('hidden');
                                        }
                                    );
                                } else {
                                    // Not a .jpg file or already tried .jpeg, hide thumbnail
                                    thumb.classList.add('hidden');
                                }
                            }
                        );
                    } else {
                        thumb.classList.add('hidden');
                    }
                }
            });
            
            // Set first thumbnail as active
            if (thumbs[0]) {
                thumbs[0].parentElement.classList.add('ring-2', 'ring-emerald-500');
            }
            
            // Texts
            document.getElementById('plantTitle').textContent = plant.seed_type || 'Plant';
            document.getElementById('varietyUnderTitle').textContent = plant.varieties ? String(plant.varieties) : '—';
            const badge = document.getElementById('statusBadge');
            const status = plant.status && String(plant.status).trim().length > 0 ? plant.status : '—';
            badge.textContent = status;
            badge.className = `text-sm px-2 py-1 rounded ${status==='Available'?'text-[#2C742F] bg-[#20B526] bg-opacity-20':status==='Reserved'?'text-orange-700 bg-orange-100':status==='—'?'text-gray-600 bg-gray-100':'text-gray-700 bg-gray-100'}`;
            const price = Number(plant.price || 0);
            document.getElementById('plantPrice').textContent = `₱${price.toLocaleString()}`;
            const seed = String(plant.seed_type || '').toLowerCase();
            const matchedKey = Object.keys(plantDescriptions).find(k => seed.includes(k));
            const generic = 'Premium quality plant grown with care at our nursery.';
            const dbDescription = [plant.description, plant.long_description, plant.details]
                .map(v => (v === undefined || v === null) ? '' : String(v).trim())
                .find(v => v.length > 0);
            const finalDescription = matchedKey ? plantDescriptions[matchedKey] : (dbDescription || generic);
            document.getElementById('plantDescription').textContent = finalDescription;
            const batchEl = document.getElementById('plantBatch');
            if (batchEl) batchEl.textContent = plant.batch_number || plant.batchNumber || '—';
            const dateEl = document.getElementById('datePlanted');
            const rawDate = plant.date_planted || plant.datePlanted || plant.planted_at;
            if (dateEl) {
                if (rawDate) {
                    const d = new Date(rawDate);
                    dateEl.textContent = isNaN(d.getTime()) ? String(rawDate) : d.toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });
                } else { dateEl.textContent = '—'; }
            }
            // Expected ready date (only when not available)
            try {
                const expectedWrap = document.getElementById('expectedReadyWrapper');
                const expectedEl = document.getElementById('expectedReady');
                const expectedRaw = plant.expected_date || plant.expectedDate;
                const isAvailable = String(status).toLowerCase() === 'available';
                if (expectedWrap && expectedEl) {
                    if (!isAvailable) {
                        if (expectedRaw) {
                            const ed = new Date(expectedRaw);
                            expectedEl.textContent = isNaN(ed.getTime()) ? String(expectedRaw) : ed.toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });
                        } else {
                            expectedEl.textContent = '—';
                        }
                        expectedWrap.classList.remove('hidden');
                } else {
                        expectedWrap.classList.add('hidden');
                    }
                }
            } catch (e) {}
        }

        async function populatePlantDetails() {
            const plantId = getPlantIdFromUrl();
            if (!plantId) {
                const fallbackId = localStorage.getItem('lastViewedPlantId');
                if (fallbackId) { window.location.replace('/plants-cart?id=' + encodeURIComponent(fallbackId)); return; }
                showMessage('No plant selected. Redirecting to Plants...', 'error');
                setTimeout(()=>window.location.replace('/shop-plants'), 600);
                return;
            }
            localStorage.setItem('lastViewedPlantId', plantId);
            // Render cached version immediately if present
            const cached = readCachedPlant(plantId);
            if (cached) { await renderPlant(cached); }
            try {
                const plant = await fetchPlantDetails(plantId);
                console.log('Batch number:', plant.batch_number);
                console.log('Stock:', plant.stock);
                console.log('Date planted:', plant.date_planted);
                await renderPlant(plant);
                writeCachedPlant(plantId, plant);
                

                // Batch / Date already set in renderPlant; keep logs
                try {
                    console.log('Date set, batch set.');
                } catch (error) {
                    console.error('Error setting plant details:', error);
                }

                // Meta tags: generate tags related to the selected plant
                try {
                    const tags = [];
                    const seedType = (plant.seed_type || '').toString().trim();
                    const variety = (plant.varieties || '').toString().trim();
                    if (seedType) tags.push(seedType);
                    if (variety) tags.push(variety);
                    if (seedType && variety) tags.push(`${variety} ${seedType}`);
                    if (seedType) tags.push(`${seedType} seedling`);
                    tags.push('Fruit tree');
                    const meta = document.getElementById('metaTags');
                    console.log('Meta tags element found:', meta);
                    if (meta) {
                        // De-duplicate, keep order
                        const unique = [...new Set(tags.filter(Boolean))];
                        meta.textContent = unique.join(', ');
                        console.log('Tags set to:', unique.join(', '));
                    }
                } catch (error) {
                    console.error('Error setting tags:', error);
                }

                // Thumbnails already synced in renderPlant
            } catch (e) {
                console.error('Failed to populate plant details', e);
            }
        }

        // Function to update reservation count
        async function updateReservationCount() {
            try {
                let data = { success: true, count: 0 };
                const response = await fetch('/api/payments/user/count', { credentials: 'same-origin' });
                if (response.ok) data = await response.json();
                if (data.success) {
                    const countElement = document.getElementById('reservationCount');
                    if (countElement) {
                        countElement.textContent = data.count;
                        countElement.style.display = 'flex';
                    }
                }
            } catch (error) {
                console.error('Error updating reservation count:', error);
            }
        }

        // Listen for auth state changes to update reservation counts
        window.addEventListener('authStateChanged', function(event) {
            updateReservationCount();
        });

        // Get plant ID from URL
        function getPlantIdFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id');
        }

        // Fetch plant details
        async function fetchPlantDetails(plantId) {
            try {
                const response = await fetch(`/api/plants/${plantId}`);
                const data = await response.json();
                
                if (data.success && data.plant) {
                    return data.plant;
                } else {
                    throw new Error(data.message || 'Plant not found');
                }
            } catch (error) {
                console.error('Error fetching plant details:', error);
                throw error;
            }
        }

        // Favorites helpers (localStorage-based) - shared with shop-plants
        // shop-plants expects key 'plantFavorites' containing an array of plant IDs
        function getFavorites() {
            try { return JSON.parse(localStorage.getItem('plantFavorites') || '[]'); } catch { return []; }
        }
        function saveFavorites(favs) {
            localStorage.setItem('plantFavorites', JSON.stringify(favs));
        }
        function isPlantFavorited(plantId) {
            const favs = getFavorites();
            return favs.map(String).includes(String(plantId));
        }
        function updateFavoriteUI(favorited) {
            const icon = document.getElementById('favoriteIcon');
            const btn = document.getElementById('favoriteBtn');
            if (!icon || !btn) return;
            if (favorited) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.title = 'Remove from favorites';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.title = 'Add to favorites';
            }
        }
        function toggleFavoriteForCurrentPlant() {
            const plantId = getPlantIdFromUrl();
            if (!plantId) return;
            const favs = getFavorites();
            const idx = favs.map(String).indexOf(String(plantId));
            if (idx >= 0) {
                favs.splice(idx, 1);
                saveFavorites(favs);
                updateFavoriteUI(false);
            } else {
                favs.push(Number(plantId));
                saveFavorites(favs);
                updateFavoriteUI(true);
            }
        }

        // Add current plant to reservation (localStorage)
        async function addCurrentPlantToReservation() {
            try {
                const plantId = getPlantIdFromUrl();
                if (!plantId) return;
                const quantity = 1; // fixed quantity now that selector is removed

                const reserved = JSON.parse(localStorage.getItem('reservedPlants') || '[]');
                const existing = reserved.find(p => String(p.id) === String(plantId));
                if (existing) {
                    existing.quantity = (existing.quantity || 1) + quantity;
                    // Update batch_number if it's missing but available in plant data
                    const plant = await fetchPlantDetails(plantId);
                    if (plant && plant.batch_number && !existing.batch_number) {
                        existing.batch_number = plant.batch_number;
                    }
                } else {
                    const plant = await fetchPlantDetails(plantId);
                    reserved.push({
                        id: plant.id,
                        seed_type: plant.seed_type,
                        varieties: plant.varieties,
                        price: parseFloat(plant.price || 0),
                        image: plant.image || null,
                        status: plant.status || 'Available',
                        stock: (typeof plant.display_stock === 'number') ? plant.display_stock : 
                               (typeof plant.stock === 'number') ? plant.stock : 
                               (parseInt(plant.display_stock || plant.stock, 10) || 0),
                        batch_number: plant.batch_number || '', // Include batch number
                        quantity
                    });
                }
                localStorage.setItem('reservedPlants', JSON.stringify(reserved));
                // Optional: update badge then redirect user to reservation cart
                try { updateReservationCount(); } catch(e) {}
                window.location.href = '/reservation-cart';
            } catch (e) {
                console.error('Failed adding to reservation:', e);
            }
        }

        // Initialize once DOM is ready
        document.addEventListener('DOMContentLoaded', function(){
            populatePlantDetails();
            const plantId = getPlantIdFromUrl();
            if (plantId) updateFavoriteUI(isPlantFavorited(plantId));
            // Broadcast storage change so shop-plants page updates if open
            window.addEventListener('storage', function(e){ if(e.key==='plantFavorites'){ /* noop */ } });
        });
    </script>
</body>
</html>
