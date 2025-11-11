/**
 * Shared Authentication Handler
 * Handles session-based authentication for all pages
 */

// Global authentication state
let authState = {
    isAuthenticated: false,
    isAdmin: false,
    user: null,
    lastCheck: 0,
    checkInterval: 30 * 1000 // 30 seconds - reduced from 5 minutes for better responsiveness
};

// Initialize authentication on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeAuth();
});

function initializeAuth() {
    // Setup event listeners first
    setupAuthEventListeners();
    
    // Quick initial check - try to determine auth state immediately
    quickAuthCheck();
    
    // Only do full auth check if we don't have server-injected state
    if (!window.initialAuthState) {
        console.log('No server auth state, doing full check');
        checkAuthState(true);
    } else {
        console.log('Using server auth state, skipping initial check');
        // Still do a background verification after a short delay
        setTimeout(() => {
            if (window.initialAuthState.authenticated) {
                checkAuthState(false); // Non-forced check for verification
            }
        }, 2000);
    }
    
    // Check auth state when page becomes visible (but only if it was hidden for a while)
    let wasHidden = false;
    let hiddenTime = 0;
    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'hidden') {
            wasHidden = true;
            hiddenTime = Date.now();
        } else if (wasHidden && (Date.now() - hiddenTime > 10000)) { // Only check if hidden for more than 10 seconds
            wasHidden = false;
            checkAuthState();
        }
    });

    // Handle back/forward navigation (but throttle it)
    let lastPopState = 0;
    window.addEventListener('popstate', function(event) {
        const now = Date.now();
        if (now - lastPopState > 1000) { // Throttle to once per second
            lastPopState = now;
            checkAuthState();
        }
    });
}

// Quick synchronous check to set initial state
function quickAuthCheck() {
    // Use server-injected auth state if available
    if (window.initialAuthState) {
        console.log('Using server-injected auth state:', window.initialAuthState);
        
        if (window.initialAuthState.authenticated) {
            // Set the auth state immediately
            authState.isAuthenticated = true;
            authState.isAdmin = window.initialAuthState.user?.role === 'admin';
            authState.user = window.initialAuthState.user;
            authState.lastCheck = Date.now();
            
            // Update UI immediately - no delays
            updateAuthUI(true, authState.isAdmin, authState.user);
            return;
        } else {
            // User is not authenticated
            updateAuthUI(false, false);
            return;
        }
    }
    
    // Fallback: Check if we have any indicators of being logged in
    const hasSessionIndicators = document.cookie.includes('laravel_session') || 
                                 document.cookie.includes('XSRF-TOKEN');
    
    if (hasSessionIndicators) {
        console.log('Quick auth check: Found session indicators, showing account menu');
        // Optimistically show the account menu while we verify
        const link = document.getElementById('authLink');
        const accountMenu = document.getElementById('accountMenuContainer');
        
        if (link && accountMenu) {
            link.classList.add('hidden');
            accountMenu.classList.remove('hidden');
            
            // Set temporary user info
            const userNameDisplay = document.getElementById('userNameDisplay');
            const userEmailDisplay = document.getElementById('userEmailDisplay');
            if (userNameDisplay) userNameDisplay.textContent = 'Loading...';
            if (userEmailDisplay) userEmailDisplay.textContent = 'Verifying account...';
        }
    }
}

// Prevent multiple simultaneous auth checks
let authCheckInProgress = false;

// Expose checkAuthState to window for debugging
window.checkAuthState = checkAuthState;

function checkAuthState(force = false) {
    const now = Date.now();
    
    // Prevent multiple simultaneous checks
    if (authCheckInProgress) {
        return Promise.resolve(authState.isAuthenticated);
    }
    
    // Use cached result if recent enough
    if (!force && now - authState.lastCheck < authState.checkInterval) {
        return Promise.resolve(authState.isAuthenticated);
    }

    authCheckInProgress = true;
    console.log('Checking auth state...');

    // Use faster fetch with shorter timeout
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 3000); // 3 second timeout

    return fetch('/check-auth', {
        headers: {
            'Cache-Control': 'no-cache',
            'Pragma': 'no-cache'
        },
        signal: controller.signal
    })
    .then(response => {
        clearTimeout(timeoutId);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Auth check result:', data);
        
        if (data.authenticated) {
            // Get user role and data from server with same timeout
            const userController = new AbortController();
            const userTimeoutId = setTimeout(() => userController.abort(), 3000);
            
            return fetch('/api/auth/me', {
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache'
                },
                signal: userController.signal
            })
            .then(response => {
                clearTimeout(userTimeoutId);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(userData => {
                console.log('User data:', userData);
                
                if (userData.user) {
                    authState.isAuthenticated = true;
                    authState.isAdmin = userData.user.role === 'admin';
                    authState.user = userData.user;
                    authState.lastCheck = now;
                    updateAuthUI(true, authState.isAdmin, authState.user);
                    return true;
                } else {
                    authState.isAuthenticated = true;
                    authState.isAdmin = false;
                    authState.user = null;
                    authState.lastCheck = now;
                    updateAuthUI(true, false);
                    return true;
                }
            });
        } else {
            console.log('User not authenticated');
            authState.isAuthenticated = false;
            authState.isAdmin = false;
            authState.user = null;
            authState.lastCheck = now;
            updateAuthUI(false, false);
            return false;
        }
    })
    .catch(error => {
        clearTimeout(timeoutId);
        console.error('Auth check failed:', error);
        
        // If it's a timeout or network error, don't change the UI state
        if (error.name === 'AbortError' || error.message.includes('timeout')) {
            console.log('Auth check timed out, keeping current state');
            return authState.isAuthenticated;
        }
        
        // For other errors, don't update UI - keep current state
        return authState.isAuthenticated;
    })
    .finally(() => {
        authCheckInProgress = false;
    });
}

