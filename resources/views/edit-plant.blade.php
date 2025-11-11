@extends('layouts.admin')

@section('title', 'Edit Plant')

@push('styles')
<style>
    .form-input {
        transition: all 0.2s ease;
        border: 1.5px solid #e5e7eb;
    }
    .form-input:focus {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        border-color: #10b981;
    }
    .form-input:hover {
        border-color: #9ca3af;
    }
    .required-field::after {
        content: ' *';
        color: #ef4444;
        font-weight: bold;
    }
    .form-section-title {
        color: #111827;
        font-weight: 700;
        font-size: 1.125rem;
        line-height: 1.75rem;
        margin: 0;
    }
    /* Two-column section layout to mirror add-plant */
    .section-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 1024px) {
        .section-grid {
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            align-items: start;
        }
        .section-left { padding-top: 0.375rem; }
    }
    .status-help-text {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        padding: 8px 12px;
        margin-top: 4px;
        font-size: 0.75rem;
        color: #166534;
    }
    .batch-info {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 1rem;
    }
    .batch-code {
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #059669;
        background: #d1fae5;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-block;
    }
    .image-upload-container {
        border: none; /* no border */
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        background: #f9fafb; /* gray-50 */
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 260px;
    }
    .image-upload-container:hover { background: #f9fafb; }
    .image-upload-container.dragover { background: #f9fafb; }
    .image-preview {
        max-width: 200px;
        max-height: 200px;
        border-radius: 8px;
        margin-top: 1rem;
        box-shadow: none;
    }
    .default-image {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 2rem;
    }
    .current-image {
        max-width: 200px;
        max-height: 200px;
        border-radius: 8px;
        margin: 1rem auto;
        box-shadow: none;
    }
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        border: 1.5px solid #d1d5db;
        border-radius: 0.5rem;
        appearance: none;
    }
    .form-select:focus {
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    .form-select:hover {
        border-color: #9ca3af;
    }
    .form-select:disabled {
        background-color: #f9fafb;
        color: #9ca3af;
        cursor: not-allowed;
        border-color: #e5e7eb;
    }
    .form-select:disabled:hover {
        border-color: #e5e7eb;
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
                        <i class="fas fa-seedling text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Edit Plant</h1>
                        <p class="text-sm text-gray-600 mt-1">Update plant information and inventory details</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Plant Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form id="editPlantForm" class="space-y-16 -mt-2" enctype="multipart/form-data">
            <input type="hidden" id="plantId">
            <!-- Basic Plant Information -->
            <div class="section-divider section-grid">
                <div class="section-left -mt-10">
                <h3 class="form-section-title">Basic Plant Information</h3>
                    <p class="text-sm text-gray-500 mt-1 hidden lg:block">Core details used to identify this plant in your inventory.</p>
                </div>
                <div class="section-right -mt-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Seed Type</label>
                        <select id="seedType" required class="w-full px-3 py-2 form-select focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                            <option value="">Select Seed Type</option>
                            <option value="Mango">Mango</option>
                            <option value="Avocado">Avocado</option>
                            <option value="Cacao">Cacao</option>
                            <option value="Durian">Durian</option>
                            <option value="Lanzones">Lanzones</option>
                            <option value="Rambutan">Rambutan</option>
                            <option value="Guava">Guava</option>
                            <option value="Calamansi">Calamansi</option>
                            <option value="Pomelo">Pomelo</option>
                            <option value="Dalandan">Dalandan</option>
                            <option value="Langka">Langka (Jackfruit)</option>
                            <option value="Lemon">Lemon</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Varieties</label>
                        <select id="varieties" required class="w-full px-3 py-2 form-select focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                            <option value="">Select Variety</option>
                            <!-- Options will be populated by JavaScript based on seed type -->
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Soil Type</label>
                        <select id="soilType" required class="w-full px-3 py-2 form-select focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                            <option value="">Select Soil Type</option>
                            <option value="Sandy Soil">Sandy Soil</option>
                            <option value="Loam Soil">Loam Soil</option>
                            <option value="Clay Soil">Clay Soil</option>
                            <option value="Silty Soil">Silty Soil</option>
                        </select>
                        </div>
                        
                    </div>
                </div>
            </div>

            <!-- Inventory Details -->
            <div class="section-divider section-grid">
                <div class="section-left">
                <h3 class="form-section-title">Inventory Details</h3>
                    <p class="text-sm text-gray-500 mt-1 hidden lg:block">Pricing, stock levels, and current availability.</p>
                </div>
                <div class="section-right">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Price (₱)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">₱</span>
                            <input type="number" id="price" required min="0" step="0.01" placeholder="0.00"
                                   class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2 form-input focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Current Stock</label>
                        <input type="number" id="stock" required min="0" placeholder="Enter quantity"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 form-input focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 required-field">Date Planted</label>
                        <input type="date" id="datePlanted" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 form-input focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Plant Image -->
            <div class="section-divider section-grid">
                <div class="section-left">
                <h3 class="form-section-title">Plant Image</h3>
                    <p class="text-sm text-gray-500 mt-1 hidden lg:block">Upload a clear product photo to display in the store.</p>
                </div>
                <div class="section-right">
                    <div class="image-upload-container">
                    <div id="imagePreview">
                        <div class="default-image">
                            <i class="fas fa-seedling"></i>
                        </div>
                            <p class="text-gray-600 mb-2">Current image or preview will show here</p>
                    </div>
                        <img id="currentImage" class="current-image hidden mx-auto" alt="Current plant image">
                        <img id="imagePreviewImg" class="image-preview hidden mx-auto" alt="New plant preview">
                </div>
                <input type="file" id="plantImage" name="image" accept="image/*" class="hidden" onchange="previewImage(this)">
                </div>
            </div>

            <!-- Description -->
            <div class="section-divider section-grid gap-6 lg:gap-12">
                <div class="section-left">
                    <h3 class="form-section-title">Additional Information</h3>
                    <p class="text-sm text-gray-500 mt-1 hidden lg:block">Optional description and care notes.</p>
                </div>
                <div class="section-right">
                    <label class="-mt-2 block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" rows="4" placeholder="Enter plant description, care instructions, special notes, etc."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 form-input focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 resize-none"></textarea>
                    <p class="text-xs text-gray-500 mt-2">Optional: Add details about plant characteristics, growing conditions, or special care requirements</p>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <button type="button" onclick="window.history.back()" 
                            class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </button>
                <button type="submit" 
                        class="px-8 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Plant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hide placeholder by default to avoid flashing on refresh; we'll show it only if no image
    try {
        const placeholder = document.getElementById('imagePreview');
        if (placeholder) placeholder.classList.add('hidden');
    } catch (e) {}

    // Get plant ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    const plantId = urlParams.get('id');
    
    if (plantId) {
        loadPlantData(plantId);
    } else {
        showNotification('Plant ID not found', 'error');
        setTimeout(() => {
            window.location.href = '/plant-inventory';
        }, 2000);
    }
    
    setupFormSubmission();
    setupImageUpload();
    setupVarietiesDropdown();
});

function setupFormSubmission() {
    document.getElementById('editPlantForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        await updatePlant();
    });
}

