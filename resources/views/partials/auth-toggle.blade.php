<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initial auth check
    checkAuthState();

    // Setup event listeners for auth-related elements
    setupAuthEventListeners();
});

function checkAuthState() {
    fetch('/check-auth', {
        headers: {
            'Cache-Control': 'no-cache',
            'Pragma': 'no-cache'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.authenticated) {
                // Get user role and data from server
                fetch('/api/auth/me', {
                    headers: {
                        'Cache-Control': 'no-cache',
                        'Pragma': 'no-cache'
                    }
                })
                    .then(response => response.json())
                    .then(userData => {
                        if (userData.user) {
                            updateAuthUI(true, userData.user.role === 'admin', userData.user);
                        } else {
                            updateAuthUI(true, false);
                        }
                    })
                    .catch(() => updateAuthUI(true, false));
            } else {
                updateAuthUI(false, false);
            }
        })
        .catch(() => updateAuthUI(false, false));
}

function updateAuthUI(authenticated, isAdmin, userData = null) {
    // Support both legacy and new nav structures across pages
    const accountBtn = document.querySelector('.account-btn');
    const accountDropdown = document.querySelector('.account-dropdown');
    const accountMenuContainer = document.getElementById('accountMenuContainer');

    const loginLink = document.getElementById('authLink');
    const loginText = document.getElementById('authText');
    const loginIcon = document.getElementById('authIcon');

    const userNameDisplay = document.getElementById('userNameDisplay');
    const userEmailDisplay = document.getElementById('userEmailDisplay');

    // Optional nav metrics
    const reservationBadge = document.getElementById('reservationCount');

    if (authenticated) {
        // Show account button/dropdown for authenticated users
        if (accountBtn) accountBtn.classList.remove('hidden');
        if (accountMenuContainer) accountMenuContainer.classList.remove('hidden');
        if (loginLink) loginLink.classList.add('hidden');
        
        // Update user information in dropdown
        if (userData && userNameDisplay) {
            userNameDisplay.textContent = userData.name || 'Welcome!';
        }
        if (userData && userEmailDisplay) {
            userEmailDisplay.textContent = userData.email || (isAdmin ? 'Admin Account' : 'Customer Account');
        }
        
        // If on admin page and not admin, redirect to home
        if (window.location.pathname.includes('admin') && !isAdmin) {
            window.location.href = '/';
        }
        // Show counts when logged in
        if (reservationBadge) reservationBadge.style.display = 'flex';
    } else {
        // Show login link for unauthenticated users
        if (accountBtn) accountBtn.classList.add('hidden');
        if (accountMenuContainer) accountMenuContainer.classList.add('hidden');
        if (loginLink) {
            loginLink.classList.remove('hidden');
            if (loginText) loginText.textContent = 'LOGIN';
            if (loginIcon) {
                // Preserve size/utility classes; only toggle the glyph
                loginIcon.classList.remove('fa-sign-out-alt');
                loginIcon.classList.add('fa-user');
                // Ensure consistent size across pages
                loginIcon.classList.add('text-xl');
            }
        }

        // Hide counts/badges when logged out
        if (reservationBadge) reservationBadge.style.display = 'none';
        
        // If on admin page, redirect to login
        if (window.location.pathname.includes('admin')) {
            window.location.href = '/login';
        }
    }
}

function setupAuthEventListeners() {
    // Logout button click handler
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            handleLogout();
        });
    }

    // Account dropdown toggle
    const accountBtn = document.querySelector('.account-btn');
    const accountDropdown = document.querySelector('.account-dropdown');
    if (accountBtn && accountDropdown) {
        accountBtn.addEventListener('click', function() {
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
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin w-4 mr-3"></i>Logging out...';
        logoutBtn.disabled = true;
    }
    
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

// Check auth state when page becomes visible
document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'visible') {
        checkAuthState();
    }
});

// Handle back/forward navigation
window.addEventListener('popstate', function(event) {
    checkAuthState();
});
</script>
</script>


