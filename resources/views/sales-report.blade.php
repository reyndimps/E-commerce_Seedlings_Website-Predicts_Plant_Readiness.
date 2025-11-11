@extends('layouts.admin')

@section('title', 'Sales Report')

@section('content')
<div class="space-y-4">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl px-8 py-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-bar text-white text-xl"></i>
                </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Sales Report</h1>
                <p class="text-sm text-gray-600 mt-1">View and manage sales and revenue</p>
            </div>
            </div>
            <div class="flex items-end space-x-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">From Date</label>
                    <input type="date" id="fromDate" class="form-input border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-44">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">To Date</label>
                    <input type="date" id="toDate" class="form-input border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-44">
                </div>
                <button id="generateReport" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg transition-colors h-10 self-end">
                <i class="fas fa-download"></i>
                <span>Generate Report</span>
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
                    <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                    <p id="metricTotalRevenue" class="text-3xl font-bold text-gray-900 mt-2">₱0</p>
                    <p id="metricRevenueDelta" class="text-sm text-emerald-600 mt-1">&nbsp;</p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-emerald-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                    <p id="metricTotalOrders" class="text-3xl font-bold text-gray-900 mt-2">0</p>
                    <p id="metricOrdersDelta" class="text-sm text-emerald-600 mt-1">&nbsp;</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Avg Items per Order -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Avg Items per Order</p>
                    <p id="metricAvgItems" class="text-3xl font-bold text-gray-900 mt-2">0</p>
                    <p id="metricAvgItemsDelta" class="text-sm text-emerald-600 mt-1">&nbsp;</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-basket text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Top Selling Plant -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Top Selling Plant</p>
                    <p id="metricTopProduct" class="text-lg font-bold text-gray-900 mt-2">—</p>
                    <p id="metricTopUnits" class="text-sm text-gray-600 mt-1">0 units sold</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-seedling text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-semibold text-gray-900">Revenue Trend</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Monthly</span>
                </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <canvas id="revenueChart" height="350"></canvas>
            </div>
        </div>

        <!-- Sales by Plant (line chart) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-semibold text-gray-900">Sales by Plant</h3>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <canvas id="plantCategoryChart" height="350"></canvas>
            </div>
        </div>
    </div>

    <!-- Sales Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Recent Sales</h3>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <label class="text-sm text-gray-600">Show:</label>
                        <select id="rowsPerPage" class="form-input border border-gray-300 rounded-lg px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 w-20 text-sm">
                            <option value="7">7</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                        </select>
                    </div>
                    <button id="exportTable" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-download"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody id="salesTableBody" class="bg-white divide-y divide-gray-200">
                    <!-- Dynamic -->
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">Showing <span id="showFrom" class="font-medium">0</span> to <span id="showTo" class="font-medium">0</span> of <span id="showTotal" class="font-medium">0</span> results</div>
                <div class="flex items-center space-x-2">
                    <button id="prevPage" class="px-3 py-1 text-sm text-gray-500 hover:text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Previous</button>
                    <div id="pageNumbers" class="flex items-center space-x-1"></div>
                    <button id="nextPage" class="px-3 py-1 text-sm text-gray-500 hover:text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-input {
    @apply border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500;
}
</style>

@push('scripts')
<script>
let allPayments = [];
let filteredPayments = [];
let currentPage = 1;
let rowsPerPage = 10;
let revenueChartInstance = null;
let plantCategoryChartInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    // Defaults: this year's range
    const now = new Date();
    const startOfYear = new Date(now.getFullYear(), 0, 1);
    document.getElementById('fromDate').value = startOfYear.toISOString().split('T')[0];
    document.getElementById('toDate').value = now.toISOString().split('T')[0];

    loadPayments();

    document.getElementById('generateReport').addEventListener('click', applyFilters);
    document.getElementById('rowsPerPage').addEventListener('change', (e) => { rowsPerPage = parseInt(e.target.value, 10); currentPage = 1; renderTable(); });
    document.getElementById('exportTable').addEventListener('click', exportTableCSV);
    document.getElementById('prevPage').addEventListener('click', () => changePage(currentPage - 1));
    document.getElementById('nextPage').addEventListener('click', () => changePage(currentPage + 1));
});

// Helper: build an inclusive array of YYYY-MM between two dates
function buildMonthRange(fromDate, toDate) {
    const start = new Date(fromDate.getFullYear(), fromDate.getMonth(), 1);
    const end = new Date(toDate.getFullYear(), toDate.getMonth(), 1);
    const months = [];
    const cursor = new Date(start);
    while (cursor <= end) {
        const key = `${cursor.getFullYear()}-${String(cursor.getMonth()+1).padStart(2,'0')}`;
        months.push(key);
        cursor.setMonth(cursor.getMonth() + 1);
    }
    if (months.length === 0) {
        months.push(`${start.getFullYear()}-${String(start.getMonth()+1).padStart(2,'0')}`);
    }
    return months;
}

