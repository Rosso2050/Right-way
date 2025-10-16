@extends('layouts.system.master')

@section('title', 'لوحة التحكم')

@push('styles')
<style>
.revenue-box {
    position: relative;
    overflow: hidden;
    border-radius: 15px !important;
    transition: all 0.3s ease;
    border: none;
}

.revenue-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(40, 167, 69, 0.3) !important;
}

.revenue-box::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    transform: rotate(45deg);
    transition: all 0.6s;
    opacity: 0;
}

.revenue-box:hover::before {
    animation: shine 0.6s ease-in-out;
}

@keyframes shine {
    0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
        opacity: 0;
    }
    50% {
        opacity: 1;
    }
    100% {
        transform: translateX(100%) translateY(100%) rotate(45deg);
        opacity: 0;
    }
}

/* Enhanced Pending Balances Styling */
.pending-balances-box {
    position: relative;
    overflow: hidden;
    border-radius: 15px !important;
    transition: all 0.3s ease;
    border: none;
    background: linear-gradient(135deg, #dc3545 0%, #c82333 50%, #bd2130 100%) !important;
    box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
}

.pending-balances-box:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(220, 53, 69, 0.4) !important;
}

.pending-balances-box::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.15), transparent);
    transform: rotate(45deg);
    transition: all 0.6s;
    opacity: 0;
}

.pending-balances-box:hover::before {
    animation: pendingShine 0.8s ease-in-out;
}

@keyframes pendingShine {
    0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
        opacity: 0;
    }
    50% {
        opacity: 1;
    }
    100% {
        transform: translateX(100%) translateY(100%) rotate(45deg);
        opacity: 0;
    }
}

.pending-amount {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    animation: pulseAmount 2s ease-in-out infinite;
}

