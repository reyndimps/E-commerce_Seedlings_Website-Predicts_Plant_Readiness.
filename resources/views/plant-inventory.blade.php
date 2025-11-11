@extends('layouts.admin')

@section('title', 'Plant Inventory Management')

@push('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: #f9fafb;
    }
    .btn-action {
        transition: all 0.2s ease;
    }
    .btn-action:hover {
        transform: translateY(-1px);
    }
    .modal {
        transition: all 0.3s ease;
    }
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
        min-width: 100px;
        text-align: center;
        white-space: nowrap;
        line-height: 1.2;
    }
    .status-available {
        /* Tailwind green-100 - more visible */
        background-color: #dcfce7;
        color: #166534;
    }
    .status-limited {
        /* Tailwind orange-100 - more visible */
        background-color: #fed7aa;
        color: #9a3412;
    }
    .status-out {
        /* Tailwind red-100 - more visible */
        background-color: #fee2e2;
        color: #dc2626;
    }
    .status-not-available {
        /* Tailwind gray-100 - more visible */
        background-color: #f3f4f6;
        color: #374151;
    }
    .one-line { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 190px; display: block; }
    #plantsTableBody td.plant-details { max-width: 340px; }
    .date-column {
        min-width: 140px;
        max-width: 160px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .radio-group {
        display: flex;
        gap: 1rem;
        margin-top: 0.5rem;
    }
    .radio-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .radio-item input[type="radio"] {
        width: 1rem;
        height: 1rem;
        accent-color: #15803d;
    }
    .plant-image {
        width: 50px;
        height: 50px;
        border-radius: 5px;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }
    .default-plant-icon {
        width: 50px;
        height: 50px;
        color: #15803d;
        border-radius: 5px; 
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        border: 2px solid #e5e7eb;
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
    .action-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
            <i class="fas fa-seedling text-white text-xl"></i>
        </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Plant Inventory Management</h1>
                <p class="text-sm text-gray-600 mt-1">Manage your nursery plant collection and stock levels</p>
            </div>
        </div>
            <div class="flex space-x-3">
                <button onclick="toggleArchivedView()" 
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl btn-action flex items-center">
                    <i class="fas fa-archive mr-2"></i><span id="archivedToggleLabel">View Archived</span>
                </button>
            </div>
            </div>
        </div>

    <!-- Unified Search/Filter + Table Container -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Search and Filters Row -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 px-6 pt-6 pb-2">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Search plants..." 
                            class="w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex space-x-3">
                <select id="seedTypeFilter" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <option value="">All Seed Types</option>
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
                    <option value="Langka">Langka</option>
                    <option value="Lemon">Lemon</option>
                </select>
                <select id="statusFilter" 
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                    <option value="">All Status</option>
                    <option value="Available">Available</option>
                    <option value="Limited Stock">Limited Stock</option>
                    <option value="Out of Stock">Out of Stock</option>
                    <option value="Not Available">Not Available</option>
                </select>
                
                <a href="/add-plant" 
                   class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Plant
                </a>
            </div>
        </div>
    <!-- Plants Table -->
        <div class="overflow-x-auto">
            <table class="w-full table-hover">
                <thead class="bg-gray-50 border-t border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">No.</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Plant Details</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Varieties</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Batch Number</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Stock</th>
                        
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="plantsTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Loading State -->
                    <tr id="plantsLoadingState">
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-sm font-medium">Loading plant inventory...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Empty State -->
        <div id="emptyState" class="text-center py-12 hidden">
            <i class="fas fa-seedling text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No plants found</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Get started by adding your first plant to the inventory.</p>

        </div>
    </div>
    <!-- Pagination -->
    <div id="pagination" class="mt-6">
        <!-- Pagination will be rendered here -->
    </div>
</div>


@endsection

@push('scripts')
<script>
    // Global variables
    let plants = [];
    let currentPlantId = null;
    let nextId = 1;
    const API_BASE = '/api';
    let viewingArchived = false;

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
        setupEventListeners();
    });

    function initializeApp() {
        loadPlantsFromAPI();
    }

    function setupEventListeners() {
        // Search and filter events
        document.getElementById('searchInput').addEventListener('input', filterPlants);
        document.getElementById('seedTypeFilter').addEventListener('change', filterPlants);
        document.getElementById('statusFilter').addEventListener('change', filterPlants);
        

    }

    function renderPlantsTable(plantsToRender = plants) {
        const tbody = document.getElementById('plantsTableBody');
        const emptyState = document.getElementById('emptyState');
        
        tbody.innerHTML = '';
        
        if (plantsToRender.length === 0) {
            emptyState.classList.remove('hidden');
            return;
        }
        
        emptyState.classList.add('hidden');
        
        // Determine row numbering offset using pagination meta if available
        const startIndex = (window.currentPageMeta?.current_page ? (window.currentPageMeta.current_page - 1) * (window.currentPageMeta.per_page || plantsToRender.length) : ((currentPage - 1) * (window.currentPageMeta?.per_page || 7)));
        
        plantsToRender.forEach((plant, index) => {
            const rowNumber = startIndex + index + 1;
            const row = createPlantRow(plant, rowNumber);
            tbody.appendChild(row);
        });
    }

    function createPlantRow(plant, rowNumber) {
        const row = document.createElement('tr');
        
        const status = getPlantStatus(plant.stock, plant.status, plant.display_stock);
        const statusClass = getStatusClass(status);
        const isArchived = Boolean(plant.deleted_at) || Boolean(plant.is_archived);
        
        // Create image cell
        // If image is a storage path (plants/...), serve from /storage; if it starts with images/, serve directly from /images
        const isPublicImage = plant.image && (plant.image.startsWith('images/'));
        const imgSrc = plant.image ? (isPublicImage ? `/${plant.image}` : `/storage/${plant.image}`) : '';
        const imageCell = plant.image ? 
            `<img src="${imgSrc}" alt="${plant.seed_type}" class="plant-image mx-auto" onerror="this.parentElement.innerHTML='<div class=\\'default-plant-icon\\'><i class=\\'fas fa-seedling\\'></i></div>'">` :
            `<div class="default-plant-icon mx-auto"><i class="fas fa-seedling"></i></div>`;
        
        row.innerHTML = `
            <td class="px-6 py-4">
                <span class=" text-center text-sm text-gray-900">${rowNumber}</span>
            </td>
            <td class="text-center px-6 py-4">
                ${imageCell}
            </td>
            <td class="px-6 py-4 plant-details">
                <div>
                    <div class="text-sm font-medium text-gray-900">${plant.seed_type}</div>
                </div>
            </td>
            <td class="px-6 py-4">
                <span class="text-sm text-gray-900">${plant.varieties || 'N/A'}</span>
            </td>
            <td class="px-6 py-4 text-center">
                <span class="text-sm text-gray-900 font-mono">${plant.batch_number || 'N/A'}</span>
            </td>
            <td class="px-6 text-center py-4">
                <span class="text-sm font-medium text-emerald-600">₱${parseFloat(plant.price).toLocaleString()}</span>
            </td>
            <td class="px-6 text-center py-4">
                ${parseInt(plant.display_stock || 0) === 0 ? 
                    '<div class="text-xs text-red-600 font-semibold mb-1">Out of Stock</div>' : 
                    ''
                }
                <span class="text-sm text-gray-900">${plant.stock}</span>
            </td>
            
            <td class="px-6 py-4">
                <span class="status-badge py-2.5 ${statusClass}">${status}</span>
            </td>
            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center space-x-2">
                    ${!isArchived ? `
                        <button onclick="archivePlant(${plant.id})" 
                                class="border-2 inline-flex items-center space-x-2 px-2.5 py-2 text-emerald-700 border-emerald-600 hover:border-emerald-700 bg-white hover:bg-emerald-50 rounded-md" 
                                title="Archive">
                            <i class=\"fas fa-box-archive\"></i>
                            <span class=\"text-sm font-medium\">Archive</span>
                        </button>
                        <button onclick="window.location.href='/edit-plant?id=${plant.id}'" 
                                class="border-2 inline-flex items-center space-x-2 px-4 py-2 text-white border-emerald-600 hover:border-emerald-700 bg-emerald-600 hover:bg-emerald-700 rounded-md" 
                                title="Edit Plant">
                            <i class=\"fas fa-edit\"></i> 
                            <span class=\"text-sm font-medium\">Edit</span>
                        </button>
                    ` : `
                        <button onclick="restorePlant(${plant.id})" 
                                class="border-2 inline-flex items-center space-x-2 px-2.5 py-2 text-emerald-700 border-emerald-600 hover:border-emerald-700 bg-white hover:bg-emerald-50 rounded-md" 
                                title="Restore">
                            <i class=\"fas fa-rotate-left\"></i>
                            <span class=\"text-sm font-medium\">Restore</span>
                        </button>
                    `}
                </div>
            </td>
        `;
        
        return row;
    }

    function getPlantStatus(stock, status, displayStock = null) {
        if (status && status !== 'active') {
            return status;
        }
        
        // Use display_stock for availability determination
        const availableStock = displayStock !== null ? displayStock : stock;
        
        if (availableStock === 0) return 'Out of Stock';
        if (availableStock <= 10) return 'Limited Stock';
        return 'Available';
    }

    function getStatusClass(status) {
        switch (status) {
            case 'Available': return 'status-available';
            case 'Limited Stock': return 'status-limited';
            case 'Out of Stock': return 'status-out';
            case 'Not Available': return 'status-not-available';
            default: return 'status-available';
        }
    }

    let currentPage = 1;
    let totalPages = 1;

    async function loadPlantsFromAPI(page = 1) {
        try {
            const response = await fetch(`${API_BASE}/plants?page=${page}${viewingArchived ? '&archived=1' : ''}`, {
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
                plants = data.plants.data;
                // Keep minimal meta in memory for numbering
                window.currentPageMeta = { current_page: data.plants.current_page, per_page: data.plants.per_page, total: data.plants.total };
                currentPage = data.plants.current_page;
                totalPages = Math.ceil(data.plants.total / data.plants.per_page);
                renderPlantsTable();
                renderPagination();
            } else {
                showNotification('Failed to load plants', 'error');
            }
        } catch (error) {
            console.error('Error loading plants:', error);
            showNotification(`Error loading plants: ${error.message}`, 'error');
        }
    }

    async function archivePlant(id) {
        try {
            const resp = await fetch(`${API_BASE}/plants/${id}/archive`, { method: 'POST', headers: { 'Accept': 'application/json' } });
            const data = await resp.json();
            if (resp.ok && data.success !== false) {
                showNotification('Plant archived', 'success');
                loadPlantsFromAPI(currentPage);
            } else {
                showNotification(data.message || 'Failed to archive plant', 'error');
            }
        } catch (e) {
            showNotification('Error archiving plant', 'error');
        }
    }

    async function restorePlant(id) {
        try {
            const resp = await fetch(`${API_BASE}/plants/${id}/restore`, { method: 'POST', headers: { 'Accept': 'application/json' } });
            const data = await resp.json();
            if (resp.ok && data.success !== false) {
                showNotification('Plant restored', 'success');
                loadPlantsFromAPI(currentPage);
            } else {
                showNotification(data.message || 'Failed to restore plant', 'error');
            }
        } catch (e) {
            showNotification('Error restoring plant', 'error');
        }
    }

    function toggleArchivedView() {
        viewingArchived = !viewingArchived;
        const lbl = document.getElementById('archivedToggleLabel');
        if (lbl) lbl.textContent = viewingArchived ? 'View Inventory' : 'View Archived';
        changePage(1);
    }

    function renderPagination() {
        const paginationContainer = document.getElementById('pagination');
        if (!paginationContainer) return;

        let html = '<div class="flex items-center justify-center space-x-2 mt-4">';
        
        // Previous button
        html += `
            <button onclick="changePage(${currentPage - 1})" 
                    class="px-3 py-1 rounded-md ${currentPage === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-700 hover:bg-gray-50 border'}"
                    ${currentPage === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>
        `;

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            html += `
                <button onclick="changePage(${i})" 
                        class="px-3 py-1 rounded-md ${currentPage === i ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50 border'}">
                    ${i}
                </button>
            `;
        }

        // Next button
        html += `
            <button onclick="changePage(${currentPage + 1})" 
                    class="px-3 py-1 rounded-md ${currentPage === totalPages ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-white text-gray-700 hover:bg-gray-50 border'}"
                    ${currentPage === totalPages ? 'disabled' : ''}>
                <i class="fas fa-chevron-right"></i>
            </button>
        `;

        html += '</div>';
        paginationContainer.innerHTML = html;
    }

    async function changePage(page) {
        if (page < 1 || page > totalPages) return;
        await loadPlantsFromAPI(page);
    }

    // Modal functions removed - using dedicated add-plant page



    function viewPlant(id) {
        const plant = plants.find(p => p.id === id);
        if (!plant) return;

        const status = getPlantStatus(plant.stock, plant.status);
        const details = `
Plant Details:

Seed Type: ${plant.seed_type}
Batch Number: ${plant.batch_number || 'Not assigned'}
Price: ₱${parseFloat(plant.price).toLocaleString()}
Stock: ${plant.stock}
Status: ${status}
Varieties: ${plant.varieties || 'Not specified'}
Description: ${plant.description || 'No description available'}
Date Planted: ${plant.date_planted || 'Not set'}
        `;
        
        alert(details);
    }

    function deletePlant(id) {
        const plant = plants.find(p => p.id === id);
        if (!plant) return;

        currentPlantId = id;
        document.getElementById('deletePlantName').textContent = plant.seed_type;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    async function confirmDelete() {
        if (!currentPlantId) return;

        try {
            const response = await fetch(`${API_BASE}/plants/${currentPlantId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (data.success) {
                showNotification('Plant deleted successfully!', 'success');
                closeDeleteModal();
                loadPlantsFromAPI(); // Reload plants from database
            } else {
                showNotification(data.message || 'Failed to delete plant', 'error');
            }
        } catch (error) {
            console.error('Error deleting plant:', error);
            showNotification('Error deleting plant', 'error');
        }
    }

    async function handleFormSubmit(e) {
        e.preventDefault();

        const statusInputs = document.querySelectorAll('input[name="plantStatus"]');
        let selectedStatus = '';
        statusInputs.forEach(input => {
            if (input.checked) {
                selectedStatus = input.value;
            }
        });

        const formData = {
            seed_type: document.getElementById('seedType').value,
            category: document.getElementById('plantCategory').value,
            price: parseFloat(document.getElementById('plantPrice').value),
            stock: parseInt(document.getElementById('plantStock').value),
            status: selectedStatus,
            date_ready_to_sell: selectedStatus === 'Available' ? null : document.getElementById('plantDateReady').value,
            plant_type: document.getElementById('plantType').value,
            description: document.getElementById('plantDescription').value.trim()
        };

        // Validation
        if (!formData.seed_type || !formData.category || !formData.plant_type || !selectedStatus) {
            showNotification('Please fill in all required fields!', 'error');
            return;
        }

        if (selectedStatus !== 'Available' && !formData.date_ready_to_sell) {
            showNotification('Date Ready to Sell is required when status is not Available!', 'error');
            return;
        }

        try {
            let response;
            let message;

            if (currentPlantId) {
                // Update existing plant
                response = await fetch(`${API_BASE}/plants/${currentPlantId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                message = 'Plant updated successfully!';
            } else {
                // Create new plant
                response = await fetch(`${API_BASE}/plants`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                message = 'Plant added successfully!';
            }

            const data = await response.json();

            if (data.success) {
                showNotification(message, 'success');
                closeModal();
                loadPlantsFromAPI(); // Reload plants from database
            } else {
                showNotification(data.message || 'Operation failed', 'error');
            }
        } catch (error) {
            console.error('Error saving plant:', error);
            showNotification('Error saving plant', 'error');
        }
    }

    // No seedling functions needed since stocks and seedlings are the same

    function exportToCSV() {
        if (plants.length === 0) {
            showNotification('No data to export!', 'error');
            return;
        }

        const headers = ['Seed Type', 'Category', 'Price', 'Stock', 'Status', 'Date Planted', 'Plant Type'];
        const csvContent = [
            headers.join(','),
            ...plants.map(plant => [
                `"${plant.seed_type}"`,
                `"${plant.category}"`,
                plant.price,
                plant.stock,
                `"${getPlantStatus(plant.stock, plant.status)}"`,
                `"${plant.date_planted || ''}"`,
                `"${plant.plant_type}"`
            ].join(','))
        ].join('\n');

        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `plant_inventory_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
        
        showNotification('Export completed successfully!', 'success');
    }



    function getCategoryForSeedType(seedType) {
        // Automatically determine category based on seed type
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
        
        return categoryMap[seedType] || 'Fruit Trees'; // Default to Fruit Trees
    }



    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 ${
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

    function filterPlants() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
        const seedTypeFilter = document.getElementById('seedTypeFilter').value;
        const statusFilter = document.getElementById('statusFilter').value;
        
        const filtered = plants.filter(plant => {
            const matchesSearch = !searchTerm || 
                plant.seed_type.toLowerCase().includes(searchTerm) ||
                (plant.varieties && plant.varieties.toLowerCase().includes(searchTerm));
            
            const matchesSeedType = !seedTypeFilter || plant.seed_type === seedTypeFilter;
            
            let matchesStatus = true;
            if (statusFilter === 'Available') matchesStatus = getPlantStatus(plant.stock, plant.status, plant.display_stock) === 'Available';
            if (statusFilter === 'Limited Stock') matchesStatus = getPlantStatus(plant.stock, plant.status, plant.display_stock) === 'Limited Stock';
            if (statusFilter === 'Out of Stock') matchesStatus = getPlantStatus(plant.stock, plant.status, plant.display_stock) === 'Out of Stock';
            if (statusFilter === 'Not Available') matchesStatus = plant.status === 'Not Available';
            
            return matchesSearch && matchesSeedType && matchesStatus;
        });
        
        renderPlantsTable(filtered);
    }

    function viewPlantProgress(plantId) {
        // Navigate to plant progress page for the specific plant
        window.location.href = `/plant-progress/${plantId}`;
    }

    // Make functions globally available
    window.exportToCSV = exportToCSV; // kept if needed elsewhere
    window.changePage = changePage;
    window.viewSeedlings = viewSeedlings;
    window.archivePlant = archivePlant;
    window.restorePlant = restorePlant;
    window.toggleArchivedView = toggleArchivedView;
</script>
@endpush 
 