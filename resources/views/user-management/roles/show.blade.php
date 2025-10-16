@extends('layouts.system.master')

@section('title', 'عرض الدور')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">تفاصيل الدور: {{ $role->name }}</h4>
                    <div class="float-end">
                        <a href="{{ route('user-management.roles.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                        @can('manage roles')
                        <a href="{{ route('user-management.roles.edit', $role) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group mb-4">
                                <h5 class="text-primary border-bottom pb-2">معلومات الدور</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>اسم الدور:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary fs-6">{{ $role->name }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>نوع الحماية:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-info">{{ $role->guard_name }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>عدد الصلاحيات:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-success">{{ $role->permissions->count() }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>عدد المستخدمين:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-warning">{{ $role->users->count() }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>تاريخ الإنشاء:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $role->created_at->format('Y-m-d H:i:s') }}
                                        <small class="text-muted d-block">{{ $role->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>آخر تحديث:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $role->updated_at->format('Y-m-d H:i:s') }}
                                        <small class="text-muted d-block">{{ $role->updated_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-group mb-4">
                                <h5 class="text-primary border-bottom pb-2">المستخدمون المرتبطون بهذا الدور</h5>
                                
                                @if($role->users->count() > 0)
                                    <div class="users-list" style="max-height: 300px; overflow-y: auto;">
                                        @foreach($role->users as $user)
                                        <div class="user-item d-flex align-items-center mb-2 p-2 border rounded">
                                            <div class="user-avatar me-3">
                                                <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px; border-radius: 50%; font-weight: bold;">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div class="user-info flex-grow-1">
                                                <div class="user-name fw-bold">{{ $user->name }}</div>
                                                <div class="user-email text-muted small">{{ $user->email }}</div>
                                                <div class="user-type">
                                                    @switch($user->user_type)
                                                        @case('employee')
                                                            <span class="badge bg-info">موظف</span>
                                                            @break
                                                        @case('doctor')
                                                            <span class="badge bg-success">طبيب</span>
                                                            @break
                                                        @case('superadmin')
                                                            <span class="badge bg-danger">مدير عام</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">{{ $user->user_type }}</span>
                                                    @endswitch
                                                </div>
                                            </div>
                                            @can('manage users')
                                            <div class="user-actions">
                                                <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-primary" title="عرض المستخدم">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                            @endcan
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p>لا يوجد مستخدمون مرتبطون بهذا الدور</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="info-group">
                                <h5 class="text-primary border-bottom pb-2">الصلاحيات المرتبطة بهذا الدور</h5>
                                
                                @if($role->permissions->count() > 0)
                                    @php
                                        $groupedPermissions = $role->permissions->groupBy(function($permission) {
                                            $parts = explode(' ', $permission->name);
                                            return end($parts); // Get the last word as group
                                        });
                                    @endphp
                                    
                                    <div class="row">
                                        @foreach($groupedPermissions as $group => $groupPermissions)
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="permission-group">
                                                <h6 class="permission-group-title">
                                                    <i class="fas fa-folder-open text-primary"></i> 
                                                    {{ ucfirst($group) }}
                                                    <span class="badge bg-secondary ms-2">{{ $groupPermissions->count() }}</span>
                                                </h6>
                                                <div class="permission-list">
                                                    @foreach($groupPermissions as $permission)
                                                    <div class="permission-item">
                                                        <i class="fas fa-check-circle text-success me-2"></i>
                                                        {{ $permission->name }}
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-shield-alt fa-3x mb-3"></i>
                                        <p>لا توجد صلاحيات مرتبطة بهذا الدور</p>
                                        @can('manage roles')
                                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> إضافة صلاحيات
                                        </a>
                                        @endcan
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @can('manage roles')
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> تعديل الدور
                                </a>
                                @if($role->users->count() == 0)
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash"></i> حذف الدور
                                </button>
                                @else
                                <button type="button" class="btn btn-secondary" title="لا يمكن حذف دور مرتبط بمستخدمين" disabled>
                                    <i class="fas fa-trash"></i> حذف الدور
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

@if($role->users->count() == 0)
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من أنك تريد حذف الدور <strong>{{ $role->name }}</strong>؟</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> هذا الإجراء لا يمكن التراجع عنه!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.info-group {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.info-group h5 {
    margin-bottom: 15px;
    font-weight: 600;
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

.permission-item {
    padding: 4px 0;
    font-size: 0.9em;
}

.user-item {
    transition: all 0.2s ease;
}

.user-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.avatar-circle {
    font-size: 16px;
}

.badge {
    font-size: 0.75em;
}

.users-list {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 10px;
    background: #fff;
}
</style>
@endpush