@keyframes pulseAmount {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.pending-label {
    font-size: 1rem !important;
    font-weight: 500 !important;
    margin-bottom: 8px !important;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.pending-trend {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
    font-size: 0.85rem;
    opacity: 0.9;
}

.trend-icon {
    animation: blink 1.5s ease-in-out infinite;
    color: #fff3cd;
}

@keyframes blink {
    0%, 50%, 100% {
        opacity: 1;
    }
    25%, 75% {
        opacity: 0.5;
    }
}

.trend-text {
    font-weight: 500;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.pending-icon {
    font-size: 4rem !important;
    opacity: 0.3;
    transition: all 0.3s ease;
}

.pending-balances-box:hover .pending-icon {
    opacity: 0.5;
    transform: rotate(10deg) scale(1.1);
}

.pending-footer {
    background: rgba(0,0,0,0.2) !important;
    transition: all 0.3s ease;
    font-weight: 500 !important;
}

.pending-footer:hover {
    background: rgba(0,0,0,0.3) !important;
    transform: translateY(-2px);
}

.revenue-amount {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    margin-bottom: 5px !important;
}

.revenue-label {
    font-size: 1rem !important;
    font-weight: 500 !important;
    opacity: 0.9;
    margin-bottom: 8px !important;
}

.revenue-trend {
    font-size: 0.85rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    gap: 5px;
}

.trend-text {
    font-weight: 500;
}

.revenue-icon {
    font-size: 4rem !important;
    opacity: 0.3 !important;
    transition: all 0.3s ease;
}

.revenue-box:hover .revenue-icon {
    opacity: 0.5 !important;
    transform: scale(1.1);
}

.revenue-footer {
    background: rgba(0,0,0,0.2) !important;
    transition: all 0.3s ease;
    font-weight: 500 !important;
}

.revenue-footer:hover {
    background: rgba(0,0,0,0.3) !important;
    color: white !important;
/* Sessions Box Styling */
.sessions-box {
    position: relative;
    overflow: hidden;
    border-radius: 15px !important;
    transition: all 0.3s ease;
    border: none;
    background: linear-gradient(135deg, #ffc107 0%, #ff8f00 50%, #ff6f00 100%) !important;
    box-shadow: 0 8px 25px rgba(255, 193, 7, 0.3);
}

.sessions-box:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(255, 193, 7, 0.4) !important;
}

.sessions-box::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.15), transparent);
    transform: rotate(45deg);
    transition: all 0.6s;
    opacity: 0;
}

.sessions-box:hover::before {
    animation: sessionsShine 0.8s ease-in-out;
}

@keyframes sessionsShine {
    0% {
        transform: translateX(-100%) translateY(-100%) rotate(45deg);
        opacity: 0;
    }
    50% {
        opacity: 1;
    }
    100% {
        transform: translateX(100%) translateY(100%) rotate(45deg);
        opacity: 0;
    }
}

.sessions-amount {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    margin-bottom: 5px !important;
}

.sessions-label {
    font-size: 1rem !important;
    font-weight: 500 !important;
    opacity: 0.9;
    margin-bottom: 8px !important;
}

.sessions-trend {
    font-size: 0.85rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    gap: 5px;
}

.sessions-icon {
    font-size: 4rem !important;
    opacity: 0.3 !important;
    transition: all 0.3s ease;
}

.sessions-box:hover .sessions-icon {
    opacity: 0.5 !important;
    transform: scale(1.1);
}

.sessions-footer {
    background: rgba(0,0,0,0.2) !important;
    transition: all 0.3s ease;
    font-weight: 500 !important;
}

.sessions-footer:hover {
    background: rgba(0,0,0,0.3) !important;
    color: white !important;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tachometer-alt ml-2"></i>
                        لوحة التحكم
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">
                            {{ now()->format('Y-m-d H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3 id="totalPatients">{{ $stats['total_patients'] ?? 0 }}</h3>
                    <p>إجمالي المرضى</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('patients.index') }}" class="small-box-footer">
                    المزيد من التفاصيل <i class="fas fa-arrow-circle-left"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success revenue-box shadow-lg">
                <div class="inner">
                    <h3 id="todayRevenue" class="revenue-amount">{{ number_format($stats['today_revenue'] ?? 0, 2) }}</h3>
                    <p class="revenue-label">إيرادات اليوم (جنيه)</p>
                    <div class="revenue-trend">
                        <i class="fas fa-arrow-up text-white-50"></i>
                        <span class="trend-text">+12% من الأمس</span>
                    </div>
                </div>
                <div class="icon revenue-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <a href="{{ route('transactions.index') }}" class="small-box-footer revenue-footer">
                    المزيد من التفاصيل <i class="fas fa-arrow-circle-left ml-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning sessions-box shadow-lg">
                <div class="inner">
                    <h3 id="todaySessions" class="sessions-amount">{{ $stats['today_sessions'] ?? 0 }}</h3>
                    <p class="sessions-label">جلسات اليوم</p>
                    <div class="sessions-trend">
                        <i class="fas fa-clock text-white-50"></i>
                        <span class="trend-text">{{ $stats['today_sessions'] ?? 0 }} مجدولة</span>
                    </div>
                </div>
                <div class="icon sessions-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <a href="{{ route('sessions.index') }}" class="small-box-footer sessions-footer">
                    المزيد من التفاصيل <i class="fas fa-arrow-circle-left ml-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-danger pending-balances-box">
                <div class="inner">
                    <h3 id="pendingBalances" class="pending-amount">{{ number_format($stats['pending_balances'] ?? 0, 2) }}</h3>
                    <p class="pending-label">أرصدة معلقة (جنيه)</p>
                    <div class="pending-trend">
                        <i class="fas fa-exclamation-triangle trend-icon"></i>
                        <span class="trend-text">يتطلب متابعة</span>
                    </div>
                </div>
                <div class="icon pending-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <a href="{{ route('patients.index', ['filter' => 'has_balance']) }}" class="small-box-footer pending-footer">
                    المزيد من التفاصيل <i class="fas fa-arrow-circle-left"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt ml-2"></i>
                        إجراءات سريعة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <button class="btn btn-primary btn-block" onclick="createPatient()">
                                <i class="fas fa-user-plus mb-2"></i><br>
                                إضافة مريض جديد
                            </button>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <button class="btn btn-success btn-block" onclick="bookSession()">
                                <i class="fas fa-calendar-plus mb-2"></i><br>
                                حجز جلسة
                            </button>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <button class="btn btn-info btn-block" onclick="addPayment()">
                                <i class="fas fa-money-bill mb-2"></i><br>
                                إضافة دفعة
                            </button>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <button class="btn btn-warning btn-block" onclick="createOrder()">
                                <i class="fas fa-shopping-cart mb-2"></i><br>
                                إنشاء طلب
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Revenue Chart -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line ml-2"></i>
                        الإيرادات الشهرية
                    </h5>
                    <div class="card-tools">
                        <select id="revenueChartPeriod" class="form-control form-control-sm" style="width: auto;">
                            <option value="7">آخر 7 أيام</option>
                            <option value="30" selected>آخر 30 يوم</option>
                            <option value="90">آخر 3 أشهر</option>
                            <option value="365">آخر سنة</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Sessions Status Chart -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie ml-2"></i>
                        حالة الجلسات
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="sessionsChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Today's Sessions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-day ml-2"></i>
                        جلسات اليوم
                    </h5>
                    <div class="card-tools">
                        <a href="{{ route('sessions.index', ['date' => now()->format('Y-m-d')]) }}" class="btn btn-sm btn-primary">
                            عرض الكل
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>الوقت</th>
                                    <th>المريض</th>
                                    <th>الطبيب</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody id="todaySessionsList">
                                <!-- Will be populated by AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-bill ml-2"></i>
                        آخر المعاملات
                    </h5>
                    <div class="card-tools">
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-success">
                            عرض الكل
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                    <th>المريض/الوصف</th>
                                    <th>الوقت</th>
                                </tr>
                            </thead>
                            <tbody id="recentTransactionsList">
                                <!-- Will be populated by AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts and Notifications -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bell ml-2"></i>
                        التنبيهات والإشعارات
                    </h5>
                </div>
                <div class="card-body">
                    <div id="alertsContainer">
                        <!-- Will be populated by AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.small-box {
    border-radius: 10px;
    position: relative;
    display: block;
    margin-bottom: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
}

.small-box > .inner {
    padding: 10px;
}

.small-box h3 {
    font-size: 2.2rem;
    font-weight: bold;
    margin: 0 0 10px 0;
    white-space: nowrap;
    padding: 0;
}

.small-box p {
    font-size: 1rem;
}

.small-box .icon {
    transition: all .3s linear;
    position: absolute;
    top: -10px;
    right: 10px;
    z-index: 0;
    font-size: 90px;
    color: rgba(0,0,0,0.15);
}

.small-box .small-box-footer {
    position: relative;
    text-align: center;
    padding: 3px 0;
    color: #fff;
    color: rgba(255,255,255,0.8);
    display: block;
    z-index: 10;
    background: rgba(0,0,0,0.1);
    text-decoration: none;
}

.small-box .small-box-footer:hover {
    color: #fff;
    background: rgba(0,0,0,0.15);
}

.quick-action-btn {
    height: 80px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    transition: all 0.3s;
}

.quick-action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.alert-item {
    border-left: 4px solid;
    margin-bottom: 10px;
    padding: 10px 15px;
    border-radius: 4px;
}

.alert-urgent {
    border-left-color: #dc3545;
    background-color: #f8d7da;
}

.alert-warning {
    border-left-color: #ffc107;
    background-color: #fff3cd;
}

.alert-info {
    border-left-color: #17a2b8;
    background-color: #d1ecf1;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let revenueChart, sessionsChart;

$(document).ready(function() {
    // Initialize charts
    initializeCharts();

    // Load dashboard data
    loadDashboardData();

    // Set up auto-refresh
    setInterval(function() {
        loadDashboardData();
    }, 300000); // Refresh every 5 minutes

    // Chart period change handler
    $('#revenueChartPeriod').on('change', function() {
        updateRevenueChart();
    });
});

function initializeCharts() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'الإيرادات (جنيه)',
                data: [],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' جنيه';
                        }
                    }
                }
            }
        }
    });

    // Sessions Chart
    const sessionsCtx = document.getElementById('sessionsChart').getContext('2d');
    sessionsChart = new Chart(sessionsCtx, {
        type: 'doughnut',
        data: {
            labels: ['مكتملة', 'قادمة', 'ملغية', 'لم يحضر'],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#dc3545',
                    '#6c757d'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

function loadDashboardData() {
    // Load today's sessions
    $.ajax({
        url: '{{ route("dashboard.today-sessions") }}',
        method: 'GET',
        success: function(data) {
            updateTodaySessionsList(data);
        }
    });

    // Load recent transactions
    $.ajax({
        url: '{{ route("dashboard.recent-transactions") }}',
        method: 'GET',
        success: function(data) {
            updateRecentTransactionsList(data);
        }
    });

    // Load alerts
    $.ajax({
        url: '{{ route("dashboard.alerts") }}',
        method: 'GET',
        success: function(data) {
            updateAlerts(data);
        }
    });

    // Update charts
    updateRevenueChart();
    updateSessionsChart();

    // Update stats
    updateStats();
}

function updateTodaySessionsList(sessions) {
    const tbody = $('#todaySessionsList');
    tbody.empty();

    if (sessions.length === 0) {
        tbody.append('<tr><td colspan="4" class="text-center text-muted">لا توجد جلسات اليوم</td></tr>');
        return;
    }

    sessions.forEach(function(session) {
        const statusBadge = getStatusBadge(session.status);
        tbody.append(`
            <tr>
                <td>${session.session_time}</td>
                <td><a href="/patients/${session.patient_id}">${session.patient_name}</a></td>
                <td>${session.doctor_name}</td>
                <td>${statusBadge}</td>
            </tr>
        `);
    });
}

function updateRecentTransactionsList(transactions) {
    const tbody = $('#recentTransactionsList');
    tbody.empty();

    if (transactions.length === 0) {
        tbody.append('<tr><td colspan="4" class="text-center text-muted">لا توجد معاملات حديثة</td></tr>');
        return;
    }

    transactions.forEach(function(transaction) {
        const typeBadge = getTransactionTypeBadge(transaction.type);
        const amount = transaction.type === 'expense' ? `-${transaction.amount}` : transaction.amount;
        const amountClass = transaction.type === 'expense' ? 'text-danger' : 'text-success';

        tbody.append(`
            <tr>
                <td>${typeBadge}</td>
                <td class="${amountClass}">${amount} جنيه</td>
                <td>${transaction.description || transaction.patient_name || '-'}</td>
                <td>${transaction.created_at_human}</td>
            </tr>
        `);
    });
}

function updateAlerts(alerts) {
    const container = $('#alertsContainer');
    container.empty();

    if (alerts.length === 0) {
        container.append('<div class="text-center text-muted">لا توجد تنبيهات جديدة</div>');
        return;
    }

    alerts.forEach(function(alert) {
        const alertClass = `alert-${alert.type}`;
        container.append(`
            <div class="alert-item ${alertClass}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${alert.title}</strong><br>
                        <small>${alert.message}</small>
                    </div>
                    <div>
                        <small class="text-muted">${alert.created_at}</small>
                    </div>
                </div>
            </div>
        `);
    });
}

function updateRevenueChart() {
    const period = $('#revenueChartPeriod').val();

    $.ajax({
        url: '{{ route("dashboard.revenue-chart") }}',
        method: 'GET',
        data: { period: period },
        success: function(data) {
            revenueChart.data.labels = data.labels;
            revenueChart.data.datasets[0].data = data.data;
            revenueChart.update();
        }
    });
}

function updateSessionsChart() {
    $.ajax({
        url: '{{ route("dashboard.sessions-chart") }}',
        method: 'GET',
        success: function(data) {
            sessionsChart.data.datasets[0].data = data.data;
            sessionsChart.update();
        }
    });
}

function updateStats() {
    $.ajax({
        url: '{{ route("dashboard.stats") }}',
        method: 'GET',
        success: function(data) {
            $('#totalPatients').text(data.total_patients);
            $('#todayRevenue').text(parseFloat(data.today_revenue).toLocaleString());
            $('#todaySessions').text(data.today_sessions);
            $('#pendingBalances').text(parseFloat(data.pending_balances).toLocaleString());
        }
    });
}

function getStatusBadge(status) {
    const badges = {
        'upcoming': '<span class="badge badge-info status-badge">قادمة</span>',
        'confirmed': '<span class="badge badge-primary status-badge">مؤكدة</span>',
        'in_progress': '<span class="badge badge-warning status-badge">جارية</span>',
        'completed': '<span class="badge badge-success status-badge">مكتملة</span>',
        'cancelled': '<span class="badge badge-danger status-badge">ملغية</span>',
        'no_show': '<span class="badge badge-secondary status-badge">لم يحضر</span>'
    };

    return badges[status] || `<span class="badge badge-secondary status-badge">${status}</span>`;
}

function getTransactionTypeBadge(type) {
    const badges = {
        'payment': '<span class="badge badge-success status-badge">دفعة</span>',
        'refund': '<span class="badge badge-warning status-badge">استرداد</span>',
        'expense': '<span class="badge badge-danger status-badge">مصروف</span>',
        'salary': '<span class="badge badge-info status-badge">راتب</span>',
        'commission': '<span class="badge badge-primary status-badge">عمولة</span>'
    };

    return badges[type] || `<span class="badge badge-secondary status-badge">${type}</span>`;
}

// Quick Actions
function createPatient() {
    const button = event.target.closest('button');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mb-2"></i><br>جاري التحميل...';
    }
    window.location.href = '{{ route("patients.create") }}';
}

function bookSession() {
    const button = event.target.closest('button');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mb-2"></i><br>جاري التحميل...';
    }
    window.location.href = '{{ route("sessions.create") }}';
}

function addPayment() {
    const button = event.target.closest('button');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mb-2"></i><br>جاري التحميل...';
    }
    window.location.href = '{{ route("transactions.create", ["type" => "payment"]) }}';
}

