@extends('layouts.system.master')

@section('title', 'إدارة المعاملات المالية')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave ml-2"></i>
                        إدارة المعاملات المالية
                    </h3>
                    <div class="card-tools">
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#createTransactionModal">
                            <i class="fas fa-plus ml-1"></i>
                            معاملة جديدة
                        </button>
                        <button class="btn btn-info btn-sm" onclick="exportTransactions()">
                            <i class="fas fa-download ml-1"></i>
                            تصدير
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3 id="totalIncome">0</h3>
                    <p>إجمالي الإيرادات</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 id="totalExpenses">0</h3>
                    <p>إجمالي المصروفات</p>
                </div>
                <div class="icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3 id="netProfit">0</h3>
                    <p>صافي الربح</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 id="todayTransactions">0</h3>
                    <p>معاملات اليوم</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter ml-2"></i>
                        فلاتر البحث
                    </h5>
                    <div class="card-tools">
                        <button class="btn btn-tool" type="button" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_type">نوع المعاملة</label>
                                    <select class="form-control select2" id="filter_type" name="type">
                                        <option value="">جميع الأنواع</option>
                                        <option value="income">إيراد</option>
                                        <option value="expense">مصروف</option>
                                        <option value="patient_payment">دفعة مريض</option>
                                        <option value="refund">استرداد</option>
                                        <option value="doctor_commission">عمولة طبيب</option>
                                        <option value="referral_commission">عمولة إحالة</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_payment_way">طريقة الدفع</label>
                                    <select class="form-control select2" id="filter_payment_way" name="payment_way_id">
                                        <option value="">جميع الطرق</option>
                                        @foreach($paymentWays as $paymentWay)
                                            <option value="{{ $paymentWay->id }}">{{ $paymentWay->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_date_from">من تاريخ</label>
                                    <input type="date" class="form-control" id="filter_date_from" name="date_from">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_date_to">إلى تاريخ</label>
                                    <input type="date" class="form-control" id="filter_date_to" name="date_to">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_amount_from">من مبلغ</label>
                                    <input type="number" class="form-control" id="filter_amount_from" name="amount_from" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_amount_to">إلى مبلغ</label>
                                    <input type="number" class="form-control" id="filter_amount_to" name="amount_to" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_user">المستخدم</label>
                                    <select class="form-control select2" id="filter_user" name="user_id">
                                        <option value="">جميع المستخدمين</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="d-flex">
                                        <button type="button" class="btn btn-primary" onclick="applyFilters()">
                                            <i class="fas fa-search ml-1"></i>
                                            بحث
                                        </button>
                                        <button type="button" class="btn btn-secondary mr-2" onclick="clearFilters()">
                                            <i class="fas fa-times ml-1"></i>
                                            مسح
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transactions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list ml-2"></i>
                        قائمة المعاملات
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="transactionsTable" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>رقم المعاملة</th>
                                    <th>النوع</th>
                                    <th>المبلغ</th>
                                    <th>طريقة الدفع</th>
                                    <th>من</th>
                                    <th>إلى</th>
                                    <th>الوصف</th>
                                    <th>التاريخ</th>
                                    <th>المنشئ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Transaction Modal -->
<div class="modal fade" id="createTransactionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus ml-2"></i>
                    إضافة معاملة جديدة
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createTransactionForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="type" class="required">نوع المعاملة</label>
                                <select class="form-control" id="type" name="type" required>
                                    <option value="">اختر نوع المعاملة</option>
                                    <option value="income">إيراد</option>
                                    <option value="expense">مصروف</option>
                                    <option value="patient_payment">دفعة مريض</option>
                                    <option value="refund">استرداد</option>
                                    <option value="doctor_commission">عمولة طبيب</option>
                                    <option value="referral_commission">عمولة إحالة</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount" class="required">المبلغ</label>
                                <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_way_id" class="required">طريقة الدفع</label>
                                <select class="form-control" id="payment_way_id" name="payment_way_id" required>
                                    <option value="">اختر طريقة الدفع</option>
                                    @foreach($paymentWays as $paymentWay)
                                        <option value="{{ $paymentWay->id }}">{{ $paymentWay->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transaction_date">تاريخ المعاملة</label>
                                <input type="datetime-local" class="form-control" id="transaction_date" name="transaction_date" value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="from_user_id">من مستخدم</label>
                                <select class="form-control select2" id="from_user_id" name="from_user_id">
                                    <option value="">اختر المستخدم</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="to_user_id">إلى مستخدم</label>
                                <select class="form-control select2" id="to_user_id" name="to_user_id">
                                    <option value="">اختر المستخدم</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">الوصف</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="أدخل وصف المعاملة"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="notes">ملاحظات</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="ملاحظات إضافية (اختياري)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times ml-1"></i>
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save ml-1"></i>
                        حفظ المعاملة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
<style>
.required::after {
    content: " *";
    color: red;
}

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

.transaction-income {
    color: #28a745;
    font-weight: bold;
}

.transaction-expense {
    color: #dc3545;
    font-weight: bold;
}

.badge-income {
    background-color: #28a745;
}

.badge-expense {
    background-color: #dc3545;
}

.badge-patient_payment {
    background-color: #17a2b8;
}

.badge-refund {
    background-color: #ffc107;
    color: #212529;
}

.badge-doctor_commission {
    background-color: #6f42c1;
}

.badge-referral_commission {
    background-color: #fd7e14;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
let transactionsTable;

$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        dir: 'rtl',
        placeholder: 'اختر من القائمة',
        allowClear: true
    });
    
    // Initialize DataTable
    transactionsTable = $('#transactionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("transactions.data") }}',
            data: function(d) {
                d.type = $('#filter_type').val();
                d.payment_way_id = $('#filter_payment_way').val();
                d.date_from = $('#filter_date_from').val();
                d.date_to = $('#filter_date_to').val();
                d.amount_from = $('#filter_amount_from').val();
                d.amount_to = $('#filter_amount_to').val();
                d.user_id = $('#filter_user').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'type_name', name: 'type' },
            { data: 'amount_formatted', name: 'amount' },
            { data: 'payment_way', name: 'paymentWay.name' },
            { data: 'from_user', name: 'fromUser.name' },
            { data: 'to_user', name: 'toUser.name' },
            { data: 'description', name: 'description' },
            { data: 'transaction_date', name: 'transaction_date' },
            { data: 'creator', name: 'creator.name' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[7, 'desc']],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
        },
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm'
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'btn btn-info btn-sm'
            }
        ],
        drawCallback: function() {
            updateStatistics();
        }
    });
    
    // Create transaction form submission
    $('#createTransactionForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: '{{ route("transactions.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#createTransactionModal').modal('hide');
                $('#createTransactionForm')[0].reset();
                transactionsTable.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح',
                    text: 'تم إضافة المعاملة بنجاح',
                    confirmButtonText: 'موافق'
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = 'حدث خطأ أثناء إضافة المعاملة';
                
                if (errors) {
                    errorMessage = Object.values(errors).flat().join('\n');
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: errorMessage,
                    confirmButtonText: 'موافق'
                });
            }
        });
    });
    
    // Load initial statistics
    updateStatistics();
});