// Helper: build last 3 months + current + next 3 months based on a center date
function buildMonthWindow(centerDate, prev = 3, next = 3) {
    const center = new Date(centerDate.getFullYear(), centerDate.getMonth(), 1);
    const start = new Date(center.getFullYear(), center.getMonth() - prev, 1);
    const end = new Date(center.getFullYear(), center.getMonth() + next, 1);
    const months = [];
    const cursor = new Date(start);
    while (cursor <= end) {
        months.push(`${cursor.getFullYear()}-${String(cursor.getMonth()+1).padStart(2,'0')}`);
        cursor.setMonth(cursor.getMonth() + 1);
    }
    return months;
}

async function loadPayments(force = false) {
    try {
        const resp = await fetch('/api/payments', { headers: { 'Accept': 'application/json' } });
        const data = await resp.json();
        if (!data.success) throw new Error(data.message || 'Failed to load payments');
        // Align with controller: returns { success: true, data: [...] }
        const payload = Array.isArray(data.data) ? data.data : (data.payments || []);
        allPayments = payload.map(p => ({...p}));
        applyFilters();
    } catch (e) {
        console.error('Load payments failed:', e);
        allPayments = []; filteredPayments = []; renderTable(); updateMetrics();
    }
}

function applyFilters() {
    const from = new Date(document.getElementById('fromDate').value);
    const to = new Date(document.getElementById('toDate').value);
    // include entire day for 'to'
    to.setHours(23,59,59,999);

    filteredPayments = allPayments.filter(p => {
        const statusOk = (p.status || '').toLowerCase() === 'verified';
        const created = new Date(p.created_at);
        return statusOk && created >= from && created <= to;
    }).sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
    
    console.log('Filtered payments:', filteredPayments.length);
    console.log('All payments:', allPayments.length);
    console.log('Payment statuses:', allPayments.map(p => p.status));

    currentPage = 1;
    renderTable();
    updateMetrics();
    drawRevenueChart();
    drawPlantCategoryChart();
}

function updateMetrics() {
    const totalRevenueNum = filteredPayments.reduce((sum, p) => sum + (parseFloat(p.total_amount || 0) || 0), 0);
    const orders = filteredPayments.length;
    const aov = orders > 0 ? totalRevenueNum / orders : 0;
    // Average items per order
    const totalItems = filteredPayments.reduce((sum, p) => {
        return sum + (p.reserved_plants || []).reduce((s,i)=> s + (parseInt(i.quantity||0,10)||0), 0);
    }, 0);
    const avgItems = orders > 0 ? totalItems / orders : 0;

    document.getElementById('metricTotalRevenue').textContent = `₱${totalRevenueNum.toLocaleString(undefined, { maximumFractionDigits: 2 })}`;
    document.getElementById('metricTotalOrders').textContent = orders.toString();
    // update Avg Items per Order
    document.getElementById('metricAvgItems').textContent = avgItems.toFixed(2);

    // Top selling product (by seed_type total quantity)
    const productQty = {};
    filteredPayments.forEach(p => {
        const items = p.reserved_plants || [];
        items.forEach(i => {
            const name = i.seed_type || 'Unknown';
            const qty = parseInt(i.quantity || 0, 10) || 0;
            productQty[name] = (productQty[name] || 0) + qty;
        });
    });
    let topName = '—', topQty = 0;
    Object.entries(productQty).forEach(([name, qty]) => {
        if (qty > topQty) { topQty = qty; topName = name; }
    });
    document.getElementById('metricTopProduct').textContent = topName;
    document.getElementById('metricTopUnits').textContent = `${topQty} units sold`;

    // Simple deltas (compared to previous period of same length)
    const from = new Date(document.getElementById('fromDate').value);
    const to = new Date(document.getElementById('toDate').value);
    to.setHours(23,59,59,999);
    const rangeMs = to - from + 1;
    const prevFrom = new Date(from.getTime() - rangeMs);
    const prevTo = new Date(to.getTime() - rangeMs);
    const prevPayments = allPayments.filter(p => {
        const created = new Date(p.created_at);
        return (p.status || '').toLowerCase() === 'verified' && created >= prevFrom && created <= prevTo;
    });
    const prevRevenue = prevPayments.reduce((s,p)=> s + (parseFloat(p.total_amount||0)||0), 0);
    const prevOrders = prevPayments.length;
    const prevAov = prevOrders>0 ? prevRevenue/prevOrders : 0;

    setDelta('metricRevenueDelta', totalRevenueNum, prevRevenue);
    setDelta('metricOrdersDelta', orders, prevOrders);
    setDelta('metricAvgItemsDelta', avgItems, (function(){
        const prevTotalItems = prevPayments.reduce((sum, p) => sum + (p.reserved_plants||[]).reduce((s,i)=> s + (parseInt(i.quantity||0,10)||0), 0), 0);
        const prevOrdersCount = prevPayments.length;
        return prevOrdersCount>0 ? prevTotalItems/prevOrdersCount : 0;
    })());
    // Update chart when metrics recalc
    drawRevenueChart();
    drawPlantCategoryChart();
}

