@extends('layouts.system.master')

@section('title', 'إدارة الجلسات')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-alt ml-2"></i>
                        إدارة الجلسات
                    </h3>
                    <div class="card-tools">
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#createSessionModal">
                            <i class="fas fa-plus ml-1"></i>
                            حجز جلسة جديدة
                        </button>
                        <button class="btn btn-info btn-sm" onclick="viewCalendar()">
                            <i class="fas fa-calendar ml-1"></i>
                            عرض التقويم
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3 id="todaySessions">0</h3>
                    <p>جلسات اليوم</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3 id="completedSessions">0</h3>
                    <p>جلسات مكتملة</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3 id="upcomingSessions">0</h3>
                    <p>جلسات قادمة</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3 id="cancelledSessions">0</h3>
                    <p>جلسات ملغية</p>
                </div>
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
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
                                    <label for="filter_status">حالة الجلسة</label>
                                    <select class="form-control select2" id="filter_status" name="status">
                                        <option value="">جميع الحالات</option>
                                        <option value="upcoming">قادمة</option>
                                        <option value="confirmed">مؤكدة</option>
                                        <option value="in_progress">جارية</option>
                                        <option value="completed">مكتملة</option>
                                        <option value="cancelled">ملغية</option>
                                        <option value="no_show">لم يحضر</option>
                                        <option value="rescheduled">مؤجلة</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_doctor">الطبيب</label>
                                    <select class="form-control select2" id="filter_doctor" name="doctor_id">
                                        <option value="">جميع الأطباء</option>
                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_service">الخدمة</label>
                                    <select class="form-control select2" id="filter_service" name="service_id">
                                        <option value="">جميع الخدمات</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_patient">المريض</label>
                                    <select class="form-control select2" id="filter_patient" name="patient_id">
                                        <option value="">جميع المرضى</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="filter_time_from">من وقت</label>
                                    <input type="time" class="form-control" id="filter_time_from" name="time_from">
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
    
    <!-- Sessions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list ml-2"></i>
                        قائمة الجلسات
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="sessionsTable" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>رقم الجلسة</th>
                                    <th>المريض</th>
                                    <th>الطبيب</th>
                                    <th>الخدمة</th>
                                    <th>التاريخ</th>
                                    <th>الوقت</th>
                                    <th>المدة</th>
                                    <th>الحالة</th>
                                    <th>الملاحظات</th>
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

