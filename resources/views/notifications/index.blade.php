@extends('layouts.system.master')

@section('title', 'الإشعارات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">الإشعارات</h4>
                    <div class="card-tools">
                        <button class="btn btn-sm btn-primary">
                            <i class="fas fa-check-double"></i> تحديد الكل كمقروء
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse($notifications as $notification)
                            <div class="list-group-item list-group-item-action {{ $notification->read_at ? '' : 'list-group-item-info' }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $notification->data['title'] ?? 'إشعار جديد' }}</h6>
                                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ $notification->data['message'] ?? $notification->data['body'] ?? 'رسالة الإشعار' }}</p>
                                <small class="text-muted">{{ $notification->data['source'] ?? 'النظام' }}</small>
                                @if($notification->read_at === null)
                                    <span class="badge badge-primary float-right">جديد</span>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted p-5">
                                <i class="ti-bell-off fa-3x mb-3"></i>
                                <h5>لا توجد إشعارات</h5>
                                <p>لم يتم العثور على أي إشعارات حتى الآن</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($notifications->hasPages())
                         <div class="d-flex justify-content-center mt-4">
                             {{ $notifications->links() }}
                         </div>
                     @endif
                 </div>
                    
                    <div class="text-center mt-3">
                        <nav>
                            <ul class="pagination justify-content-center">
                                <li class="page-item disabled">
                                    <span class="page-link">السابق</span>
                                </li>
                                <li class="page-item active">
                                    <span class="page-link">1</span>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">2</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">3</a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="#">التالي</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection