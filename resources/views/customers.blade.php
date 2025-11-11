@extends('layouts.admin')

@section('title', 'Customer Management - Efres Seedlings')

@push('styles')
<style>
    .customer-card {
        transition: all 0.3s ease;
        border: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .customer-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #15803d;
    }
    .metric-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-left: 4px solid #15803d;
        transition: all 0.3s ease;
        border-radius: 12px;
    }
    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .modal-content {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    .table-container {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .table-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-bottom: 1px solid #e5e7eb;
    }
    .table-row:hover {
        background-color: #f9fafb;
    }
    .search-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Enhanced Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Customer Management</h1>
                <p class="text-sm text-gray-600 mt-1">Comprehensive customer account management and information system</p>
            </div>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="exportCustomers()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-download mr-2"></i>Export Customers
                </button>
                <button id="refreshCustomers" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                </button>
            </div>
        </div>
    </div>

     <!-- Key Metrics Cards -->
     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Customers</p>
                    <p class="text-2xl font-bold text-gray-900" id="totalCustomers">0</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Customers</p>
                    <p class="text-2xl font-bold text-gray-900" id="activeCustomers">0</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Avg Items per Order -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">New Customers</p>
                    <p class="text-2xl font-bold text-gray-900" id="newCustomers">0</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Top Selling Plant -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Verified Customers</p>
                    <p class="text-2xl font-bold text-gray-900" id="verifiedCustomers">0</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>


    <!-- Enhanced Customers Table with Search -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Search and Filters Row -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 px-6 pt-6 pb-2">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           id="searchCustomers" 
                           placeholder="Search by name, email, or phone..." 
                            class="w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex space-x-3">
                <select id="statusFilter" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <option value="">All Verification</option>
                    <option value="verified">Verified</option>
                    <option value="pending">Pending</option>
                </select>
                <select id="dateFilter" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-hover">
                <thead class="bg-gray-50 border-t border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">No.</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer Information</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact Details</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Email Verification</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Registration Date</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
        
        <!-- Empty State -->
        <div id="noCustomers" class="hidden p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-users text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No customers found</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Customer accounts will appear here once users register on the website.</p>
        </div>
        
        <!-- Pagination Controls -->
        <div id="paginationControls" class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <span id="paginationInfo">0 to 0 of 0</span> results
                </div>
                <div class="flex items-center space-x-2">
                    <button id="prevPage" onclick="changePage(currentPage - 1)" 
                            class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-left mr-1"></i>Previous
                    </button>
                    <div id="pageNumbers" class="flex items-center space-x-1">
                        <!-- Page numbers will be populated here -->
                    </div>
                    <button id="nextPage" onclick="changePage(currentPage + 1)" 
                            class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        Next<i class="fas fa-chevron-right ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Customer Details Modal -->
<div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="modal-content max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-green-50 to-green-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-green-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Customer Profile</h3>
                            <p class="text-sm text-gray-600">Comprehensive customer information and activity history</p>
                        </div>
                    </div>
                    <button onclick="closeCustomerModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Content -->
            <div class="px-8 py-6" id="customerDetails">
                <!-- Customer details will be populated here -->
            </div>
        </div>
    </div>
</div>

<script>
let allCustomers = [];
let filteredCustomers = [];
let currentPage = 1;
let itemsPerPage = 7;

document.addEventListener('DOMContentLoaded', function() {
    loadCustomers();
    loadCustomerStatistics();
    setupEventListeners();
});

function setupEventListeners() {
    document.getElementById('searchCustomers').addEventListener('input', filterCustomers);
    document.getElementById('statusFilter').addEventListener('change', filterCustomers);
    document.getElementById('dateFilter').addEventListener('change', filterCustomers);
    document.getElementById('refreshCustomers').addEventListener('click', function() {
        loadCustomers();
        loadCustomerStatistics();
    });
}

async function loadCustomers() {
    try {
        const response = await fetch('/api/customers', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                allCustomers = data.customers;
                filteredCustomers = allCustomers;
                renderCurrentPage();
            } else {
                throw new Error(data.message || 'Failed to load customers');
            }
        } else {
            throw new Error('Failed to fetch customers');
        }
    } catch (error) {
        console.error('Error loading customers:', error);
        showNoCustomers();
    }
}

async function loadCustomerStatistics() {
    try {
        const response = await fetch('/api/customers/statistics', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                updateStatistics(data.statistics);
            } else {
                throw new Error(data.message || 'Failed to load statistics');
            }
        } else {
            throw new Error('Failed to fetch statistics');
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
        updateStatistics({
            totalCustomers: 0,
            activeCustomers: 0,
            newCustomers: 0,
            verifiedCustomers: 0
        });
    }
}

