@extends('layouts.admin')

@section('title', 'Plant Maturity Prediction')

@push('styles')
<style>
    .parameter-input {
        transition: all 0.2s ease;
    }
    .parameter-input:focus {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    .prediction-result {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        position: relative;
        overflow: hidden;
    }
    .prediction-result.not-ready {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        position: relative;
        overflow: hidden;
    }
    .prediction-result::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
        pointer-events: none;
    }
    .days-until-ready-integrated {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }
    .days-until-ready-integrated:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }
    .model-info {
        background: linear-gradient(135deg, #059669 0%, #059669 100%);
    }
    .loading-spinner {
        border: 3px solid #f3f4f6;
        border-top: 3px solid #10b981;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .recent-predictions-container {
        max-height: 350px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #d1d5db #f3f4f6;
    }
    .recent-predictions-container::-webkit-scrollbar {
        width: 6px;
    }
    .recent-predictions-container::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 3px;
    }
    .recent-predictions-container::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }
    .recent-predictions-container::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
    .batch-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    .batch-card:hover {
        border-color: #10b981;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
    }
    .ready-badge {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .not-ready-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    /* Enhanced styling for batch status */
    .batch-status-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .metric-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .metric-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .care-activity-card {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    .care-activity-card:hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    }
    
    .status-indicator {
        position: relative;
        overflow: hidden;
    }
    
    .status-indicator::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
        animation: shimmer 2s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    /* Enhanced notification styling */
    /* Scrollable Recent Predictions - Shows max 3 predictions before scrolling */
    .recent-predictions-container {
        scrollbar-width: thin;
        scrollbar-color: #d1d5db #f3f4f6;
    }
    
    .recent-predictions-container::-webkit-scrollbar {
        width: 8px;
    }
    
    .recent-predictions-container::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 4px;
    }
    
    .recent-predictions-container::-webkit-scrollbar-thumb {
        background: #9ca3af;
        border-radius: 4px;
    }
    
    .recent-predictions-container::-webkit-scrollbar-thumb:hover {
        background: #6b7280;
    }
    
    .notification {
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    /* Improved button styling */
    .analyze-button {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .analyze-button:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }
    
    .analyze-button:active {
        transform: translateY(0);
    }
    
    .analyze-button:disabled {
        background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    /* Enhanced styling for stage and fertilizer cards */
    .stage-fertilizer-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stage-fertilizer-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }
    
    .stage-fertilizer-card:hover::before {
        opacity: 1;
    }
    
    .stage-fertilizer-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .stage-description-card {
        background: #f9fafb; /* gray-50 */
        border: 1px solid #e5e7eb;
    }
    
    .fertilizer-card {
        background: #f9fafb; /* gray-50 */
        border: 1px solid #e5e7eb;
    }
    
    .card-content {
        background: white;
        border: 1px solid #e5e7eb;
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
                    <i class="fas fa-brain text-white text-xl"></i>
                </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Plant Maturity Prediction</h1>
                <p class="text-sm text-gray-600 mt-1">Analyze plant records to predict if plants are ready to sell</p>
                </div>  
            </div>
            <div class="flex items-center space-x-3">
                <a href="/recent-predictions" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-xl flex items-center transition-colors">
                    <i class="fas fa-history mr-2"></i>Recent Predictions
                </a>
            </div>
        </div>
    </div>

     <!-- Main Content Grid -->
     <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
         <!-- Input Parameters -->
         <div class="lg:col-span-2 space-y-4">
            <!-- Batch Analysis -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-layer-group text-green-700 mr-2"></i>
                    Batch Analysis
                </h3>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Batch to Analyze <span class="text-red-500">*</span></label>
                        <select id="batchSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 parameter-input focus:ring-2 focus:ring-green-700 focus:border-green-700">
                            <option value="">Choose from your plant batches</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Only batches with monitoring records can be analyzed</p>
                    </div>
                </div>
            </div>

            <!-- Current Batch Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 min-h-[375px]">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <div class="w-6 h-6 bg-emerald-600 rounded-md flex items-center justify-center mr-2">
                            <i class="fas fa-chart-bar text-white text-xs"></i>
                        </div>
                        Batch Status
                    </h3>
                </div>
                <div id="batchStatus" class="space-y-2">
                    <div class="text-center py-8 min-h-32 flex flex-col items-center justify-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-bar text-gray-400 text-2xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-700 mb-2">Select Batch</h4>
                        <p class="text-gray-500 text-sm">Choose from dropdown above to view batch details</p>
                    </div>
                </div>
            </div>
        </div>

         <!-- Results & Information Panel -->
         <div class="lg:col-span-3 space-y-4">
            <!-- Enhanced Prediction Analysis -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 min-h-[575px] flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-lg flex items-center justify-center mr-3 shadow-md">
                            <i class="fas fa-chart-line text-white text-sm"></i>
                        </div>
                        Prediction Analysis
                    </h3>
                    <button id="updateDetailsBtn" onclick="openUpdatePlantModal()"
                            class="hidden items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold shadow-sm">
                        <i class="fas fa-edit mr-2 text-xs"></i>
                        Update Details & Stock
                    </button>
                </div>
                
                <div id="predictionResults" class="hidden flex-1">
                    <!-- Analysis + Timeline Split -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <!-- Left: Status + Analysis Cards -->
                        <div class="space-y-4">
                            <!-- Main Status Card -->
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-4 rounded-lg shadow-sm" id="predictionStatusCard">
                                <div class="flex items-center space-x-3">
                                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-hourglass-half text-white text-2xl"></i>
                                    </div>
                                    <div id="readinessTextContainer">
                                        <div class="text-xl font-bold text-white leading-tight" id="readinessStatus">—</div>
                                        <div class="text-sm font-medium text-white/90">Plant readiness status</div>
                                        <div id="daysUntilReadyContainer" class="mt-3 flex items-center space-x-2">
                                            <span class="text-lg font-semibold text-white" id="daysUntilReady">—</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Stage Card -->
                            <div class="bg-gray-50 border-l-4 border-emerald-600 p-3 rounded-lg">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-seedling text-emerald-600 mr-2 text-base"></i>
                                    <h4 class="font-medium text-gray-900 text-lg">Current Stage</h4>
                                </div>
                                <p class="text-gray-800 font-medium text-sm mt-2" id="stageDescription">—</p>
                            </div>

                            <!-- Recommended Fertilizer Card -->
                            <div class="bg-gray-50 border-l-4 border-emerald-600 p-3 rounded-lg">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calendar-alt text-emerald-600 mr-2 text-base"></i>
                                    <h4 class="font-medium text-gray-900 text-lg">Recommended Fertilizer</h4>
                                </div>
                                <p class="text-gray-800 font-medium text-sm mt-2" id="fertilizerRecommendation"></p>
                            </div>

                            <!-- Care Instructions -->
                            <div class="bg-gray-50 border-l-4 border-emerald-600 p-3 rounded-lg">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-clipboard-list text-emerald-600 mr-2 text-base"></i>
                                    <h4 class="font-medium text-gray-900 text-lg">Care Instructions</h4>
                                </div>
                                <p class="text-gray-800 font-medium text-sm mt-2" id="careInstructions"></p>
                            </div>
                        </div>

                        <!-- Right: Weeks Timeline -->
                        <div class="bg-white p-3 lg:pl-5">
                            <div class="flex items-center mb-2">
                                <div class="w-6 h-6 bg-emerald-600 rounded-md flex items-center justify-center mr-2">
                                    <i class="fas fa-stream text-white text-[10px]"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900 text-sm">Weeks Timeline</h4>
                            </div>
                            <div id="weeksTimeline" class="space-y-3 max-h-96 overflow-y-auto pl-4 -mr-4">
                                <div class="text-center text-gray-500 py-4 text-xs">Run an analysis to see weekly growth predictions.</div>
                            </div>
                        </div>
                    </div>

                    

                </div>
                
                <div id="noPrediction" class="text-center py-8 min-h-32 flex-1 w-full flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-gray-400 text-lg"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-700 mb-2">No Analysis Available</h4>
                    <p class="text-gray-500 text-sm max-w-md">Select a batch and click "Analyze Plant Readiness" to see prediction results</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Plant Details Modal -->
<div id="updatePlantModal" class="fixed top-0 right-0 z-50 w-full max-w-2xl h-screen bg-white shadow-2xl transition-transform translate-x-full hidden flex flex-col" tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true" onclick="closeUpdatePlantModal()">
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
    <div class="flex-1 overflow-y-auto p-6" onclick="event.stopPropagation()">
        <!-- Current Batch Information -->
        <div class="mb-6">
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600">Batch:</span>
                            <span class="font-medium text-gray-900" id="modalBatchNumber">--</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600">Plant Type:</span>
                            <span class="font-medium text-gray-900" id="modalPlantType">--</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600">Current Stock:</span>
                            <span class="font-medium text-gray-900" id="modalCurrentStock">--</span>
                        </div>
                        <div class="flex items-center space-x-2 pt-1">
                            <span class="text-gray-600">Height:</span>
                            <span class="font-medium text-gray-900" id="modalHeight">--</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600">Fertilizer:</span>
                            <span class="font-medium text-gray-900" id="modalFertilizer">--</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600">Soil:</span>
                            <span class="font-medium text-gray-900" id="modalSoil">--</span>
                        </div>
                    </div>
                </div>
            </div>
                        </div>

        
<!-- Update Plant Progress Button -->
        
        <!-- Stock Management -->
        <div class="mb-6 -mt-2">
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
                               class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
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
    let plants = [];
    let progressRecords = [];
    let batches = [];

    function formatInches(value) {
        const num = Number(value);
        if (!Number.isFinite(num)) {
            return '0.00';
        }
        // Height values are now stored and entered directly in inches,
        // so we just format the number without converting from cm.
        return num.toFixed(2);
    }

    // Map dataset-like stage breakpoints per seed type and soil type - BASED ON ACTUAL DATASET
    // Structure: seedType -> soilType -> array of {w: week, stage: 'Stage Name', height: height}
const STAGE_BREAKPOINTS_BY_SOIL = {
        'mango': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.08 },
                { w: 10, stage: 'Seedling Establishment', height: 10.25 },
                { w: 11, stage: 'Seedling Establishment', height: 10.43 },
                { w: 12, stage: 'Vegetative Growth', height: 10.61 },
                { w: 13, stage: 'Vegetative Growth', height: 10.78 },
                { w: 14, stage: 'Pre-Grafting', height: 10.96 },
                { w: 15, stage: 'Pre-Grafting', height: 11.14 },
                { w: 16, stage: 'Pre-Grafting', height: 11.31 },
                { w: 17, stage: 'Pre-Grafting', height: 11.49 },
                { w: 18, stage: 'Grafting Ready', height: 11.67 },
                { w: 19, stage: 'Grafting Ready', height: 11.84 },
                { w: 20, stage: 'Grafting Ready', height: 12.02 },
                { w: 21, stage: 'Grafting Ready', height: 12.2 },
                { w: 22, stage: 'Market Ready', height: 12.38 },
                { w: 23, stage: 'Market Ready', height: 12.62 },
                { w: 24, stage: 'Market Ready', height: 12.87 },
                { w: 25, stage: 'Market Ready', height: 13.12 },
                { w: 26, stage: 'Market Ready', height: 13.36 },
                { w: 27, stage: 'Market Ready', height: 13.61 },
                { w: 28, stage: 'Market Ready', height: 13.86 },
                { w: 29, stage: 'Market Ready', height: 14.11 },
                { w: 30, stage: 'Market Ready', height: 14.35 },
                { w: 31, stage: 'Over-Matured', height: 14.6 },
                { w: 32, stage: 'Over-Matured', height: 14.85 },
                { w: 33, stage: 'Over-Matured', height: 15.1 },
                { w: 34, stage: 'Over-Matured', height: 15.35 },
                { w: 35, stage: 'Over-Matured', height: 15.59 },
                { w: 36, stage: 'Over-Matured', height: 15.84 },
                { w: 37, stage: 'Over-Matured', height: 16.09 },
                { w: 38, stage: 'Over-Matured', height: 16.34 },
                { w: 39, stage: 'Over-Matured', height: 16.58 },
                { w: 40, stage: 'Over-Matured', height: 16.83 },
                { w: 41, stage: 'Over-Matured', height: 17.08 },
                { w: 42, stage: 'Over-Matured', height: 17.32 },
                { w: 43, stage: 'Over-Matured', height: 17.57 },
                { w: 44, stage: 'Over-Matured', height: 17.82 },
                { w: 45, stage: 'Over-Matured', height: 18.07 },
                { w: 46, stage: 'Over-Matured', height: 18.31 },
                { w: 47, stage: 'Over-Matured', height: 18.56 },
                { w: 48, stage: 'Over-Matured', height: 18.81 },
                { w: 49, stage: 'Over-Matured', height: 19.06 },
                { w: 50, stage: 'Over-Matured', height: 19.3 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.21 },
                { w: 10, stage: 'Seedling Establishment', height: 12.43 },
                { w: 11, stage: 'Seedling Establishment', height: 12.64 },
                { w: 12, stage: 'Vegetative Growth', height: 12.86 },
                { w: 13, stage: 'Vegetative Growth', height: 13.07 },
                { w: 14, stage: 'Pre-Grafting', height: 13.29 },
                { w: 15, stage: 'Pre-Grafting', height: 13.5 },
                { w: 16, stage: 'Pre-Grafting', height: 13.71 },
                { w: 17, stage: 'Pre-Grafting', height: 13.93 },
                { w: 18, stage: 'Grafting Ready', height: 14.14 },
                { w: 19, stage: 'Grafting Ready', height: 14.36 },
                { w: 20, stage: 'Grafting Ready', height: 14.57 },
                { w: 21, stage: 'Grafting Ready', height: 14.79 },
                { w: 22, stage: 'Market Ready', height: 15.0 },
                { w: 23, stage: 'Market Ready', height: 15.3 },
                { w: 24, stage: 'Market Ready', height: 15.6 },
                { w: 25, stage: 'Market Ready', height: 15.9 },
                { w: 26, stage: 'Market Ready', height: 16.2 },
                { w: 27, stage: 'Market Ready', height: 16.5 },
                { w: 28, stage: 'Market Ready', height: 16.8 },
                { w: 29, stage: 'Market Ready', height: 17.1 },
                { w: 30, stage: 'Market Ready', height: 17.4 },
                { w: 31, stage: 'Over-Matured', height: 17.7 },
                { w: 32, stage: 'Over-Matured', height: 18.0 },
                { w: 33, stage: 'Over-Matured', height: 18.3 },
                { w: 34, stage: 'Over-Matured', height: 18.6 },
                { w: 35, stage: 'Over-Matured', height: 18.9 },
                { w: 36, stage: 'Over-Matured', height: 19.2 },
                { w: 37, stage: 'Over-Matured', height: 19.5 },
                { w: 38, stage: 'Over-Matured', height: 19.8 },
                { w: 39, stage: 'Over-Matured', height: 20.1 },
                { w: 40, stage: 'Over-Matured', height: 20.4 },
                { w: 41, stage: 'Over-Matured', height: 20.7 },
                { w: 42, stage: 'Over-Matured', height: 21.0 },
                { w: 43, stage: 'Over-Matured', height: 21.3 },
                { w: 44, stage: 'Over-Matured', height: 21.6 },
                { w: 45, stage: 'Over-Matured', height: 21.9 },
                { w: 46, stage: 'Over-Matured', height: 22.2 },
                { w: 47, stage: 'Over-Matured', height: 22.5 },
                { w: 48, stage: 'Over-Matured', height: 22.8 },
                { w: 49, stage: 'Over-Matured', height: 23.1 },
                { w: 50, stage: 'Over-Matured', height: 23.4 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.69 },
                { w: 10, stage: 'Seedling Establishment', height: 10.88 },
                { w: 11, stage: 'Seedling Establishment', height: 11.06 },
                { w: 12, stage: 'Vegetative Growth', height: 11.25 },
                { w: 13, stage: 'Vegetative Growth', height: 11.44 },
                { w: 14, stage: 'Pre-Grafting', height: 11.62 },
                { w: 15, stage: 'Pre-Grafting', height: 11.81 },
                { w: 16, stage: 'Pre-Grafting', height: 12.0 },
                { w: 17, stage: 'Pre-Grafting', height: 12.19 },
                { w: 18, stage: 'Grafting Ready', height: 12.38 },
                { w: 19, stage: 'Grafting Ready', height: 12.56 },
                { w: 20, stage: 'Grafting Ready', height: 12.75 },
                { w: 21, stage: 'Grafting Ready', height: 12.94 },
                { w: 22, stage: 'Market Ready', height: 13.12 },
                { w: 23, stage: 'Market Ready', height: 13.39 },
                { w: 24, stage: 'Market Ready', height: 13.65 },
                { w: 25, stage: 'Market Ready', height: 13.91 },
                { w: 26, stage: 'Market Ready', height: 14.17 },
                { w: 27, stage: 'Market Ready', height: 14.44 },
                { w: 28, stage: 'Market Ready', height: 14.7 },
                { w: 29, stage: 'Market Ready', height: 14.96 },
                { w: 30, stage: 'Market Ready', height: 15.22 },
                { w: 31, stage: 'Over-Matured', height: 15.49 },
                { w: 32, stage: 'Over-Matured', height: 15.75 },
                { w: 33, stage: 'Over-Matured', height: 16.01 },
                { w: 34, stage: 'Over-Matured', height: 16.28 },
                { w: 35, stage: 'Over-Matured', height: 16.54 },
                { w: 36, stage: 'Over-Matured', height: 16.8 },
                { w: 37, stage: 'Over-Matured', height: 17.06 },
                { w: 38, stage: 'Over-Matured', height: 17.32 },
                { w: 39, stage: 'Over-Matured', height: 17.59 },
                { w: 40, stage: 'Over-Matured', height: 17.85 },
                { w: 41, stage: 'Over-Matured', height: 18.11 },
                { w: 42, stage: 'Over-Matured', height: 18.38 },
                { w: 43, stage: 'Over-Matured', height: 18.64 },
                { w: 44, stage: 'Over-Matured', height: 18.9 },
                { w: 45, stage: 'Over-Matured', height: 19.16 },
                { w: 46, stage: 'Over-Matured', height: 19.43 },
                { w: 47, stage: 'Over-Matured', height: 19.69 },
                { w: 48, stage: 'Over-Matured', height: 19.95 },
                { w: 49, stage: 'Over-Matured', height: 20.21 },
                { w: 50, stage: 'Over-Matured', height: 20.47 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.3 },
                { w: 10, stage: 'Seedling Establishment', height: 11.5 },
                { w: 11, stage: 'Seedling Establishment', height: 11.69 },
                { w: 12, stage: 'Vegetative Growth', height: 11.89 },
                { w: 13, stage: 'Vegetative Growth', height: 12.09 },
                { w: 14, stage: 'Pre-Grafting', height: 12.29 },
                { w: 15, stage: 'Pre-Grafting', height: 12.49 },
                { w: 16, stage: 'Pre-Grafting', height: 12.69 },
                { w: 17, stage: 'Pre-Grafting', height: 12.88 },
                { w: 18, stage: 'Grafting Ready', height: 13.08 },
                { w: 19, stage: 'Grafting Ready', height: 13.28 },
                { w: 20, stage: 'Grafting Ready', height: 13.48 },
                { w: 21, stage: 'Grafting Ready', height: 13.68 },
                { w: 22, stage: 'Market Ready', height: 13.88 },
                { w: 23, stage: 'Market Ready', height: 14.15 },
                { w: 24, stage: 'Market Ready', height: 14.43 },
                { w: 25, stage: 'Market Ready', height: 14.71 },
                { w: 26, stage: 'Market Ready', height: 14.98 },
                { w: 27, stage: 'Market Ready', height: 15.26 },
                { w: 28, stage: 'Market Ready', height: 15.54 },
                { w: 29, stage: 'Market Ready', height: 15.82 },
                { w: 30, stage: 'Market Ready', height: 16.09 },
                { w: 31, stage: 'Over-Matured', height: 16.37 },
                { w: 32, stage: 'Over-Matured', height: 16.65 },
                { w: 33, stage: 'Over-Matured', height: 16.93 },
                { w: 34, stage: 'Over-Matured', height: 17.21 },
                { w: 35, stage: 'Over-Matured', height: 17.48 },
                { w: 36, stage: 'Over-Matured', height: 17.76 },
                { w: 37, stage: 'Over-Matured', height: 18.04 },
                { w: 38, stage: 'Over-Matured', height: 18.32 },
                { w: 39, stage: 'Over-Matured', height: 18.59 },
                { w: 40, stage: 'Over-Matured', height: 18.87 },
                { w: 41, stage: 'Over-Matured', height: 19.15 },
                { w: 42, stage: 'Over-Matured', height: 19.43 },
                { w: 43, stage: 'Over-Matured', height: 19.7 },
                { w: 44, stage: 'Over-Matured', height: 19.98 },
                { w: 45, stage: 'Over-Matured', height: 20.26 },
                { w: 46, stage: 'Over-Matured', height: 20.54 },
                { w: 47, stage: 'Over-Matured', height: 20.81 },
                { w: 48, stage: 'Over-Matured', height: 21.09 },
                { w: 49, stage: 'Over-Matured', height: 21.37 },
                { w: 50, stage: 'Over-Matured', height: 21.64 }
            ]
        },
        'avocado': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.23 },
                { w: 10, stage: 'Seedling Establishment', height: 10.55 },
                { w: 11, stage: 'Seedling Establishment', height: 10.88 },
                { w: 12, stage: 'Vegetative Growth', height: 11.2 },
                { w: 13, stage: 'Vegetative Growth', height: 11.53 },
                { w: 14, stage: 'Vegetative Growth', height: 11.85 },
                { w: 15, stage: 'Vegetative Growth', height: 12.18 },
                { w: 16, stage: 'Vegetative Growth', height: 12.51 },
                { w: 17, stage: 'Vegetative Growth', height: 12.83 },
                { w: 18, stage: 'Pre-Grafting', height: 13.16 },
                { w: 19, stage: 'Pre-Grafting', height: 13.48 },
                { w: 20, stage: 'Pre-Grafting', height: 13.81 },
                { w: 21, stage: 'Pre-Grafting', height: 14.13 },
                { w: 22, stage: 'Grafting Ready', height: 14.46 },
                { w: 23, stage: 'Grafting Ready', height: 14.78 },
                { w: 24, stage: 'Grafting Ready', height: 15.11 },
                { w: 25, stage: 'Grafting Ready', height: 15.44 },
                { w: 26, stage: 'Market Preparation', height: 15.76 },
                { w: 27, stage: 'Market Ready', height: 16.09 },
                { w: 28, stage: 'Market Ready', height: 16.34 },
                { w: 29, stage: 'Market Ready', height: 16.58 },
                { w: 30, stage: 'Market Ready', height: 16.83 },
                { w: 31, stage: 'Market Ready', height: 17.08 },
                { w: 32, stage: 'Market Ready', height: 17.32 },
                { w: 33, stage: 'Market Ready', height: 17.57 },
                { w: 34, stage: 'Market Ready', height: 17.82 },
                { w: 35, stage: 'Market Ready', height: 18.07 },
                { w: 36, stage: 'Over-Matured', height: 18.31 },
                { w: 37, stage: 'Over-Matured', height: 18.56 },
                { w: 38, stage: 'Over-Matured', height: 18.81 },
                { w: 39, stage: 'Over-Matured', height: 19.06 },
                { w: 40, stage: 'Over-Matured', height: 19.3 },
                { w: 41, stage: 'Over-Matured', height: 19.55 },
                { w: 42, stage: 'Over-Matured', height: 19.8 },
                { w: 43, stage: 'Over-Matured', height: 20.05 },
                { w: 44, stage: 'Over-Matured', height: 20.3 },
                { w: 45, stage: 'Over-Matured', height: 20.54 },
                { w: 46, stage: 'Over-Matured', height: 20.79 },
                { w: 47, stage: 'Over-Matured', height: 21.04 },
                { w: 48, stage: 'Over-Matured', height: 21.29 },
                { w: 49, stage: 'Over-Matured', height: 21.53 },
                { w: 50, stage: 'Over-Matured', height: 21.78 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.39 },
                { w: 10, stage: 'Seedling Establishment', height: 12.79 },
                { w: 11, stage: 'Seedling Establishment', height: 13.18 },
                { w: 12, stage: 'Vegetative Growth', height: 13.58 },
                { w: 13, stage: 'Vegetative Growth', height: 13.97 },
                { w: 14, stage: 'Vegetative Growth', height: 14.37 },
                { w: 15, stage: 'Vegetative Growth', height: 14.76 },
                { w: 16, stage: 'Vegetative Growth', height: 15.16 },
                { w: 17, stage: 'Vegetative Growth', height: 15.55 },
                { w: 18, stage: 'Pre-Grafting', height: 15.95 },
                { w: 19, stage: 'Pre-Grafting', height: 16.34 },
                { w: 20, stage: 'Pre-Grafting', height: 16.74 },
                { w: 21, stage: 'Pre-Grafting', height: 17.13 },
                { w: 22, stage: 'Grafting Ready', height: 17.53 },
                { w: 23, stage: 'Grafting Ready', height: 17.92 },
                { w: 24, stage: 'Grafting Ready', height: 18.32 },
                { w: 25, stage: 'Grafting Ready', height: 18.71 },
                { w: 26, stage: 'Market Preparation', height: 19.11 },
                { w: 27, stage: 'Market Ready', height: 19.5 },
                { w: 28, stage: 'Market Ready', height: 19.8 },
                { w: 29, stage: 'Market Ready', height: 20.1 },
                { w: 30, stage: 'Market Ready', height: 20.4 },
                { w: 31, stage: 'Market Ready', height: 20.7 },
                { w: 32, stage: 'Market Ready', height: 21.0 },
                { w: 33, stage: 'Market Ready', height: 21.3 },
                { w: 34, stage: 'Market Ready', height: 21.6 },
                { w: 35, stage: 'Market Ready', height: 21.9 },
                { w: 36, stage: 'Over-Matured', height: 22.2 },
                { w: 37, stage: 'Over-Matured', height: 22.5 },
                { w: 38, stage: 'Over-Matured', height: 22.8 },
                { w: 39, stage: 'Over-Matured', height: 23.1 },
                { w: 40, stage: 'Over-Matured', height: 23.4 },
                { w: 41, stage: 'Over-Matured', height: 23.7 },
                { w: 42, stage: 'Over-Matured', height: 24.0 },
                { w: 43, stage: 'Over-Matured', height: 24.3 },
                { w: 44, stage: 'Over-Matured', height: 24.6 },
                { w: 45, stage: 'Over-Matured', height: 24.9 },
                { w: 46, stage: 'Over-Matured', height: 25.2 },
                { w: 47, stage: 'Over-Matured', height: 25.5 },
                { w: 48, stage: 'Over-Matured', height: 25.8 },
                { w: 49, stage: 'Over-Matured', height: 26.1 },
                { w: 50, stage: 'Over-Matured', height: 26.4 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.85 },
                { w: 10, stage: 'Seedling Establishment', height: 11.19 },
                { w: 11, stage: 'Seedling Establishment', height: 11.54 },
                { w: 12, stage: 'Vegetative Growth', height: 11.88 },
                { w: 13, stage: 'Vegetative Growth', height: 12.23 },
                { w: 14, stage: 'Vegetative Growth', height: 12.57 },
                { w: 15, stage: 'Vegetative Growth', height: 12.92 },
                { w: 16, stage: 'Vegetative Growth', height: 13.26 },
                { w: 17, stage: 'Vegetative Growth', height: 13.61 },
                { w: 18, stage: 'Pre-Grafting', height: 13.95 },
                { w: 19, stage: 'Pre-Grafting', height: 14.3 },
                { w: 20, stage: 'Pre-Grafting', height: 14.64 },
                { w: 21, stage: 'Pre-Grafting', height: 14.99 },
                { w: 22, stage: 'Grafting Ready', height: 15.34 },
                { w: 23, stage: 'Grafting Ready', height: 15.68 },
                { w: 24, stage: 'Grafting Ready', height: 16.03 },
                { w: 25, stage: 'Grafting Ready', height: 16.37 },
                { w: 26, stage: 'Market Preparation', height: 16.72 },
                { w: 27, stage: 'Market Ready', height: 17.06 },
                { w: 28, stage: 'Market Ready', height: 17.32 },
                { w: 29, stage: 'Market Ready', height: 17.59 },
                { w: 30, stage: 'Market Ready', height: 17.85 },
                { w: 31, stage: 'Market Ready', height: 18.11 },
                { w: 32, stage: 'Market Ready', height: 18.38 },
                { w: 33, stage: 'Market Ready', height: 18.64 },
                { w: 34, stage: 'Market Ready', height: 18.9 },
                { w: 35, stage: 'Market Ready', height: 19.16 },
                { w: 36, stage: 'Over-Matured', height: 19.43 },
                { w: 37, stage: 'Over-Matured', height: 19.69 },
                { w: 38, stage: 'Over-Matured', height: 19.95 },
                { w: 39, stage: 'Over-Matured', height: 20.21 },
                { w: 40, stage: 'Over-Matured', height: 20.47 },
                { w: 41, stage: 'Over-Matured', height: 20.74 },
                { w: 42, stage: 'Over-Matured', height: 21.0 },
                { w: 43, stage: 'Over-Matured', height: 21.26 },
                { w: 44, stage: 'Over-Matured', height: 21.53 },
                { w: 45, stage: 'Over-Matured', height: 21.79 },
                { w: 46, stage: 'Over-Matured', height: 22.05 },
                { w: 47, stage: 'Over-Matured', height: 22.31 },
                { w: 48, stage: 'Over-Matured', height: 22.57 },
                { w: 49, stage: 'Over-Matured', height: 22.84 },
                { w: 50, stage: 'Over-Matured', height: 23.1 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.47 },
                { w: 10, stage: 'Seedling Establishment', height: 11.83 },
                { w: 11, stage: 'Seedling Establishment', height: 12.2 },
                { w: 12, stage: 'Vegetative Growth', height: 12.56 },
                { w: 13, stage: 'Vegetative Growth', height: 12.93 },
                { w: 14, stage: 'Vegetative Growth', height: 13.29 },
                { w: 15, stage: 'Vegetative Growth', height: 13.66 },
                { w: 16, stage: 'Vegetative Growth', height: 14.02 },
                { w: 17, stage: 'Vegetative Growth', height: 14.39 },
                { w: 18, stage: 'Pre-Grafting', height: 14.75 },
                { w: 19, stage: 'Pre-Grafting', height: 15.12 },
                { w: 20, stage: 'Pre-Grafting', height: 15.48 },
                { w: 21, stage: 'Pre-Grafting', height: 15.85 },
                { w: 22, stage: 'Grafting Ready', height: 16.21 },
                { w: 23, stage: 'Grafting Ready', height: 16.58 },
                { w: 24, stage: 'Grafting Ready', height: 16.94 },
                { w: 25, stage: 'Grafting Ready', height: 17.31 },
                { w: 26, stage: 'Market Preparation', height: 17.67 },
                { w: 27, stage: 'Market Ready', height: 18.04 },
                { w: 28, stage: 'Market Ready', height: 18.32 },
                { w: 29, stage: 'Market Ready', height: 18.59 },
                { w: 30, stage: 'Market Ready', height: 18.87 },
                { w: 31, stage: 'Market Ready', height: 19.15 },
                { w: 32, stage: 'Market Ready', height: 19.43 },
                { w: 33, stage: 'Market Ready', height: 19.7 },
                { w: 34, stage: 'Market Ready', height: 19.98 },
                { w: 35, stage: 'Market Ready', height: 20.26 },
                { w: 36, stage: 'Over-Matured', height: 20.54 },
                { w: 37, stage: 'Over-Matured', height: 20.81 },
                { w: 38, stage: 'Over-Matured', height: 21.09 },
                { w: 39, stage: 'Over-Matured', height: 21.37 },
                { w: 40, stage: 'Over-Matured', height: 21.64 },
                { w: 41, stage: 'Over-Matured', height: 21.92 },
                { w: 42, stage: 'Over-Matured', height: 22.2 },
                { w: 43, stage: 'Over-Matured', height: 22.48 },
                { w: 44, stage: 'Over-Matured', height: 22.76 },
                { w: 45, stage: 'Over-Matured', height: 23.03 },
                { w: 46, stage: 'Over-Matured', height: 23.31 },
                { w: 47, stage: 'Over-Matured', height: 23.59 },
                { w: 48, stage: 'Over-Matured', height: 23.87 },
                { w: 49, stage: 'Over-Matured', height: 24.14 },
                { w: 50, stage: 'Over-Matured', height: 24.42 }
            ]
        },
        'cacao': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.15 },
                { w: 10, stage: 'Seedling Establishment', height: 10.39 },
                { w: 11, stage: 'Seedling Establishment', height: 10.64 },
                { w: 12, stage: 'Pre-Grafting', height: 10.89 },
                { w: 13, stage: 'Pre-Grafting', height: 11.14 },
                { w: 14, stage: 'Pre-Grafting', height: 11.38 },
                { w: 15, stage: 'Pre-Grafting', height: 11.63 },
                { w: 16, stage: 'Grafting Ready', height: 11.88 },
                { w: 17, stage: 'Grafting Ready', height: 12.13 },
                { w: 18, stage: 'Grafting Ready', height: 12.38 },
                { w: 19, stage: 'Grafting Ready', height: 12.62 },
                { w: 20, stage: 'Market Ready', height: 12.87 },
                { w: 21, stage: 'Market Ready', height: 13.12 },
                { w: 22, stage: 'Market Ready', height: 13.36 },
                { w: 23, stage: 'Market Ready', height: 13.61 },
                { w: 24, stage: 'Market Ready', height: 13.86 },
                { w: 25, stage: 'Market Ready', height: 14.11 },
                { w: 26, stage: 'Market Ready', height: 14.35 },
                { w: 27, stage: 'Over-Matured', height: 14.6 },
                { w: 28, stage: 'Over-Matured', height: 14.85 },
                { w: 29, stage: 'Over-Matured', height: 15.1 },
                { w: 30, stage: 'Over-Matured', height: 15.35 },
                { w: 31, stage: 'Over-Matured', height: 15.59 },
                { w: 32, stage: 'Over-Matured', height: 15.84 },
                { w: 33, stage: 'Over-Matured', height: 16.09 },
                { w: 34, stage: 'Over-Matured', height: 16.34 },
                { w: 35, stage: 'Over-Matured', height: 16.58 },
                { w: 36, stage: 'Over-Matured', height: 16.83 },
                { w: 37, stage: 'Over-Matured', height: 17.08 },
                { w: 38, stage: 'Over-Matured', height: 17.32 },
                { w: 39, stage: 'Over-Matured', height: 17.57 },
                { w: 40, stage: 'Over-Matured', height: 17.82 },
                { w: 41, stage: 'Over-Matured', height: 18.07 },
                { w: 42, stage: 'Over-Matured', height: 18.31 },
                { w: 43, stage: 'Over-Matured', height: 18.56 },
                { w: 44, stage: 'Over-Matured', height: 18.81 },
                { w: 45, stage: 'Over-Matured', height: 19.06 },
                { w: 46, stage: 'Over-Matured', height: 19.3 },
                { w: 47, stage: 'Over-Matured', height: 19.55 },
                { w: 48, stage: 'Over-Matured', height: 19.8 },
                { w: 49, stage: 'Over-Matured', height: 20.05 },
                { w: 50, stage: 'Over-Matured', height: 20.3 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.3 },
                { w: 10, stage: 'Seedling Establishment', height: 12.6 },
                { w: 11, stage: 'Seedling Establishment', height: 12.9 },
                { w: 12, stage: 'Pre-Grafting', height: 13.2 },
                { w: 13, stage: 'Pre-Grafting', height: 13.5 },
                { w: 14, stage: 'Pre-Grafting', height: 13.8 },
                { w: 15, stage: 'Pre-Grafting', height: 14.1 },
                { w: 16, stage: 'Grafting Ready', height: 14.4 },
                { w: 17, stage: 'Grafting Ready', height: 14.7 },
                { w: 18, stage: 'Grafting Ready', height: 15.0 },
                { w: 19, stage: 'Grafting Ready', height: 15.3 },
                { w: 20, stage: 'Market Ready', height: 15.6 },
                { w: 21, stage: 'Market Ready', height: 15.9 },
                { w: 22, stage: 'Market Ready', height: 16.2 },
                { w: 23, stage: 'Market Ready', height: 16.5 },
                { w: 24, stage: 'Market Ready', height: 16.8 },
                { w: 25, stage: 'Market Ready', height: 17.1 },
                { w: 26, stage: 'Market Ready', height: 17.4 },
                { w: 27, stage: 'Over-Matured', height: 17.7 },
                { w: 28, stage: 'Over-Matured', height: 18.0 },
                { w: 29, stage: 'Over-Matured', height: 18.3 },
                { w: 30, stage: 'Over-Matured', height: 18.6 },
                { w: 31, stage: 'Over-Matured', height: 18.9 },
                { w: 32, stage: 'Over-Matured', height: 19.2 },
                { w: 33, stage: 'Over-Matured', height: 19.5 },
                { w: 34, stage: 'Over-Matured', height: 19.8 },
                { w: 35, stage: 'Over-Matured', height: 20.1 },
                { w: 36, stage: 'Over-Matured', height: 20.4 },
                { w: 37, stage: 'Over-Matured', height: 20.7 },
                { w: 38, stage: 'Over-Matured', height: 21.0 },
                { w: 39, stage: 'Over-Matured', height: 21.3 },
                { w: 40, stage: 'Over-Matured', height: 21.6 },
                { w: 41, stage: 'Over-Matured', height: 21.9 },
                { w: 42, stage: 'Over-Matured', height: 22.2 },
                { w: 43, stage: 'Over-Matured', height: 22.5 },
                { w: 44, stage: 'Over-Matured', height: 22.8 },
                { w: 45, stage: 'Over-Matured', height: 23.1 },
                { w: 46, stage: 'Over-Matured', height: 23.4 },
                { w: 47, stage: 'Over-Matured', height: 23.7 },
                { w: 48, stage: 'Over-Matured', height: 24.0 },
                { w: 49, stage: 'Over-Matured', height: 24.3 },
                { w: 50, stage: 'Over-Matured', height: 24.6 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.76 },
                { w: 10, stage: 'Seedling Establishment', height: 11.03 },
                { w: 11, stage: 'Seedling Establishment', height: 11.29 },
                { w: 12, stage: 'Pre-Grafting', height: 11.55 },
                { w: 13, stage: 'Pre-Grafting', height: 11.81 },
                { w: 14, stage: 'Pre-Grafting', height: 12.08 },
                { w: 15, stage: 'Pre-Grafting', height: 12.34 },
                { w: 16, stage: 'Grafting Ready', height: 12.6 },
                { w: 17, stage: 'Grafting Ready', height: 12.86 },
                { w: 18, stage: 'Grafting Ready', height: 13.12 },
                { w: 19, stage: 'Grafting Ready', height: 13.39 },
                { w: 20, stage: 'Market Ready', height: 13.65 },
                { w: 21, stage: 'Market Ready', height: 13.91 },
                { w: 22, stage: 'Market Ready', height: 14.17 },
                { w: 23, stage: 'Market Ready', height: 14.44 },
                { w: 24, stage: 'Market Ready', height: 14.7 },
                { w: 25, stage: 'Market Ready', height: 14.96 },
                { w: 26, stage: 'Market Ready', height: 15.22 },
                { w: 27, stage: 'Over-Matured', height: 15.49 },
                { w: 28, stage: 'Over-Matured', height: 15.75 },
                { w: 29, stage: 'Over-Matured', height: 16.01 },
                { w: 30, stage: 'Over-Matured', height: 16.28 },
                { w: 31, stage: 'Over-Matured', height: 16.54 },
                { w: 32, stage: 'Over-Matured', height: 16.8 },
                { w: 33, stage: 'Over-Matured', height: 17.06 },
                { w: 34, stage: 'Over-Matured', height: 17.32 },
                { w: 35, stage: 'Over-Matured', height: 17.59 },
                { w: 36, stage: 'Over-Matured', height: 17.85 },
                { w: 37, stage: 'Over-Matured', height: 18.11 },
                { w: 38, stage: 'Over-Matured', height: 18.38 },
                { w: 39, stage: 'Over-Matured', height: 18.64 },
                { w: 40, stage: 'Over-Matured', height: 18.9 },
                { w: 41, stage: 'Over-Matured', height: 19.16 },
                { w: 42, stage: 'Over-Matured', height: 19.43 },
                { w: 43, stage: 'Over-Matured', height: 19.69 },
                { w: 44, stage: 'Over-Matured', height: 19.95 },
                { w: 45, stage: 'Over-Matured', height: 20.21 },
                { w: 46, stage: 'Over-Matured', height: 20.47 },
                { w: 47, stage: 'Over-Matured', height: 20.74 },
                { w: 48, stage: 'Over-Matured', height: 21.0 },
                { w: 49, stage: 'Over-Matured', height: 21.26 },
                { w: 50, stage: 'Over-Matured', height: 21.53 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.38 },
                { w: 10, stage: 'Seedling Establishment', height: 11.65 },
                { w: 11, stage: 'Seedling Establishment', height: 11.93 },
                { w: 12, stage: 'Pre-Grafting', height: 12.21 },
                { w: 13, stage: 'Pre-Grafting', height: 12.49 },
                { w: 14, stage: 'Pre-Grafting', height: 12.77 },
                { w: 15, stage: 'Pre-Grafting', height: 13.04 },
                { w: 16, stage: 'Grafting Ready', height: 13.32 },
                { w: 17, stage: 'Grafting Ready', height: 13.6 },
                { w: 18, stage: 'Grafting Ready', height: 13.88 },
                { w: 19, stage: 'Grafting Ready', height: 14.15 },
                { w: 20, stage: 'Market Ready', height: 14.43 },
                { w: 21, stage: 'Market Ready', height: 14.71 },
                { w: 22, stage: 'Market Ready', height: 14.98 },
                { w: 23, stage: 'Market Ready', height: 15.26 },
                { w: 24, stage: 'Market Ready', height: 15.54 },
                { w: 25, stage: 'Market Ready', height: 15.82 },
                { w: 26, stage: 'Market Ready', height: 16.09 },
                { w: 27, stage: 'Over-Matured', height: 16.37 },
                { w: 28, stage: 'Over-Matured', height: 16.65 },
                { w: 29, stage: 'Over-Matured', height: 16.93 },
                { w: 30, stage: 'Over-Matured', height: 17.21 },
                { w: 31, stage: 'Over-Matured', height: 17.48 },
                { w: 32, stage: 'Over-Matured', height: 17.76 },
                { w: 33, stage: 'Over-Matured', height: 18.04 },
                { w: 34, stage: 'Over-Matured', height: 18.32 },
                { w: 35, stage: 'Over-Matured', height: 18.59 },
                { w: 36, stage: 'Over-Matured', height: 18.87 },
                { w: 37, stage: 'Over-Matured', height: 19.15 },
                { w: 38, stage: 'Over-Matured', height: 19.43 },
                { w: 39, stage: 'Over-Matured', height: 19.7 },
                { w: 40, stage: 'Over-Matured', height: 19.98 },
                { w: 41, stage: 'Over-Matured', height: 20.26 },
                { w: 42, stage: 'Over-Matured', height: 20.54 },
                { w: 43, stage: 'Over-Matured', height: 20.81 },
                { w: 44, stage: 'Over-Matured', height: 21.09 },
                { w: 45, stage: 'Over-Matured', height: 21.37 },
                { w: 46, stage: 'Over-Matured', height: 21.64 },
                { w: 47, stage: 'Over-Matured', height: 21.92 },
                { w: 48, stage: 'Over-Matured', height: 22.2 },
                { w: 49, stage: 'Over-Matured', height: 22.48 },
                { w: 50, stage: 'Over-Matured', height: 22.76 }
            ]
        },
        'durian': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.25 },
                { w: 10, stage: 'Seedling Establishment', height: 10.61 },
                { w: 11, stage: 'Seedling Establishment', height: 10.96 },
                { w: 12, stage: 'Vegetative Growth', height: 11.31 },
                { w: 13, stage: 'Vegetative Growth', height: 11.67 },
                { w: 14, stage: 'Vegetative Growth', height: 12.02 },
                { w: 15, stage: 'Vegetative Growth', height: 12.38 },
                { w: 16, stage: 'Vegetative Growth', height: 12.73 },
                { w: 17, stage: 'Vegetative Growth', height: 13.08 },
                { w: 18, stage: 'Vegetative Growth', height: 13.44 },
                { w: 19, stage: 'Vegetative Growth', height: 13.79 },
                { w: 20, stage: 'Vegetative Growth', height: 14.14 },
                { w: 21, stage: 'Vegetative Growth', height: 14.5 },
                { w: 22, stage: 'Vegetative Growth', height: 14.85 },
                { w: 23, stage: 'Vegetative Growth', height: 15.2 },
                { w: 24, stage: 'Pre-Grafting', height: 15.56 },
                { w: 25, stage: 'Pre-Grafting', height: 15.91 },
                { w: 26, stage: 'Pre-Grafting', height: 16.26 },
                { w: 27, stage: 'Pre-Grafting', height: 16.62 },
                { w: 28, stage: 'Grafting Ready', height: 16.97 },
                { w: 29, stage: 'Grafting Ready', height: 17.32 },
                { w: 30, stage: 'Grafting Ready', height: 17.68 },
                { w: 31, stage: 'Grafting Ready', height: 18.03 },
                { w: 32, stage: 'Market Preparation', height: 18.39 },
                { w: 33, stage: 'Market Preparation', height: 18.74 },
                { w: 34, stage: 'Market Preparation', height: 19.09 },
                { w: 35, stage: 'Market Preparation', height: 19.45 },
                { w: 36, stage: 'Market Ready', height: 19.8 },
                { w: 37, stage: 'Market Ready', height: 20.05 },
                { w: 38, stage: 'Market Ready', height: 20.3 },
                { w: 39, stage: 'Market Ready', height: 20.54 },
                { w: 40, stage: 'Market Ready', height: 20.79 },
                { w: 41, stage: 'Market Ready', height: 21.04 },
                { w: 42, stage: 'Market Ready', height: 21.29 },
                { w: 43, stage: 'Market Ready', height: 21.53 },
                { w: 44, stage: 'Market Ready', height: 21.78 },
                { w: 45, stage: 'Over-Matured', height: 22.03 },
                { w: 46, stage: 'Over-Matured', height: 22.27 },
                { w: 47, stage: 'Over-Matured', height: 22.52 },
                { w: 48, stage: 'Over-Matured', height: 22.77 },
                { w: 49, stage: 'Over-Matured', height: 23.02 },
                { w: 50, stage: 'Over-Matured', height: 23.26 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.43 },
                { w: 10, stage: 'Seedling Establishment', height: 12.86 },
                { w: 11, stage: 'Seedling Establishment', height: 13.29 },
                { w: 12, stage: 'Vegetative Growth', height: 13.71 },
                { w: 13, stage: 'Vegetative Growth', height: 14.14 },
                { w: 14, stage: 'Vegetative Growth', height: 14.57 },
                { w: 15, stage: 'Vegetative Growth', height: 15.0 },
                { w: 16, stage: 'Vegetative Growth', height: 15.43 },
                { w: 17, stage: 'Vegetative Growth', height: 15.86 },
                { w: 18, stage: 'Vegetative Growth', height: 16.29 },
                { w: 19, stage: 'Vegetative Growth', height: 16.71 },
                { w: 20, stage: 'Vegetative Growth', height: 17.14 },
                { w: 21, stage: 'Vegetative Growth', height: 17.57 },
                { w: 22, stage: 'Vegetative Growth', height: 18.0 },
                { w: 23, stage: 'Vegetative Growth', height: 18.43 },
                { w: 24, stage: 'Pre-Grafting', height: 18.86 },
                { w: 25, stage: 'Pre-Grafting', height: 19.29 },
                { w: 26, stage: 'Pre-Grafting', height: 19.71 },
                { w: 27, stage: 'Pre-Grafting', height: 20.14 },
                { w: 28, stage: 'Grafting Ready', height: 20.57 },
                { w: 29, stage: 'Grafting Ready', height: 21.0 },
                { w: 30, stage: 'Grafting Ready', height: 21.43 },
                { w: 31, stage: 'Grafting Ready', height: 21.86 },
                { w: 32, stage: 'Market Preparation', height: 22.29 },
                { w: 33, stage: 'Market Preparation', height: 22.71 },
                { w: 34, stage: 'Market Preparation', height: 23.14 },
                { w: 35, stage: 'Market Preparation', height: 23.57 },
                { w: 36, stage: 'Market Ready', height: 24.0 },
                { w: 37, stage: 'Market Ready', height: 24.3 },
                { w: 38, stage: 'Market Ready', height: 24.6 },
                { w: 39, stage: 'Market Ready', height: 24.9 },
                { w: 40, stage: 'Market Ready', height: 25.2 },
                { w: 41, stage: 'Market Ready', height: 25.5 },
                { w: 42, stage: 'Market Ready', height: 25.8 },
                { w: 43, stage: 'Market Ready', height: 26.1 },
                { w: 44, stage: 'Market Ready', height: 26.4 },
                { w: 45, stage: 'Over-Matured', height: 26.7 },
                { w: 46, stage: 'Over-Matured', height: 27.0 },
                { w: 47, stage: 'Over-Matured', height: 27.3 },
                { w: 48, stage: 'Over-Matured', height: 27.6 },
                { w: 49, stage: 'Over-Matured', height: 27.9 },
                { w: 50, stage: 'Over-Matured', height: 28.2 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.88 },
                { w: 10, stage: 'Seedling Establishment', height: 11.25 },
                { w: 11, stage: 'Seedling Establishment', height: 11.62 },
                { w: 12, stage: 'Vegetative Growth', height: 12.0 },
                { w: 13, stage: 'Vegetative Growth', height: 12.38 },
                { w: 14, stage: 'Vegetative Growth', height: 12.75 },
                { w: 15, stage: 'Vegetative Growth', height: 13.12 },
                { w: 16, stage: 'Vegetative Growth', height: 13.5 },
                { w: 17, stage: 'Vegetative Growth', height: 13.88 },
                { w: 18, stage: 'Vegetative Growth', height: 14.25 },
                { w: 19, stage: 'Vegetative Growth', height: 14.62 },
                { w: 20, stage: 'Vegetative Growth', height: 15.0 },
                { w: 21, stage: 'Vegetative Growth', height: 15.37 },
                { w: 22, stage: 'Vegetative Growth', height: 15.75 },
                { w: 23, stage: 'Vegetative Growth', height: 16.12 },
                { w: 24, stage: 'Pre-Grafting', height: 16.5 },
                { w: 25, stage: 'Pre-Grafting', height: 16.88 },
                { w: 26, stage: 'Pre-Grafting', height: 17.25 },
                { w: 27, stage: 'Pre-Grafting', height: 17.62 },
                { w: 28, stage: 'Grafting Ready', height: 18.0 },
                { w: 29, stage: 'Grafting Ready', height: 18.38 },
                { w: 30, stage: 'Grafting Ready', height: 18.75 },
                { w: 31, stage: 'Grafting Ready', height: 19.12 },
                { w: 32, stage: 'Market Preparation', height: 19.5 },
                { w: 33, stage: 'Market Preparation', height: 19.88 },
                { w: 34, stage: 'Market Preparation', height: 20.25 },
                { w: 35, stage: 'Market Preparation', height: 20.62 },
                { w: 36, stage: 'Market Ready', height: 21.0 },
                { w: 37, stage: 'Market Ready', height: 21.26 },
                { w: 38, stage: 'Market Ready', height: 21.53 },
                { w: 39, stage: 'Market Ready', height: 21.79 },
                { w: 40, stage: 'Market Ready', height: 22.05 },
                { w: 41, stage: 'Market Ready', height: 22.31 },
                { w: 42, stage: 'Market Ready', height: 22.57 },
                { w: 43, stage: 'Market Ready', height: 22.84 },
                { w: 44, stage: 'Market Ready', height: 23.1 },
                { w: 45, stage: 'Over-Matured', height: 23.36 },
                { w: 46, stage: 'Over-Matured', height: 23.62 },
                { w: 47, stage: 'Over-Matured', height: 23.89 },
                { w: 48, stage: 'Over-Matured', height: 24.15 },
                { w: 49, stage: 'Over-Matured', height: 24.41 },
                { w: 50, stage: 'Over-Matured', height: 24.68 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.5 },
                { w: 10, stage: 'Seedling Establishment', height: 11.89 },
                { w: 11, stage: 'Seedling Establishment', height: 12.29 },
                { w: 12, stage: 'Vegetative Growth', height: 12.69 },
                { w: 13, stage: 'Vegetative Growth', height: 13.08 },
                { w: 14, stage: 'Vegetative Growth', height: 13.48 },
                { w: 15, stage: 'Vegetative Growth', height: 13.88 },
                { w: 16, stage: 'Vegetative Growth', height: 14.27 },
                { w: 17, stage: 'Vegetative Growth', height: 14.67 },
                { w: 18, stage: 'Vegetative Growth', height: 15.06 },
                { w: 19, stage: 'Vegetative Growth', height: 15.46 },
                { w: 20, stage: 'Vegetative Growth', height: 15.86 },
                { w: 21, stage: 'Vegetative Growth', height: 16.25 },
                { w: 22, stage: 'Vegetative Growth', height: 16.65 },
                { w: 23, stage: 'Vegetative Growth', height: 17.05 },
                { w: 24, stage: 'Pre-Grafting', height: 17.44 },
                { w: 25, stage: 'Pre-Grafting', height: 17.84 },
                { w: 26, stage: 'Pre-Grafting', height: 18.24 },
                { w: 27, stage: 'Pre-Grafting', height: 18.63 },
                { w: 28, stage: 'Grafting Ready', height: 19.03 },
                { w: 29, stage: 'Grafting Ready', height: 19.43 },
                { w: 30, stage: 'Grafting Ready', height: 19.82 },
                { w: 31, stage: 'Grafting Ready', height: 20.22 },
                { w: 32, stage: 'Market Preparation', height: 20.61 },
                { w: 33, stage: 'Market Preparation', height: 21.01 },
                { w: 34, stage: 'Market Preparation', height: 21.41 },
                { w: 35, stage: 'Market Preparation', height: 21.8 },
                { w: 36, stage: 'Market Ready', height: 22.2 },
                { w: 37, stage: 'Market Ready', height: 22.48 },
                { w: 38, stage: 'Market Ready', height: 22.76 },
                { w: 39, stage: 'Market Ready', height: 23.03 },
                { w: 40, stage: 'Market Ready', height: 23.31 },
                { w: 41, stage: 'Market Ready', height: 23.59 },
                { w: 42, stage: 'Market Ready', height: 23.87 },
                { w: 43, stage: 'Market Ready', height: 24.14 },
                { w: 44, stage: 'Market Ready', height: 24.42 },
                { w: 45, stage: 'Over-Matured', height: 24.7 },
                { w: 46, stage: 'Over-Matured', height: 24.98 },
                { w: 47, stage: 'Over-Matured', height: 25.25 },
                { w: 48, stage: 'Over-Matured', height: 25.53 },
                { w: 49, stage: 'Over-Matured', height: 25.81 },
                { w: 50, stage: 'Over-Matured', height: 26.09 }
            ]
        },
        'lanzones': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.16 },
                { w: 10, stage: 'Seedling Establishment', height: 10.42 },
                { w: 11, stage: 'Seedling Establishment', height: 10.68 },
                { w: 12, stage: 'Vegetative Growth', height: 10.94 },
                { w: 13, stage: 'Vegetative Growth', height: 11.2 },
                { w: 14, stage: 'Vegetative Growth', height: 11.46 },
                { w: 15, stage: 'Vegetative Growth', height: 11.72 },
                { w: 16, stage: 'Vegetative Growth', height: 11.98 },
                { w: 17, stage: 'Vegetative Growth', height: 12.24 },
                { w: 18, stage: 'Pre-Grafting', height: 12.51 },
                { w: 19, stage: 'Pre-Grafting', height: 12.77 },
                { w: 20, stage: 'Pre-Grafting', height: 13.03 },
                { w: 21, stage: 'Pre-Grafting', height: 13.29 },
                { w: 22, stage: 'Grafting Ready', height: 13.55 },
                { w: 23, stage: 'Grafting Ready', height: 13.81 },
                { w: 24, stage: 'Grafting Ready', height: 14.07 },
                { w: 25, stage: 'Grafting Ready', height: 14.33 },
                { w: 26, stage: 'Market Preparation', height: 14.59 },
                { w: 27, stage: 'Market Ready', height: 14.85 },
                { w: 28, stage: 'Market Ready', height: 15.1 },
                { w: 29, stage: 'Market Ready', height: 15.35 },
                { w: 30, stage: 'Market Ready', height: 15.59 },
                { w: 31, stage: 'Market Ready', height: 15.84 },
                { w: 32, stage: 'Market Ready', height: 16.09 },
                { w: 33, stage: 'Market Ready', height: 16.34 },
                { w: 34, stage: 'Market Ready', height: 16.58 },
                { w: 35, stage: 'Market Ready', height: 16.83 },
                { w: 36, stage: 'Over-Matured', height: 17.08 },
                { w: 37, stage: 'Over-Matured', height: 17.32 },
                { w: 38, stage: 'Over-Matured', height: 17.57 },
                { w: 39, stage: 'Over-Matured', height: 17.82 },
                { w: 40, stage: 'Over-Matured', height: 18.07 },
                { w: 41, stage: 'Over-Matured', height: 18.31 },
                { w: 42, stage: 'Over-Matured', height: 18.56 },
                { w: 43, stage: 'Over-Matured', height: 18.81 },
                { w: 44, stage: 'Over-Matured', height: 19.06 },
                { w: 45, stage: 'Over-Matured', height: 19.3 },
                { w: 46, stage: 'Over-Matured', height: 19.55 },
                { w: 47, stage: 'Over-Matured', height: 19.8 },
                { w: 48, stage: 'Over-Matured', height: 20.05 },
                { w: 49, stage: 'Over-Matured', height: 20.3 },
                { w: 50, stage: 'Over-Matured', height: 20.54 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.32 },
                { w: 10, stage: 'Seedling Establishment', height: 12.63 },
                { w: 11, stage: 'Seedling Establishment', height: 12.95 },
                { w: 12, stage: 'Vegetative Growth', height: 13.26 },
                { w: 13, stage: 'Vegetative Growth', height: 13.58 },
                { w: 14, stage: 'Vegetative Growth', height: 13.89 },
                { w: 15, stage: 'Vegetative Growth', height: 14.21 },
                { w: 16, stage: 'Vegetative Growth', height: 14.53 },
                { w: 17, stage: 'Vegetative Growth', height: 14.84 },
                { w: 18, stage: 'Pre-Grafting', height: 15.16 },
                { w: 19, stage: 'Pre-Grafting', height: 15.47 },
                { w: 20, stage: 'Pre-Grafting', height: 15.79 },
                { w: 21, stage: 'Pre-Grafting', height: 16.11 },
                { w: 22, stage: 'Grafting Ready', height: 16.42 },
                { w: 23, stage: 'Grafting Ready', height: 16.74 },
                { w: 24, stage: 'Grafting Ready', height: 17.05 },
                { w: 25, stage: 'Grafting Ready', height: 17.37 },
                { w: 26, stage: 'Market Preparation', height: 17.68 },
                { w: 27, stage: 'Market Ready', height: 18.0 },
                { w: 28, stage: 'Market Ready', height: 18.3 },
                { w: 29, stage: 'Market Ready', height: 18.6 },
                { w: 30, stage: 'Market Ready', height: 18.9 },
                { w: 31, stage: 'Market Ready', height: 19.2 },
                { w: 32, stage: 'Market Ready', height: 19.5 },
                { w: 33, stage: 'Market Ready', height: 19.8 },
                { w: 34, stage: 'Market Ready', height: 20.1 },
                { w: 35, stage: 'Market Ready', height: 20.4 },
                { w: 36, stage: 'Over-Matured', height: 20.7 },
                { w: 37, stage: 'Over-Matured', height: 21.0 },
                { w: 38, stage: 'Over-Matured', height: 21.3 },
                { w: 39, stage: 'Over-Matured', height: 21.6 },
                { w: 40, stage: 'Over-Matured', height: 21.9 },
                { w: 41, stage: 'Over-Matured', height: 22.2 },
                { w: 42, stage: 'Over-Matured', height: 22.5 },
                { w: 43, stage: 'Over-Matured', height: 22.8 },
                { w: 44, stage: 'Over-Matured', height: 23.1 },
                { w: 45, stage: 'Over-Matured', height: 23.4 },
                { w: 46, stage: 'Over-Matured', height: 23.7 },
                { w: 47, stage: 'Over-Matured', height: 24.0 },
                { w: 48, stage: 'Over-Matured', height: 24.3 },
                { w: 49, stage: 'Over-Matured', height: 24.6 },
                { w: 50, stage: 'Over-Matured', height: 24.9 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.78 },
                { w: 10, stage: 'Seedling Establishment', height: 11.05 },
                { w: 11, stage: 'Seedling Establishment', height: 11.33 },
                { w: 12, stage: 'Vegetative Growth', height: 11.61 },
                { w: 13, stage: 'Vegetative Growth', height: 11.88 },
                { w: 14, stage: 'Vegetative Growth', height: 12.16 },
                { w: 15, stage: 'Vegetative Growth', height: 12.43 },
                { w: 16, stage: 'Vegetative Growth', height: 12.71 },
                { w: 17, stage: 'Vegetative Growth', height: 12.99 },
                { w: 18, stage: 'Pre-Grafting', height: 13.26 },
                { w: 19, stage: 'Pre-Grafting', height: 13.54 },
                { w: 20, stage: 'Pre-Grafting', height: 13.82 },
                { w: 21, stage: 'Pre-Grafting', height: 14.09 },
                { w: 22, stage: 'Grafting Ready', height: 14.37 },
                { w: 23, stage: 'Grafting Ready', height: 14.64 },
                { w: 24, stage: 'Grafting Ready', height: 14.92 },
                { w: 25, stage: 'Grafting Ready', height: 15.2 },
                { w: 26, stage: 'Market Preparation', height: 15.47 },
                { w: 27, stage: 'Market Ready', height: 15.75 },
                { w: 28, stage: 'Market Ready', height: 16.01 },
                { w: 29, stage: 'Market Ready', height: 16.28 },
                { w: 30, stage: 'Market Ready', height: 16.54 },
                { w: 31, stage: 'Market Ready', height: 16.8 },
                { w: 32, stage: 'Market Ready', height: 17.06 },
                { w: 33, stage: 'Market Ready', height: 17.32 },
                { w: 34, stage: 'Market Ready', height: 17.59 },
                { w: 35, stage: 'Market Ready', height: 17.85 },
                { w: 36, stage: 'Over-Matured', height: 18.11 },
                { w: 37, stage: 'Over-Matured', height: 18.38 },
                { w: 38, stage: 'Over-Matured', height: 18.64 },
                { w: 39, stage: 'Over-Matured', height: 18.9 },
                { w: 40, stage: 'Over-Matured', height: 19.16 },
                { w: 41, stage: 'Over-Matured', height: 19.43 },
                { w: 42, stage: 'Over-Matured', height: 19.69 },
                { w: 43, stage: 'Over-Matured', height: 19.95 },
                { w: 44, stage: 'Over-Matured', height: 20.21 },
                { w: 45, stage: 'Over-Matured', height: 20.47 },
                { w: 46, stage: 'Over-Matured', height: 20.74 },
                { w: 47, stage: 'Over-Matured', height: 21.0 },
                { w: 48, stage: 'Over-Matured', height: 21.26 },
                { w: 49, stage: 'Over-Matured', height: 21.53 },
                { w: 50, stage: 'Over-Matured', height: 21.79 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.39 },
                { w: 10, stage: 'Seedling Establishment', height: 11.68 },
                { w: 11, stage: 'Seedling Establishment', height: 11.98 },
                { w: 12, stage: 'Vegetative Growth', height: 12.27 },
                { w: 13, stage: 'Vegetative Growth', height: 12.56 },
                { w: 14, stage: 'Vegetative Growth', height: 12.85 },
                { w: 15, stage: 'Vegetative Growth', height: 13.14 },
                { w: 16, stage: 'Vegetative Growth', height: 13.44 },
                { w: 17, stage: 'Vegetative Growth', height: 13.73 },
                { w: 18, stage: 'Pre-Grafting', height: 14.02 },
                { w: 19, stage: 'Pre-Grafting', height: 14.31 },
                { w: 20, stage: 'Pre-Grafting', height: 14.61 },
                { w: 21, stage: 'Pre-Grafting', height: 14.9 },
                { w: 22, stage: 'Grafting Ready', height: 15.19 },
                { w: 23, stage: 'Grafting Ready', height: 15.48 },
                { w: 24, stage: 'Grafting Ready', height: 15.77 },
                { w: 25, stage: 'Grafting Ready', height: 16.07 },
                { w: 26, stage: 'Market Preparation', height: 16.36 },
                { w: 27, stage: 'Market Ready', height: 16.65 },
                { w: 28, stage: 'Market Ready', height: 16.93 },
                { w: 29, stage: 'Market Ready', height: 17.21 },
                { w: 30, stage: 'Market Ready', height: 17.48 },
                { w: 31, stage: 'Market Ready', height: 17.76 },
                { w: 32, stage: 'Market Ready', height: 18.04 },
                { w: 33, stage: 'Market Ready', height: 18.32 },
                { w: 34, stage: 'Market Ready', height: 18.59 },
                { w: 35, stage: 'Market Ready', height: 18.87 },
                { w: 36, stage: 'Over-Matured', height: 19.15 },
                { w: 37, stage: 'Over-Matured', height: 19.43 },
                { w: 38, stage: 'Over-Matured', height: 19.7 },
                { w: 39, stage: 'Over-Matured', height: 19.98 },
                { w: 40, stage: 'Over-Matured', height: 20.26 },
                { w: 41, stage: 'Over-Matured', height: 20.54 },
                { w: 42, stage: 'Over-Matured', height: 20.81 },
                { w: 43, stage: 'Over-Matured', height: 21.09 },
                { w: 44, stage: 'Over-Matured', height: 21.37 },
                { w: 45, stage: 'Over-Matured', height: 21.64 },
                { w: 46, stage: 'Over-Matured', height: 21.92 },
                { w: 47, stage: 'Over-Matured', height: 22.2 },
                { w: 48, stage: 'Over-Matured', height: 22.48 },
                { w: 49, stage: 'Over-Matured', height: 22.76 },
                { w: 50, stage: 'Over-Matured', height: 23.03 }
            ]
        },
        'rambutan': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.26 },
                { w: 10, stage: 'Seedling Establishment', height: 10.62 },
                { w: 11, stage: 'Seedling Establishment', height: 10.98 },
                { w: 12, stage: 'Vegetative Growth', height: 11.34 },
                { w: 13, stage: 'Vegetative Growth', height: 11.7 },
                { w: 14, stage: 'Vegetative Growth', height: 12.07 },
                { w: 15, stage: 'Vegetative Growth', height: 12.43 },
                { w: 16, stage: 'Vegetative Growth', height: 12.79 },
                { w: 17, stage: 'Vegetative Growth', height: 13.15 },
                { w: 18, stage: 'Vegetative Growth', height: 13.51 },
                { w: 19, stage: 'Vegetative Growth', height: 13.87 },
                { w: 20, stage: 'Pre-Grafting', height: 14.23 },
                { w: 21, stage: 'Pre-Grafting', height: 14.59 },
                { w: 22, stage: 'Pre-Grafting', height: 14.95 },
                { w: 23, stage: 'Pre-Grafting', height: 15.31 },
                { w: 24, stage: 'Grafting Ready', height: 15.67 },
                { w: 25, stage: 'Grafting Ready', height: 16.04 },
                { w: 26, stage: 'Grafting Ready', height: 16.4 },
                { w: 27, stage: 'Grafting Ready', height: 16.76 },
                { w: 28, stage: 'Market Preparation', height: 17.12 },
                { w: 29, stage: 'Market Preparation', height: 17.48 },
                { w: 30, stage: 'Market Preparation', height: 17.84 },
                { w: 31, stage: 'Market Preparation', height: 18.2 },
                { w: 32, stage: 'Market Ready', height: 18.56 },
                { w: 33, stage: 'Market Ready', height: 18.81 },
                { w: 34, stage: 'Market Ready', height: 19.06 },
                { w: 35, stage: 'Market Ready', height: 19.3 },
                { w: 36, stage: 'Market Ready', height: 19.55 },
                { w: 37, stage: 'Market Ready', height: 19.8 },
                { w: 38, stage: 'Market Ready', height: 20.05 },
                { w: 39, stage: 'Market Ready', height: 20.3 },
                { w: 40, stage: 'Market Ready', height: 20.54 },
                { w: 41, stage: 'Over-Matured', height: 20.79 },
                { w: 42, stage: 'Over-Matured', height: 21.04 },
                { w: 43, stage: 'Over-Matured', height: 21.29 },
                { w: 44, stage: 'Over-Matured', height: 21.53 },
                { w: 45, stage: 'Over-Matured', height: 21.78 },
                { w: 46, stage: 'Over-Matured', height: 22.03 },
                { w: 47, stage: 'Over-Matured', height: 22.27 },
                { w: 48, stage: 'Over-Matured', height: 22.52 },
                { w: 49, stage: 'Over-Matured', height: 22.77 },
                { w: 50, stage: 'Over-Matured', height: 23.02 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.44 },
                { w: 10, stage: 'Seedling Establishment', height: 12.88 },
                { w: 11, stage: 'Seedling Establishment', height: 13.31 },
                { w: 12, stage: 'Vegetative Growth', height: 13.75 },
                { w: 13, stage: 'Vegetative Growth', height: 14.19 },
                { w: 14, stage: 'Vegetative Growth', height: 14.62 },
                { w: 15, stage: 'Vegetative Growth', height: 15.06 },
                { w: 16, stage: 'Vegetative Growth', height: 15.5 },
                { w: 17, stage: 'Vegetative Growth', height: 15.94 },
                { w: 18, stage: 'Vegetative Growth', height: 16.38 },
                { w: 19, stage: 'Vegetative Growth', height: 16.81 },
                { w: 20, stage: 'Pre-Grafting', height: 17.25 },
                { w: 21, stage: 'Pre-Grafting', height: 17.69 },
                { w: 22, stage: 'Pre-Grafting', height: 18.12 },
                { w: 23, stage: 'Pre-Grafting', height: 18.56 },
                { w: 24, stage: 'Grafting Ready', height: 19.0 },
                { w: 25, stage: 'Grafting Ready', height: 19.44 },
                { w: 26, stage: 'Grafting Ready', height: 19.88 },
                { w: 27, stage: 'Grafting Ready', height: 20.31 },
                { w: 28, stage: 'Market Preparation', height: 20.75 },
                { w: 29, stage: 'Market Preparation', height: 21.19 },
                { w: 30, stage: 'Market Preparation', height: 21.62 },
                { w: 31, stage: 'Market Preparation', height: 22.06 },
                { w: 32, stage: 'Market Ready', height: 22.5 },
                { w: 33, stage: 'Market Ready', height: 22.8 },
                { w: 34, stage: 'Market Ready', height: 23.1 },
                { w: 35, stage: 'Market Ready', height: 23.4 },
                { w: 36, stage: 'Market Ready', height: 23.7 },
                { w: 37, stage: 'Market Ready', height: 24.0 },
                { w: 38, stage: 'Market Ready', height: 24.3 },
                { w: 39, stage: 'Market Ready', height: 24.6 },
                { w: 40, stage: 'Market Ready', height: 24.9 },
                { w: 41, stage: 'Over-Matured', height: 25.2 },
                { w: 42, stage: 'Over-Matured', height: 25.5 },
                { w: 43, stage: 'Over-Matured', height: 25.8 },
                { w: 44, stage: 'Over-Matured', height: 26.1 },
                { w: 45, stage: 'Over-Matured', height: 26.4 },
                { w: 46, stage: 'Over-Matured', height: 26.7 },
                { w: 47, stage: 'Over-Matured', height: 27.0 },
                { w: 48, stage: 'Over-Matured', height: 27.3 },
                { w: 49, stage: 'Over-Matured', height: 27.6 },
                { w: 50, stage: 'Over-Matured', height: 27.9 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.88 },
                { w: 10, stage: 'Seedling Establishment', height: 11.27 },
                { w: 11, stage: 'Seedling Establishment', height: 11.65 },
                { w: 12, stage: 'Vegetative Growth', height: 12.03 },
                { w: 13, stage: 'Vegetative Growth', height: 12.41 },
                { w: 14, stage: 'Vegetative Growth', height: 12.8 },
                { w: 15, stage: 'Vegetative Growth', height: 13.18 },
                { w: 16, stage: 'Vegetative Growth', height: 13.56 },
                { w: 17, stage: 'Vegetative Growth', height: 13.95 },
                { w: 18, stage: 'Vegetative Growth', height: 14.33 },
                { w: 19, stage: 'Vegetative Growth', height: 14.71 },
                { w: 20, stage: 'Pre-Grafting', height: 15.09 },
                { w: 21, stage: 'Pre-Grafting', height: 15.48 },
                { w: 22, stage: 'Pre-Grafting', height: 15.86 },
                { w: 23, stage: 'Pre-Grafting', height: 16.24 },
                { w: 24, stage: 'Grafting Ready', height: 16.62 },
                { w: 25, stage: 'Grafting Ready', height: 17.01 },
                { w: 26, stage: 'Grafting Ready', height: 17.39 },
                { w: 27, stage: 'Grafting Ready', height: 17.77 },
                { w: 28, stage: 'Market Preparation', height: 18.16 },
                { w: 29, stage: 'Market Preparation', height: 18.54 },
                { w: 30, stage: 'Market Preparation', height: 18.92 },
                { w: 31, stage: 'Market Preparation', height: 19.3 },
                { w: 32, stage: 'Market Ready', height: 19.69 },
                { w: 33, stage: 'Market Ready', height: 19.95 },
                { w: 34, stage: 'Market Ready', height: 20.21 },
                { w: 35, stage: 'Market Ready', height: 20.47 },
                { w: 36, stage: 'Market Ready', height: 20.74 },
                { w: 37, stage: 'Market Ready', height: 21.0 },
                { w: 38, stage: 'Market Ready', height: 21.26 },
                { w: 39, stage: 'Market Ready', height: 21.53 },
                { w: 40, stage: 'Market Ready', height: 21.79 },
                { w: 41, stage: 'Over-Matured', height: 22.05 },
                { w: 42, stage: 'Over-Matured', height: 22.31 },
                { w: 43, stage: 'Over-Matured', height: 22.57 },
                { w: 44, stage: 'Over-Matured', height: 22.84 },
                { w: 45, stage: 'Over-Matured', height: 23.1 },
                { w: 46, stage: 'Over-Matured', height: 23.36 },
                { w: 47, stage: 'Over-Matured', height: 23.62 },
                { w: 48, stage: 'Over-Matured', height: 23.89 },
                { w: 49, stage: 'Over-Matured', height: 24.15 },
                { w: 50, stage: 'Over-Matured', height: 24.41 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.5 },
                { w: 10, stage: 'Seedling Establishment', height: 11.91 },
                { w: 11, stage: 'Seedling Establishment', height: 12.31 },
                { w: 12, stage: 'Vegetative Growth', height: 12.72 },
                { w: 13, stage: 'Vegetative Growth', height: 13.12 },
                { w: 14, stage: 'Vegetative Growth', height: 13.53 },
                { w: 15, stage: 'Vegetative Growth', height: 13.93 },
                { w: 16, stage: 'Vegetative Growth', height: 14.34 },
                { w: 17, stage: 'Vegetative Growth', height: 14.74 },
                { w: 18, stage: 'Vegetative Growth', height: 15.15 },
                { w: 19, stage: 'Vegetative Growth', height: 15.55 },
                { w: 20, stage: 'Pre-Grafting', height: 15.96 },
                { w: 21, stage: 'Pre-Grafting', height: 16.36 },
                { w: 22, stage: 'Pre-Grafting', height: 16.77 },
                { w: 23, stage: 'Pre-Grafting', height: 17.17 },
                { w: 24, stage: 'Grafting Ready', height: 17.57 },
                { w: 25, stage: 'Grafting Ready', height: 17.98 },
                { w: 26, stage: 'Grafting Ready', height: 18.38 },
                { w: 27, stage: 'Grafting Ready', height: 18.79 },
                { w: 28, stage: 'Market Preparation', height: 19.19 },
                { w: 29, stage: 'Market Preparation', height: 19.6 },
                { w: 30, stage: 'Market Preparation', height: 20.0 },
                { w: 31, stage: 'Market Preparation', height: 20.41 },
                { w: 32, stage: 'Market Ready', height: 20.81 },
                { w: 33, stage: 'Market Ready', height: 21.09 },
                { w: 34, stage: 'Market Ready', height: 21.37 },
                { w: 35, stage: 'Market Ready', height: 21.64 },
                { w: 36, stage: 'Market Ready', height: 21.92 },
                { w: 37, stage: 'Market Ready', height: 22.2 },
                { w: 38, stage: 'Market Ready', height: 22.48 },
                { w: 39, stage: 'Market Ready', height: 22.76 },
                { w: 40, stage: 'Market Ready', height: 23.03 },
                { w: 41, stage: 'Over-Matured', height: 23.31 },
                { w: 42, stage: 'Over-Matured', height: 23.59 },
                { w: 43, stage: 'Over-Matured', height: 23.87 },
                { w: 44, stage: 'Over-Matured', height: 24.14 },
                { w: 45, stage: 'Over-Matured', height: 24.42 },
                { w: 46, stage: 'Over-Matured', height: 24.7 },
                { w: 47, stage: 'Over-Matured', height: 24.98 },
                { w: 48, stage: 'Over-Matured', height: 25.25 },
                { w: 49, stage: 'Over-Matured', height: 25.53 },
                { w: 50, stage: 'Over-Matured', height: 25.81 }
            ]
        },
        'pomelo': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.38 },
                { w: 10, stage: 'Seedling Establishment', height: 10.85 },
                { w: 11, stage: 'Seedling Establishment', height: 11.33 },
                { w: 12, stage: 'Vegetative Growth', height: 11.8 },
                { w: 13, stage: 'Vegetative Growth', height: 12.28 },
                { w: 14, stage: 'Vegetative Growth', height: 12.76 },
                { w: 15, stage: 'Vegetative Growth', height: 13.23 },
                { w: 16, stage: 'Vegetative Growth', height: 13.71 },
                { w: 17, stage: 'Vegetative Growth', height: 14.18 },
                { w: 18, stage: 'Vegetative Growth', height: 14.66 },
                { w: 19, stage: 'Vegetative Growth', height: 15.14 },
                { w: 20, stage: 'Vegetative Growth', height: 15.61 },
                { w: 21, stage: 'Vegetative Growth', height: 16.09 },
                { w: 22, stage: 'Pre-Grafting', height: 16.56 },
                { w: 23, stage: 'Pre-Grafting', height: 17.04 },
                { w: 24, stage: 'Pre-Grafting', height: 17.52 },
                { w: 25, stage: 'Pre-Grafting', height: 17.99 },
                { w: 26, stage: 'Grafting Ready', height: 18.47 },
                { w: 27, stage: 'Grafting Ready', height: 18.94 },
                { w: 28, stage: 'Grafting Ready', height: 19.42 },
                { w: 29, stage: 'Grafting Ready', height: 19.9 },
                { w: 30, stage: 'Market Preparation', height: 20.37 },
                { w: 31, stage: 'Market Preparation', height: 20.85 },
                { w: 32, stage: 'Market Preparation', height: 21.32 },
                { w: 33, stage: 'Market Preparation', height: 21.8 },
                { w: 34, stage: 'Market Ready', height: 22.27 },
                { w: 35, stage: 'Market Ready', height: 22.52 },
                { w: 36, stage: 'Market Ready', height: 22.77 },
                { w: 37, stage: 'Market Ready', height: 23.02 },
                { w: 38, stage: 'Market Ready', height: 23.26 },
                { w: 39, stage: 'Market Ready', height: 23.51 },
                { w: 40, stage: 'Market Ready', height: 23.76 },
                { w: 41, stage: 'Market Ready', height: 24.01 },
                { w: 42, stage: 'Market Ready', height: 24.25 },
                { w: 43, stage: 'Over-Matured', height: 24.5 },
                { w: 44, stage: 'Over-Matured', height: 24.75 },
                { w: 45, stage: 'Over-Matured', height: 25.0 },
                { w: 46, stage: 'Over-Matured', height: 25.25 },
                { w: 47, stage: 'Over-Matured', height: 25.49 },
                { w: 48, stage: 'Over-Matured', height: 25.74 },
                { w: 49, stage: 'Over-Matured', height: 25.99 },
                { w: 50, stage: 'Over-Matured', height: 26.23 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.58 },
                { w: 10, stage: 'Seedling Establishment', height: 13.15 },
                { w: 11, stage: 'Seedling Establishment', height: 13.73 },
                { w: 12, stage: 'Vegetative Growth', height: 14.31 },
                { w: 13, stage: 'Vegetative Growth', height: 14.88 },
                { w: 14, stage: 'Vegetative Growth', height: 15.46 },
                { w: 15, stage: 'Vegetative Growth', height: 16.04 },
                { w: 16, stage: 'Vegetative Growth', height: 16.62 },
                { w: 17, stage: 'Vegetative Growth', height: 17.19 },
                { w: 18, stage: 'Vegetative Growth', height: 17.77 },
                { w: 19, stage: 'Vegetative Growth', height: 18.35 },
                { w: 20, stage: 'Vegetative Growth', height: 18.92 },
                { w: 21, stage: 'Vegetative Growth', height: 19.5 },
                { w: 22, stage: 'Pre-Grafting', height: 20.08 },
                { w: 23, stage: 'Pre-Grafting', height: 20.65 },
                { w: 24, stage: 'Pre-Grafting', height: 21.23 },
                { w: 25, stage: 'Pre-Grafting', height: 21.81 },
                { w: 26, stage: 'Grafting Ready', height: 22.38 },
                { w: 27, stage: 'Grafting Ready', height: 22.96 },
                { w: 28, stage: 'Grafting Ready', height: 23.54 },
                { w: 29, stage: 'Grafting Ready', height: 24.12 },
                { w: 30, stage: 'Market Preparation', height: 24.69 },
                { w: 31, stage: 'Market Preparation', height: 25.27 },
                { w: 32, stage: 'Market Preparation', height: 25.85 },
                { w: 33, stage: 'Market Preparation', height: 26.42 },
                { w: 34, stage: 'Market Ready', height: 27.0 },
                { w: 35, stage: 'Market Ready', height: 27.3 },
                { w: 36, stage: 'Market Ready', height: 27.6 },
                { w: 37, stage: 'Market Ready', height: 27.9 },
                { w: 38, stage: 'Market Ready', height: 28.2 },
                { w: 39, stage: 'Market Ready', height: 28.5 },
                { w: 40, stage: 'Market Ready', height: 28.8 },
                { w: 41, stage: 'Market Ready', height: 29.1 },
                { w: 42, stage: 'Market Ready', height: 29.4 },
                { w: 43, stage: 'Over-Matured', height: 29.7 },
                { w: 44, stage: 'Over-Matured', height: 30.0 },
                { w: 45, stage: 'Over-Matured', height: 30.3 },
                { w: 46, stage: 'Over-Matured', height: 30.6 },
                { w: 47, stage: 'Over-Matured', height: 30.9 },
                { w: 48, stage: 'Over-Matured', height: 31.2 },
                { w: 49, stage: 'Over-Matured', height: 31.5 },
                { w: 50, stage: 'Over-Matured', height: 31.8 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 11.0 },
                { w: 10, stage: 'Seedling Establishment', height: 11.51 },
                { w: 11, stage: 'Seedling Establishment', height: 12.01 },
                { w: 12, stage: 'Vegetative Growth', height: 12.52 },
                { w: 13, stage: 'Vegetative Growth', height: 13.02 },
                { w: 14, stage: 'Vegetative Growth', height: 13.53 },
                { w: 15, stage: 'Vegetative Growth', height: 14.03 },
                { w: 16, stage: 'Vegetative Growth', height: 14.54 },
                { w: 17, stage: 'Vegetative Growth', height: 15.04 },
                { w: 18, stage: 'Vegetative Growth', height: 15.55 },
                { w: 19, stage: 'Vegetative Growth', height: 16.05 },
                { w: 20, stage: 'Vegetative Growth', height: 16.56 },
                { w: 21, stage: 'Vegetative Growth', height: 17.06 },
                { w: 22, stage: 'Pre-Grafting', height: 17.57 },
                { w: 23, stage: 'Pre-Grafting', height: 18.07 },
                { w: 24, stage: 'Pre-Grafting', height: 18.58 },
                { w: 25, stage: 'Pre-Grafting', height: 19.08 },
                { w: 26, stage: 'Grafting Ready', height: 19.59 },
                { w: 27, stage: 'Grafting Ready', height: 20.09 },
                { w: 28, stage: 'Grafting Ready', height: 20.6 },
                { w: 29, stage: 'Grafting Ready', height: 21.1 },
                { w: 30, stage: 'Market Preparation', height: 21.61 },
                { w: 31, stage: 'Market Preparation', height: 22.11 },
                { w: 32, stage: 'Market Preparation', height: 22.62 },
                { w: 33, stage: 'Market Preparation', height: 23.12 },
                { w: 34, stage: 'Market Ready', height: 23.62 },
                { w: 35, stage: 'Market Ready', height: 23.89 },
                { w: 36, stage: 'Market Ready', height: 24.15 },
                { w: 37, stage: 'Market Ready', height: 24.41 },
                { w: 38, stage: 'Market Ready', height: 24.68 },
                { w: 39, stage: 'Market Ready', height: 24.94 },
                { w: 40, stage: 'Market Ready', height: 25.2 },
                { w: 41, stage: 'Market Ready', height: 25.46 },
                { w: 42, stage: 'Market Ready', height: 25.72 },
                { w: 43, stage: 'Over-Matured', height: 25.99 },
                { w: 44, stage: 'Over-Matured', height: 26.25 },
                { w: 45, stage: 'Over-Matured', height: 26.51 },
                { w: 46, stage: 'Over-Matured', height: 26.78 },
                { w: 47, stage: 'Over-Matured', height: 27.04 },
                { w: 48, stage: 'Over-Matured', height: 27.3 },
                { w: 49, stage: 'Over-Matured', height: 27.56 },
                { w: 50, stage: 'Over-Matured', height: 27.82 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.63 },
                { w: 10, stage: 'Seedling Establishment', height: 12.17 },
                { w: 11, stage: 'Seedling Establishment', height: 12.7 },
                { w: 12, stage: 'Vegetative Growth', height: 13.23 },
                { w: 13, stage: 'Vegetative Growth', height: 13.77 },
                { w: 14, stage: 'Vegetative Growth', height: 14.3 },
                { w: 15, stage: 'Vegetative Growth', height: 14.84 },
                { w: 16, stage: 'Vegetative Growth', height: 15.37 },
                { w: 17, stage: 'Vegetative Growth', height: 15.9 },
                { w: 18, stage: 'Vegetative Growth', height: 16.44 },
                { w: 19, stage: 'Vegetative Growth', height: 16.97 },
                { w: 20, stage: 'Vegetative Growth', height: 17.5 },
                { w: 21, stage: 'Vegetative Growth', height: 18.04 },
                { w: 22, stage: 'Pre-Grafting', height: 18.57 },
                { w: 23, stage: 'Pre-Grafting', height: 19.1 },
                { w: 24, stage: 'Pre-Grafting', height: 19.64 },
                { w: 25, stage: 'Pre-Grafting', height: 20.17 },
                { w: 26, stage: 'Grafting Ready', height: 20.71 },
                { w: 27, stage: 'Grafting Ready', height: 21.24 },
                { w: 28, stage: 'Grafting Ready', height: 21.77 },
                { w: 29, stage: 'Grafting Ready', height: 22.31 },
                { w: 30, stage: 'Market Preparation', height: 22.84 },
                { w: 31, stage: 'Market Preparation', height: 23.37 },
                { w: 32, stage: 'Market Preparation', height: 23.91 },
                { w: 33, stage: 'Market Preparation', height: 24.44 },
                { w: 34, stage: 'Market Ready', height: 24.98 },
                { w: 35, stage: 'Market Ready', height: 25.25 },
                { w: 36, stage: 'Market Ready', height: 25.53 },
                { w: 37, stage: 'Market Ready', height: 25.81 },
                { w: 38, stage: 'Market Ready', height: 26.09 },
                { w: 39, stage: 'Market Ready', height: 26.36 },
                { w: 40, stage: 'Market Ready', height: 26.64 },
                { w: 41, stage: 'Market Ready', height: 26.92 },
                { w: 42, stage: 'Market Ready', height: 27.2 },
                { w: 43, stage: 'Over-Matured', height: 27.47 },
                { w: 44, stage: 'Over-Matured', height: 27.75 },
                { w: 45, stage: 'Over-Matured', height: 28.03 },
                { w: 46, stage: 'Over-Matured', height: 28.31 },
                { w: 47, stage: 'Over-Matured', height: 28.58 },
                { w: 48, stage: 'Over-Matured', height: 28.86 },
                { w: 49, stage: 'Over-Matured', height: 29.14 },
                { w: 50, stage: 'Over-Matured', height: 29.42 }
            ]
        },
        'guava': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.15 },
                { w: 10, stage: 'Seedling Establishment', height: 10.39 },
                { w: 11, stage: 'Seedling Establishment', height: 10.64 },
                { w: 12, stage: 'Pre-Grafting', height: 10.89 },
                { w: 13, stage: 'Pre-Grafting', height: 11.14 },
                { w: 14, stage: 'Pre-Grafting', height: 11.38 },
                { w: 15, stage: 'Pre-Grafting', height: 11.63 },
                { w: 16, stage: 'Grafting Ready', height: 11.88 },
                { w: 17, stage: 'Grafting Ready', height: 12.13 },
                { w: 18, stage: 'Grafting Ready', height: 12.38 },
                { w: 19, stage: 'Grafting Ready', height: 12.62 },
                { w: 20, stage: 'Market Ready', height: 12.87 },
                { w: 21, stage: 'Market Ready', height: 13.12 },
                { w: 22, stage: 'Market Ready', height: 13.36 },
                { w: 23, stage: 'Market Ready', height: 13.61 },
                { w: 24, stage: 'Market Ready', height: 13.86 },
                { w: 25, stage: 'Market Ready', height: 14.11 },
                { w: 26, stage: 'Market Ready', height: 14.35 },
                { w: 27, stage: 'Over-Matured', height: 14.6 },
                { w: 28, stage: 'Over-Matured', height: 14.85 },
                { w: 29, stage: 'Over-Matured', height: 15.1 },
                { w: 30, stage: 'Over-Matured', height: 15.35 },
                { w: 31, stage: 'Over-Matured', height: 15.59 },
                { w: 32, stage: 'Over-Matured', height: 15.84 },
                { w: 33, stage: 'Over-Matured', height: 16.09 },
                { w: 34, stage: 'Over-Matured', height: 16.34 },
                { w: 35, stage: 'Over-Matured', height: 16.58 },
                { w: 36, stage: 'Over-Matured', height: 16.83 },
                { w: 37, stage: 'Over-Matured', height: 17.08 },
                { w: 38, stage: 'Over-Matured', height: 17.32 },
                { w: 39, stage: 'Over-Matured', height: 17.57 },
                { w: 40, stage: 'Over-Matured', height: 17.82 },
                { w: 41, stage: 'Over-Matured', height: 18.07 },
                { w: 42, stage: 'Over-Matured', height: 18.31 },
                { w: 43, stage: 'Over-Matured', height: 18.56 },
                { w: 44, stage: 'Over-Matured', height: 18.81 },
                { w: 45, stage: 'Over-Matured', height: 19.06 },
                { w: 46, stage: 'Over-Matured', height: 19.3 },
                { w: 47, stage: 'Over-Matured', height: 19.55 },
                { w: 48, stage: 'Over-Matured', height: 19.8 },
                { w: 49, stage: 'Over-Matured', height: 20.05 },
                { w: 50, stage: 'Over-Matured', height: 20.3 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.3 },
                { w: 10, stage: 'Seedling Establishment', height: 12.6 },
                { w: 11, stage: 'Seedling Establishment', height: 12.9 },
                { w: 12, stage: 'Pre-Grafting', height: 13.2 },
                { w: 13, stage: 'Pre-Grafting', height: 13.5 },
                { w: 14, stage: 'Pre-Grafting', height: 13.8 },
                { w: 15, stage: 'Pre-Grafting', height: 14.1 },
                { w: 16, stage: 'Grafting Ready', height: 14.4 },
                { w: 17, stage: 'Grafting Ready', height: 14.7 },
                { w: 18, stage: 'Grafting Ready', height: 15.0 },
                { w: 19, stage: 'Grafting Ready', height: 15.3 },
                { w: 20, stage: 'Market Ready', height: 15.6 },
                { w: 21, stage: 'Market Ready', height: 15.9 },
                { w: 22, stage: 'Market Ready', height: 16.2 },
                { w: 23, stage: 'Market Ready', height: 16.5 },
                { w: 24, stage: 'Market Ready', height: 16.8 },
                { w: 25, stage: 'Market Ready', height: 17.1 },
                { w: 26, stage: 'Market Ready', height: 17.4 },
                { w: 27, stage: 'Over-Matured', height: 17.7 },
                { w: 28, stage: 'Over-Matured', height: 18.0 },
                { w: 29, stage: 'Over-Matured', height: 18.3 },
                { w: 30, stage: 'Over-Matured', height: 18.6 },
                { w: 31, stage: 'Over-Matured', height: 18.9 },
                { w: 32, stage: 'Over-Matured', height: 19.2 },
                { w: 33, stage: 'Over-Matured', height: 19.5 },
                { w: 34, stage: 'Over-Matured', height: 19.8 },
                { w: 35, stage: 'Over-Matured', height: 20.1 },
                { w: 36, stage: 'Over-Matured', height: 20.4 },
                { w: 37, stage: 'Over-Matured', height: 20.7 },
                { w: 38, stage: 'Over-Matured', height: 21.0 },
                { w: 39, stage: 'Over-Matured', height: 21.3 },
                { w: 40, stage: 'Over-Matured', height: 21.6 },
                { w: 41, stage: 'Over-Matured', height: 21.9 },
                { w: 42, stage: 'Over-Matured', height: 22.2 },
                { w: 43, stage: 'Over-Matured', height: 22.5 },
                { w: 44, stage: 'Over-Matured', height: 22.8 },
                { w: 45, stage: 'Over-Matured', height: 23.1 },
                { w: 46, stage: 'Over-Matured', height: 23.4 },
                { w: 47, stage: 'Over-Matured', height: 23.7 },
                { w: 48, stage: 'Over-Matured', height: 24.0 },
                { w: 49, stage: 'Over-Matured', height: 24.3 },
                { w: 50, stage: 'Over-Matured', height: 24.6 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.76 },
                { w: 10, stage: 'Seedling Establishment', height: 11.03 },
                { w: 11, stage: 'Seedling Establishment', height: 11.29 },
                { w: 12, stage: 'Pre-Grafting', height: 11.55 },
                { w: 13, stage: 'Pre-Grafting', height: 11.81 },
                { w: 14, stage: 'Pre-Grafting', height: 12.08 },
                { w: 15, stage: 'Pre-Grafting', height: 12.34 },
                { w: 16, stage: 'Grafting Ready', height: 12.6 },
                { w: 17, stage: 'Grafting Ready', height: 12.86 },
                { w: 18, stage: 'Grafting Ready', height: 13.12 },
                { w: 19, stage: 'Grafting Ready', height: 13.39 },
                { w: 20, stage: 'Market Ready', height: 13.65 },
                { w: 21, stage: 'Market Ready', height: 13.91 },
                { w: 22, stage: 'Market Ready', height: 14.17 },
                { w: 23, stage: 'Market Ready', height: 14.44 },
                { w: 24, stage: 'Market Ready', height: 14.7 },
                { w: 25, stage: 'Market Ready', height: 14.96 },
                { w: 26, stage: 'Market Ready', height: 15.22 },
                { w: 27, stage: 'Over-Matured', height: 15.49 },
                { w: 28, stage: 'Over-Matured', height: 15.75 },
                { w: 29, stage: 'Over-Matured', height: 16.01 },
                { w: 30, stage: 'Over-Matured', height: 16.28 },
                { w: 31, stage: 'Over-Matured', height: 16.54 },
                { w: 32, stage: 'Over-Matured', height: 16.8 },
                { w: 33, stage: 'Over-Matured', height: 17.06 },
                { w: 34, stage: 'Over-Matured', height: 17.32 },
                { w: 35, stage: 'Over-Matured', height: 17.59 },
                { w: 36, stage: 'Over-Matured', height: 17.85 },
                { w: 37, stage: 'Over-Matured', height: 18.11 },
                { w: 38, stage: 'Over-Matured', height: 18.38 },
                { w: 39, stage: 'Over-Matured', height: 18.64 },
                { w: 40, stage: 'Over-Matured', height: 18.9 },
                { w: 41, stage: 'Over-Matured', height: 19.16 },
                { w: 42, stage: 'Over-Matured', height: 19.43 },
                { w: 43, stage: 'Over-Matured', height: 19.69 },
                { w: 44, stage: 'Over-Matured', height: 19.95 },
                { w: 45, stage: 'Over-Matured', height: 20.21 },
                { w: 46, stage: 'Over-Matured', height: 20.47 },
                { w: 47, stage: 'Over-Matured', height: 20.74 },
                { w: 48, stage: 'Over-Matured', height: 21.0 },
                { w: 49, stage: 'Over-Matured', height: 21.26 },
                { w: 50, stage: 'Over-Matured', height: 21.53 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.38 },
                { w: 10, stage: 'Seedling Establishment', height: 11.65 },
                { w: 11, stage: 'Seedling Establishment', height: 11.93 },
                { w: 12, stage: 'Pre-Grafting', height: 12.21 },
                { w: 13, stage: 'Pre-Grafting', height: 12.49 },
                { w: 14, stage: 'Pre-Grafting', height: 12.77 },
                { w: 15, stage: 'Pre-Grafting', height: 13.04 },
                { w: 16, stage: 'Grafting Ready', height: 13.32 },
                { w: 17, stage: 'Grafting Ready', height: 13.6 },
                { w: 18, stage: 'Grafting Ready', height: 13.88 },
                { w: 19, stage: 'Grafting Ready', height: 14.15 },
                { w: 20, stage: 'Market Ready', height: 14.43 },
                { w: 21, stage: 'Market Ready', height: 14.71 },
                { w: 22, stage: 'Market Ready', height: 14.98 },
                { w: 23, stage: 'Market Ready', height: 15.26 },
                { w: 24, stage: 'Market Ready', height: 15.54 },
                { w: 25, stage: 'Market Ready', height: 15.82 },
                { w: 26, stage: 'Market Ready', height: 16.09 },
                { w: 27, stage: 'Over-Matured', height: 16.37 },
                { w: 28, stage: 'Over-Matured', height: 16.65 },
                { w: 29, stage: 'Over-Matured', height: 16.93 },
                { w: 30, stage: 'Over-Matured', height: 17.21 },
                { w: 31, stage: 'Over-Matured', height: 17.48 },
                { w: 32, stage: 'Over-Matured', height: 17.76 },
                { w: 33, stage: 'Over-Matured', height: 18.04 },
                { w: 34, stage: 'Over-Matured', height: 18.32 },
                { w: 35, stage: 'Over-Matured', height: 18.59 },
                { w: 36, stage: 'Over-Matured', height: 18.87 },
                { w: 37, stage: 'Over-Matured', height: 19.15 },
                { w: 38, stage: 'Over-Matured', height: 19.43 },
                { w: 39, stage: 'Over-Matured', height: 19.7 },
                { w: 40, stage: 'Over-Matured', height: 19.98 },
                { w: 41, stage: 'Over-Matured', height: 20.26 },
                { w: 42, stage: 'Over-Matured', height: 20.54 },
                { w: 43, stage: 'Over-Matured', height: 20.81 },
                { w: 44, stage: 'Over-Matured', height: 21.09 },
                { w: 45, stage: 'Over-Matured', height: 21.37 },
                { w: 46, stage: 'Over-Matured', height: 21.64 },
                { w: 47, stage: 'Over-Matured', height: 21.92 },
                { w: 48, stage: 'Over-Matured', height: 22.2 },
                { w: 49, stage: 'Over-Matured', height: 22.48 },
                { w: 50, stage: 'Over-Matured', height: 22.76 }
            ]
        },
        'calamansi': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 9.94 },
                { w: 10, stage: 'Seedling Establishment', height: 9.98 },
                { w: 11, stage: 'Seedling Establishment', height: 10.02 },
                { w: 12, stage: 'Pre-Grafting', height: 10.06 },
                { w: 13, stage: 'Pre-Grafting', height: 10.11 },
                { w: 14, stage: 'Pre-Grafting', height: 10.15 },
                { w: 15, stage: 'Pre-Grafting', height: 10.19 },
                { w: 16, stage: 'Grafting Ready', height: 10.23 },
                { w: 17, stage: 'Grafting Ready', height: 10.27 },
                { w: 18, stage: 'Grafting Ready', height: 10.31 },
                { w: 19, stage: 'Grafting Ready', height: 10.56 },
                { w: 20, stage: 'Market Ready', height: 10.81 },
                { w: 21, stage: 'Market Ready', height: 11.05 },
                { w: 22, stage: 'Market Ready', height: 11.3 },
                { w: 23, stage: 'Market Ready', height: 11.55 },
                { w: 24, stage: 'Market Ready', height: 11.8 },
                { w: 25, stage: 'Market Ready', height: 12.04 },
                { w: 26, stage: 'Market Ready', height: 12.29 },
                { w: 27, stage: 'Over-Matured', height: 12.54 },
                { w: 28, stage: 'Over-Matured', height: 12.79 },
                { w: 29, stage: 'Over-Matured', height: 13.04 },
                { w: 30, stage: 'Over-Matured', height: 13.28 },
                { w: 31, stage: 'Over-Matured', height: 13.53 },
                { w: 32, stage: 'Over-Matured', height: 13.78 },
                { w: 33, stage: 'Over-Matured', height: 14.02 },
                { w: 34, stage: 'Over-Matured', height: 14.27 },
                { w: 35, stage: 'Over-Matured', height: 14.52 },
                { w: 36, stage: 'Over-Matured', height: 14.77 },
                { w: 37, stage: 'Over-Matured', height: 15.01 },
                { w: 38, stage: 'Over-Matured', height: 15.26 },
                { w: 39, stage: 'Over-Matured', height: 15.51 },
                { w: 40, stage: 'Over-Matured', height: 15.76 },
                { w: 41, stage: 'Over-Matured', height: 16.0 },
                { w: 42, stage: 'Over-Matured', height: 16.25 },
                { w: 43, stage: 'Over-Matured', height: 16.5 },
                { w: 44, stage: 'Over-Matured', height: 16.75 },
                { w: 45, stage: 'Over-Matured', height: 17.0 },
                { w: 46, stage: 'Over-Matured', height: 17.24 },
                { w: 47, stage: 'Over-Matured', height: 17.49 },
                { w: 48, stage: 'Over-Matured', height: 17.74 },
                { w: 49, stage: 'Over-Matured', height: 17.98 },
                { w: 50, stage: 'Over-Matured', height: 18.23 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.05 },
                { w: 10, stage: 'Seedling Establishment', height: 12.1 },
                { w: 11, stage: 'Seedling Establishment', height: 12.15 },
                { w: 12, stage: 'Pre-Grafting', height: 12.2 },
                { w: 13, stage: 'Pre-Grafting', height: 12.25 },
                { w: 14, stage: 'Pre-Grafting', height: 12.3 },
                { w: 15, stage: 'Pre-Grafting', height: 12.35 },
                { w: 16, stage: 'Grafting Ready', height: 12.4 },
                { w: 17, stage: 'Grafting Ready', height: 12.45 },
                { w: 18, stage: 'Grafting Ready', height: 12.5 },
                { w: 19, stage: 'Grafting Ready', height: 12.8 },
                { w: 20, stage: 'Market Ready', height: 13.1 },
                { w: 21, stage: 'Market Ready', height: 13.4 },
                { w: 22, stage: 'Market Ready', height: 13.7 },
                { w: 23, stage: 'Market Ready', height: 14.0 },
                { w: 24, stage: 'Market Ready', height: 14.3 },
                { w: 25, stage: 'Market Ready', height: 14.6 },
                { w: 26, stage: 'Market Ready', height: 14.9 },
                { w: 27, stage: 'Over-Matured', height: 15.2 },
                { w: 28, stage: 'Over-Matured', height: 15.5 },
                { w: 29, stage: 'Over-Matured', height: 15.8 },
                { w: 30, stage: 'Over-Matured', height: 16.1 },
                { w: 31, stage: 'Over-Matured', height: 16.4 },
                { w: 32, stage: 'Over-Matured', height: 16.7 },
                { w: 33, stage: 'Over-Matured', height: 17.0 },
                { w: 34, stage: 'Over-Matured', height: 17.3 },
                { w: 35, stage: 'Over-Matured', height: 17.6 },
                { w: 36, stage: 'Over-Matured', height: 17.9 },
                { w: 37, stage: 'Over-Matured', height: 18.2 },
                { w: 38, stage: 'Over-Matured', height: 18.5 },
                { w: 39, stage: 'Over-Matured', height: 18.8 },
                { w: 40, stage: 'Over-Matured', height: 19.1 },
                { w: 41, stage: 'Over-Matured', height: 19.4 },
                { w: 42, stage: 'Over-Matured', height: 19.7 },
                { w: 43, stage: 'Over-Matured', height: 20.0 },
                { w: 44, stage: 'Over-Matured', height: 20.3 },
                { w: 45, stage: 'Over-Matured', height: 20.6 },
                { w: 46, stage: 'Over-Matured', height: 20.9 },
                { w: 47, stage: 'Over-Matured', height: 21.2 },
                { w: 48, stage: 'Over-Matured', height: 21.5 },
                { w: 49, stage: 'Over-Matured', height: 21.8 },
                { w: 50, stage: 'Over-Matured', height: 22.1 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.54 },
                { w: 10, stage: 'Seedling Establishment', height: 10.59 },
                { w: 11, stage: 'Seedling Establishment', height: 10.63 },
                { w: 12, stage: 'Pre-Grafting', height: 10.67 },
                { w: 13, stage: 'Pre-Grafting', height: 10.72 },
                { w: 14, stage: 'Pre-Grafting', height: 10.76 },
                { w: 15, stage: 'Pre-Grafting', height: 10.81 },
                { w: 16, stage: 'Grafting Ready', height: 10.85 },
                { w: 17, stage: 'Grafting Ready', height: 10.89 },
                { w: 18, stage: 'Grafting Ready', height: 10.94 },
                { w: 19, stage: 'Grafting Ready', height: 11.2 },
                { w: 20, stage: 'Market Ready', height: 11.46 },
                { w: 21, stage: 'Market Ready', height: 11.72 },
                { w: 22, stage: 'Market Ready', height: 11.99 },
                { w: 23, stage: 'Market Ready', height: 12.25 },
                { w: 24, stage: 'Market Ready', height: 12.51 },
                { w: 25, stage: 'Market Ready', height: 12.78 },
                { w: 26, stage: 'Market Ready', height: 13.04 },
                { w: 27, stage: 'Over-Matured', height: 13.3 },
                { w: 28, stage: 'Over-Matured', height: 13.56 },
                { w: 29, stage: 'Over-Matured', height: 13.83 },
                { w: 30, stage: 'Over-Matured', height: 14.09 },
                { w: 31, stage: 'Over-Matured', height: 14.35 },
                { w: 32, stage: 'Over-Matured', height: 14.61 },
                { w: 33, stage: 'Over-Matured', height: 14.88 },
                { w: 34, stage: 'Over-Matured', height: 15.14 },
                { w: 35, stage: 'Over-Matured', height: 15.4 },
                { w: 36, stage: 'Over-Matured', height: 15.66 },
                { w: 37, stage: 'Over-Matured', height: 15.92 },
                { w: 38, stage: 'Over-Matured', height: 16.19 },
                { w: 39, stage: 'Over-Matured', height: 16.45 },
                { w: 40, stage: 'Over-Matured', height: 16.71 },
                { w: 41, stage: 'Over-Matured', height: 16.97 },
                { w: 42, stage: 'Over-Matured', height: 17.24 },
                { w: 43, stage: 'Over-Matured', height: 17.5 },
                { w: 44, stage: 'Over-Matured', height: 17.76 },
                { w: 45, stage: 'Over-Matured', height: 18.03 },
                { w: 46, stage: 'Over-Matured', height: 18.29 },
                { w: 47, stage: 'Over-Matured', height: 18.55 },
                { w: 48, stage: 'Over-Matured', height: 18.81 },
                { w: 49, stage: 'Over-Matured', height: 19.07 },
                { w: 50, stage: 'Over-Matured', height: 19.34 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.15 },
                { w: 10, stage: 'Seedling Establishment', height: 11.19 },
                { w: 11, stage: 'Seedling Establishment', height: 11.24 },
                { w: 12, stage: 'Pre-Grafting', height: 11.29 },
                { w: 13, stage: 'Pre-Grafting', height: 11.33 },
                { w: 14, stage: 'Pre-Grafting', height: 11.38 },
                { w: 15, stage: 'Pre-Grafting', height: 11.42 },
                { w: 16, stage: 'Grafting Ready', height: 11.47 },
                { w: 17, stage: 'Grafting Ready', height: 11.52 },
                { w: 18, stage: 'Grafting Ready', height: 11.56 },
                { w: 19, stage: 'Grafting Ready', height: 11.84 },
                { w: 20, stage: 'Market Ready', height: 12.12 },
                { w: 21, stage: 'Market Ready', height: 12.4 },
                { w: 22, stage: 'Market Ready', height: 12.67 },
                { w: 23, stage: 'Market Ready', height: 12.95 },
                { w: 24, stage: 'Market Ready', height: 13.23 },
                { w: 25, stage: 'Market Ready', height: 13.51 },
                { w: 26, stage: 'Market Ready', height: 13.78 },
                { w: 27, stage: 'Over-Matured', height: 14.06 },
                { w: 28, stage: 'Over-Matured', height: 14.34 },
                { w: 29, stage: 'Over-Matured', height: 14.62 },
                { w: 30, stage: 'Over-Matured', height: 14.89 },
                { w: 31, stage: 'Over-Matured', height: 15.17 },
                { w: 32, stage: 'Over-Matured', height: 15.45 },
                { w: 33, stage: 'Over-Matured', height: 15.73 },
                { w: 34, stage: 'Over-Matured', height: 16.0 },
                { w: 35, stage: 'Over-Matured', height: 16.28 },
                { w: 36, stage: 'Over-Matured', height: 16.56 },
                { w: 37, stage: 'Over-Matured', height: 16.84 },
                { w: 38, stage: 'Over-Matured', height: 17.11 },
                { w: 39, stage: 'Over-Matured', height: 17.39 },
                { w: 40, stage: 'Over-Matured', height: 17.67 },
                { w: 41, stage: 'Over-Matured', height: 17.95 },
                { w: 42, stage: 'Over-Matured', height: 18.22 },
                { w: 43, stage: 'Over-Matured', height: 18.5 },
                { w: 44, stage: 'Over-Matured', height: 18.78 },
                { w: 45, stage: 'Over-Matured', height: 19.06 },
                { w: 46, stage: 'Over-Matured', height: 19.33 },
                { w: 47, stage: 'Over-Matured', height: 19.61 },
                { w: 48, stage: 'Over-Matured', height: 19.89 },
                { w: 49, stage: 'Over-Matured', height: 20.16 },
                { w: 50, stage: 'Over-Matured', height: 20.44 }
            ]
        },
        'lemon': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.15 },
                { w: 10, stage: 'Seedling Establishment', height: 10.39 },
                { w: 11, stage: 'Seedling Establishment', height: 10.64 },
                { w: 12, stage: 'Pre-Grafting', height: 10.89 },
                { w: 13, stage: 'Pre-Grafting', height: 11.14 },
                { w: 14, stage: 'Pre-Grafting', height: 11.38 },
                { w: 15, stage: 'Pre-Grafting', height: 11.63 },
                { w: 16, stage: 'Grafting Ready', height: 11.88 },
                { w: 17, stage: 'Grafting Ready', height: 12.13 },
                { w: 18, stage: 'Grafting Ready', height: 12.38 },
                { w: 19, stage: 'Grafting Ready', height: 12.62 },
                { w: 20, stage: 'Market Ready', height: 12.87 },
                { w: 21, stage: 'Market Ready', height: 13.12 },
                { w: 22, stage: 'Market Ready', height: 13.36 },
                { w: 23, stage: 'Market Ready', height: 13.61 },
                { w: 24, stage: 'Market Ready', height: 13.86 },
                { w: 25, stage: 'Market Ready', height: 14.11 },
                { w: 26, stage: 'Market Ready', height: 14.35 },
                { w: 27, stage: 'Over-Matured', height: 14.6 },
                { w: 28, stage: 'Over-Matured', height: 14.85 },
                { w: 29, stage: 'Over-Matured', height: 15.1 },
                { w: 30, stage: 'Over-Matured', height: 15.35 },
                { w: 31, stage: 'Over-Matured', height: 15.59 },
                { w: 32, stage: 'Over-Matured', height: 15.84 },
                { w: 33, stage: 'Over-Matured', height: 16.09 },
                { w: 34, stage: 'Over-Matured', height: 16.34 },
                { w: 35, stage: 'Over-Matured', height: 16.58 },
                { w: 36, stage: 'Over-Matured', height: 16.83 },
                { w: 37, stage: 'Over-Matured', height: 17.08 },
                { w: 38, stage: 'Over-Matured', height: 17.32 },
                { w: 39, stage: 'Over-Matured', height: 17.57 },
                { w: 40, stage: 'Over-Matured', height: 17.82 },
                { w: 41, stage: 'Over-Matured', height: 18.07 },
                { w: 42, stage: 'Over-Matured', height: 18.31 },
                { w: 43, stage: 'Over-Matured', height: 18.56 },
                { w: 44, stage: 'Over-Matured', height: 18.81 },
                { w: 45, stage: 'Over-Matured', height: 19.06 },
                { w: 46, stage: 'Over-Matured', height: 19.3 },
                { w: 47, stage: 'Over-Matured', height: 19.55 },
                { w: 48, stage: 'Over-Matured', height: 19.8 },
                { w: 49, stage: 'Over-Matured', height: 20.05 },
                { w: 50, stage: 'Over-Matured', height: 20.3 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.3 },
                { w: 10, stage: 'Seedling Establishment', height: 12.6 },
                { w: 11, stage: 'Seedling Establishment', height: 12.9 },
                { w: 12, stage: 'Pre-Grafting', height: 13.2 },
                { w: 13, stage: 'Pre-Grafting', height: 13.5 },
                { w: 14, stage: 'Pre-Grafting', height: 13.8 },
                { w: 15, stage: 'Pre-Grafting', height: 14.1 },
                { w: 16, stage: 'Grafting Ready', height: 14.4 },
                { w: 17, stage: 'Grafting Ready', height: 14.7 },
                { w: 18, stage: 'Grafting Ready', height: 15.0 },
                { w: 19, stage: 'Grafting Ready', height: 15.3 },
                { w: 20, stage: 'Market Ready', height: 15.6 },
                { w: 21, stage: 'Market Ready', height: 15.9 },
                { w: 22, stage: 'Market Ready', height: 16.2 },
                { w: 23, stage: 'Market Ready', height: 16.5 },
                { w: 24, stage: 'Market Ready', height: 16.8 },
                { w: 25, stage: 'Market Ready', height: 17.1 },
                { w: 26, stage: 'Market Ready', height: 17.4 },
                { w: 27, stage: 'Over-Matured', height: 17.7 },
                { w: 28, stage: 'Over-Matured', height: 18.0 },
                { w: 29, stage: 'Over-Matured', height: 18.3 },
                { w: 30, stage: 'Over-Matured', height: 18.6 },
                { w: 31, stage: 'Over-Matured', height: 18.9 },
                { w: 32, stage: 'Over-Matured', height: 19.2 },
                { w: 33, stage: 'Over-Matured', height: 19.5 },
                { w: 34, stage: 'Over-Matured', height: 19.8 },
                { w: 35, stage: 'Over-Matured', height: 20.1 },
                { w: 36, stage: 'Over-Matured', height: 20.4 },
                { w: 37, stage: 'Over-Matured', height: 20.7 },
                { w: 38, stage: 'Over-Matured', height: 21.0 },
                { w: 39, stage: 'Over-Matured', height: 21.3 },
                { w: 40, stage: 'Over-Matured', height: 21.6 },
                { w: 41, stage: 'Over-Matured', height: 21.9 },
                { w: 42, stage: 'Over-Matured', height: 22.2 },
                { w: 43, stage: 'Over-Matured', height: 22.5 },
                { w: 44, stage: 'Over-Matured', height: 22.8 },
                { w: 45, stage: 'Over-Matured', height: 23.1 },
                { w: 46, stage: 'Over-Matured', height: 23.4 },
                { w: 47, stage: 'Over-Matured', height: 23.7 },
                { w: 48, stage: 'Over-Matured', height: 24.0 },
                { w: 49, stage: 'Over-Matured', height: 24.3 },
                { w: 50, stage: 'Over-Matured', height: 24.6 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.76 },
                { w: 10, stage: 'Seedling Establishment', height: 11.03 },
                { w: 11, stage: 'Seedling Establishment', height: 11.29 },
                { w: 12, stage: 'Pre-Grafting', height: 11.55 },
                { w: 13, stage: 'Pre-Grafting', height: 11.81 },
                { w: 14, stage: 'Pre-Grafting', height: 12.08 },
                { w: 15, stage: 'Pre-Grafting', height: 12.34 },
                { w: 16, stage: 'Grafting Ready', height: 12.6 },
                { w: 17, stage: 'Grafting Ready', height: 12.86 },
                { w: 18, stage: 'Grafting Ready', height: 13.12 },
                { w: 19, stage: 'Grafting Ready', height: 13.39 },
                { w: 20, stage: 'Market Ready', height: 13.65 },
                { w: 21, stage: 'Market Ready', height: 13.91 },
                { w: 22, stage: 'Market Ready', height: 14.17 },
                { w: 23, stage: 'Market Ready', height: 14.44 },
                { w: 24, stage: 'Market Ready', height: 14.7 },
                { w: 25, stage: 'Market Ready', height: 14.96 },
                { w: 26, stage: 'Market Ready', height: 15.22 },
                { w: 27, stage: 'Over-Matured', height: 15.49 },
                { w: 28, stage: 'Over-Matured', height: 15.75 },
                { w: 29, stage: 'Over-Matured', height: 16.01 },
                { w: 30, stage: 'Over-Matured', height: 16.28 },
                { w: 31, stage: 'Over-Matured', height: 16.54 },
                { w: 32, stage: 'Over-Matured', height: 16.8 },
                { w: 33, stage: 'Over-Matured', height: 17.06 },
                { w: 34, stage: 'Over-Matured', height: 17.32 },
                { w: 35, stage: 'Over-Matured', height: 17.59 },
                { w: 36, stage: 'Over-Matured', height: 17.85 },
                { w: 37, stage: 'Over-Matured', height: 18.11 },
                { w: 38, stage: 'Over-Matured', height: 18.38 },
                { w: 39, stage: 'Over-Matured', height: 18.64 },
                { w: 40, stage: 'Over-Matured', height: 18.9 },
                { w: 41, stage: 'Over-Matured', height: 19.16 },
                { w: 42, stage: 'Over-Matured', height: 19.43 },
                { w: 43, stage: 'Over-Matured', height: 19.69 },
                { w: 44, stage: 'Over-Matured', height: 19.95 },
                { w: 45, stage: 'Over-Matured', height: 20.21 },
                { w: 46, stage: 'Over-Matured', height: 20.47 },
                { w: 47, stage: 'Over-Matured', height: 20.74 },
                { w: 48, stage: 'Over-Matured', height: 21.0 },
                { w: 49, stage: 'Over-Matured', height: 21.26 },
                { w: 50, stage: 'Over-Matured', height: 21.53 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.38 },
                { w: 10, stage: 'Seedling Establishment', height: 11.65 },
                { w: 11, stage: 'Seedling Establishment', height: 11.93 },
                { w: 12, stage: 'Pre-Grafting', height: 12.21 },
                { w: 13, stage: 'Pre-Grafting', height: 12.49 },
                { w: 14, stage: 'Pre-Grafting', height: 12.77 },
                { w: 15, stage: 'Pre-Grafting', height: 13.04 },
                { w: 16, stage: 'Grafting Ready', height: 13.32 },
                { w: 17, stage: 'Grafting Ready', height: 13.6 },
                { w: 18, stage: 'Grafting Ready', height: 13.88 },
                { w: 19, stage: 'Grafting Ready', height: 14.15 },
                { w: 20, stage: 'Market Ready', height: 14.43 },
                { w: 21, stage: 'Market Ready', height: 14.71 },
                { w: 22, stage: 'Market Ready', height: 14.98 },
                { w: 23, stage: 'Market Ready', height: 15.26 },
                { w: 24, stage: 'Market Ready', height: 15.54 },
                { w: 25, stage: 'Market Ready', height: 15.82 },
                { w: 26, stage: 'Market Ready', height: 16.09 },
                { w: 27, stage: 'Over-Matured', height: 16.37 },
                { w: 28, stage: 'Over-Matured', height: 16.65 },
                { w: 29, stage: 'Over-Matured', height: 16.93 },
                { w: 30, stage: 'Over-Matured', height: 17.21 },
                { w: 31, stage: 'Over-Matured', height: 17.48 },
                { w: 32, stage: 'Over-Matured', height: 17.76 },
                { w: 33, stage: 'Over-Matured', height: 18.04 },
                { w: 34, stage: 'Over-Matured', height: 18.32 },
                { w: 35, stage: 'Over-Matured', height: 18.59 },
                { w: 36, stage: 'Over-Matured', height: 18.87 },
                { w: 37, stage: 'Over-Matured', height: 19.15 },
                { w: 38, stage: 'Over-Matured', height: 19.43 },
                { w: 39, stage: 'Over-Matured', height: 19.7 },
                { w: 40, stage: 'Over-Matured', height: 19.98 },
                { w: 41, stage: 'Over-Matured', height: 20.26 },
                { w: 42, stage: 'Over-Matured', height: 20.54 },
                { w: 43, stage: 'Over-Matured', height: 20.81 },
                { w: 44, stage: 'Over-Matured', height: 21.09 },
                { w: 45, stage: 'Over-Matured', height: 21.37 },
                { w: 46, stage: 'Over-Matured', height: 21.64 },
                { w: 47, stage: 'Over-Matured', height: 21.92 },
                { w: 48, stage: 'Over-Matured', height: 22.2 },
                { w: 49, stage: 'Over-Matured', height: 22.48 },
                { w: 50, stage: 'Over-Matured', height: 22.76 }
            ]
        },
        'dalandan': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.18 },
                { w: 10, stage: 'Seedling Establishment', height: 10.45 },
                { w: 11, stage: 'Seedling Establishment', height: 10.72 },
                { w: 12, stage: 'Vegetative Growth', height: 11.0 },
                { w: 13, stage: 'Vegetative Growth', height: 11.27 },
                { w: 14, stage: 'Vegetative Growth', height: 11.55 },
                { w: 15, stage: 'Vegetative Growth', height: 11.82 },
                { w: 16, stage: 'Vegetative Growth', height: 12.1 },
                { w: 17, stage: 'Pre-Grafting', height: 12.38 },
                { w: 18, stage: 'Pre-Grafting', height: 12.65 },
                { w: 19, stage: 'Pre-Grafting', height: 12.92 },
                { w: 20, stage: 'Pre-Grafting', height: 13.2 },
                { w: 21, stage: 'Grafting Ready', height: 13.47 },
                { w: 22, stage: 'Grafting Ready', height: 13.75 },
                { w: 23, stage: 'Grafting Ready', height: 14.02 },
                { w: 24, stage: 'Grafting Ready', height: 14.3 },
                { w: 25, stage: 'Market Preparation', height: 14.57 },
                { w: 26, stage: 'Market Ready', height: 14.85 },
                { w: 27, stage: 'Market Ready', height: 15.1 },
                { w: 28, stage: 'Market Ready', height: 15.35 },
                { w: 29, stage: 'Market Ready', height: 15.59 },
                { w: 30, stage: 'Market Ready', height: 15.84 },
                { w: 31, stage: 'Market Ready', height: 16.09 },
                { w: 32, stage: 'Market Ready', height: 16.34 },
                { w: 33, stage: 'Market Ready', height: 16.58 },
                { w: 34, stage: 'Market Ready', height: 16.83 },
                { w: 35, stage: 'Over-Matured', height: 17.08 },
                { w: 36, stage: 'Over-Matured', height: 17.32 },
                { w: 37, stage: 'Over-Matured', height: 17.57 },
                { w: 38, stage: 'Over-Matured', height: 17.82 },
                { w: 39, stage: 'Over-Matured', height: 18.07 },
                { w: 40, stage: 'Over-Matured', height: 18.31 },
                { w: 41, stage: 'Over-Matured', height: 18.56 },
                { w: 42, stage: 'Over-Matured', height: 18.81 },
                { w: 43, stage: 'Over-Matured', height: 19.06 },
                { w: 44, stage: 'Over-Matured', height: 19.3 },
                { w: 45, stage: 'Over-Matured', height: 19.55 },
                { w: 46, stage: 'Over-Matured', height: 19.8 },
                { w: 47, stage: 'Over-Matured', height: 20.05 },
                { w: 48, stage: 'Over-Matured', height: 20.3 },
                { w: 49, stage: 'Over-Matured', height: 20.54 },
                { w: 50, stage: 'Over-Matured', height: 20.79 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.33 },
                { w: 10, stage: 'Seedling Establishment', height: 12.67 },
                { w: 11, stage: 'Seedling Establishment', height: 13.0 },
                { w: 12, stage: 'Vegetative Growth', height: 13.33 },
                { w: 13, stage: 'Vegetative Growth', height: 13.67 },
                { w: 14, stage: 'Vegetative Growth', height: 14.0 },
                { w: 15, stage: 'Vegetative Growth', height: 14.33 },
                { w: 16, stage: 'Vegetative Growth', height: 14.67 },
                { w: 17, stage: 'Pre-Grafting', height: 15.0 },
                { w: 18, stage: 'Pre-Grafting', height: 15.33 },
                { w: 19, stage: 'Pre-Grafting', height: 15.67 },
                { w: 20, stage: 'Pre-Grafting', height: 16.0 },
                { w: 21, stage: 'Grafting Ready', height: 16.33 },
                { w: 22, stage: 'Grafting Ready', height: 16.67 },
                { w: 23, stage: 'Grafting Ready', height: 17.0 },
                { w: 24, stage: 'Grafting Ready', height: 17.33 },
                { w: 25, stage: 'Market Preparation', height: 17.67 },
                { w: 26, stage: 'Market Ready', height: 18.0 },
                { w: 27, stage: 'Market Ready', height: 18.3 },
                { w: 28, stage: 'Market Ready', height: 18.6 },
                { w: 29, stage: 'Market Ready', height: 18.9 },
                { w: 30, stage: 'Market Ready', height: 19.2 },
                { w: 31, stage: 'Market Ready', height: 19.5 },
                { w: 32, stage: 'Market Ready', height: 19.8 },
                { w: 33, stage: 'Market Ready', height: 20.1 },
                { w: 34, stage: 'Market Ready', height: 20.4 },
                { w: 35, stage: 'Over-Matured', height: 20.7 },
                { w: 36, stage: 'Over-Matured', height: 21.0 },
                { w: 37, stage: 'Over-Matured', height: 21.3 },
                { w: 38, stage: 'Over-Matured', height: 21.6 },
                { w: 39, stage: 'Over-Matured', height: 21.9 },
                { w: 40, stage: 'Over-Matured', height: 22.2 },
                { w: 41, stage: 'Over-Matured', height: 22.5 },
                { w: 42, stage: 'Over-Matured', height: 22.8 },
                { w: 43, stage: 'Over-Matured', height: 23.1 },
                { w: 44, stage: 'Over-Matured', height: 23.4 },
                { w: 45, stage: 'Over-Matured', height: 23.7 },
                { w: 46, stage: 'Over-Matured', height: 24.0 },
                { w: 47, stage: 'Over-Matured', height: 24.3 },
                { w: 48, stage: 'Over-Matured', height: 24.6 },
                { w: 49, stage: 'Over-Matured', height: 24.9 },
                { w: 50, stage: 'Over-Matured', height: 25.2 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.79 },
                { w: 10, stage: 'Seedling Establishment', height: 11.08 },
                { w: 11, stage: 'Seedling Establishment', height: 11.38 },
                { w: 12, stage: 'Vegetative Growth', height: 11.67 },
                { w: 13, stage: 'Vegetative Growth', height: 11.96 },
                { w: 14, stage: 'Vegetative Growth', height: 12.25 },
                { w: 15, stage: 'Vegetative Growth', height: 12.54 },
                { w: 16, stage: 'Vegetative Growth', height: 12.83 },
                { w: 17, stage: 'Pre-Grafting', height: 13.12 },
                { w: 18, stage: 'Pre-Grafting', height: 13.42 },
                { w: 19, stage: 'Pre-Grafting', height: 13.71 },
                { w: 20, stage: 'Pre-Grafting', height: 14.0 },
                { w: 21, stage: 'Grafting Ready', height: 14.29 },
                { w: 22, stage: 'Grafting Ready', height: 14.58 },
                { w: 23, stage: 'Grafting Ready', height: 14.88 },
                { w: 24, stage: 'Grafting Ready', height: 15.17 },
                { w: 25, stage: 'Market Preparation', height: 15.46 },
                { w: 26, stage: 'Market Ready', height: 15.75 },
                { w: 27, stage: 'Market Ready', height: 16.01 },
                { w: 28, stage: 'Market Ready', height: 16.28 },
                { w: 29, stage: 'Market Ready', height: 16.54 },
                { w: 30, stage: 'Market Ready', height: 16.8 },
                { w: 31, stage: 'Market Ready', height: 17.06 },
                { w: 32, stage: 'Market Ready', height: 17.32 },
                { w: 33, stage: 'Market Ready', height: 17.59 },
                { w: 34, stage: 'Market Ready', height: 17.85 },
                { w: 35, stage: 'Over-Matured', height: 18.11 },
                { w: 36, stage: 'Over-Matured', height: 18.38 },
                { w: 37, stage: 'Over-Matured', height: 18.64 },
                { w: 38, stage: 'Over-Matured', height: 18.9 },
                { w: 39, stage: 'Over-Matured', height: 19.16 },
                { w: 40, stage: 'Over-Matured', height: 19.43 },
                { w: 41, stage: 'Over-Matured', height: 19.69 },
                { w: 42, stage: 'Over-Matured', height: 19.95 },
                { w: 43, stage: 'Over-Matured', height: 20.21 },
                { w: 44, stage: 'Over-Matured', height: 20.47 },
                { w: 45, stage: 'Over-Matured', height: 20.74 },
                { w: 46, stage: 'Over-Matured', height: 21.0 },
                { w: 47, stage: 'Over-Matured', height: 21.26 },
                { w: 48, stage: 'Over-Matured', height: 21.53 },
                { w: 49, stage: 'Over-Matured', height: 21.79 },
                { w: 50, stage: 'Over-Matured', height: 22.05 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.41 },
                { w: 10, stage: 'Seedling Establishment', height: 11.72 },
                { w: 11, stage: 'Seedling Establishment', height: 12.03 },
                { w: 12, stage: 'Vegetative Growth', height: 12.33 },
                { w: 13, stage: 'Vegetative Growth', height: 12.64 },
                { w: 14, stage: 'Vegetative Growth', height: 12.95 },
                { w: 15, stage: 'Vegetative Growth', height: 13.26 },
                { w: 16, stage: 'Vegetative Growth', height: 13.57 },
                { w: 17, stage: 'Pre-Grafting', height: 13.88 },
                { w: 18, stage: 'Pre-Grafting', height: 14.18 },
                { w: 19, stage: 'Pre-Grafting', height: 14.49 },
                { w: 20, stage: 'Pre-Grafting', height: 14.8 },
                { w: 21, stage: 'Grafting Ready', height: 15.11 },
                { w: 22, stage: 'Grafting Ready', height: 15.42 },
                { w: 23, stage: 'Grafting Ready', height: 15.73 },
                { w: 24, stage: 'Grafting Ready', height: 16.03 },
                { w: 25, stage: 'Market Preparation', height: 16.34 },
                { w: 26, stage: 'Market Ready', height: 16.65 },
                { w: 27, stage: 'Market Ready', height: 16.93 },
                { w: 28, stage: 'Market Ready', height: 17.21 },
                { w: 29, stage: 'Market Ready', height: 17.48 },
                { w: 30, stage: 'Market Ready', height: 17.76 },
                { w: 31, stage: 'Market Ready', height: 18.04 },
                { w: 32, stage: 'Market Ready', height: 18.32 },
                { w: 33, stage: 'Market Ready', height: 18.59 },
                { w: 34, stage: 'Market Ready', height: 18.87 },
                { w: 35, stage: 'Over-Matured', height: 19.15 },
                { w: 36, stage: 'Over-Matured', height: 19.43 },
                { w: 37, stage: 'Over-Matured', height: 19.7 },
                { w: 38, stage: 'Over-Matured', height: 19.98 },
                { w: 39, stage: 'Over-Matured', height: 20.26 },
                { w: 40, stage: 'Over-Matured', height: 20.54 },
                { w: 41, stage: 'Over-Matured', height: 20.81 },
                { w: 42, stage: 'Over-Matured', height: 21.09 },
                { w: 43, stage: 'Over-Matured', height: 21.37 },
                { w: 44, stage: 'Over-Matured', height: 21.64 },
                { w: 45, stage: 'Over-Matured', height: 21.92 },
                { w: 46, stage: 'Over-Matured', height: 22.2 },
                { w: 47, stage: 'Over-Matured', height: 22.48 },
                { w: 48, stage: 'Over-Matured', height: 22.76 },
                { w: 49, stage: 'Over-Matured', height: 23.03 },
                { w: 50, stage: 'Over-Matured', height: 23.31 }
            ]
        },
        'langka': {
            'Clay Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.65 },
                { w: 3, stage: 'Germination', height: 3.3 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.62 },
                { w: 5, stage: 'Cotyledon Stage', height: 5.94 },
                { w: 6, stage: 'First True Leaves', height: 7.26 },
                { w: 7, stage: 'First True Leaves', height: 8.58 },
                { w: 8, stage: 'First True Leaves', height: 9.9 },
                { w: 9, stage: 'Seedling Establishment', height: 10.31 },
                { w: 10, stage: 'Seedling Establishment', height: 10.72 },
                { w: 11, stage: 'Seedling Establishment', height: 11.14 },
                { w: 12, stage: 'Vegetative Growth', height: 11.55 },
                { w: 13, stage: 'Vegetative Growth', height: 11.96 },
                { w: 14, stage: 'Vegetative Growth', height: 12.38 },
                { w: 15, stage: 'Vegetative Growth', height: 12.79 },
                { w: 16, stage: 'Vegetative Growth', height: 13.2 },
                { w: 17, stage: 'Vegetative Growth', height: 13.61 },
                { w: 18, stage: 'Vegetative Growth', height: 14.02 },
                { w: 19, stage: 'Vegetative Growth', height: 14.44 },
                { w: 20, stage: 'Pre-Grafting', height: 14.85 },
                { w: 21, stage: 'Pre-Grafting', height: 15.26 },
                { w: 22, stage: 'Pre-Grafting', height: 15.67 },
                { w: 23, stage: 'Pre-Grafting', height: 16.09 },
                { w: 24, stage: 'Grafting Ready', height: 16.5 },
                { w: 25, stage: 'Grafting Ready', height: 16.91 },
                { w: 26, stage: 'Grafting Ready', height: 17.32 },
                { w: 27, stage: 'Grafting Ready', height: 17.74 },
                { w: 28, stage: 'Market Preparation', height: 18.15 },
                { w: 29, stage: 'Market Preparation', height: 18.56 },
                { w: 30, stage: 'Market Preparation', height: 18.97 },
                { w: 31, stage: 'Market Preparation', height: 19.39 },
                { w: 32, stage: 'Market Ready', height: 19.8 },
                { w: 33, stage: 'Market Ready', height: 20.05 },
                { w: 34, stage: 'Market Ready', height: 20.3 },
                { w: 35, stage: 'Market Ready', height: 20.54 },
                { w: 36, stage: 'Market Ready', height: 20.79 },
                { w: 37, stage: 'Market Ready', height: 21.04 },
                { w: 38, stage: 'Market Ready', height: 21.29 },
                { w: 39, stage: 'Market Ready', height: 21.53 },
                { w: 40, stage: 'Market Ready', height: 21.78 },
                { w: 41, stage: 'Over-Matured', height: 22.03 },
                { w: 42, stage: 'Over-Matured', height: 22.27 },
                { w: 43, stage: 'Over-Matured', height: 22.52 },
                { w: 44, stage: 'Over-Matured', height: 22.77 },
                { w: 45, stage: 'Over-Matured', height: 23.02 },
                { w: 46, stage: 'Over-Matured', height: 23.26 },
                { w: 47, stage: 'Over-Matured', height: 23.51 },
                { w: 48, stage: 'Over-Matured', height: 23.76 },
                { w: 49, stage: 'Over-Matured', height: 24.01 },
                { w: 50, stage: 'Over-Matured', height: 24.25 }
            ],
            'Loam Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 2.0 },
                { w: 3, stage: 'Germination', height: 4.0 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.6 },
                { w: 5, stage: 'Cotyledon Stage', height: 7.2 },
                { w: 6, stage: 'First True Leaves', height: 8.8 },
                { w: 7, stage: 'First True Leaves', height: 10.4 },
                { w: 8, stage: 'First True Leaves', height: 12.0 },
                { w: 9, stage: 'Seedling Establishment', height: 12.5 },
                { w: 10, stage: 'Seedling Establishment', height: 13.0 },
                { w: 11, stage: 'Seedling Establishment', height: 13.5 },
                { w: 12, stage: 'Vegetative Growth', height: 14.0 },
                { w: 13, stage: 'Vegetative Growth', height: 14.5 },
                { w: 14, stage: 'Vegetative Growth', height: 15.0 },
                { w: 15, stage: 'Vegetative Growth', height: 15.5 },
                { w: 16, stage: 'Vegetative Growth', height: 16.0 },
                { w: 17, stage: 'Vegetative Growth', height: 16.5 },
                { w: 18, stage: 'Vegetative Growth', height: 17.0 },
                { w: 19, stage: 'Vegetative Growth', height: 17.5 },
                { w: 20, stage: 'Pre-Grafting', height: 18.0 },
                { w: 21, stage: 'Pre-Grafting', height: 18.5 },
                { w: 22, stage: 'Pre-Grafting', height: 19.0 },
                { w: 23, stage: 'Pre-Grafting', height: 19.5 },
                { w: 24, stage: 'Grafting Ready', height: 20.0 },
                { w: 25, stage: 'Grafting Ready', height: 20.5 },
                { w: 26, stage: 'Grafting Ready', height: 21.0 },
                { w: 27, stage: 'Grafting Ready', height: 21.5 },
                { w: 28, stage: 'Market Preparation', height: 22.0 },
                { w: 29, stage: 'Market Preparation', height: 22.5 },
                { w: 30, stage: 'Market Preparation', height: 23.0 },
                { w: 31, stage: 'Market Preparation', height: 23.5 },
                { w: 32, stage: 'Market Ready', height: 24.0 },
                { w: 33, stage: 'Market Ready', height: 24.3 },
                { w: 34, stage: 'Market Ready', height: 24.6 },
                { w: 35, stage: 'Market Ready', height: 24.9 },
                { w: 36, stage: 'Market Ready', height: 25.2 },
                { w: 37, stage: 'Market Ready', height: 25.5 },
                { w: 38, stage: 'Market Ready', height: 25.8 },
                { w: 39, stage: 'Market Ready', height: 26.1 },
                { w: 40, stage: 'Market Ready', height: 26.4 },
                { w: 41, stage: 'Over-Matured', height: 26.7 },
                { w: 42, stage: 'Over-Matured', height: 27.0 },
                { w: 43, stage: 'Over-Matured', height: 27.3 },
                { w: 44, stage: 'Over-Matured', height: 27.6 },
                { w: 45, stage: 'Over-Matured', height: 27.9 },
                { w: 46, stage: 'Over-Matured', height: 28.2 },
                { w: 47, stage: 'Over-Matured', height: 28.5 },
                { w: 48, stage: 'Over-Matured', height: 28.8 },
                { w: 49, stage: 'Over-Matured', height: 29.1 },
                { w: 50, stage: 'Over-Matured', height: 29.4 }
            ],
            'Sandy Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.75 },
                { w: 3, stage: 'Germination', height: 3.5 },
                { w: 4, stage: 'Cotyledon Stage', height: 4.9 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.3 },
                { w: 6, stage: 'First True Leaves', height: 7.7 },
                { w: 7, stage: 'First True Leaves', height: 9.1 },
                { w: 8, stage: 'First True Leaves', height: 10.5 },
                { w: 9, stage: 'Seedling Establishment', height: 10.94 },
                { w: 10, stage: 'Seedling Establishment', height: 11.38 },
                { w: 11, stage: 'Seedling Establishment', height: 11.81 },
                { w: 12, stage: 'Vegetative Growth', height: 12.25 },
                { w: 13, stage: 'Vegetative Growth', height: 12.69 },
                { w: 14, stage: 'Vegetative Growth', height: 13.12 },
                { w: 15, stage: 'Vegetative Growth', height: 13.56 },
                { w: 16, stage: 'Vegetative Growth', height: 14.0 },
                { w: 17, stage: 'Vegetative Growth', height: 14.44 },
                { w: 18, stage: 'Vegetative Growth', height: 14.88 },
                { w: 19, stage: 'Vegetative Growth', height: 15.31 },
                { w: 20, stage: 'Pre-Grafting', height: 15.75 },
                { w: 21, stage: 'Pre-Grafting', height: 16.19 },
                { w: 22, stage: 'Pre-Grafting', height: 16.62 },
                { w: 23, stage: 'Pre-Grafting', height: 17.06 },
                { w: 24, stage: 'Grafting Ready', height: 17.5 },
                { w: 25, stage: 'Grafting Ready', height: 17.94 },
                { w: 26, stage: 'Grafting Ready', height: 18.38 },
                { w: 27, stage: 'Grafting Ready', height: 18.81 },
                { w: 28, stage: 'Market Preparation', height: 19.25 },
                { w: 29, stage: 'Market Preparation', height: 19.69 },
                { w: 30, stage: 'Market Preparation', height: 20.12 },
                { w: 31, stage: 'Market Preparation', height: 20.56 },
                { w: 32, stage: 'Market Ready', height: 21.0 },
                { w: 33, stage: 'Market Ready', height: 21.26 },
                { w: 34, stage: 'Market Ready', height: 21.53 },
                { w: 35, stage: 'Market Ready', height: 21.79 },
                { w: 36, stage: 'Market Ready', height: 22.05 },
                { w: 37, stage: 'Market Ready', height: 22.31 },
                { w: 38, stage: 'Market Ready', height: 22.57 },
                { w: 39, stage: 'Market Ready', height: 22.84 },
                { w: 40, stage: 'Market Ready', height: 23.1 },
                { w: 41, stage: 'Over-Matured', height: 23.36 },
                { w: 42, stage: 'Over-Matured', height: 23.62 },
                { w: 43, stage: 'Over-Matured', height: 23.89 },
                { w: 44, stage: 'Over-Matured', height: 24.15 },
                { w: 45, stage: 'Over-Matured', height: 24.41 },
                { w: 46, stage: 'Over-Matured', height: 24.68 },
                { w: 47, stage: 'Over-Matured', height: 24.94 },
                { w: 48, stage: 'Over-Matured', height: 25.2 },
                { w: 49, stage: 'Over-Matured', height: 25.46 },
                { w: 50, stage: 'Over-Matured', height: 25.72 }
            ],
            'Silty Soil': [
                { w: 1, stage: 'Seed Preparation', height: 0.0 },
                { w: 2, stage: 'Germination', height: 1.85 },
                { w: 3, stage: 'Germination', height: 3.7 },
                { w: 4, stage: 'Cotyledon Stage', height: 5.18 },
                { w: 5, stage: 'Cotyledon Stage', height: 6.66 },
                { w: 6, stage: 'First True Leaves', height: 8.14 },
                { w: 7, stage: 'First True Leaves', height: 9.62 },
                { w: 8, stage: 'First True Leaves', height: 11.1 },
                { w: 9, stage: 'Seedling Establishment', height: 11.56 },
                { w: 10, stage: 'Seedling Establishment', height: 12.03 },
                { w: 11, stage: 'Seedling Establishment', height: 12.49 },
                { w: 12, stage: 'Vegetative Growth', height: 12.95 },
                { w: 13, stage: 'Vegetative Growth', height: 13.41 },
                { w: 14, stage: 'Vegetative Growth', height: 13.88 },
                { w: 15, stage: 'Vegetative Growth', height: 14.34 },
                { w: 16, stage: 'Vegetative Growth', height: 14.8 },
                { w: 17, stage: 'Vegetative Growth', height: 15.26 },
                { w: 18, stage: 'Vegetative Growth', height: 15.73 },
                { w: 19, stage: 'Vegetative Growth', height: 16.19 },
                { w: 20, stage: 'Pre-Grafting', height: 16.65 },
                { w: 21, stage: 'Pre-Grafting', height: 17.11 },
                { w: 22, stage: 'Pre-Grafting', height: 17.57 },
                { w: 23, stage: 'Pre-Grafting', height: 18.04 },
                { w: 24, stage: 'Grafting Ready', height: 18.5 },
                { w: 25, stage: 'Grafting Ready', height: 18.96 },
                { w: 26, stage: 'Grafting Ready', height: 19.43 },
                { w: 27, stage: 'Grafting Ready', height: 19.89 },
                { w: 28, stage: 'Market Preparation', height: 20.35 },
                { w: 29, stage: 'Market Preparation', height: 20.81 },
                { w: 30, stage: 'Market Preparation', height: 21.28 },
                { w: 31, stage: 'Market Preparation', height: 21.74 },
                { w: 32, stage: 'Market Ready', height: 22.2 },
                { w: 33, stage: 'Market Ready', height: 22.48 },
                { w: 34, stage: 'Market Ready', height: 22.76 },
                { w: 35, stage: 'Market Ready', height: 23.03 },
                { w: 36, stage: 'Market Ready', height: 23.31 },
                { w: 37, stage: 'Market Ready', height: 23.59 },
                { w: 38, stage: 'Market Ready', height: 23.87 },
                { w: 39, stage: 'Market Ready', height: 24.14 },
                { w: 40, stage: 'Market Ready', height: 24.42 },
                { w: 41, stage: 'Over-Matured', height: 24.7 },
                { w: 42, stage: 'Over-Matured', height: 24.98 },
                { w: 43, stage: 'Over-Matured', height: 25.25 },
                { w: 44, stage: 'Over-Matured', height: 25.53 },
                { w: 45, stage: 'Over-Matured', height: 25.81 },
                { w: 46, stage: 'Over-Matured', height: 26.09 },
                { w: 47, stage: 'Over-Matured', height: 26.36 },
                { w: 48, stage: 'Over-Matured', height: 26.64 },
                { w: 49, stage: 'Over-Matured', height: 26.92 },
                { w: 50, stage: 'Over-Matured', height: 27.2 }
            ]
        }
    };



    // Helper to get points array for a seed type and soil type
    function getPointsForSeedAndSoil(seedType, soilType = 'Loam Soil') {
        const key = (seedType || '').toString().trim().toLowerCase();
        const seedData = STAGE_BREAKPOINTS_BY_SOIL[key];
        
        // If new structure (by soil), get the specific soil type
        if (seedData && typeof seedData === 'object' && !Array.isArray(seedData)) {
            return seedData[soilType] || seedData['Loam Soil'] || [];
        }
        
        // Fallback to old structure or default
        return seedData || [];
    }

    function getStageForAge(seedType, ageWeeks, soilType = 'Loam Soil') {
        const points = getPointsForSeedAndSoil(seedType, soilType);
        if (points.length === 0) return 'Seed Preparation';
        
        const w = Math.max(1, Math.floor(ageWeeks || 0));
        let stage = points[0].stage;
        for (const p of points) {
            if (w >= p.w) stage = p.stage; else break;
        }
        return stage;
    }

    // Get expected height for a specific week from dataset, based on soil type
    function getExpectedHeight(seedType, ageWeeks, soilType = 'Loam Soil') {
        const points = getPointsForSeedAndSoil(seedType, soilType);
        if (points.length === 0) return 0.0;
        
        const w = Math.max(1, Math.floor(ageWeeks || 0));
        
        // Find the exact week or interpolate between two points
        for (let i = 0; i < points.length; i++) {
            if (points[i].w === w) {
                return points[i].height;
            }
            if (points[i].w > w && i > 0) {
                // Interpolate between previous and current point
                const prev = points[i - 1];
                const curr = points[i];
                const ratio = (w - prev.w) / (curr.w - prev.w);
                const height = prev.height + (curr.height - prev.height) * ratio;
                return parseFloat(height.toFixed(2));
            }
        }
        
        // If week is beyond last point, return last height
        return points[points.length - 1].height;
    }

    // Get maximum week for a seed type and soil type (stops at Market Ready)
    function getMaxWeekForSeedType(seedType, soilType = 'Loam Soil') {
        const points = getPointsForSeedAndSoil(seedType, soilType);
        if (points.length === 0) return 42;
        
        // Find Market Ready week - return the first Market Ready week found
        for (let i = points.length - 1; i >= 0; i--) {
            if (points[i].stage === 'Market Ready') {
                return points[i].w;
            }
        }
        
        // Fallback to last week if Market Ready not found
        return points[points.length - 1].w;
    }

    // Helper function to safely get DOM elements
    function safeGetElement(id, required = true) {
        try {
            const element = document.getElementById(id);
            if (!element && required) {
                console.warn(`Required element with ID '${id}' not found`);
            }
            return element;
        } catch (error) {
            console.error(`Error getting element '${id}':`, error);
            return null;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
        // Hide update button until a prediction is run successfully
        const updateBtn = document.getElementById('updateDetailsBtn');
        if (updateBtn) updateBtn.classList.add('hidden');
    });

    async function initializeApp() {
        try {
            await Promise.all([
                loadPlants(),
                loadProgressRecords()
            ]);
            setupBatches();
        } catch (error) {
            console.error('Error initializing app:', error);
            showNotification('Error loading data. Please try again.', 'error');
        }
    }

    async function loadPlants() {
        try {
            const response = await fetch('/api/plants/all');
            if (response.ok) {
                const result = await response.json();
                plants = result.plants || [];
                console.log('Loaded plants:', plants);
            }
        } catch (error) {
            console.error('Error loading plants:', error);
        }
    }

    async function loadProgressRecords() {
        try {
            const response = await fetch('/api/plant-progress');
            if (response.ok) {
                const result = await response.json();
                progressRecords = result.progress?.data || result.progress || [];
                console.log('Loaded progress records:', progressRecords);
            }
        } catch (error) {
            console.error('Error loading progress records:', error);
        }
    }

    function setupBatches() {
        // Group plants by batch number
        const batchGroups = {};
        plants.forEach(plant => {
            if (plant.batch_number) {
                if (!batchGroups[plant.batch_number]) {
                    batchGroups[plant.batch_number] = [];
                }
                batchGroups[plant.batch_number].push(plant);
            }
        });

        // Get latest record for each batch
        batches = Object.keys(batchGroups).map(batchNumber => {
            const plantsInBatch = batchGroups[batchNumber];
            const plantIds = plantsInBatch.map(p => p.id);
            
            // Find latest record for any plant in this batch
            const batchRecords = progressRecords.filter(record => 
                plantIds.includes(record.plant_id)
            );
            
            const latestRecord = batchRecords.length > 0 ? 
                batchRecords.reduce((latest, current) => 
                    new Date(current.record_date) > new Date(latest.record_date) ? current : latest
                ) : null;

            const representativePlant = plantsInBatch[0];
            
            return {
                batch_number: batchNumber,
                plants: plantsInBatch,
                latest_record: latestRecord,
                plant_count: plantsInBatch.length,
                stock_quantity: representativePlant.stock || 0,
                seed_type: representativePlant.seed_type,
                plant_type: representativePlant.plant_type,
                status: representativePlant.status || 'Available'
            };
        });

        // Sort batches alphabetically by batch_number
        batches.sort((a, b) => {
            const aBatch = (a.batch_number || '').toString();
            const bBatch = (b.batch_number || '').toString();
            return aBatch.localeCompare(bBatch, undefined, { numeric: true, sensitivity: 'base' });
        });

        // Populate batch select (filter out batches with "available" status)
        const batchSelect = safeGetElement('batchSelect');
        if (!batchSelect) {
            console.error('Batch select element not found');
            return;
        }
        batchSelect.innerHTML = '<option value="">Choose from your plant batches</option>';
        
        batches.forEach(batch => {
            // Filter out batches with "available" status
            if (batch.status && batch.status.toLowerCase() === 'available') {
                return; // Skip this batch
            }
            
            const option = document.createElement('option');
            option.value = batch.batch_number;
            option.textContent = `Batch ${batch.batch_number} - ${batch.seed_type} (${batch.stock_quantity} plants)`;
            batchSelect.appendChild(option);
        });

        // Add event listener
        batchSelect.addEventListener('change', function() {
            const selectedBatch = batches.find(b => b.batch_number === this.value);
            if (selectedBatch) {
                displayBatchStatus(selectedBatch);
            } else {
                const batchStatusElement = safeGetElement('batchStatus', false);
                if (batchStatusElement) {
                    batchStatusElement.innerHTML = 
                        '<p class="text-gray-500 text-center py-8">Select a batch to view its current status and latest records</p>';
                }
            }
        });
    }

    function displayBatchStatus(batch) {
        const batchStatus = safeGetElement('batchStatus');
        if (!batchStatus) {
            console.error('Batch status element not found');
            return;
        }
        
        if (!batch.latest_record) {
            batchStatus.innerHTML = `
                <div class="text-center py-8">
                    <div class="w-16 h-16 py-8 bg-gradient-to-br from-yellow-100 to-yellow-200 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">No Records</h4>
                    <p class="text-gray-500 text-md ">Add progress records first</p>
                </div>
            `;
            return;
        }

        const plant = plants.find(p => p.id === batch.latest_record.plant_id);
        const plantFromBatch = batch?.plants && batch.plants.length > 0 ? batch.plants[0] : null;
        const selectedPlant = plant || plantFromBatch;
        
        // Get soil_type from plant (since it's now stored in plants table)
        const plantSoilType = selectedPlant?.soil_type || (batch?.plants && batch.plants.length > 0 ? batch.plants[0]?.soil_type : null);
        const recordDate = new Date(batch.latest_record.record_date);
        const daysSinceRecord = Math.floor((new Date() - recordDate) / (1000 * 60 * 60 * 24));
        
        const heightInches = formatInches(batch.latest_record.height || 0);
        
        // Helper function to format date as "January 1, 2025"
        const formatDateForDisplay = (dateInput) => {
            if (!dateInput) return null;
            const date = dateInput instanceof Date ? dateInput : new Date(dateInput);
            if (isNaN(date.getTime())) return null;
            
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'];
            
            const month = monthNames[date.getMonth()];
            const day = date.getDate();
            const year = date.getFullYear();
            
            return `${month} ${day}, ${year}`;
        };
        
        batchStatus.innerHTML = `
            <div class="bg-white rounded-lg p-3">
                <!-- Compact Header -->
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-md flex items-center justify-center">
                            <i class="fas fa-seedling text-white text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">Batch ${batch.batch_number}</h4>
                            <p class="text-xs text-gray-600">${batch.seed_type}</p>
                        </div>
                    </div>
                </div>

                <!-- Compact Metrics -->
                <div class="grid grid-cols-1 gap-2 mb-3">
                    <div class="bg-white border-b border-gray-200 pb-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-arrow-up text-blue-500 text-xs mr-1"></i>
                                <span class="text-xs text-gray-600">Height</span>
                            </div>
                            <span class="text-xs font-semibold text-gray-900">${heightInches} inches</span>
                        </div>
                    </div>
                </div>

                <!-- Compact Care Info -->
                <div class="space-y-1 mb-3">
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-emerald-500 mr-1"></i>
                            <span class="text-gray-600">Date Planted</span>
                        </div>
                        <span class="font-medium text-gray-900">${formatDateForDisplay(selectedPlant?.date_planted) || '—'}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center">
                            <i class="fas fa-seedling text-yellow-500 mr-1"></i>
                            <span class="text-gray-600">Fertilizer</span>
                        </div>
                        <span class="font-medium text-gray-900">${batch.latest_record.fertilizer_type || 'None'}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center">
                            <i class="fas fa-globe text-orange-500 mr-1"></i>
                            <span class="text-gray-600">Soil</span>
                        </div>
                        <span class="font-medium text-gray-900">${selectedPlant?.soil_type || 'None'}</span>
                    </div>
                </div>

                <!-- Last Record -->
                <div class="flex items-center justify-between bg-gray-50 rounded-md p-2">
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-gray-500 text-xs mr-1"></i>
                        <span class="text-xs text-gray-600">Last Record</span>
                    </div>
                    <span class="text-xs font-medium text-gray-900">${formatDate(batch.latest_record.record_date)} (${daysSinceRecord}d ago)</span>
                </div>

                <!-- Analyze Button -->
                <div class="pt-6 border-t border-gray-200">
                    <button onclick="runReadinessPrediction()" id="predictBtn"
                            class="w-full analyze-button text-white px-4 py-3 rounded-xl font-bold flex items-center justify-center text-md">
                        <i class="fas fa-chart-line mr-2"></i>
                        Analyze Plant Readiness
                    </button>
                </div>
            </div>
        `;
    }

    async function runReadinessPrediction() {
        const batchSelect = safeGetElement('batchSelect');
        if (!batchSelect) {
            showNotification('Batch selection element not found. Please refresh the page.', 'error');
            return;
        }
        const selectedBatchNumber = batchSelect.value;
        
        if (!selectedBatchNumber) {
            showNotification('Please select a batch to analyze', 'error');
            return;
        }

        const selectedBatch = batches.find(b => b.batch_number === selectedBatchNumber);
        if (!selectedBatch || !selectedBatch.latest_record) {
            showNotification('No monitoring records found for this batch', 'error');
            return;
        }

        const button = safeGetElement('predictBtn');
        if (!button) {
            showNotification('Prediction button not found. Please refresh the page.', 'error');
            return;
        }
        const originalText = button.innerHTML;

        // Show loading state
        button.innerHTML = '<div class="loading-spinner mr-2"></div> Analyzing...';
        button.disabled = true;

        try {
            // Calculate age in whole weeks from date_planted (calendar weeks elapsed)
            const plant = plants.find(p => p.id === selectedBatch.latest_record.plant_id) || (selectedBatch.plants && selectedBatch.plants[0]);
            // Robust date parsing to handle MM/DD/YYYY or YYYY-MM-DD
            function parsePlanted(d) {
                if (!d) return null;
                if (d instanceof Date) return d;
                const s = String(d).trim();
                if (/^\d{4}-\d{2}-\d{2}/.test(s)) return new Date(s);
                if (/^\d{2}\/\d{2}\/\d{4}$/.test(s)) {
                    const [mm, dd, yyyy] = s.split('/').map(Number);
                    return new Date(yyyy, mm - 1, dd);
                }
                const t = Date.parse(s);
                return isNaN(t) ? null : new Date(t);
            }
            const plantedDate = parsePlanted(plant?.date_planted);
            const currentDate = new Date();
            const msPerDay = 1000 * 60 * 60 * 24;
            const ageDays = plantedDate ? Math.floor((currentDate - plantedDate) / msPerDay) : 0;
            const ageWeeks = Math.max(1, Math.ceil(ageDays / 7));
            
            // Debug: Log age calculation
            console.log('Age calculation debug:', {
                plantedDate: plantedDate,
                currentDate: currentDate,
                ageDays: ageDays,
                ageWeeks: ageWeeks,
                calculation: `${ageDays} days / 7 = ${ageDays / 7}, ceil = ${Math.ceil(ageDays / 7)}`
            });

            // Derive stage from local mapping as a reliable fallback
            const derivedStage = getStageForAge(selectedBatch.seed_type, ageWeeks);

            // Prepare data for prediction
            // Get soil_type from plant (since it's now stored in plants table)
            const repPlant = selectedBatch?.plants && selectedBatch.plants.length > 0 ? selectedBatch.plants[0] : null;
            const plantSoilType = repPlant?.soil_type || 'Sandy Soil';
            
            const predictionData = {
                batch_number: selectedBatch.batch_number,
                plant_id: selectedBatch.latest_record.plant_id,
                seed_type: selectedBatch.seed_type,
                plant_type: selectedBatch.plant_type,
                age_weeks: ageWeeks,
                avg_height_in: selectedBatch.latest_record.height || 0,
                stage_description: derivedStage,
                soil_type: plantSoilType,
                fertilizer: selectedBatch.latest_record.fertilizer_type || 'None'
            };

            console.log('Sending prediction data:', predictionData);

            // Call Laravel API which will forward to Python API
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch('/api/predictions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(predictionData)
            });

            console.log('API Response status:', response.status);

            if (response.ok) {
                const result = await response.json();
                console.log('API Response:', result);
                
                if (result && result.success && result.prediction) {
                    // Show the update button after successful prediction
                    const updateBtn = safeGetElement('updateDetailsBtn', false);
                    if (updateBtn) {
                        updateBtn.classList.remove('hidden');
                        updateBtn.classList.add('inline-flex');
                    }
                    // Ensure UI has our locally derived age/stage when API doesn't return them
                    const mergedPrediction = {
                        ...result.prediction,
                        age_weeks: (result.prediction.age_weeks ?? ageWeeks),
                        stage_description: (result.prediction.stage_description || derivedStage),
                        avg_height_in: result.prediction.avg_height_in ?? predictionData.avg_height_in
                    };
                    displayPredictionResults(mergedPrediction, selectedBatch);
                    savePredictionHistory(selectedBatch, result.prediction);
                    showNotification('Plant readiness analysis completed successfully!', 'success');
                } else {
                    const errorMsg = result?.message || 'Invalid response from prediction service';
                    console.error('Prediction API error:', result);
                    showNotification('Prediction failed: ' + errorMsg, 'error');
                }
            } else {
                let errorMessage = 'Server error occurred';
                try {
                    const errorData = await response.json();
                    errorMessage = errorData.message || errorMessage;
                } catch (e) {
                    // If we can't parse the error response, use status text
                    errorMessage = `HTTP ${response.status}: ${response.statusText}`;
                }
                console.error('HTTP error:', response.status, response.statusText);
                showNotification('Prediction failed: ' + errorMessage, 'error');
            }
            
        } catch (error) {
            console.error('Prediction error:', error);
            
            // Provide specific error messages based on error type
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                showNotification('Cannot connect to prediction service. Please ensure the Python API is running on http://localhost:5000', 'error');
            } else if (error.name === 'TypeError' && error.message.includes('JSON')) {
                showNotification('Invalid response from prediction service', 'error');
            } else {
                showNotification('Error during prediction: ' + (error.message || 'Unknown error occurred'), 'error');
            }
        } finally {
            // Restore button
            button.innerHTML = originalText;
            button.disabled = false;
        }
    }

    function displayPredictionResults(prediction, batch) {
        try {
            // Validate prediction data first
            if (!prediction || typeof prediction !== 'object') {
                console.error('Invalid prediction data:', prediction);
                showNotification('Invalid prediction data received.', 'error');
                return;
            }

            // Get elements with comprehensive error checking using safe getter
            const statusCard = safeGetElement('predictionStatusCard');
            const readinessStatus = safeGetElement('readinessStatus');
            const daysUntilReady = safeGetElement('daysUntilReady');
            const careInstructions = safeGetElement('careInstructions');
            const noPrediction = safeGetElement('noPrediction');
            const predictionResults = safeGetElement('predictionResults');

            // Check if all required elements exist
            const missingElements = [];
            if (!statusCard) missingElements.push('predictionStatusCard');
            if (!readinessStatus) missingElements.push('readinessStatus');
            if (!daysUntilReady) missingElements.push('daysUntilReady');
            if (!careInstructions) missingElements.push('careInstructions');
            if (!noPrediction) missingElements.push('noPrediction');
            if (!predictionResults) missingElements.push('predictionResults');

            if (missingElements.length > 0) {
                console.error('Missing required DOM elements:', missingElements);
                showNotification('Interface elements not found: ' + missingElements.join(', ') + '. Please refresh the page.', 'error');
                return;
            }

        // Get the days until ready container
        const daysUntilReadyContainer = safeGetElement('daysUntilReadyContainer', false);
        const readinessTextContainer = safeGetElement('readinessTextContainer', false);

        // Update status card styling and content
        if (prediction.ready_to_sell) {
            statusCard.className = 'prediction-result text-white p-4 rounded-lg mb-4 shadow-md';
            readinessStatus.textContent = 'Ready to Sell';

            if (readinessTextContainer) {
                readinessTextContainer.classList.add('text-center');
            }

            // Hide days until ready section when plant is ready
            if (daysUntilReadyContainer) {
                daysUntilReadyContainer.style.display = 'none';
            }
        } else {
            statusCard.className = 'prediction-result not-ready text-white p-4 rounded-lg mb-4 shadow-md';
            readinessStatus.textContent = 'Not Ready to Sell';

            if (readinessTextContainer) {
                readinessTextContainer.classList.remove('text-center');
            }

            const est = Number(prediction.estimated_days_until_ready);
            const hasDays = Number.isFinite(est) && est > 0;

            // Show and update days until ready section only when we have a valid days count
            if (daysUntilReadyContainer) {
                daysUntilReadyContainer.style.display = hasDays ? 'flex' : 'none';
            }

            if (hasDays) {
                daysUntilReady.textContent = `${est} Days remaining`;
            } else {
                daysUntilReady.textContent = '';
            }
        }
        
        // Build progress timeline based on ML prediction growth timeline
        try {
            const weeksContainer = safeGetElement('weeksTimeline', false);
            if (weeksContainer) {
                // Always render a full timeline from Week 1 up to the expected ready week
                // using planted/expected dates from the representative plant in this batch
                function renderFullTimeline(container, batchData){
                    try {
                        const rep = (batchData && batchData.plants && batchData.plants.length) ? batchData.plants[0] : null;
                        const plantedStr = rep && rep.date_planted ? String(rep.date_planted) : '';
                        const planted = plantedStr ? new Date(plantedStr) : null;
                        const today = new Date();
                        
                        // Get soil type from plant (since it's now stored in plants table)
                        // Prioritize plant's soil_type over record's soil_type
                        const soilType = rep?.soil_type || 
                                        batchData.latest_record?.soil_type || 
                                        'Loam Soil';
                        
                        // Use maximum week from dataset for this soil type - stops at Market Ready
                        const maxWeek = getMaxWeekForSeedType(batchData.seed_type, soilType);
                        const totalWeeks = maxWeek; // Show full growth cycle up to Market Ready
                        
                        // Calculate current age for determining past/current/future
                        // If no planted date, all weeks will be shown as 'future'
                        const ageDays = planted ? Math.max(0, Math.floor((today - planted)/(1000*60*60*24))) : -1;
                        const ageWeeks = planted ? Math.max(1, Math.ceil(ageDays/7)) : 0;
                        const effectiveAgeWeeks = planted ? Math.min(ageWeeks, totalWeeks) : 0;

                        const items = [];
                        for (let w = 1; w <= totalWeeks; w++){
                            // If no planted date, all items are 'future'
                            const type = !planted ? 'future' : (w < effectiveAgeWeeks ? 'past' : (w === effectiveAgeWeeks ? 'current' : 'future'));
                            // Get expected height based on actual soil type
                            const expectedHeight = getExpectedHeight(batchData.seed_type, w, soilType);
                            items.push({
                                week: w,
                                height: expectedHeight,
                                stage: getStageForAge(batchData.seed_type, w, soilType),
                                type
                            });
                        }

                        function renderItem(item){
                            const isPast = item.type === 'past';
                            const isCurrent = item.type === 'current';
                            const dotClass = isPast ? 'bg-emerald-600 text-white' : isCurrent ? 'bg-emerald-500 text-white ring-4 ring-emerald-100' : 'bg-gray-100 text-gray-400';
                            const barClass = isPast ? 'bg-emerald-200' : 'bg-gray-200';
                            const textClass = isPast ? 'text-emerald-600' : isCurrent ? 'text-emerald-700' : 'text-gray-500';
                            return `
                                <div class="relative pl-12">
                                    <div class="absolute left-4 top-0 bottom-0 ${barClass} w-0.5"></div>
                                    <div class="absolute left-0 top-2 w-8 h-8 ${dotClass} rounded-full flex items-center justify-center">
                                        ${isPast ? '<i class="fas fa-check text-xs"></i>' : '<i class="fas fa-circle text-[6px]"></i>'}
                                    </div>
                                    <div class="bg-white border border-gray-200 rounded-lg p-3 w-full">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="font-semibold text-gray-900">${item.stage}</div>
                                                <div class="text-xs text-gray-600 mt-1">${item.height} inches</div>
                                            </div>
                                            <div class="text-xs font-semibold ${textClass} ml-2">Week ${item.week}</div>
                                        </div>
                                    </div>
                                </div>`;
                        }

                        let render = '';
                        const current = items.filter(i => i.type==='current');
                        const future = items.filter(i => i.type==='future');
                        if (current.length){ render += '<div class="text-xs font-semibold text-emerald-700 mt-3 mb-2">Current Status</div>' + current.map(renderItem).join(''); }
                        if (future.length){ render += '<div class="text-xs font-semibold text-gray-500 mt-3 mb-2">Future Projections</div>' + future.map(renderItem).join(''); }
                        if (!render){
                            render = '<div class="text-center text-gray-500 py-4 text-xs">No current or future projections available.</div>';
                        }
                        container.innerHTML = render;
                    } catch (e) {
                        console.error('Full timeline render failed', e);
                        container.innerHTML = '<div class="text-center text-gray-500 py-4 text-xs">Unable to render timeline.</div>';
                    }
                }

                renderFullTimeline(weeksContainer, batch);

                // Clicking timeline navigates to Growth Analysis with preselected batch
                try {
                    weeksContainer.querySelectorAll('.relative').forEach(el => {
                        el.style.cursor = 'pointer';
                        el.addEventListener('click', () => {
                            if (batch) window.location.href = `/growth-analysis?batch=${encodeURIComponent(batch.batch_number || '')}`;
                            else window.location.href = '/growth-analysis';
                        });
                    });
                } catch(_) {}
            }
        } catch (error) {
            console.error('Timeline rendering error:', error);
            const weeksContainer = safeGetElement('weeksTimeline', false);
            if (weeksContainer) {
                weeksContainer.innerHTML = '<div class="text-center text-gray-500 py-4 text-xs">Run an analysis to see weekly growth predictions.</div>';
            }
        }

        // Update care information
        careInstructions.textContent = prediction.care_instructions || 'Continue regular monitoring and care.';
        
        // Update stage description and fertilizer recommendation from dataset
        const stageDescription = safeGetElement('stageDescription');
        const fertilizerRecommendation = safeGetElement('fertilizerRecommendation');
        
        // Use dataset-based information from the prediction API
        if (stageDescription) {
            // Use stage description from the prediction API (which comes from dataset)
            stageDescription.textContent = prediction.stage_description || 'Seed preparation';
        }
        
        if (fertilizerRecommendation) {
            // Use recommended fertilizer from the prediction API (which comes from dataset)
            fertilizerRecommendation.textContent = prediction.recommended_fertilizer || prediction.current_fertilizer || 'None';
        }


            // Show results with comprehensive error checking
            try {
                // Hide "no prediction" message
                if (noPrediction) {
                    if (noPrediction.classList && typeof noPrediction.classList.add === 'function') {
                        noPrediction.classList.add('hidden');
                    } else {
                        noPrediction.style.display = 'none';
                    }
                }
                
                // Show prediction results
                if (predictionResults) {
                    if (predictionResults.classList && typeof predictionResults.classList.remove === 'function') {
                        predictionResults.classList.remove('hidden');
                    } else {
                        predictionResults.style.display = 'block';
                    }
                }
            } catch (classError) {
                console.error('Error manipulating element classes:', classError);
                // Fallback to direct style manipulation
                try {
                    if (noPrediction) {
                        noPrediction.style.display = 'none';
                    }
                    if (predictionResults) {
                        predictionResults.style.display = 'block';
                    }
                } catch (styleError) {
                    console.error('Error with style manipulation fallback:', styleError);
                    showNotification('Unable to update interface. Please refresh the page.', 'error');
                    return;
                }
            }
            
            console.log('Prediction results displayed successfully');
        } catch (error) {
            console.error('Error in displayPredictionResults:', error);
            showNotification('Error displaying prediction results: ' + error.message, 'error');
        }
    }

    

    function savePredictionHistory(batch, prediction) {
        const history = JSON.parse(localStorage.getItem('predictionHistory') || '[]');
        
        const predictionRecord = {
            id: Date.now(),
            timestamp: new Date().toISOString(),
            batch_number: batch.batch_number,
            seed_type: batch.seed_type,
            plant_type: batch.plant_type,
            ready_to_sell: prediction.ready_to_sell,
            status: prediction.status
        };

        history.unshift(predictionRecord);
        if (history.length > 10) history.pop(); // Keep only last 10

        localStorage.setItem('predictionHistory', JSON.stringify(history));
        loadPredictionHistory();
    }

    function loadPredictionHistory() {
        const container = safeGetElement('recentPredictions', false);
        const noHistory = safeGetElement('noHistory', false);
        
        const history = JSON.parse(localStorage.getItem('predictionHistory') || '[]');
        
        if (history.length === 0) {
            if (noHistory) {
                if (noHistory.classList && typeof noHistory.classList.remove === 'function') {
                    noHistory.classList.remove('hidden');
                } else {
                    noHistory.style.display = 'block';
                }
            }
            if (container) {
                container.innerHTML = '';
            }
            return;
        }
        
        if (noHistory) {
            if (noHistory.classList && typeof noHistory.classList.add === 'function') {
                noHistory.classList.add('hidden');
            } else {
                noHistory.style.display = 'none';
            }
        }
        
        if (container) {
            container.innerHTML = history.map(pred => `
                    <div class="bg-gray-50 p-3 rounded-lg mb-3 last:mb-0">
                        <div class="flex justify-between items-start">
                            <div>
                        <div class="font-medium text-sm">Batch ${pred.batch_number}</div>
                        <div class="text-xs text-gray-500">${pred.seed_type} - ${pred.plant_type}</div>
                        <div class="text-xs text-gray-500">${formatDate(pred.timestamp)}</div>
                            </div>
                            <div class="text-right">
                        <div class="${pred.ready_to_sell ? 'ready-badge' : 'not-ready-badge'}">
                            ${pred.status}
                        </div>
                            </div>
                        </div>
                    </div>
                `).join('');
        }
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 notification ${
            type === 'success' ? 'bg-green-500 text-white' : 
            type === 'error' ? 'bg-red-500 text-white' : 
            'bg-blue-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200 transition-colors">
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

    // Load prediction history on page load - ensure DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Small delay to ensure all elements are rendered
        setTimeout(function() {
            loadPredictionHistory();
        }, 100);
    });

    // Modal functions for updating plant details
    function openUpdatePlantModal() {
        const batchSelect = safeGetElement('batchSelect');
        if (!batchSelect || !batchSelect.value) {
            showNotification('Please select a batch first', 'error');
            return;
        }

        const selectedBatch = batches.find(b => b.batch_number === batchSelect.value);
        if (!selectedBatch) {
            showNotification('Selected batch not found', 'error');
            return;
        }

        // Populate modal with current batch information
        const modalBatchNumber = safeGetElement('modalBatchNumber');
        const modalPlantType = safeGetElement('modalPlantType');
        const modalCurrentStock = safeGetElement('modalCurrentStock');
        const modalHeight = safeGetElement('modalHeight');
        const modalFertilizer = safeGetElement('modalFertilizer');
        const modalSoil = safeGetElement('modalSoil');

        if (modalBatchNumber) modalBatchNumber.textContent = selectedBatch.batch_number;
        if (modalPlantType) modalPlantType.textContent = selectedBatch.seed_type;
        if (modalCurrentStock) modalCurrentStock.textContent = selectedBatch.stock_quantity;
        
        // Populate additional plant data
        if (modalHeight) {
            modalHeight.textContent = selectedBatch.latest_record?.height != null
                ? `${formatInches(selectedBatch.latest_record.height)} inches`
                : '--';
        }
        if (modalFertilizer) modalFertilizer.textContent = selectedBatch.latest_record?.fertilizer_type || 'None';
        // Get soil_type from plant (since it's now stored in plants table)
        const repPlant = selectedBatch?.plants && selectedBatch.plants.length > 0 ? selectedBatch.plants[0] : null;
        if (modalSoil) modalSoil.textContent = repPlant?.soil_type || '--';

        // Pre-fill form with current data if available
        if (selectedBatch.latest_record) {
            const updateHeight = safeGetElement('updateHeight');
            const updateFertilizer = safeGetElement('updateFertilizer');
            const updateSoilType = safeGetElement('updateSoilType');
            const modalPlantImage = document.getElementById('modalPlantImage');
            const plantStatus = safeGetElement('plantStatus');

            if (updateHeight) updateHeight.value = selectedBatch.latest_record.height || '';
            if (updateFertilizer) updateFertilizer.value = selectedBatch.latest_record.fertilizer_type || '';
            // Get soil_type from plant (since it's now stored in plants table)
            const repPlant = selectedBatch?.plants && selectedBatch.plants.length > 0 ? selectedBatch.plants[0] : null;
            if (updateSoilType) updateSoilType.value = repPlant?.soil_type || '';
            // Display plant image if available (from representative plant)
            try {
                if (modalPlantImage) {
                    const rep = selectedBatch.plants && selectedBatch.plants.length ? selectedBatch.plants[0] : null;
                    const path = String(rep?.image || '');
                    if (path) {
                        const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`;
                        modalPlantImage.src = src;
                        modalPlantImage.classList.remove('hidden');
                    } else {
                        modalPlantImage.classList.add('hidden');
                    }
                }
            } catch(_) {}
            if (plantStatus) {
                const normalizeStatus = (s) => (s || '').toString().trim().toLowerCase().replace(/\s+/g, '_');
                const mapped = normalizeStatus(selectedBatch.status);
                plantStatus.value = mapped === 'not_available' || mapped === 'available' ? mapped : 'available';
            }
        }

        // Show modal with sliding animation
        const modal = safeGetElement('updatePlantModal');
        if (modal) {
            modal.classList.remove('hidden');
            // Trigger sliding animation
            setTimeout(() => {
                modal.classList.remove('translate-x-full');
                modal.classList.add('translate-x-0');
            }, 10);
        }
    }

    function closeUpdatePlantModal() {
        const modal = safeGetElement('updatePlantModal');
        if (modal) {
            modal.classList.remove('translate-x-0');
            modal.classList.add('translate-x-full');
        }
        
        setTimeout(() => {
        if (modal) {
            modal.classList.add('hidden');
        }
        }, 300); // Match transition duration

        // Clear form fields
        const formFields = ['deadPlantsCount', 'plantStatus', 'updateHeight', 'updateFertilizer', 'updateSoilType', 'updateNotes'];
        formFields.forEach(fieldId => {
            const field = safeGetElement(fieldId, false);
            if (field) {
                field.value = '';
            }
        });
    }

    // Removed navigateToPlantProgress - Growth Progress page deleted

    async function updatePlantDetails() {
        const batchSelect = safeGetElement('batchSelect');
        if (!batchSelect || !batchSelect.value) {
            showNotification('No batch selected', 'error');
            return;
        }

        const selectedBatch = batches.find(b => b.batch_number === batchSelect.value);
        if (!selectedBatch) {
            showNotification('Selected batch not found', 'error');
            return;
        }

        // Get form data
        const deadPlantsCount = parseInt(safeGetElement('deadPlantsCount')?.value || 0);
        const plantStatus = safeGetElement('plantStatus')?.value || 'available';
        const updateHeight = parseFloat(safeGetElement('updateHeight')?.value || 0);
        const updateFertilizer = safeGetElement('updateFertilizer')?.value || '';
        const updateSoilType = safeGetElement('updateSoilType')?.value || '';
        const updateNotes = safeGetElement('updateNotes')?.value || '';

        // Validate input
        if (deadPlantsCount < 0) {
            showNotification('Dead plants count cannot be negative', 'error');
            return;
        }

        if (deadPlantsCount > selectedBatch.stock_quantity) {
            showNotification('Dead plants count cannot exceed current stock', 'error');
            return;
        }

        try {
            // Prepare update data
            const updateData = {
                batch_number: selectedBatch.batch_number,
                dead_plants_count: deadPlantsCount,
                plant_status: plantStatus,
                height: updateHeight,
                fertilizer_type: updateFertilizer,
                soil_type: updateSoilType,
                notes: updateNotes
            };

            // Show loading state
            const updateButton = document.querySelector('button[onclick="updatePlantDetails()"]');
            if (updateButton) {
                const originalText = updateButton.innerHTML;
                updateButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
                updateButton.disabled = true;
            }

            // Send update request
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
                showNotification('Plant details updated successfully!', 'success');
                
                // Refresh the batch data
                await loadPlants();
                await loadProgressRecords();
                setupBatches();
                
                // Update the batch status display
                displayBatchStatus(selectedBatch);
                
                // Close modal
                closeUpdatePlantModal();
            } else {
                const errorData = await response.json();
                showNotification('Update failed: ' + (errorData.message || 'Unknown error'), 'error');
            }

        } catch (error) {
            console.error('Error updating plant details:', error);
            showNotification('Error updating plant details: ' + error.message, 'error');
        } finally {
            // Restore button state
            const updateButton = document.querySelector('button[onclick="updatePlantDetails()"]');
            if (updateButton) {
                updateButton.innerHTML = '<i class="fas fa-save mr-2"></i>Update Details';
                updateButton.disabled = false;
            }
        }
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modal = safeGetElement('updatePlantModal');
        if (modal && !modal.classList.contains('hidden')) {
            if (event.target === modal) {
                closeUpdatePlantModal();
            }
        }
    });
</script>
@endpush 