@extends('layouts.admin')

@section('title', 'Stocks Availability')

@push('styles')
<style>
    .stat-card {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .inventory-table {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .badge-sold {
        color: #111827;
        border: 0;
    }
    .badge-rejected {
        color: #111827;
        border: 0;
    }
    .badge-dead {
        color: #111827;
        border: 0;
    }
    .badge-available {
        color: #111827;
        border: 0;
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-boxes text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Stocks Availability</h1>
                    <p class="text-sm text-gray-600 mt-1">Track inventory movements: sold, rejected, dead, and available plants</p>
                </div>
            </div>
            <div class="flex items-center space-x-6">
                <div class="text-right">
                    <p class="text-sm text-gray-600">From Inventory's Stock</p>
                    <p class="text-2xl font-bold text-emerald-600" id="inventory-total-stock">0</p>
                </div>
                <button onclick="showRemovedPlantsHistory()" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors flex items-center">
                    <i class="fas fa-history mr-2"></i>Removed History
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Batches -->
        <div class="stat-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Batches</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2" id="total-batches">0</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-seedling text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Plants Sold -->
        <div class="stat-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Plants Sold</p>
                    <p class="text-3xl font-bold text-green-600 mt-2" id="plants-sold">0</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Not Ready (Rejected) -->
        <div class="stat-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rejected</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2" id="plants-rejected">0</p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-yellow-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Dead Plants -->
        <div class="stat-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Dead Plants</p>
                    <p class="text-3xl font-bold text-red-600 mt-2" id="plants-dead">0</p>
                </div>
                <div class="w-14 h-14 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-skull-crossbones text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="inventory-table">
        <!-- Search and Filters -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 px-6 pt-6 pb-2">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           id="search-input" 
                           placeholder="Search plants..." 
                           class="w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex space-x-3">
                <select id="plant-type-filter" class="px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none text-sm">
                    <option value="">All Seed Types</option>
                </select>
                <select id="status-filter" class="px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none text-sm">
                    <option value="">All Status</option>
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Plant Info</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Stocks</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Sold Plants</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Rejected Plants</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Dead Plants</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="inventory-table-body" class="divide-y divide-gray-200 bg-white">
                    <!-- Data will be populated here -->
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-3"></i>
                            <p class="text-sm">Loading inventory data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between px-6 py-4 border-t border-gray-200 bg-white">
            <div class="text-sm text-gray-600">
                <span id="pagination-info">Showing 1-7 of 12 results</span>
            </div>
            <div id="pagination-controls" class="flex items-center space-x-2">
                <!-- Pagination buttons will be inserted here -->
            </div>
        </div>
    </div>
</div>

<!-- Update Inventory Modal -->
<div id="update-inventory-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden">
        <!-- Modal Header -->
        <div class="bg-emerald-600 px-6 py-5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <i class="fas fa-edit text-white text-2xl"></i>
                <div>
                    <h2 class="text-xl font-bold text-white">Update Inventory</h2>
                    <p class="text-white text-md" id="modal-batch-name">Batch Information</p>
                </div>
            </div>
            <button onclick="closeInventoryModal()" class="text-white hover:text-emerald-100 transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
            <input type="hidden" id="modal-batch-number">
            
            <div class="grid grid-cols-2 gap-6">
                <!-- Not Ready to Sell (Rejected) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-times-circle text-yellow-600 mr-2"></i>Rejected Plants
                    </label>
                    <input type="number" id="input-rejected" min="0" value="" placeholder="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">Plants viewed but rejected by customers</p>
                </div>

                <!-- Dead Plants -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-skull-crossbones text-red-600 mr-2"></i>Dead Plants
                    </label>
                    <input type="number" id="input-dead" min="0" value="" placeholder="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none">
                </div>
            </div>

            <!-- Summary Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-900 mb-3">
                    <i class="fas fa-info-circle mr-2"></i>Inventory Summary
                </h4>
                <div class="flex items-center justify-around text-sm">
                    <div class="text-center">
                        <span class="block text-gray-600 mb-1">Available Stock:</span>
                        <span class="text-2xl font-bold text-blue-600" id="summary-available">0</span>
                    </div>
                    <div class="w-px h-12 bg-blue-300"></div>
                    <div class="text-center">
                        <span class="block text-gray-600 mb-1">Total Removed:</span>
                        <span class="text-2xl font-bold text-red-600" id="summary-removed">0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="bg-gray-50 px-6 py-4 flex items-center justify-end space-x-3 border-t border-gray-200">
            <button onclick="closeInventoryModal()" class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <button onclick="saveInventoryUpdate()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </div>
    </div>
</div>

<!-- Removed Plants History Modal -->
<div id="removed-plants-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl h-[85vh] overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="bg-emerald-600 px-6 py-5 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <i class="fas fa-history text-white text-2xl"></i>
                <div>
                    <h2 class="text-xl font-bold text-white">Removed Plants History</h2>
                    <p class="text-emerald-100 text-sm">View history log of removed/dead plants from all batches</p>
                </div>
            </div>
            <button onclick="closeRemovedPlantsModal()" class="text-white hover:text-emerald-100 transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="flex-1 overflow-y-auto p-6 bg-gray-50">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Removed</p>
                            <p class="text-2xl font-bold text-red-600 mt-1" id="total-removed">0</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">This Month</p>
                            <p class="text-2xl font-bold text-orange-600 mt-1" id="removed-this-month">0</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Affected Batches</p>
                            <p class="text-2xl font-bold text-blue-600 mt-1" id="affected-batches">0</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-layer-group text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Batch Number</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Plant Type</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Quantity Removed</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Date Removed</th>
                            </tr>
                        </thead>
                        <tbody id="removed-plants-list" class="divide-y divide-gray-200">
                            <!-- History items will be populated here -->
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                    <p class="text-sm">No removed plants history yet</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="bg-gray-100 px-6 py-4 border-t border-gray-200 flex items-center justify-between flex-shrink-0">
            <div class="text-sm text-gray-600">
                <i class="fas fa-info-circle mr-1"></i>
                This log helps track plant losses and identify potential issues
            </div>
            <button onclick="closeRemovedPlantsModal()" class="px-5 py-2.5 border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-lg font-medium transition-colors">
                Close
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let inventoryData = [];
    let filteredData = [];
    let currentPage = 1;
    const itemsPerPage = 7;

    document.addEventListener('DOMContentLoaded', function() {
        loadInventoryData();
        loadPlantTypes();
        setupEventListeners();
    });

    function setupEventListeners() {
        // Auto-calculate total when inputs change
        ['input-rejected', 'input-dead'].forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('input', calculateTotals);
            el.addEventListener('focus', function() {
                if (this.value === '0') this.value = '';
            });
        });

        // Search functionality with debounce
        let searchTimeout;
        document.getElementById('search-input').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentPage = 1;
                applyFilters();
            }, 300);
        });

        // Filter changes
        document.getElementById('plant-type-filter').addEventListener('change', function() {
            currentPage = 1;
            applyFilters();
        });

        document.getElementById('status-filter').addEventListener('change', function() {
            currentPage = 1;
            applyFilters();
        });
    }

    async function loadInventoryData() {
        try {
            const response = await fetch('/api/plants/all');
            const data = await response.json();
            
            if (data.success) {
                inventoryData = data.plants;
                filteredData = inventoryData;
                currentPage = 1;
                renderInventoryTable();
                updateSummaryStats(inventoryData);
            }
        } catch (error) {
            console.error('Error loading inventory:', error);
            showNotification('Failed to load inventory data', 'error');
        }
    }

    async function loadPlantTypes() {
        try {
            const response = await fetch('/api/plant-types');
            const data = await response.json();
            
            if (data.success) {
                const select = document.getElementById('plant-type-filter');
                data.plant_types.forEach(type => {
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = type;
                    select.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Error loading plant types:', error);
        }
    }

    function renderInventoryTable() {
        const tbody = document.getElementById('inventory-table-body');
        
        if (filteredData.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-3 block"></i>
                        <p class="text-sm font-medium">No inventory data found</p>
                    </td>
                </tr>
            `;
            updatePaginationInfo(0, 0, 0);
            renderPagination(0);
            return;
        }

        // Calculate pagination
        const totalItems = filteredData.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
        const paginatedData = filteredData.slice(startIndex, endIndex);

        tbody.innerHTML = paginatedData.map(item => {
            const sold = (item.sold_from_payments ?? item.plants_sold) || 0;
            const rejected = item.plants_rejected || 0;
            const dead = item.plants_dead || 0;
            const total = item.stock + sold + rejected + dead;
            const available = item.stock;
            // Image handling aligned with nursery management table
            const imgPathRaw = String(item.image || '').trim();
            let imageSrc = null;
            if (item.image_url) {
                imageSrc = item.image_url;
            } else if (imgPathRaw) {
                if (imgPathRaw.startsWith('images/')) {
                    imageSrc = `/${imgPathRaw}`;
                } else {
                    imageSrc = `/storage/${imgPathRaw}`;
                }
            }
            const imageHtml = imageSrc
                ? `<img src="${imageSrc}" alt="${item.seed_type}" class="h-12 w-12 rounded-full object-cover border-2 border-emerald-100" onerror="this.outerHTML='<div class=\\'h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center\\'><i class=\\'fas fa-seedling text-emerald-600\\'></i></div>'">`
                : `<div class="h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center"><i class="fas fa-seedling text-emerald-600"></i></div>`;

            return `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 h-12 w-12">
                                ${imageHtml}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">${item.seed_type}</div>
                                <div class="text-xs text-gray-600">${item.varieties || '—'}</div>
                                <div class="text-xs text-gray-500">Batch: ${item.batch_number || 'N/A'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center text-md font-normal text-gray-900">
                            ${formatNumber(available)}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center text-md font-normal text-gray-900">
                            ${formatNumber(sold)}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center text-md font-normal text-gray-900">
                            ${formatNumber(rejected)}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center text-md font-normal text-gray-900">
                            ${formatNumber(dead)}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="openInventoryModal('${item.batch_number}', '${item.seed_type}', ${sold}, ${rejected}, ${dead}, ${total})" 
                                class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                            <i class="fas fa-edit mr-1"></i>Update
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        updatePaginationInfo(startIndex + 1, endIndex, totalItems);
        renderPagination(totalPages);
    }

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function updateSummaryStats(data) {
        let totalBatches = data.length; // Count unique batches
        let availableStock = 0;
        let plantsSold = 0;
        let plantsRejected = 0;
        let plantsDead = 0;

        data.forEach(item => {
            const sold = (item.sold_from_payments ?? item.plants_sold) || 0;
            const rejected = item.plants_rejected || 0;
            const dead = item.plants_dead || 0;
            
            availableStock += item.stock;
            plantsSold += sold;
            plantsRejected += rejected;
            plantsDead += dead;
        });

        document.getElementById('total-batches').textContent = totalBatches;
        document.getElementById('inventory-total-stock').textContent = formatNumber(availableStock);
        document.getElementById('plants-sold').textContent = formatNumber(plantsSold);
        document.getElementById('plants-rejected').textContent = formatNumber(plantsRejected);
        document.getElementById('plants-dead').textContent = formatNumber(plantsDead);
    }

    function updatePaginationInfo(start, end, total) {
        const info = document.getElementById('pagination-info');
        if (total === 0) {
            info.textContent = 'No results';
        } else {
            info.textContent = `Showing ${start}-${end} of ${total} results`;
        }
    }

    function renderPagination(totalPages) {
        const container = document.getElementById('pagination-controls');
        
        if (totalPages <= 1) {
            container.innerHTML = '';
            return;
        }

        let html = '';
        
        // Previous button
        html += `
            <button onclick="changePage(${currentPage - 1})" 
                    class="px-3 py-1 rounded-md ${
                        currentPage === 1 
                        ? 'bg-gray-100 text-gray-400 cursor-not-allowed' 
                        : 'bg-white text-gray-700 hover:bg-gray-50 border'
                    }"
                    ${currentPage === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left mr-1"></i> Previous
            </button>
        `;

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                html += `
                    <button onclick="changePage(${i})" 
                            class="px-3 py-1 rounded-md ${
                                i === currentPage 
                                ? 'bg-emerald-600 text-white font-semibold' 
                                : 'bg-white text-gray-700 hover:bg-gray-50 border'
                            }">
                        ${i}
                    </button>
                `;
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                html += '<span class="px-2 text-gray-400">...</span>';
            }
        }

        // Next button
        html += `
            <button onclick="changePage(${currentPage + 1})" 
                    class="px-3 py-1 rounded-md ${
                        currentPage === totalPages 
                        ? 'bg-gray-100 text-gray-400 cursor-not-allowed' 
                        : 'bg-white text-gray-700 hover:bg-gray-50 border'
                    }"
                    ${currentPage === totalPages ? 'disabled' : ''}>
                Next <i class="fas fa-chevron-right ml-1"></i>
            </button>
        `;

        container.innerHTML = html;
    }

    function changePage(page) {
        const totalPages = Math.ceil(filteredData.length / itemsPerPage);
        if (page < 1 || page > totalPages) return;
        
        currentPage = page;
        renderInventoryTable();
        
        // Scroll to top of table
        document.querySelector('.inventory-table').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function applyFilters() {
        const searchTerm = document.getElementById('search-input').value.toLowerCase();
        const plantType = document.getElementById('plant-type-filter').value;
        const status = document.getElementById('status-filter').value;

        filteredData = inventoryData.filter(item => {
            const matchesSearch = item.batch_number?.toLowerCase().includes(searchTerm) || 
                                item.seed_type.toLowerCase().includes(searchTerm);
            const matchesType = !plantType || item.seed_type === plantType;
            const matchesStatus = !status || item.status.toLowerCase() === status;

            return matchesSearch && matchesType && matchesStatus;
        });

        currentPage = 1;
        renderInventoryTable();
    }

    function openInventoryModal(batchNumber, plantType, sold, rejected, dead, total) {
        document.getElementById('modal-batch-number').value = batchNumber;
        document.getElementById('modal-batch-name').textContent = `${batchNumber} - ${plantType}`;
        // keep fields blank when zero to avoid leading 0 UI
        document.getElementById('input-rejected').value = rejected ? rejected : '';
        document.getElementById('input-dead').value = dead ? dead : '';
        
        calculateTotals();
        
        document.getElementById('update-inventory-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeInventoryModal() {
        document.getElementById('update-inventory-modal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function calculateTotals() {
        const sold = 0; // sold field removed; keep backend consistent
        const rejected = parseInt(document.getElementById('input-rejected').value) || 0;
        const dead = parseInt(document.getElementById('input-dead').value) || 0;
        
        // Get original total from the table
        const batchNumber = document.getElementById('modal-batch-number').value;
        const batchData = inventoryData.find(item => item.batch_number === batchNumber);
        
        if (batchData) {
            const previousRemoved = ((batchData.plants_sold ?? 0) + (batchData.plants_rejected ?? 0) + (batchData.plants_dead ?? 0));
            const removed = sold + rejected + dead;
            const deltaRemoved = removed - previousRemoved;
            const available = Math.max(0, (batchData.stock ?? 0) - Math.max(0, deltaRemoved));

            document.getElementById('summary-available').textContent = available;
            document.getElementById('summary-removed').textContent = removed;
        }
    }

    async function saveInventoryUpdate() {
        const batchNumber = document.getElementById('modal-batch-number').value;
        const sold = 0; // sold input removed; assume zero
        const rejected = parseInt(document.getElementById('input-rejected').value) || 0;
        const dead = parseInt(document.getElementById('input-dead').value) || 0;

        try {
            const response = await fetch(`/api/plants/update-inventory`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    batch_number: batchNumber,
                    plants_sold: sold,
                    plants_rejected: rejected,
                    plants_dead: dead
                })
            });

            const data = await response.json();

            if (data.success) {
                showNotification('Inventory updated successfully!', 'success');
                closeInventoryModal();
                await loadInventoryData();
            } else {
                showNotification(data.message || 'Failed to update inventory', 'error');
            }
        } catch (error) {
            console.error('Error updating inventory:', error);
            showNotification('Failed to update inventory', 'error');
        }
    }

    function exportInventoryData() {
        // Generate CSV
        const headers = ['Batch Number', 'Plant Type', 'Total Plants', 'Available', 'Sold', 'Rejected', 'Dead'];
        const rows = inventoryData.map(item => {
            const sold = item.plants_sold || 0;
            const rejected = item.plants_rejected || 0;
            const dead = item.plants_dead || 0;
            const total = item.stock + sold + rejected + dead;
            
            return [
                item.batch_number || 'N/A',
                item.seed_type,
                total,
                item.stock,
                sold,
                rejected,
                dead
            ];
        });

        const csvContent = [headers, ...rows]
            .map(row => row.join(','))
            .join('\n');

        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `stocks-availability-${new Date().toISOString().split('T')[0]}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 ${
            type === 'success' ? 'bg-emerald-600 text-white' : 
            type === 'error' ? 'bg-red-500 text-white' : 
            'bg-blue-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Removed Plants History Modal Functions
    function showRemovedPlantsHistory() {
        const modal = document.getElementById('removed-plants-modal');
        modal.classList.remove('hidden');
        populateRemovedPlantsHistory();
        document.body.style.overflow = 'hidden';
    }

    function closeRemovedPlantsModal() {
        const modal = document.getElementById('removed-plants-modal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    async function populateRemovedPlantsHistory() {
        try {
            const response = await fetch('/api/removed-plants/history');
            const removedPlants = await response.json();

            // Update summary cards
            document.getElementById('total-removed').textContent = removedPlants.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('removed-this-month').textContent = removedPlants.filter(item => {
                const itemDate = new Date(item.date);
                const now = new Date();
                return itemDate.getMonth() === now.getMonth() && itemDate.getFullYear() === now.getFullYear();
            }).reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('affected-batches').textContent = new Set(removedPlants.map(item => item.batch)).size;

            // Populate table
            const tableBody = document.getElementById('removed-plants-list');
            
            if (removedPlants.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-sm font-medium">No removed plants history yet</p>
                            <p class="text-xs text-gray-400 mt-1">History will appear here when plants are removed from batches</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = removedPlants.map(item => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-center font-medium text-gray-900">${item.batch}</td>
                    <td class="px-6 py-4 text-sm text-center text-gray-700">${item.plantType}</td>
                    <td class="px-6 py-4 text-sm text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            ${item.quantity} plants
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-center text-gray-700">${item.stage}</td>
                    <td class="px-6 py-4 text-sm text-center text-gray-900">${new Date(item.date).toLocaleDateString()}</td>
                </tr>
            `).join('');
        } catch (error) {
            console.error('Error fetching removed plants history:', error);
            const tableBody = document.getElementById('removed-plants-list');
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-red-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-3 block"></i>
                        <p class="text-sm font-medium">Error loading history</p>
                        <p class="text-xs text-gray-400 mt-1">Please try again later</p>
                    </td>
                </tr>
            `;
        }
    }

</script>
@endpush


