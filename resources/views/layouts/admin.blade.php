<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Admin Dashboard') - Efres Seedlings</title>
    <link rel="icon" href="/images/logo.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Load admin theme preference
        document.addEventListener('DOMContentLoaded', function() {
            loadTheme();
        });
        
        async function loadTheme() {
            try {
                const response = await fetch('/api/admin-settings', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.preferences && data.preferences.theme) {
                        applyTheme(data.preferences.theme);
                    }
                }
            } catch (error) {
                console.error('Error loading theme:', error);
            }
        }
        
        function applyTheme(theme) {
            const html = document.documentElement;
            const body = document.body;
            
            if (theme === 'dark') {
                html.classList.add('dark');
                body.classList.add('dark');
            } else if (theme === 'light') {
                html.classList.remove('dark');
                body.classList.remove('dark');
            } else if (theme === 'auto') {
                // Auto theme based on system preference
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    html.classList.add('dark');
                    body.classList.add('dark');
                } else {
                    html.classList.remove('dark');
                    body.classList.remove('dark');
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <style>
        /* Dark theme styles */
        .dark {
            color-scheme: dark;
        }
        
        .dark body {
            background-color: #1f2937;
            color: #f9fafb;
        }
        
        .dark .bg-white {
            background-color: #374151 !important;
            color: #f9fafb;
        }
        
        .dark .bg-gray-50 {
            background-color: #4b5563 !important;
        }
        
        .dark .bg-gray-100 {
            background-color: #6b7280 !important;
        }
        
        .dark .text-gray-900 {
            color: #f9fafb !important;
        }
        
        .dark .text-gray-800 {
            color: #f3f4f6 !important;
        }
        
        .dark .text-gray-700 {
            color: #d1d5db !important;
        }
        
        .dark .text-gray-600 {
            color: #9ca3af !important;
        }
        
        .dark .text-gray-500 {
            color: #6b7280 !important;
        }
        
        .dark .border-gray-200 {
            border-color: #4b5563 !important;
        }
        
        .dark .border-gray-300 {
            border-color: #6b7280 !important;
        }
        
        .dark .border-gray-500 {
            border-color: #9ca3af !important;
        }
        
        .dark .form-input {
            background-color: #4b5563 !important;
            border-color: #6b7280 !important;
            color: #f9fafb !important;
        }
        
        .dark .form-input:focus {
            background-color: #374151 !important;
            border-color: #10b981 !important;
        }
        
        .dark .form-input::placeholder {
            color: #9ca3af !important;
        }
        
        .dark .bg-emerald-100 {
            background-color: #064e3b !important;
        }
        
        .dark .text-emerald-600 {
            color: #34d399 !important;
        }
        
        .dark .bg-emerald-600 {
            background-color: #059669 !important;
        }
        
        .dark .hover\:bg-emerald-700:hover {
            background-color: #047857 !important;
        }
        
        .dark .bg-blue-600 {
            background-color: #1d4ed8 !important;
        }
        
        .dark .hover\:bg-blue-700:hover {
            background-color: #1e40af !important;
        }
        
        .dark .bg-purple-600 {
            background-color: #7c3aed !important;
        }
        
        .dark .hover\:bg-purple-700:hover {
            background-color: #6d28d9 !important;
        }
        
        .dark .bg-gray-600 {
            background-color: #4b5563 !important;
        }
        
        .dark .hover\:bg-gray-700:hover {
            background-color: #374151 !important;
        }
        
        .dark .bg-red-600 {
            background-color: #dc2626 !important;
        }
        
        .dark .hover\:bg-red-700:hover {
            background-color: #b91c1c !important;
        }
        
        .dark .bg-green-600 {
            background-color: #16a34a !important;
        }
        
        .dark .hover\:bg-green-700:hover {
            background-color: #15803d !important;
        }
        
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .stats-animation {
            animation: fadeInUp 0.6s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .sidebar-item:hover {
            background: linear-gradient(90deg, rgba(21, 128, 61, 0.1) 0%, transparent 100%);
        }
        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(21, 128, 61, 0.15) 0%, transparent 100%);
            border-right: 3px solid #15803d;
        }
        .sidebar-item.active i,
        .sidebar-item.active span {
            color: #059669 !important;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white">
    <div class="flex h-screen">
        @php
            $pendingPaymentsCount = \App\Models\Payment::where('status', 'pending')->count();
        @endphp
        <!-- Sidebar -->
        <div id="sidebar" class="bg-white shadow-sm w-[320px] sidebar-transition border-r border-gray-200 flex flex-col h-screen">
            <!-- Logo Section -->
            <div class="flex-shrink-0 -mt-4">
                <div class="flex items-center justify-center">
                    <div class="w-56 h-42 rounded-lg overflow-hidden flex items-center justify-center">
                        <img src="/images/logo-efres.png" alt="Efres Seedlings" class="w-full h-full object-contain">
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 overflow-y-auto py-2 -mt-12">
                <div class="px-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Overview</p>
                </div>
                
                <a href="/admin-dashboard" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'admin-dashboard' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>

                <div class="px-4 mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Plant Operations</p>
                </div>

                <a href="/plant-inventory" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'plant-inventory' || request()->path() === 'add-plant' || request()->path() === 'edit-plant' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-seedling w-5"></i>
                    <span class="ml-3 font-medium">Plant Inventory</span>
                </a>

                <a href="/nursery-management" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'nursery-management' || request()->is('plant-progress*') || request()->path() === 'progress-logs' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-leaf w-5"></i>
                    <span class="ml-3 font-medium">Nursery Management</span>
                </a>

                <a href="/stocks-availability" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'stocks-availability' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-boxes w-5"></i>
                    <span class="ml-3 font-medium">Stocks Availability</span>
                </a>

                


                <div class="px-4 mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Prediction & Analytics</p>
                </div>

                <a href="/plant-maturity-prediction" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'plant-maturity-prediction' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-brain w-5"></i>
                    <span class="ml-3 font-medium">Maturity Prediction</span>
                </a>
                <a href="/batch-progress-tracking" class="sidebar-item flex items-center justify-between px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'batch-progress-tracking' ? 'active text-emerald-600' : '' }}">
                    <div class="flex items-center">
                    <i class="fas fa-chart-line w-5"></i>
                        <span class="ml-3 font-medium">Progress Tracking</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <span id="batch-alerts-count" class="ml-2 text-xs font-semibold bg-emerald-600 rounded-full px-2 py-0.5" style="color:#fff !important;">0</span>
                    </div>
                </a>


                <div class="px-4 mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Customer Management</p>
                </div>
                <a href="/payment-management" class="sidebar-item flex items-center justify-between px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'payment-management' ? 'active text-emerald-600' : '' }}">
                    <div class="flex items-center">
                        <i class="fas fa-credit-card w-5"></i>
                        <span class="ml-3 font-medium">Payments Gateway</span>
                    </div>
                    <span class="ml-2 text-xs font-semibold bg-emerald-600 rounded-full px-2 py-0.5" style="color:#fff !important;">{{ $pendingPaymentsCount ?? 0 }}</span>                </a>
                <a href="/events-calendar" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'events-calendar' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span class="ml-3 font-medium">Transactions Calendar</span>
                </a>
                
                <a href="/customers" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'customers' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="ml-3 font-medium flex items-center">Customers
                        <span id="badgeCustomers" class="ml-2 hidden text-xs bg-blue-600 text-white rounded-full px-2 py-0.5">0</span>
                    </span>
                </a>
                
                <div class="px-4 mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Reports</p>
                </div>

                <a href="/sales-report" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'sales-report' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span class="ml-3 font-medium">Sales Report</span>
                </a>


                <div class="px-4 mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">System</p>
                </div>

                <a href="/admin-settings" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200 {{ request()->path() === 'admin-settings' ? 'active text-emerald-600' : '' }}">
                    <i class="fas fa-cog w-5"></i>
                    <span class="ml-3 font-medium">Settings</span>
                </a>

                <a href="#" onclick="logout()" class="sidebar-item flex items-center px-6 py-3 text-gray-700 hover:text-emerald-600 transition-colors duration-200">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span class="ml-3 font-medium">Logout</span>
                </a>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
          
            <!-- Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="p-4">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

    <div id="global-batch-alert-toasts" class="fixed top-6 right-6 z-[9999] space-y-3"></div>

    <script>
        // Simple authentication check without blocking navigation
        function checkAuthOnLoad() {
            checkAdminAuth(true);
        }

        // Handle page load
        window.addEventListener('load', function() {
            checkAuthOnLoad();
        });

        // Handle visibility change (tab switching) - only check auth, don't block navigation
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                checkAdminAuth(true);
            }
        });

        // Single source of truth for admin auth state
        let isAuthenticated = false;
        let lastAuthCheck = 0;
        const AUTH_CHECK_INTERVAL = 5 * 60 * 1000; // 5 minutes

        // Simplified authentication check without redirects
        async function checkAdminAuth(force = false) {
            const now = Date.now();
            if (!force && now - lastAuthCheck < AUTH_CHECK_INTERVAL) {
                return Promise.resolve(isAuthenticated);
            }

            try {
                const authResponse = await fetch('/check-auth', {
                    method: 'GET',
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                });
                const authData = await authResponse.json();

                if (!authData.authenticated) {
                    isAuthenticated = false;
                    lastAuthCheck = now;
                    // Only redirect to login if not already on login page
                    if (!window.location.pathname.includes('/login')) {
                        window.location.replace('/login');
                    }
                    return false;
                }

                const userResponse = await fetch('/api/auth/me', {
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                });
                const userData = await userResponse.json();

                if (!userData.user || userData.user.role !== 'admin') {
                    isAuthenticated = false;
                    lastAuthCheck = now;
                    // Only redirect to login if not already on login page
                    if (!window.location.pathname.includes('/login')) {
                        window.location.replace('/login');
                    }
                    return false;
                }

                isAuthenticated = true;
                lastAuthCheck = now;
                return true;
            } catch (error) {
                console.error('Auth check failed:', error);
                return isAuthenticated; // Keep current state on error
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', async function() {
            await checkAdminAuth(true); // Force initial check
            if (isAuthenticated) {
                loadUserData();
                try { updateSidebarBadges(); } catch(e) {}
                setInterval(() => { try { updateSidebarBadges(); } catch(e) {} }, 60000);
            }
            // Load global admin preferences
            loadAdminPrefs();
        });

        // Simplified visibility change handler - no aggressive auth checks
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Only check auth occasionally, don't block navigation
                setTimeout(() => {
                    checkAdminAuth();
                }, 1000);
            }
        });

        function loadUserData() {
            const userData = JSON.parse(localStorage.getItem('user_data') || '{"name": "Admin User"}');
            document.getElementById('sidebarAdminName').textContent = userData.name || 'Admin';
        }

        // ---- Global Admin Preferences ----
        function getDefaultPrefs(){
            return {
                rowsPerPageDefault: 10,
                currency: 'PHP',
                currencySymbol: '₱',
                dateFormat: 'MM/DD/YYYY',
                enableEmailNotif: false,
                enableLoginAlerts: false,
                requirePaymentVerify: false,
                sessionTimeout: 30,
                twoFactor: 'off',
                manualOrder: 'yes'
            };
        }
        function loadAdminPrefs(){
            try{
                const p = JSON.parse(localStorage.getItem('admin_prefs')||'{}');
                window.adminPrefs = Object.assign(getDefaultPrefs(), p||{});
            }catch(e){ window.adminPrefs = getDefaultPrefs(); }
            const map = { 'PHP':'₱','USD':'$' };
            window.adminPrefs.currencySymbol = map[window.adminPrefs.currency] || '₱';
        }
        function saveAdminPrefs(p){
            try{ localStorage.setItem('admin_prefs', JSON.stringify(p)); }catch(e){}
            window.adminPrefs = p;
        }
        function formatCurrency(amount){
            const sym = (window.adminPrefs && window.adminPrefs.currencySymbol) || '₱';
            const num = Number(amount||0);
            return `${sym}${num.toLocaleString()}`;
        }
        window.getAdminPrefs = ()=> (window.adminPrefs || getDefaultPrefs());
        window.setAdminPrefs = saveAdminPrefs;
        window.formatCurrency = formatCurrency;

        // --- Sidebar Badges ---
        async function updateSidebarBadges(){
            // Pending payments count
            try {
                const resp = await fetch('/api/payments', { headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' } });
                const data = await resp.json();
                const list = Array.isArray(data.data) ? data.data : (data.payments || []);
                const pending = (list||[]).filter(p => (p.status||'').toLowerCase() === 'pending').length;
                const el = document.getElementById('badgePayments');
                if (el){ el.textContent = pending; el.classList.toggle('hidden', pending === 0); }
            } catch(_) {}

            // New customers today count (approx)
            try {
                const resp = await fetch('/api/customers', { headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' } });
                const data = await resp.json();
                const list = data.data || data.customers || [];
                const today = new Date().toISOString().slice(0,10);
                const count = (list||[]).filter(u => (u.created_at||'').slice(0,10) === today).length;
                const el = document.getElementById('badgeCustomers');
                if (el){ el.textContent = count; el.classList.toggle('hidden', count === 0); }
            } catch(_) {}
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function logout() {
            // Prevent multiple logout attempts
            if (window.loggingOut) return;
            window.loggingOut = true;
            
            // Show immediate visual feedback
            const logoutBtn = document.querySelector('a[onclick="logout()"]');
            if (logoutBtn) {
                logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin w-5"></i><span class="ml-3 font-medium">Logging out...</span>';
                logoutBtn.style.pointerEvents = 'none';
                logoutBtn.style.opacity = '0.7';
            }
            
            // Clear authentication state immediately
            isAuthenticated = false;
            navigationBlocked = false;
            
            // Clear client-side storage immediately (synchronous operations)
            try {
                localStorage.clear();
                sessionStorage.clear();
            } catch (e) {
                console.log('Storage clear failed:', e);
            }
            
            // Fire and forget logout request - don't wait for response
            const logoutRequest = fetch('/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                keepalive: true,
                body: JSON.stringify({}) // Empty body for POST request
            });
            
            // Don't wait for the request - just redirect immediately
            logoutRequest.catch(() => {
                // Silent fail - we're redirecting anyway
            });
            
            // Clear cache asynchronously in background (non-blocking)
            if ('caches' in window) {
                setTimeout(() => {
                    caches.keys().then(names => {
                        Promise.all(names.map(name => 
                            caches.delete(name).catch(() => {})
                        ));
                    }).catch(() => {});
                }, 0);
            }
            
            // Immediate redirect for better user experience
            window.location.replace('/login');
        }

        // Close sidebar when clicking overlay
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            toggleSidebar();
        });

        // Simple sidebar navigation - no blocking
        function handleSidebarClick() {
            // Allow normal navigation - no blocking
            return true;
        }
    </script>

    <!-- Global notification update script -->
    <script>
        // Immediately restore notification count from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const storedCount = localStorage.getItem('batchNotificationCount');
            const alertCountEl = document.getElementById('batch-alerts-count');
            
            if (alertCountEl) {
                const count = storedCount ? parseInt(storedCount) : 0;
                alertCountEl.textContent = count;
            }
            
            // Then update with fresh data
            updateBatchNotifications();
            
            // Update every 60 seconds
            setInterval(updateBatchNotifications, 60000);
        });

        function loadBatchNotificationsDismissed() {
            try {
                const raw = localStorage.getItem('batchNotificationsDismissed_v1');
                const parsed = raw ? JSON.parse(raw) : {};
                return (parsed && typeof parsed === 'object') ? parsed : {};
            } catch (e) {
                return {};
            }
        }

        function filterUnreadBatchNotifications(list) {
            const dismissed = loadBatchNotificationsDismissed();
            return (Array.isArray(list) ? list : []).filter(b => {
                const bn = (b && b.batch_number) ? String(b.batch_number) : '';
                const r = (b && b.readiness) ? String(b.readiness) : '';
                return !(bn && dismissed[bn] && dismissed[bn] === r);
            });
        }

        // Global function to update batch notifications across all pages
        async function updateBatchNotifications() {
            try {
                // Load plants data
                const plantsRes = await fetch('/api/plants/all');
                const plantsData = await plantsRes.json();
                const plants = plantsData.plants || [];

                // Load progress records
                const progressRes = await fetch('/api/plant-progress');
                const progressData = await progressRes.json();
                const progressRecords = progressData.progress?.data || progressData.progress || [];

                // Process batch data to count notifications (exclude available, sold, and grafted status)
                const batchGroups = {};
                plants.forEach(plant => {
                    const status = plant.status?.toLowerCase();
                    if (plant.batch_number && status !== 'available' && status !== 'sold' && status !== 'grafted') {
                        if (!batchGroups[plant.batch_number]) {
                            batchGroups[plant.batch_number] = [];
                        }
                        batchGroups[plant.batch_number].push(plant);
                    }
                });

                const batches = Object.keys(batchGroups).map(batchNumber => {
                    const plantsInBatch = batchGroups[batchNumber];
                    const plantIds = plantsInBatch.map(p => p.id);
                    
                    const batchRecords = progressRecords.filter(record => 
                        plantIds.includes(record.plant_id)
                    );
                    
                    const latestRecord = batchRecords.length > 0 ? 
                        batchRecords.reduce((latest, current) => 
                            new Date(current.record_date) > new Date(latest.record_date) ? current : latest
                        ) : null;

                    const representativePlant = plantsInBatch[0];
                    const planted = representativePlant.date_planted ? new Date(representativePlant.date_planted) : null;
                    const expected = representativePlant.expected_date ? new Date(representativePlant.expected_date) : null;
                    const today = new Date();
                    
                    let progress = 0;
                    let ageWeeks = 0;
                    
                    if (planted && expected) {
                        const totalDays = Math.max(1, Math.floor((expected - planted) / (1000*60*60*24)));
                        const ageDays = Math.max(0, Math.floor((today - planted) / (1000*60*60*24)));
                        progress = Math.min(100, Math.max(0, Math.round((ageDays / totalDays) * 100)));
                        ageWeeks = Math.max(1, Math.ceil(ageDays / 7));
                    }

                    // Get current stage to determine readiness accurately
                    const currentStage = getCurrentStageForBatch(representativePlant.seed_type, ageWeeks);
                    const readiness = getBatchReadiness(representativePlant.seed_type, ageWeeks, progress, currentStage);

                    return {
                        batch_number: batchNumber,
                        seed_type: representativePlant.seed_type,
                        readiness: readiness
                    };
                });

                // Count notifications
                const allNotifications = batches.filter(b => b.readiness === 'grafting' || b.readiness === 'overdue' || b.readiness === 'market');
                const unread = filterUnreadBatchNotifications(allNotifications);
                const totalAlerts = unread.length;

                // Store in localStorage for persistence
                localStorage.setItem('batchNotificationCount', totalAlerts.toString());

                // Update sidebar notification
                const alertCountEl = document.getElementById('batch-alerts-count');
                if (alertCountEl) {
                    alertCountEl.textContent = totalAlerts;
                }

            } catch (error) {
                console.error('Error updating batch notifications:', error);
                // On error, try to restore from localStorage
                const storedCount = localStorage.getItem('batchNotificationCount');
                const alertCountEl = document.getElementById('batch-alerts-count');
                
                if (alertCountEl) {
                    const count = storedCount ? parseInt(storedCount) : 0;
                    alertCountEl.textContent = count;
                }
            }
        }

        // Get current stage based on dataset (matches batch-progress-tracking logic)
        function getCurrentStageForBatch(seedType, ageWeeks) {
            const stageMap = {
                mango: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 23:'Stem Thickening', 30:'Grafting Ready', 35:'Post-Graft Development', 39:'Market Preparation', 42:'Market Ready', 47:'Over-Matured'},
                avocado: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 21:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
                cacao: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
                langka: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 23:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
                dalandan: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 19:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'},
                rambutan: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
                lanzones: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 22:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
                durian: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 23:'Stem Thickening', 30:'Grafting Ready', 35:'Post-Graft Development', 39:'Market Preparation', 42:'Market Ready', 47:'Over-Matured'},
                pomelo: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
                guava: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 20:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'},
                calamansi: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 19:'Stem Thickening', 22:'Grafting Ready', 27:'Post-Graft Development', 31:'Market Preparation', 34:'Market Ready', 39:'Over-Matured'},
                lemon: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 20:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'}
            };
            
            const m = (seedType || '').toString().trim().toLowerCase();
            const stages = stageMap[m] || stageMap.mango;
            const weeks = Object.keys(stages).map(Number).sort((a, b) => a - b);
            
            let currentStage = stages[weeks[0]];
            for (const w of weeks) {
                if (ageWeeks >= w) {
                    currentStage = stages[w];
                } else {
                    break;
                }
            }
            
            return currentStage;
        }

        function getBatchReadiness(seedType, ageWeeks, progress, currentStage) {
            // Check overdue first (based on expected date)
            if (progress >= 100) return 'overdue';
            
            // Use current stage from dataset to determine readiness (more accurate than hardcoded weeks)
            if (currentStage) {
                const stage = currentStage.toLowerCase();
                
                // Check for market readiness stages (from dataset)
                if (stage.includes('market ready') || stage.includes('market preparation')) {
                    return 'market';
                }
                
                // Check for grafting readiness stages (from dataset)
                if (stage.includes('grafting ready') || stage.includes('post-graft development')) {
                    return 'grafting';
                }
                
                // Check for over-matured
                if (stage.includes('over-matured') || stage.includes('over-mature')) {
                    return 'overdue';
                }
            }
            
            // Fallback: Use week-based thresholds from dataset (which matches getCurrentStageForBatch)
            const type = (seedType || '').toString().toLowerCase();
            const stageMap = {
                mango: {30:'Grafting Ready', 42:'Market Ready'},
                avocado: {28:'Grafting Ready', 40:'Market Ready'},
                cacao: {26:'Grafting Ready', 38:'Market Ready'},
                durian: {30:'Grafting Ready', 42:'Market Ready'},
                lanzones: {28:'Grafting Ready', 40:'Market Ready'},
                rambutan: {26:'Grafting Ready', 38:'Market Ready'},
                pomelo: {26:'Grafting Ready', 38:'Market Ready'},
                guava: {24:'Grafting Ready', 36:'Market Ready'},
                calamansi: {22:'Grafting Ready', 34:'Market Ready'},
                lemon: {24:'Grafting Ready', 36:'Market Ready'},
                dalandan: {24:'Grafting Ready', 36:'Market Ready'},
                langka: {28:'Grafting Ready', 40:'Market Ready'}
            };
            
            const thresholds = stageMap[type] || stageMap.mango;
            const graftWeek = parseInt(Object.keys(thresholds).find(w => thresholds[w] === 'Grafting Ready') || '30');
            const marketWeek = parseInt(Object.keys(thresholds).find(w => thresholds[w] === 'Market Ready') || '42');
            
            if (ageWeeks >= marketWeek) return 'market';
            if (ageWeeks >= graftWeek) return 'grafting';
            return 'growing';
        }

        // Make function globally available
        window.updateBatchNotifications = updateBatchNotifications;
    </script>

    <script>
        (function () {
            const containerId = 'global-batch-alert-toasts';
            const activeKey = 'batchGlobalActiveAlerts_v1';
            const lastIdKey = 'batchServerAlertLastId_v1';

            let alertAudioContext = null;
            let beepIntervalId = null;
            let isPolling = false;

            function getContainer() {
                return document.getElementById(containerId);
            }

            function loadActiveAlerts() {
                try {
                    const raw = localStorage.getItem(activeKey);
                    const parsed = raw ? JSON.parse(raw) : [];
                    return Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    return [];
                }
            }

            function saveActiveAlerts(alerts) {
                try {
                    localStorage.setItem(activeKey, JSON.stringify(Array.isArray(alerts) ? alerts : []));
                } catch (e) {
                }
            }

            function loadLastId() {
                try {
                    const raw = localStorage.getItem(lastIdKey);
                    const n = raw ? parseInt(raw, 10) : 0;
                    return Number.isFinite(n) ? n : 0;
                } catch (e) {
                    return 0;
                }
            }

            function saveLastId(id) {
                try {
                    localStorage.setItem(lastIdKey, String(id || 0));
                } catch (e) {
                }
            }

            function normalizeKind(kind) {
                const k = (kind || '').toString().trim().toLowerCase();
                if (k === 'market' || k === 'maturity') return 'market';
                if (k === 'space') return 'space';
                return 'grafting';
            }

            function ensureAlertAudioContext() {
                try {
                    if (!alertAudioContext) {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (Ctx) alertAudioContext = new Ctx();
                    }
                    if (alertAudioContext && alertAudioContext.state === 'suspended') {
                        alertAudioContext.resume().catch(() => {});
                    }
                } catch (e) {
                }
            }

            function playAlertBeepOnce() {
                try {
                    ensureAlertAudioContext();
                    if (!alertAudioContext || alertAudioContext.state !== 'running') return;

                    const o = alertAudioContext.createOscillator();
                    const g = alertAudioContext.createGain();
                    o.type = 'sine';
                    o.frequency.value = 880;
                    g.gain.value = 0.001;
                    o.connect(g);
                    g.connect(alertAudioContext.destination);

                    const now = alertAudioContext.currentTime;
                    g.gain.setValueAtTime(0.001, now);
                    g.gain.exponentialRampToValueAtTime(0.12, now + 0.01);
                    g.gain.exponentialRampToValueAtTime(0.001, now + 0.25);

                    o.start(now);
                    o.stop(now + 0.26);

                    o.onended = () => {
                        try { o.disconnect(); } catch (e) {}
                        try { g.disconnect(); } catch (e) {}
                    };
                } catch (e) {
                }
            }

            function startBeepLoop() {
                if (beepIntervalId) return;
                playAlertBeepOnce();
                beepIntervalId = setInterval(() => {
                    playAlertBeepOnce();
                }, 1200);
            }

            function stopBeepLoop() {
                if (!beepIntervalId) return;
                clearInterval(beepIntervalId);
                beepIntervalId = null;
            }

            function vibrateAlert() {
                try {
                    if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
                } catch (e) {
                }
            }

            function dismissAlert(id) {
                const n = Number(id);
                const active = loadActiveAlerts().filter(a => Number(a.id) !== n);
                saveActiveAlerts(active);
                renderToasts(active);
                if (active.length === 0) stopBeepLoop();
            }

            function renderToasts(alerts) {
                const container = getContainer();
                if (!container) return;
                container.innerHTML = '';

                (alerts || []).forEach(a => {
                    const kind = normalizeKind(a.kind);
                    const accent = (kind === 'market')
                        ? 'bg-emerald-600'
                        : (kind === 'space')
                            ? 'bg-emerald-600'
                            : 'bg-amber-500';
                    const iconColor = (kind === 'market')
                        ? 'text-emerald-600'
                        : (kind === 'space')
                            ? 'text-emerald-600'
                            : 'text-amber-600';

                    const wrapper = document.createElement('div');
                    wrapper.className = 'w-[380px] max-w-[92vw] bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden';

                    const row = document.createElement('div');
                    row.className = 'flex';

                    const accentBar = document.createElement('div');
                    accentBar.className = `w-1.5 ${accent}`;

                    const content = document.createElement('div');
                    content.className = 'p-4 flex-1 relative';

                    const closeBtn = document.createElement('button');
                    closeBtn.type = 'button';
                    closeBtn.className = 'absolute top-2.5 right-2.5 w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-500 hover:text-gray-700 flex items-center justify-center';
                    closeBtn.setAttribute('aria-label', 'Close');
                    closeBtn.innerHTML = '<i class="fas fa-times text-sm"></i>';
                    closeBtn.addEventListener('click', () => dismissAlert(a.id));

                    const titleRow = document.createElement('div');
                    titleRow.className = 'flex items-start justify-between pr-10';

                    const left = document.createElement('div');

                    const titleLine = document.createElement('div');
                    titleLine.className = 'flex items-center space-x-2';

                    const icon = document.createElement('i');
                    icon.className = `fas fa-bell text-sm ${iconColor}`;

                    const title = document.createElement('div');
                    title.className = 'font-semibold text-gray-900';
                    title.textContent = 'Batch Alert';

                    titleLine.appendChild(icon);
                    titleLine.appendChild(title);

                    left.appendChild(titleLine);

                    titleRow.appendChild(left);

                    const msg = document.createElement('div');
                    msg.className = 'mt-2 text-sm text-gray-700 leading-snug';

                    const message = (a.message && String(a.message).trim().length)
                        ? String(a.message)
                        : `Ready for ${kind}`;
                    msg.textContent = message;

                    content.appendChild(closeBtn);
                    content.appendChild(titleRow);
                    content.appendChild(msg);

                    row.appendChild(accentBar);
                    row.appendChild(content);
                    wrapper.appendChild(row);
                    container.appendChild(wrapper);
                });
            }

            function addActiveAlert(alert) {
                const active = loadActiveAlerts();
                const id = Number(alert.id);
                if (Number.isFinite(id) && active.some(a => Number(a.id) === id)) {
                    return { changed: false, active };
                }

                const a = {
                    id: alert.id,
                    kind: alert.kind,
                    batch_number: alert.batch_number,
                    seed_type: alert.seed_type,
                    message: alert.message,
                    created_at: alert.created_at
                };

                active.unshift(a);
                saveActiveAlerts(active);
                return { changed: true, active };
            }

            async function pollServerBatchAlerts() {
                try {
                    if (isPolling) return;
                    isPolling = true;

                    const sinceId = loadLastId();
                    const res = await fetch(`/api/batch-alerts/poll?since_id=${encodeURIComponent(sinceId)}&limit=20`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;

                    const data = await res.json();
                    const alerts = (data && data.alerts) ? data.alerts : [];
                    if (!Array.isArray(alerts) || alerts.length === 0) return;

                    let maxId = sinceId;
                    let anyNew = false;
                    let active = loadActiveAlerts();

                    alerts.forEach(raw => {
                        const id = Number(raw.id);
                        if (Number.isFinite(id)) maxId = Math.max(maxId, id);
                        const result = addActiveAlert(raw);
                        anyNew = anyNew || result.changed;
                        active = result.active;
                    });

                    saveLastId(maxId);

                    if (anyNew) {
                        vibrateAlert();
                        startBeepLoop();
                    }

                    renderToasts(active);
                } catch (e) {
                } finally {
                    isPolling = false;
                }
            }

            async function seedLastIdIfEmpty() {
                try {
                    const lastId = loadLastId();
                    if (lastId > 0) return;

                    // If we already have active alerts rendered (e.g. restored UI state), seed from them
                    const active = loadActiveAlerts();
                    if (Array.isArray(active) && active.length > 0) {
                        let maxActiveId = 0;
                        active.forEach(a => {
                            const id = Number(a && a.id);
                            if (Number.isFinite(id)) maxActiveId = Math.max(maxActiveId, id);
                        });
                        if (maxActiveId > 0) {
                            saveLastId(maxActiveId);
                            return;
                        }
                    }

                    // Otherwise, seed from server latest id so we don't replay old test alerts
                    const res = await fetch('/api/batch-alerts/poll?latest=1', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const latest = Number(data && data.latest_id);
                    if (Number.isFinite(latest) && latest > 0) {
                        saveLastId(latest);
                    }
                } catch (e) {
                }
            }

            document.addEventListener('pointerdown', () => {
                ensureAlertAudioContext();
            }, { once: true });

            document.addEventListener('DOMContentLoaded', async function () {
                const active = loadActiveAlerts();
                renderToasts(active);
                if (active.length > 0) startBeepLoop();

                // If storage was cleared (e.g., after logout/login), avoid replaying old alerts
                await seedLastIdIfEmpty();

                pollServerBatchAlerts();
                setInterval(pollServerBatchAlerts, 5000);
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>