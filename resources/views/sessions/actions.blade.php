<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-cogs"></i>
        الإجراءات
    </button>
    <div class="dropdown-menu dropdown-menu-right">
        <!-- View Session -->
        <a class="dropdown-item" href="javascript:void(0)" onclick="viewSession({{ $session->id }})">
            <i class="fas fa-eye text-info ml-2"></i>
            عرض التفاصيل
        </a>
        
        <!-- Edit Session -->
        @if(in_array($session->status, ['upcoming', 'confirmed']))
            <a class="dropdown-item" href="javascript:void(0)" onclick="editSession({{ $session->id }})">
                <i class="fas fa-edit text-warning ml-2"></i>
                تعديل الجلسة
            </a>
        @endif
        
        <div class="dropdown-divider"></div>
        
        <!-- Status Actions -->
        @if($session->status === 'upcoming')
            <a class="dropdown-item" href="javascript:void(0)" onclick="confirmSession({{ $session->id }})">
                <i class="fas fa-check text-success ml-2"></i>
                تأكيد الجلسة
            </a>
        @endif
        
        @if($session->status === 'confirmed')
            <a class="dropdown-item" href="javascript:void(0)" onclick="startSession({{ $session->id }})">
                <i class="fas fa-play text-primary ml-2"></i>
                بدء الجلسة
            </a>
        @endif
        
        @if($session->status === 'in_progress')
            <a class="dropdown-item" href="javascript:void(0)" onclick="completeSession({{ $session->id }})">
                <i class="fas fa-check-circle text-success ml-2"></i>
                إكمال الجلسة
            </a>
        @endif
        
        @if(in_array($session->status, ['upcoming', 'confirmed']))
            <div class="dropdown-divider"></div>
            
            <a class="dropdown-item" href="javascript:void(0)" onclick="rescheduleSession({{ $session->id }})">
                <i class="fas fa-calendar-alt text-info ml-2"></i>
                إعادة جدولة
            </a>
            
            <a class="dropdown-item" href="javascript:void(0)" onclick="cancelSession({{ $session->id }})">
                <i class="fas fa-times text-danger ml-2"></i>
                إلغاء الجلسة
            </a>
        @endif
        
        @if(in_array($session->status, ['confirmed', 'in_progress']) && $session->session_date <= now()->format('Y-m-d'))
            <a class="dropdown-item" href="javascript:void(0)" onclick="markNoShow({{ $session->id }})">
                <i class="fas fa-user-times text-secondary ml-2"></i>
                لم يحضر
            </a>
        @endif
        
        <!-- Quick Actions -->
        <div class="dropdown-divider"></div>
        
        <h6 class="dropdown-header">
            <i class="fas fa-bolt ml-2"></i>
            إجراءات سريعة
        </h6>
        
        <a class="dropdown-item" href="javascript:void(0)" onclick="viewPatient({{ $session->patient_id }})">
            <i class="fas fa-user text-info ml-2"></i>
            ملف المريض
        </a>
        
        <a class="dropdown-item" href="javascript:void(0)" onclick="createOrder({{ $session->patient_id }})">
            <i class="fas fa-shopping-cart text-success ml-2"></i>
            إنشاء طلب
        </a>
        
        <a class="dropdown-item" href="javascript:void(0)" onclick="addPayment({{ $session->patient_id }})">
            <i class="fas fa-money-bill text-primary ml-2"></i>
            إضافة دفعة
        </a>
        
        <a class="dropdown-item" href="javascript:void(0)" onclick="bookNewSession({{ $session->patient_id }})">
            <i class="fas fa-calendar-plus text-warning ml-2"></i>
            حجز جلسة جديدة
        </a>
        
        <!-- Medical History -->
        <a class="dropdown-item" href="javascript:void(0)" onclick="viewMedicalHistory({{ $session->patient_id }})">
            <i class="fas fa-file-medical text-secondary ml-2"></i>
            التاريخ الطبي
        </a>
        
        @if($session->status === 'completed')
            <div class="dropdown-divider"></div>
            
            <a class="dropdown-item" href="javascript:void(0)" onclick="printSessionReport({{ $session->id }})">
                <i class="fas fa-print text-dark ml-2"></i>
                طباعة التقرير
            </a>
        @endif
    </div>
</div>

