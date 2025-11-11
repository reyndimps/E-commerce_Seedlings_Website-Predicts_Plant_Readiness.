<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>Auth Test - Efres Seedlings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/js/auth-handler.js"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">Authentication Test Page</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Auth Status -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Authentication Status</h2>
                <div id="authStatus" class="space-y-2">
                    <p>Loading...</p>
                </div>
                <button onclick="testAuth()" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Test Auth
                </button>
            </div>
            
            <!-- UI Elements -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">UI Elements</h2>
                
                <!-- Login Link -->
                <a id="authLink" href="/login" class="inline-block bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 mb-4">
                    <i id="authIcon" class="fas fa-user mr-2"></i>
                    <span id="authText">LOGIN</span>
                </a>
                
                <!-- Account Dropdown -->
                <div id="accountMenuContainer" class="hidden">
                    <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 mb-2">
                        <i class="fas fa-user-circle mr-2"></i>
                        ACCOUNT
                        <i class="fas fa-chevron-down ml-2"></i>
                    </button>
                    <div class="bg-white border rounded p-4 mt-2">
                        <p class="font-medium" id="userNameDisplay">Welcome!</p>
                        <p class="text-sm text-gray-500" id="userEmailDisplay">Customer Account</p>
                        <button id="logoutLink" class="mt-2 bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Console Log -->
        <div class="bg-white p-6 rounded-lg shadow mt-6">
            <h2 class="text-xl font-semibold mb-4">Console Log</h2>
            <div id="consoleLog" class="bg-gray-900 text-green-400 p-4 rounded font-mono text-sm h-64 overflow-y-auto">
                <p>Console output will appear here...</p>
            </div>
            <button onclick="clearLog()" class="mt-2 bg-gray-500 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
                Clear Log
            </button>
        </div>
    </div>

    <script>
        // Capture console logs
        const originalLog = console.log;
        const originalError = console.error;
        const logElement = document.getElementById('consoleLog');
        
        function addToLog(message, type = 'log') {
            const timestamp = new Date().toLocaleTimeString();
            const color = type === 'error' ? 'text-red-400' : 'text-green-400';
            logElement.innerHTML += `<p class="${color}">[${timestamp}] ${message}</p>`;
            logElement.scrollTop = logElement.scrollHeight;
        }
        
        console.log = function(...args) {
            originalLog.apply(console, args);
            addToLog(args.join(' '), 'log');
        };
        
        console.error = function(...args) {
            originalError.apply(console, args);
            addToLog(args.join(' '), 'error');
        };
        
        // Test authentication
        async function testAuth() {
            addToLog('Testing authentication...', 'log');
            
            try {
                // Test /check-auth
                const checkResponse = await fetch('/check-auth');
                const checkData = await checkResponse.json();
                addToLog(`/check-auth: ${JSON.stringify(checkData)}`, 'log');
                
                // Test /api/auth/me
                const meResponse = await fetch('/api/auth/me');
                const meData = await meResponse.json();
                addToLog(`/api/auth/me: ${JSON.stringify(meData)}`, 'log');
                
                // Update status display
                updateAuthStatus(checkData, meData);
                
            } catch (error) {
                addToLog(`Error: ${error.message}`, 'error');
            }
        }
        
        function updateAuthStatus(checkData, meData) {
            const statusElement = document.getElementById('authStatus');
            statusElement.innerHTML = `
                <p><strong>Authenticated:</strong> ${checkData.authenticated ? 'Yes' : 'No'}</p>
                <p><strong>User ID:</strong> ${checkData.user_id || 'None'}</p>
                <p><strong>Session ID:</strong> ${checkData.session_id || 'None'}</p>
                <p><strong>User Name:</strong> ${meData.user?.name || 'None'}</p>
                <p><strong>User Role:</strong> ${meData.user?.role || 'None'}</p>
                <p><strong>User Email:</strong> ${meData.user?.email || 'None'}</p>
            `;
        }
        
        function clearLog() {
            logElement.innerHTML = '<p class="text-green-400">Console cleared...</p>';
        }
        
        // Test on page load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(testAuth, 1000); // Wait for auth handler to initialize
        });
        
        // Listen for auth state changes
        window.addEventListener('authStateChanged', function(event) {
            addToLog(`Auth state changed: ${JSON.stringify(event.detail)}`, 'log');
        });
    </script>
</body>
</html>