function renderCurrentPage() {
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const currentCustomers = filteredCustomers.slice(startIndex, endIndex);
    
    renderCustomersTable(currentCustomers);
    updatePaginationControls();
}

function renderCustomersTable(customers) {
    const tbody = document.getElementById('customersTableBody');
    const noCustomers = document.getElementById('noCustomers');
    
    if (!customers || customers.length === 0) {
        tbody.innerHTML = '';
        noCustomers.classList.remove('hidden');
        return;
    }
    
    noCustomers.classList.add('hidden');
    const startIndex = (currentPage - 1) * itemsPerPage;
    tbody.innerHTML = customers.map((customer, index) => `
        <tr class="table-row hover:bg-gray-50 transition-colors duration-200">
            <td class="px-6 py-4 text-center">
                <span class="text-sm text-gray-900">${startIndex + index + 1}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                        <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                            <span class="text-sm font-semibold text-green-700">
                                ${customer.name ? customer.name.charAt(0).toUpperCase() : 'C'}
                            </span>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900">${customer.name || 'N/A'}</div>
                        <div class="text-xs text-gray-500 flex items-center mt-0.5">
                            <i class="fas fa-envelope mr-1 text-gray-400"></i>
                            <span>${customer.email}</span>
                        </div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="space-y-1">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-phone mr-2 text-green-700 text-xs"></i>
                        <span class="text-gray-900">${customer.phone || 'Not provided'}</span>
                    </div>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                        <span class="truncate max-w-xs">${customer.address || 'No address provided'}</span>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <span class="px-2.5 py-1 inline-flex items-center text-xs leading-5 font-medium rounded-full ${
                    customer.email_verified_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                }">
                    <i class="fas ${customer.email_verified_at ? 'fa-check-circle' : 'fa-exclamation-triangle'} mr-1.5"></i>
                    ${customer.email_verified_at ? 'Verified' : 'Pending'}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="text-sm text-gray-900">${customer.created_at ? new Date(customer.created_at).toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                }) : 'N/A'}</div>
                <div class="text-xs text-gray-500">Member since</div>
            </td>
        </tr>
    `).join('');
}

function updateStatistics(stats) {
    // Update main values
    document.getElementById('totalCustomers').textContent = stats.totalCustomers || 0;
    document.getElementById('activeCustomers').textContent = stats.activeCustomers || 0;
    document.getElementById('newCustomers').textContent = stats.newCustomers || 0;
    document.getElementById('verifiedCustomers').textContent = stats.verifiedCustomers || 0;
    
    // Growth percentages removed - statistics cards don't have growth indicators
}

function filterCustomers() {
    const searchTerm = document.getElementById('searchCustomers').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;
    
    filteredCustomers = allCustomers.filter(customer => {
        const name = (customer.name || '').toLowerCase();
        const email = (customer.email || '').toLowerCase();
        const phone = (customer.phone || '').toLowerCase();
        const verification = customer.email_verified_at ? 'verified' : 'pending';
        const createdDate = new Date(customer.created_at);
        
        const matchesSearch = name.includes(searchTerm) || 
                            email.includes(searchTerm) || 
                            phone.includes(searchTerm);
        
        const matchesStatus = !statusFilter || verification.includes(statusFilter);
        
        let matchesDate = true;
        if (dateFilter) {
            const now = new Date();
            switch(dateFilter) {
                case 'today':
                    matchesDate = createdDate.toDateString() === now.toDateString();
                    break;
                case 'week':
                    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                    matchesDate = createdDate >= weekAgo;
                    break;
                case 'month':
                    const monthAgo = new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000);
                    matchesDate = createdDate >= monthAgo;
                    break;
            }
        }
        
        return matchesSearch && matchesStatus && matchesDate;
    });
    
    currentPage = 1;
    renderCurrentPage();
}

function showNoCustomers() {
    const tbody = document.getElementById('customersTableBody');
    const noCustomers = document.getElementById('noCustomers');
    tbody.innerHTML = '';
    noCustomers.classList.remove('hidden');
}