function setDelta(elId, curr, prev, isCurrency=false) {
    const el = document.getElementById(elId);
    if (!el) return;
    if (!prev) { el.textContent = ''; return; }
    const diffPct = prev === 0 ? 100 : ((curr - prev) / prev) * 100;
    const up = diffPct >= 0;
    const valueStr = `${up?'+':''}${diffPct.toFixed(1)}% from last period`;
    el.className = `text-sm mt-1 ${up ? 'text-emerald-600' : 'text-red-600'}`;
    el.innerHTML = `<i class="fas ${up ? 'fa-arrow-up' : 'fa-arrow-down'} mr-1"></i>${valueStr}`;
}

function renderTable() {
    const tbody = document.getElementById('salesTableBody');
    tbody.innerHTML = '';
    const total = filteredPayments.length;
    const totalPages = Math.max(1, Math.ceil(total / rowsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;
    const startIndex = (currentPage - 1) * rowsPerPage;
    const items = filteredPayments.slice(startIndex, startIndex + rowsPerPage);

    items.forEach((p, idx) => {
        const created = new Date(p.created_at);
        const products = (p.reserved_plants || []).map(i => i.seed_type).filter(Boolean).join(', ') || '—';
        const totalQty = (p.reserved_plants || []).reduce((s,i)=> s + (parseInt(i.quantity||0,10)||0), 0);
        const statusClass = p.status === 'verified' ? 'bg-green-100 text-green-800' : p.status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800';

        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50';
        tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#${(p.id||'').toString().padStart(6,'0')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${(p.user?.name || 'N/A')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${products}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${totalQty}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱${parseFloat(p.total_amount||0).toLocaleString()}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${created.toLocaleDateString()}</td>
            <td class="px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusClass}">${(p.status||'').charAt(0).toUpperCase() + (p.status||'').slice(1)}</span></td>
        `;
        tbody.appendChild(tr);
    });

    // Pagination info
    const from = total === 0 ? 0 : startIndex + 1;
    const to = Math.min(startIndex + items.length, total);
    document.getElementById('showFrom').textContent = from;
    document.getElementById('showTo').textContent = to;
    document.getElementById('showTotal').textContent = total;

    // Buttons
    document.getElementById('prevPage').disabled = currentPage === 1;
    document.getElementById('nextPage').disabled = currentPage >= Math.ceil(total / rowsPerPage);

    // Page numbers
    const pagesContainer = document.getElementById('pageNumbers');
    pagesContainer.innerHTML = '';
    for (let i = 1; i <= Math.ceil(total / rowsPerPage); i++) {
        const btn = document.createElement('button');
        btn.className = `px-3 py-1 text-sm rounded-md ${i === currentPage ? 'bg-emerald-600 text-white' : 'text-gray-500 hover:text-gray-700 border border-gray-300 hover:bg-gray-50'}`;
        btn.textContent = i;
        btn.addEventListener('click', () => changePage(i));
        pagesContainer.appendChild(btn);
    }
}

function changePage(page) {
    const totalPages = Math.max(1, Math.ceil(filteredPayments.length / rowsPerPage));
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderTable();
}

// --- Revenue Chart ---
function drawRevenueChart() {
    try {
        const ctx = document.getElementById('revenueChart');
        if (!ctx) return;

        // Build complete month range from filters
        const to = new Date(document.getElementById('toDate').value);
        const labels = buildMonthWindow(to, 3, 3);

        // Aggregate revenue by month across full range (zeros for missing months)
        const monthTotals = Object.fromEntries(labels.map(k => [k, 0]));
        filteredPayments.forEach(p => {
            const d = new Date(p.created_at);
            const key = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`;
            if (key in monthTotals) {
                monthTotals[key] += (parseFloat(p.total_amount || 0) || 0);
            }
        });
        const values = labels.map(k => monthTotals[k] || 0);

        if (revenueChartInstance) {
            revenueChartInstance.data.labels = labels;
            revenueChartInstance.data.datasets[0].data = values;
            revenueChartInstance.update();
            return;
        }

        revenueChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Revenue',
                    data: values,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.25,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#10b981',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { 
                        callbacks: { 
                            label: (ctx) => `₱${Number(ctx.parsed.y).toLocaleString()}` 
                        },
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: 'white',
                        bodyColor: 'white'
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { 
                            callback: (v) => `₱${Number(v).toLocaleString()}` 
                        }, 
                        grid: { color: '#eef2f7' } 
                    },
                    x: { 
                        grid: { display: false },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 4,
                        hoverRadius: 6
                    }
                }
            }
        });
    } catch (e) {
        console.error('Chart draw failed', e);
    }
}

