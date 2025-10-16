<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
        <i class="fas fa-cog"></i> إجراءات
    </button>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item" href="{{ route('patients.show', $patient) }}">
                <i class="fas fa-eye text-info"></i> عرض التفاصيل
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route('patients.edit', $patient) }}">
                <i class="fas fa-edit text-warning"></i> تعديل البيانات
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item" href="{{ route('patients.create-order', $patient) }}">
                <i class="fas fa-plus text-success"></i> إنشاء طلب جديد
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route('sessions.create', ['patient_id' => $patient->id]) }}">
                <i class="fas fa-calendar-plus text-primary"></i> حجز جلسة
            </a>
        </li>
        <li>
            <button type="button" class="dropdown-item btn-quick-actions" data-patient-id="{{ $patient->id }}">
                <i class="fas fa-bolt text-info"></i> إجراءات سريعة
            </button>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <button type="button" class="dropdown-item btn-delete text-danger" 
                    data-url="{{ route('patients.destroy', $patient) }}"
                    data-title="حذف المريض"
                    data-text="هل أنت متأكد من حذف المريض {{ $patient->name }}؟">
                <i class="fas fa-trash"></i> حذف المريض
            </button>
        </li>
    </ul>
</div>

<!-- Balance Badge -->
@php
    $patientService = app(\App\Services\PatientService::class);
    $balance = $patientService->getPatientBalance($patient->id) ?? 0;
@endphp
<span class="badge ms-2 {{ $balance > 0 ? 'bg-success' : ($balance < 0 ? 'bg-danger' : 'bg-secondary') }}">
    {{ number_format($balance, 2) }} ج.م
</span>