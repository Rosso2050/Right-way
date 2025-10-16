<div class="btn-group" role="group">
    @can('view services')
    <a href="{{ route('services.show', $service) }}" class="btn btn-info btn-sm" title="عرض">
        <i class="fas fa-eye"></i>
    </a>
    @endcan
    
    @can('edit services')
    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-sm" title="تعديل">
        <i class="fas fa-edit"></i>
    </a>
    @endcan
    
    @can('delete services')
    <button type="button" class="btn btn-danger btn-sm" onclick="deleteService({{ $service->id }})" title="حذف">
        <i class="fas fa-trash"></i>
    </button>
    @endcan
</div>

@push('scripts')
<script>
function deleteService(id) {
    if (confirm('هل أنت متأكد من حذف هذه الخدمة؟')) {
        $.ajax({
            url: '/services/' + id,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#servicesTable').DataTable().ajax.reload();
                    alert(response.message);
                }
            },
            error: function() {
                alert('حدث خطأ أثناء حذف الخدمة');
            }
        });
    }
}
</script>
@endpush