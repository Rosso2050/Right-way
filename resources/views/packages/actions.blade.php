<div class="btn-group" role="group">
    <a href="{{ route('packages.show', $package->id) }}" class="btn btn-info btn-sm" title="عرض">
        <i class="fas fa-eye"></i>
    </a>
    <a href="{{ route('packages.edit', $package->id) }}" class="btn btn-warning btn-sm" title="تعديل">
        <i class="fas fa-edit"></i>
    </a>
    <button type="button" class="btn btn-danger btn-sm" title="حذف" onclick="deletePackage({{ $package->id }})">
        <i class="fas fa-trash"></i>
    </button>
</div>