@extends('layouts.admin')

@section('title', 'Farm Management Dashboard')

@section('content')
<div class="space-y-4">
    <!-- Welcome Banner -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 stats-animation">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to Efres Seedlings Farm Management</h1>
                <p class="text-gray-600 text-lg">Professional nursery operations and plant management system</p>
                <div class="mt-4 flex items-center space-x-6">
                    <div class="flex items-center">
                        <i class="fas fa-seedling text-green-600 mr-2"></i>
                        <span class="text-gray-700">Efres Farm Nursery</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar text-green-600 mr-2"></i>
                        <span class="text-gray-700" id="currentDate"></span>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-green-50 p-6 rounded-xl border border-green-100">
                    <i class="fas fa-chart-line text-4xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Performance Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Plants -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-seedling text-green-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Plants</p>
                    <p class="text-2xl font-bold text-gray-900" id="totalPlants">0</p>
                    <p class="text-xs text-green-600" id="plantsGrowth">+0% this month</p>
                </div>
            </div>
        </div>

        <!-- Active Customers -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Customers</p>
                    <p class="text-2xl font-bold text-gray-900" id="totalCustomers">0</p>
                    <p class="text-xs text-blue-600" id="customersGrowth">+0% this month</p>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Monthly Revenue</p>
                    <p class="text-2xl font-bold text-gray-900" id="monthlyRevenue">₱0.00</p>
                    <p class="text-xs text-purple-600" id="revenueGrowth">+0% vs last month</p>
                </div>
            </div>
        </div>

        <!-- Pending Reservations -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 card-hover">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Reservations</p>
                    <p class="text-2xl font-bold text-gray-900" id="pendingReservations">0</p>
                    <p class="text-xs text-orange-600" id="reservationsChange">+0 today</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Trend Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Sales Trend</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">Last 6 months</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>

        <!-- Payment Status Summary -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Payment Status Summary</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">Payment overview</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="paymentStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Module Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Plant Operations Summary -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-seedling text-green-600"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-gray-900">Plant Operations</h3>
                        <p class="text-sm text-gray-500">Inventory & Management</p>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Plant Inventory</span>
                    <span class="text-sm font-semibold text-gray-900" id="availablePlants">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Growing Batches</span>
                    <span class="text-sm font-semibold text-gray-900" id="growingBatches">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Plant Types</span>
                    <span class="text-sm font-semibold text-gray-900" id="plantTypes">0</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="/plant-inventory" class="text-green-600 hover:text-green-700 text-sm font-medium">
                    View Inventory <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Customer Management Summary -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-gray-900">Customer Management</h3>
                        <p class="text-sm text-gray-500">Orders & Reservations</p>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Total Customers</span>
                    <span class="text-sm font-semibold text-gray-900" id="totalCustomersDetail">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Active Reservations</span>
                    <span class="text-sm font-semibold text-gray-900" id="activeReservations">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Completed Orders</span>
                    <span class="text-sm font-semibold text-gray-900" id="completedOrders">0</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="/customers" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                    Manage Customers <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- AI & Analytics Summary -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-brain text-purple-600"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-gray-900">AI & Analytics</h3>
                        <p class="text-sm text-gray-500">Predictions & Insights</p>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Recent Predictions</span>
                    <span class="text-sm font-semibold text-gray-900" id="recentPredictions">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Maturity Predictions</span>
                    <span class="text-sm font-semibold text-gray-900" id="readyToHarvest">0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Growth Status</span>
                    <span class="text-sm font-semibold text-green-600" id="growthTrend">Active</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="/plant-maturity-prediction" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                    View Predictions <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activities -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Recent Activities</h3>
                <a href="/progress-logs" class="text-green-600 hover:text-green-700 text-sm font-medium">View All</a>
            </div>
            <div class="space-y-4 max-h-48 overflow-y-auto recent-activities-scroll" id="recentActivities">
                <!-- Will be populated by JavaScript -->
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <a href="/plant-inventory" class="flex items-center justify-center p-4 bg-green-50 hover:bg-green-100 rounded-lg border border-green-200 transition-colors duration-200">
                    <div class="text-center">
                        <i class="fas fa-seedling text-green-600 text-xl mb-2"></i>
                        <p class="text-sm font-medium text-green-700">Plant Inventory</p>
                    </div>
                </a>
                <a href="/nursery-management" class="flex items-center justify-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition-colors duration-200">
                    <div class="text-center">
                        <i class="fas fa-chart-line text-blue-600 text-xl mb-2"></i>
                        <p class="text-sm font-medium text-blue-700">Track Progress</p>
                    </div>
                </a>
                <a href="/plant-maturity-prediction" class="flex items-center justify-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200 transition-colors duration-200">
                    <div class="text-center">
                        <i class="fas fa-brain text-purple-600 text-xl mb-2"></i>
                        <p class="text-sm font-medium text-purple-700">AI Prediction</p>
                    </div>
                </a>
                <a href="/payment-management" class="flex items-center justify-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg border border-orange-200 transition-colors duration-200">
                    <div class="text-center">
                        <i class="fas fa-credit-card text-orange-600 text-xl mb-2"></i>
                        <p class="text-sm font-medium text-orange-700">Payments</p>
                    </div>
                </a>
            </div>
            </div>
        </div>
</div>

<script>
let salesTrendChart = null;
let paymentStatusChart = null;

document.addEventListener('DOMContentLoaded', function() {
    // Register Chart.js datalabels plugin
    Chart.register(ChartDataLabels);
    initializeDashboard();
});

function initializeDashboard() {
    updateCurrentDate();
    loadDashboardData();
    setupCharts();
    checkSystemStatus();
}

function updateCurrentDate() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', options);
}

async function loadDashboardData() {
    try {
        console.log('Loading dashboard data...');
        
        // Use optimized single API call for all dashboard data
        const response = await fetch('/api/dashboard/data', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        console.log('Dashboard API response status:', response.status);
        
        if (response.ok) {
            const data = await response.json();
            console.log('Dashboard API data:', data);
            
            if (data.success) {
                updateDashboardMetrics(data.data.metrics);
                updateCharts(data.data.charts);
                updateRecentActivities(data.data.activities);
            } else {
                throw new Error(data.message || 'Failed to load dashboard data');
            }
        } else {
            const errorText = await response.text();
            console.error('Dashboard API error:', errorText);
            throw new Error('Failed to fetch dashboard data: ' + response.status);
        }
    } catch (error) {
        console.error('Error loading dashboard data:', error);
        showNotification('Failed to load dashboard data: ' + error.message, 'error');
        // Set fallback values
        setFallbackMetrics();
    }
}

// New optimized functions to update dashboard
function updateDashboardMetrics(metrics) {
    // Update plant metrics
    document.getElementById('totalPlants').textContent = metrics.totalPlants || 0;
    document.getElementById('plantsGrowth').textContent = `+${metrics.plantTypes || 0} types`;
    
    // Update individual plant metrics
    document.getElementById('availablePlants').textContent = metrics.availablePlants || 0;
    document.getElementById('growingBatches').textContent = metrics.growingBatches || 0;
    document.getElementById('plantTypes').textContent = metrics.plantTypes || 0;
    
    // Update customer metrics
    document.getElementById('totalCustomers').textContent = metrics.totalCustomers || 0;
    document.getElementById('totalCustomersDetail').textContent = metrics.totalCustomers || 0;
    document.getElementById('customersGrowth').textContent = `+${metrics.newCustomersThisMonth || 0} this month`;
    
    // Update sales metrics
    document.getElementById('monthlyRevenue').textContent = `₱${(metrics.monthlyRevenue || 0).toLocaleString()}`;
    document.getElementById('revenueGrowth').textContent = `${metrics.revenueGrowth >= 0 ? '+' : ''}${metrics.revenueGrowth || 0}% vs last month`;
    document.getElementById('completedOrders').textContent = metrics.activeReservations || 0;
    
    // Update reservation metrics
    document.getElementById('pendingReservations').textContent = metrics.pendingReservations || 0;
    document.getElementById('activeReservations').textContent = metrics.activeReservations || 0;
    document.getElementById('reservationsChange').textContent = `+${metrics.todayReservations || 0} today`;
    
    // Update AI & Analytics metrics
    document.getElementById('recentPredictions').textContent = metrics.recentPredictions || 0;
    document.getElementById('readyToHarvest').textContent = metrics.readyToHarvest || 0;
}

function updateCharts(charts) {
    // Update sales trend chart
    if (salesTrendChart && charts.salesTrend) {
        salesTrendChart.data.labels = charts.salesTrend.labels;
        salesTrendChart.data.datasets[0].data = charts.salesTrend.values;
        salesTrendChart.update();
    }
    
    // Update payment status chart
    if (paymentStatusChart && charts.paymentStatus) {
        const labels = charts.paymentStatus.map(item => item.status);
        const data = charts.paymentStatus.map(item => item.count);
        
        if (labels.length > 0 && data.some(d => d > 0)) {
            // Define colors based on payment status
            const getStatusColor = (status) => {
                switch (status.toLowerCase()) {
                    case 'pending':
                        return 'rgba(251, 191, 36, 0.8)'; // Yellow for pending
                    case 'verified':
                    case 'confirmed':
                        return 'rgba(34, 197, 94, 0.8)'; // Green for confirmed/verified
                    case 'claimed':
                        return 'rgba(59, 130, 246, 0.8)'; // Blue for claimed
                    case 'rejected':
                    case 'failed':
                        return 'rgba(239, 68, 68, 0.8)'; // Red for rejected/failed
                    default:
                        return 'rgba(156, 163, 175, 0.8)'; // Gray for no data/unknown
                }
            };
            
            const backgroundColor = labels.map(getStatusColor);
            
            paymentStatusChart.data.labels = labels;
            paymentStatusChart.data.datasets[0].data = data;
            paymentStatusChart.data.datasets[0].backgroundColor = backgroundColor;
            paymentStatusChart.update();
        }
    }
}

function updateRecentActivities(activities) {
    const container = document.getElementById('recentActivities');
    
    if (activities && activities.length > 0) {
        container.innerHTML = activities.map(activity => `
            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                <div class="w-8 h-8 bg-${activity.type === 'payment' ? 'green' : 'blue'}-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-${activity.type === 'payment' ? 'credit-card' : 'seedling'} text-${activity.type === 'payment' ? 'green' : 'blue'}-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">${activity.message}</p>
                    <p class="text-xs text-gray-500">${activity.date}</p>
                </div>
                ${activity.amount ? `<span class="text-sm font-semibold text-green-600">₱${activity.amount.toLocaleString()}</span>` : ''}
            </div>
        `).join('');
    } else {
        container.innerHTML = '<p class="text-gray-500 text-sm">No recent activities</p>';
    }
}

function setFallbackMetrics() {
    // Set fallback values when API fails
    document.getElementById('totalPlants').textContent = '0';
    document.getElementById('totalCustomers').textContent = '0';
    document.getElementById('monthlyRevenue').textContent = '₱0.00';
    document.getElementById('pendingReservations').textContent = '0';
    
    // Try to load data from existing working endpoints as fallback
    loadFallbackData();
}

async function loadFallbackData() {
    try {
        console.log('Loading fallback data from existing endpoints...');
        
        // Load plants data
        const plantsResponse = await fetch('/api/plants/all');
        if (plantsResponse.ok) {
            const plantsData = await plantsResponse.json();
            if (plantsData.success && plantsData.plants) {
                const plants = plantsData.plants;
                const totalPlants = plants.length;
                const availablePlants = plants.filter(p => p.status === 'available').length;
                const plantTypes = [...new Set(plants.map(p => p.seed_type))].length;
                const growingBatches = [...new Set(plants.map(p => p.batch_number))].length;
                
                // Update Plant Operations card
                document.getElementById('totalPlants').textContent = totalPlants;
                document.getElementById('plantsGrowth').textContent = `+${plantTypes} types`;
                
                // Update individual plant metrics
                const availablePlantsEl = document.getElementById('availablePlants');
                const growingBatchesEl = document.getElementById('growingBatches');
                const plantTypesEl = document.getElementById('plantTypes');
                
                if (availablePlantsEl) availablePlantsEl.textContent = availablePlants;
                if (growingBatchesEl) growingBatchesEl.textContent = growingBatches;
                if (plantTypesEl) plantTypesEl.textContent = plantTypes;
            }
        }
        
        // Load customers data
        const customersResponse = await fetch('/api/customers/statistics');
        if (customersResponse.ok) {
            const customersData = await customersResponse.json();
            if (customersData.success && customersData.statistics) {
                const stats = customersData.statistics;
                document.getElementById('totalCustomers').textContent = stats.totalCustomers || 0;
                document.getElementById('totalCustomersDetail').textContent = stats.totalCustomers || 0;
                document.getElementById('customersGrowth').textContent = `+${stats.newCustomers || 0} this month`;
            }
        }
        
        // Load payments data
        const paymentsResponse = await fetch('/api/payments');
        if (paymentsResponse.ok) {
            const paymentsData = await paymentsResponse.json();
            if (paymentsData.success && paymentsData.data) {
                const payments = paymentsData.data;
                const verifiedPayments = payments.filter(p => p.status === 'verified');
                const pendingPayments = payments.filter(p => p.status === 'pending');
                
                const monthlyRevenue = verifiedPayments
                    .filter(p => new Date(p.created_at) >= new Date(new Date().getFullYear(), new Date().getMonth(), 1))
                    .reduce((sum, p) => sum + parseFloat(p.total_amount || 0), 0);
                
                document.getElementById('monthlyRevenue').textContent = `₱${monthlyRevenue.toLocaleString()}`;
                document.getElementById('pendingReservations').textContent = pendingPayments.length;
                document.getElementById('activeReservations').textContent = verifiedPayments.length;
            }
        }
        
        // Load AI & Analytics data
        const predictionsResponse = await fetch('/api/predictions');
        if (predictionsResponse.ok) {
            const predictionsData = await predictionsResponse.json();
            if (predictionsData.success && predictionsData.predictions) {
                const predictions = predictionsData.predictions;
                const recentPredictions = predictions.length;
                const readyToHarvest = predictions.filter(p => p.ready_to_sell).length;
                
                // Update AI & Analytics card
                const recentPredictionsEl = document.getElementById('recentPredictions');
                const readyToHarvestEl = document.getElementById('readyToHarvest');
                
                if (recentPredictionsEl) recentPredictionsEl.textContent = recentPredictions;
                if (readyToHarvestEl) readyToHarvestEl.textContent = readyToHarvest;
            }
        }
        
        console.log('Fallback data loaded successfully');
    } catch (error) {
        console.error('Error loading fallback data:', error);
    }
}

async function loadPlantMetrics() {
    try {
        const response = await fetch('/api/plants/all');
        if (response.ok) {
            const plants = await response.json();
            
            const totalPlants = plants.length;
            const availablePlants = plants.filter(p => p.status === 'available').length;
            const plantTypes = [...new Set(plants.map(p => p.seed_type))].length;
            
            // Get batch info from plant progress
            const progressResponse = await fetch('/api/plant-progress/batches/summary');
            let growingBatches = 0;
            if (progressResponse.ok) {
                const batchData = await progressResponse.json();
                growingBatches = batchData.length || 0;
            }
            
            document.getElementById('totalPlants').textContent = totalPlants;
            document.getElementById('availablePlants').textContent = availablePlants;
            document.getElementById('plantTypes').textContent = plantTypes;
            document.getElementById('growingBatches').textContent = growingBatches;
            
            // Calculate growth percentage based on recent additions
            const recentGrowth = totalPlants > 0 ? Math.round((availablePlants / totalPlants) * 100) : 0;
            document.getElementById('plantsGrowth').textContent = `${recentGrowth}% available`;
        }
    } catch (error) {
        console.error('Error loading plant metrics:', error);
    }
}

async function loadCustomerMetrics() {
    try {
        const response = await fetch('/api/customers/statistics');
        if (response.ok) {
            const stats = await response.json();
            
            document.getElementById('totalCustomers').textContent = stats.totalCustomers || 0;
            document.getElementById('totalCustomersDetail').textContent = stats.totalCustomers || 0;
            document.getElementById('customersGrowth').textContent = `+${stats.growthRate || 0}% this month`;
        } else {
            // Fallback with default values
            document.getElementById('totalCustomers').textContent = '0';
            document.getElementById('totalCustomersDetail').textContent = '0';
            document.getElementById('customersGrowth').textContent = '+0% this month';
        }
    } catch (error) {
        console.error('Error loading customer metrics:', error);
        // Set default values
        document.getElementById('totalCustomers').textContent = '0';
        document.getElementById('totalCustomersDetail').textContent = '0';
        document.getElementById('customersGrowth').textContent = '+0% this month';
    }
}

async function loadSalesMetrics() {
    try {
        const endDate = new Date().toISOString().split('T')[0];
        const startDate = new Date(Date.now() - (30 * 24 * 60 * 60 * 1000)).toISOString().split('T')[0];
        
        const response = await fetch(`/api/sales/report?start_date=${startDate}&end_date=${endDate}`);
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                const monthlyRevenue = data.metrics?.totalRevenue || 0;
                const revenueGrowth = data.metrics?.revenueGrowth || 0;
                
                document.getElementById('monthlyRevenue').textContent = '₱' + monthlyRevenue.toLocaleString('en-US', { minimumFractionDigits: 2 });
                document.getElementById('revenueGrowth').textContent = `${revenueGrowth >= 0 ? '+' : ''}${revenueGrowth.toFixed(1)}% vs last month`;
                
                // Update completed orders
                document.getElementById('completedOrders').textContent = data.metrics?.totalOrders || 0;
            }
        } else {
            // Set default values
            document.getElementById('monthlyRevenue').textContent = '₱0.00';
            document.getElementById('revenueGrowth').textContent = '+0% vs last month';
            document.getElementById('completedOrders').textContent = '0';
        }
    } catch (error) {
        console.error('Error loading sales metrics:', error);
        document.getElementById('monthlyRevenue').textContent = '₱0.00';
        document.getElementById('revenueGrowth').textContent = '+0% vs last month';
        document.getElementById('completedOrders').textContent = '0';
    }
}

