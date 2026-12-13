<!DOCTYPE html>
<html lang="id">
    <head>
        <!-- Meta -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <meta name="description" content="DeliBoOm - Tempat menyimpan cerita dan kenangan perjalanan.">
        <meta name="keywords" content="diary, perjalanan, foto, kenangan, DeliBoOm">

        <!-- SITE TITLE -->
        <title>@yield('title', 'DeliBoOm - My Diary')</title>

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

        <!-- Font Awesome CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('assetsUser/fonts/font-awesome.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assetsUser/fonts/themify-icons.css') }}">

        <!-- Owl Carousel CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.carousel.css') }}">
        <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.theme.css') }}">

        <!-- Mobile Menu CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/css/jquery-simple-mobilemenu.css') }}">

        <!-- Magnific CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/css/magnific-popup.css') }}">

        <!-- Animate CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/css/animate.css') }}">

        <!-- Style CSS -->
        <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
        @stack('styles')
    </head>

    <body data-spy="scroll" data-offset="80">

        <!-- START PRELOADER -->
        <div class="preloaders">
            <span class="loader"></span>
        </div>
        <!-- END PRELOADER -->

        <!-- START NAVBAR -->
        <div id="navigation" class="navbar-light bg-faded site-navigation">
            <div class="container-fluid">

                <!-- BARIS ATAS: LOGO DAN AKUN -->
                <div class="dbo-navbar-top">

                    <div class="site-logo">
                        <a href="{{ route('user.beranda') }}">
                            <img src="{{ asset('assetsAdmin/images/logo.png') }}" alt="DeliBoOm">
                        </a>
                    </div>

                    <!-- Mengatur tombol berdasarkan status login -->
                    <div class="dbo-account-menu">
                        @guest
                            <a href="{{ route('login') }}" class="header-btn">Login</a>
                            <a href="{{ route('register') }}" class="header-btn">Register</a>
                        @else
                            <a href="{{ route('user.profile') }}" class="header-btn">Profile</a>

                            <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="header-btn">
                                Logout
                            </a>

                            <!-- Form logout -->
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        @endguest
                    </div>

                </div>

                <!-- BARIS BAWAH: MENU NAVIGASI -->
                <div class="dbo-navbar-bottom">

                    <nav id="main-menu">
                        <ul class="dbo-main-menu">
                            <li>
                                <a href="{{ route('user.beranda') }}">Beranda</a>
                            </li>
                            <li>
                                <a href="{{ route('user.explore') }}">Jelajahi Diary</a>
                            </li>
                        </ul>
                    </nav>

                    <!-- SEARCH -->
                    <form action="{{ route('user.explore') }}" method="GET" class="dbo-search">
                        <input type="search"
                            name="search"
                            placeholder="Cari inspirasi perjalanan..."
                            value="{{ request('search') }}">

                        <button type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <!-- END NAVBAR -->

        <!-- START MAIN CONTENT -->
        @yield('content')
        <!-- END MAIN CONTENT -->

        <!-- START FOOTER -->
        <div class="footer section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        <div class="single_footer">
                            <a href="{{ route('user.beranda') }}">
                                <img src="{{ asset('assetsAdmin/images/logo.png') }}" alt="Logo DeliBoOm"  style="width: 150px; height: auto;">
                            </a>
                            <p>
                                DeliBoOm adalah tempat untuk menyimpan cerita, foto, dan kenangan dari 
                                setiap perjalanan yang pernah dilalui, semua kenanganmu tertata rapi disini ♥ 
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        <div class="single_footer">
                            <h4>Navigasi</h4>
                            <ul>
                                <li><a href="{{ route('user.beranda') }}">Beranda</a></li>
                                <li><a href="{{ route('user.explore') }}">Jelajahi Diary</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        <div class="single_footer">
                            <h4>Kategori Diary</h4>
                            <ul>
                                <li><a href="#">Wisata Pantai</a></li>
                                <li><a href="#">Wisata Alam</a></li>
                                <li><a href="#">Jelajah Kota</a></li>
                                <li><a href="#">Kuliner</a></li>
                                <li><a href="#">Momen Berharga</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END FOOTER -->

        <!-- START FOOTER COPYRIGHT -->
        <div class="foot_copy">
            <div class="footer_copyright">
                <p>&copy; 2026 DeliBoOm. All Rights Reserved.</p>
            </div>
        </div>
        <!-- END FOOTER COPYRIGHT -->

        <!-- Latest jQuery -->
        <script src="{{ asset('assetsUser/js/jquery-1.12.4.min.js') }}"></script>

        <!-- Bootstrap JS -->
        <script src="{{ asset('assetsUser/bootstrap/js/bootstrap.min.js') }}"></script>

        <!-- Modernizer JS -->
        <script src="{{ asset('assetsUser/js/modernizr-2.8.3.min.js') }}"></script>

        <!-- Mobile Menu JS -->
        <script src="{{ asset('assetsUser/js/jquery-simple-mobilemenu.js') }}"></script>

        <!-- Owl Carousel JS -->
        <script src="{{ asset('assetsUser/owlcarousel/js/owl.carousel.min.js') }}"></script>

        <!-- Magnific Popup JS -->
        <script src="{{ asset('assetsUser/js/jquery.magnific-popup.min.js') }}"></script>

        <!-- CountTo JS -->
        <script src="{{ asset('assetsUser/js/jquery.inview.min.js') }}"></script>

        <!-- Scrolltop JS -->
        <script src="{{ asset('assetsUser/js/scrolltopcontrol.js') }}"></script>

        <!-- WOW JS -->
        <script src="{{ asset('assetsUser/js/wow.min.js') }}"></script>

        <!-- Scripts JS -->
        <script src="{{ asset('assetsUser/js/scripts.js') }}"></script>
        @stack('scripts')
    </body>
</html>