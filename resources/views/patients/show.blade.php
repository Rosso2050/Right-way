@extends('layouts.system.master')

@section('title', 'تفاصيل المريض - ' . $patient->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Patient Header -->
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-user ml-2"></i>
                                {{ $patient->name }}
                                <span class="badge badge-{{ $patient->gender == 'male' ? 'primary' : 'pink' }} mr-2">
                                    {{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}
                                </span>
                            </h3>
                            <small class="text-muted">
                                <i class="fas fa-calendar ml-1"></i>
                                مسجل منذ: {{ $patient->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="col-md-6 text-left">
                            <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit ml-1"></i>
                                تعديل البيانات
                            </a>
                            <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left ml-1"></i>
                                العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Patient Information -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle ml-2"></i>
                        البيانات الشخصية
                    </h5>
                </div>
                <div class="card-body">
                    <div class="patient-info">
                        <div class="info-item">
                            <strong>الاسم الكامل:</strong>
                            <span>{{ $patient->name }}</span>
                        </div>
                        
                        @if($patient->national_id)
                        <div class="info-item">
                            <strong>رقم الهوية:</strong>
                            <span>{{ $patient->national_id }}</span>
                        </div>
                        @endif
                        
                        @if($patient->birth_date)
                        <div class="info-item">
                            <strong>تاريخ الميلاد:</strong>
                            <span>{{ $patient->birth_date->format('Y-m-d') }}</span>
                            <small class="text-muted">({{ $patient->birth_date->age }} سنة)</small>
                        </div>
                        @endif
                        
                        <div class="info-item">
                            <strong>الجنس:</strong>
                            <span class="badge badge-{{ $patient->gender == 'male' ? 'primary' : 'pink' }}">
                                {{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <strong>رقم الجوال الأول:</strong>
                            <span>
                                <a href="tel:{{ $patient->mobile_1 }}" class="text-primary">
                                    <i class="fas fa-phone ml-1"></i>
                                    {{ $patient->mobile_1 }}
                                </a>
                            </span>
                        </div>
                        
                        @if($patient->mobile_2)
                        <div class="info-item">
                            <strong>رقم الجوال الثاني:</strong>
                            <span>
                                <a href="tel:{{ $patient->mobile_2 }}" class="text-primary">
                                    <i class="fas fa-phone ml-1"></i>
                                    {{ $patient->mobile_2 }}
                                </a>
                            </span>
                        </div>
                        @endif
                        
                        @if($patient->email)
                        <div class="info-item">
                            <strong>البريد الإلكتروني:</strong>
                            <span>
                                <a href="mailto:{{ $patient->email }}" class="text-primary">
                                    <i class="fas fa-envelope ml-1"></i>
                                    {{ $patient->email }}
                                </a>
                            </span>
                        </div>
                        @endif
                        
                        @if($patient->address)
                        <div class="info-item">
                            <strong>العنوان:</strong>
                            <span>{{ $patient->address }}</span>
                        </div>
                        @endif
                        
                        @if($patient->referral_source)
                        <div class="info-item">
                            <strong>مصدر الإحالة:</strong>
                            <span class="badge badge-info">
                                @switch($patient->referral_source)
                                    @case('doctor')
                                        طبيب
                                        @break
                                    @case('patient')
                                        مريض
                                        @break
                                    @case('social_media')
                                        وسائل التواصل
                                        @break
                                    @case('advertisement')
                                        إعلان
                                        @break
                                    @case('website')
                                        الموقع الإلكتروني
                                        @break
                                    @default
                                        أخرى
                                @endswitch
                            </span>
                        </div>
                        @endif
                        
                        @if($patient->referralPatient)
                        <div class="info-item">
                            <strong>المريض المُحيل:</strong>
                            <span>
                                <a href="{{ route('patients.show', $patient->referralPatient->id) }}" class="text-primary">
                                    {{ $patient->referralPatient->name }}
                                </a>
                            </span>
                        </div>
                        @endif
                        
                        @if($patient->notes)
                        <div class="info-item">
                            <strong>ملاحظات:</strong>
                            <span>{{ $patient->notes }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt ml-2"></i>
                        إجراءات سريعة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-success btn-sm" onclick="createOrder({{ $patient->id }})">
                            <i class="fas fa-plus ml-1"></i>
                            إنشاء طلب جديد
                        </button>
                        <button class="btn btn-info btn-sm" onclick="bookSession({{ $patient->id }})">
                            <i class="fas fa-calendar-plus ml-1"></i>
                            حجز جلسة
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="addPayment({{ $patient->id }})">
                            <i class="fas fa-money-bill ml-1"></i>
                            إضافة دفعة
                        </button>
                        <button class="btn btn-warning btn-sm" onclick="viewMedicalHistory({{ $patient->id }})">
                            <i class="fas fa-file-medical ml-1"></i>
                            السجل الطبي
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics and Orders -->
        <div class="col-md-8">
            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $patient->orders->count() }}</h3>
                            <p>إجمالي الطلبات</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ number_format($patient->orders->sum('final_price'), 2) }}</h3>
                            <p>إجمالي المبيعات</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ number_format($balance, 2) }}</h3>
                            <p>الرصيد المتبقي</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-danger">
                        <div class="small-box bg-{{ $patient->sessions->where('status', 'upcoming')->count() > 0 ? 'primary' : 'secondary' }}">
                            <div class="inner">
                                <h3>{{ $patient->sessions->where('status', 'upcoming')->count() }}</h3>
                                <p>الجلسات القادمة</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart ml-2"></i>
                        الطلبات الأخيرة
                    </h5>
                    <div class="card-tools">
                        <button class="btn btn-success btn-sm" onclick="createOrder({{ $patient->id }})">
                            <i class="fas fa-plus ml-1"></i>
                            طلب جديد
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($patient->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>رقم الطلب</th>
                                        <th>الخدمة/الباقة</th>
                                        <th>السعر</th>
                                        <th>الخصم</th>
                                        <th>المبلغ النهائي</th>
                                        <th>الرصيد</th>
                                        <th>التاريخ</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($patient->orders->take(10) as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>
                                            @if($order->service)
                                                <span class="badge badge-primary">خدمة</span>
                                                {{ $order->service->name }}
                                            @elseif($order->package)
                                                <span class="badge badge-success">باقة</span>
                                                {{ $order->package->name }}
                                            @endif
                                        </td>
                                        <td>{{ number_format($order->price, 2) }}</td>
                                        <td>{{ number_format($order->discount, 2) }}</td>
                                        <td><strong>{{ number_format($order->final_price, 2) }}</strong></td>
                                        <td>
                                            @if($order->balance)
                                                <span class="badge badge-{{ $order->balance->balance > 0 ? 'warning' : 'success' }}">
                                                    {{ number_format($order->balance->balance, 2) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-info btn-xs" onclick="viewOrder({{ $order->id }})">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @if($order->balance && $order->balance->balance > 0)
                                                <button class="btn btn-success btn-xs" onclick="addPayment({{ $patient->id }}, {{ $order->id }})">
                                                    <i class="fas fa-money-bill"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($patient->orders->count() > 10)
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                عرض جميع الطلبات ({{ $patient->orders->count() }})
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد طلبات</h5>
                            <p class="text-muted">لم يتم إنشاء أي طلبات لهذا المريض بعد</p>
                            <button class="btn btn-primary" onclick="createOrder({{ $patient->id }})">
                                <i class="fas fa-plus ml-1"></i>
                                إنشاء أول طلب
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Recent Sessions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-alt ml-2"></i>
                        الجلسات الأخيرة
                    </h5>
                    <div class="card-tools">
                        <button class="btn btn-info btn-sm" onclick="bookSession({{ $patient->id }})">
                            <i class="fas fa-calendar-plus ml-1"></i>
                            حجز جلسة
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($patient->sessions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>رقم الجلسة</th>
                                        <th>الطبيب</th>
                                        <th>الخدمة</th>
                                        <th>التاريخ والوقت</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($patient->sessions->take(5) as $session)
                                    <tr>
                                        <td>#{{ $session->id }}</td>
                                        <td>{{ $session->doctor->name ?? 'غير محدد' }}</td>
                                        <td>{{ $session->service->name ?? 'غير محدد' }}</td>
                                        <td>{{ $session->session_date->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <span class="badge badge-{{ 
                                                $session->status == 'completed' ? 'success' : 
                                                ($session->status == 'upcoming' ? 'primary' : 
                                                ($session->status == 'cancelled' ? 'danger' : 'warning'))
                                            }}">
                                                @switch($session->status)
                                                    @case('upcoming')
                                                        قادمة
                                                        @break
                                                    @case('completed')
                                                        مكتملة
                                                        @break
                                                    @case('cancelled')
                                                        ملغية
                                                        @break
                                                    @case('no_show')
                                                        لم يحضر
                                                        @break
                                                    @default
                                                        {{ $session->status }}
                                                @endswitch
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-xs" onclick="viewSession({{ $session->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد جلسات</h5>
                            <p class="text-muted">لم يتم حجز أي جلسات لهذا المريض بعد</p>
                            <button class="btn btn-info" onclick="bookSession({{ $patient->id }})">
                                <i class="fas fa-calendar-plus ml-1"></i>
                                حجز أول جلسة
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.patient-info .info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.patient-info .info-item:last-child {
    border-bottom: none;
}

.patient-info .info-item strong {
    color: #495057;
    min-width: 120px;
}

.patient-info .info-item span {
    flex: 1;
    text-align: left;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.small-box {
    border-radius: 10px;
    position: relative;
    display: block;
    margin-bottom: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
}

.small-box > .inner {
    padding: 10px;
}

.small-box > .small-box-footer {
    position: relative;
    text-align: center;
    padding: 3px 0;
    color: #fff;
    color: rgba(255,255,255,0.8);
    display: block;
    z-index: 10;
    background: rgba(0,0,0,0.1);
    text-decoration: none;
}

.small-box > .small-box-footer:hover {
    color: #fff;
    background: rgba(0,0,0,0.15);
}

.small-box h3 {
    font-size: 2.2rem;
    font-weight: bold;
    margin: 0 0 10px 0;
    white-space: nowrap;
    padding: 0;
}

.small-box p {
    font-size: 1rem;
}

.small-box .icon {
    transition: all .3s linear;
    position: absolute;
    top: -10px;
    right: 10px;
    z-index: 0;
    font-size: 90px;
    color: rgba(0,0,0,0.15);
}

.badge-pink {
    background-color: #e91e63;
    color: white;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}
</style>
@endpush

@push('scripts')
<script>
function createOrder(patientId) {
    // Redirect to create order page or open modal
    window.location.href = `/patients/${patientId}/orders/create`;
}

function bookSession(patientId) {
    // Redirect to book session page or open modal
    window.location.href = `/patients/${patientId}/sessions/create`;
}

function addPayment(patientId, orderId = null) {
    // Open payment modal or redirect to payment page
    let url = `/patients/${patientId}/payments/create`;
    if (orderId) {
        url += `?order_id=${orderId}`;
    }
    window.location.href = url;
}

function viewMedicalHistory(patientId) {
    // Redirect to medical history page
    window.location.href = `/patients/${patientId}/medical-history`;
}

function viewOrder(orderId) {
    // Redirect to order details page
    window.location.href = `/orders/${orderId}`;
}

function viewSession(sessionId) {
    // Redirect to session details page
    window.location.href = `/sessions/${sessionId}`;
}
</script>
@endpush