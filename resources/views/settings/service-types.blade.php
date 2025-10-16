@extends('layouts.system.master')

@section('title', 'أنواع الخدمات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إدارة أنواع الخدمات</h4>
                    <button type="button" class="btn btn-primary float-right" id="addServiceTypeBtn">
                        <i class="fas fa-plus"></i> إضافة نوع خدمة جديد
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="serviceTypesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>الرقم</th>
                                    <th>النوع</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الإنشاء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Service types will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Add/Edit Service Type Modal -->
<div class="modal fade" id="serviceTypeModal" tabindex="-1" aria-labelledby="serviceTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="serviceTypeModalLabel">إضافة نوع خدمة جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="serviceTypeForm">
                @csrf
                <input type="hidden" id="serviceTypeId" name="id">
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">اسم نوع الخدمة <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">
                                نشط
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i> حفظ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#serviceTypesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("service-types.data") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
        },
        order: [[0, 'desc']]
    });

    // Add new service type
    $('#addServiceTypeBtn').click(function() {
        $('#serviceTypeModal').modal('show');
        $('#serviceTypeModalLabel').text('إضافة نوع خدمة جديد');
        $('#serviceTypeForm')[0].reset();
        $('#serviceTypeId').val('');
        $('#formMethod').val('POST');
        $('#submitBtn').html('<i class="fas fa-save"></i> حفظ');
        $('.form-control').removeClass('is-invalid');
    });

    // Edit service type
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        
        $.get(`/service-types/${id}/edit`, function(data) {
            $('#serviceTypeModal').modal('show');
            $('#serviceTypeModalLabel').text('تعديل نوع الخدمة');
            $('#serviceTypeId').val(data.id);
            $('#title').val(data.title);
            $('#is_active').prop('checked', data.is_active);
            $('#formMethod').val('PUT');
            $('#submitBtn').html('<i class="fas fa-save"></i> تحديث');
            $('.form-control').removeClass('is-invalid');
        });
    });

    // Submit form
    $('#serviceTypeForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const id = $('#serviceTypeId').val();
        const method = $('#formMethod').val();
        let url = '/service-types';
        
        if (method === 'PUT') {
            url = `/service-types/${id}`;
            formData.append('_method', 'PUT');
        }
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#serviceTypeModal').modal('hide');
                    table.ajax.reload();
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'نجح!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                    
                    $.each(errors, function(field, messages) {
                        $(`#${field}`).addClass('is-invalid');
                        $(`#${field}`).siblings('.invalid-feedback').text(messages[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ!',
                        text: 'حدث خطأ أثناء العملية'
                    });
                }
            }
        });
    });

    // Delete service type
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        const title = $(this).data('title');
        
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: `سيتم حذف نوع الخدمة "${title}" نهائياً`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/service-types/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ!',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ!',
                            text: 'حدث خطأ أثناء الحذف'
                        });
                    }
                });
            }
        });
    });

    // Toggle status
    $(document).on('click', '.toggle-status-btn', function() {
        const id = $(this).data('id');
        const currentStatus = $(this).data('status');
        
        $.ajax({
            url: `/service-types/${id}/toggle-status`,
            method: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    table.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'نجح!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: 'حدث خطأ أثناء تغيير الحالة'
                });
            }
        });
    });
});
</script>
@endpush