@extends('layouts.system.master')

@section('title', 'إدارة الصلاحيات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة الصلاحيات</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @foreach($permissions as $group => $groupPermissions)
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-key"></i> صلاحيات {{ ucfirst($group) }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($groupPermissions as $permission)
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <div class="permission-item p-2 border rounded">
                                        <i class="fas fa-shield-alt text-primary"></i>
                                        <strong>{{ $permission->name }}</strong>
                                        <br>
                                        <small class="text-muted">ID: {{ $permission->id }}</small>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($permissions->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد صلاحيات محددة</h5>
                        <p class="text-muted">لم يتم العثور على أي صلاحيات في النظام</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.permission-item {
    transition: all 0.3s ease;
}

.permission-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
}
</style>
@endpush