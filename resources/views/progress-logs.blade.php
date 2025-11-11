@extends('layouts.admin')

@section('title', 'Progress Logs')

@push('styles')
<style>
    .metric-card { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #15803d; border-radius: 12px; }
    .metric-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    .table-container { background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); overflow: hidden; }
    .table-header { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-bottom: 1px solid #e5e7eb; }
    
</style>
@endpush

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <!-- Back icon button -->
                <button onclick="window.history.back()" class="text-gray-600 hover:text-gray-800 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </button>
                <!-- Page Icon -->
                <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-white text-xl"></i>
                </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Progress Records Logs</h1>
                    <p class="text-sm text-gray-600 mt-1">Clean, modern log of all plant growth records</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="exportLogs()" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Combined Filters and Logs Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Search and Filters Section (tight to table like Nursery Management) -->
        <div class="bg-white px-6 py-2 border-b border-gray-200">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-3 lg:space-y-0 pt-4">
                <!-- Search Section -->
                <div class="flex-1 max-w-xl">
                    <div class="relative">
                        <input type="text" 
                            id="pl_search" 
                            placeholder="Search by plant, batch, or notes..." 
                            class="w-full md:w-4/5 pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 focus:outline-none">
                        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                <!-- Filter Section -->
                <div class="flex items-center space-x-4">
                    <select id="pl_filterBatch" class="border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 bg-white transition-all duration-200 min-w-[200px] focus:outline-none">
                        <option value="">All Plants & Batches</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="overflow-x-auto">
            <div id="pl_logsContainer" class="bg-white">
                <!-- Batch groups will be dynamically inserted here -->
            </div>
        </div>

        <!-- Empty State -->
        <div id="pl_empty" class="hidden p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-clipboard-list text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No records found</h3>
            <p class="text-gray-500 max-w-md mx-auto">Start tracking growth from the Plant Progress page.</p>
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
@endsection

@push('scripts')
<script>
    let allLogs = [];
    let originalLogs = []; // Store original unfiltered data
    let currentPage = 1;
    const itemsPerPage = 7;

    function formatInches(value) {
        const num = Number(value);
        if (!Number.isFinite(num)) {
            return '0.00';
        }
        // Logs now store and display height in inches directly.
        return num.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', async function() {
        await loadLogs();
    });

    async function loadLogs() {
        try {
            // Use optimized endpoint that gets all progress records with plant data in one call
            const response = await fetch('/api/plant-progress/all-with-plants');
            const data = await response.json();
            
            if (data.success && data.logs) {
                // Data is already in the correct format from the API
                const rows = data.logs;
                console.log('Loaded progress logs:', rows);
                console.log('Number of logs loaded:', rows.length);
                
                // Store all logs for pagination
                allLogs = rows.sort((a,b) => new Date(b.p.record_date || b.p.created_at) - new Date(a.p.record_date || a.p.created_at));
                originalLogs = [...allLogs]; // Keep a copy of the original data
                currentPage = 1;

                // Stats (only update if elements exist)
                const month = new Date().getMonth();
                // Note: Stats elements don't exist in this page, so we skip updating them

                console.log('About to render current page with', allLogs.length, 'total logs');
                renderCurrentPage();
            } else {
                throw new Error('Failed to load progress logs');
            }
        } catch (error) {
            console.error('Error loading progress logs:', error);
            showNotification('Failed to load progress logs', 'error');
        }

        // Setup filters after data is loaded
        setupFilters();
    }

    function setupFilters() {
        const filter = document.getElementById('pl_filterBatch');
        const batches = Array.from(new Set(originalLogs.map(r => `${r.plant.seed_type || 'Plant'} - ${r.plant.batch_number || 'N/A'}`)))
            .sort((a, b) => a.localeCompare(b)); // Sort alphabetically
        batches.forEach(b => {
            const opt = document.createElement('option');
            opt.value = b; opt.textContent = b; filter.appendChild(opt);
        });

        // Check if there's a batch filter from batch progress tracking page
        const storedBatchFilter = localStorage.getItem('progressLogsBatchFilter');
        if (storedBatchFilter) {
            // Set the filter dropdown to the stored value
            filter.value = storedBatchFilter;
            // Clear the stored filter so it doesn't persist on future visits
            localStorage.removeItem('progressLogsBatchFilter');
            // Apply the filter
            applyFilters();
        }

        document.getElementById('pl_search').addEventListener('input', () => applyFilters());
        filter.addEventListener('change', () => applyFilters());
    }

    function applyFilters() {
        const q = (document.getElementById('pl_search').value || '').toLowerCase();
        const batch = document.getElementById('pl_filterBatch').value;
        
        // Always filter from the original data, not the previously filtered data
        const filtered = originalLogs.filter(({ plant, p }) => {
            const text = `${plant.seed_type||''} ${plant.batch_number||''}`.toLowerCase();
            const okQ = !q || text.includes(q);
            const label = `${plant.seed_type || 'Plant'} - ${plant.batch_number || 'N/A'}`;
            const okB = !batch || batch === label;
            return okQ && okB;
        });
        
        allLogs = filtered;
        currentPage = 1;
        renderCurrentPage();
    }

    function renderCurrentPage() {
        console.log('Rendering current page:', currentPage, 'Total logs:', allLogs.length);
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const currentPageLogs = allLogs.slice(startIndex, endIndex);
        console.log('Current page logs:', currentPageLogs);
        
        renderRows(currentPageLogs);
        updatePaginationControls();
    }

    function renderRows(rows) {
        console.log('Rendering rows:', rows);
        const container = document.getElementById('pl_logsContainer');
        const empty = document.getElementById('pl_empty');
        const paginationControls = document.getElementById('paginationControls');
        container.innerHTML = '';
        
        if (!rows.length) { 
            console.log('No rows to display, showing empty state');
            empty.classList.remove('hidden'); 
            paginationControls.classList.add('hidden');
            return; 
        } else { 
            console.log('Displaying', rows.length, 'rows');
            empty.classList.add('hidden'); 
            paginationControls.classList.remove('hidden');
        }
        
        // Create single table with header at the top
        const tableContainer = document.createElement('div');
        tableContainer.innerHTML = `
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Record Date</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Plant Information</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Growth Metrics</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Care Activities</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200"></tbody>
            </table>
        `;
        
        const tbody = tableContainer.querySelector('tbody');
        
        // Group rows by batch and render with batch headers
        const groups = rows.reduce((acc, { plant, p }) => {
            const key = `${plant.seed_type || 'Plant'} - ${plant.batch_number || 'N/A'}`;
            if (!acc[key]) acc[key] = [];
            acc[key].push({ plant, p });
            return acc;
        }, {});

        Object.entries(groups).forEach(([label, list]) => {
            // Batch header row
            const headerTr = document.createElement('tr');
            headerTr.innerHTML = `
                <td colspan="5" class="bg-emerald-50 border-y border-emerald-100">
                    <div class="px-6 py-1.5 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-emerald-800 font-semibold">
                            <i class="fas fa-box-open"></i>
                            <span>${label}</span>
                        </div>
                        <span class="text-xs text-emerald-700">${list.length} record${list.length>1?'s':''}</span>
                    </div>
                </td>`;
            tbody.appendChild(headerTr);

            // Sort each batch by date desc
            list.sort((a,b) => new Date(b.p.record_date || b.p.created_at) - new Date(a.p.record_date || a.p.created_at));

            // Records for this batch
            list.forEach(({ plant, p }) => {
                const heightInches = formatInches(p.height || 0);
                const tr = document.createElement('tr');
                tr.className = 'table-row hover:bg-gray-50';
                tr.innerHTML = `
                    <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-900">${p.record_date ? new Date(p.record_date).toLocaleDateString() : '-'}</td>
                    <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-700">
                        <div class="flex items-center justify-center">
                            <div class="h-12 w-12 rounded-full overflow-hidden bg-gray-100 mr-3 flex items-center justify-center">
                                ${plant.image ? 
                                    (() => { 
                                        const path = String(plant.image||''); 
                                        const src = path.startsWith('images/') ? `/${path}` : `/storage/${path}`; 
                                        return `<img src="${src}" alt="${plant.seed_type}" class="h-full w-full object-cover" onerror="this.outerHTML='<div class=\\'h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center\\'><i class=\\'fas fa-seedling text-emerald-600\\'></i></div>'">`; 
                                    })() : 
                                    `<div class="h-12 w-12 rounded-full bg-emerald-100 flex items-center justify-center"><i class="fas fa-seedling text-emerald-600"></i></div>`
                                }
                            </div>
                            <div class="flex flex-col">
                                <div class="font-medium text-gray-900">${plant.seed_type}</div>
                                <div class="text-xs text-gray-500">Batch: ${plant.batch_number || 'N/A'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-700">
                        <div class="flex items-center justify-center space-x-6">
                            <div><span class="font-semibold text-emerald-600">${heightInches}</span> inches <span class="text-xs text-gray-500 ml-1">Height</span></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-700">Fertilizer: ${p.fertilizer_type || 'Not set'}</td>
                `;
                tbody.appendChild(tr);
            });
        });
        
        container.appendChild(tableContainer);
        console.log('Rendered single table with all records');
    }

    // Export function
    function exportLogs() {
        const container = document.getElementById('pl_logsContainer');
        const rows = Array.from(container.querySelectorAll('tbody tr'));
        
        if (rows.length === 0) {
            alert('No data to export');
            return;
        }

        // Create CSV content
        let csvContent = 'Record Date,Plant Type,Batch,Height (in),Fertilizer\n';
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 4) {
                const date = cells[0].textContent.trim();
                const plantInfo = cells[1].textContent.trim().split('\n');
                const plantType = plantInfo[0];
                const batch = plantInfo[1] ? plantInfo[1].replace('Batch: ', '') : '';
                const growthMetrics = cells[2].textContent.trim();
                const height = growthMetrics.match(/(\d+(?:\.\d+)?)/)?.[1] || '0';
                const careActivities = cells[3].textContent.trim();
                const fertilizer = careActivities.replace('Fertilizer: ','').trim();
                
                csvContent += `"${date}","${plantType}","${batch}","${height}","${fertilizer}"\n`;
            }
        });

        // Download CSV
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `progress-logs-${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // --- Update Pagination Controls ---
    function updatePaginationControls() {
        const totalItems = allLogs.length;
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
        const totalPages = Math.ceil(allLogs.length / itemsPerPage);
        if (page >= 1 && page <= totalPages) {
            currentPage = page;
            renderCurrentPage();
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
    window.changePage = changePage;
</script>
@endpush


