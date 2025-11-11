<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth Test - Efres Seedlings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">Authentication Test Page</h1>
        
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-semibold mb-4">Auth State Debug</h2>
            <div id="authDebug" class="text-sm text-gray-600">
                Loading...
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-semibold mb-4">Navigation Test</h2>
            <div class="flex items-center space-x-8">
                <!-- Account (Login / Account dropdown) -->
                <a id="authLink" href="/login" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group">
                    <i id="authIcon" class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                    <span id="authText" class="font-sm text-sm tracking-normal">ACCOUNT</span>
                </a>
                <!-- Account dropdown (visible when logged in) -->
                <div id="accountMenuContainer" class="dropdown hidden" style="display: none;">
                    <button class="flex items-center space-x-2 text-gray-700 hover:text-emerald-700 transition-all duration-200 px-3 py-2 ">
                        <i class="fas fa-user text-xl group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="text-sm font-medium tracking-normal">ACCOUNT</span>
                        <i class="fas fa-chevron-down text-xs dropdown-arrow"></i>
                    </button>
                    <div class="dropdown-menu mt-2 bg-white/95 backdrop-blur border border-gray-200 rounded-xl shadow-xl w-64 p-2">
                        <div class="px-3 py-2 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900" id="userNameDisplay">Welcome!</p>
                            <p class="text-xs text-gray-500" id="userEmailDisplay">Customer Account</p>
                        </div>
                        <a href="/shop-plants?filter=favorites" class="group flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">
                            <i class="fas fa-heart w-5 mr-3 text-gray-500 transition-colors group-hover:text-emerald-700"></i>
                            <span class="text-sm font-medium">FAVORITES</span>  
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
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Manual Controls</h2>
            <div class="space-y-4">
                <button onclick="showAccountMenu()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Force Show Account Menu
                </button>
                <button onclick="hideAccountMenu()" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Force Hide Account Menu
                </button>
                <button onclick="checkAuth()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                    Check Auth State
                </button>
            </div>
        </div>
    </div>

    <script>
        function showAccountMenu() {
            const accountMenu = document.getElementById('accountMenuContainer');
            if (accountMenu) {
                accountMenu.classList.remove('hidden');
                accountMenu.style.display = 'block';
                console.log('Account menu shown');
            }
        }
        
        function hideAccountMenu() {
            const accountMenu = document.getElementById('accountMenuContainer');
            if (accountMenu) {
                accountMenu.classList.add('hidden');
                accountMenu.style.display = 'none';
                console.log('Account menu hidden');
            }
        }
        
        function checkAuth() {
            console.log('Current auth state:', window.initialAuthState);
            if (window.checkAuthState) {
                window.checkAuthState(true);
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const debugDiv = document.getElementById('authDebug');
            debugDiv.innerHTML = `
                <p><strong>Initial Auth State:</strong> ${JSON.stringify(window.initialAuthState, null, 2)}</p>
                <p><strong>Auth Link Element:</strong> ${document.getElementById('authLink') ? 'Found' : 'Not Found'}</p>
                <p><strong>Account Menu Element:</strong> ${document.getElementById('accountMenuContainer') ? 'Found' : 'Not Found'}</p>
            `;
        });
    </script>
</body>
</html>
