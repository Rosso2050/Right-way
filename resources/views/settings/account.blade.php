@extends('layouts.system.master')

@section('title', 'إعدادات الحساب')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">إعدادات الحساب</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card card-outline card-primary">
                                <div class="card-header">
                                    <h5 class="card-title">إعدادات الأمان</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="two_factor" checked>
                                            <label class="custom-control-label" for="two_factor">تفعيل المصادقة الثنائية</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="login_notifications" checked>
                                            <label class="custom-control-label" for="login_notifications">إشعارات تسجيل الدخول</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="session_timeout">
                                            <label class="custom-control-label" for="session_timeout">انتهاء الجلسة التلقائي</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card card-outline card-info">
                                <div class="card-header">
                                    <h5 class="card-title">إعدادات الإشعارات</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="email_notifications" checked>
                                            <label class="custom-control-label" for="email_notifications">إشعارات البريد الإلكتروني</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="sms_notifications">
                                            <label class="custom-control-label" for="sms_notifications">إشعارات الرسائل النصية</label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="push_notifications" checked>
                                            <label class="custom-control-label" for="push_notifications">الإشعارات المنبثقة</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-outline card-warning">
                                <div class="card-header">
                                    <h5 class="card-title">إعدادات النظام</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="language">اللغة</label>
                                                <select class="form-control" id="language">
                                                    <option value="ar" selected>العربية</option>
                                                    <option value="en">English</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="timezone">المنطقة الزمنية</label>
                                                <select class="form-control" id="timezone">
                                                    <option value="Asia/Riyadh" selected>الرياض (GMT+3)</option>
                                                    <option value="Asia/Dubai">دبي (GMT+4)</option>
                                                    <option value="UTC">UTC (GMT+0)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="date_format">تنسيق التاريخ</label>
                                                <select class="form-control" id="date_format">
                                                    <option value="Y-m-d" selected>2024-01-15</option>
                                                    <option value="d/m/Y">15/01/2024</option>
                                                    <option value="d-m-Y">15-01-2024</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                            <button type="button" class="btn btn-secondary ml-2">
                                <i class="fas fa-undo"></i> إعادة تعيين
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection