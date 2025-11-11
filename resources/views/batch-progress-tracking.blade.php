@extends('layouts.admin')

@section('title', 'Batch Progress Tracking')

@push('styles')
<style>
    .metric-card { 
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%); 
        border: 1px solid #e5e7eb; 
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .metric-card:hover { 
        transform: translateY(-2px);
    }
    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;

    }
    .progress-ring {
        transform: rotate(-90deg);
    }
    .progress-ring-circle {
        transition: stroke-dasharray 0.35s;
        transform: rotate(0deg);
        transform-origin: 50% 50%;
    }
    .batch-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .batch-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .stage-badge {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
        border: 1px solid;
        white-space: nowrap;
        display: inline-block;
    }
    .stage-seed { background: #fef3c7; color: #92400e; border-color: #fbbf24; }
    .stage-germination { background: #ecfdf5; color: #065f46; border-color: #a7f3d0; }
    .stage-seedling { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
    .stage-young { background: #e0e7ff; color: #3730a3; border-color: #c7d2fe; }
    .stage-vigorous { background: #f3e8ff; color: #6b21a8; border-color: #d8b4fe; }
    .stage-grafting { background: #fce7f3; color: #be185d; border-color: #f9a8d4; }
    .stage-market { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .stage-overdue { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
    
    .progress-bar {
        height: 8px;
        border-radius: 4px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #34d399);
        border-radius: 4px;
        transition: width 0.5s ease;
    }
    
    
     .table-container {
         background: white;
         border-radius: 16px;
         border: 1px solid #e5e7eb;
         overflow: hidden;
         box-shadow: 0 1px 3px rgba(0,0,0,0.05);
         width: 100%;
     }
     
     .table-container.rounded-t-none {
         border-top-left-radius: 0;
         border-top-right-radius: 0;
     }
    .action-btn {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        border: 1px solid;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-update { background: #dbeafe; color: #1e40af; border-color: #93c5fd; }
    .btn-update:hover { background: #bfdbfe; }
    .btn-graft { background: #f3e8ff; color: #6b21a8; border-color: #d8b4fe; }
    .btn-graft:hover { background: #e9d5ff; }
     .btn-harvest { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
     .btn-harvest:hover { background: #bbf7d0; }
     
     .pagination-container {
         padding: 16px 24px;
         border-top: 1px solid #e5e7eb;
         background: #f9fafb;
     }
     
     .batch-image {
         width: 40px;
         height: 40px;
         border-radius: 8px;
         object-fit: cover;
         border: 2px solid #e5e7eb;
     }
     
     .batch-image-placeholder {
         width: 40px;
         height: 40px;
         border-radius: 8px;
         background: linear-gradient(135deg, #10b981, #34d399);
         display: flex;
         align-items: center;
         justify-content: center;
         color: white;
         font-weight: 600;
         font-size: 14px;
     }
     
     .notification-item {
         transition: all 0.2s ease;
     }
     
     .notification-item:hover {
         transform: translateY(-1px);
     }
     
     .batch-info-row {
         white-space: nowrap;
     }
     
     .date-row {
         white-space: nowrap;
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
                     <i class="fas fa-chart-line text-white text-2xl"></i>
                 </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Batch Progress Tracking</h1>
                    <p class="text-sm text-gray-600 mt-1">Monitor development progress of all batches with grafting and maturity alerts</p>
                </div>
            </div>
             <div class="flex items-center space-x-3">
                 <button onclick="showOverdueModal()" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors flex items-center">
                     <i class="fas fa-bell mr-2"></i>
                     <span>Notifications</span>
                     <span class="ml-2 bg-white text-emerald-600 text-xs px-2 py-1 rounded-full" id="overdue-count">0</span>
                 </button>
             </div>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="metric-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Active Batches</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1" id="total-batches">0</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-layer-group text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="metric-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ready for Grafting</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1" id="ready-grafting">0</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cut text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="metric-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ready for Market</p>
                    <p class="text-2xl font-bold text-green-600 mt-1" id="ready-market">0</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-store text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="metric-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Overdue Batches</p>
                    <p class="text-2xl font-bold text-red-600 mt-1" id="overdue-batches">0</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>


     <!-- Filters and Controls -->
     <div class="bg-white rounded-t-xl border border-gray-200 border-b-0 px-6 py-4 ">
         <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between space-y-4 sm:space-y-0">
             <!-- Search Section -->
             <div class="flex-1 max-w-xl">
                 <div class="relative">
                     <input type="text" 
                         id="search-input" 
                             placeholder="Search batches..." 
                             class="w-full md:w-4/5 pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 focus:outline-none">
                         <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                 </div>
             </div>
             
             <!-- Dropdown Filters - Right Side -->
             <div class="flex items-center space-x-3">
                 <select id="readiness-filter" class="px-4 py-2.5 border border-gray-300 rounded-xl text-sm">
                     <option value="all">All Batches</option>
                     <option value="grafting">Ready for Grafting</option>
                     <option value="market">Ready for Market</option>
                     <option value="overdue">Overdue</option>
                 </select>
                 <select id="seed-type-filter" class="px-4 py-2.5 border border-gray-300 rounded-xl text-sm">
                     <option value="">All Seed Types</option>
                 </select>
             </div>
         </div>
     </div>

     <!-- Batch Progress Table -->
     <div class="table-container rounded-t-none border-t-0">
        <div class="overflow-x-auto w-full">
            <table class="w-full min-w-full" style="table-layout: fixed; width: 100%;">
                <thead class="bg-gray-50 border-b border-gray-200 py-2">
                    <tr>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 25%;">Batch Info</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 15%;">Current Stage</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 15%;">Progress</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 25%;">Timeline</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody id="batch-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Loading State -->
                    <tr id="batchLoadingState">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-sm font-medium">Loading batch progress data...</p>
                        </td>
                    </tr>
                 </tbody>
             </table>
         </div>
         <div class="pagination-container">
             <div class="flex items-center justify-between">
                 <div class="text-sm text-gray-700">
                     Showing <span id="showing-start">0</span> to <span id="showing-end">0</span> of <span id="total-records">0</span> batches
                 </div>
                 <div class="flex items-center space-x-2">
                     <button class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed" id="prev-btn" onclick="changePage(-1)">
                         <i class="fas fa-chevron-left mr-1"></i>Previous
                     </button>
                     <div id="page-numbers" class="flex items-center space-x-1">
                         <!-- Page numbers will be populated here -->
                     </div>
                     <button class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed" id="next-btn" onclick="changePage(1)">
                         Next<i class="fas fa-chevron-right ml-1"></i>
                     </button>
                 </div>
             </div>
         </div>
     </div>

     <!-- Overdue & Ready to Graft Modal -->
     <div id="overdue-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
         <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl h-[80vh] overflow-hidden flex flex-col">
             <!-- Modal Header -->
             <div class="bg-gray-50 px-6 py-4 flex items-center justify-between flex-shrink-0 border-b border-gray-200">
                 <div class="flex items-center space-x-3">
                     <i class="fas fa-bell text-gray-700 text-2xl"></i>
                     <div>
                         <h2 class="text-xl font-bold text-gray-700">Batch Notifications</h2>
                         <p class="text-gray-700 text-sm">Overdue batches and plants ready for grafting</p>
                     </div>
                 </div>
                 <button onclick="closeOverdueModal()" class="text-gray-700 hover:text-gray-200 transition-colors">
                     <i class="fas fa-times text-2xl"></i>
                 </button>
             </div>

             <!-- Modal Content -->
             <div class="flex-1 overflow-y-auto">
                 <!-- Notifications List -->
                 <div class="p-6">
                     <div class="space-y-3" id="notifications-list">
                         <!-- Notifications will be populated here -->
                     </div>
                 </div>
             </div>

            <!-- Modal Footer -->
             <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between flex-shrink-0">
                 <div class="text-sm text-gray-600">
                     <i class="fas fa-info-circle mr-1"></i>
                     Click on any batch to view details or take action
                 </div>
                 <button type="button" onclick="markAllBatchNotificationsAsRead()" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">Mark all as read</button>
             </div>
         </div>
     </div>
 </div>

 <!-- Update Plant Details Modal (copied from maturity prediction for consistency) -->
 <div id="updatePlantModal" class="fixed top-0 right-0 z-50 w-full max-w-2xl h-screen bg-white shadow-2xl transition-transform translate-x-full hidden flex flex-col"
      tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true" onclick="closeUpdatePlantModal()">
     <!-- Header -->
     <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 z-10" onclick="event.stopPropagation()">
         <div class="flex items-center justify-between">
             <div class="flex items-center space-x-3">
                 <div class="flex items-center space-x-2">
                     <div>
                         <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                             <svg class="w-10 h-10 text-emerald-600 hover:text-emerald-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 30px; height: 30px;">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                             </svg>
                             Update Plant Details & Stock
                         </h3>
                         <p class="text-base text-gray-500 hover:text-gray-600 flex items-center">
                             Manage plant inventory and details
                         </p>
                     </div>
                 </div>
             </div>
             <button type="button" onclick="closeUpdatePlantModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                 </svg>
             </button>
         </div>
     </div>

     <!-- Content -->
     <div class="flex-1 overflow-y-auto p-4" onclick="event.stopPropagation()">
         <!-- Current Batch Information -->
         <div class="mb-6">
             <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
                 <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                     <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                     </svg>
                     Current Batch Information
                 </h4>
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-base">
                     <!-- Left: Plant Image filling the column -->
                     <div class="flex items-center justify-center">
                         <img id="modalPlantImage" src="" alt="Plant image"
                              class="w-full max-w-xs md:max-w-sm h-52 md:h-60 rounded-xl object-cover border border-gray-200 shadow-sm hidden"
                              onerror="this.classList.add('hidden')">
                     </div>

                     <!-- Right: Clean, ordered batch details -->
                     <div class="space-y-2 md:space-y-3">
                         <div class="flex justify-between">
                             <span class="text-gray-600">Batch:</span>
                             <span class="font-medium text-gray-900" id="modalBatchNumber">--</span>
                         </div>
                         <div class="flex justify-between">
                             <span class="text-gray-600">Plant Type:</span>
                             <span class="font-medium text-gray-900" id="modalPlantType">--</span>
                         </div>
                         <div class="flex justify-between">
                             <span class="text-gray-600">Current Stock:</span>
                             <span class="font-medium text-gray-900" id="modalCurrentStock">--</span>
                         </div>
                         <div class="flex justify-between">
                             <span class="text-gray-600">Height:</span>
                             <span class="font-medium text-gray-900" id="modalHeight">--</span>
                         </div>
                         <div class="flex justify-between">
                             <span class="text-gray-600">Fertilizer:</span>
                             <span class="font-medium text-gray-900" id="modalFertilizer">--</span>
                         </div>
                         <div class="flex justify-between">
                             <span class="text-gray-600">Soil:</span>
                             <span class="font-medium text-gray-900" id="modalSoil">--</span>
                         </div>
                     </div>
                 </div>
             </div>
         </div>

         <!-- Stock Management -->
         <div class="mb-8">
             <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                 <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                 </svg>
                 Stock Management
             </h4>
             <div class="space-y-4">
                 <!-- Dead Plants and Plant Status Row -->
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                     <!-- Dead Plants -->
                     <div>
                         <label class="block text-base font-medium text-gray-700 mb-2">Number of Dead Plants</label>
                         <input type="number" id="deadPlantsCount" min="0" max="999"
                                class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none"
                                placeholder="0">
                         <p class="text-sm text-gray-500 mt-1">Enter the number of plants that have died</p>
                     </div>

                     <!-- Plant Status -->
                     <div>
                         <label class="block text-base font-medium text-gray-700 mb-2">Plant Status</label>
                         <select id="plantStatus"
                                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors text-base">
                             <option value="available">Available</option>
                             <option value="not_available">Not Available</option>
                         </select>
                         <p class="text-sm text-gray-500 mt-1">Update the availability status of this plant</p>
                     </div>
                 </div>
             </div>
         </div>
     </div>

    <!-- Action Buttons -->
     <div class="flex-shrink-0 bg-white border-t border-gray-200 p-6" onclick="event.stopPropagation()">
         <div class="flex items-center justify-end space-x-3">
             <!-- Primary action: Update (green like Export Report) -->
             <button type="button" onclick="updatePlantDetails()"
                     class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm px-5 py-3 transition-all duration-200 shadow-lg hover:shadow-xl">
                 <i class="fas fa-save mr-2"></i>
                 Update Details
             </button>
             <!-- Secondary action: Close (outlined like Close button) -->
             <button type="button" onclick="closeUpdatePlantModal()"
                     class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors flex items-center space-x-2">
                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                 </svg>
                 <span>Close</span>
             </button>
         </div>
     </div>
 </div>
@endsection

@push('scripts')
<script>
     let batches = [];
     let progressRecords = [];
     let plants = [];
     let currentFilter = 'all';
     let currentSeedType = '';
     let searchTerm = '';
     let currentPage = 1;
     let itemsPerPage = 7;
     let filteredBatches = [];
     let currentBatchForUpdate = null;

     let alertAudioContext = null;
     let isRefreshing = false;

    document.addEventListener('DOMContentLoaded', async function() {
        await loadData();
        setupEventListeners();
        updateDisplay();

        // Refresh data and alert state every 30 seconds
        setInterval(async () => {
            if (isRefreshing) return;
            isRefreshing = true;
            try {
                await loadData();
                updateDisplay();
            } finally {
                isRefreshing = false;
            }
        }, 30000);
    });

     function getAlertStorageKey() {
         return 'batchReadinessAlerted_v1';
     }

     function loadAlertState() {
         try {
             const raw = localStorage.getItem(getAlertStorageKey());
             const parsed = raw ? JSON.parse(raw) : {};
             return (parsed && typeof parsed === 'object') ? parsed : {};
         } catch (e) {
             return {};
         }
     }

     function saveAlertState(state) {
         try {
             localStorage.setItem(getAlertStorageKey(), JSON.stringify(state || {}));
         } catch (e) {
             // ignore
         }
     }

     function ensureAlertAudioContext() {
         try {
             if (!alertAudioContext) {
                 const Ctx = window.AudioContext || window.webkitAudioContext;
                 if (Ctx) alertAudioContext = new Ctx();
             }
             if (alertAudioContext && alertAudioContext.state === 'suspended') {
                 alertAudioContext.resume().catch(() => {});
             }
         } catch (e) {
             // ignore
         }
     }

     function playAlertBeep() {
         try {
             ensureAlertAudioContext();
             if (!alertAudioContext || alertAudioContext.state !== 'running') return;

             const o = alertAudioContext.createOscillator();
             const g = alertAudioContext.createGain();
             o.type = 'sine';
             o.frequency.value = 880;
             g.gain.value = 0.001;
             o.connect(g);
             g.connect(alertAudioContext.destination);

             const now = alertAudioContext.currentTime;
             g.gain.setValueAtTime(0.001, now);
             g.gain.exponentialRampToValueAtTime(0.12, now + 0.01);
             g.gain.exponentialRampToValueAtTime(0.001, now + 0.25);
             o.start(now);
             o.stop(now + 0.27);
         } catch (e) {
             // ignore
         }
     }

     function vibrateAlert() {
         try {
             if (navigator && typeof navigator.vibrate === 'function') {
                 navigator.vibrate([200, 120, 200]);
             }
         } catch (e) {
             // ignore
         }
     }

     function showToast(message, variant, onDismiss) {
         const id = 'batchAlertToastContainer';
         let container = document.getElementById(id);
         if (!container) {
             container = document.createElement('div');
             container.id = id;
             container.className = 'fixed top-5 right-5 z-50 space-y-3';
             document.body.appendChild(container);
         }

         const el = document.createElement('div');
         const base = 'px-4 py-3 rounded-xl shadow-lg border text-sm font-medium flex items-start space-x-3';
         const color = variant === 'success'
             ? 'bg-emerald-600 text-white border-emerald-700'
             : variant === 'warning'
                 ? 'bg-amber-500 text-white border-amber-600'
                 : 'bg-blue-600 text-white border-blue-700';

         el.className = `${base} ${color} cursor-pointer`;
         el.innerHTML = `<div class="mt-0.5"><i class="fas fa-bell"></i></div><div class="flex-1">${message}</div><div class="ml-2 text-white/90">×</div>`;
         container.appendChild(el);

         // Persistent until clicked
         el.addEventListener('click', () => {
             try {
                 if (typeof onDismiss === 'function') onDismiss();
             } catch (e) {}

             try {
                 const intervalId = el.dataset && el.dataset.beepIntervalId ? Number(el.dataset.beepIntervalId) : null;
                 if (intervalId) {
                     clearInterval(intervalId);
                 }
             } catch (e) {}

             if (el && el.parentElement) el.parentElement.removeChild(el);
         });

         // Repeat a short beep until dismissed (limited)
         try {
             let count = 0;
             const intervalId = window.setInterval(() => {
                 if (!el.isConnected) {
                     clearInterval(intervalId);
                     return;
                 }
                 count += 1;
                 if (count > 4) {
                     clearInterval(intervalId);
                     return;
                 }
                 playAlertBeep();
             }, 3500);
             el.dataset.beepIntervalId = String(intervalId);
         } catch (e) {}
     }

     function markReadinessAlertDismissed(kind, batchNo) {
         try {
             const k = (kind || '').toString().trim().toLowerCase();
             const bn = (batchNo || '').toString().trim();
             if (!k || !bn) return;

             const state = loadAlertState();
             state.grafting = state.grafting || {};
             state.market = state.market || {};

             if (k === 'market') {
                 state.market[bn] = Date.now();
             } else {
                 state.grafting[bn] = Date.now();
             }

             saveAlertState(state);
         } catch (e) {
         }
     }

     function triggerReadinessAlert(kind, batch) {
         const batchNo = batch && batch.batch_number ? String(batch.batch_number) : '';
         const seed = batch && batch.seed_type ? String(batch.seed_type) : '';

         const title = 'Batch Alert';
         const variant = kind === 'grafting' ? 'warning' : 'success';
         const messageText = kind === 'market'
             ? `Batch ${batchNo} • ${seed} is ready for market`
             : `Batch ${batchNo} • ${seed} is ready for grafting`;
         const msg = `<div><div class="font-semibold">${title}</div><div class="text-white/90">${messageText}</div></div>`;

         playAlertBeep();
         vibrateAlert();
         showToast(msg, variant, () => markReadinessAlertDismissed(kind, batchNo));
     }

     function checkAndTriggerReadinessAlerts() {
         const state = loadAlertState();
         state.grafting = state.grafting || {};
         state.market = state.market || {};

         const now = Date.now();
         const readyGrafting = batches.filter(b => b.readiness === 'grafting');
         const readyMarket = batches.filter(b => b.readiness === 'market');

         readyGrafting.forEach(b => {
             const k = String(b.batch_number);
             if (!state.grafting[k]) {
                 triggerReadinessAlert('grafting', b);
                 state.grafting[k] = now;
             }
         });

         readyMarket.forEach(b => {
             const k = String(b.batch_number);
             if (!state.market[k]) {
                 triggerReadinessAlert('market', b);
                 state.market[k] = now;
             }
         });

         saveAlertState(state);
     }

     window.sendBatchAlert = function(kind, batchNumber, seedType) {
        ensureAlertAudioContext();
        const k = (kind || '').toString().trim().toLowerCase();
        const normalized = (k === 'maturity' || k === 'market') ? 'market' : 'grafting';
        triggerReadinessAlert(normalized, { batch_number: batchNumber || 'TEST', seed_type: seedType || '' });
    };

     window.sendTransplantAlert = function(batchNumber, seedType) {
         window.sendBatchAlert('grafting', batchNumber, seedType);
     };

     window.sendMaturityAlert = function(batchNumber, seedType) {
        window.sendBatchAlert('market', batchNumber, seedType);
    };

    // Unlock audio context on first user interaction (required by many browsers)
    document.addEventListener('pointerdown', () => {
        ensureAlertAudioContext();
    }, { once: true });

   async function loadData() {
       try {
           await Promise.all([
               loadPlants(),
               loadProgressRecords()
           ]);
           processBatchData();
       } catch (error) {
           console.error('Error loading data:', error);
       }
   }

     async function loadPlants() {
         try {
             const res = await fetch('/api/plants/all');
             const data = await res.json();
             plants = data.plants || [];
             console.log('Loaded plants:', plants.length, 'plants');
             console.log('Sample plant:', plants[0]);
         } catch (e) {
             console.error('Error loading plants:', e);
             plants = [];
         }
     }

    async function loadProgressRecords() {
        try {
            const response = await fetch('/api/plant-progress');
            if (response.ok) {
                const result = await response.json();
                progressRecords = result.progress?.data || result.progress || [];
            }
        } catch (error) {
            console.error('Error loading progress records:', error);
        }
    }

    function processBatchData() {
        // Group plants by batch number (exclude available, sold, and grafted status)
        const batchGroups = {};
        plants.forEach(plant => {
            const status = plant.status?.toLowerCase();
            if (plant.batch_number && status !== 'available' && status !== 'sold' && status !== 'grafted') {
                if (!batchGroups[plant.batch_number]) {
                    batchGroups[plant.batch_number] = [];
                }
                batchGroups[plant.batch_number].push(plant);
            }
        });

        // Process each batch
        batches = Object.keys(batchGroups).map(batchNumber => {
            const plantsInBatch = batchGroups[batchNumber];
            const plantIds = plantsInBatch.map(p => p.id);
            
            // Find latest record for this batch
            const batchRecords = progressRecords.filter(record => 
                plantIds.includes(record.plant_id)
            );
            
            const latestRecord = batchRecords.length > 0 ? 
                batchRecords.reduce((latest, current) => 
                    new Date(current.record_date) > new Date(latest.record_date) ? current : latest
                ) : null;

            const representativePlant = plantsInBatch[0];
            const parseDateFlexible = (value) => {
                try {
                    if (!value) return null;
                    const s = String(value).trim();
                    if (!s) return null;

                    // Common backend formats:
                    // - YYYY-MM-DD
                    // - YYYY-MM-DD HH:mm:ss
                    let iso = s;
                    if (/^\d{4}-\d{2}-\d{2}$/.test(s)) {
                        iso = `${s}T00:00:00`;
                    } else if (/^\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}(:\d{2})?/.test(s)) {
                        iso = s.replace(' ', 'T');
                    }

                    const d = new Date(iso);
                    if (!isNaN(d.getTime())) return d;

                    const d2 = new Date(s);
                    if (!isNaN(d2.getTime())) return d2;

                    return null;
                } catch (e) {
                    return null;
                }
            };

            const normalizeToDateOnly = (d) => {
                try {
                    if (!d || !(d instanceof Date) || isNaN(d.getTime())) return null;
                    return new Date(d.getFullYear(), d.getMonth(), d.getDate());
                } catch (e) {
                    return null;
                }
            };

            const plantedRaw = parseDateFlexible(representativePlant.date_planted);
            const expectedRaw = parseDateFlexible(representativePlant.expected_date);
            const todayRaw = new Date();

            const planted = normalizeToDateOnly(plantedRaw);
            const expected = normalizeToDateOnly(expectedRaw);
            const today = normalizeToDateOnly(todayRaw) || todayRaw;
            
             // Calculate progress
             let progress = 0;
             let ageWeeks = 0;
             let daysRemaining = 0;
             let actualOverdueDays = 0;

             if (planted) {
                 const ageDays = Math.max(0, Math.floor((today - planted) / (1000*60*60*24)));
                 ageWeeks = Math.max(1, Math.ceil(ageDays / 7));
             }
             
             if (planted && expected) {
                 const totalDays = Math.max(1, Math.floor((expected - planted) / (1000*60*60*24)));
                 const ageDays = Math.max(0, Math.floor((today - planted) / (1000*60*60*24)));
                 progress = Math.min(100, Math.max(0, Math.round((ageDays / totalDays) * 100)));
                 daysRemaining = Math.max(0, Math.ceil((expected - today) / (1000*60*60*24)));

                 // Keep for display only; readiness no longer depends on being past expected date
                 if (today > expected) {
                     actualOverdueDays = Math.ceil((today - expected) / (1000*60*60*24));
                 }
             }

            // Determine current stage and readiness
            const stage = getCurrentStage(representativePlant.seed_type, ageWeeks);
            const isReadyToSell = !!representativePlant.ready_to_sell;
            const readiness = getReadinessStatus(representativePlant.seed_type, ageWeeks, progress, stage, daysRemaining, actualOverdueDays, !!expected, isReadyToSell);

             return {
                 batch_number: batchNumber,
                 seed_type: representativePlant.seed_type,
                 varieties: representativePlant.varieties,
                 plant_count: plantsInBatch.length,
                 stock_quantity: representativePlant.stock || 0,
                 date_planted: planted,
                 expected_date: expected,
                 latest_record: latestRecord,
                 progress: progress,
                 age_weeks: ageWeeks,
                 days_remaining: daysRemaining,
                 actual_overdue_days: actualOverdueDays,
                 current_stage: stage,
                 readiness: readiness,
                 status: representativePlant.status || 'Available'
             };
        });

        // Sort batches by batch number
        batches.sort((a, b) => String(a.batch_number).localeCompare(String(b.batch_number)));
        
        // Populate seed type filter
        populateSeedTypeFilter();
    }

    function getCurrentStage(seedType, ageWeeks) {
        const stageMap = {
            mango: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 23:'Stem Thickening', 30:'Grafting Ready', 35:'Post-Graft Development', 39:'Market Preparation', 42:'Market Ready', 47:'Over-Matured'},
            avocado: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 21:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
            cacao: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
            langka: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 23:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
            dalandan: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 19:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'},
            rambutan: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
            lanzones: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 22:'Stem Thickening', 28:'Grafting Ready', 33:'Post-Graft Development', 37:'Market Preparation', 40:'Market Ready', 45:'Over-Matured'},
            durian: {1:'Seed Preparation', 2:'Germination', 5:'Cotyledon Stage', 8:'First True Leaves', 10:'Seedling Establishment', 13:'Vegetative Growth', 23:'Stem Thickening', 30:'Grafting Ready', 35:'Post-Graft Development', 39:'Market Preparation', 42:'Market Ready', 47:'Over-Matured'},
            pomelo: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 21:'Stem Thickening', 26:'Grafting Ready', 31:'Post-Graft Development', 35:'Market Preparation', 38:'Market Ready', 43:'Over-Matured'},
            guava: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 20:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'},
            calamansi: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 19:'Stem Thickening', 22:'Grafting Ready', 27:'Post-Graft Development', 31:'Market Preparation', 34:'Market Ready', 39:'Over-Matured'},
            lemon: {1:'Seed Preparation', 2:'Germination', 4:'Cotyledon Stage', 6:'First True Leaves', 9:'Seedling Establishment', 12:'Vegetative Growth', 20:'Stem Thickening', 24:'Grafting Ready', 29:'Post-Graft Development', 33:'Market Preparation', 36:'Market Ready', 41:'Over-Matured'}
        };
        
        const m = (seedType || '').toString().trim().toLowerCase();
        const stages = stageMap[m] || stageMap.mango;
        const weeks = Object.keys(stages).map(Number).sort((a, b) => a - b);
        
        let currentStage = stages[weeks[0]];
        for (const w of weeks) {
            if (ageWeeks >= w) {
                currentStage = stages[w];
            } else {
                break;
            }
        }
        
        return currentStage;
    }

    function getReadinessStatus(seedType, ageWeeks, progress, currentStage, daysRemaining, actualOverdueDays, hasExpectedDate, isReadyToSell) {
        // Use current stage to detect overdue first (over-matured)
        if (currentStage) {
            const stage = currentStage.toLowerCase();
            if (stage.includes('over-matured') || stage.includes('over-mature')) {
                return 'overdue';
            }
        }

        // If prediction / backend says ready-to-sell, treat as market
        if (isReadyToSell) return 'market';

        // If expected date is reached, this is Ready to Sell / Market
        if (hasExpectedDate && Number(daysRemaining) === 0) return 'market';
        
        // Use current stage from dataset to determine readiness (more accurate than hardcoded weeks)
        if (currentStage) {
            const stage = currentStage.toLowerCase();
            
            // Check for market readiness stages (from dataset)
            if (stage.includes('market ready') || stage.includes('market preparation')) {
                return 'market';
            }
            
            // Check for grafting readiness stages (from dataset)
            if (stage.includes('grafting ready') || stage.includes('post-graft development')) {
                return 'grafting';
            }
        }
    
        // Fallback: Use week-based thresholds from getCurrentStage mapping (which matches dataset)
        const type = (seedType || '').toString().toLowerCase();
        const stageMap = {
            mango: {30:'Grafting Ready', 42:'Market Ready', 47:'Over-Matured'},
            avocado: {28:'Grafting Ready', 40:'Market Ready', 45:'Over-Matured'},
            cacao: {26:'Grafting Ready', 38:'Market Ready', 43:'Over-Matured'},
            durian: {30:'Grafting Ready', 42:'Market Ready', 47:'Over-Matured'},
            lanzones: {28:'Grafting Ready', 40:'Market Ready', 45:'Over-Matured'},
            rambutan: {26:'Grafting Ready', 38:'Market Ready', 43:'Over-Matured'},
            pomelo: {26:'Grafting Ready', 38:'Market Ready', 43:'Over-Matured'},
            guava: {24:'Grafting Ready', 36:'Market Ready', 41:'Over-Matured'},
            calamansi: {22:'Grafting Ready', 34:'Market Ready', 39:'Over-Matured'},
            lemon: {24:'Grafting Ready', 36:'Market Ready', 41:'Over-Matured'},
            dalandan: {24:'Grafting Ready', 36:'Market Ready', 41:'Over-Matured'},
            langka: {28:'Grafting Ready', 40:'Market Ready', 45:'Over-Matured'}
        };
        
        const thresholds = stageMap[type] || stageMap.mango;
        const graftWeek = parseInt(Object.keys(thresholds).find(w => thresholds[w] === 'Grafting Ready') || '30');
        const marketWeek = parseInt(Object.keys(thresholds).find(w => thresholds[w] === 'Market Ready') || '42');
        const overdueWeek = parseInt(Object.keys(thresholds).find(w => thresholds[w] === 'Over-Matured') || '999');
        
        if (ageWeeks >= overdueWeek) return 'overdue';
        if (ageWeeks >= marketWeek) return 'market';
        if (ageWeeks >= graftWeek) return 'grafting';
        return 'growing';
    }

    function getBatchStatusText(batch) {
        const r = (batch && batch.readiness) ? String(batch.readiness) : '';
        if (r === 'overdue') return 'Overdue';
        if (r === 'market') return 'Ready to Sell';
        if (r === 'grafting') return 'Grafting Ready';
        return 'Not Ready to Sell';
    }

    function getBatchStatusBadgeClass(batch) {
        const r = (batch && batch.readiness) ? String(batch.readiness) : '';
        if (r === 'overdue') return 'bg-red-100 text-red-800 border-red-200';
        if (r === 'market') return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        if (r === 'grafting') return 'bg-purple-100 text-purple-800 border-purple-200';
        return 'bg-gray-100 text-gray-700 border-gray-200';
    }

    function getStageClass(stage) {
        const stageMap = {
            'Seed Preparation': 'stage-seed',
            'Germination': 'stage-germination',
            'Early Seedling': 'stage-seedling',
            'Seedling Development': 'stage-seedling',
            'Young Plant': 'stage-young',
            'Vigorous Growth': 'stage-vigorous',
            'Pre-Grafting Stage': 'stage-grafting',
            'Grafting Ready': 'stage-grafting',
            'Pre-Market Preparation': 'stage-market',
            'Market Ready': 'stage-market',
            'Over-Matured': 'stage-overdue'
        };
        return stageMap[stage] || 'stage-seed';
    }

    function populateSeedTypeFilter() {
        const select = document.getElementById('seed-type-filter');
        const seedTypes = [...new Set(batches.map(b => b.seed_type))].sort();
        
        select.innerHTML = '<option value="">All Seed Types</option>';
        seedTypes.forEach(type => {
            const option = document.createElement('option');
            option.value = type;
            option.textContent = type;
            select.appendChild(option);
        });
    }

     function setupEventListeners() {
         // Readiness filter dropdown
         document.getElementById('readiness-filter').addEventListener('change', function() {
             currentFilter = this.value;
             updateDisplay();
         });

         // Seed type filter
         document.getElementById('seed-type-filter').addEventListener('change', function() {
             currentSeedType = this.value;
             updateDisplay();
         });

         // Search input
         document.getElementById('search-input').addEventListener('input', function() {
             searchTerm = this.value.toLowerCase();
             updateDisplay();
         });
     }

     function updateDisplay() {
        currentPage = 1; // Reset to first page when filters change
        updateMetrics();
        updateBatchTable();
        updateNotifications();
    }

     function updateMetrics() {
         const totalBatches = batches.length;
         const readyGrafting = batches.filter(b => b.readiness === 'grafting').length;
         const readyMarket = batches.filter(b => b.readiness === 'market').length;
         const overdue = batches.filter(b => b.readiness === 'overdue').length;

         document.getElementById('total-batches').textContent = totalBatches;
         document.getElementById('ready-grafting').textContent = readyGrafting;
         document.getElementById('ready-market').textContent = readyMarket;
         document.getElementById('overdue-batches').textContent = overdue;
     }


     function updateBatchTable() {
         const tbody = document.getElementById('batch-table-body');
         filteredBatches = batches;

        // Apply filters
        if (currentFilter !== 'all') {
            filteredBatches = filteredBatches.filter(b => b.readiness === currentFilter);
        }

        if (currentSeedType) {
            filteredBatches = filteredBatches.filter(b => b.seed_type === currentSeedType);
        }

        if (searchTerm) {
            filteredBatches = filteredBatches.filter(b => 
                b.batch_number.toLowerCase().includes(searchTerm) ||
                b.seed_type.toLowerCase().includes(searchTerm) ||
                b.current_stage.toLowerCase().includes(searchTerm)
            );
        }

         if (filteredBatches.length === 0) {
             tbody.innerHTML = `
                 <tr>
                     <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                         <i class="fas fa-seedling text-4xl mb-4 opacity-50"></i>
                         <p class="text-lg font-medium">No batches found</p>
                         <p class="text-sm">Try adjusting your filters or search criteria</p>
                     </td>
                 </tr>
             `;
             updatePagination(0, 0);
             return;
         }

         // Calculate pagination
         const totalItems = filteredBatches.length;
         const totalPages = Math.ceil(totalItems / itemsPerPage);
         const startIndex = (currentPage - 1) * itemsPerPage;
         const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
         const paginatedBatches = filteredBatches.slice(startIndex, endIndex);

         tbody.innerHTML = paginatedBatches.map(batch => `
            <tr class="hover:bg-gray-50 transition-colors">
                 <td class="px-6 py-4">
                     <div class="flex items-center">
                         <div class="mr-3">
                             ${getBatchImageElement(batch.seed_type, batch.batch_number)}
                         </div>
                        <div>
                            <div class="font-semibold text-gray-900">Batch ${batch.batch_number}</div>
                            <div class="text-sm text-gray-600 batch-info-row">${batch.seed_type} • ${batch.stock_quantity} plants</div>
                            ${batch.varieties ? `<div class="text-xs text-gray-500">${batch.varieties}</div>` : ''}
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-center">
                        <span class="stage-badge ${getStageClass(batch.current_stage)}">${batch.current_stage}</span>
                    </div>
                    <div class="text-gray-900 mt-1 text-xs text-center">Week ${batch.age_weeks}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="flex-1">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: ${batch.progress}%"></div>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-gray-700">${batch.progress}%</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-center text-sm">
                        <div class="text-gray-900 font-medium">
                            ${batch.days_remaining > 0 ? `${batch.days_remaining} days remaining` : 'Expected date reached'}
                        </div>
                        <div class="text-gray-500 date-row">
                            ${batch.date_planted ? formatDate(batch.date_planted) : 'No plant date'} → 
                            ${batch.expected_date ? formatDate(batch.expected_date) : 'No expected date'}
                        </div>
                    </div>
                </td>
                 <td class="px-6 py-4">
                     <div class="flex flex-col items-center space-y-2">
                         <div class="flex items-center space-x-2">
                             <button onclick="openUpdatePlantModal('${batch.batch_number}')" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
                                 <i class="fas fa-edit mr-1"></i>
                                 Update
                             </button>
                             ${batch.readiness === 'grafting' ? `
                                 <button onclick="markAsGrafted('${batch.batch_number}')" class="action-btn btn-graft">
                                     <i class="fas fa-cut mr-1"></i>Graft
                                 </button>
                             ` : ''}
                         </div>
                     </div>
                 </td>
            </tr>
        `).join('');
         
         updatePagination(totalItems, totalPages);
     }

     function updatePagination(totalItems, totalPages) {
         const showingStart = totalItems === 0 ? 0 : (currentPage - 1) * itemsPerPage + 1;
         const showingEnd = Math.min(currentPage * itemsPerPage, totalItems);
         
         document.getElementById('showing-start').textContent = showingStart;
         document.getElementById('showing-end').textContent = showingEnd;
         document.getElementById('total-records').textContent = totalItems;
         
         const prevBtn = document.getElementById('prev-btn');
         const nextBtn = document.getElementById('next-btn');
         const pageNumbers = document.getElementById('page-numbers');
         
         prevBtn.disabled = currentPage === 1;
         nextBtn.disabled = currentPage === totalPages || totalPages === 0;
         
         // Generate page numbers
         let pageNumbersHtml = '';
         
         for (let i = 1; i <= totalPages; i++) {
             const isActive = i === currentPage;
             pageNumbersHtml += `
                 <button onclick="goToPage(${i})" class="px-3 py-1 text-sm border rounded-md ${
                     isActive 
                         ? 'bg-emerald-600 border-emerald-600 text-white' 
                         : 'border-gray-300 hover:bg-gray-100'
                 }">
                     ${i}
                 </button>
             `;
         }
         
         pageNumbers.innerHTML = pageNumbersHtml;
     }

     function changePage(direction) {
         const totalPages = Math.ceil(filteredBatches.length / itemsPerPage);
         const newPage = currentPage + direction;
         
         if (newPage >= 1 && newPage <= totalPages) {
             currentPage = newPage;
             updateBatchTable();
         }
     }

     function goToPage(page) {
         const totalPages = Math.ceil(filteredBatches.length / itemsPerPage);
         
         if (page >= 1 && page <= totalPages) {
             currentPage = page;
             updateBatchTable();
         }
     }

    function updateNotifications() {
        const graftingBatches = batches.filter(b => b.readiness === 'grafting');
        const marketBatches = batches.filter(b => b.readiness === 'market');
        const overdueBatches = batches.filter(b => b.readiness === 'overdue');
        const allNotifications = [...overdueBatches, ...graftingBatches, ...marketBatches];
        const unread = filterUnreadBatchNotifications(allNotifications);
        const totalAlerts = unread.length;

        // Update header overdue count
        document.getElementById('overdue-count').textContent = totalAlerts;

        // Update sidebar notification count circle
        const alertCountEl = document.getElementById('batch-alerts-count');
        
        if (alertCountEl) {
            alertCountEl.textContent = totalAlerts;
        }
        
        // Update localStorage for persistence across page navigations
        localStorage.setItem('batchNotificationCount', totalAlerts);
    }

    // Action functions for notification buttons
    async function markAsGrafted(batchNumber) {
        if (confirm(`Are you sure you want to mark batch ${batchNumber} as grafted?`)) {
            try {
                const response = await fetch(`/api/plants/batch/${batchNumber}/mark-as-grafted`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    alert(`✅ ${data.message}`);
                    
                    // Refresh the data to update the display
                    loadBatchData();
                    
                    // Close the modal
                    closeOverdueModal();
                } else {
                    alert(`❌ Error: ${data.message}`);
                }
            } catch (error) {
                console.error('Error marking batch as grafted:', error);
                alert('❌ Failed to mark batch as grafted. Please try again.');
            }
        }
    }

    async function markAsSold(batchNumber) {
        if (confirm(`Are you sure you want to mark batch ${batchNumber} as sold?`)) {
            try {
                const response = await fetch(`/api/plants/batch/${batchNumber}/mark-as-sold`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    alert(`✅ ${data.message}`);
                    
                    // Refresh the data to update the display
                    loadBatchData();
                    
                    // Close the modal
                    closeOverdueModal();
                } else {
                    alert(`❌ Error: ${data.message}`);
                }
            } catch (error) {
                console.error('Error marking batch as sold:', error);
                alert('❌ Failed to mark batch as sold. Please try again.');
            }
        }
    }

    // -------------------------
    // Update Plant Details Modal
    // -------------------------

    function openUpdatePlantModal(batchNumber) {
        const modal = document.getElementById('updatePlantModal');
        if (!modal) return;

        const selectedBatch = batches.find(b => b.batch_number === batchNumber);
        if (!selectedBatch) {
            alert('Selected batch not found');
            return;
        }
        currentBatchForUpdate = selectedBatch;

        // Representative plant for soil/image
        const repPlant = plants.find(p => p.batch_number === batchNumber) || null;

        const modalBatchNumber = document.getElementById('modalBatchNumber');
        const modalPlantType = document.getElementById('modalPlantType');
        const modalCurrentStock = document.getElementById('modalCurrentStock');
        const modalHeight = document.getElementById('modalHeight');
        const modalFertilizer = document.getElementById('modalFertilizer');
        const modalSoil = document.getElementById('modalSoil');
        const modalPlantImage = document.getElementById('modalPlantImage');

        if (modalBatchNumber) modalBatchNumber.textContent = selectedBatch.batch_number;
        if (modalPlantType) modalPlantType.textContent = selectedBatch.seed_type;
        if (modalCurrentStock) modalCurrentStock.textContent = selectedBatch.stock_quantity ?? selectedBatch.plant_count ?? 0;

        if (modalHeight) {
            modalHeight.textContent =
                selectedBatch.latest_record && selectedBatch.latest_record.height != null
                    ? `${formatInches(selectedBatch.latest_record.height)} inches`
                    : '--';
        }
        if (modalFertilizer) {
            modalFertilizer.textContent = selectedBatch.latest_record?.fertilizer_type || 'None';
        }
        if (modalSoil) {
            modalSoil.textContent = repPlant && repPlant.soil_type ? repPlant.soil_type : '--';
        }

        // Pre-fill form fields
        const updateHeight = document.getElementById('updateHeight');
        const updateFertilizer = document.getElementById('updateFertilizer');
        const updateSoilType = document.getElementById('updateSoilType');
        const plantStatus = document.getElementById('plantStatus');

        if (updateHeight) updateHeight.value = selectedBatch.latest_record?.height || '';
        if (updateFertilizer) updateFertilizer.value = selectedBatch.latest_record?.fertilizer_type || '';
        if (updateSoilType) updateSoilType.value = repPlant && repPlant.soil_type ? repPlant.soil_type : '';

        // Plant image from representative plant
        try {
            if (modalPlantImage) {
                const path = String(repPlant?.image || '');
                if (path) {
                    const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`;
                    modalPlantImage.src = src;
                    modalPlantImage.classList.remove('hidden');
                } else {
                    modalPlantImage.classList.add('hidden');
                }
            }
        } catch (e) {
            console.error('Error setting modal plant image:', e);
        }

        if (plantStatus) {
            const normalizeStatus = (s) => (s || '').toString().trim().toLowerCase().replace(/\s+/g, '_');
            const mapped = normalizeStatus(selectedBatch.status);
            plantStatus.value = mapped === 'not_available' || mapped === 'available' ? mapped : 'available';
        }

        // Show modal with sliding animation
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('translate-x-full');
            modal.classList.add('translate-x-0');
        }, 10);
    }

    function closeUpdatePlantModal() {
        const modal = document.getElementById('updatePlantModal');
        if (!modal) return;

        modal.classList.remove('translate-x-0');
        modal.classList.add('translate-x-full');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);

        currentBatchForUpdate = null;
        const formFields = ['deadPlantsCount', 'plantStatus', 'updateHeight', 'updateFertilizer', 'updateSoilType', 'updateNotes'];
        formFields.forEach(id => {
            const field = document.getElementById(id);
            if (field) field.value = '';
        });
    }

    async function updatePlantDetails() {
        if (!currentBatchForUpdate) {
            alert('No batch selected for update');
            return;
        }

        const selectedBatch = currentBatchForUpdate;

        const deadPlantsCount = parseInt(document.getElementById('deadPlantsCount')?.value || 0, 10);
        const plantStatus = document.getElementById('plantStatus')?.value || 'available';
        const updateHeight = parseFloat(document.getElementById('updateHeight')?.value || 0);
        const updateFertilizer = document.getElementById('updateFertilizer')?.value || '';
        const updateSoilType = document.getElementById('updateSoilType')?.value || '';
        const updateNotes = document.getElementById('updateNotes')?.value || '';

        if (deadPlantsCount < 0) {
            alert('Dead plants count cannot be negative');
            return;
        }
        if (deadPlantsCount > selectedBatch.stock_quantity) {
            alert('Dead plants count cannot exceed current stock');
            return;
        }

        try {
            const updateData = {
                batch_number: selectedBatch.batch_number,
                dead_plants_count: deadPlantsCount,
                plant_status: plantStatus,
                height: updateHeight,
                fertilizer_type: updateFertilizer,
                soil_type: updateSoilType,
                notes: updateNotes
            };

            const updateButton = document.querySelector('button[onclick="updatePlantDetails()"]');
            let originalText = '';
            if (updateButton) {
                originalText = updateButton.innerHTML;
                updateButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
                updateButton.disabled = true;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch('/api/plants/update-batch', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(updateData)
            });

            if (response.ok) {
                const result = await response.json();
                console.log('Update success:', result);
                alert('Plant details updated successfully!');

                await loadData();
                updateDisplay();
                closeUpdatePlantModal();
            } else {
                const errorData = await response.json();
                alert('Update failed: ' + (errorData.message || 'Unknown error'));
            }

            if (updateButton) {
                updateButton.innerHTML = originalText || '<i class="fas fa-save mr-2"></i>Update Details';
                updateButton.disabled = false;
            }
        } catch (error) {
            console.error('Error updating plant details:', error);
            alert('Error updating plant details: ' + error.message);
        }
    }

     function formatInches(value) {
         const num = Number(value);
         if (!Number.isFinite(num)) {
             return '0.00';
         }
         // Heights are already provided in inches; simply format.
         return num.toFixed(2);
     }

     function formatDate(date) {
         if (!date) return '';
         const d = new Date(date);
         if (isNaN(d.getTime())) return '';
         
         // Format as MM/DD/YYYY (e.g., 01/01/2026)
         const month = String(d.getMonth() + 1).padStart(2, '0');
         const day = String(d.getDate()).padStart(2, '0');
         const year = d.getFullYear();
         
         return `${month}/${day}/${year}`;
     }

     function getBatchImageElement(seedType, batchNumber) {
         // Find the representative plant for this batch
         const plant = plants.find(p => p.batch_number === batchNumber);
         
         console.log('Looking for batch:', batchNumber, 'Found plant:', plant);
         
         if (plant && plant.image) {
             // Use the same logic as nursery management for image paths
             const path = String(plant.image || '');
             const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`;
             
             console.log('Using plant image:', src);
             return `<img src="${src}" alt="${seedType} - Batch ${batchNumber}" class="batch-image" onerror="console.log('Image failed to load:', '${src}'); this.style.display='none'; this.nextElementSibling.style.display='flex';">
                     <div class="batch-image-placeholder" style="display:none;">${(seedType || 'B').charAt(0).toUpperCase()}</div>`;
         } else {
             // Fallback to seed type images from the images folder if no plant image available
             const seedImages = {
                 'mango': '/images/mango_1.jpg',
                 'avocado': '/images/avocado_1.jpg',
                 'cacao': '/images/cacao_1.jpg',
                 'langka': '/images/langka_1.jpg',
                 'dalandan': '/images/dalandan_1.jpg',
                 'rambutan': '/images/rambutan_1.jpg',
                 'lanzones': '/images/lanzones_1.jpg',
                 'durian': '/images/durian_1.jpg',
                 'pomelo': '/images/pomelo_1.jpg',
                 'guava': '/images/guava_1.jpeg',
                 'calamansi': '/images/calamansi_1.jpg',
                 'lemon': '/images/lemon_1.jpeg'
             };
             
             const seedType_lower = (seedType || '').toLowerCase();
             const fallbackImage = seedImages[seedType_lower];
             
             console.log('Using fallback image for', seedType_lower, ':', fallbackImage);
             
             if (fallbackImage) {
                 return `<img src="${fallbackImage}" alt="${seedType}" class="batch-image" onerror="console.log('Fallback image failed:', '${fallbackImage}'); this.style.display='none'; this.nextElementSibling.style.display='flex';">
                         <div class="batch-image-placeholder" style="display:none;">${(seedType || 'B').charAt(0).toUpperCase()}</div>`;
             } else {
                 console.log('No image found, using placeholder for:', seedType);
                 return `<div class="batch-image-placeholder">${(seedType || 'B').charAt(0).toUpperCase()}</div>`;
             }
         }
     }

     function filterByReadiness(readiness) {
         currentFilter = readiness;
         currentPage = 1; // Reset to first page
         document.getElementById('readiness-filter').value = readiness;
         updateDisplay();
     }

    async function refreshData() {
        const refreshBtn = document.querySelector('button[onclick="refreshData()"]');
        const originalText = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Refreshing...';
        refreshBtn.disabled = true;

        try {
            await loadData();
            updateDisplay();
        } catch (error) {
            console.error('Error refreshing data:', error);
        } finally {
            refreshBtn.innerHTML = originalText;
            refreshBtn.disabled = false;
        }
    }

    function exportBatchData() {
        const csvContent = generateCSV();
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `batch_progress_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function generateCSV() {
        const headers = ['Batch Number', 'Seed Type', 'Varieties', 'Plant Count', 'Current Stage', 'Progress %', 'Age (Weeks)', 'Days Remaining', 'Latest Height (inches)', 'Date Planted', 'Expected Date', 'Readiness Status'];
        
        const rows = batches.map(batch => [
            batch.batch_number,
            batch.seed_type,
            batch.varieties || '',
            batch.stock_quantity,
            batch.current_stage,
            batch.progress,
            batch.age_weeks,
            batch.days_remaining,
            batch.latest_record ? formatInches(batch.latest_record.height || 0) : '',
            batch.date_planted ? formatDate(batch.date_planted) : '',
            batch.expected_date ? formatDate(batch.expected_date) : '',
            batch.readiness
        ]);

        return [headers, ...rows].map(row => 
            row.map(field => `"${String(field).replace(/"/g, '""')}"`).join(',')
        ).join('\n');
    }

     // Modal Functions
     function showOverdueModal() {
         const modal = document.getElementById('overdue-modal');
         modal.classList.remove('hidden');
         populateModalData();
         document.body.style.overflow = 'hidden';
     }

     function closeOverdueModal() {
         const modal = document.getElementById('overdue-modal');
         modal.classList.add('hidden');
         document.body.style.overflow = 'auto';
     }

     function populateModalData() {
         const overdueBatches = batches.filter(b => b.readiness === 'overdue');
         const graftingBatches = batches.filter(b => b.readiness === 'grafting');
         const marketBatches = batches.filter(b => b.readiness === 'market');
         const allNotifications = [...overdueBatches, ...graftingBatches, ...marketBatches];
         const dismissed = loadBatchNotificationsDismissed();

         // Populate combined notifications list
         const notificationsList = document.getElementById('notifications-list');
         if (allNotifications.length === 0) {
             notificationsList.innerHTML = `
                 <div class="mb-20 text-center py-12 text-gray-500">
                     <i class="fas fa-check-circle text-4xl mb-4 text-green-500"></i>
                     <p class="text-lg font-medium">No notifications</p>
                     <p class="text-sm">All batches are on track.</p>
                 </div>
             `;
         } else {
             notificationsList.innerHTML = allNotifications.map(batch => {
                 const bn = (batch && batch.batch_number) ? String(batch.batch_number) : '';
                 const r = (batch && batch.readiness) ? String(batch.readiness) : '';
                 const isRead = !!(bn && r && dismissed && dismissed[bn] === r);
                 return createNotificationItem(batch, isRead);
             }).join('');
         }
     }


     function createNotificationItem(batch, isRead) {
         const r = (batch && batch.readiness) ? String(batch.readiness) : '';
         const isOverdue = r === 'overdue';
         const isMarket = r === 'market';

         const statusColor = isOverdue ? 'text-red-600' : (isMarket ? 'text-emerald-600' : 'text-purple-600');
         const statusIcon = isOverdue ? 'fas fa-clock' : (isMarket ? 'fas fa-store' : 'fas fa-cut');
         const statusText = isOverdue ? 'Overdue' : (isMarket ? 'Ready to Sell' : 'Grafting Ready');
         const statusMessage = isOverdue ? `${batch.actual_overdue_days} days overdue` : (isMarket ? 'Ready for selling' : 'Ready for grafting process');
         const readStyle = isRead ? ' opacity-60' : '';
         
         return `
             <div class="notification-item bg-white border-b border-gray-200 p-5 hover:bg-gray-50 transition-all${readStyle}">
                 <div class="flex items-start justify-between gap-4">
                     <!-- Left Section: Batch Info -->
                     <div class="flex items-start space-x-4 flex-1 min-w-0">
                         <div class="flex-shrink-0">
                             ${getBatchImageElement(batch.seed_type, batch.batch_number)}
                         </div>
                         <div class="flex-1 min-w-0">
                             <h3 class="font-semibold text-gray-900 text-base mb-1">Batch ${batch.batch_number}</h3>
                             <p class="text-sm text-gray-700 mb-1 batch-info-row">${batch.seed_type} • ${batch.stock_quantity} plants</p>
                             <p class="text-xs text-gray-500">${batch.varieties}</p>
                         </div>
                     </div>
                     
                     <!-- Right Section: Status & Actions -->
                     <div class="flex flex-col items-end space-y-3 flex-shrink-0">
                         <!-- Status Badge -->
                         <div class="flex items-center ${statusColor}">
                             <i class="${statusIcon} mr-2 text-sm"></i>
                             <span class="font-medium text-sm">${statusText}</span>
                         </div>
                         
                         <!-- Status Message -->
                         <p class="text-xs text-gray-600 text-right whitespace-nowrap">${statusMessage}</p>
                     </div>
                 </div>
             </div>
         `;
     }

    function loadBatchNotificationsDismissed() {
        try {
            const raw = localStorage.getItem('batchNotificationsDismissed_v1');
            const parsed = raw ? JSON.parse(raw) : {};
            return (parsed && typeof parsed === 'object') ? parsed : {};
        } catch (e) {
            return {};
        }
    }

    function saveBatchNotificationsDismissed(map) {
        try {
            localStorage.setItem('batchNotificationsDismissed_v1', JSON.stringify(map || {}));
        } catch (e) {
        }
    }

    function filterUnreadBatchNotifications(list) {
        const dismissed = loadBatchNotificationsDismissed();
        return (Array.isArray(list) ? list : []).filter(b => {
            const bn = (b && b.batch_number) ? String(b.batch_number) : '';
            const r = (b && b.readiness) ? String(b.readiness) : '';
            return !(bn && dismissed[bn] && dismissed[bn] === r);
        });
    }

    function markAllBatchNotificationsAsRead() {
        const dismissed = loadBatchNotificationsDismissed();

        const overdueBatches = batches.filter(b => b.readiness === 'overdue');
        const graftingBatches = batches.filter(b => b.readiness === 'grafting');
        const marketBatches = batches.filter(b => b.readiness === 'market');
        const allNotifications = [...overdueBatches, ...graftingBatches, ...marketBatches];

        allNotifications.forEach(b => {
            const bn = (b && b.batch_number) ? String(b.batch_number) : '';
            const r = (b && b.readiness) ? String(b.readiness) : '';
            if (bn && r) dismissed[bn] = r;
        });
        saveBatchNotificationsDismissed(dismissed);

        populateModalData();
        updateNotifications();
    }

     // Close modal when clicking outside
     document.addEventListener('click', function(event) {
         const modal = document.getElementById('overdue-modal');
         if (event.target === modal) {
             closeOverdueModal();
         }
     });

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeOverdueModal();
        }
    });

    // Function to redirect to plant progress page for the batch
    function viewBatchProgress(batchNumber, seedType) {
        console.log('viewBatchProgress called:', { batchNumber, seedType, plantsCount: plants.length });
        
        // Find the first plant in this batch from the plants array
        // Use case-insensitive comparison for seed_type
        const plant = plants.find(p => {
            const pBatch = (p.batch_number || '').toString().trim();
            const pSeedType = (p.seed_type || '').toString().trim().toLowerCase();
            const searchSeedType = (seedType || '').toString().trim().toLowerCase();
            return pBatch === batchNumber && pSeedType === searchSeedType;
        });
        
        if (plant && plant.id) {
            console.log('Found plant:', plant.id);
            // Redirect to plant progress page with the plant ID
            window.location.href = `/plant-progress/${plant.id}`;
        } else {
            console.log('Plant not found, falling back to progress logs');
            // Fallback: redirect to progress logs with batch filter if no plant found
            const batchFilter = `${seedType} - ${batchNumber}`;
            localStorage.setItem('progressLogsBatchFilter', batchFilter);
            window.location.href = '/progress-logs';
        }
    }
    
    // Make function globally accessible
    window.viewBatchProgress = viewBatchProgress;
</script>
 @endpush
