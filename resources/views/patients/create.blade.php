@extends('layouts.system.master')

@section('title', isset($patient) ? 'تعديل بيانات المريض' : 'إضافة مريض جديد')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus ml-2"></i>
                        {{ isset($patient) ? 'تعديل بيانات المريض' : 'إضافة مريض جديد' }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left ml-1"></i>
                            العودة للقائمة
                        </a>
                    </div>
                </div>
                
                <form action="{{ isset($patient) ? route('patients.update', $patient->id) : route('patients.store') }}" 
                      method="POST" id="patientForm">
                    @csrf
                    @if(isset($patient))
                        @method('PUT')
                    @endif
                    
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user ml-2"></i>
                                    البيانات الأساسية
                                </h5>
                                
                                <div class="form-group">
                                    <label for="name" class="required">الاسم الكامل</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ old('name', $patient->name ?? '') }}" 
                                           placeholder="أدخل الاسم الكامل" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="national_id">رقم الهوية</label>
                                    <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                                           id="national_id" name="national_id" 
                                           value="{{ old('national_id', $patient->national_id ?? '') }}" 
                                           placeholder="أدخل رقم الهوية">
                                    @error('national_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="birth_date">تاريخ الميلاد</label>
                                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                                   id="birth_date" name="birth_date" 
                                                   value="{{ old('birth_date', isset($patient) ? $patient->birth_date?->format('Y-m-d') : '') }}">
                                            @error('birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gender">الجنس</label>
                                            <select class="form-control @error('gender') is-invalid @enderror" 
                                                    id="gender" name="gender">
                                                <option value="">اختر الجنس</option>
                                                <option value="male" {{ old('gender', $patient->gender ?? '') == 'male' ? 'selected' : '' }}>ذكر</option>
                                                <option value="female" {{ old('gender', $patient->gender ?? '') == 'female' ? 'selected' : '' }}>أنثى</option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact Information -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-phone ml-2"></i>
                                    معلومات الاتصال
                                </h5>
                                
                                <div class="form-group">
                                    <label for="mobile_1" class="required">رقم الجوال الأول</label>
                                    <input type="text" class="form-control @error('mobile_1') is-invalid @enderror" 
                                           id="mobile_1" name="mobile_1" 
                                           value="{{ old('mobile_1', $patient->mobile_1 ?? '') }}" 
                                           placeholder="أدخل رقم الجوال الأول" required>
                                    @error('mobile_1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="mobile_2">رقم الجوال الثاني</label>
                                    <input type="text" class="form-control @error('mobile_2') is-invalid @enderror" 
                                           id="mobile_2" name="mobile_2" 
                                           value="{{ old('mobile_2', $patient->mobile_2 ?? '') }}" 
                                           placeholder="أدخل رقم الجوال الثاني (اختياري)">
                                    @error('mobile_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" 
                                           value="{{ old('email', $patient->email ?? '') }}" 
                                           placeholder="أدخل البريد الإلكتروني (اختياري)">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group">
                                    <label for="address">العنوان</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" name="address" rows="3" 
                                              placeholder="أدخل العنوان (اختياري)">{{ old('address', $patient->address ?? '') }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <!-- Referral Information -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user-friends ml-2"></i>
                                    معلومات الإحالة
                                </h5>
                                
                                <div class="form-group">
                                    <label for="referral_source">مصدر الإحالة</label>
                                    <select class="form-control select2 @error('referral_source') is-invalid @enderror" 
                                            id="referral_source" name="referral_source">
                                        <option value="">اختر مصدر الإحالة</option>
                                        <option value="doctor" {{ old('referral_source', $patient->referral_source ?? '') == 'doctor' ? 'selected' : '' }}>طبيب</option>
                                        <option value="patient" {{ old('referral_source', $patient->referral_source ?? '') == 'patient' ? 'selected' : '' }}>مريض</option>
                                        <option value="social_media" {{ old('referral_source', $patient->referral_source ?? '') == 'social_media' ? 'selected' : '' }}>وسائل التواصل الاجتماعي</option>
                                        <option value="advertisement" {{ old('referral_source', $patient->referral_source ?? '') == 'advertisement' ? 'selected' : '' }}>إعلان</option>
                                        <option value="website" {{ old('referral_source', $patient->referral_source ?? '') == 'website' ? 'selected' : '' }}>الموقع الإلكتروني</option>
                                        <option value="other" {{ old('referral_source', $patient->referral_source ?? '') == 'other' ? 'selected' : '' }}>أخرى</option>
                                    </select>
                                    @error('referral_source')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-group" id="referral_patient_group" style="display: none;">
                                    <label for="referral_patient_id">المريض المُحيل</label>
                                    <select class="form-control select2 @error('referral_patient_id') is-invalid @enderror" 
                                            id="referral_patient_id" name="referral_patient_id">
                                        <option value="">اختر المريض المُحيل</option>
                                        @if(isset($patients))
                                            @foreach($patients as $p)
                                                <option value="{{ $p->id }}" 
                                                        {{ old('referral_patient_id', $patient->referral_patient_id ?? '') == $p->id ? 'selected' : '' }}>
                                                    {{ $p->name }} - {{ $p->mobile_1 }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('referral_patient_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Additional Information -->
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-notes-medical ml-2"></i>
                                    معلومات إضافية
                                </h5>
                                
                                <div class="form-group">
                                    <label for="notes">ملاحظات</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="4" 
                                              placeholder="أدخل أي ملاحظات إضافية">{{ old('notes', $patient->notes ?? '') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save ml-1"></i>
                                    {{ isset($patient) ? 'تحديث البيانات' : 'حفظ المريض' }}
                                </button>
                                <a href="{{ route('patients.index') }}" class="btn btn-secondary mr-2">
                                    <i class="fas fa-times ml-1"></i>
                                    إلغاء
                                </a>
                            </div>
                            @if(isset($patient))
                            <div class="col-md-6 text-left">
                                <small class="text-muted">
                                    <i class="fas fa-clock ml-1"></i>
                                    تم التسجيل: {{ $patient->created_at->format('Y-m-d H:i') }}
                                    @if($patient->created_at != $patient->updated_at)
                                        | آخر تحديث: {{ $patient->updated_at->format('Y-m-d H:i') }}
                                    @endif
                                </small>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" rel="stylesheet" />
<style>
.required::after {
    content: " *";
    color: red;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.text-primary {
    color: #667eea !important;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-1px);
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.select2-container--bootstrap-5 .select2-selection {
    border-color: #ced4da;
}

.select2-container--bootstrap-5.select2-container--focus .select2-selection {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        dir: 'rtl',
        placeholder: 'اختر من القائمة',
        allowClear: true
    });
    
    // Handle referral source change
    $('#referral_source').on('change', function() {
        const value = $(this).val();
        const referralPatientGroup = $('#referral_patient_group');
        
        if (value === 'patient') {
            referralPatientGroup.show();
            $('#referral_patient_id').prop('required', true);
        } else {
            referralPatientGroup.hide();
            $('#referral_patient_id').prop('required', false).val('').trigger('change');
        }
    });
    
    // Trigger change on page load
    $('#referral_source').trigger('change');
    
    // Form validation
    $('#patientForm').on('submit', function(e) {
        let isValid = true;
        const requiredFields = ['name', 'mobile_1'];
        
        requiredFields.forEach(function(field) {
            const input = $('#' + field);
            if (!input.val().trim()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid');
            }
        });
        
        // Validate mobile numbers format
        const mobile1 = $('#mobile_1').val();
        const mobile2 = $('#mobile_2').val();
        const mobileRegex = /^[0-9+\-\s()]+$/;
        
        if (mobile1 && !mobileRegex.test(mobile1)) {
            $('#mobile_1').addClass('is-invalid');
            isValid = false;
        }
        
        if (mobile2 && !mobileRegex.test(mobile2)) {
            $('#mobile_2').addClass('is-invalid');
            isValid = false;
        }
        
        // Validate email format
        const email = $('#email').val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            $('#email').addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'خطأ في البيانات',
                text: 'يرجى التأكد من صحة البيانات المدخلة',
                confirmButtonText: 'موافق'
            });
        }
    });
    
    // Real-time validation
    $('.form-control').on('blur', function() {
        const field = $(this);
        const value = field.val().trim();
        
        if (field.prop('required') && !value) {
            field.addClass('is-invalid');
        } else {
            field.removeClass('is-invalid');
        }
    });
    
    // Format mobile numbers on input
    $('#mobile_1, #mobile_2').on('input', function() {
        let value = $(this).val().replace(/[^0-9+]/g, '');
        $(this).val(value);
    });
});
</script>
@endpush