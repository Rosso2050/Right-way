@extends('layouts.system.master')

@section('title', 'الأمراض المزمنة')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة الأمراض المزمنة</h4>
                    <button class="btn btn-primary float-right" id="addChronicDiseaseBtn">
                        <i class="fas fa-plus"></i> إضافة مرض مزمن جديد
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="chronicDiseasesTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>الرقم</th>
                                    <th>اسم المرض</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Chronic Disease Modal -->
<div class="modal fade" id="chronicDiseaseModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="chronicDiseaseModalTitle">إضافة مرض مزمن جديد</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="chronicDiseaseForm">
                <div class="modal-body">
                    <input type="hidden" id="chronicDiseaseId">
                    <div class="form-group">
                        <label for="title">اسم المرض <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="is_active">الحالة</label>
                        <select class="form-control" id="is_active" name="is_active">
                            <option value="1">نشط</option>
                            <option value="0">غير نشط</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#chronicDiseasesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("chronic-diseases.data") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'status', name: 'is_active' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json'
        }
    });

    // Add Chronic Disease
    $('#addChronicDiseaseBtn').click(function() {
        $('#chronicDiseaseForm')[0].reset();
        $('#chronicDiseaseId').val('');
        $('#chronicDiseaseModalTitle').text('إضافة مرض مزمن جديد');
        $('#chronicDiseaseModal').modal('show');
    });

    // Edit Chronic Disease
    $(document).on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        $.get('{{ url("chronic-diseases") }}/' + id + '/edit', function(data) {
            $('#chronicDiseaseId').val(data.id);
            $('#title').val(data.title);
            $('#is_active').val(data.is_active);
            $('#chronicDiseaseModalTitle').text('تعديل المرض المزمن');
            $('#chronicDiseaseModal').modal('show');
        });
    });

    // Save Chronic Disease
    $('#chronicDiseaseForm').submit(function(e) {
        e.preventDefault();
        var id = $('#chronicDiseaseId').val();
        var url = id ? '{{ url("chronic-diseases") }}/' + id : '{{ route("chronic-diseases.store") }}';
        var method = id ? 'PUT' : 'POST';
        
        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(response) {
                $('#chronicDiseaseModal').modal('hide');
                table.ajax.reload();
                Swal.fire({
                    icon: 'success',
                    title: 'نجح!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                var errors = xhr.responseJSON.errors;
                var errorMessage = '';
                $.each(errors, function(key, value) {
                    errorMessage += value[0] + '\n';
                });
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: errorMessage
                });
            }
        });
    });

    // Toggle Status
    $(document).on('click', '.toggle-status', function() {
        var id = $(this).data('id');
        $.post('{{ url("chronic-diseases") }}/' + id + '/toggle-status', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            table.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: 'نجح!',
                text: response.message,
                timer: 2000,
                showConfirmButton: false
            });
        });
    });

    // Delete Chronic Disease
    $(document).on('click', '.delete-btn', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: 'لن تتمكن من التراجع عن هذا!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، احذف!',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("chronic-diseases") }}/' + id,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الحذف!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ!',
                            text: xhr.responseJSON.message || 'حدث خطأ أثناء الحذف'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush