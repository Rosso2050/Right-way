<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{ $allergy->id }}" title="تعديل">
        <i class="fas fa-edit"></i>
    </button>
    
    <button type="button" class="btn btn-sm {{ $allergy->is_active ? 'btn-secondary' : 'btn-success' }} toggle-status" 
            data-id="{{ $allergy->id }}" 
            title="{{ $allergy->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
        <i class="fas {{ $allergy->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
    </button>
    
    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $allergy->id }}" title="حذف">
        <i class="fas fa-trash"></i>
    </button>
</div>