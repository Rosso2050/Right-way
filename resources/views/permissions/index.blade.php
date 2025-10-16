@extends('layouts.system.master')

@section('title', 'عرض الصلاحيات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">جميع الصلاحيات المتاحة</h4>
                    <div class="float-end">
                        <span class="badge bg-info fs-6">إجمالي الصلاحيات: {{ $permissions->count() }}</span>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="searchPermissions" placeholder="البحث في الصلاحيات...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" id="filterByGroup">
                                <option value="">جميع المجموعات</option>
                                @php
                                    $groups = $permissions->groupBy(function($permission) {
                                        $parts = explode(' ', $permission->name);
                                        return end($parts);
                                    })->keys();
                                @endphp
                                @foreach($groups as $group)
                                    <option value="{{ $group }}">{{ ucfirst($group) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    @php
                        $groupedPermissions = $permissions->groupBy(function($permission) {
                            $parts = explode(' ', $permission->name);
                            return end($parts); // Get the last word as group
                        });
                    @endphp
                    
                    <div class="row" id="permissionsContainer">
                        @foreach($groupedPermissions as $group => $groupPermissions)
                        <div class="col-md-6 col-lg-4 mb-4 permission-group-card" data-group="{{ $group }}">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-folder-open me-2"></i>
                                        {{ ucfirst($group) }}
                                        <span class="badge bg-light text-dark ms-2">{{ $groupPermissions->count() }}</span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="permissions-list" style="max-height: 300px; overflow-y: auto;">
                                        @foreach($groupPermissions as $permission)
                                        <div class="permission-item d-flex align-items-center mb-2 p-2 border rounded" data-permission="{{ strtolower($permission->name) }}">
                                            <div class="permission-icon me-3">
                                                <i class="fas fa-shield-alt text-success"></i>
                                            </div>
                                            <div class="permission-info flex-grow-1">
                                                <div class="permission-name fw-bold">{{ $permission->name }}</div>
                                                <div class="permission-guard text-muted small">
                                                    Guard: {{ $permission->guard_name }}
                                                </div>
                                                <div class="permission-meta text-muted small">
                                                    ID: {{ $permission->id }} | 
                                                    تاريخ الإنشاء: {{ $permission->created_at->format('Y-m-d') }}
                                                </div>
                                            </div>
                                            <div class="permission-usage">
                                                @php
                                                    $rolesCount = $permission->roles->count();
                                                    $usersCount = \App\Models\User::permission($permission->name)->count();
                                                @endphp
                                                <div class="text-center">
                                                    <div class="small text-muted">الأدوار</div>
                                                    <span class="badge bg-info">{{ $rolesCount }}</span>
                                                </div>
                                                <div class="text-center mt-1">
                                                    <div class="small text-muted">المستخدمون</div>
                                                    <span class="badge bg-warning">{{ $usersCount }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="card-footer bg-light">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        {{ $groupPermissions->count() }} صلاحية في هذه المجموعة
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div id="noResults" class="text-center py-5" style="display: none;">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">لا توجد نتائج</h5>
                        <p class="text-muted">لم يتم العثور على صلاحيات تطابق البحث</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title">إجمالي الصلاحيات</h6>
                            <h3 class="mb-0">{{ $permissions->count() }}</h3>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title">المجموعات</h6>
                            <h3 class="mb-0">{{ $groups->count() }}</h3>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-folder fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title">الأدوار النشطة</h6>
                            <h3 class="mb-0">{{ \Spatie\Permission\Models\Role::count() }}</h3>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-user-tag fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="card-title">المستخدمون</h6>
                            <h3 class="mb-0">{{ \App\Models\User::count() }}</h3>
                        </div>
                        <div class="card-icon">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchPermissions').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        filterPermissions();
    });
    
    // Group filter functionality
    $('#filterByGroup').on('change', function() {
        filterPermissions();
    });
    
    function filterPermissions() {
        const searchTerm = $('#searchPermissions').val().toLowerCase();
        const selectedGroup = $('#filterByGroup').val();
        let visibleCount = 0;
        
        $('.permission-group-card').each(function() {
            const $groupCard = $(this);
            const groupName = $groupCard.data('group');
            let groupHasVisibleItems = false;
            
            // Check if group matches filter
            const groupMatches = !selectedGroup || groupName === selectedGroup;
            
            if (groupMatches) {
                // Check individual permissions within the group
                $groupCard.find('.permission-item').each(function() {
                    const $permissionItem = $(this);
                    const permissionName = $permissionItem.data('permission');
                    
                    const matchesSearch = !searchTerm || permissionName.includes(searchTerm);
                    
                    if (matchesSearch) {
                        $permissionItem.show();
                        groupHasVisibleItems = true;
                    } else {
                        $permissionItem.hide();
                    }
                });
            }
            
            if (groupMatches && groupHasVisibleItems) {
                $groupCard.show();
                visibleCount++;
            } else {
                $groupCard.hide();
            }
        });
        
        // Show/hide no results message
        if (visibleCount === 0) {
            $('#noResults').show();
        } else {
            $('#noResults').hide();
        }
    }
    
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
    
    // Add hover effects to permission items
    $('.permission-item').hover(
        function() {
            $(this).addClass('bg-light');
        },
        function() {
            $(this).removeClass('bg-light');
        }
    );
});
</script>
@endpush

@push('styles')
<style>
.permission-item {
    transition: all 0.2s ease;
    cursor: pointer;
}

.permission-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card {
    transition: all 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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

.card-icon {
    opacity: 0.7;
}

.permission-usage {
    min-width: 60px;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #ced4da;
}

#searchPermissions:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

#filterByGroup:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
</style>
@endpush