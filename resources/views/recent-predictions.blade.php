@extends('layouts.admin')

@section('title', 'Recent Predictions - Efres Seedlings')

@push('styles')
<style>
    .prediction-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
    .prediction-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #10b981;
    }
    .status-ready {
        background-color: #d1fae5;
        color: #065f46;
    }
    .status-not-ready {
        background-color: #fef3c7;
        color: #92400e;
    }
    .status-analyzing {
        background-color: #dbeafe;
        color: #1e40af;
    }
    .metric-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-left: 4px solid #10b981;
        transition: all 0.3s ease;
        border-radius: 12px;
    }
    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .table-hover tbody tr:hover {
        background-color: #f9fafb;
    }
    .action-button {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 0.875rem;
        border: 1px solid transparent;
        flex-shrink: 0;
        min-width: 32px;
        min-height: 32px;
    }
    
    /* Slide Modal Animation */
    #predictionModal {
        transition: transform 300ms cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    #predictionModal.translate-x-full {
        transform: translateX(100%);
    }
    
    #predictionModal.translate-x-0 {
        transform: translateX(0);
    }
    
    /* Ensure modal is hidden by default */
    #predictionModal {
        display: none;
    }
    
    #predictionModal:not(.hidden) {
        display: flex;
    }
    
    /* Ensure proper modal layout */
    #predictionModal {
        display: flex;
        flex-direction: column;
    }
    
    /* Content area should be scrollable */
    #predictionModal .flex-1 {
        flex: 1;
        min-height: 0;
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
              <div class="flex items-center space-x-4">
                     <button onclick="window.history.back()" class="text-gray-600 hover:text-gray-800 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </button>
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                          <i class="fas fa-history text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Recent Predictions</h1>
                        <p class="text-sm text-gray-600 mt-1">View and analyze recent plant maturity predictions</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ready to Sell</p>
                    <p class="text-2xl font-bold text-gray-900" id="readyCount">0</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Not Ready</p>
                    <p class="text-2xl font-bold text-gray-900" id="notReadyCount">0</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-times-circle text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Avg Items per Order -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Predictions</p>
                    <p class="text-2xl font-bold text-gray-900" id="totalCount">0</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Top Selling Plant -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">This Week</p>
                    <p class="text-2xl font-bold text-gray-900" id="thisWeekCount">0</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-week text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Predictions List -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Search and Filters Row -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 px-6 pt-6 pb-2">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Search by batch number..." 
                            class="w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex space-x-3">
                <select id="statusFilter" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <option value="">All Status</option>
                    <option value="ready">Ready to Sell</option>
                    <option value="not_ready">Not Ready</option>
                </select>
                <input type="date" id="startDate" 
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-hover">
                <thead class="bg-gray-50 border-t border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">No.</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Plant Type</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Prediction</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Estimated Days Until</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="predictionsTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Predictions will be loaded here -->
                </tbody>
            </table>
        </div>
        <!-- Loading state -->
        <div id="predictionsLoading" class="py-8 flex items-center justify-center text-gray-500 text-sm hidden">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span>Loading predictions...</span>
        </div>
        <div id="noPredictions" class="text-center py-8 hidden">
            <i class="fas fa-chart-line text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-500 text-lg">No predictions found</p>
            <p class="text-gray-400 text-sm">Run some predictions to see results here</p>
        </div>
        
        <!-- Pagination Controls -->
        <div id="paginationControls" class="hidden px-6 py-4 border-t border-gray-200 bg-gray-50">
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

<!-- Prediction Details Modal -->
<div id="predictionModal" class="fixed top-0 right-0 z-50 w-full max-w-2xl h-screen bg-white shadow-2xl transition-transform translate-x-full hidden flex flex-col" tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true" onclick="closePredictionModal()">
    <!-- Header -->
    <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 z-10" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-8 h-8 text-emerald-600 hover:text-emerald-700 -mr-2 -mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5"/>
                            <path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"/>
                            </svg>

                            
                            Prediction Details
                        </h3>
                        <p class="text-sm text-gray-500 hover:text-gray-600 flex items-center">
                            Review the prediction information
                        </p>
                    </div>
                </div>
            </div>
            <button type="button" onclick="closePredictionModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Content -->
    <div class="flex-1 overflow-y-auto p-6" onclick="event.stopPropagation()" id="predictionModalContent">
        <!-- Prediction details will be loaded here -->
    </div>
</div>
@endsection

@push('scripts')
<script>
let predictions = [];
let allPredictions = [];
let currentPage = 1;
const itemsPerPage = 7;

