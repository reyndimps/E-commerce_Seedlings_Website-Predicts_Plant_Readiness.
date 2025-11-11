@extends('layouts.admin')

@section('title', 'Plant Progress Record')


@section('content')

<div class="space-y-4">
    <!-- Enhanced Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <button onclick="window.history.back()" class="text-gray-600 hover:text-gray-800 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </button>
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-xl"></i>
            </div>
                <div>
                        <h1 class="text-2xl font-bold text-gray-900" id="plantTitle">Plant Progress Tracking</h1>
                        <p class="text-sm mt-1" id="plantSubtitle">Monitor growth and development progress</p>
                </div>
            </div>
            </div>
        </div>
    </div>

<!-- Progress Record Form -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-4 sm:p-6 lg:p-9 transition-all duration-300">
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 lg:gap-8">
        <!-- Left: Form (Full width on mobile, 5/12 on xl screens) -->
        <div class="xl:col-span-5">
            <form id="quickEntryForm" class="space-y-5">
                <input type="hidden" id="plantId" name="plant_id">
                
                <!-- Plant Information -->
                <div class="space-y-3 border-b border-gray-300 pb-5">
                    <div class="flex items-center">
                        <i class="fas fa-seedling w-6 h-6 text-emerald-600 mr-3 flex items-center justify-center"></i>
                        <h3 class="text-lg font-bold text-gray-900">Plant Information</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Plant Name</label>
                            <div class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700 font-medium">
                                <span id="plantNameDisplay">Loading...</span>
                            </div>
                        </div>
                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Record Date</label>
                            <input type="date" id="recordDate" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 focus:outline-none">
                        </div>
                    </div>
                </div>
                
                <!-- Growth Metrics -->
                <div class="space-y-3 border-b border-gray-300 pb-5">
                    <div class="flex items-center">
                        <i class="fas fa-chart-line w-6 h-6 text-emerald-600 mr-3 flex items-center justify-center"></i>
                        <h3 class="text-lg font-bold text-gray-900">Growth Metrics</h3>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Height (inches) <span class="text-emerald-600">*</span></label>
                        <input type="number" id="height" step="0.1" min="0" placeholder="Enter current height measurement" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 focus:outline-none text-base">
                    </div>
                </div>
                
                <!-- Fertilizer -->
                <div class="space-y-3 pb-5 border-b border-gray-300">
                    <div class="flex items-center">
                        <i class="fas fa-mountain w-6 h-6 text-emerald-600 mr-3 flex items-center justify-center"></i>
                        <h3 class="text-lg font-bold text-gray-900">Fertilizer</h3>
                    </div>
                    <div class="space-y-3">
                        <!-- Checkbox to indicate if fertilizer was used -->
                        <div class="flex items-center">
                            <input type="checkbox" id="fertilizerCheckbox" class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" onchange="toggleFertilizerInput()">
                            <label for="fertilizerCheckbox" class="ml-3 text-sm font-medium text-gray-700">Fertilizer was used</label>
                        </div>
                        
                        <!-- Fertilizer dropdown (hidden by default) -->
                        <div id="fertilizerInputDiv" style="display: none;">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fertilizer Type</label>
                            <select id="fertilizerUsed" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors text-base">
                                <option value="">Select fertilizer</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3.5 rounded-lg font-semibold flex items-center justify-center transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>Record Progress
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Progress Timeline (Full width on mobile, 7/12 on xl screens) -->
        <div class="xl:col-span-7 border border-gray-200 rounded-2xl bg-gray-50 px-4 py-5 sm:px-6 lg:px-8 lg:py-6 shadow-sm flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-5 gap-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-history text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="text-base sm:text-lg uppercase tracking-wide text-emerald-600 font-semibold">
                            Progress Records Timeline
                        </p>
                        <p class="text-sm text-gray-500">Past growth records for this plant</p>
                    </div>
                </div>
            </div>

            <div class="relative h-[220px] lg:h-[320px] overflow-y-auto pr-2" id="progressTimelineWrapper">
                <!-- Loading Animation -->
                <div id="progressTimelineLoading" class="flex flex-col items-center justify-center py-16">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600 mb-3"></div>
                    <p class="text-sm text-gray-500">Loading progress records...</p>
                </div>
                
                <div id="progressTimeline" class="space-y-0 hidden">
                    <!-- Timeline items injected via JavaScript -->
                </div>
                
                <!-- Empty State - Centered in timeline -->
                <div id="progressTimelineEmpty" class="flex flex-col items-center justify-center py-16 text-center hidden">
                    <i class="fas fa-chart-line text-gray-300 text-5xl mb-3"></i>
                    <p class="text-base text-gray-500 font-medium">No progress records yet.</p>
                    <p class="text-sm text-gray-400 mt-1">Record the first measurement to start the timeline.</p>
                </div>
            </div>

            <!-- Bottom Label -->
            <div id="progressTimelineFooter" class="pt-4 border-t border-gray-300 text-center hidden">
                <p class="text-sm text-gray-500">
                    <span id="timelineRecordCount">0</span> record(s) total
                </p>
            </div>
        </div>
    </div>
