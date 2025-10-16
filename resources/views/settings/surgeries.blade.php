@extends('layouts.system.master')

@section('title', 'العمليات الجراحية')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة العمليات الجراحية</h4>
                    <button class="btn btn-primary float-right" id="addSurgeryBtn">
                        <i class="fas fa-plus"></i> إضافة عملية جراحية جديدة
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="surgeriesTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>الرقم</th>
                                    <th>اسم العملية</th>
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

<!-- Add/Edit Surgery Modal -->
<div class="modal fade" id="surgeryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="surgeryModalTitle">إضافة عملية جراحية جديدة</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="surgeryForm">
                <div class="modal-body">
                    <input type="hidden" id="surgeryId">
                    <div class="form-group">
                        <label for="title">اسم العملية <span class="text-danger">*</span></label>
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
    var table = $('#surgeriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("surgeries.data") }}',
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

    // Add Surgery
    $('#addSurgeryBtn').click(function() {
        $('#surgeryForm')[0].reset();
        $('#surgeryId').val('');
        $('#surgeryModalTitle').text('إضافة عملية جراحية جديدة');
        $('#surgeryModal').modal('show');
    });

    // Edit Surgery
    $(document).on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        $.get('{{ url("surgeries") }}/' + id + '/edit', function(data) {
            $('#surgeryId').val(data.id);
            $('#title').val(data.title);
            $('#is_active').val(data.is_active);
            $('#surgeryModalTitle').text('تعديل العملية الجراحية');
            $('#surgeryModal').modal('show');
        });
    });

    // Save Surgery
    $('#surgeryForm').submit(function(e) {
        e.preventDefault();
        var id = $('#surgeryId').val();
        var url = id ? '{{ url("surgeries") }}/' + id : '{{ route("surgeries.store") }}';
        var method = id ? 'PUT' : 'POST';
        
        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(response) {
                $('#surgeryModal').modal('hide');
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
        $.post('{{ url("surgeries") }}/' + id + '/toggle-status', {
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

    // Delete Surgery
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
                    url: '{{ url("surgeries") }}/' + id,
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