async function loadReservationMetrics() {
    try {
        const response = await fetch('/api/reservations/statistics');
        if (response.ok) {
            const stats = await response.json();
            
            const pendingReservations = stats.pendingReservations || 0;
            const activeReservations = stats.activeReservations || 0;
            const todayChange = stats.todayChange || 0;
            
            document.getElementById('pendingReservations').textContent = pendingReservations;
            document.getElementById('activeReservations').textContent = activeReservations;
            document.getElementById('reservationsChange').textContent = `+${todayChange} today`;
        } else {
            // Set default values
            document.getElementById('pendingReservations').textContent = '0';
            document.getElementById('activeReservations').textContent = '0';
            document.getElementById('reservationsChange').textContent = '+0 today';
        }
    } catch (error) {
        console.error('Error loading reservation metrics:', error);
        document.getElementById('pendingReservations').textContent = '0';
        document.getElementById('activeReservations').textContent = '0';
        document.getElementById('reservationsChange').textContent = '+0 today';
    }
}

async function loadRecentActivities() {
    try {
        const response = await fetch('/api/book-record/records?limit=5');
        if (response.ok) {
            const data = await response.json();
            const activities = data.data || [];
            
            const container = document.getElementById('recentActivities');
            
            if (activities.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-sm">No recent activities</p>';
                return;
            }
            
            container.innerHTML = activities.map(activity => `
                <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">${activity.plant?.seed_type || 'Plant'} - Batch ${activity.batch_number}</p>
                        <p class="text-xs text-gray-500">${new Date(activity.created_at).toLocaleDateString()}</p>
                    </div>
                    <div class="text-xs text-gray-400">
                        ${activity.height_cm ? activity.height_cm + 'cm' : 'Progress'}
    </div>
</div>
            `).join('');
        } else {
            document.getElementById('recentActivities').innerHTML = '<p class="text-gray-500 text-sm">No recent activities</p>';
        }
    } catch (error) {
        console.error('Error loading recent activities:', error);
        document.getElementById('recentActivities').innerHTML = '<p class="text-gray-500 text-sm">Unable to load activities</p>';
    }
}

function setupCharts() {
    // Initialize charts with empty data first
    initializeSalesTrendChart();
    initializePaymentStatusChart();
}

function initializeSalesTrendChart() {
    const ctx = document.getElementById('salesTrendChart').getContext('2d');
    
    salesTrendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Revenue',
                data: [0, 0, 0, 0, 0, 0],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                datalabels: {
                    display: true,
                    color: '#10b981',
                    font: {
                        weight: 'bold',
                        size: 10
                    },
                    formatter: (value) => {
                        return value > 0 ? '₱' + value.toLocaleString() : '';
                    },
                    anchor: 'end',
                    align: 'top',
                    offset: 4
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

function initializePaymentStatusChart() {
    const ctx = document.getElementById('paymentStatusChart').getContext('2d');
    
    paymentStatusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['No payments'],
            datasets: [{
                label: 'Payment Status',
                data: [100],
                backgroundColor: [
                    'rgba(156, 163, 175, 0.8)' // Gray for no data
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                datalabels: {
                    display: true,
                    color: 'white',
                    font: {
                        weight: 'bold',
                        size: 12
                    },
                    formatter: (value, context) => {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                        return percentage + '%';
                    }
                }
            }
        }
    });
}

async function checkSystemStatus() {
    try {
        // Check ML service status
        const response = await fetch('/api/settings/test-ml-connection', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });
        
        const mlStatusElement = document.getElementById('mlStatus');
        const mlStatusTextElement = document.getElementById('mlStatusText');
        
        if (response.ok) {
            const data = await response.json();
            if (data.success) {
                mlStatusElement.className = 'w-3 h-3 bg-green-500 rounded-full mr-3';
                mlStatusTextElement.textContent = 'Online';
                mlStatusTextElement.className = 'text-xs text-green-600';
            } else {
                mlStatusElement.className = 'w-3 h-3 bg-red-500 rounded-full mr-3';
                mlStatusTextElement.textContent = 'Offline';
                mlStatusTextElement.className = 'text-xs text-red-600';
            }
        } else {
            mlStatusElement.className = 'w-3 h-3 bg-red-500 rounded-full mr-3';
            mlStatusTextElement.textContent = 'Offline';
            mlStatusTextElement.className = 'text-xs text-red-600';
        }
        
        // Load AI metrics
        await loadAIMetrics();
    } catch (error) {
        console.error('Error checking system status:', error);
        const mlStatusElement = document.getElementById('mlStatus');
        const mlStatusTextElement = document.getElementById('mlStatusText');
        mlStatusElement.className = 'w-3 h-3 bg-yellow-500 rounded-full mr-3';
        mlStatusTextElement.textContent = 'Unknown';
        mlStatusTextElement.className = 'text-xs text-yellow-600';
    }
}