</div>
</div>

@endsection

@push('scripts')
<script>
let plantId = null;
let plantData = null;
let plantRecords = [];
let expectedTimeline = [];

function normalizeSoilLabelForStages(soil) {
    const raw = (soil || '').toString().trim();
    if (!raw) return '';
    // Prefer a stable normalized form for comparisons
    const base = raw.replace(/\s+soil\s*$/i, '').trim();
    return base;
}

function getExpectedHeightFromStageBreakpoints(seedType, soilType, week) {
    try {
        const seedKey = (seedType || '').toString().trim().toLowerCase();
        if (!seedKey) return null;
        const soilNorm = normalizeSoilLabelForStages(soilType).toLowerCase();
        const bySeed = (typeof STAGE_BREAKPOINTS_BY_SOIL !== 'undefined') ? STAGE_BREAKPOINTS_BY_SOIL[seedKey] : null;
        if (!bySeed) return null;

        const candidates = [];
        if (soilNorm) {
            const soilKeyMatch = Object.keys(bySeed).find(k => normalizeSoilLabelForStages(k).toLowerCase() === soilNorm);
            if (soilKeyMatch && bySeed[soilKeyMatch]) {
                candidates.push(bySeed[soilKeyMatch]);
            }
        }

        // If soil doesn't match exactly, fall back to any soil curve for that seed type
        if (candidates.length === 0) {
            const firstSoilKey = Object.keys(bySeed)[0];
            if (firstSoilKey && bySeed[firstSoilKey]) candidates.push(bySeed[firstSoilKey]);
        }

        const curve = candidates[0];
        if (!Array.isArray(curve)) return null;

        const entry = curve.find(e => Number(e.w) === Number(week));
        const h = entry ? Number(entry.height) : NaN;
        return Number.isFinite(h) ? h : null;
    } catch (e) {
        return null;
    }
}