function formatInches(value) {
    const num = Number(value);
    if (!Number.isFinite(num)) {
        return '0.00';
    }
    // Predictions now use inches as the base unit; no conversion needed.
    return num.toFixed(2);
}

    document.addEventListener('DOMContentLoaded', function() {
    loadPredictions();
    setupEventListeners();
    setDefaultDateRange();
});

function setupEventListeners() {
    document.getElementById('statusFilter').addEventListener('change', filterPredictions);
    document.getElementById('startDate').addEventListener('change', filterPredictions);
    document.getElementById('searchInput').addEventListener('input', filterPredictions);
}

function setDefaultDateRange() {
    const today = new Date();
    const lastWeek = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
    document.getElementById('startDate').value = lastWeek.toISOString().split('T')[0];
}

async function loadPredictions() {
    const loadingEl = document.getElementById('predictionsLoading');
    const tbody = document.getElementById('predictionsTableBody');
    const noPredictions = document.getElementById('noPredictions');
    
    // Show loading state
    if (loadingEl) loadingEl.classList.remove('hidden');
    if (tbody) tbody.innerHTML = '';
    if (noPredictions) noPredictions.classList.add('hidden');

    try {
        const response = await fetch('/api/predictions', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                // Transform the data to match our expected format
                allPredictions = data.predictions.data || data.predictions;
                predictions = [...allPredictions];
                
                // Reset to first page
                currentPage = 1;
                
                renderPredictionsTable();
                updateStatistics();
            } else {
                throw new Error(data.message || 'Failed to load predictions');
            }
        } else {
            throw new Error('Failed to fetch predictions');
        }
    } catch (error) {
        console.error('Error loading predictions:', error);
        showNoPredictions();
    } finally {
        // Hide loading state
        if (loadingEl) loadingEl.classList.add('hidden');
    }
}

