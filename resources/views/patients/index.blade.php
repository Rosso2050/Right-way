@extends('layouts.system.master')

@section('title', 'إدارة المرضى')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0"><i class="fas fa-users"></i> إدارة المرضى</h2>
            <p class="mb-0 text-white-50">عرض وإدارة بيانات المرضى</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-light">
            <i class="fas fa-plus"></i> إضافة مريض جديد
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list"></i> قائمة المرضى</h5>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">البحث بالاسم أو الهاتف</label>
                <input type="text" id="search-input" class="form-control" placeholder="ابحث عن مريض...">
            </div>
            <div class="col-md-3">
                <label class="form-label">الجنس</label>
                <select id="gender-filter" class="form-select">
                    <option value="">جميع الأجناس</option>
                    <option value="male">ذكر</option>
                    <option value="female">أنثى</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">مصدر الإحالة</label>
                <select id="referral-filter" class="form-select">
                    <option value="">جميع المصادر</option>
                    <option value="patient">مريض</option>
                    <option value="doctor">طبيب</option>
                    <option value="other">أخرى</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="button" id="reset-filters" class="btn btn-outline-secondary">
                        <i class="fas fa-undo"></i> إعادة تعيين
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-primary me-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">إجمالي المرضى</h6>
                                <h4 class="mb-0" id="total-patients">-</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-success me-3">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">مرضى جدد اليوم</h6>
                                <h4 class="mb-0" id="new-patients-today">-</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-warning me-3">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">إجمالي الأرصدة</h6>
                                <h4 class="mb-0" id="total-balances">-</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon bg-info me-3">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-0">جلسات اليوم</h6>
                                <h4 class="mb-0" id="sessions-today">-</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table table-hover" id="patients-table">
                <thead>
                    <tr>
                        <th>الرقم</th>
                        <th>الاسم</th>
                        <th>الهاتف</th>
                        <th>الجنس</th>
                        <th>تاريخ الميلاد</th>
                        <th>مصدر الإحالة</th>
                        <th>الرصيد</th>
                        <th>تاريخ التسجيل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions Modal -->
<div class="modal fade" id="quickActionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إجراءات سريعة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary" onclick="createOrder()">
                        <i class="fas fa-plus"></i> إنشاء طلب جديد
                    </button>
                    <button type="button" class="btn btn-success" onclick="addPayment()">
                        <i class="fas fa-money-bill"></i> إضافة دفعة
                    </button>
                    <button type="button" class="btn btn-info" onclick="bookSession()">
                        <i class="fas fa-calendar-plus"></i> حجز جلسة
                    </button>
                    <button type="button" class="btn btn-warning" onclick="viewHistory()">
                        <i class="fas fa-history"></i> عرض التاريخ المرضي
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#patients-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("patients.index") }}',
            data: function(d) {
                d.search_input = $('#search-input').val();
                d.gender = $('#gender-filter').val();
                d.referral_source = $('#referral-filter').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'mobile_1', name: 'mobile_1' },
            { 
                data: 'gender', 
                name: 'gender',
                render: function(data) {
                    if (data === 'male') return '<span class="badge bg-primary">ذكر</span>';
                    if (data === 'female') return '<span class="badge bg-pink">أنثى</span>';
                    return '<span class="badge bg-secondary">غير محدد</span>';
                }
            },
            { 
                data: 'birth_date', 
                name: 'birth_date',
                render: function(data) {
                    return data ? new Date(data).toLocaleDateString('ar-EG') : '-';
                }
            },
            { 
                data: 'referral_info', 
                name: 'referral_info',
                orderable: false
            },
            { 
                data: 'balance', 
                name: 'balance',
                render: function(data) {
                    const balance = parseFloat(data) || 0;
                    const badgeClass = balance > 0 ? 'bg-success' : balance < 0 ? 'bg-danger' : 'bg-secondary';
                    return `<span class="badge ${badgeClass}">${formatNumber(balance)} ج.م</span>`;
                },
                orderable: false
            },
            { 
                data: 'created_at', 
                name: 'created_at',
                render: function(data) {
                    return new Date(data).toLocaleDateString('ar-EG');
                }
            },
            { 
                data: 'action', 
                name: 'action', 
                orderable: false, 
                searchable: false 
            }
        ],
        order: [[0, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
        },
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        drawCallback: function() {
            // Update statistics
            updateStatistics();
        }
    });
    
    // Filter events
    $('#search-input, #gender-filter, #referral-filter').on('change keyup', function() {
        table.draw();
    });
    
    // Reset filters
    $('#reset-filters').on('click', function() {
        $('#search-input').val('');
        $('#gender-filter').val('');
        $('#referral-filter').val('');
        table.draw();
    });
    
    // Quick actions
    let selectedPatientId = null;
    
    $(document).on('click', '.btn-quick-actions', function() {
        selectedPatientId = $(this).data('patient-id');
        $('#quickActionsModal').modal('show');
    });
    
    // Load statistics on page load
    updateStatistics();
});

// Update statistics
function updateStatistics() {
    $.ajax({
        url: '{{ route("patients.statistics") }}',
        method: 'GET',
        success: function(data) {
            $('#total-patients').text(formatNumber(data.total_patients));
            $('#new-patients-today').text(formatNumber(data.new_patients_today));
            $('#total-balances').text(formatNumber(data.total_balances) + ' ج.م');
            $('#sessions-today').text(formatNumber(data.sessions_today));
        },
        error: function() {
            console.log('Error loading statistics');
        }
    });
}

// Quick action functions
function createOrder() {
    if (selectedPatientId) {
        window.location.href = `/patients/${selectedPatientId}/orders/create`;
    }
}

function addPayment() {
    if (selectedPatientId) {
        // Redirect to transactions create page with patient pre-selected
        window.location.href = `/transactions/create?patient_id=${selectedPatientId}`;
    }
}

function bookSession() {
    if (selectedPatientId) {
        window.location.href = `/sessions/create?patient_id=${selectedPatientId}`;
    }
}

function viewHistory() {
    if (selectedPatientId) {
        window.location.href = `/patients/${selectedPatientId}`;
    }
}

// Export functions
function exportPatients(format) {
    const params = new URLSearchParams({
        format: format,
        search_input: $('#search-input').val(),
        gender: $('#gender-filter').val(),
        referral_source: $('#referral-filter').val()
    });
    
    window.open(`{{ route('patients.export') }}?${params.toString()}`, '_blank');
}
</script>
@endpush