<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{ $expenseType->id }}" title="تعديل">
        <i class="fas fa-edit"></i>
    </button>
    
    <button type="button" class="btn btn-sm {{ $expenseType->is_active ? 'btn-secondary' : 'btn-success' }} toggle-status" 
            data-id="{{ $expenseType->id }}" 
            title="{{ $expenseType->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
        <i class="fas {{ $expenseType->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
    </button>
    
    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $expenseType->id }}" title="حذف">
        <i class="fas fa-trash"></i>
    </button>
</div>