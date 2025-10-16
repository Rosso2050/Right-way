<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{url('system')}}/assets/images/favicon.png">
    <title>@yield('title', 'مركز الطريق الصحيح الطبي')</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link href="{{url('system')}}/assets/icons/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- Themify Icons -->
    <link href="{{url('system')}}/assets/icons/themify-icons/themify-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{url('system')}}/dist/css/style.min.css" rel="stylesheet">
    <!-- Additional CSS for proper styling -->
    <style>
        .preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999; background: #fff; }
        .loader { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; }
        .loader__figure { width: 50px; height: 50px; border: 3px solid #f3f3f3; border-top: 3px solid #3498db; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .skin-default-dark { background: #f4f5fa; }
        .topbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.12); }
        .left-sidebar { background: #263238; width: 260px; }
        .page-wrapper { margin-left: 260px; min-height: 100vh; }
        .sidebar-nav ul li a { color: #adb5bd; padding: 15px 25px; display: block; text-decoration: none; }
        .sidebar-nav ul li a:hover { background: #37474f; color: #fff; }
        .navbar-brand img { max-height: 40px; }
        .profile-pic img { width: 36px; height: 36px; border-radius: 50%; }
        .user-pro img { width: 40px; height: 40px; }
        .hide-menu { margin-right: 10px; }
        .nav-small-cap { color: #67757c; font-size: 12px; padding: 20px 25px 10px; text-transform: uppercase; }
    </style>
    
    @stack('styles')
    
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="skin-default-dark fixed-layout">
    <!-- Preloader - style you can find in spinners.css -->
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">مركز الطريق الصحيح الطبي</p>
        </div>
    </div>
    
    <!-- Main wrapper - style you can find in pages.scss -->
    <div id="main-wrapper">
        <!-- Topbar header - style you can find in pages.scss -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <!-- Logo -->
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        <b>
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="{{url('system')}}/assets/images/logo-icon.png" alt="homepage" class="dark-logo" />
                            <!-- Light Logo icon -->
                            <img src="{{url('system')}}/assets/images/logo-light-icon.png" alt="homepage" class="light-logo" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span>
                            <!-- dark Logo text -->
                            <img src="{{url('system')}}/assets/images/logo-text.png" alt="homepage" class="dark-logo" />
                            <!-- Light Logo text -->
                            <img src="{{url('system')}}/assets/images/logo-light-text.png" class="light-logo" alt="homepage" />
                        </span>
                    </a>
                </div>
                <!-- End Logo -->
                <div class="navbar-collapse">
                    <!-- toggle and nav items -->
                    <ul class="navbar-nav mr-auto">
                        <!-- This is  -->
                        <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <li class="nav-item"> <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
                    </ul>
                    <!-- User profile and search -->
                    <ul class="navbar-nav my-lg-0">
                        <!-- Profile -->
                        <li class="nav-item dropdown u-pro">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{url('system')}}/assets/images/users/1.jpg" alt="user" class=""> 
                                <span class="hidden-md-down">{{ Auth::user()->name ?? 'المستخدم' }} &nbsp;<i class="fa fa-angle-down"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right animated flipInY">
                                <!-- text-->
                                <a href="javascript:void(0)" class="dropdown-item"><i class="ti-user"></i> الملف الشخصي</a>
                                <!-- text-->
                                <div class="dropdown-divider"></div>
                                <!-- text-->
                                <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> تسجيل الخروج</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                <!-- text-->
                            </div>
                        </li>
                        <!-- End profile -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- End Topbar header -->
        
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="user-pro">
                            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <img src="{{url('system')}}/assets/images/users/1.jpg" alt="user-img" class="img-circle">
                                <span class="hide-menu">{{ Auth::user()->name ?? 'المستخدم' }}</span>
                            </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="javascript:void(0)"><i class="ti-user"></i> الملف الشخصي</a></li>
                                <li><a href="javascript:void(0)"><i class="ti-settings"></i> الإعدادات</a></li>
                                <li><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();"><i class="fa fa-power-off"></i> تسجيل الخروج</a></li>
                                <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </ul>
                        </li>
                        <li class="nav-small-cap">--- القائمة الرئيسية</li>
                        <li> <a class="waves-effect waves-dark" href="{{ route('dashboard') }}" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">لوحة التحكم</span></a></li>
                        <li> <a class="waves-effect waves-dark" href="{{ route('patients.index') }}" aria-expanded="false"><i class="fa fa-users"></i><span class="hide-menu">المرضى</span></a></li>
                        <li> <a class="waves-effect waves-dark" href="{{ route('sessions.index') }}" aria-expanded="false"><i class="fa fa-calendar"></i><span class="hide-menu">الجلسات</span></a></li>
                        <li> <a class="waves-effect waves-dark" href="{{ route('transactions.index') }}" aria-expanded="false"><i class="fa fa-money"></i><span class="hide-menu">المعاملات المالية</span></a></li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        
        <!-- Page wrapper  -->
        <div class="page-wrapper">
            <!-- Container fluid  -->
            <div class="container-fluid">
                @yield('content')
            </div>
            <!-- End Container fluid  -->
        </div>
        <!-- End Page wrapper  -->
    </div>
    <!-- End Wrapper -->
    
    <!-- All Jquery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- Perfect Scrollbar -->
    <script src="{{url('system')}}/dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!-- Wave Effects -->
    <script src="{{url('system')}}/dist/js/waves.js"></script>
    <!-- Menu sidebar -->
    <script src="{{url('system')}}/dist/js/sidebarmenu.js"></script>
    <!-- Custom JavaScript -->
    <script src="{{url('system')}}/dist/js/custom.min.js"></script>
    
    <!-- Additional JavaScript for functionality -->
    <script>
        $(document).ready(function() {
            // Hide preloader
            $('.preloader').fadeOut();
            
            // Sidebar toggle
            $('.sidebartoggler').on('click', function() {
                $('#main-wrapper').toggleClass('mini-sidebar');
            });
            
            // Mobile menu toggle
            $('.nav-toggler').on('click', function() {
                $('body').toggleClass('show-sidebar');
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
