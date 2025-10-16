@extends('layouts.system.master')

@section('title', 'الملف الشخصي')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile">
                    <div class="text-center">
                        <img class="profile-user-img img-fluid img-circle"
                             src="{{ asset('system/dist/img/user4-128x128.jpg') }}"
                             alt="User profile picture">
                    </div>
                    <h3 class="profile-username text-center">{{ $user->name }}</h3>
                    <p class="text-muted text-center">{{ $user->email }}</p>
                    
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>تاريخ التسجيل</b> <span class="float-right">{{ $user->created_at->format('Y-m-d') }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>آخر تسجيل دخول</b> <span class="float-right">{{ now()->format('Y-m-d H:i') }}</span>
                        </li>
                        <li class="list-group-item">
                            <b>الحالة</b> <span class="float-right"><span class="badge badge-success">نشط</span></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header p-2">
                    <ul class="nav nav-pills">
                        <li class="nav-item"><a class="nav-link active" href="#profile" data-toggle="tab">تحديث الملف الشخصي</a></li>
                        <li class="nav-item"><a class="nav-link" href="#password" data-toggle="tab">تغيير كلمة المرور</a></li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="active tab-pane" id="profile">
                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group row">
                                    <label for="name" class="col-sm-2 col-form-label">الاسم</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label for="email" class="col-sm-2 col-form-label">البريد الإلكتروني</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <div class="offset-sm-2 col-sm-10">
                                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="tab-pane" id="password">
                            <form method="POST" action="{{ route('profile.password') }}">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group row">
                                    <label for="current_password" class="col-sm-2 col-form-label">كلمة المرور الحالية</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label for="password" class="col-sm-2 col-form-label">كلمة المرور الجديدة</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label for="password_confirmation" class="col-sm-2 col-form-label">تأكيد كلمة المرور</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <div class="offset-sm-2 col-sm-10">
                                        <button type="submit" class="btn btn-primary">تغيير كلمة المرور</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection