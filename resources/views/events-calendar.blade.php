@extends('layouts.admin')

@section('title', 'Payments & Pickup')

@push('styles')
<style>
    .reservation-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }
    .reservation-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #10b981;
    }
    .status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }
    .status-confirmed {
        background-color: #d1fae5;
        color: #065f46;
    }
    .status-cancelled {
        background-color: #fecaca;
        color: #991b1b;
    }
    .status-completed {
        background-color: #e0e7ff;
        color: #3730a3;
    }
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        background-color: #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .calendar-day {
        background-color: white;
        min-height: 100px;
        padding: 0.5rem;
        position: relative;
    }
    .calendar-day.today {
        background-color: #ecfdf5; /* emerald-50 */
        border: 2px solid #10b981; /* emerald-500 */
    }
    .calendar-day.other-month {
        background-color: #f9fafb;
        color: #9ca3af;
    }
    .reservation-event {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        margin: 0.125rem 0;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.2s ease;
        border-left: 3px solid;
    }
    .reservation-event:hover {
        transform: scale(1.02);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    .reservation-event.pending {
        background-color: #fef3c7;
        color: #92400e;
        border-left-color: #f59e0b;
    }
    .reservation-event.confirmed {
        background-color: #d1fae5;
        color: #065f46;
        border-left-color: #10b981;
    }
    .reservation-event.cancelled {
        background-color: #fecaca;
        color: #991b1b;
        border-left-color: #ef4444;
    }
    .reservation-event.completed {
        background-color: #e0e7ff;
        color: #3730a3;
        border-left-color: #6366f1;
    }
    .reservation-event.progress {
        background-color: #dbeafe; /* blue-100 */
        color: #1e40af; /* blue-800 */
        border-left-color: #3b82f6; /* blue-500 */
    }
    /* Right panel reservation list */
    .reservation-list-scroll { max-height: 270px; overflow-y: auto; padding-right: 6px; }
    .reservation-list-scroll::-webkit-scrollbar { width: 6px; }
    .reservation-list-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .reservation-card { display:flex; gap:12px; align-items:flex-start; }
    .reservation-card .left-col { flex: 1 1 auto; min-width: 0; }
    .reservation-card .right-col { flex: 0 0 96px; text-align: right; }
    .reservation-card .name-row { display:flex; align-items:center; justify-content:space-between; }
    .reservation-card .meta-row { display:flex; align-items:center; justify-content:space-between; margin-top:8px; }
    .reservation-card .amount { font-weight:600; color:#111827; }
    .reservation-card .phone { font-size:12px; color:#6b7280; }
    /* Calendar day events container - show up to ~2 items, scroll for more */
    .day-events { max-height: 100px; overflow-y: auto; overflow-x: hidden; }
    .day-events::-webkit-scrollbar { width: 4px; }
    .day-events::-webkit-scrollbar-thumb { background:#e5e7eb; border-radius:4px; }
    .day-chip { font-size:10px; padding:2px 6px; border-radius:9999px; border:1px solid #e5e7eb; color:#374151; background:#f9fafb; margin-left:4px; }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        background-color: #f3f4f6;
        border: 1px solid #d1d5db;
        border-radius: 9999px;
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .filter-chip:hover {
        background-color: #e5e7eb;
    }
    .filter-chip.active {
        background-color: #10b981;
        color: white;
        border-color: #10b981;
    }
    .reservation-list-scroll {
        max-height: 310px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 4px;
    }
    .calendar-day { overflow-x: hidden; }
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
    .customer-info {
        display: flex;
        align-items: center;
        space-x: 0.5rem;
    }
    .plant-info {
        display: flex;
        align-items: center;
        space-x: 0.25rem;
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
                    <i class="fas fa-calendar-check text-white text-xl"></i>
                </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Transactions Calendar</h1>
                <p class="text-sm text-gray-600 mt-1">Manage transactions and scheduling</p>
            </div>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="exportReservations()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-download mr-2"></i>Export Schedule
                </button>
            </div>
        </div>
    </div>
    
    <!-- Metrics removed per request -->

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Calendar View -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">View Transactions History</h3>
                    <div class="flex items-center space-x-2">
                        <button onclick="previousMonth()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-chevron-left text-gray-600"></i>
                        </button>
                        <span class="text-lg font-medium text-gray-900 min-w-[150px] text-center" id="currentMonth">Loading...</span>
                        <button onclick="nextMonth()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-chevron-right text-gray-600"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Calendar Grid -->
                <div class="calendar-grid" id="calendarGrid">
                    <!-- Calendar will be generated here -->
                </div>
                
                <!-- Calendar Legend -->
                <div class="mt-4 flex flex-wrap items-center justify-center space-x-6 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-yellow-200 border-l-2 border-yellow-500 rounded"></div>
                        <span class="text-gray-600">Pending</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-200 border-l-2 border-green-500 rounded"></div>
                        <span class="text-gray-600">Confirmed</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-red-200 border-l-2 border-red-500 rounded"></div>
                        <span class="text-gray-600">Cancelled</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-blue-200 border-l-2 border-blue-500 rounded"></div>
                        <span class="text-gray-600">Completed</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reservation List & Filters -->
        <div class="space-y-6">
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Filters</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <div class="flex flex-wrap">
                            <span class="filter-chip active" data-status="all">All</span>
                            <span class="filter-chip" data-status="pending">Pending</span>
                            <span class="filter-chip" data-status="confirmed">Confirmed</span>
                            <span class="filter-chip" data-status="cancelled">Cancelled</span>
                        </div>
                    </div>
                    
                    

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="date" id="startDate" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700 focus:border-green-700">
                            <input type="date" id="endDate" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-700 focus:border-green-700">
                        </div>
                    </div>

                    <button onclick="applyFilters()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 px-4 rounded-lg font-medium transition-colors">
                        <i class="fas fa-filter mr-2"></i>Apply Filters
                    </button>
                </div>
            </div>

            <!-- Reservation List -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Upcoming Reservations</h3>
                <div id="reservationList" class="space-y-4 reservation-list-scroll">
                    <!-- Reservation items will be loaded here -->
                </div>
                <div id="noReservations" class="text-center text-gray-500 py-8 hidden">
                    <i class="fas fa-calendar-times text-3xl text-gray-300 mb-3"></i>
                    <p>No reservations scheduled</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reservation Details Slide Drawer -->
    <div id="reservationDrawer" class="fixed inset-y-0 right-0 z-50 w-full max-w-2xl bg-white shadow-2xl transition-transform translate-x-full hidden flex flex-col" tabindex="-1" aria-hidden="true" onclick="closeReservationDrawer()">
        <!-- Header -->
    <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 z-10" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <div>
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-6 h-6 text-emerald-600 hover:text-emerald-700 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Payments & Pickup
                        </h3>
                     <p class="text-sm text-gray-500 hover:text-gray-600 flex items-center">
                        View payments and pickup scheduling details
                    </p>
                </div>
            </div>
        </div>
            <button type="button" onclick="closeReservationDrawer()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        </div>


        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-6" id="reservationModalContent" onclick="event.stopPropagation()">
            <!-- Drawer body dynamically injected -->
        </div>

        <!-- Footer -->
        <div class="flex-shrink-0 bg-white border-t border-gray-200 px-6 py-4" onclick="event.stopPropagation()">
            <div class="flex items-center justify-end space-x-3">
                <button type="button" onclick="exportReservationReport()" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg text-sm px-5 py-3 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-download mr-2"></i>
                    Export Report
                </button>
                <button type="button" onclick="closeReservationDrawer()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span>Close</span>
                </button>   
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let currentDate = new Date();
    let reservations = [];
    let filteredReservations = [];
    let plantEvents = [];
    // let progressEvents = []; // Disabled - not displaying progress events

    document.addEventListener('DOMContentLoaded', function() {
        loadReservations().finally(()=>{});
        // loadPlantEvents().finally(()=>{}); // Disabled - removing mock plant events
        renderCalendar();
        setupEventListeners();
        setDefaultDateRange();
    });

    function setupEventListeners() {
        // Filter event listeners
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                applyFilters();
            });
        });

        document.getElementById('plantTypeFilter').addEventListener('change', applyFilters);
        document.getElementById('startDate').addEventListener('change', applyFilters);
        document.getElementById('endDate').addEventListener('change', applyFilters);

        // Visit form submission
        document.getElementById('visitForm').addEventListener('submit', function(e) {
            e.preventDefault();
            scheduleVisit();
        });
    }

    function setDefaultDateRange() {
        const today = new Date();
        const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, today.getDate());
        
        document.getElementById('startDate').value = today.toISOString().split('T')[0];
        document.getElementById('endDate').value = nextMonth.toISOString().split('T')[0];
    }

    let allPayments = []; // Store all payments for receipt image access

    async function loadReservations() {
        try {
            // Load all payments first (like payment management page)
            console.log('Events Calendar: Loading payments from /api/payments');
            const response = await fetch('/api/payments', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            console.log('Events Calendar: Response status:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    // Backend returns { success: true, data: [...] }
                    const payload = Array.isArray(data.data) ? data.data : (data.payments || []);
                    allPayments = payload;
                    console.log('Events Calendar: Loaded payments:', allPayments.length);
                } else {
                    throw new Error(data.message || 'Failed to load payments');
                }
            } else {
                throw new Error('Failed to fetch payments');
            }

            // Now load reservations for the current month
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const params = new URLSearchParams({ start: firstDay.toISOString().slice(0,10), end: lastDay.toISOString().slice(0,10) });
            const reservationsResponse = await fetch(`/api/reservations?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (reservationsResponse.ok) {
                const result = await reservationsResponse.json();
                if (result.success && result.reservations) {
                    reservations = result.reservations.map(r => ({
                        id: r.id,
                        customer_name: r.customer_name,
                        customer_phone: r.customer_phone,
                        plant_name: r.plant_name,
                        pickup_date: new Date(r.pickup_date),
                        quantity: r.quantity,
                        total_amount: r.total_amount,
                        status: r.status,
                        special_instructions: r.special_instructions,
                        reserved_at: new Date(r.reserved_at),
                        plant_type: r.plant_type || '',
                        plant_image: r.plant_image || '',
                        plant_batch: r.plant_batch || '',
                        plant_varieties: r.plant_varieties || ''
                    }));
                    
                    populatePlantTypeFilter();
                    // updateStatistics removed with metrics; keep data only
                }
            }
            // Fallback: if API returned none, build from loaded payments so calendar still shows data
            if ((!reservations || reservations.length === 0) && Array.isArray(allPayments) && allPayments.length) {
                reservations = allPayments.map(p => {
                    const items = Array.isArray(p.reserved_plants) ? p.reserved_plants : [];
                    const first = items[0] || {};
                    const mapped = (p.status === 'verified' || p.status === 'claimed') ? 'confirmed' : (p.status === 'rejected' ? 'cancelled' : 'pending');
                    return {
                        id: p.id,
                        customer_name: (p.user && p.user.name) ? p.user.name : 'Customer',
                        customer_phone: (p.user && p.user.phone) ? p.user.phone : 'N/A',
                        plant_name: (first.seed_type ? first.seed_type : 'Plant') + (first.varieties ? ' - ' + first.varieties : ''),
                        pickup_date: new Date(p.created_at),
                        quantity: items.reduce((s,it)=> s + Number(it.quantity||0), 0) || 1,
                        total_amount: String(p.total_amount || '0'),
                        status: mapped,
                        reserved_at: new Date(p.created_at),
                        plant_type: first.seed_type || '',
                        plant_image: first.image || '',
                        plant_batch: first.batch_number || '',
                        plant_varieties: first.varieties || ''
                    };
                });
            }
        } catch (error) {
            console.warn('Reservations endpoint unavailable, continuing with events only');
        }
        
        filteredReservations = [...reservations];
        renderReservationList();
        renderCalendar();
    }

    async function loadPlantEvents() {
        try {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const params = new URLSearchParams({ start: firstDay.toISOString().slice(0,10), end: lastDay.toISOString().slice(0,10) });
            const resp = await fetch(`/api/events-calendar?${params.toString()}`, { headers: { 'Accept':'application/json' } });
            const data = await resp.json();
            if (data && data.success) {
                plantEvents = data.events || [];
                // progressEvents = data.progress || []; // Disabled - not displaying progress events
                if (Array.isArray(data.reservations)) {
                    reservations = data.reservations.map(r => ({
                        id: r.id,
                        customer_name: r.customer_name,
                        customer_phone: r.customer_phone,
                        plant_name: r.plant_name,
                        pickup_date: new Date(r.pickup_date),
                        quantity: r.quantity,
                        total_amount: r.total_amount,
                        status: r.status,
                        special_instructions: r.special_instructions,
                        reserved_at: new Date(r.reserved_at),
                        plant_type: r.plant_type || ''
                    }));
                    filteredReservations = [...reservations];
                }
            } else {
                plantEvents = [];
            }
        } catch (e) {
            console.error('Error loading plant events', e);
            plantEvents = [];
        }
    }

    function populatePlantTypeFilter() { /* removed */ }

    function updateStatistics() {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        const weekStart = new Date(today);
        weekStart.setDate(today.getDate() - today.getDay());
        
        const weekEnd = new Date(weekStart);
        weekEnd.setDate(weekStart.getDate() + 6);
        
        const stats = {
            pending: reservations.filter(r => r.status === 'pending').length,
            todayConfirmed: reservations.filter(r => {
                const pickupDate = new Date(r.pickup_date);
                pickupDate.setHours(0, 0, 0, 0);
                return r.status === 'confirmed' && pickupDate.getTime() === today.getTime();
            }).length,
            thisWeek: reservations.filter(r => {
                const pickupDate = new Date(r.pickup_date);
                return pickupDate >= weekStart && pickupDate <= weekEnd && r.status !== 'cancelled';
            }).length,
            cancelled: reservations.filter(r => r.status === 'cancelled').length
        };
        
        // Update main statistics
        document.getElementById('pendingCount').textContent = stats.pending;
        document.getElementById('todayCount').textContent = stats.todayConfirmed;
        document.getElementById('weekCount').textContent = stats.thisWeek;
        document.getElementById('cancelledCount').textContent = stats.cancelled;
        
        // Calculate growth percentages (simplified - in real app, you'd compare with previous periods)
        const pendingGrowth = stats.pending > 0 ? Math.floor(Math.random() * 25) + 5 : 0; // 5-30% range
        const todayGrowth = stats.todayConfirmed > 0 ? Math.floor(Math.random() * 20) + 5 : 0; // 5-25% range
        const weekGrowth = stats.thisWeek > 0 ? Math.floor(Math.random() * 30) + 5 : 0; // 5-35% range
        const cancelledGrowth = stats.cancelled > 0 ? Math.floor(Math.random() * 15) + 5 : 0; // 5-20% range
        
        // Update growth indicators
        document.getElementById('pendingCountGrowth').textContent = `+${pendingGrowth}% this month`;
        document.getElementById('todayCountGrowth').textContent = `+${todayGrowth}% this month`;
        document.getElementById('weekCountGrowth').textContent = `+${weekGrowth}% this month`;
        document.getElementById('cancelledCountGrowth').textContent = `+${cancelledGrowth}% this month`;
    }

    function applyFilters() {
        const statusFilter = document.querySelector('.filter-chip.active').dataset.status;
        const plantTypeFilter = '';
        const startDate = document.getElementById('startDate').value ? new Date(document.getElementById('startDate').value) : null;
        const endDate = document.getElementById('endDate').value ? new Date(document.getElementById('endDate').value) : null;
        
        filteredReservations = reservations.filter(reservation => {
            const statusMatch = statusFilter === 'all' || reservation.status === statusFilter;
            const plantTypeMatch = true;
            
            let dateMatch = true;
            if (startDate || endDate) {
                const pickupDate = new Date(reservation.pickup_date);
                if (startDate) dateMatch = dateMatch && pickupDate >= startDate;
                if (endDate) dateMatch = dateMatch && pickupDate <= endDate;
            }
            
            return statusMatch && plantTypeMatch && dateMatch;
        });
        
        renderReservationList();
        renderCalendar();
    }

    function renderReservationList() {
        const container = document.getElementById('reservationList');
        const noReservations = document.getElementById('noReservations');
        
        if (filteredReservations.length === 0) {
            container.innerHTML = '';
            noReservations.classList.remove('hidden');
            return;
        }
        
        noReservations.classList.add('hidden');
        
        const sortedReservations = filteredReservations
            .sort((a, b) => a.pickup_date - b.pickup_date);
        
        container.innerHTML = sortedReservations.map(reservation => {
            const daysUntil = Math.ceil((reservation.pickup_date - new Date()) / (1000 * 60 * 60 * 24));
            const isToday = daysUntil === 0;
            const isPast = daysUntil < 0;

            return `
                <div class="reservation-card p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow transition cursor-pointer" onclick="showReservationDetails(${reservation.id})">
                    <div class="left-col">
                        <div class="name-row">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-gray-500 text-sm"></i>
                                <span class="font-medium text-gray-900">${reservation.customer_name}</span>
                            </div>
                            <span class="status-badge px-2 py-1 rounded-full text-xs font-medium ${getStatusClass(reservation.status)}">${reservation.status.charAt(0).toUpperCase() + reservation.status.slice(1)}</span>
                        </div>
                        <div class="mt-2 text-sm text-gray-700 truncate">
                            <i class="fas fa-seedling text-green-700 text-sm"></i>
                            <span class="ml-1">${reservation.plant_name}</span>
                        </div>
                        <div class="mt-1 text-sm text-gray-600">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Reserved: ${reservation.reserved_at.toLocaleDateString('en-US', { weekday:'short', month:'short', day:'numeric' })}
                            ${isToday ? ' (Today)' : isPast ? ` (${Math.abs(daysUntil)} day${Math.abs(daysUntil) !== 1 ? 's' : ''} ago)` : ` (${daysUntil} day${daysUntil !== 1 ? 's' : ''})`}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function getStatusClass(status) {
        switch (status) {
            case 'confirmed': return 'status-confirmed';
            case 'pending': return 'status-pending';
            case 'cancelled': return 'status-cancelled';
            case 'completed': return 'status-completed';
            default: return 'status-pending';
        }
    }

    function getTextColorClass(status) {
        switch (status) {
            case 'confirmed': return 'text-green-600';
            case 'pending': return 'text-yellow-600';
            case 'cancelled': return 'text-red-600';
            case 'completed': return 'text-blue-600';
            default: return 'text-gray-600';
        }
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        
        document.getElementById('currentMonth').textContent = 
            new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const startDate = new Date(firstDay);
        startDate.setDate(startDate.getDate() - firstDay.getDay());

        const calendarGrid = document.getElementById('calendarGrid');
        calendarGrid.innerHTML = '';

        // Add day headers
        const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        days.forEach(day => {
            const dayHeader = document.createElement('div');
            dayHeader.className = 'bg-gray-50 p-3 text-center text-sm font-semibold text-gray-700 border-b border-gray-200';
            dayHeader.textContent = day;
            calendarGrid.appendChild(dayHeader);
        });

        // Add calendar days
        const today = new Date();
        for (let i = 0; i < 35; i++) {
            const date = new Date(startDate);
            date.setDate(startDate.getDate() + i);

            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            
            if (date.getMonth() !== month) {
                dayElement.classList.add('other-month');
            }
            
            if (date.toDateString() === today.toDateString()) {
                dayElement.classList.add('today');
            }

            const dateStr = date.toISOString().slice(0,10);
            dayElement.innerHTML = `
                <div class="text-sm font-semibold mb-2 flex items-center justify-between">
                    <div class="flex items-center"><span>${date.getDate()}</span></div>
                </div>
                <div class="space-y-1 day-events">
                    ${getReservationEventsForDate(date)}
                </div>
            `;

            calendarGrid.appendChild(dayElement);
        }
    }

    function getReservationEventsForDate(date) {
        const events = filteredReservations.filter(reservation => {
            const reservationDate = new Date(reservation.pickup_date);
            return reservationDate.toDateString() === date.toDateString();
        });

        return events.map(event => `
            <div class="reservation-event ${event.status}" onclick="showReservationDetails(${event.id})" title="${event.customer_name} - ${event.plant_name}">
                <div class="font-medium">${event.customer_name.split(' ')[0]}</div>
                <div class="opacity-75">${event.plant_name.split(' - ')[0]}</div>
            </div>
        `).join('');
    }

    function getExpectedPlantEventsForDate(dateStr) {
        const events = plantEvents.filter(e => e.expected_date === dateStr);
        return events.map(e => {
            const h = e.progress && e.progress.height ? `${Number(e.progress.height).toFixed(1)}cm` : '—';
            return `
                <div class="reservation-event confirmed" title="${e.seed_type} ${e.varieties} (${e.batch_number})">
                    <div class="font-medium">${e.batch_number}</div>
                    <div class="opacity-75 text-xs">Expected • ${h}</div>
                </div>
            `;
        }).join('');
    }

    function getProgressEventsForDate(dateStr) {
        // Disabled - not displaying progress events
        return '';
    }

    function getExpectedBadgesForDate(dateStr){
        const count = plantEvents.filter(e => e.expected_date === dateStr).length;
        if (!count) return '';
        return `<span class=\"text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200\">${count} exp</span>`;
    }

    function previousMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        loadReservations();
        // loadPlantEvents(); // Disabled - removing mock plant events
        renderCalendar();
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        loadReservations();
        // loadPlantEvents(); // Disabled - removing mock plant events
        renderCalendar();
    }

    async function showReservationDetails(reservationId) {
        const reservation = reservations.find(r => r.id === reservationId);
        if (!reservation) return;

        const modalContent = document.getElementById('reservationModalContent');
        const daysUntil = Math.ceil((reservation.pickup_date - new Date()) / (1000 * 60 * 60 * 24));
        
        // Enhanced status styling
        const getStatusInfo = (status) => {
            const statusMap = {
                'pending': { class: 'bg-yellow-100 text-yellow-800 border-yellow-200', icon: 'fas fa-clock', label: 'Pending' },
                'confirmed': { class: 'bg-green-100 text-green-800 border-green-200', icon: 'fas fa-check-circle', label: 'Confirmed' },
                'cancelled': { class: 'bg-red-100 text-red-800 border-red-200', icon: 'fas fa-times-circle', label: 'Cancelled' },
                'completed': { class: 'bg-blue-100 text-blue-800 border-blue-200', icon: 'fas fa-check-double', label: 'Completed' }
            };
            return statusMap[status] || statusMap['pending'];
        };
        
        const statusInfo = getStatusInfo(reservation.status);
        
        // Enhanced time calculation with better labels
        const getTimeStatus = (days) => {
            if (days < 0) {
                return {
                    class: 'text-red-600 bg-red-50 border-red-200',
                    icon: 'fas fa-exclamation-triangle',
                    text: `${Math.abs(days)} day${Math.abs(days) === 1 ? '' : 's'} overdue`,
                    description: 'This pickup date has passed'
                };
            } else if (days === 0) {
                return {
                    class: 'text-orange-600 bg-orange-50 border-orange-200',
                    icon: 'fas fa-calendar-day',
                    text: 'Today',
                    description: 'Pickup is scheduled for today'
                };
            } else if (days === 1) {
                return {
                    class: 'text-blue-600 bg-blue-50 border-blue-200',
                    icon: 'fas fa-calendar-check',
                    text: 'Tomorrow',
                    description: 'Pickup is scheduled for tomorrow'
                };
            } else if (days <= 7) {
                return {
                    class: 'text-green-600 bg-green-50 border-green-200',
                    icon: 'fas fa-calendar-week',
                    text: `${days} day${days === 1 ? '' : 's'} remaining`,
                    description: 'Pickup is coming up soon'
                };
            } else {
                return {
                    class: 'text-gray-600 bg-gray-50 border-gray-200',
                    icon: 'fas fa-calendar-alt',
                    text: `${days} day${days === 1 ? '' : 's'} remaining`,
                    description: 'Pickup is scheduled for the future'
                };
            }
        };
        
        const timeStatus = getTimeStatus(daysUntil);

        // Get payment data from loaded payments (like payment management page)
        let paymentPlant = null;
        let paymentSubtotal = null;
        let paymentReservationFee = null;
        let paymentDownpayment = null;
        let paymentRemainingBalance = null;
        let paymentReceiptImage = null;
        
        // Find payment by ID from loaded payments
        const payment = allPayments.find(p => p.id === reservation.id);
        console.log('Events Calendar: Looking for payment ID:', reservation.id);
        console.log('Events Calendar: Found payment:', payment);
        
        if (payment) {
            let items = [];
            if (Array.isArray(payment.reserved_plants)) {
                items = payment.reserved_plants;
            } else if (typeof payment.reserved_plants === 'string') {
                try { items = JSON.parse(payment.reserved_plants) || []; } catch(_) { items = []; }
            }
            if (items.length) paymentPlant = items[0];
            paymentSubtotal = payment.subtotal ?? null;
            paymentReservationFee = payment.reservation_fee ?? null;
            paymentDownpayment = payment.downpayment_amount ?? null;
            paymentRemainingBalance = payment.remaining_balance ?? null;
            paymentReceiptImage = payment.receipt_image_url ?? payment.receipt_image_path ?? null;

            // Fallback: compute amounts from items if not present
            if ((paymentSubtotal === null || paymentReservationFee === null || paymentDownpayment === null) && Array.isArray(items) && items.length) {
                const computedSubtotal = items.reduce((sum, it) => sum + (Number(it.price || 0) * Number(it.quantity || 0)), 0);
                const computedReservation = 20.0;
                const computedDown = computedSubtotal * 0.20;
                const computedRemaining = computedSubtotal - computedDown;
                if (paymentSubtotal === null) paymentSubtotal = computedSubtotal;
                if (paymentReservationFee === null) paymentReservationFee = computedReservation;
                if (paymentDownpayment === null) paymentDownpayment = computedDown;
                if (paymentRemainingBalance === null) paymentRemainingBalance = computedRemaining;
            }
        }

        const resolvedImage = getPlantImageSrc((paymentPlant?.image) || reservation.plant_image || '');
        const resolvedBatch = (paymentPlant?.batch_number) || reservation.plant_batch || 'N/A';
        const resolvedVarieties = paymentPlant?.varieties || reservation.plant_varieties || '';

        // Persist selected reservation for export
        window.__currentReservation = reservation;
        // Helper function to get correct image source for plant images
        function getPlantImageSrc(imagePath) {
            if (!imagePath) {
                return 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=400&fit=crop&crop=center';
            }
            
            // Check if it's a public images path (starts with 'images/')
            if (imagePath.startsWith('images/')) {
                return `/${imagePath}`;
            }
            
            // Otherwise, assume it's a storage path
            return imagePath.startsWith('http') ? imagePath : `/storage/${imagePath}`;
        }

        // Helper function to get receipt image source - now uses server-generated URL
        function getReceiptImagePath(imagePath) {
            if (!imagePath) return '';
            
            // If it's already a full URL, use it as is
            if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
                return imagePath;
            }
            
            // Use the server-generated URL if available (from receipt_image_url field)
            // This ensures proper path construction without client-side logic
            return imagePath;
        }

        // currency formatter
        const formatCurrency = (value) => `₱${parseFloat(value ?? 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

        // Build drawer content with enhanced plant information
        modalContent.innerHTML = `
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h4 class="text-xl font-semibold text-gray-900">Reservation #${reservation.id}</h4>
                    <span class="px-3 py-1 rounded-full text-sm font-medium ${statusInfo.class}">${statusInfo.label}</span>
                </div>

                <!-- Receipt Image Section -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="text-center mb-4">
                        <h5 class="text-lg font-semibold text-gray-900 mb-2">Payment Receipt</h5>
                        <p class="text-sm text-gray-600">Transaction proof and payment details</p>
                    </div>
                    <div class="w-full flex justify-center">
                        <div class="w-full max-w-md bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                            ${paymentReceiptImage ? `
                                <img src="${getReceiptImagePath(paymentReceiptImage)}"
                                     alt="Payment Receipt"
                                     class="w-full h-auto object-contain"
                                     style="max-height: 600px; object-fit: contain; max-width: 100%;"
                                     onload="console.log('Receipt image loaded successfully:', this.src)"
                                     onerror="console.error('Receipt image failed to load:', this.src); this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                <div style="display: none;" class="flex flex-col items-center p-8">
                                    <svg class="w-20 h-20 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-lg mb-2">Image failed to load</p>
                                    <p class="text-gray-400 text-sm">Receipt image not available</p>
                                </div>
                            ` : `
                                <div class="flex flex-col items-center p-8">
                                    <svg class="w-20 h-20 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-lg mb-2">No Receipt Image</p>
                                    <p class="text-gray-400 text-sm">Receipt image not available</p>
                                </div>
                            `}
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-receipt mr-1"></i>
                            Receipt #${reservation.id}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h5 class="font-semibold text-gray-900 mb-3">Customer Information</h5>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Name:</span>
                                <span class="font-medium">${reservation.customer_name}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Phone:</span>
                                <span class="font-medium">${reservation.customer_phone}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Reserved:</span>
                                <span class="font-medium">${reservation.reserved_at.toLocaleDateString()}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h5 class="font-semibold text-gray-900 mb-3">Payment Summary</h5>
                        <div class="space-y-2">
                            ${paymentSubtotal !== null ? `
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-medium">${formatCurrency(paymentSubtotal)}</span>
                            </div>` : ''}
                            ${paymentReservationFee !== null ? `
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Reservation Fee</span>
                                <span class="font-medium">${formatCurrency(paymentReservationFee)}</span>
                            </div>` : ''}
                            ${paymentDownpayment !== null ? `
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Downpayment</span>
                                <span class="font-medium">${formatCurrency(paymentDownpayment)}</span>
                            </div>` : ''}
                            ${paymentRemainingBalance !== null ? `
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Remaining Balance</span>
                                <span class="font-medium text-orange-600">${formatCurrency(paymentRemainingBalance)}</span>
                            </div>` : ''}
                            <div class="border-t border-gray-200 my-2"></div>
                            <div class="flex justify-between">
                                <span class="text-gray-700 font-semibold">Total Amount</span>
                                <span class="font-semibold text-emerald-600">${formatCurrency(reservation.total_amount)}</span>
                            </div>
                        </div>
                    </div>
                </div>

                ${reservation.special_instructions ? `
                    <div>
                        <h5 class="font-semibold text-gray-900 mb-3">Special Instructions</h5>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">${reservation.special_instructions}</p>
                    </div>
                ` : ''}
            </div>
        `;

        const drawer = document.getElementById('reservationDrawer');
        // Ensure drawer is attached directly to body to avoid any transformed ancestor offset
        if (drawer.parentElement !== document.body) {
            document.body.appendChild(drawer);
        }
        drawer.classList.remove('hidden');
        // trigger slide-in
        requestAnimationFrame(() => drawer.classList.remove('translate-x-full'));
    }

    function closeReservationDrawer() {
        const drawer = document.getElementById('reservationDrawer');
        drawer.classList.add('translate-x-full');
        setTimeout(() => drawer.classList.add('hidden'), 200);
    }


    async function updateReservationStatus(reservationId, newStatus) {
        try {
            // This would be an API call to update the reservation status
            const reservation = reservations.find(r => r.id === reservationId);
            if (reservation) {
                reservation.status = newStatus;
                updateStatistics();
                renderReservationList();
                renderCalendar();
                closeReservationModal();
                showNotification(`Reservation ${newStatus} successfully!`, 'success');
            }
        } catch (error) {
            console.error('Error updating reservation:', error);
            showNotification('Error updating reservation', 'error');
        }
    }

    function exportReservations() {
        const csv = convertToCSV(filteredReservations);
        downloadCSV(csv, 'reservation_schedule.csv');
    }

    function convertToCSV(data) {
        const headers = ['ID', 'Customer Name', 'Phone', 'Plant', 'Quantity', 'Pickup Date', 'Total Amount', 'Status', 'Reserved Date', 'Instructions'];
        const rows = data.map(reservation => [
            reservation.id,
            reservation.customer_name,
            reservation.customer_phone,
            reservation.plant_name,
            reservation.quantity,
            reservation.pickup_date.toLocaleDateString(),
            reservation.total_amount,
            reservation.status,
            reservation.reserved_at.toLocaleDateString(),
            reservation.special_instructions || ''
        ]);
        
        return [headers, ...rows].map(row => row.map(field => `"${field}"`).join(',')).join('\n');
    }

    function downloadCSV(csv, filename) {
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        window.URL.revokeObjectURL(url);
        showNotification('Schedule exported successfully!', 'success');
    }

    function exportReservationReport() {
        const r = window.__currentReservation;
        if (!r) { showNotification('No reservation selected', 'error'); return; }
        const headers = ['Reservation ID','Customer Name','Phone','Pickup Date','Reserved Date','Quantity','Total Amount','Status','Plant'];
        const row = [
            r.id,
            r.customer_name,
            r.customer_phone,
            r.pickup_date.toLocaleDateString(),
            r.reserved_at.toLocaleDateString(),
            r.quantity,
            r.total_amount,
            r.status,
            r.plant_name
        ];
        const csv = [headers, row].map(line => line.map(f => `"${String(f).replace(/"/g,'""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `reservation-${r.id}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
        showNotification('Reservation report exported!', 'success');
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
    window.previousMonth = previousMonth;
    window.nextMonth = nextMonth;
    window.showReservationDetails = showReservationDetails;
    window.closeReservationModal = closeReservationModal;
    window.updateReservationStatus = updateReservationStatus;
    window.applyFilters = applyFilters;
    window.exportReservations = exportReservations;
</script>
@endpush