async function loadAIMetrics() {
    try {
        const response = await fetch('/api/predictions');
        if (response.ok) {
            const predictions = await response.json();
            
            const recentPredictions = predictions.slice(0, 10).length;
            const readyToHarvest = predictions.filter(p => p.ready_to_sell).length;
            
            document.getElementById('recentPredictions').textContent = recentPredictions;
            document.getElementById('readyToHarvest').textContent = readyToHarvest;
            
            // Simple growth trend analysis
            const growthTrend = readyToHarvest > 0 ? 'Positive' : 'Growing';
            document.getElementById('growthTrend').textContent = growthTrend;
        }
    } catch (error) {
        console.error('Error loading AI metrics:', error);
        document.getElementById('recentPredictions').textContent = '0';
        document.getElementById('readyToHarvest').textContent = '0';
        document.getElementById('growthTrend').textContent = 'Unknown';
    }
}

function showNotification(message, type) {
    // Simple notification - you can enhance this with a proper notification library
    console.log(`${type.toUpperCase()}: ${message}`);
}
</script>

<style>
.card-hover {
    transition: all 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Custom scrollbar for Recent Activities */
.recent-activities-scroll::-webkit-scrollbar {
    width: 6px;
}

.recent-activities-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.recent-activities-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.recent-activities-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
@endsection