<!-- Session Status Badge -->
<div class="mt-2">
    @php
        $statusClasses = [
            'upcoming' => 'badge-upcoming',
            'confirmed' => 'badge-confirmed', 
            'in_progress' => 'badge-in_progress',
            'completed' => 'badge-completed',
            'cancelled' => 'badge-cancelled',
            'no_show' => 'badge-no_show',
            'rescheduled' => 'badge-rescheduled'
        ];
        
        $statusNames = [
            'upcoming' => 'قادمة',
            'confirmed' => 'مؤكدة',
            'in_progress' => 'جارية', 
            'completed' => 'مكتملة',
            'cancelled' => 'ملغية',
            'no_show' => 'لم يحضر',
            'rescheduled' => 'مؤجلة'
        ];
        
        $badgeClass = $statusClasses[$session->status] ?? 'badge-secondary';
        $statusName = $statusNames[$session->status] ?? $session->status;
    @endphp
    
    <span class="badge {{ $badgeClass }}">
        {{ $statusName }}
    </span>
    
    @if($session->is_urgent)
        <span class="badge badge-danger mr-1">
            <i class="fas fa-exclamation-triangle"></i>
            عاجل
        </span>
    @endif
    
    @if($session->is_follow_up)
        <span class="badge badge-info mr-1">
            <i class="fas fa-redo"></i>
            متابعة
        </span>
    @endif
</div>

<script>
function rescheduleSession(id) {
    // This would open a modal for rescheduling
    Swal.fire({
        title: 'إعادة جدولة الجلسة',
        html: `
            <div class="form-group">
                <label for="new_date">التاريخ الجديد</label>
                <input type="date" id="new_date" class="form-control" min="${new Date().toISOString().split('T')[0]}">
            </div>
            <div class="form-group">
                <label for="new_time">الوقت الجديد</label>
                <select id="new_time" class="form-control">
                    <option value="">اختر الوقت</option>
                </select>
            </div>
            <div class="form-group">
                <label for="reschedule_reason">سبب إعادة الجدولة</label>
                <textarea id="reschedule_reason" class="form-control" rows="3" placeholder="اختياري"></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'إعادة جدولة',
        cancelButtonText: 'إلغاء',
        preConfirm: () => {
            const newDate = document.getElementById('new_date').value;
            const newTime = document.getElementById('new_time').value;
            const reason = document.getElementById('reschedule_reason').value;
            
            if (!newDate || !newTime) {
                Swal.showValidationMessage('يرجى اختيار التاريخ والوقت الجديد');
                return false;
            }
            
            return { newDate, newTime, reason };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/sessions/${id}/reschedule`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    new_date: result.value.newDate,
                    new_time: result.value.newTime,
                    reason: result.value.reason
                },
                success: function(response) {
                    sessionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: 'تم إعادة جدولة الجلسة بنجاح',
                        confirmButtonText: 'موافق'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء إعادة جدولة الجلسة',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
    
    // Load available times when date changes
    $(document).on('change', '#new_date', function() {
        const date = $(this).val();
        if (date) {
            $.ajax({
                url: '{{ route("sessions.available-slots") }}',
                method: 'GET',
                data: {
                    date: date,
                    doctor_id: {{ $session->doctor_id }},
                    duration: {{ $session->duration }},
                    exclude_session: id
                },
                success: function(data) {
                    const timeSelect = $('#new_time');
                    timeSelect.empty().append('<option value="">اختر الوقت</option>');
                    
                    if (data.slots && data.slots.length > 0) {
                        data.slots.forEach(function(slot) {
                            if (slot.available) {
                                timeSelect.append(`<option value="${slot.time}">${slot.time}</option>`);
                            }
                        });
                    }
                }
            });
        }
    });
}

function viewPatient(patientId) {
    window.location.href = `/patients/${patientId}`;
}

function createOrder(patientId) {
    window.location.href = `/patients/${patientId}/orders/create`;
}

function addPayment(patientId) {
    // This would open a payment modal
    window.location.href = `/patients/${patientId}/payments/create`;
}

function bookNewSession(patientId) {
    // Pre-fill the create session modal with this patient
    $('#createSessionModal').modal('show');
    $('#patient_id').val(patientId).trigger('change');
}

function viewMedicalHistory(patientId) {
    window.location.href = `/patients/${patientId}/medical-history`;
}

function printSessionReport(sessionId) {
    window.open(`/sessions/${sessionId}/report`, '_blank');
}
</script>