<!-- Create Session Modal -->
<div class="modal fade" id="createSessionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-plus ml-2"></i>
                    حجز جلسة جديدة
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createSessionForm">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="patient_id" class="required">المريض</label>
                                <select class="form-control select2" id="patient_id" name="patient_id" required>
                                    <option value="">اختر المريض</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="doctor_id" class="required">الطبيب</label>
                                <select class="form-control select2" id="doctor_id" name="doctor_id" required>
                                    <option value="">اختر الطبيب</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_id" class="required">الخدمة</label>
                                <select class="form-control select2" id="service_id" name="service_id" required>
                                    <option value="">اختر الخدمة</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" data-duration="{{ $service->duration }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="duration" class="required">المدة (بالدقائق)</label>
                                <input type="number" class="form-control" id="duration" name="duration" min="15" step="15" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session_date" class="required">تاريخ الجلسة</label>
                                <input type="date" class="form-control" id="session_date" name="session_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="session_time" class="required">وقت الجلسة</label>
                                <select class="form-control" id="session_time" name="session_time" required>
                                    <option value="">اختر الوقت المتاح</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">حالة الجلسة</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="upcoming">قادمة</option>
                                    <option value="confirmed">مؤكدة</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="price">سعر الجلسة</label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="notes">ملاحظات</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="ملاحظات إضافية (اختياري)"></textarea>
                    </div>
                    
                    <!-- Available Time Slots Display -->
                    <div id="availableSlots" class="mt-3" style="display: none;">
                        <h6>الأوقات المتاحة:</h6>
                        <div id="slotsContainer" class="d-flex flex-wrap"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times ml-1"></i>
                        إلغاء
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save ml-1"></i>
                        حجز الجلسة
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

.badge-upcoming {
    background-color: #17a2b8;
}

.badge-confirmed {
    background-color: #007bff;
}

.badge-in_progress {
    background-color: #ffc107;
    color: #212529;
}

.badge-completed {
    background-color: #28a745;
}

.badge-cancelled {
    background-color: #dc3545;
}

.badge-no_show {
    background-color: #6c757d;
}

.badge-rescheduled {
    background-color: #fd7e14;
}

.time-slot {
    display: inline-block;
    margin: 5px;
    padding: 8px 12px;
    background-color: #e9ecef;
    border: 1px solid #ced4da;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
}

.time-slot:hover {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.time-slot.selected {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}

.time-slot.unavailable {
    background-color: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
    cursor: not-allowed;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script>
let sessionsTable;

$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        dir: 'rtl',
        placeholder: 'اختر من القائمة',
        allowClear: true
    });
    
    // Initialize patient select2 with AJAX
    $('#patient_id, #filter_patient').select2({
        theme: 'bootstrap-5',
        dir: 'rtl',
        placeholder: 'ابحث عن مريض...',
        allowClear: true,
        ajax: {
            url: '{{ route("patients.search") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.data,
                    pagination: {
                        more: (params.page * 30) < data.total
                    }
                };
            },
            cache: true
        }
    });
    
    // Initialize DataTable
    sessionsTable = $('#sessionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("sessions.data") }}',
            data: function(d) {
                d.status = $('#filter_status').val();
                d.doctor_id = $('#filter_doctor').val();
                d.service_id = $('#filter_service').val();
                d.patient_id = $('#filter_patient').val();
                d.date_from = $('#filter_date_from').val();
                d.date_to = $('#filter_date_to').val();
                d.time_from = $('#filter_time_from').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'patient_name', name: 'patient.name' },
            { data: 'doctor_name', name: 'doctor.name' },
            { data: 'service_name', name: 'service.name' },
            { data: 'session_date', name: 'session_date' },
            { data: 'session_time', name: 'session_time' },
            { data: 'duration', name: 'duration' },
            { data: 'status_badge', name: 'status' },
            { data: 'notes', name: 'notes' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[4, 'desc'], [5, 'desc']],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
        },
        drawCallback: function() {
            updateStatistics();
        }
    });
    
    // Service selection change
    $('#service_id').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const duration = selectedOption.data('duration');
        if (duration) {
            $('#duration').val(duration);
        }
        
        // Get service price
        const serviceId = $(this).val();
        if (serviceId) {
            $.ajax({
                url: `/services/${serviceId}/price`,
                method: 'GET',
                success: function(data) {
                    $('#price').val(data.price);
                }
            });
        }
    });
    
    // Date and doctor change - load available slots
    $('#session_date, #doctor_id, #duration').on('change', function() {
        loadAvailableSlots();
    });
    
    // Create session form submission
    $('#createSessionForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: '{{ route("sessions.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#createSessionModal').modal('hide');
                $('#createSessionForm')[0].reset();
                sessionsTable.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح',
                    text: 'تم حجز الجلسة بنجاح',
                    confirmButtonText: 'موافق'
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = 'حدث خطأ أثناء حجز الجلسة';
                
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

function loadAvailableSlots() {
    const date = $('#session_date').val();
    const doctorId = $('#doctor_id').val();
    const duration = $('#duration').val();
    
    if (!date || !doctorId || !duration) {
        $('#availableSlots').hide();
        return;
    }
    
    $.ajax({
        url: '{{ route("sessions.available-slots") }}',
        method: 'GET',
        data: {
            date: date,
            doctor_id: doctorId,
            duration: duration
        },
        success: function(data) {
            const slotsContainer = $('#slotsContainer');
            const timeSelect = $('#session_time');
            
            slotsContainer.empty();
            timeSelect.empty().append('<option value="">اختر الوقت المتاح</option>');
            
            if (data.slots && data.slots.length > 0) {
                data.slots.forEach(function(slot) {
                    const slotElement = $(`<div class="time-slot ${slot.available ? '' : 'unavailable'}" data-time="${slot.time}">${slot.time}</div>`);
                    
                    if (slot.available) {
                        timeSelect.append(`<option value="${slot.time}">${slot.time}</option>`);
                        
                        slotElement.on('click', function() {
                            $('.time-slot').removeClass('selected');
                            $(this).addClass('selected');
                            timeSelect.val(slot.time);
                        });
                    }
                    
                    slotsContainer.append(slotElement);
                });
                
                $('#availableSlots').show();
            } else {
                slotsContainer.append('<div class="alert alert-warning">لا توجد أوقات متاحة في هذا التاريخ</div>');
                $('#availableSlots').show();
            }
        }
    });
}

function applyFilters() {
    sessionsTable.ajax.reload();
}

function clearFilters() {
    $('#filterForm')[0].reset();
    $('.select2').val(null).trigger('change');
    sessionsTable.ajax.reload();
}

function updateStatistics() {
    $.ajax({
        url: '{{ route("sessions.statistics") }}',
        method: 'GET',
        data: {
            status: $('#filter_status').val(),
            doctor_id: $('#filter_doctor').val(),
            service_id: $('#filter_service').val(),
            patient_id: $('#filter_patient').val(),
            date_from: $('#filter_date_from').val(),
            date_to: $('#filter_date_to').val()
        },
        success: function(data) {
            $('#todaySessions').text(data.today_sessions);
            $('#completedSessions').text(data.completed_sessions);
            $('#upcomingSessions').text(data.upcoming_sessions);
            $('#cancelledSessions').text(data.cancelled_sessions);
        }
    });
}

function viewSession(id) {
    window.location.href = `/sessions/${id}`;
}

function editSession(id) {
    window.location.href = `/sessions/${id}/edit`;
}

function confirmSession(id) {
    $.ajax({
        url: `/sessions/${id}/confirm`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            sessionsTable.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'تم التأكيد',
                text: 'تم تأكيد الجلسة بنجاح',
                confirmButtonText: 'موافق'
            });
        }
    });
}

function startSession(id) {
    $.ajax({
        url: `/sessions/${id}/start`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            sessionsTable.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'تم البدء',
                text: 'تم بدء الجلسة بنجاح',
                confirmButtonText: 'موافق'
            });
        }
    });
}

function completeSession(id) {
    $.ajax({
        url: `/sessions/${id}/complete`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            sessionsTable.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'تم الإكمال',
                text: 'تم إكمال الجلسة بنجاح',
                confirmButtonText: 'موافق'
            });
        }
    });
}

function cancelSession(id) {
    Swal.fire({
        title: 'إلغاء الجلسة',
        text: 'هل أنت متأكد من إلغاء هذه الجلسة؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، ألغ الجلسة',
        cancelButtonText: 'تراجع'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/sessions/${id}/cancel`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    sessionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الإلغاء',
                        text: 'تم إلغاء الجلسة بنجاح',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
}

function markNoShow(id) {
    $.ajax({
        url: `/sessions/${id}/no-show`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            sessionsTable.ajax.reload();
            Swal.fire({
                icon: 'info',
                title: 'تم التحديث',
                text: 'تم تسجيل عدم حضور المريض',
                confirmButtonText: 'موافق'
            });
        }
    });
}

function viewCalendar() {
    window.location.href = '{{ route("sessions.calendar") }}';
}
</script>
@endpush