function applyFilters() {
    transactionsTable.ajax.reload();
}

function clearFilters() {
    $('#filterForm')[0].reset();
    $('.select2').val(null).trigger('change');
    transactionsTable.ajax.reload();
}

function updateStatistics() {
    $.ajax({
        url: '{{ route("transactions.statistics") }}',
        method: 'GET',
        data: {
            type: $('#filter_type').val(),
            payment_way_id: $('#filter_payment_way').val(),
            date_from: $('#filter_date_from').val(),
            date_to: $('#filter_date_to').val(),
            amount_from: $('#filter_amount_from').val(),
            amount_to: $('#filter_amount_to').val(),
            user_id: $('#filter_user').val()
        },
        success: function(data) {
            $('#totalIncome').text(data.total_income);
            $('#totalExpenses').text(data.total_expenses);
            $('#netProfit').text(data.net_profit);
            $('#todayTransactions').text(data.today_transactions);
        }
    });
}

function viewTransaction(id) {
    window.location.href = `/transactions/${id}`;
}

function editTransaction(id) {
    window.location.href = `/transactions/${id}/edit`;
}

function deleteTransaction(id) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'لن تتمكن من التراجع عن هذا الإجراء!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف!',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/transactions/${id}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    transactionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الحذف',
                        text: 'تم حذف المعاملة بنجاح',
                        confirmButtonText: 'موافق'
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء حذف المعاملة',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
}

function exportTransactions() {
    const filters = {
        type: $('#filter_type').val(),
        payment_way_id: $('#filter_payment_way').val(),
        date_from: $('#filter_date_from').val(),
        date_to: $('#filter_date_to').val(),
        amount_from: $('#filter_amount_from').val(),
        amount_to: $('#filter_amount_to').val(),
        user_id: $('#filter_user').val()
    };
    
    const queryString = new URLSearchParams(filters).toString();
    window.open(`{{ route('transactions.export') }}?${queryString}`, '_blank');
}
</script>
@endpush