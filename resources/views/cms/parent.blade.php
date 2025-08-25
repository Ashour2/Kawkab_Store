<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KAWKAB | @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('cms/dist/img/logo2.png') }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('cms/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('cms/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('cms/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('cms/plugins/jqvmap/jqvmap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('cms/dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('cms/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('cms/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- Summernote -->
    <link rel="stylesheet" href="{{ asset('cms/plugins/summernote/summernote-bs4.min.css') }}">

    @yield('styles')

    <style>
        /* Make sidebar scrollable to show full menu including logout */
        .main-sidebar {
            height: 100vh;
            overflow-y: auto;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-navbar-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('view.index') }}" class="nav-link"
                        style="font-weight: bold; color: black; transition: color 0.3s;">
                        Website
                    </a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('contacts.index') }}" class="nav-link"
                        style="font-weight: bold; color: black; transition: color 0.3s;">
                        Last Contacts
                    </a>
                </li>

                <style>
                    .nav-link:hover {
                        color: blue !important;
                    }
                </style>


            </ul>


        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('view.index') }}" class="brand-link">
                <img src="{{ asset('cms/dist/img/logo2.png') }}" alt="Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">KAWKAB</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <!-- Dashboard -->
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    KAWKAB_STORE
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('mainPage') }}" class="nav-link active">
                                        <i class="far fa-circle nav-icon fas fa-home" style="color: white;"></i>
                                        <p>الصفحة الرئيسية</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- إدارة المستخدمين -->
                        <li class="nav-header">ادارة المستخدمين</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-shield" style="color: white"></i>
                                <p style="color: wheat">
                                    مشرفين
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admins.index') }}" class="nav-link">
                                        <i class="fas fa-list-ul nav-icon" style="color: white"></i>
                                        <p style="color: wheat">جميع المشرفين</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admins.create') }}" class="nav-link">
                                        <i class="fas fa-plus-circle nav-icon" style="color: white"></i>
                                        <p style="color: wheat">انشاء مشرف جديد</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user" style="color: white"></i>
                                <p style="color: wheat">
                                    المستخدمين
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('normalUsers.index') }}" class="nav-link">
                                        <i class="fas fa-list-ul nav-icon" style="color: white"></i>
                                        <p style="color: wheat">جميع المستخدمين</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('normalUsers.create') }}" class="nav-link">
                                        <i class="fas fa-plus-circle nav-icon" style="color: white"></i>
                                        <p style="color: wheat">انشاء مستخدم جديد</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- إدارة المحتوى -->
                        <li class="nav-header">ادارة المحتوى</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fa-solid fa-scroll" style="color: white"></i>
                                <p style="color: wheat">
                                    التصنيفات
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('categories.index') }}" class="nav-link">
                                        <i class="fas fa-list-ul nav-icon" style="color: white"></i>
                                        <p style="color: wheat">جميع التصنيفات</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-mug-hot" style="color: white"></i>
                                <p style="color: wheat">
                                    المنتجات
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('images.index') }}" class="nav-link">
                                        <i class="fas fa-image nav-icon" style="color: white"></i>
                                        <p style="color: wheat">صور</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('videos.index') }}" class="nav-link">
                                        <i class="fas fa-play-circle nav-icon" style="color: white"></i>
                                        <p style="color: wheat">فيديوهات</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- إدارة الموقع -->
                        <li class="nav-header">ادارة الموقع</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-file-signature" style="color: white"></i>
                                <p style="color: wheat">
                                    الطلبات
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('contacts.index') }}" class="nav-link">
                                        <i class="fas fa-list-ul nav-icon" style="color: white"></i>
                                        <p style="color: wheat">جميع الرسائل</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- الإعدادات -->
                        <li class="nav-header">الإعدادات</li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-eye" style="color: white"></i>
                                <p style="color: wheat">الصفحة الشخصية</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-edit" style="color: white"></i>
                                <p style="color: wheat">تعديل الملف الشخصي</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('changePassword') }}" class="nav-link">
                                <i class="nav-icon fas fa-unlock-alt" style="color: white"></i>
                                <p style="color: wheat">تغيير كلمة المرور</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('view.logout') }}" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt" style="color: white"></i>
                                <p style="color: wheat">تسجيل الخروج</p>
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('main-title')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">@yield('sub-title')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @yield('content')
        </div>
        <!-- /.content-wrapper -->

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; {{ now()->year }} - {{ now()->year + 1 }} <a
                    href="#">{{ env('APP_NAME') }}</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> {{ env('APP_VERTION') }} -rc
            </div>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark"></aside>

    </div>
    <!-- ./wrapper -->

    <!-- Scripts -->
    <script src="{{ asset('cms/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <script src="{{ asset('cms/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/sparklines/sparkline.js') }}"></script>
    <script src="{{ asset('cms/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <script src="{{ asset('cms/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('cms/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{ asset('cms/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <script src="{{ asset('cms/dist/js/adminlte.js') }}"></script>
    <script src="{{ asset('cms/dist/js/demo.js') }}"></script>
    <script src="{{ asset('cms/dist/js/pages/dashboard.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/crud.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>

    @yield('scripts')
</body>

</html>
