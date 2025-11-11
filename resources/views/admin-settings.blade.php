@extends('layouts.admin')

@section('title', 'Admin Settings')

@push('styles')
    <style>body{font-family:'Inter',sans-serif}.font-display{font-family:'Playfair Display',serif}</style>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        
        /* Dark theme styles for admin settings */
        .dark .bg-white {
            background-color: #374151 !important;
        }
        
        .dark .text-gray-900 {
            color: #f9fafb !important;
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

        textarea.form-input {
            height: auto;
            min-height: 2.75rem;
            resize: vertical;
        }
        .form-input {
            transition: all 0.2s ease;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            padding: 0.75rem 1rem;
            height: 2.75rem;
            font-size: 0.875rem;
            font-weight: 400;
            color: #374151;
            width: 100%;
        }
    </style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-lg px-8 py-6">
        <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cog text-white text-xl"></i>
                </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Admin Settings</h1>
                <p class="text-sm text-gray-600 mt-1">Manage administrator account details and application preferences.</p>
            </div>
        </div>
        </div>
    </div>

    <main class="max-w-[1400px] py-8 space-y-8">
        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4 font-display">Admin Settings</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Manage your account preferences, notifications, and personal information to customize your Efres Seedlings experience.</p>
        </div>
        <div class="p-6">
            <form class="space-y-8">
                <!-- Admin Account Info -->
                <div class="border-b border-gray-200 pb-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                        <div class="lg:col-span-2">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-shield text-emerald-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Administrator Profile</h3>
                            </div>
                            <p class="-mt-3 text-sm text-gray-500">Manage your administrator contact details.</p>
                        </div>
                        <div class="lg:col-span-3">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Full Name</label>
                                    <input id="userName" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="text" placeholder="Enter your full name" value="">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Email Address</label>
                                    <input id="userEmail" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="email" placeholder="Enter your email" value="">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Phone Number</label>
                                    <input id="userPhone" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="tel" placeholder="Enter your phone number" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preferences (lightweight) -->
                <div class="pb-4">
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                        <div class="lg:col-span-2">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-cog text-emerald-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Preferences</h3>
                            </div>
                            <p class="-mt-3 text-sm text-gray-500">General admin preferences.</p>
                        </div>
                        <div class="lg:col-span-3">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Language</label>
                                    <select class="max-w-xs form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" id="language">
                                        <option value="en">English</option>
                                        <option value="fil">Filipino</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Theme</label>
                                    <select class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12 max-w-xs" id="theme">
                                        <option value="light">Light</option>
                                        <option value="dark">Dark</option>
                                        <option value="auto">Auto</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Time Zone</label>
                                    <select class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12 max-w-xs" id="timezone">
                                        <option value="Asia/Manila">Asia/Manila (GMT+8)</option>
                                        <option value="UTC">UTC</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Panel Settings -->
                <div class="border-t border-gray-200 pt-8 pb-4">
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                        <div class="lg:col-span-2">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-sliders-h text-emerald-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Options and Behaviours</h3>
                            </div>
                            <p class="-mt-3 text-sm text-gray-500">Configure default options and behaviours of the admin dashboard.</p>
                        </div>
                        <div class="lg:col-span-3">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Default Rows per Page</label>
                                    <select class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12 max-w-xs" id="rowsPerPageDefault">
                                        <option value="7">7</option>
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Currency</label>
                                    <select class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12 max-w-xs" id="currency">
                                        <option value="PHP" selected>PHP (₱)</option>
                                        <option value="USD">USD ($)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Date Format</label>
                                    <select class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12 max-w-xs" id="dateFormat">
                                        <option value="MM/DD/YYYY" selected>MM/DD/YYYY</option>
                                        <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                                        <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Session Timeout (mins)</label>
                                    <input id="sessionTimeout" class="form-input w-full max-w-xs border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="number" min="5" step="5" value="30">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Account Security -->
                <div class="border-t border-gray-200 pt-8">
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
                        <div class="lg:col-span-2">
                            <div class="flex items-center space-x-3 mb-6">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-shield-alt text-emerald-600 text-sm"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Account Security</h3>
                            </div>
                            <p class="-mt-3 text-sm text-gray-500">Update your password to keep your account secure.</p>
                        </div>
                        <div class="lg:col-span-3">
                            <!-- Current password full row -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Current Password</label>
                                    <div class="relative">
                                    <input id="currentPassword" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" placeholder="Enter current password">
                                        <button type="button" onclick="toggleVisibility('currentPassword', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                            </div>
                            <!-- New + Confirm in a single row below -->
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">New Password</label>
                                    <div class="relative">
                                    <input id="newPassword" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" placeholder="Enter new password">
                                        <button type="button" onclick="toggleVisibility('newPassword', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-600 mb-2">Confirm New Password</label>
                                    <div class="relative">
                                    <input id="confirmPassword" class="form-input w-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent focus:bg-white transition-all duration-200 font-medium placeholder-gray-500 pr-12" type="password" placeholder="Confirm new password">
                                        <button type="button" onclick="toggleVisibility('confirmPassword', this)" class="absolute inset-y-0 right-2 px-2 text-gray-500 hover:text-gray-700"><i class="fas fa-eye"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end mt-4">
                                <button type="button" id="changePasswordBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
                                    <i class="fas fa-key mr-2"></i>Change Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button type="button" id="saveAllBtn" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">Save All Changes</button>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection

@push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        // Load admin user data
        loadAdminUserData();

        // Load admin settings from server
        loadAdminSettings();

        // Save all settings handler
        const saveAllBtn = document.getElementById('saveAllBtn');
        if (saveAllBtn) {
            saveAllBtn.addEventListener('click', saveAllSettings);
        }


        // Change password handler
        var btn = document.getElementById('changePasswordBtn');
        if (btn) {
            btn.addEventListener('click', async function(){
        const currentPassword = document.getElementById('currentPassword').value.trim();
        const newPassword = document.getElementById('newPassword').value.trim();
        const confirmPassword = document.getElementById('confirmPassword').value.trim();
                if (!currentPassword || !newPassword || !confirmPassword) { return showToast('Please complete all password fields','error'); }
                if (newPassword.length < 8) { return showToast('Password must be at least 8 characters','error'); }
                if (newPassword !== confirmPassword) { return showToast('New passwords do not match','error'); }

                try {
                    const resp = await fetch('/settings/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            });
                    const data = await resp.json().catch(()=>({}));
                    console.log('Password change response:', resp.status, data);
                    if (resp.ok && data && data.success) {
                        showToast('Password changed successfully','success');
                document.getElementById('currentPassword').value = '';
                document.getElementById('newPassword').value = '';
                document.getElementById('confirmPassword').value = '';
                    } else if (resp.status === 401) {
                        showToast('Session expired. Please log in again.','error');
                    } else {
                        const errorMessage = (data && data.message) || (data && data.errors) || 'Failed to change password';
                        showToast(errorMessage,'error');
                        console.error('Password change failed:', data);
                    }
                } catch (e) {
                    showToast('Network error. Please try again.','error');
                }
            });
        }
    });

    // Load admin user data
    async function loadAdminUserData() {
        try {
            const response = await fetch('/api/auth/me', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                if (data.success && data.user) {
                    const user = data.user;
                    document.getElementById('userName').value = user.name || '';
                    document.getElementById('userEmail').value = user.email || '';
                    document.getElementById('userPhone').value = user.phone || '';
                }
            } else {
                console.error('Failed to load user data');
            }
        } catch (error) {
            console.error('Error loading user data:', error);
        }
    }

    // Toggle password visibility
    function toggleVisibility(fieldId, btn) {
        var input = document.getElementById(fieldId);
        if (!input) return;
        var icon = btn && btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
        } else {
            input.type = 'password';
            if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
        }
    }

    // Load admin settings from server
    async function loadAdminSettings() {
        try {
            const response = await fetch('/api/admin-settings', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    // Load preferences
                    if (data.preferences) {
                        document.getElementById('language').value = data.preferences.language || 'en';
                        document.getElementById('theme').value = data.preferences.theme || 'light';
                        document.getElementById('timezone').value = data.preferences.timezone || 'Asia/Manila';
                    }
                    
                    // Load options
                    if (data.options) {
                        document.getElementById('rowsPerPageDefault').value = data.options.rowsPerPageDefault || 10;
                        document.getElementById('currency').value = data.options.currency || 'PHP';
                        document.getElementById('dateFormat').value = data.options.dateFormat || 'MM/DD/YYYY';
                        document.getElementById('sessionTimeout').value = data.options.sessionTimeout || 30;
                    }
                }
            }
        } catch (error) {
            console.error('Error loading admin settings:', error);
        }
    }

    // Save preferences
    async function savePreferences() {
        try {
            const preferences = {
                language: document.getElementById('language').value,
                theme: document.getElementById('theme').value,
                timezone: document.getElementById('timezone').value
            };

            const response = await fetch('/api/admin-settings/preferences', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(preferences)
            });

            const data = await response.json();
            if (data.success) {
                showToast('Preferences saved successfully!', 'success');
            } else {
                showToast(data.message || 'Failed to save preferences', 'error');
            }
        } catch (error) {
            showToast('Network error. Please try again.', 'error');
        }
    }

    // Save options
    async function saveOptions() {
        try {
            const options = {
                rowsPerPageDefault: parseInt(document.getElementById('rowsPerPageDefault').value),
                currency: document.getElementById('currency').value,
                dateFormat: document.getElementById('dateFormat').value,
                sessionTimeout: parseInt(document.getElementById('sessionTimeout').value)
            };

            const response = await fetch('/api/admin-settings/options', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(options)
            });

            const data = await response.json();
            if (data.success) {
                showToast('Options saved successfully!', 'success');
            } else {
                showToast(data.message || 'Failed to save options', 'error');
            }
        } catch (error) {
            showToast('Network error. Please try again.', 'error');
        }
    }

    // Apply theme immediately when changed
    function applyThemeImmediately(theme) {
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

    // Add theme change listener
    document.addEventListener('DOMContentLoaded', function() {
        const themeSelect = document.getElementById('theme');
        if (themeSelect) {
            themeSelect.addEventListener('change', function() {
                applyThemeImmediately(this.value);
            });
        }
    });

    // Save all settings
    async function saveAllSettings() {
        try {
            // Collect all form data
            const preferences = {
                language: document.getElementById('language').value,
                theme: document.getElementById('theme').value,
                timezone: document.getElementById('timezone').value
            };

            const options = {
                rowsPerPageDefault: parseInt(document.getElementById('rowsPerPageDefault').value),
                currency: document.getElementById('currency').value,
                dateFormat: document.getElementById('dateFormat').value,
                sessionTimeout: parseInt(document.getElementById('sessionTimeout').value)
            };

            const profile = {
                name: document.getElementById('userName').value.trim(),
                email: document.getElementById('userEmail').value.trim(),
                phone: document.getElementById('userPhone').value.trim()
            };

            // Validate required fields
            if (!profile.name || !profile.email) {
                showToast('Name and email are required', 'error');
                return;
            }

            // Save preferences
            const prefsResponse = await fetch('/api/admin-settings/preferences', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(preferences)
            });

            // Save options
            const optionsResponse = await fetch('/api/admin-settings/options', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(options)
            });

            // Save profile
            const profileResponse = await fetch('/settings/update-profile', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(profile)
            });

            // Check all responses
            const prefsData = await prefsResponse.json();
            const optionsData = await optionsResponse.json();
            const profileData = await profileResponse.json();

            let allSuccess = true;
            let errorMessages = [];

            if (!prefsData.success) {
                allSuccess = false;
                errorMessages.push('Preferences: ' + (prefsData.message || 'Failed to save'));
            }

            if (!optionsData.success) {
                allSuccess = false;
                errorMessages.push('Options: ' + (optionsData.message || 'Failed to save'));
            }

            if (!profileData.success) {
                allSuccess = false;
                errorMessages.push('Profile: ' + (profileData.message || 'Failed to save'));
            }

            if (allSuccess) {
                showToast('All settings saved successfully!', 'success');
            } else {
                showToast('Some settings failed to save: ' + errorMessages.join(', '), 'error');
            }

        } catch (error) {
            showToast('Network error. Please try again.', 'error');
        }
    }

    function showToast(message, type){
        const note = document.createElement('div');
        note.className = `fixed top-20 right-4 z-50 px-4 py-2 rounded-lg shadow-lg text-white ${type==='success' ? 'bg-green-600' : type==='error' ? 'bg-red-600' : 'bg-gray-700'}`;
        note.textContent = message;
        document.body.appendChild(note);
        setTimeout(()=>{ note.remove(); }, 3000);
    }
    </script>
    @endpush
</body>


