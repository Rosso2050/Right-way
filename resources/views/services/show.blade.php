@extends('layouts.system.master')

@section('title', 'عرض الخدمة')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">تفاصيل الخدمة</h4>
                    <div class="float-right">
                        @can('edit services')
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        @endcan
                        <a href="{{ route('services.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> العودة للقائمة
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-tag"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">اسم الخدمة</span>
                                    <span class="info-box-number">{{ $service->name }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-money-bill"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">السعر</span>
                                    <span class="info-box-number">{{ number_format($service->price, 2) }} جنيه</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">المدة</span>
                                    <span class="info-box-number">{{ $service->duration }} دقيقة</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon {{ ($service->status ?? 'active') == 'active' ? 'bg-success' : 'bg-danger' }}">
                                    <i class="fas fa-{{ ($service->status ?? 'active') == 'active' ? 'check' : 'times' }}"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">الحالة</span>
                                    <span class="info-box-number">
                                        @if(($service->status ?? 'active') == 'active')
                                            <span class="badge badge-success">نشط</span>
                                        @else
                                            <span class="badge badge-danger">غير نشط</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($service->description)
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title"><i class="fas fa-file-text"></i> الوصف</h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">{{ $service->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title"><i class="fas fa-info-circle"></i> معلومات النظام</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>تاريخ الإنشاء:</strong></td>
                                            <td>{{ $service->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>آخر تحديث:</strong></td>
                                            <td>{{ $service->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>رقم الخدمة:</strong></td>
                                            <td>#{{ $service->id }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title"><i class="fas fa-chart-bar"></i> إحصائيات الاستخدام</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>عدد الجلسات:</strong></td>
                                            <td>{{ $service->sessions_count ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>إجمالي الإيرادات:</strong></td>
                                            <td>{{ number_format(($service->sessions_count ?? 0) * $service->price, 2) }} جنيه</td>
                                        </tr>
                                        <tr>
                                            <td><strong>متوسط الاستخدام الشهري:</strong></td>
                                            <td>{{ round(($service->sessions_count ?? 0) / max(1, $service->created_at->diffInMonths(now()) ?: 1), 1) }} جلسة</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title"><i class="fas fa-cogs"></i> الإجراءات</h5>
                                </div>
                                <div class="card-body text-center">
                                    @can('edit services')
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> تعديل الخدمة
                                    </a>
                                    @endcan
                                    
                                    @can('create sessions')
                                    <a href="{{ route('sessions.create', ['service_id' => $service->id]) }}" class="btn btn-success">
                                        <i class="fas fa-calendar-plus"></i> جدولة جلسة
                                    </a>
                                    @endcan
                                    
                                    @can('delete services')
                                    <button type="button" class="btn btn-danger" onclick="deleteService({{ $service->id }})">
                                        <i class="fas fa-trash"></i> حذف الخدمة
                                    </button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@can('delete services')
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف هذه الخدمة؟</p>
                <p class="text-danger"><strong>تحذير:</strong> سيتم حذف جميع البيانات المرتبطة بهذه الخدمة نهائياً.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script>
@can('delete services')
function deleteService(id) {
    $('#deleteForm').attr('action', '/services/' + id);
    $('#deleteModal').modal('show');
}
@endcan
</script>
@endpush