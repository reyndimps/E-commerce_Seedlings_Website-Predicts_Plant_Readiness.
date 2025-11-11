<!-- Notifications Dropdown -->
<style>
    #notificationBtn,
    #markAllReadBtn,
    #notificationContent [data-id] {
        cursor: pointer;
    }
</style>
<div class="dropdown relative">
    <button id="notificationBtn" class="flex items-center space-x-2 text-gray-600 hover:text-emerald-600 transition-all duration-200 group relative">
        <i class="fas fa-bell text-xl group-hover:scale-110 transition-transform duration-200"></i>
        <span class="font-medium text-medium tracking-normal">NOTIFICATIONS</span>
        <span id="notificationCount" class="absolute -top-2 bg-emerald-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold shadow-md">0</span>
    </button>
<div id="notificationDropdown" class="dropdown-menu mt-2 bg-white/95 backdrop-blur border border-gray-300 rounded-xl shadow-2xl w-80 p-0 hidden">
        <div class="px-4 py-3 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                <button id="markAllReadBtn" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">Mark all as read</button>
            </div>
        </div>
        <div id="notificationContent" class="max-h-80 overflow-y-auto">
            <!-- Loading state -->
            <div id="notificationLoading" class="px-4 py-8 text-center text-gray-500">
                <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-600 mb-2"></div>
                <p class="text-sm">Loading notifications...</p>
            </div>
        </div>
        <div class="px-4 py-2 border-t border-gray-200 text-center">
        </div>
    </div>
</div>

<script>
// Notification System
let notifications = [];
let unreadCount = 0;

// Initialize notifications
document.addEventListener('DOMContentLoaded', function() {
    initializeNotifications();
});

async function initializeNotifications() {
    // Setup UI interactions immediately (no waiting for API)
    setupNotificationUI();
    
    // Load notifications in background (non-blocking)
    loadNotifications();
}

function setupNotificationUI() {
    // Setup notification button click
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    
    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('hidden');
            notificationDropdown.style.opacity = notificationDropdown.classList.contains('hidden') ? '0' : '1';
            notificationDropdown.style.visibility = notificationDropdown.classList.contains('hidden') ? 'hidden' : 'visible';
        });
    }

    // Setup mark all as read
    const markAllReadBtn = document.getElementById('markAllReadBtn');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            markAllAsRead();
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.add('hidden');
            notificationDropdown.style.opacity = '0';
            notificationDropdown.style.visibility = 'hidden';
        }
    });
}

async function loadNotifications() {
    try {
        console.log('Loading notifications...');
        // Always fetch from API first to determine auth status
        const response = await fetch('/api/notifications', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        console.log('Notification API response status:', response.status);
        const now = Date.now();

        if (response.status === 401) {
            // Unauthenticated: clear cache and show empty state
            localStorage.removeItem('cachedNotifications');
            localStorage.removeItem('notificationsCacheTime');
            notifications = [];
            unreadCount = 0;
        } else if (response.ok) {
            const data = await response.json();
            console.log('Notification API response data:', data);
            if (data.success && Array.isArray(data.notifications)) {
                notifications = data.notifications;
                console.log('Loaded notifications:', notifications);
                // Cache fresh data for short period
                localStorage.setItem('cachedNotifications', JSON.stringify(notifications));
                localStorage.setItem('notificationsCacheTime', now.toString());
            } else {
                console.log('No valid notifications in response');
                notifications = [];
                unreadCount = 0;
            }
        } else {
            console.log('Non-OK response:', response.status);
            // Non-OK response: do not show stale/mock data
            notifications = [];
            unreadCount = 0;
        }

        unreadCount = notifications.filter(n => !n.read).length;
        updateNotificationBadge();
        renderNotifications();

    } catch (error) {
        console.error('Error loading notifications:', error);
        // On error, show nothing and do not use mock data
        notifications = [];
        unreadCount = 0;
        updateNotificationBadge();
        renderNotifications();
    }
}

// Legacy function retained for compatibility; now returns empty list
function getMockNotifications() { return []; }

function updateNotificationBadge() {
    const badge = document.getElementById('notificationCount');
    if (badge) {
        badge.textContent = unreadCount;
        // Always show the badge, never hide it
        badge.style.display = 'flex';
    }
}

function renderNotifications() {
    const content = document.getElementById('notificationContent');
    const loading = document.getElementById('notificationLoading');
    if (!content) return;

    // Hide loading state
    if (loading) {
        loading.style.display = 'none';
    }

    if (notifications.length === 0) {
        content.innerHTML = `
            <div class="px-4 py-8 text-center text-gray-500">
                <i class="fas fa-bell-slash text-3xl mb-3"></i>
                <p>No notifications yet</p>
            </div>
        `;
        return;
    }

    const notificationsHTML = notifications.map(notification => `
        <div class="px-4 py-3 border-b border-gray-200 hover:bg-gray-50 transition-colors ${!notification.read ? 'bg-blue-50' : ''}" data-id="${notification.id}">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <i class="${notification.icon} ${notification.color} text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-900">${notification.title}</p>
                        ${!notification.read ? '<div class="w-2 h-2 bg-blue-500 rounded-full"></div>' : ''}
                    </div>
                    <p class="text-sm text-gray-600 mt-1">${notification.message}</p>
                    <p class="text-xs text-gray-500 mt-1">${notification.time}</p>
                </div>
            </div>
        </div>
    `).join('');

    content.innerHTML = notificationsHTML;

    // Add click handlers for individual notifications
    content.querySelectorAll('[data-id]').forEach(item => {
        item.addEventListener('click', function() {
            const id = this.dataset.id;
            markAsRead(id);
        });
    });
}

async function markAsRead(id) {
    const notification = notifications.find(n => n.id === id);
    if (!notification || notification.read) {
        return;
    }

    notification.read = true;
    unreadCount = notifications.filter(n => !n.read).length;
    updateNotificationBadge();
    renderNotifications();

    try {
        await fetch('/api/notifications/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ id })
        });
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
}

async function markAllAsRead() {
    try {
        const response = await fetch('/api/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                // Update local state
                notifications.forEach(notification => {
                    notification.read = true;
                });
                unreadCount = 0;
                updateNotificationBadge();
                renderNotifications();
                
                // Update cache
                localStorage.setItem('cachedNotifications', JSON.stringify(notifications));
                localStorage.setItem('notificationsCacheTime', Date.now().toString());
            }
        }
    } catch (error) {
        console.error('Error marking all notifications as read:', error);
        // Fallback to local update
        notifications.forEach(notification => {
            notification.read = true;
        });
        unreadCount = 0;
        updateNotificationBadge();
        renderNotifications();
    }
}
</script>