// Fertilizer data based on plant types - Based on actual dataset usage
const fertilizerData = {
    'Mango': [
        'Starter Solution (low NPK)',
        'Urea (46-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Avocado': [
        'Starter Solution (low NPK)',
        'Urea (46-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Cacao': [
        'Starter Solution (low NPK)',
        'Urea (46-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Langka': [
        'Starter Solution (low NPK)',
        'Ammonium Sulfate (21-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Dalandan': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Rambutan': [
        'Starter Solution (low NPK)',
        'Ammonium Sulfate (21-0-0)',
        'Potassium Chloride (0-0-60)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Lanzones': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Durian': [
        'Starter Solution (low NPK)',
        'Ammonium Sulfate (21-0-0)',
        'Muriate of Potash (0-0-60)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Pomelo': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Guava': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Calamansi': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ],
    'Lemon': [
        'Starter Solution (low NPK)',
        'Ammonium Nitrate (34-0-0)',
        'Complete (14-14-14)',
        'Organic Compost',
        'Maintenance (low N)'
    ]
};

// Test function to verify all plant types have fertilizer data
function testAllPlantTypes() {
    const allDatasetTypes = ['Mango', 'Avocado', 'Cacao', 'Langka', 'Dalandan', 'Rambutan', 'Lanzones', 'Durian', 'Pomelo', 'Guava', 'Calamansi', 'Lemon'];
    const results = {};
    
    allDatasetTypes.forEach(plantType => {
        const fertilizers = fertilizerData[plantType] || [];
        results[plantType] = {
            hasData: fertilizers.length > 0,
            count: fertilizers.length,
            fertilizers: fertilizers
        };
    });
    
    console.log('Fertilizer Data Coverage Test:', results);
    
    const missingTypes = allDatasetTypes.filter(type => !fertilizerData[type]);
    if (missingTypes.length === 0) {
        console.log('✅ All 12 plant types have fertilizer data!');
    } else {
        console.error('❌ Missing fertilizer data for:', missingTypes);
    }
    
    return results;
}

document.addEventListener('DOMContentLoaded', function() {
    // Test all plant types on page load
    testAllPlantTypes();
    
    // Get plant ID from URL
    const urlPath = window.location.pathname;
    plantId = urlPath.split('/').pop();
    
    if (plantId && plantId !== 'plant-progress') {
        initializePage();
    } else {
        showNotification('Invalid plant ID', 'error');
        window.location.href = '/nursery-management';
    }
});

async function initializePage() {
    await loadPlantData();
    await loadPlantRecords();
    await loadExpectedTimeline();
    setupEventListeners();
    
    // Set current plant ID and today's date
    document.getElementById('plantId').value = plantId;
    document.getElementById('recordDate').value = new Date().toISOString().split('T')[0];
}

async function loadPlantData() {
    try {
        const response = await fetch(`/api/plants/${plantId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });
        
        if (response.ok) {
            const result = await response.json();
            if (result.success && result.plant) {
                plantData = result.plant;
                updatePlantInfo();
                populateFertilizerDropdown();
            } else {
                throw new Error(result.message || 'Plant not found');
            }
        } else if (response.status === 404) {
            throw new Error('Plant not found');
        } else {
            throw new Error(`Server error: ${response.status}`);
        }
    } catch (error) {
        console.error('Error loading plant data:', error);
        showNotification(`Error loading plant data: ${error.message}`, 'error');
        
        // Redirect after 3 seconds
        setTimeout(() => window.location.href = '/nursery-management', 3000);
    }
}

async function loadPlantRecords() {
    const loadingEl = document.getElementById('progressTimelineLoading');
    const timelineEl = document.getElementById('progressTimeline');
    const emptyEl = document.getElementById('progressTimelineEmpty');
    const footerEl = document.getElementById('progressTimelineFooter');
    
    // Show loading animation
    if (loadingEl) loadingEl.classList.remove('hidden');
    if (timelineEl) timelineEl.classList.add('hidden');
    if (emptyEl) emptyEl.classList.add('hidden');
    if (footerEl) footerEl.classList.add('hidden');
    
    try {
        const response = await fetch(`/api/plant-progress/plant/${plantId}`);
        if (response.ok) {
            const result = await response.json();
            plantRecords = result.progress || [];
            updateCurrentMetrics();
            renderProgressTimeline();
        }
    } catch (error) {
        console.error('Error loading plant records:', error);
        plantRecords = [];
        renderProgressTimeline();
    } finally {
        // Hide loading animation
        if (loadingEl) loadingEl.classList.add('hidden');
    }
}

async function loadExpectedTimeline() {
    try {
        const response = await fetch(`/api/plant-progress/plant/${plantId}/expected-timeline`);
        if (!response.ok) {
            expectedTimeline = [];
            return;
        }
        const result = await response.json();
        if (result && result.success && Array.isArray(result.timeline)) {
            expectedTimeline = result.timeline;
        } else {
            expectedTimeline = [];
        }
    } catch (error) {
        console.error('Error loading expected timeline:', error);
        expectedTimeline = [];
    }
}

function updatePlantInfo() {
    if (!plantData) return;
    
    // Update plant name display
    const plantNameDisplay = document.getElementById('plantNameDisplay');
    if (plantNameDisplay) {
        plantNameDisplay.textContent = plantData.seed_type || 'Unknown Plant';
    }
}

// Toggle fertilizer input visibility based on checkbox
function toggleFertilizerInput() {
    const checkbox = document.getElementById('fertilizerCheckbox');
    const inputDiv = document.getElementById('fertilizerInputDiv');
    const fertilizerSelect = document.getElementById('fertilizerUsed');
    
    if (checkbox.checked) {
        inputDiv.style.display = 'block';
    } else {
        inputDiv.style.display = 'none';
        fertilizerSelect.value = ''; // Clear selection when unchecked
    }
}

function populateFertilizerDropdown() {
    if (!plantData) return;
    
    const fertilizerSelect = document.getElementById('fertilizerUsed');
    const plantType = plantData.seed_type;
    
    // Debug: Log plant type and available fertilizers
    console.log('Plant type:', plantType);
    console.log('Available plant types in fertilizerData:', Object.keys(fertilizerData));
    console.log('Fertilizers for this plant type:', fertilizerData[plantType]);
    
    // Validate that all plant types are covered
    const allDatasetTypes = ['Mango', 'Avocado', 'Cacao', 'Langka', 'Dalandan', 'Rambutan', 'Lanzones', 'Durian', 'Pomelo', 'Guava', 'Calamansi', 'Lemon'];
    const missingTypes = allDatasetTypes.filter(type => !fertilizerData[type]);
    if (missingTypes.length > 0) {
        console.warn('Missing fertilizer data for plant types:', missingTypes);
    }
    
    // Clear existing options except the first one
    fertilizerSelect.innerHTML = '<option value="">Select fertilizer</option>';
    
    // Get fertilizers for this plant type
    const fertilizers = fertilizerData[plantType] || [];
    
    // Add fertilizer options
    fertilizers.forEach(fertilizer => {
        const option = document.createElement('option');
        option.value = fertilizer;
        option.textContent = fertilizer;
        fertilizerSelect.appendChild(option);
    });
    
    // If no fertilizers found for this plant type, show a message
    if (fertilizers.length === 0) {
        console.error(`No fertilizer data found for plant type: ${plantType}`);
        const option = document.createElement('option');
        option.value = '';
        option.textContent = `No specific fertilizers available for this plant type (${plantType})`;
        option.disabled = true;
        fertilizerSelect.appendChild(option);
        
        // Add a generic fertilizer option as fallback
        const genericOption = document.createElement('option');
        genericOption.value = 'None';
        genericOption.textContent = 'None';
        fertilizerSelect.appendChild(genericOption);
    } else {
        console.log(`Successfully loaded ${fertilizers.length} fertilizers for ${plantType}`);
    }
}

function updateCurrentMetrics() {
    const latestRecord = plantRecords[0];
    
    if (latestRecord) {
        // Populate form with existing data for convenience
        populateFormWithExistingData(latestRecord);
    }
}

function renderProgressTimeline() {
    const timeline = document.getElementById('progressTimeline');
    const emptyState = document.getElementById('progressTimelineEmpty');
    const footerEl = document.getElementById('progressTimelineFooter');
    const recordCountEl = document.getElementById('timelineRecordCount');
    
    if (!timeline) return;

    const plantedDate = plantData && plantData.date_planted ? new Date(plantData.date_planted) : null;
    const today = new Date();

    // Determine current week from date planted (fallback to the max week from expectedTimeline)
    let currentWeek = 0;
    if (plantedDate && !isNaN(plantedDate.getTime())) {
        const planted = new Date(plantedDate.getFullYear(), plantedDate.getMonth(), plantedDate.getDate());
        const td = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        const diffDays = Math.max(0, Math.floor((td - planted) / (1000 * 60 * 60 * 24)));
        currentWeek = Math.max(1, Math.ceil(diffDays / 7));
    } else if (Array.isArray(expectedTimeline) && expectedTimeline.length > 0) {
        currentWeek = Math.max(...expectedTimeline.map(t => Number(t.week) || 0));
    }

    const expectedByWeek = new Map();
    if (Array.isArray(expectedTimeline)) {
        expectedTimeline.forEach(item => {
            const w = Number(item.week);
            if (!Number.isFinite(w) || w <= 0) return;
            expectedByWeek.set(w, item.expected_height_in);
        });
    }

    // Map actual progress records to week (choose the latest record in that week)
    const actualByWeek = new Map();
    if (Array.isArray(plantRecords)) {
        const sortedRecords = [...plantRecords].sort((a, b) => {
            const da = new Date(a.record_date || a.created_at || 0);
            const db = new Date(b.record_date || b.created_at || 0);
            return db - da;
        });

        sortedRecords.forEach(record => {
            const dateObj = new Date(record.record_date || record.created_at || '');
            if (!plantedDate || isNaN(plantedDate.getTime()) || isNaN(dateObj.getTime())) return;

            const planted = new Date(plantedDate.getFullYear(), plantedDate.getMonth(), plantedDate.getDate());
            const rec = new Date(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate());
            const diffDays = Math.max(0, Math.floor((rec - planted) / (1000 * 60 * 60 * 24)));
            const week = Math.max(1, Math.ceil(diffDays / 7));

            if (!actualByWeek.has(week)) {
                actualByWeek.set(week, record);
            }
        });
    }

    if (!currentWeek || currentWeek <= 0) {
        timeline.innerHTML = '';
        timeline.classList.add('hidden');
        if (emptyState) emptyState.classList.remove('hidden');
        if (footerEl) footerEl.classList.add('hidden');
        return;
    }

    timeline.classList.remove('hidden');
    if (emptyState) emptyState.classList.add('hidden');
    if (footerEl) footerEl.classList.remove('hidden');
    if (recordCountEl) recordCountEl.textContent = (plantRecords || []).length;

    const items = [];
    for (let w = 1; w <= currentWeek; w++) {
        let expected = expectedByWeek.has(w) ? expectedByWeek.get(w) : null;
        if (expected === null || expected === undefined || expected === '') {
            expected = getExpectedHeightFromStageBreakpoints(plantData && plantData.seed_type, plantData && plantData.soil_type, w);
        }
        const record = actualByWeek.get(w) || null;

        const expectedText = (expected === null || expected === undefined || expected === '')
            ? '—'
            : `${Number(expected).toFixed(2)} in`;

        let actualText = '—';
        if (record) {
            const rawHeight = typeof record.height === 'number' ? record.height : parseFloat(record.height || 0);
            actualText = Number.isFinite(rawHeight) ? `${rawHeight.toFixed(2)} in` : '—';
        }

        // Compute date range label for the week
        let weekDateRange = '';
        if (plantedDate && !isNaN(plantedDate.getTime())) {
            const start = new Date(plantedDate.getFullYear(), plantedDate.getMonth(), plantedDate.getDate());
            start.setDate(start.getDate() + (w - 1) * 7);
            const end = new Date(start);
            end.setDate(end.getDate() + 6);
            const startLabel = start.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const endLabel = end.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            weekDateRange = `${startLabel} - ${endLabel}`;
        }

        const fertilizer = record ? (record.fertilizer_type || 'None') : 'None';

        items.push({
            week: w,
            expectedText,
            actualText,
            weekDateRange,
            fertilizer
        });
    }

    // Render newest week first
    items.sort((a, b) => b.week - a.week);

    const itemsHtml = items.map((item, index) => {
        const isLast = index === items.length - 1;
        const isFirst = index === 0;
        const isCurrent = item.week === currentWeek;

        return `
            <div class="flex items-stretch space-x-3">
                <div class="flex flex-col items-center justify-between">
                    ${!isFirst ? '<div class="flex-1 w-px bg-emerald-200"></div>' : '<div class="flex-1"></div>'}
                    <div class="w-7 h-7 rounded-full flex items-center justify-center ${isCurrent ? 'bg-emerald-500 text-white' : 'bg-emerald-100 text-emerald-600'} shadow-sm">
                        <i class="fas fa-check text-[11px]"></i>
                    </div>
                    ${!isLast ? '<div class="flex-1 w-px bg-emerald-200"></div>' : '<div class="flex-1"></div>'}
                </div>

                <div class="flex-1 bg-gray-50 hover:bg-white border border-gray-300 hover:border-emerald-300 rounded-xl px-3 py-3 my-2 shadow-sm transition-colors duration-150">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-md font-semibold text-gray-900 truncate">Week ${item.week}</p>
                        <div class="flex items-center space-x-2">
                            <div class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold border border-gray-200">
                                Expected: ${item.expectedText}
                            </div>
                            <div class="inline-flex items-center justify-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">
                                Actual: ${item.actualText}
                            </div>
                        </div>
                    </div>
                    ${item.weekDateRange ? `<p class="text-sm text-gray-500 mb-1">${item.weekDateRange}</p>` : ''}
                    <p class="text-sm text-gray-500">
                        Fertilizer: <span class="font-medium text-gray-700">${item.fertilizer}</span>
                    </p>
                </div>
            </div>
        `;
    }).join('');

    timeline.innerHTML = itemsHtml;
}

function populateFormWithExistingData(record) {
    // Populate form fields with existing data (excluding height for fresh measurements)
    const fertilizerCheckbox = document.getElementById('fertilizerCheckbox');
    const fertilizerSelect = document.getElementById('fertilizerUsed');
    
    if (record.fertilizer_type && record.fertilizer_type !== 'None') {
        fertilizerCheckbox.checked = true;
        toggleFertilizerInput(); // Show the input
        fertilizerSelect.value = record.fertilizer_type;
    } else {
        fertilizerCheckbox.checked = false;
        toggleFertilizerInput(); // Hide the input
    }
}

function setupEventListeners() {
    document.getElementById('quickEntryForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        // Client-side required validation with modal
        const heightVal = document.getElementById('height').value.trim();
        if (!heightVal) {
            showLocalErrorModal('Please fill in Height.');
            return;
        }
        await saveRecord();
    });
}

async function saveRecord() {
    const fertilizerCheckbox = document.getElementById('fertilizerCheckbox');
    const fertilizerValue = fertilizerCheckbox.checked ? document.getElementById('fertilizerUsed').value : 'None';
    
    const formData = {
        plant_id: document.getElementById('plantId').value,
        record_date: document.getElementById('recordDate').value,
        height: parseFloat(document.getElementById('height').value) || null,
        fertilizer_type: fertilizerValue || 'None'
    };

    if (!formData.plant_id || !formData.record_date) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }

    try {
        const response = await fetch('/api/plant-progress', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            const result = await response.json();
            if (result.success) {
                // Show success notification
                showNotification('Progress record saved successfully!', 'success');
                
                // Redirect to nursery management page after a short delay
                setTimeout(() => {
                    window.location.href = '/nursery-management';
                }, 1500);
            } else {
                showNotification('Failed to save record: ' + (result.message || 'Unknown error'), 'error');
            }
        } else {
            const errorData = await response.json();
            showNotification('Failed to save record: ' + (errorData.message || 'Server error'), 'error');
        }
    } catch (error) {
        console.error('Error saving record:', error);
        showNotification('Failed to save record: Network error', 'error');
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

// Local error modal for required fields
function showLocalErrorModal(message) {
    const backdrop = document.createElement('div');
    backdrop.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
    backdrop.innerHTML = `
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mx-auto mb-4">
                    <i class="fas fa-exclamation-circle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 text-center mb-2">Missing Required Fields</h3>
                <p class="text-gray-600 text-center mb-6">${message}</p>
                <div class="flex justify-center">
                    <button id="localErrorOk" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">OK</button>
                </div>
            </div>
        </div>`;
    document.body.appendChild(backdrop);
    document.getElementById('localErrorOk').addEventListener('click', function() {
        if (backdrop && backdrop.parentElement) backdrop.parentElement.removeChild(backdrop);
    });
    // Close on backdrop click
    backdrop.addEventListener('click', function(e){ if (e.target === backdrop) { if (backdrop.parentElement) backdrop.parentElement.removeChild(backdrop); } });
}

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
</script>

@endpush