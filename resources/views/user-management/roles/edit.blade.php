@extends('layouts.system.master')

@section('title', 'تعديل الدور')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">تعديل الدور: {{ $role->name }}</h4>
                    <a href="{{ route('user-management.roles.index') }}" class="btn btn-secondary float-end">
                        <i class="fas fa-arrow-left"></i> العودة للقائمة
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('user-management.roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم الدور <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $role->name) }}" required 
                                           placeholder="مثال: مدير، موظف، طبيب">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">اسم الدور يجب أن يكون فريداً</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="guard_name" class="form-label">نوع الحماية</label>
                                    <select class="form-select @error('guard_name') is-invalid @enderror" 
                                            id="guard_name" name="guard_name">
                                        <option value="web" {{ old('guard_name', $role->guard_name) == 'web' ? 'selected' : '' }}>Web</option>
                                        <option value="api" {{ old('guard_name', $role->guard_name) == 'api' ? 'selected' : '' }}>API</option>
                                    </select>
                                    @error('guard_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">اختر "Web" للمستخدمين العاديين</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">الصلاحيات <span class="text-danger">*</span></label>
                                    @error('permissions')
                                        <div class="text-danger mb-2">{{ $message }}</div>
                                    @enderror
                                    
                                    <div class="permissions-container">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select-all">
                                                <label class="form-check-label fw-bold" for="select-all">
                                                    تحديد الكل / إلغاء تحديد الكل
                                                </label>
                                            </div>
                                        </div>
                                        
                                        @php
                                            $groupedPermissions = $permissions->groupBy(function($permission) {
                                                $parts = explode(' ', $permission->name);
                                                return end($parts); // Get the last word as group
                                            });
                                            $rolePermissionIds = old('permissions', $role->permissions->pluck('id')->toArray());
                                        @endphp
                                        
                                        <div class="row">
                                            @foreach($groupedPermissions as $group => $groupPermissions)
                                            <div class="col-md-6 col-lg-4 mb-4">
                                                <div class="permission-group">
                                                    <h6 class="permission-group-title">
                                                        <i class="fas fa-folder-open"></i> 
                                                        {{ ucfirst($group) }}
                                                        <small class="text-muted">({{ $groupPermissions->count() }})</small>
                                                    </h6>
                                                    <div class="permission-group-content">
                                                        @foreach($groupPermissions as $permission)
                                                        <div class="form-check">
                                                            <input class="form-check-input permission-checkbox" 
                                                                   type="checkbox" 
                                                                   name="permissions[]" 
                                                                   value="{{ $permission->id }}" 
                                                                   id="permission_{{ $permission->id }}"
                                                                   {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>ملاحظة:</strong> هذا الدور مرتبط بـ <strong>{{ $role->users->count() }}</strong> مستخدم.
                                    تغيير الصلاحيات سيؤثر على جميع المستخدمين المرتبطين بهذا الدور.
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> حفظ التغييرات
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Select/Deselect all permissions
    $('#select-all').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.permission-checkbox').prop('checked', isChecked);
        updateSelectedCount();
        highlightChanges();
    });
    
    // Update select-all checkbox when individual permissions change
    $('.permission-checkbox').on('change', function() {
        const totalPermissions = $('.permission-checkbox').length;
        const checkedPermissions = $('.permission-checkbox:checked').length;
        
        if (checkedPermissions === totalPermissions) {
            $('#select-all').prop('checked', true).prop('indeterminate', false);
        } else if (checkedPermissions === 0) {
            $('#select-all').prop('checked', false).prop('indeterminate', false);
        } else {
            $('#select-all').prop('checked', false).prop('indeterminate', true);
        }
        
        updateSelectedCount();
        highlightChanges();
    });
    
    // Store original permissions for change detection
    const originalPermissions = [];
    $('.permission-checkbox:checked').each(function() {
        originalPermissions.push($(this).val());
    });
    
    // Update selected permissions count
    function updateSelectedCount() {
        const checkedCount = $('.permission-checkbox:checked').length;
        const totalCount = $('.permission-checkbox').length;
        
        if (!$('#selected-count').length) {
            $('.permissions-container').prepend(`
                <div id="selected-count" class="alert alert-info mb-3">
                    <i class="fas fa-info-circle"></i> 
                    تم تحديد <strong><span id="count">${checkedCount}</span></strong> من أصل <strong>${totalCount}</strong> صلاحية
                </div>
            `);
        } else {
            $('#count').text(checkedCount);
        }
        
        if (checkedCount === 0) {
            $('#selected-count').removeClass('alert-info alert-success').addClass('alert-warning');
        } else if (checkedCount === totalCount) {
            $('#selected-count').removeClass('alert-info alert-warning').addClass('alert-success');
        } else {
            $('#selected-count').removeClass('alert-warning alert-success').addClass('alert-info');
        }
    }
    
    // Highlight changes from original
    function highlightChanges() {
        const currentPermissions = [];
        $('.permission-checkbox:checked').each(function() {
            currentPermissions.push($(this).val());
        });
        
        const hasChanges = JSON.stringify(originalPermissions.sort()) !== JSON.stringify(currentPermissions.sort());
        
        if (hasChanges) {
            if (!$('#changes-alert').length) {
                $('#selected-count').after(`
                    <div id="changes-alert" class="alert alert-warning mb-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>تنبيه:</strong> تم إجراء تغييرات على الصلاحيات. لا تنس حفظ التغييرات.
                    </div>
                `);
            }
        } else {
            $('#changes-alert').remove();
        }
    }
    
    // Initialize count and check for initial state
    updateSelectedCount();
    
    // Update select-all initial state
    const totalPermissions = $('.permission-checkbox').length;
    const checkedPermissions = $('.permission-checkbox:checked').length;
    
    if (checkedPermissions === totalPermissions) {
        $('#select-all').prop('checked', true);
    } else if (checkedPermissions > 0) {
        $('#select-all').prop('indeterminate', true);
    }
});
</script>
@endpush

@push('styles')
<style>
.permissions-container {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
}

.permission-group {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 15px;
    height: 100%;
}

.permission-group-title {
    color: #495057;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 8px;
    margin-bottom: 12px;
    font-weight: 600;
}

.permission-group-content {
    max-height: 200px;
    overflow-y: auto;
}

.permission-group-content .form-check {
    margin-bottom: 8px;
}

.permission-group-content .form-check:last-child {
    margin-bottom: 0;
}

.form-check-input:indeterminate {
    background-color: #6c757d;
    border-color: #6c757d;
}

#changes-alert {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endpush