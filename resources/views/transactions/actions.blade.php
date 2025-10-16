<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-cogs"></i>
        الإجراءات
    </button>
    <div class="dropdown-menu dropdown-menu-right">
        <!-- View Transaction -->
        <a class="dropdown-item" href="javascript:void(0)" onclick="viewTransaction({{ $transaction->id }})">
            <i class="fas fa-eye text-info ml-2"></i>
            عرض التفاصيل
        </a>

        <!-- Edit Transaction -->
        @if($transaction->can_be_edited)
            <a class="dropdown-item" href="javascript:void(0)" onclick="editTransaction({{ $transaction->id }})">
                <i class="fas fa-edit text-warning ml-2"></i>
                تعديل المعاملة
            </a>
        @endif

        <!-- Print Receipt -->
        <a class="dropdown-item" href="javascript:void(0)" onclick="printReceipt({{ $transaction->id }})">
            <i class="fas fa-print text-dark ml-2"></i>
            طباعة الإيصال
        </a>

        <div class="dropdown-divider"></div>

        <!-- Transaction Type Specific Actions -->
        @if($transaction->type === 'payment' && $transaction->patient_id)
            <h6 class="dropdown-header">
                <i class="fas fa-user ml-2"></i>
                إجراءات المريض
            </h6>

            <a class="dropdown-item" href="javascript:void(0)" onclick="viewPatient({{ $transaction->patient_id }})">
                <i class="fas fa-user text-info ml-2"></i>
                ملف المريض
            </a>

            <a class="dropdown-item" href="javascript:void(0)" onclick="viewPatientBalance({{ $transaction->patient_id }})">
                <i class="fas fa-balance-scale text-primary ml-2"></i>
                رصيد المريض
            </a>

            <a class="dropdown-item" href="javascript:void(0)" onclick="createOrder({{ $transaction->patient_id }})">
                <i class="fas fa-shopping-cart text-success ml-2"></i>
                إنشاء طلب جديد
            </a>

            <a class="dropdown-item" href="javascript:void(0)" onclick="bookSession({{ $transaction->patient_id }})">
                <i class="fas fa-calendar-plus text-warning ml-2"></i>
                حجز جلسة
            </a>
        @endif

        @if($transaction->type === 'refund' && $transaction->patient_id)
            <div class="dropdown-divider"></div>

            <a class="dropdown-item" href="javascript:void(0)" onclick="viewOriginalTransaction({{ $transaction->reference_id }})">
                <i class="fas fa-link text-info ml-2"></i>
                المعاملة الأصلية
            </a>
        @endif

        @if(in_array($transaction->type, ['expense', 'salary', 'commission']))
            <div class="dropdown-divider"></div>

            <h6 class="dropdown-header">
                <i class="fas fa-money-bill ml-2"></i>
                إجراءات مالية
            </h6>

            @if($transaction->type === 'commission' && $transaction->referral_doctor_id)
                <a class="dropdown-item" href="javascript:void(0)" onclick="viewReferralDoctor({{ $transaction->referral_doctor_id }})">
                    <i class="fas fa-user-md text-info ml-2"></i>
                    الطبيب المحيل
                </a>
            @endif

            @if($transaction->to_user_id)
                <a class="dropdown-item" href="javascript:void(0)" onclick="viewUser({{ $transaction->to_user_id }})">
                    <i class="fas fa-user text-info ml-2"></i>
                    المستفيد
                </a>
            @endif
        @endif

        <!-- Reversal Actions -->
        @if($transaction->can_be_reversed)
            <div class="dropdown-divider"></div>

            @if($transaction->type === 'payment')
                <a class="dropdown-item" href="javascript:void(0)" onclick="refundTransaction({{ $transaction->id }})">
                    <i class="fas fa-undo text-warning ml-2"></i>
                    استرداد المبلغ
                </a>
            @endif

            <a class="dropdown-item" href="javascript:void(0)" onclick="reverseTransaction({{ $transaction->id }})">
                <i class="fas fa-times text-danger ml-2"></i>
                عكس المعاملة
            </a>
        @endif

        <!-- Delete Transaction -->
        @if($transaction->can_be_deleted)
            <div class="dropdown-divider"></div>

            <a class="dropdown-item" href="javascript:void(0)" onclick="deleteTransaction({{ $transaction->id }})">
                <i class="fas fa-trash text-danger ml-2"></i>
                حذف المعاملة
            </a>
        @endif

        <!-- Additional Actions -->
        <div class="dropdown-divider"></div>

        <a class="dropdown-item" href="javascript:void(0)" onclick="duplicateTransaction({{ $transaction->id }})">
            <i class="fas fa-copy text-secondary ml-2"></i>
            تكرار المعاملة
        </a>

        <a class="dropdown-item" href="javascript:void(0)" onclick="addNote({{ $transaction->id }})">
            <i class="fas fa-sticky-note text-info ml-2"></i>
            إضافة ملاحظة
        </a>
    </div>
</div>

<!-- Transaction Type Badge -->
<div class="mt-2">
    @php
        $typeClasses = [
            'payment' => 'badge-success',
            'refund' => 'badge-warning',
            'expense' => 'badge-danger',
            'salary' => 'badge-info',
            'commission' => 'badge-primary',
            'adjustment' => 'badge-secondary'
        ];

        $typeNames = [
            'payment' => 'دفعة',
            'refund' => 'استرداد',
            'expense' => 'مصروف',
            'salary' => 'راتب',
            'commission' => 'عمولة',
            'adjustment' => 'تعديل'
        ];

        $badgeClass = $typeClasses[$transaction->type] ?? 'badge-secondary';
        $typeName = $typeNames[$transaction->type] ?? $transaction->type;
    @endphp

    <span class="badge {{ $badgeClass }}">
        {{ $typeName }}
    </span>

    @if($transaction->is_recurring)
        <span class="badge badge-info mr-1">
            <i class="fas fa-repeat"></i>
            متكررة
        </span>
    @endif

    @if($transaction->is_reversed)
        <span class="badge badge-danger mr-1">
            <i class="fas fa-times"></i>
            معكوسة
        </span>
    @endif

    @if($transaction->payment_method)
        <span class="badge badge-light mr-1">
            {{ $transaction->paymentWay->name ?? $transaction->payment_method }}
        </span>
    @endif