function renderPredictionsTable() {
    const tbody = document.getElementById('predictionsTableBody');
    const noPredictions = document.getElementById('noPredictions');
    const paginationControls = document.getElementById('paginationControls');
    
    if (!predictions || predictions.length === 0) {
        tbody.innerHTML = '';
            noPredictions.classList.remove('hidden');
        paginationControls.classList.add('hidden');
            return;
        }
        
        noPredictions.classList.add('hidden');
    paginationControls.classList.remove('hidden');
    
    // Calculate pagination
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const currentPagePredictions = predictions.slice(startIndex, endIndex);
    
    tbody.innerHTML = currentPagePredictions.map((prediction, index) => {
        // Map database fields to display format
        const statusClass = prediction.ready_to_sell ? 'status-ready' : 'status-not-ready';
        const statusText = prediction.ready_to_sell ? 'Ready to Sell' : 'Not Ready';
        const createdDate = new Date(prediction.created_at);
        
        // Display only seed type in plant type column (no varieties)
        const plantTypeDisplay = prediction.seed_type || 'N/A';
        const rowNumber = startIndex + index + 1;
        
        return `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-center">
                    <span class="text-sm text-gray-900">${rowNumber}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="text-sm text-gray-900 font-mono">${prediction.batch_number || 'N/A'}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="text-sm text-gray-900">${plantTypeDisplay}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="text-sm text-gray-900">${prediction.estimated_days_until_ready || 'N/A'} days</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="text-sm text-gray-900">${createdDate.toLocaleDateString()}</span>
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center space-x-2">
                        <button onclick="viewPredictionDetails(${prediction.id})" 
                                class="action-button text-blue-600" 
                                title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="exportPrediction(${prediction.id})" 
                                class="action-button text-emerald-600" 
                                title="Export">
                            <i class="fas fa-download"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    // Update pagination controls
    updatePaginationControls();
}

function updateStatistics() {
    const readyCount = predictions.filter(p => p.ready_to_sell).length;
    const notReadyCount = predictions.filter(p => !p.ready_to_sell).length;
    const totalCount = predictions.length;
    
    // Calculate predictions made this week
    const thisWeekStart = new Date();
    thisWeekStart.setDate(thisWeekStart.getDate() - thisWeekStart.getDay()); // Start of this week (Sunday)
    thisWeekStart.setHours(0, 0, 0, 0);
    
    const thisWeekCount = predictions.filter(p => {
        const predictionDate = new Date(p.created_at);
        return predictionDate >= thisWeekStart;
    }).length;
    
    // Calculate percentage changes
    const readyPercentage = calculatePercentageChange(readyCount, 'ready');
    const notReadyPercentage = calculatePercentageChange(notReadyCount, 'not_ready');
    const totalPercentage = calculatePercentageChange(totalCount, 'total');
    const thisWeekPercentage = calculatePercentageChange(thisWeekCount, 'this_week');
    
    // Update main values
    document.getElementById('readyCount').textContent = readyCount;
    document.getElementById('notReadyCount').textContent = notReadyCount;
    document.getElementById('totalCount').textContent = totalCount;
    document.getElementById('thisWeekCount').textContent = thisWeekCount;
    
    // Update percentage displays
    updatePercentageDisplay('readyPercentage', readyPercentage, 'this month');
    updatePercentageDisplay('notReadyPercentage', notReadyPercentage, 'this month');
    updatePercentageDisplay('totalPercentage', totalPercentage, 'vs last month');
    updatePercentageDisplay('thisWeekPercentage', thisWeekPercentage, 'vs last week');
}

function calculatePercentageChange(currentValue, type) {
    // Get historical data from localStorage or calculate based on date ranges
    const today = new Date();
    const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
    const yesterday = new Date(today.getTime() - 24 * 60 * 60 * 1000);
    
    let previousValue = 0;
    
    switch(type) {
        case 'ready':
        case 'not_ready':
        case 'total':
            // Calculate previous month's data
            const lastMonthPredictions = allPredictions.filter(p => {
                const predictionDate = new Date(p.created_at);
                return predictionDate >= lastMonth && predictionDate < new Date(today.getFullYear(), today.getMonth(), 1);
            });
            
            if (type === 'ready') {
                previousValue = lastMonthPredictions.filter(p => p.ready_to_sell).length;
            } else if (type === 'not_ready') {
                previousValue = lastMonthPredictions.filter(p => !p.ready_to_sell).length;
            } else {
                previousValue = lastMonthPredictions.length;
            }
            break;
            
        case 'this_week':
            // Calculate last week's predictions
            const lastWeekStart = new Date(today);
            lastWeekStart.setDate(lastWeekStart.getDate() - 7 - lastWeekStart.getDay()); // Start of last week
            lastWeekStart.setHours(0, 0, 0, 0);
            
            const lastWeekEnd = new Date(lastWeekStart);
            lastWeekEnd.setDate(lastWeekEnd.getDate() + 6); // End of last week
            lastWeekEnd.setHours(23, 59, 59, 999);
            
            const lastWeekPredictions = allPredictions.filter(p => {
                const predictionDate = new Date(p.created_at);
                return predictionDate >= lastWeekStart && predictionDate <= lastWeekEnd;
            });
            previousValue = lastWeekPredictions.length;
            break;
    }
    
    if (previousValue === 0) {
        return currentValue > 0 ? 100 : 0;
    }
    
    const percentageChange = Math.round(((currentValue - previousValue) / previousValue) * 100);
    return Math.max(percentageChange, -100); // Cap at -100% to avoid extreme negative values
}

function updatePercentageDisplay(elementId, percentage, period) {
    const element = document.getElementById(elementId);
    if (element) {
        const sign = percentage >= 0 ? '+' : '';
        const color = percentage >= 0 ? 'text-green-600' : 'text-red-600';
        element.innerHTML = `<span class="${color}">${sign}${percentage}% ${period}</span>`;
    }
}

function filterPredictions() {
    const statusFilter = document.getElementById('statusFilter').value;
    const startDate = document.getElementById('startDate').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    
    const filteredPredictions = allPredictions.filter(prediction => {
        const matchesStatus = !statusFilter || 
                            (statusFilter === 'ready' && prediction.ready_to_sell) ||
                            (statusFilter === 'not_ready' && !prediction.ready_to_sell);
        const matchesDate = !startDate || new Date(prediction.created_at) >= new Date(startDate);
        const matchesSearch = (prediction.batch_number || '').toLowerCase().includes(searchTerm) ||
                            (prediction.seed_type || '').toLowerCase().includes(searchTerm) ||
                            (prediction.plant_type || '').toLowerCase().includes(searchTerm);
        
        return matchesStatus && matchesDate && matchesSearch;
    });
    
    predictions = filteredPredictions;
    currentPage = 1;
    renderPredictionsTable();
    updateStatistics();
}

// --- Update Pagination Controls ---
function updatePaginationControls() {
    const totalItems = predictions.length;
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
            if (i !== 1 && i !== totalPages) {
                pages.push(i);
            }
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

// --- Change Page ---
function changePage(page) {
    const totalPages = Math.ceil(predictions.length / itemsPerPage);
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        renderPredictionsTable();
    }
}

function viewPredictionDetails(predictionId) {
    const prediction = allPredictions.find(p => p.id === predictionId);
    if (!prediction) return;
    
    const statusText = prediction.ready_to_sell ? 'Ready to Sell' : 'Not Ready';
    const statusClass = prediction.ready_to_sell ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
    const createdDate = new Date(prediction.created_at);
    const avgHeightInches = formatInches(prediction.avg_height_in || 0);
    
    const modalContent = `
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h4 class="text-xl font-semibold text-gray-900">Prediction #${prediction.id}</h4>
                <span class="px-3 py-1 rounded-full text-sm font-medium ${statusClass}">${statusText}</span>
                            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h5 class="font-semibold text-gray-900 mb-3">Batch Information</h5>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Batch Number:</span>
                            <span class="font-medium">${prediction.batch_number || 'N/A'}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Seed Type:</span>
                            <span class="font-medium">${prediction.seed_type || 'N/A'}</span>
                            </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Prediction Date:</span>
                            <span class="font-medium">${createdDate.toLocaleDateString()}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h5 class="font-semibold text-gray-900 mb-3">Prediction Results</h5>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Estimated Days Until:</span>
                            <span class="font-medium">${prediction.estimated_days_until_ready || 'N/A'} days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-medium ${prediction.ready_to_sell ? 'text-green-600' : 'text-yellow-600'}">${statusText}</span>
                        </div>
                     </div>
                </div>
            </div>

            <div>
                <h5 class="font-semibold text-gray-900 mb-3">Plant Growth Data</h5>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Average Height</div>
                            <div class="font-medium">${avgHeightInches} inches</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Age (Weeks)</div>
                            <div class="font-medium">${prediction.age_weeks || 0} weeks</div>
                        </div>
                        <div class="col-span-2">
                            <div class="text-sm text-gray-600">Stage</div>
                            <div class="font-medium">${prediction.stage_description || 'N/A'}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h5 class="font-semibold text-gray-900 mb-3">Environmental Conditions</h5>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Soil Type</div>
                            <div class="font-medium">${prediction.soil_type || 'N/A'}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Fertilizer</div>
                            <div class="font-medium">${prediction.fertilizer || 'N/A'}</div>
                        </div>
                    </div>
                </div>
            </div>

            ${prediction.recommendation ? `
                <div>
                    <h5 class="font-semibold text-gray-900 mb-3">Recommendation</h5>
                    <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">${prediction.recommendation}</p>
                </div>
            ` : ''}

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <button onclick="exportPrediction(${prediction.id})" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Report
                </button>
                <button onclick="closePredictionModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span>Close</span>
                </button>
            </div>
        </div>
    `;
    
    document.getElementById('predictionModalContent').innerHTML = modalContent;
    document.getElementById('predictionModal').classList.remove('hidden', 'translate-x-full');
    document.getElementById('predictionModal').classList.add('translate-x-0');
}

function closePredictionModal() {
    const modal = document.getElementById('predictionModal');
    modal.classList.remove('translate-x-0');
    modal.classList.add('translate-x-full', 'hidden');
}

function exportPrediction(predictionId) {
    const prediction = allPredictions.find(p => p.id === predictionId);
    if (!prediction) return;
    
    const createdDate = new Date(prediction.created_at);
    const avgHeightInches = formatInches(prediction.avg_height_in || 0);
    
    // Create CSV content
    const csvContent = `Prediction Report
Batch Number,${prediction.batch_number || 'N/A'}
Seed Type,${prediction.seed_type || 'N/A'}
Ready to Sell,${prediction.ready_to_sell ? 'Yes' : 'No'}
Estimated Days Until,${prediction.estimated_days_until_ready || 'N/A'} days
Date,${createdDate.toLocaleDateString()}
Average Height,${avgHeightInches} inches
Age (Weeks),${prediction.age_weeks || 0}
Stage,${prediction.stage_description || 'N/A'}
Soil Type,${prediction.soil_type || 'N/A'}
Fertilizer,${prediction.fertilizer || 'N/A'}
Readiness Status,${prediction.readiness_status || 'N/A'}
Recommendation,${prediction.recommendation || 'N/A'}`;
    
    // Download CSV
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `prediction_${prediction.batch_number || 'unknown'}_${createdDate.toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
    
    showNotification('Prediction report exported successfully!', 'success');
}

function refreshPredictions() {
    loadPredictions();
    showNotification('Predictions refreshed!', 'success');
}

function showNoPredictions() {
    const tbody = document.getElementById('predictionsTableBody');
    const noPredictions = document.getElementById('noPredictions');
    tbody.innerHTML = '';
    noPredictions.classList.remove('hidden');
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

// Make functions globally available
window.changePage = changePage;

// Close modal when clicking outside
document.getElementById('predictionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePredictionModal();
    }
});
</script>
@endpush