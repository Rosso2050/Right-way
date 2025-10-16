<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-outline-primary edit-btn" 
            data-id="{{ $serviceType->id }}" 
            title="تعديل">
        <i class="fas fa-edit"></i>
    </button>
    
    <button type="button" class="btn btn-sm btn-outline-{{ $serviceType->is_active ? 'warning' : 'success' }} toggle-status-btn" 
            data-id="{{ $serviceType->id }}" 
            data-status="{{ $serviceType->is_active }}" 
            title="{{ $serviceType->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
        <i class="fas fa-{{ $serviceType->is_active ? 'eye-slash' : 'eye' }}"></i>
    </button>
    
    <button type="button" class="btn btn-sm btn-outline-danger delete-btn" 
            data-id="{{ $serviceType->id }}" 
            data-title="{{ $serviceType->title }}" 
            title="حذف">
        <i class="fas fa-trash"></i>
    </button>
</div>