function setupImageUpload() {
    const container = document.querySelector('.image-upload-container');
    const fileInput = document.getElementById('plantImage');

    // Drag and drop functionality
    container.addEventListener('dragover', function(e) {
        e.preventDefault();
        container.classList.add('dragover');
    });

    container.addEventListener('dragleave', function(e) {
        e.preventDefault();
        container.classList.remove('dragover');
    });

    container.addEventListener('drop', function(e) {
        e.preventDefault();
        container.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            previewImage(fileInput);
        }
    });
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('imagePreviewImg');
    const currentImage = document.getElementById('currentImage');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('hidden');
            preview.classList.add('hidden');
            currentImage.classList.add('hidden');
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        previewImg.classList.add('hidden');
        preview.classList.remove('hidden');
        if (currentImage.src && !currentImage.src.includes('data:')) {
            currentImage.classList.remove('hidden');
        }
    }
}

async function loadPlantData(plantId) {
    try {
        const response = await fetch(`/api/plants/${plantId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                populateForm(data.plant);
            } else {
                showNotification('Failed to load plant data', 'error');
            }
        } else {
            showNotification('Plant not found', 'error');
        }
    } catch (error) {
        console.error('Error loading plant:', error);
        showNotification('Error loading plant data', 'error');
    }
}

function setupVarietiesDropdown() {
    const seedTypeSelect = document.getElementById('seedType');
    const varietiesSelect = document.getElementById('varieties');
    
    // Varieties data organized by seed type
    const varietiesData = {
        'Cacao': ['Criollo', 'Forastero', 'Trinitario'],
        'Langka': ['Tinumbaga', 'Eviarc Sweet', 'Sinilyasi'],
        'Dalandan': ['Davao Dalandan', 'Native Dalandan', 'Valencia-type'],
        'Avocado': ['Hass', 'Fuerte', 'Bacon', 'Reed', 'Wurtz'],
        'Rambutan': ['Rongrien', 'Maharlika'],
        'Lanzones': ['Jolo', 'Duku', 'Longkong'],
        'Durian': ['Monthong', 'D24', 'Arancillo', 'Puyat'],
        'Pomelo': ['Magallanes', 'Davao Pomelo', 'Red Pomelo'],
        'Guava': ['Red Lady', 'Pink Guava', 'Apple Guava'],
        'Calamansi': ['Native Calamansi (Philippines)', 'Seedless Calamansi (new hybrid)'],
        'Mango': ['Carabao (Philippines)', 'Indian Mango', 'Apple Mango'],
        'Lemon': ['Meyer Lemon', 'Eureka Lemon', 'Lisbon Lemon']
    };
    
    // Function to populate varieties dropdown
    window.populateVarieties = function(seedType) {
        if (seedType && varietiesData[seedType]) {
            // Enable dropdown and populate with varieties
            varietiesSelect.disabled = false;
            varietiesSelect.innerHTML = '<option value="">Select Variety</option>';
            
            const varieties = varietiesData[seedType];
            varieties.forEach(variety => {
                const option = document.createElement('option');
                option.value = variety;
                option.textContent = variety;
                varietiesSelect.appendChild(option);
            });
        } else {
            // Disable dropdown and show instructional message
            varietiesSelect.disabled = true;
            varietiesSelect.innerHTML = '<option value="">Please select a seed type first</option>';
        }
    };
    
    // Initialize with empty varieties (no seed type selected initially)
    populateVarieties();
    
    // Listen for seed type changes
    seedTypeSelect.addEventListener('change', function() {
        const selectedSeedType = this.value;
        populateVarieties(selectedSeedType);
        
        // Reset varieties selection when seed type changes
        varietiesSelect.value = '';
    });
}

function populateForm(plant) {
    // Set plant ID
    document.getElementById('plantId').value = plant.id;
    
    // Populate form fields
    document.getElementById('seedType').value = plant.seed_type || '';
    
    // First populate varieties based on seed type, then set the value
    if (plant.seed_type) {
        populateVarieties(plant.seed_type);
        setTimeout(() => {
            document.getElementById('varieties').value = plant.varieties || '';
        }, 100);
    }
    
    document.getElementById('datePlanted').value = plant.date_planted || '';
    if (document.getElementById('soilType')) {
        document.getElementById('soilType').value = plant.soil_type || '';
    }
    // Expected maturity date removed from form
    document.getElementById('price').value = plant.price || '';
    document.getElementById('stock').value = plant.stock || '';
    document.getElementById('description').value = plant.description || '';
    
    // Handle image display
        const currentImage = document.getElementById('currentImage');
        const imagePreview = document.getElementById('imagePreview');
    if (plant.image) {
        if (currentImage) {
            const path = String(plant.image || '');
            const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`;
            currentImage.src = src;
        currentImage.classList.remove('hidden');
        }
        if (imagePreview) imagePreview.classList.add('hidden');
    } else {
        // No image on record: show placeholder
        if (currentImage) currentImage.classList.add('hidden');
        if (imagePreview) imagePreview.classList.remove('hidden');
    }
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('imagePreviewImg');
    const currentImage = document.getElementById('currentImage');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('hidden');
            preview.classList.add('hidden');
            if (currentImage) {
                currentImage.classList.add('hidden');
            }
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        previewImg.classList.add('hidden');
        preview.classList.remove('hidden');
        if (currentImage) {
            currentImage.classList.remove('hidden');
        }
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

function getCategoryForSeedType(seedType) {
    const categoryMap = {
        'Mango': 'Fruit Trees',
        'Avocado': 'Fruit Trees', 
        'Cacao': 'Fruit Trees',
        'Durian': 'Fruit Trees',
        'Lanzones': 'Fruit Trees',
        'Rambutan': 'Fruit Trees',
        'Guava': 'Fruit Trees',
        'Calamansi': 'Fruit Trees',
        'Pomelo': 'Fruit Trees',
        'Dalandan': 'Fruit Trees',
        'Langka': 'Fruit Trees',
        'Lemon': 'Fruit Trees'
    };
    
    return categoryMap[seedType] || 'Fruit Trees';
}

// Status field removed - no toggle needed

async function updatePlant() {
    const plantId = document.getElementById('plantId').value;
    const seedType = document.getElementById('seedType').value;
    const category = getCategoryForSeedType(seedType);
    
    // Create FormData object to handle file upload
    const formData = new FormData();
    formData.append('seed_type', seedType);
    formData.append('category', category);
        formData.append('varieties', document.getElementById('varieties').value);
    formData.append('date_planted', document.getElementById('datePlanted').value);
    formData.append('soil_type', document.getElementById('soilType').value);
    // expected_date removed from form submission
    formData.append('price', parseFloat(document.getElementById('price').value));
    formData.append('stock', parseInt(document.getElementById('stock').value));
    formData.append('status', 'Not Available'); // Status is always "Not Available"
    formData.append('description', document.getElementById('description').value || '');
    
    // Add image if selected
    const imageFile = document.getElementById('plantImage').files[0];
    if (imageFile) {
        formData.append('image', imageFile);
    }

    // Validate required fields
    if (!formData.get('seed_type') || !formData.get('varieties') || !formData.get('soil_type') ||
        !formData.get('price') || !formData.get('stock') || !formData.get('date_planted')) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }

    try {
        const response = await fetch(`/api/plants/${plantId}/update`, {
            method: 'POST', // Using POST for file upload
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        if (response.ok) {
            const result = await response.json();
            if (result.success) {
                showNotification('Plant updated successfully!', 'success');
                setTimeout(() => {
                    window.location.href = '/plant-inventory';
                }, 1500);
            } else {
                showNotification('Failed to update plant: ' + (result.message || 'Unknown error'), 'error');
            }
        } else {
            const errorData = await response.json();
            if (errorData.errors) {
                const firstError = Object.values(errorData.errors)[0][0];
                showNotification('Validation error: ' + firstError, 'error');
            } else {
                showNotification('Failed to update plant: ' + (errorData.message || 'Server error'), 'error');
            }
        }
    } catch (error) {
        console.error('Error updating plant:', error);
        showNotification('Failed to update plant: Network error', 'error');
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
</script>
@endpush