// --- Plant Category Line Chart ---
function drawPlantCategoryChart() {
    const ctx = document.getElementById('plantCategoryChart');
    if (!ctx) return;

    // Month range based on selected filters
        const to = new Date(document.getElementById('toDate').value);
        const labels = buildMonthWindow(to, 3, 3);

    // Collect plant names present in filtered data
    const plantSet = new Set();
    filteredPayments.forEach(p => (p.reserved_plants||[]).forEach(i => { if (i.seed_type) plantSet.add(i.seed_type); }));
    const plants = Array.from(plantSet).sort();
    if (plants.length === 0) plants.push('No Sales');

    // revenue per plant per month
    const datasetMap = new Map();
    plants.forEach(name => datasetMap.set(name, Array(labels.length).fill(0)));
    filteredPayments.forEach(p => {
        const d = new Date(p.created_at);
        const monthKey = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`;
        const monthIdx = labels.indexOf(monthKey);
        if (monthIdx === -1) return;
        const items = p.reserved_plants || [];
        const totalQty = items.reduce((s,i)=> s + (parseInt(i.quantity||0,10)||0), 0) || 1;
        items.forEach(i => {
            const name = i.seed_type || 'Unknown';
            const amount = parseFloat(p.total_amount||0) || 0;
            const share = amount * ((parseInt(i.quantity||0,10)||0) / totalQty);
            if (!datasetMap.has(name)) datasetMap.set(name, Array(labels.length).fill(0));
            datasetMap.get(name)[monthIdx] += share;
        });
    });

    const palette = ['#10b981','#3b82f6','#a855f7','#f59e0b','#ef4444','#14b8a6','#8b5cf6'];
    const datasets = Array.from(datasetMap.entries()).map(([name, data], idx) => ({
        label: name,
        data,
        borderColor: palette[idx % palette.length],
        backgroundColor: 'transparent',
        borderWidth: 2,
        tension: 0.25,
        pointRadius: 2
    }));

    if (plantCategoryChartInstance) {
        plantCategoryChartInstance.data.labels = labels;
        plantCategoryChartInstance.data.datasets = datasets;
        plantCategoryChartInstance.update();
        return;
    }

    // Determine chart type based on data
    const isSingleDataPoint = labels.length === 1;
    const chartType = isSingleDataPoint ? 'bar' : 'line';
    
    // Update datasets for single data point
    if (isSingleDataPoint) {
        datasets.forEach(dataset => {
            dataset.backgroundColor = dataset.borderColor;
            dataset.borderWidth = 0;
            dataset.pointRadius = 0;
        });
    } else {
        datasets.forEach(dataset => {
            dataset.backgroundColor = 'transparent';
            dataset.borderWidth = 2;
            dataset.pointRadius = 4;
            dataset.pointHoverRadius = 6;
        });
    }

    plantCategoryChartInstance = new Chart(ctx, {
        type: 'line',
        data: { labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }, 
                tooltip: { 
                    callbacks: { 
                        label: (c) => `${c.dataset.label}: ₱${Number(c.parsed.y).toLocaleString()}` 
                    },
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: 'white',
                    bodyColor: 'white'
                } 
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { 
                        callback: (v)=> `₱${Number(v).toLocaleString()}` 
                    }, 
                    grid: { color: '#eef2f7' } 
                },
                x: { 
                    grid: { display: false },
                    ticks: {
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            },
            elements: {
                point: {
                    radius: 4,
                    hoverRadius: 6
                }
            }
        }
    });
}

function exportTableCSV() {
    if (!filteredPayments.length) return;
    const headers = ['Order ID','Customer','Products','Qty','Amount','Date','Status'];
    const rows = filteredPayments.map(p => {
        const products = (p.reserved_plants || []).map(i => i.seed_type).filter(Boolean).join('; ');
        const qty = (p.reserved_plants || []).reduce((s,i)=> s + (parseInt(i.quantity||0,10)||0), 0);
        return [
            `#${(p.id||'').toString().padStart(6,'0')}`,
            (p.user?.name || 'N/A'),
            products,
            qty,
            parseFloat(p.total_amount||0),
            new Date(p.created_at).toISOString().split('T')[0],
            (p.status||'')
        ].join(',');
    });
    downloadCSV([headers.join(','), ...rows].join('\n'), `sales_table_${new Date().toISOString().slice(0,10)}.csv`);
}

function downloadCSV(content, filename) {
    const blob = new Blob([content], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = filename; a.click();
    window.URL.revokeObjectURL(url);
}
</script>
@endpush
@endsection
