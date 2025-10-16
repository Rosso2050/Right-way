@extends('layouts.system.master')

@section('title', 'عرض المستخدم')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">تفاصيل المستخدم: {{ $user->name }}</h4>
                    <div class="float-end">
                        <a href="{{ route('user-management.users.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                        @can('manage users')
                        <a href="{{ route('user-management.users.edit', $user) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-group mb-4">
                                <h5 class="text-primary border-bottom pb-2">المعلومات الأساسية</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>الاسم الكامل:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->name }}
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>البريد الإلكتروني:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->email }}
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success ms-2">
                                                <i class="fas fa-check"></i> مفعل
                                            </span>
                                        @else
                                            <span class="badge bg-warning ms-2">
                                                <i class="fas fa-exclamation-triangle"></i> غير مفعل
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($user->username)
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>اسم المستخدم:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->username }}
                                    </div>
                                </div>
                                @endif
                                
                                @if($user->phone)
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>رقم الهاتف:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->phone }}
                                    </div>
                                </div>
                                @endif
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>نوع المستخدم:</strong>
                                    </div>
                                    <div class="col-sm-8">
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
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-group mb-4">
                                <h5 class="text-primary border-bottom pb-2">الأدوار والصلاحيات</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>الأدوار:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @if($user->roles->count() > 0)
                                            @foreach($user->roles as $role)
                                                <span class="badge bg-primary me-1 mb-1">{{ $role->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">لا توجد أدوار محددة</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>الصلاحيات:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        @php
                                            $permissions = $user->getAllPermissions();
                                        @endphp
                                        @if($permissions->count() > 0)
                                            <div class="permissions-list" style="max-height: 200px; overflow-y: auto;">
                                                @foreach($permissions as $permission)
                                                    <span class="badge bg-secondary me-1 mb-1">{{ $permission->name }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">لا توجد صلاحيات محددة</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="info-group mb-4">
                                <h5 class="text-primary border-bottom pb-2">معلومات النظام</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>تاريخ الإنشاء:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->created_at->format('Y-m-d H:i:s') }}
                                        <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>آخر تحديث:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->updated_at->format('Y-m-d H:i:s') }}
                                        <small class="text-muted d-block">{{ $user->updated_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                
                                @if($user->email_verified_at)
                                <div class="row mb-3">
                                    <div class="col-sm-4">
                                        <strong>تاريخ تفعيل البريد:</strong>
                                    </div>
                                    <div class="col-sm-8">
                                        {{ $user->email_verified_at->format('Y-m-d H:i:s') }}
                                        <small class="text-muted d-block">{{ $user->email_verified_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @can('manage users')
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> تعديل المستخدم
                                </a>
                                @if($user->id !== auth()->id())
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash"></i> حذف المستخدم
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

@if($user->id !== auth()->id())
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من أنك تريد حذف المستخدم <strong>{{ $user->name }}</strong>؟</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> هذا الإجراء لا يمكن التراجع عنه!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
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

.permissions-list {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 10px;
    background: #fff;
}

.badge {
    font-size: 0.75em;
}
</style>
@endpush