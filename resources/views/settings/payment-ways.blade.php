@extends('layouts.system.master')

@section('title', 'طرق الدفع')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة طرق الدفع</h4>
                    <button class="btn btn-primary float-right" id="addPaymentWayBtn">
                        <i class="fas fa-plus"></i> إضافة طريقة دفع جديدة
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                                    <h5>نقداً</h5>
                                    <p>الدفع النقدي المباشر</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-credit-card fa-3x mb-3"></i>
                                    <h5>بطاقة ائتمان</h5>
                                    <p>الدفع بالبطاقة الائتمانية</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-mobile-alt fa-3x mb-3"></i>
                                    <h5>تحويل بنكي</h5>
                                    <p>التحويل البنكي الإلكتروني</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive mt-4">
                        <table id="paymentWaysTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>الرقم</th>
                                    <th>طريقة الدفع</th>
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
<div class="modal fade" id="paymentWayModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">إضافة طريقة دفع جديدة</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="paymentWayForm">
                <div class="modal-body">
                    <input type="hidden" id="paymentWayId" name="id">
                    <div class="form-group">
                        <label for="title">طريقة الدفع <span class="text-danger">*</span></label>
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
    var table = $('#paymentWaysTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("payment-ways.data") }}',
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

    // Add new payment way
    $('#addPaymentWayBtn').click(function() {
        $('#paymentWayForm')[0].reset();
        $('#paymentWayId').val('');
        $('#modalTitle').text('إضافة طريقة دفع جديدة');
        $('#is_active').prop('checked', true);
        $('#paymentWayModal').modal('show');
    });

    // Edit payment way
    $(document).on('click', '.edit-btn', function() {
        var id = $(this).data('id');
        $.get('{{ url("payment-ways") }}/' + id + '/edit', function(data) {
            $('#paymentWayId').val(data.id);
            $('#title').val(data.title);
            $('#is_active').prop('checked', data.is_active == 1);
            $('#modalTitle').text('تعديل طريقة الدفع');
            $('#paymentWayModal').modal('show');
        });
    });

    // Save payment way
    $('#paymentWayForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var id = $('#paymentWayId').val();
        var url = id ? '{{ url("payment-ways") }}/' + id : '{{ route("payment-ways.store") }}';
        var method = id ? 'PUT' : 'POST';
        
        if (id) {
            formData += '&_method=PUT';
        }
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                $('#paymentWayModal').modal('hide');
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

    // Delete payment way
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
                    url: '{{ url("payment-ways") }}/' + id,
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
            url: '{{ url("payment-ways") }}/' + id + '/toggle-status',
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