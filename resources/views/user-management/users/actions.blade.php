<div class="btn-group" role="group">
    @can('manage users')
    <a href="{{ route('user-management.users.show', $user) }}" class="btn btn-sm btn-info" title="عرض">
        <i class="fas fa-eye"></i>
    </a>
    <a href="{{ route('user-management.users.edit', $user) }}" class="btn btn-sm btn-warning" title="تعديل">
        <i class="fas fa-edit"></i>
    </a>
    @if($user->id !== auth()->id())
    <button type="button" class="btn btn-sm btn-danger" title="حذف" onclick="deleteUser({{ $user->id }})">
        <i class="fas fa-trash"></i>
    </button>
    @endif
    @endcan
</div>