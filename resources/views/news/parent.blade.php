<?php
use App\Models\Category;
$categories = Category::where('status', 'active')
    ->take(10)
    ->get();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>KAWKAB | @yield('Home Page')</title>
    <link rel="icon" type="image/png" href="{{ asset('cms/dist/img/logo2.png') }}">
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('news/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('cms/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Custom styles for this template -->
    <link href="{{ asset('news/css/modern-business.css') }}" rel="stylesheet">

    <style>
        .social-icons {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .social-icons .nav-icon {
            margin-right: 10px;
            /* تعيين هامش يميني لإضافة مسافة بين الرمز والروابط */
        }
    </style>


    @yield('styles')

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <div class="social-icons">
                <div><a class="nav-icon fab fa-facebook" style="color: rgb(15, 15, 240)"
                        href="#"></a></div>
                <div><a class="nav-icon fab fa-instagram" style="color: rgb(250, 17, 17)" href="https://instagram.com/kawkab2022_?igshid=NzZlODBkYWE4Ng=="></a></div>
                <div><a class="nav-icon fab fa-twitter-square" style="color: rgb(46, 183, 242)" href="#"></a>
                </div>

                {{-- <a href="mailto:roaaalkahlout3@gmail.com"
                class="fas fa-envelope" style="color: blue;">Email</a>

               <a> --}}

                <div><a class="nav-icon fas fa-envelope" style="color: rgb(5, 22, 109)" href="mailto:roaaalkahlout3@gmail.com"></a>
                </div>
            </div>
            {{-- {{ route('login.type') }} --}}
            <div><a class="navbar-brand" href="{{ route("mainPage") }}" style="color: red;"><b>ادارة</b></a></div>
            <a class="navbar-brand" href="{{ route('view.index') }}" >الصفحة الرئيسية</a>
            <a class="navbar-brand" href="{{ route('view.contact') }}">اتصل بنا</a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse"
                data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    {{-- <li class="d-flex justify-content-center align-items-center" class="nav-item">
                        <a class="nav-link" href="{{ route('view.index') }}"><b>KAWKAB</b></a>
                    </li> --}}
                    <li>
                        <a class="nav-link"
                        href="{{ route('allVideos') }}" style="color: rgb(33, 32, 33)">فيديوهات كوكب</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: rgb(124, 124, 255)">
                             <b>تصنيفات كوكب</b>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
                            @foreach ($categories as $category)
                                <a class="dropdown-item" href="{{ route('view.all', $category->id) }}">{{ $category->name }}</a>
                            @endforeach
                        </div>
                    </li>


                    {{-- <li class="nav-item">
                        <a class="nav-link" href="{{ route('view.contact') }}"><b>اتصل بنا</b></a>
                    </li> --}}

                </ul>
            </div>
        </div>
    </nav>


    @yield('content')

    <!-- Footer -->
    <footer class="py-5 bg-light">
        <div class="container">
            <p class="m-0 text-center text-black">Copyright &copy; KAWKAB_2022</p>
        </div>
        <!-- /.container -->
    </footer>

    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('news/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('news/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>





    @yield('scripts')

</body>

</html>