function updateAuthUI(authenticated, isAdmin, userData = null) {
    console.log('Updating auth UI:', { authenticated, isAdmin, userData });
    
    const link = document.getElementById('authLink');
    const text = document.getElementById('authText');
    const icon = document.getElementById('authIcon');
    const accountMenu = document.getElementById('accountMenuContainer');
    const userNameDisplay = document.getElementById('userNameDisplay');
    const userEmailDisplay = document.getElementById('userEmailDisplay');
    
    console.log('Found elements:', {
        link: !!link,
        text: !!text,
        icon: !!icon,
        accountMenu: !!accountMenu,
        userNameDisplay: !!userNameDisplay,
        userEmailDisplay: !!userEmailDisplay
    });

    if (authenticated) {
        console.log('User is authenticated - showing account menu');
        
        // Hide Login link, show account dropdown
        if (link) {
            link.classList.add('hidden');
            console.log('Hidden login link');
        }
        if (accountMenu) {
            accountMenu.classList.remove('hidden');
            accountMenu.style.display = 'block';
            console.log('Shown account menu - classes:', accountMenu.className);
            console.log('Account menu style display:', accountMenu.style.display);
        } else {
            console.error('Account menu element not found!');
        }
        
        // Update user info if available
        if (userData) {
            if (userNameDisplay) {
                userNameDisplay.textContent = userData.name || 'Welcome!';
                console.log('Updated user name:', userData.name);
            }
            if (userEmailDisplay) {
                userEmailDisplay.textContent = userData.email || (isAdmin ? 'Admin Account' : 'Customer Account');
                console.log('Updated user email:', userData.email);
            }
        }
        
        // If on admin page and not admin, redirect to home
        if (window.location.pathname.includes('admin') && !isAdmin) {
            console.log('Non-admin on admin page, redirecting to home');
            window.location.href = '/';
        }
    } else {
        console.log('User not authenticated - showing login link');
        
        // Not logged in: show Login link and hide account dropdown
        if (link) {
            link.classList.remove('hidden');
            console.log('Shown login link');
        }
        if (text) {
            text.textContent = 'LOGIN';
            console.log('Set text to LOGIN');
        }
        if (icon) {
            icon.classList.remove('fa-sign-out-alt');
            icon.classList.add('fa-user');
            // Ensure consistent size; do not shrink if page specified larger
            if (!icon.classList.contains('text-xl') && !icon.classList.contains('text-2xl')) {
                icon.classList.add('text-xl');
            }
            console.log('Updated icon to user');
        }
        if (accountMenu) {
            accountMenu.classList.add('hidden');
            accountMenu.style.display = 'none';
            console.log('Hidden account menu');
        }
        
        // If on admin page, redirect to login
        if (window.location.pathname.includes('admin')) {
            console.log('Unauthenticated on admin page, redirecting to login');
            window.location.href = '/login';
        }
    }

    // Trigger custom event for other scripts to listen to
    window.dispatchEvent(new CustomEvent('authStateChanged', {
        detail: { authenticated, isAdmin, userData }
    }));
    
    console.log('Auth UI update complete');
}

function setupAuthEventListeners() {
    // Logout button click handler - check for both possible IDs
    const logoutBtn = document.getElementById('logoutLink') || document.getElementById('logoutBtn');
    if (logoutBtn) {
        console.log('Setting up logout button event listener');
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Logout button clicked via auth-handler');
            handleLogout();
        });
    } else {
        console.log('No logout button found with IDs: logoutLink or logoutBtn');
    }

    // Account dropdown toggle
    const accountBtn = document.querySelector('#accountMenuContainer button');
    const accountDropdown = document.querySelector('#accountMenuContainer .dropdown-menu');
    if (accountBtn && accountDropdown) {
        accountBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            accountDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!accountBtn.contains(e.target) && !accountDropdown.contains(e.target)) {
                accountDropdown.classList.add('hidden');
            }
        });
    }
}

function handleLogout() {
    // Prevent multiple logout attempts
    if (window.loggingOut) return;
    window.loggingOut = true;
    
    // Show loading state on logout button
    const logoutBtn = document.getElementById('logoutLink') || document.getElementById('logoutBtn');
    if (logoutBtn) {
        const originalContent = logoutBtn.innerHTML;
        logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin w-5 mr-3"></i><span class="text-sm font-medium">Logging out...</span>';
        logoutBtn.disabled = true;
    }
    
    // Clear authentication state
    authState.isAuthenticated = false;
    authState.isAdmin = false;
    authState.user = null;
    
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

// Export functions for use in other scripts
window.AuthHandler = {
    checkAuthState,
    updateAuthUI,
    handleLogout,
    getAuthState: () => authState
};