function createOrder() {
    const button = event.target.closest('button');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mb-2"></i><br>جاري التحميل...';
    }
    
    // Show loading alert
    Swal.fire({
        title: 'جاري تحميل قائمة المرضى...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Fetch patients for the dropdown
    fetch('/patients/search?q=')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(patients => {
            // Re-enable button
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-shopping-cart mb-2"></i><br>إنشاء طلب';
            }
            
            const inputOptions = {};
            patients.forEach(patient => {
                inputOptions[patient.id] = patient.text;
            });
            
            Swal.fire({
                title: 'إنشاء طلب جديد',
                text: 'يرجى اختيار المريض أولاً',
                input: 'select',
                inputOptions: inputOptions,
                inputPlaceholder: 'اختر مريض...',
                showCancelButton: true,
                confirmButtonText: 'متابعة',
                cancelButtonText: 'إلغاء',
                inputValidator: (value) => {
                    if (!value) {
                        return 'يرجى اختيار مريض';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `/patients/${result.value}/orders/create`;
                }
            });
        })
        .catch(error => {
            console.error('Error fetching patients:', error);
            
            // Re-enable button
            if (button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-shopping-cart mb-2"></i><br>إنشاء طلب';
            }
            
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ في تحميل قائمة المرضى. يرجى المحاولة مرة أخرى.'
            });
        });
}
</script>
@endpush