</div>

<script>
function viewTransaction(id) {
    window.location.href = `/transactions/${id}`;
}

function editTransaction(id) {
    // Open edit modal or redirect to edit page
    window.location.href = `/transactions/${id}/edit`;
}

function printReceipt(id) {
    window.open(`/transactions/${id}/receipt`, '_blank');
}

function viewPatient(patientId) {
    window.location.href = `/patients/${patientId}`;
}

function viewPatientBalance(patientId) {
    // Open patient balance modal or page
    $.ajax({
        url: `/patients/${patientId}/balance`,
        method: 'GET',
        success: function(data) {
            Swal.fire({
                title: 'رصيد المريض',
                html: `
                    <div class="text-right">
                        <p><strong>اسم المريض:</strong> ${data.patient_name}</p>
                        <p><strong>إجمالي المبالغ المدفوعة:</strong> ${data.total_paid} جنيه</p>
                        <p><strong>إجمالي المطلوب:</strong> ${data.total_required} جنيه</p>
                        <p><strong>الرصيد المتبقي:</strong> <span class="${data.remaining_balance > 0 ? 'text-danger' : 'text-success'}">${data.remaining_balance} جنيه</span></p>
                    </div>
                `,
                confirmButtonText: 'موافق'
            });
        }
    });
}

function createOrder(patientId) {
    window.location.href = `/patients/${patientId}/orders/create`;
}

function bookSession(patientId) {
    // Pre-fill the create session modal with this patient
    $('#createSessionModal').modal('show');
    $('#patient_id').val(patientId).trigger('change');
}

function viewOriginalTransaction(transactionId) {
    if (transactionId) {
        window.location.href = `/transactions/${transactionId}`;
    }
}

function viewReferralDoctor(doctorId) {
    window.location.href = `/referral-doctors/${doctorId}`;
}

function viewUser(userId) {
    window.location.href = `/users/${userId}`;
}

function refundTransaction(id) {
    Swal.fire({
        title: 'استرداد المبلغ',
        html: `
            <div class="form-group text-right">
                <label for="refund_amount">مبلغ الاسترداد</label>
                <input type="number" id="refund_amount" class="form-control" step="0.01" min="0">
            </div>
            <div class="form-group text-right">
                <label for="refund_reason">سبب الاسترداد</label>
                <textarea id="refund_reason" class="form-control" rows="3" placeholder="اختياري"></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'استرداد',
        cancelButtonText: 'إلغاء',
        preConfirm: () => {
            const amount = document.getElementById('refund_amount').value;
            const reason = document.getElementById('refund_reason').value;

            if (!amount || amount <= 0) {
                Swal.showValidationMessage('يرجى إدخال مبلغ صحيح');
                return false;
            }

            return { amount, reason };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/transactions/${id}/refund`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    amount: result.value.amount,
                    reason: result.value.reason
                },
                success: function(response) {
                    transactionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: 'تم استرداد المبلغ بنجاح',
                        confirmButtonText: 'موافق'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء استرداد المبلغ',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
}

function reverseTransaction(id) {
    Swal.fire({
        title: 'عكس المعاملة',
        text: 'هل أنت متأكد من عكس هذه المعاملة؟ هذا الإجراء لا يمكن التراجع عنه.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، اعكس المعاملة',
        cancelButtonText: 'تراجع'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/transactions/${id}/reverse`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    transactionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: 'تم عكس المعاملة بنجاح',
                        confirmButtonText: 'موافق'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء عكس المعاملة',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
}

function deleteTransaction(id) {
    Swal.fire({
        title: 'حذف المعاملة',
        text: 'هل أنت متأكد من حذف هذه المعاملة؟ هذا الإجراء لا يمكن التراجع عنه.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، احذف المعاملة',
        cancelButtonText: 'تراجع'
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
                error: function(xhr) {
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

function duplicateTransaction(id) {
    $.ajax({
        url: `/transactions/${id}/duplicate`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            transactionsTable.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'تم بنجاح',
                text: 'تم تكرار المعاملة بنجاح',
                confirmButtonText: 'موافق'
            });
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء تكرار المعاملة',
                confirmButtonText: 'موافق'
            });
        }
    });
}

function addNote(id) {
    Swal.fire({
        title: 'إضافة ملاحظة',
        html: `
            <div class="form-group text-right">
                <label for="transaction_note">الملاحظة</label>
                <textarea id="transaction_note" class="form-control" rows="4" placeholder="أدخل الملاحظة هنا..."></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'حفظ',
        cancelButtonText: 'إلغاء',
        preConfirm: () => {
            const note = document.getElementById('transaction_note').value;

            if (!note.trim()) {
                Swal.showValidationMessage('يرجى إدخال الملاحظة');
                return false;
            }

            return { note };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/transactions/${id}/note`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    note: result.value.note
                },
                success: function(response) {
                    transactionsTable.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: 'تم حفظ الملاحظة بنجاح',
                        confirmButtonText: 'موافق'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ أثناء حفظ الملاحظة',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }
    });
}
</script>
