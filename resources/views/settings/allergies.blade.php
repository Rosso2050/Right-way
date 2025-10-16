@extends('layouts.system.master')

@section('title', 'الحساسيات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة الحساسيات</h4>
                    <button class="btn btn-primary float-right" id="addAllergyBtn">
                        <i class="fas fa-plus"></i> إضافة حساسية جديدة
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="allergiesTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>الرقم</th>
                                    <th>نوع الحساسية</th>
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

<!-- Add/Edit Modal -->
<div class="modal fade" id="allergyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">إضافة حساسية جديدة</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="allergyForm">
                <div class="modal-body">
                    <input type="hidden" id="allergyId" name="id">
                    <div class="form-group">
                        <label for="title">نوع الحساسية <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" checked>
                            <label class="custom-control-label" for="is_active">نشط</label>
                        </div>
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
    var table = $('#allergiesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("allergies.data") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json'
        }
    });

    // Add new allergy
    $('#addAllergyBtn').click(function() {
        $('#allergyForm')[0].reset();
        $('#allergyId').val('');
        $('#modalTitle').text('إضافة حساسية جديدة');
        $('#is_active').prop('checked', true);
        $('#allergyModal').modal('show');
    });

    // Edit allergy
    $(document).on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        $.get('{{ url("allergies") }}/' + id + '/edit', function(data) {
            $('#allergyId').val(data.id);
            $('#title').val(data.title);
            $('#is_active').prop('checked', data.is_active == 1);
            $('#modalTitle').text('تعديل الحساسية');
            $('#allergyModal').modal('show');
        });
    });

    // Save allergy
    $('#allergyForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var id = $('#allergyId').val();
        var url = id ? '{{ url("allergies") }}/' + id : '{{ route("allergies.store") }}';
        var method = id ? 'PUT' : 'POST';
        
        if (id) {
            formData += '&_method=PUT';
        }
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                $('#allergyModal').modal('hide');
                table.ajax.reload();
                Swal.fire({
                    icon: 'success',
                    title: 'نجح!',
                    text: response.message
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

    // Delete allergy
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
                    url: '{{ url("allergies") }}/' + id,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الحذف!',
                            text: response.message
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ!',
                            text: xhr.responseJSON.message
                        });
                    }
                });
            }
        });
    });

    // Toggle status
    $(document).on('click', '.toggle-status', function() {
        var id = $(this).data('id');
        $.ajax({
            url: '{{ url("allergies") }}/' + id + '/toggle-status',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                table.ajax.reload();
                Swal.fire({
                    icon: 'success',
                    title: 'نجح!',
                    text: response.message
                });
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: xhr.responseJSON.message
                });
            }
        });
    });
});
</script>
@endpush