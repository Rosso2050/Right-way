<div class="btn-group" role="group">
    <a href="{{ route('referral-doctors.show', $doctor->id) }}" class="btn btn-info btn-sm" title="عرض">
        <i class="fas fa-eye"></i>
    </a>
    <a href="{{ route('referral-doctors.edit', $doctor->id) }}" class="btn btn-warning btn-sm" title="تعديل">
        <i class="fas fa-edit"></i>
    </a>
    <button type="button" class="btn btn-danger btn-sm" title="حذف" onclick="deleteReferralDoctor({{ $doctor->id }})">
        <i class="fas fa-trash"></i>
    </button>
</div>