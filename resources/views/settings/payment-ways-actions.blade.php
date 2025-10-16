<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="{{ $paymentWay->id }}" title="تعديل">
        <i class="fas fa-edit"></i>
    </button>
    
    <button type="button" class="btn btn-sm {{ $paymentWay->is_active ? 'btn-secondary' : 'btn-success' }} toggle-status" 
            data-id="{{ $paymentWay->id }}" 
            title="{{ $paymentWay->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}">
        <i class="fas {{ $paymentWay->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
    </button>
    
    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $paymentWay->id }}" title="حذف">
        <i class="fas fa-trash"></i>
    </button>
</div>