function updatePaginationControls() {
    const totalItems = filteredCustomers.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    
    // Update pagination info
    document.getElementById('paginationInfo').textContent = 
        totalItems > 0 ? `${startItem} to ${endItem} of ${totalItems}` : '0 to 0 of 0';
    
    // Update Previous/Next buttons
    document.getElementById('prevPage').disabled = currentPage <= 1;
    document.getElementById('nextPage').disabled = currentPage >= totalPages;
    
    // Update page numbers
    const pageNumbers = document.getElementById('pageNumbers');
    pageNumbers.innerHTML = '';
    
    if (totalPages <= 7) {
        // Show all pages if 7 or fewer
        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.className = `px-3 py-1 text-sm border rounded-md ${
                i === currentPage 
                    ? 'bg-emerald-600 text-white border-emerald-600' 
                    : 'border-gray-300 hover:bg-gray-100'
            }`;
            button.onclick = () => changePage(i);
            pageNumbers.appendChild(button);
        }
    } else {
        // Show first, last, current, and nearby pages
        const pages = [1];
        
        if (currentPage > 3) pages.push('...');
        
        const start = Math.max(2, currentPage - 1);
        const end = Math.min(totalPages - 1, currentPage + 1);
        
        for (let i = start; i <= end; i++) {
            if (!pages.includes(i)) pages.push(i);
        }
        
        if (currentPage < totalPages - 2) pages.push('...');
        if (totalPages > 1) pages.push(totalPages);
        
        pages.forEach(page => {
            if (page === '...') {
                const span = document.createElement('span');
                span.textContent = '...';
                span.className = 'px-3 py-1 text-sm text-gray-500';
                pageNumbers.appendChild(span);
            } else {
                const button = document.createElement('button');
                button.textContent = page;
                button.className = `px-3 py-1 text-sm border rounded-md ${
                    page === currentPage 
                        ? 'bg-emerald-600 text-white border-emerald-600' 
                        : 'border-gray-300 hover:bg-gray-100'
                }`;
                button.onclick = () => changePage(page);
                pageNumbers.appendChild(button);
            }
        });
    }
}

function changePage(page) {
    const totalPages = Math.ceil(filteredCustomers.length / itemsPerPage);
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        renderCurrentPage();
    }
}

// Make changePage globally available
window.changePage = changePage;

async function viewCustomerDetails(customerId) {
    try {
        const response = await fetch(`/api/customers/${customerId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                showCustomerModal(data.customer);
            } else {
                throw new Error(data.message || 'Failed to load customer details');
            }
        } else {
            throw new Error('Failed to fetch customer details');
        }
    } catch (error) {
        console.error('Error loading customer details:', error);
        alert('Failed to load customer details');
    }
}

function showCustomerModal(customer) {
    const modal = document.getElementById('customerModal');
    const details = document.getElementById('customerDetails');
    
    details.innerHTML = `
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user mr-2 text-green-700"></i>Personal Information
                    </h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Full Name:</span>
                            <span class="text-gray-900">${customer.name || 'Not provided'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Email:</span>
                            <span class="text-gray-900">${customer.email}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Phone:</span>
                            <span class="text-gray-900">${customer.phone || 'Not provided'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Address:</span>
                            <span class="text-gray-900 text-right">${customer.address || 'Not provided'}</span>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user-cog mr-2 text-blue-600"></i>Account Information
                    </h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 font-medium">Status:</span>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${
                                customer.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                            }">
                                <i class="fas ${customer.status === 'active' ? 'fa-check-circle' : 'fa-times-circle'} mr-1"></i>
                                ${(customer.status || 'inactive').charAt(0).toUpperCase() + (customer.status || 'inactive').slice(1)}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Joined:</span>
                            <span class="text-gray-900">${customer.created_at ? new Date(customer.created_at).toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            }) : 'N/A'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Last Login:</span>
                            <span class="text-gray-900">${customer.last_login ? new Date(customer.last_login).toLocaleDateString('en-US', { 
                                year: 'numeric', 
                                month: 'short', 
                                day: 'numeric' 
                            }) : 'Never'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Total Reservations:</span>
                            <span class="text-green-700 font-semibold">${customer.reservations_count || 0}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-history mr-2 text-purple-600"></i>Recent Activity
                </h4>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-seedling text-green-700 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Plant Reservations</p>
                                <p class="text-xs text-gray-500">View reservation history</p>
                            </div>
                        </div>
                        <span class="text-green-700 font-semibold">${customer.reservations_count || 0}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg border">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-calendar text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Farm Visits</p>
                                <p class="text-xs text-gray-500">Scheduled visits to nursery</p>
                            </div>
                        </div>
                        <span class="text-blue-600 font-semibold">${customer.visits_count || 0}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button onclick="closeCustomerModal()" class="px-6 py-3 bg-green-700 hover:bg-green-800 text-white rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
}

function closeCustomerModal() {
    document.getElementById('customerModal').classList.add('hidden');
}


function exportCustomers() {
    // This would typically fetch all customers and export to CSV
    showNotification('Export functionality will be implemented here', 'info');
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg max-w-sm transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' : 
        'bg-blue-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Close modal when clicking outside
document.getElementById('customerModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCustomerModal();
    }
});
</script>

<style>
/* Custom scrollbar for better UX */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Smooth transitions */
.transition-colors {
    transition: all 0.2s ease-in-out;
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
