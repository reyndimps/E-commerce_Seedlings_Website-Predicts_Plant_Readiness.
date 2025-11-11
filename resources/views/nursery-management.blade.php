@extends('layouts.admin')

@section('title', 'Nursery Management')

@push('styles')
<style>
    .nursery-card {
        transition: all 0.3s ease;
        border: 1px solid #f3f4f6;
        background: linear-gradient(135deg, #ffffff 0%, #fafbfc 100%);
        min-height: 280px;
        width: 320px;
        padding: 1.75rem;
        flex-shrink: 0;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .nursery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 10px 20px -5px rgba(0, 0, 0, 0.1);
        border-color: #059669;
    }
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .status-available {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
    }
    .status-limited {
        background: #fed7aa;
        color: #9a3412;
        border: 1px solid #fb923c;
    }
    .status-out {
        background: #fecaca;
        color: #991b1b;
        border: 1px solid #f87171;
    }
    .status-not-available {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
    }
    .metric-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-left: 4px solid #059669;
        transition: all 0.3s ease;
    }
    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .progress-ring {
        transform: rotate(-90deg);
    }
    .search-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .plant-icon {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: white;
        border-radius: 50%;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        box-shadow: 0 8px 16px -4px rgba(16, 185, 129, 0.3);
        overflow: hidden;
    }
    .plant-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .value-display {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 0.75rem;
        text-align: center;
        font-weight: 600;
        color: #166534;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);
        margin-top: 0.5rem;
    }
    .modal-content {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    .form-section {
        background: #f8fafc;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    .form-section-title {
        color: #1f2937;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #059669;
        display: inline-block;
    }
    .action-button {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 1.1rem;
        border: 1px solid transparent;
    }
    .action-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    .action-button.growing-conditions {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: white;
    }
    .action-button.growing-conditions:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
    }
    .action-button.view-progress {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }
    .action-button.view-progress:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    }
    .action-button.edit-plant {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }
    .action-button.edit-plant:hover {
        background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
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
                    <i class="fas fa-leaf text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Nursery Management</h1>
                    <p class="text-sm text-gray-600 mt-1">Monitor plant growth records, track development progress, and manage care activities</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="exportNurseryToCSV()" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
        </div>
    
    
    

    <!-- Main Content Card -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Enhanced Search and Filters Section (tight to table like Plant Inventory) -->
        <div id="sectionPlants" class="bg-white px-6 py-2 border-b border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-3 lg:space-y-0 pt-4">
                <!-- Search Section -->
                    <div class="flex-1 max-w-xl">
                        <div class="relative">
                            <input type="text" 
                                id="searchInput" 
                                    placeholder="Search by plant name, type, or category..." 
                                    class="w-full md:w-4/5 pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 focus:outline-none">
                                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>
                <!-- Right: View logs button -->
                <div class="flex items-center">
                    <a id="btnViewLogs" href="/progress-logs" class="px-4 py-2.5 rounded-xl text-sm bg-emerald-600 hover:bg-emerald-700 text-white">
                        <i class="fas fa-clipboard-list mr-2"></i>View Progress Logs
                    </a>
              </div>
        </div>
    </div>

        <!-- Plant Progress Records Table -->
        <div class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Plant Information</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Growth Metrics</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Care Activities</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Last Updated</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="plantProgressTable" class="bg-white divide-y divide-gray-200">
                        <!-- Loading State -->
                        <tr id="nurseryLoadingState">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-3 block"></i>
                                <p class="text-sm font-medium">Loading nursery data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination Controls for Main Table -->
        <div id="mainTablePaginationControls" class="hidden px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <span id="mainTablePaginationInfo">0 to 0 of 0</span> results
                </div>
                <div class="flex items-center space-x-2">
                    <button id="mainTablePrevPage" onclick="changeMainTablePage(currentMainTablePage - 1)" 
                            class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-left mr-1"></i>Previous
                    </button>
                    <div id="mainTablePageNumbers" class="flex items-center space-x-1">
                        <!-- Page numbers will be populated here -->
                    </div>
                    <button id="mainTableNextPage" onclick="changeMainTablePage(currentMainTablePage + 1)" 
                            class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        Next<i class="fas fa-chevron-right ml-1"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Progress Logs Tab Content -->
        <div id="sectionLogs" class="hidden">
            <div class="px-8 py-6 border-b shadow-sm border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                    <div class="flex-1 max-w-lg">
                        <div class="relative">
                            <input type="text" id="nm_searchLogs" placeholder="Search by plant, batch, or notes..." class="w-full pl-12 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
                    <div>
                        <select id="nm_filterLogsBatch" class="border border-gray-200 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 min-w-[200px]"><option value="">All Plants & Batches</option></select>
        </div>
                </div>
            </div>
            <div class="overflow-x-auto table-container">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="table-header">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Record Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Plant Information</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Growth Metrics</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Care Activities</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Observations</th>
                        </tr>
                    </thead>
                    <tbody id="nm_logsTable" class="bg-white divide-y divide-gray-200"></tbody>
                </table>
            </div>
            <div id="nm_logsEmpty" class="hidden p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clipboard-list text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No records found</h3>
                <p class="text-gray-500 max-w-md mx-auto">Start tracking growth from the plant progress page.</p>
            </div>
            
            <!-- Pagination Controls -->
            <div id="paginationControls" class="hidden bg-white px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-700">Showing</span>
                    <span id="showingRange" class="text-sm font-medium text-gray-900">1-7</span>
                    <span class="text-sm text-gray-700">of</span>
                    <span id="totalRecords" class="text-sm font-medium text-gray-900">0</span>
                    <span class="text-sm text-gray-700">records</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button id="prevPage" onclick="changePage(-1)" 
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <span id="pageInfo" class="px-3 py-2 text-sm font-medium text-gray-700">Page 1 of 1</span>
                    <button id="nextPage" onclick="changePage(1)" 
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Empty State -->
    <div id="emptyState" class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center hidden">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-chart-line text-gray-400 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No plant progress records found</h3>
        <p class="text-gray-500 mb-8 max-w-md mx-auto">Start tracking plant growth by adding progress records from the Plant Inventory page.</p>
        <a href="/plant-inventory" 
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-medium inline-flex items-center transition-colors">
            <i class="fas fa-plus mr-2"></i>View Plant Inventory
        </a>
    </div>
</div>

<!-- Enhanced Growing Conditions Modal -->
<div id="growingConditionsModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="modal-content max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-emerald-50 to-emerald-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-seedling text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Manage Growing Conditions</h3>
                            <p class="text-sm text-gray-600">Update plant care and environmental data</p>
                        </div>
                    </div>
                    <button onclick="closeGrowingConditionsModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Content -->
            <form id="growingConditionsForm" class="px-8 py-6">
                <input type="hidden" id="conditionPlantId">
                <input type="hidden" id="conditionId">

                <!-- Plant Info Section -->
                <div class="form-section">
                    <h4 class="form-section-title">Plant Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white p-3 rounded-lg border">
                            <span class="text-sm text-gray-500">Seed Type:</span>
                            <div class="font-medium text-gray-900" id="conditionPlantSeedType">-</div>
                        </div>
                        <div class="bg-white p-3 rounded-lg border">
                            <span class="text-sm text-gray-500">Plant Type:</span>
                            <div class="font-medium text-gray-900" id="conditionPlantType">-</div>
                        </div>
                        <div class="bg-white p-3 rounded-lg border">
                            <span class="text-sm text-gray-500">Category:</span>
                            <div class="font-medium text-gray-900" id="conditionPlantCategory">-</div>
                        </div>
                    </div>
                </div>

                <!-- Environmental Conditions Section -->
                <div class="form-section">
                    <h4 class="form-section-title">Environmental Conditions</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Watering Frequency <span class="text-red-500">*</span></label>
                            <select id="conditionWaterAccess" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="">Select Frequency</option>
                                <option value="Daily">Daily</option>
                                <option value="Every 2 days">Every 2 days</option>
                                <option value="Every 3 days">Every 3 days</option>
                                <option value="Weekly">Weekly</option>
                                <option value="As needed">As needed</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                            <select id="conditionLocation" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="">Select Location</option>
                                <option value="Greenhouse A">Greenhouse A</option>
                                <option value="Greenhouse B">Greenhouse B</option>
                                <option value="Outdoor Area 1">Outdoor Area 1</option>
                                <option value="Outdoor Area 2">Outdoor Area 2</option>
                                <option value="Shade House">Shade House</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Fertilization Section -->
                <div class="form-section">
                    <h4 class="form-section-title">Fertilization & Care</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fertilizer Type</label>
                            <select id="conditionFertilizer" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="">Select Fertilizer</option>
                                <optgroup label="Organic Fertilizers">
                                    <option value="Compost">Compost</option>
                                    <option value="Vermicast">Vermicast</option>
                                    <option value="Animal Manure">Animal Manure</option>
                                    <option value="Carbonized Rice Hull">Carbonized Rice Hull</option>
                                </optgroup>
                                <optgroup label="Chemical Fertilizers">
                                    <option value="Urea (46-0-0)">Urea (46-0-0)</option>
                                    <option value="Complete (14-14-14)">Complete (14-14-14)</option>
                                    <option value="Ammonium Sulfate">Ammonium Sulfate</option>
                                </optgroup>
                                <option value="None">None</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Health Status <span class="text-red-500">*</span></label>
                            <select id="conditionHealthStatus" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="healthy">Healthy - Vigorous growth</option>
                                <option value="attention">Needs Attention - Slow growth</option>
                                <option value="critical">Critical - Issues present</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Care Schedule Section -->
                <div class="form-section">
                    <h4 class="form-section-title">Care Schedule</h4>
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Fertilized</label>
                            <input type="date" id="conditionLastFertilized" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                        </div>
                    </div>
    </div>

                <!-- Notes Section -->
                <div class="form-section">
                    <h4 class="form-section-title">Observations & Notes</h4>
                    <textarea id="conditionCareNotes" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600"
                              placeholder="Enter detailed observations, care instructions, issues noticed, or special notes for prediction modeling..."></textarea>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button type="button" onclick="closeGrowingConditionsModal()"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>Save Conditions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection 

@push('scripts')
<script>
    // Global variables
    let seedlings = [];
    let currentSeedlingId = null;
    const API_BASE = '/api';
    
    // Height values are already stored in inches; just format them.
    function formatInches(value) {
        const num = Number(value);
        if (!Number.isFinite(num)) {
            return '0.00';
        }
        return num.toFixed(2);
    }
    
    // Pagination variables for progress logs
    let allProgressRows = [];
    let currentPage = 1;
    const itemsPerPage = 7;
    
    // Pagination variables for main table
    let allMainTablePlants = [];
    let currentMainTablePage = 1;
    const mainTableItemsPerPage = 7;

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
        setupEventListeners();
    });

    function switchNMTab(tab) {
        const isPlants = tab === 'plants';
        document.getElementById('sectionPlants').classList.toggle('hidden', !isPlants);
        document.getElementById('sectionLogs').classList.toggle('hidden', isPlants);
        // Header buttons
        document.getElementById('btnViewPlants').classList.toggle('hidden', isPlants);
        document.getElementById('btnViewLogs').classList.toggle('hidden', !isPlants);
        // Title switch
        const headerTitle = document.querySelector('.px-8.pt-6.pb-4.border-b h3');
        if (headerTitle) headerTitle.textContent = isPlants ? 'Plants' : 'Progress Logs';
        if (!isPlants) {
            // Render logs on first open
            renderProgressLogs();
        }
    }

    // Support opening logs directly via query (?view=logs)
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        if (params.get('view') === 'logs') {
            switchNMTab('logs');
        }
    });

    async function initializeApp() {
        try {
        // Check for seed_type filter from URL
        const urlParams = new URLSearchParams(window.location.search);
        const seedTypeFilter = urlParams.get('seed_type');
        
            // Load plants with or without filter
        if (seedTypeFilter) {
            document.getElementById('searchInput').value = seedTypeFilter;
            await loadSeedlingsFromAPI(`search=${encodeURIComponent(seedTypeFilter)}`);
        } else {
            await loadSeedlingsFromAPI();
        }
            
            // Plants loaded successfully
            await updateNurseryStats();
        } catch (error) {
            console.error('Error initializing app:', error);
            showNotification('Error loading data. Please try again.', 'error');
        }
    }

    function setupEventListeners() {
        document.getElementById('searchInput').addEventListener('input', filterAndRender);
    }

    function renderPlantProgress(plantsToRender = seedlings) {
        const tableBody = document.getElementById('plantProgressTable');
        const emptyState = document.getElementById('emptyState');
        const paginationControls = document.getElementById('mainTablePaginationControls');
        
        // Store all plants for pagination
        allMainTablePlants = plantsToRender;
        
        if (allMainTablePlants.length === 0) {
            tableBody.innerHTML = '';
            emptyState.classList.remove('hidden');
            paginationControls.classList.add('hidden');
            return;
        }
        
        emptyState.classList.add('hidden');
        paginationControls.classList.remove('hidden');
        
        // Calculate pagination
        const startIndex = (currentMainTablePage - 1) * mainTableItemsPerPage;
        const endIndex = startIndex + mainTableItemsPerPage;
        const currentPagePlants = allMainTablePlants.slice(startIndex, endIndex);
        
        tableBody.innerHTML = '';
        currentPagePlants.forEach(plant => {
            // Skip plants whose status is explicitly "Available"
            const status = (plant.status || plant.status_text || '').toString().toLowerCase();
            if (status === 'available') return;
            const row = createPlantProgressRow(plant);
            tableBody.appendChild(row);
        });
        
        // Update pagination controls
        updateMainTablePaginationControls();
    }

    // --- Render Progress Logs Table ---
    async function renderProgressLogs() {
        const tbody = document.getElementById('nm_logsTable');
        const empty = document.getElementById('nm_logsEmpty');
        const paginationControls = document.getElementById('paginationControls');
        tbody.innerHTML = '';

        // Build a combined list of latest progress entries per plant
        const rows = [];
        for (const plant of seedlings) {
            try {
                const resp = await fetch(`${API_BASE}/plant-progress/plant/${plant.id}`);
                if (!resp.ok) continue;
                const data = await resp.json();
                const progress = (data.progress || []);
                progress.forEach(p => rows.push({ plant, p }));
            } catch (e) { /* ignore */ }
        }

        // Store all rows for pagination
        allProgressRows = rows.sort((a,b) => new Date(b.p.record_date || b.p.created_at) - new Date(a.p.record_date || a.p.created_at));
        
        // Reset to first page
        currentPage = 1;

        // Statistics cards removed - no longer needed

        if (rows.length === 0) {
            empty.classList.remove('hidden');
            paginationControls.classList.add('hidden');
            return;
        }
        empty.classList.add('hidden');
        paginationControls.classList.remove('hidden');

        // Render current page
        renderCurrentPage();
    }

    // --- Render Current Page ---
    function renderCurrentPage() {
        const tbody = document.getElementById('nm_logsTable');
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const currentPageRows = allProgressRows.slice(startIndex, endIndex);

        tbody.innerHTML = '';
        currentPageRows.forEach(({ plant, p }) => {
            const heightInches = formatInches(p.height || 0);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${p.record_date ? new Date(p.record_date).toLocaleDateString() : '-'}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-100 mr-3 flex items-center justify-center">
                            ${plant.image ? `<img src="/storage/${plant.image}" class="h-full w-full object-cover" onerror="this.remove()">` : `<i class='fas fa-seedling text-green-700'></i>`}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">${plant.seed_type}</div>
                            <div class="text-xs text-gray-500">Batch: ${plant.batch_number || 'N/A'}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    <div class="flex items-center space-x-6">
                        <div><span class="font-semibold text-green-700">${heightInches}</span> inches <span class="text-xs text-gray-500 ml-1">Height</span></div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                    Fertilizer: ${p.fertilizer_type || 'Not set'}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 line-clamp-2">${p.notes || '-'}</td>
            `;
            tbody.appendChild(tr);
        });

        // Update pagination controls
        updatePaginationControls();
    }

    // --- Update Pagination Controls ---
    function updatePaginationControls() {
        const totalPages = Math.ceil(allProgressRows.length / itemsPerPage);
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = Math.min(startIndex + itemsPerPage, allProgressRows.length);
        
        // Update showing range
        document.getElementById('showingRange').textContent = `${startIndex + 1}-${endIndex}`;
        document.getElementById('totalRecords').textContent = allProgressRows.length;
        document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
        
        // Update button states
        document.getElementById('prevPage').disabled = currentPage === 1;
        document.getElementById('nextPage').disabled = currentPage === totalPages;
    }

    // --- Change Page ---
    function changePage(direction) {
        const totalPages = Math.ceil(allProgressRows.length / itemsPerPage);
        const newPage = currentPage + direction;
        
        if (newPage >= 1 && newPage <= totalPages) {
            currentPage = newPage;
            renderCurrentPage();
        }
    }

    // Make functions globally available
    window.changePage = changePage;
    
    // --- Main Table Pagination Functions ---
    function updateMainTablePaginationControls() {
        const totalPages = Math.ceil(allMainTablePlants.length / mainTableItemsPerPage);
        const startIndex = (currentMainTablePage - 1) * mainTableItemsPerPage;
        const endIndex = Math.min(startIndex + mainTableItemsPerPage, allMainTablePlants.length);
        
        // Update showing range
        document.getElementById('mainTablePaginationInfo').textContent = `${startIndex + 1}-${endIndex} of ${allMainTablePlants.length}`;
        
        // Update button states
        document.getElementById('mainTablePrevPage').disabled = currentMainTablePage === 1;
        document.getElementById('mainTableNextPage').disabled = currentMainTablePage === totalPages;
        
        // Update page numbers
        const pageNumbersContainer = document.getElementById('mainTablePageNumbers');
        pageNumbersContainer.innerHTML = '';
        
        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.className = `px-3 py-1 text-sm border rounded-md ${
                i === currentMainTablePage 
                    ? 'bg-emerald-600 text-white border-emerald-600' 
                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
            }`;
            button.onclick = () => changeMainTablePage(i);
            pageNumbersContainer.appendChild(button);
        }
    }
    
    function changeMainTablePage(page) {
        const totalPages = Math.ceil(allMainTablePlants.length / mainTableItemsPerPage);
        
        if (page >= 1 && page <= totalPages) {
            currentMainTablePage = page;
            renderPlantProgress();
        }
    }
    
    // Make main table pagination functions globally available
    window.changeMainTablePage = changeMainTablePage;

    // --- Update Stats Cards on Plants view ---
    async function updateNurseryStats() {
        try {
            const rows = [];
            for (const plant of seedlings) {
                try {
                    const resp = await fetch(`${API_BASE}/plant-progress/plant/${plant.id}`);
                    if (!resp.ok) continue;
                    const data = await resp.json();
                    (data.progress || []).forEach(p => rows.push({ plant, p }));
                } catch (e) { /* ignore each plant error */ }
            }
            // Calculate stats
            // Statistics cards removed - no longer needed
        } catch (e) {
            console.error('Failed to update stats', e);
        }
    }

    // --- Create Plant Progress Table Row ---
    function createPlantProgressRow(plant) {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors duration-150';
        
        // Row is no longer clickable since we have dedicated action buttons

        const status = getPlantStatus(plant.stock, plant.status);
        const statusClass = getStatusClass(status);
        
        // Get latest progress data from plant progress records
        const latestHeight = formatInches(plant.latest_height || 0);
        const lastUpdate = plant.last_progress_update || plant.updated_at;
        const soilType = plant.latest_soil_type || plant.soil_type || 'Not set';
        const fertilizer = plant.latest_fertilizer_type || 'Not set';
        
        row.innerHTML = `
            <!-- Plant Information -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-12 w-12">
                        ${plant.image ? 
                            (() => { const path = String(plant.image||''); const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`; return `<img src="${src}" alt="${plant.seed_type}" class="h-12 w-12 rounded-full object-cover border-2 border-emerald-100" onerror="this.outerHTML='<div class=\\'h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center\\'><i class=\\'fas fa-seedling text-emerald-600\\'></i></div>'">`; })() :
                            `<div class="h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center"><i class="fas fa-seedling text-emerald-600"></i></div>`
                        }
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-semibold text-gray-900">${plant.seed_type}</div>
                        <div class="text-sm text-gray-600">${plant.varieties || 'Standard variety'}</div>
                        <div class="text-xs text-gray-500">Batch: ${plant.batch_number || 'N/A'}</div>
                    </div>
                </div>
            </td>
            
            <!-- Growth Metrics -->
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center space-x-6">
                    <div class="text-center">
                        <div class="text-lg font-bold text-emerald-600">${latestHeight} inches</div>
                        <div class="text-xs text-gray-500 font-medium">Height</div>
                    </div>
                </div>
            </td>
            
            <!-- Care Activities (Fertilizer only; soil type managed in plant record) -->
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-sm text-gray-700 font-medium">${fertilizer}</div>
                        <div class="text-xs text-gray-500">Fertilizer</div>
                    </div>
                </div>
            </td>
            
            <!-- Last Updated -->
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="text-sm font-semibold text-gray-900">
                    ${lastUpdate ? new Date(lastUpdate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'No records'}
                </div>
                <div class="text-xs text-gray-500">Last Progress</div>
            </td>
            
            <!-- Actions -->
            <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center space-x-2">
                    ${status === 'Available' ? '' : `
                    <button onclick="window.location.href='/plant-progress/${plant.id}'" 
                            class="inline-flex items-center px-3 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
                        <i class="fas fa-chart-line mr-1"></i>
                        Progress
                    </button>
                    `}
            </div>
            </td>
        `;
        
        return row;
    }

    function getPlantStatus(stock, status) {
        if (status && status !== 'active') {
            return status;
        }
        if (stock === 0) return 'Out of Stock';
        if (stock <= 5) return 'Limited Stock';
        return 'Available';
    }

    function getStatusClass(status) {
        const classes = {
            'Available': 'status-available',
            'Limited Stock': 'status-limited',
            'Out of Stock': 'status-out',
            'Not Available': 'status-not-available'
        };
        return classes[status] || 'status-not-available';
    }

    function getStatusIcon(status) {
        const icons = {
            'Available': 'fa-check-circle',
            'Limited Stock': 'fa-exclamation-circle',
            'Out of Stock': 'fa-times-circle',
            'Not Available': 'fa-ban'
        };
        return icons[status] || 'fa-ban';
    }

    async function loadSeedlingsFromAPI(params = '') {
        try {
            // Use optimized endpoint that includes progress data
            const response = await fetch(`${API_BASE}/plants/with-progress?${params}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                seedlings = data.plants || [];
                
                // No need to fetch progress data separately - it's already included!
                renderPlantProgress();
            } else {
                showNotification('Failed to load plants', 'error');
            }
        } catch (error) {
            console.error('Error loading plants:', error);
            showNotification(`Error loading plants: ${error.message}`, 'error');
        }
    }

    // fetchLatestProgressData function removed - progress data now included in main API call

    function filterAndRender() {
        const searchTerm = document.getElementById('searchInput').value.trim().toLowerCase();

        let filtered = seedlings.filter(plant => {
            // Hide plants/batches that are Available
            const status = (plant.status || plant.status_text || '').toString().toLowerCase();
            if (status === 'available') return false;

            const matchesSearch = !searchTerm ||
                (plant.seed_type && plant.seed_type.toLowerCase().includes(searchTerm)) ||
                (plant.varieties && plant.varieties.toLowerCase().includes(searchTerm)) ||
                (plant.description && plant.description.toLowerCase().includes(searchTerm));
            
            return matchesSearch;
        });
        
        // Reset pagination when filtering
        currentMainTablePage = 1;
        renderPlantProgress(filtered);
    }

    // Growing Conditions Management Functions
    async function manageGrowingConditions(plantId) {
        try {
            const plant = seedlings.find(p => p.id === plantId);
            if (!plant) {
                showNotification('Plant not found', 'error');
                return;
            }

            // Set plant info in modal
            document.getElementById('conditionPlantId').value = plantId;
            document.getElementById('conditionPlantSeedType').textContent = plant.seed_type;
            document.getElementById('conditionPlantType').textContent = plant.varieties;
            document.getElementById('conditionPlantCategory').textContent = plant.category;

            // Load existing growing conditions
            await loadGrowingConditions(plantId);

            // Show modal
            document.getElementById('growingConditionsModal').classList.remove('hidden');
        } catch (error) {
            console.error('Error managing growing conditions:', error);
            showNotification('Error loading growing conditions', 'error');
        }
    }

    async function loadGrowingConditions(plantId) {
        try {
            const response = await fetch(`${API_BASE}/growing-conditions/plant/${plantId}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                if (data.success && data.growing_condition) {
                    const condition = data.growing_condition;
                    populateGrowingConditionsForm(condition);
                } else {
                    clearGrowingConditionsForm();
                }
            } else {
                clearGrowingConditionsForm();
            }
        } catch (error) {
            console.error('Error loading growing conditions:', error);
            clearGrowingConditionsForm();
        }
    }

    function populateGrowingConditionsForm(condition) {
        document.getElementById('conditionId').value = condition.id;
        document.getElementById('conditionWaterAccess').value = condition.water_access || '';
        document.getElementById('conditionFertilizer').value = condition.fertilizer || '';
        document.getElementById('conditionLocation').value = condition.location || '';
        document.getElementById('conditionHealthStatus').value = condition.health_status || 'healthy';
        document.getElementById('conditionLastWatered').value = condition.last_watered || '';
        document.getElementById('conditionLastFertilized').value = condition.last_fertilized || '';
        document.getElementById('conditionCareNotes').value = condition.care_notes || '';
    }

    function clearGrowingConditionsForm() {
        document.getElementById('conditionId').value = '';
        document.getElementById('conditionWaterAccess').value = '';
        document.getElementById('conditionFertilizer').value = '';
        document.getElementById('conditionLocation').value = '';
        document.getElementById('conditionHealthStatus').value = 'healthy';
        document.getElementById('conditionLastWatered').value = '';
        document.getElementById('conditionLastFertilized').value = '';
        document.getElementById('conditionCareNotes').value = '';
    }

    function closeGrowingConditionsModal() {
        document.getElementById('growingConditionsModal').classList.add('hidden');
        clearGrowingConditionsForm();
    }

    // Setup growing conditions form submission
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('growingConditionsForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            await saveGrowingConditions();
        });
    });

    async function saveGrowingConditions() {
        const plantId = document.getElementById('conditionPlantId').value;
        const conditionId = document.getElementById('conditionId').value;
        
        const formData = {
            plant_id: plantId,
            water_access: document.getElementById('conditionWaterAccess').value || null,
            fertilizer: document.getElementById('conditionFertilizer').value || null,
            location: document.getElementById('conditionLocation').value || null,
            health_status: document.getElementById('conditionHealthStatus').value,
            last_watered: document.getElementById('conditionLastWatered').value || null,
            last_fertilized: document.getElementById('conditionLastFertilized').value || null,
            care_notes: document.getElementById('conditionCareNotes').value || null
        };

        try {
            let response;
            let url;
            let method;

            if (conditionId) {
                url = `${API_BASE}/growing-conditions/${conditionId}`;
                method = 'PUT';
            } else {
                url = `${API_BASE}/growing-conditions`;
                method = 'POST';
            }

            response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (data.success) {
                showNotification(conditionId ? 'Growing conditions updated successfully!' : 'Growing conditions added successfully!', 'success');
                closeGrowingConditionsModal();
                await loadSeedlingsFromAPI();
            } else {
                showNotification(data.message || 'Failed to save growing conditions', 'error');
            }
        } catch (error) {
            console.error('Error saving growing conditions:', error);
            showNotification('Error saving growing conditions', 'error');
        }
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
    window.manageGrowingConditions = manageGrowingConditions;
    window.closeGrowingConditionsModal = closeGrowingConditionsModal;

    // --- Export for Nursery Management ---
    function exportNurseryToCSV() {
        const headers = ['Seed Type','Varieties','Batch','Latest Height (inches)','Fertilizer','Last Progress'];
        const rows = seedlings.map(p => [
            `"${p.seed_type||''}"`,
            `"${p.varieties||''}"`,
            `"${p.batch_number||''}"`,
            formatInches(p.latest_height||0),
            `"${p.latest_fertilizer_type||''}"`,
            `"${p.last_progress_update||p.updated_at||''}"`
        ].join(','));
        const csv = [headers.join(','), ...rows].join('\n');
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `nursery_management_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showNotification('Export completed successfully!', 'success');
    }
    window.exportNurseryToCSV = exportNurseryToCSV;
</script>
@endpush 