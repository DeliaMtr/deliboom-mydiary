<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin DeliBoOm</title>

    <!-- SEO Optimization -->
    <meta name="description" content="Admin panel for DeliBoOm">
    <meta name="author" content="Admin DeliBoOm">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assetsAdmin/favicon.ico') }}">

    <!-- Local Third-Party Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">

    <!-- Main Design System -->
    <link rel="stylesheet" href="{{ asset ('assetsAdmin/css/main.css') }}"> @stack('styles')
</head>

<body>
    @include('layout.sidebar-admin')
    <div class="main-wrapper">

    <header class="navbar-custom">
        <div class="navbar-left">
            <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
              id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
              <i class="bi bi-chevron-bar-left"></i>
            </button>
            <!-- mobile sidebar toggle -->
            <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
              <i class="bi bi-list"></i>
            </button>
    
            <div class="dropdown ms-2">
            
        </div>
        </div>   

       
        <form action="{{ route('admin.diary.search') }}" method="GET" class="navbar-search-wrapper">
            <input
                type="text"
                name="search"
                class="navbar-search-input"
                placeholder="Search diary..."
                id="main-search"
            >

            <button type="submit" class="navbar-search-btn" aria-label="Search">
                <i class="bi bi-search"></i>
            </button>
        </form>


        <div class="navbar-actions">

        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <div class="dropdown">
            <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
                <i class="bi bi-bell"></i>
                <span class="navbar-action-badge"></span>
            </button>
            
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0" aria-labelledby="btn-notifications">

                <div class="notification-header">
                    <h6 class="notification-title">Notifications</h6>
                    <button class="btn-clear-all" type="button">Mark all read</button>
                </div>    
                <div class="notification-list">

                    <!-- Diary Notification -->
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-success text-white">
                            <i class="bi bi-journal-plus"></i>
                        </div>

                        <div class="notification-content">
                            <p class="notification-text">New diary has been added</p>
                            <span class="notification-time">2 mins ago</span>
                        </div>
                        <span class="notification-unread-dot"></span>
                    </a>

                    <!-- User Notification -->
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-primary text-white">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <div class="notification-content">
                            <p class="notification-text">New user registered</p>
                            <span class="notification-time">1 hour ago</span>
                        </div>

                        <span class="notification-unread-dot"></span>
                    </a>

                    <!-- Documentation Notification -->
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-warning text-dark">
                            <i class="bi bi-images"></i>
                        </div>

                        <div class="notification-content">
                            <p class="notification-text">New travel documentation added</p>
                            <span class="notification-time">3 hours ago</span>
                        </div>
                    </a>
                </div>
                  
                <a href="#" class="notification-footer">View All Notifications</a>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">

            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown">
                <img src="{{ asset('assetsAdmin/images/profile.jpeg') }}" alt="Profile Image" class="navbar-profile-img">
                <span class="navbar-profile-name d-none d-md-inline">Administrator</span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                <li class="dropdown-header">Welcome !</li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                
<li>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dropdown-item text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</li>

            </ul>
        </div>
    </div>
    </header>
    <!-- END: Top Navbar Component -->

    <!-- START: Page Header Banner -->
    <div class="page-header">
        <div>
            <h1 class="page-title"> @yield('title') </h1>
            <p class="page-subtitle"> @yield('subtitle') </p>
        </div>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Blank Page Content Area -->
    <div class="card p-4 border-light shadow-sm text-center">
        @yield('content')
    </div>
    <!-- END: Blank Page Content Area -->

    <!-- START: Footer Component -->
    <footer class="footer-custom">
        <div class="footer-left">
            <span class="footer-logo">
                <i class="bi bi-journal-heart"></i> DeliBoOm
            </span>
            <span class="footer-separator">|</span>
            <span class="footer-copy">&copy; 2026 Made with <i class="bi bi-heart-fill text-danger footer-heart"></i> by DeliBoOm</span>
        </div>

        <div class="footer-right">
            <ul class="footer-links">
                <li><a href="#" class="footer-link">Overview</a></li>
                <li><a href="#" class="footer-link">Data Diary</a></li>
                <li><a href="#" class="footer-link">Help & Documentation</a></li>
                <li><a href="#" class="footer-link">Status <span class="status-dot"></span></a></li>
            </ul>
        </div>
    </footer>
    
    <!-- END: Footer Component -->
    </div>
    <!-- ==========================================
    END: Main Content Area
    ========================================== -->

    <!-- Local Third-Party Libraries Script dependencies -->
    <script src="{{ asset ('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset ('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset ('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Local dashboard interactions controller -->
    <script src="{{ asset ('assetsAdmin/js/dashboard.js') }}"></script>

    @stack('scripts')

    </body>
    </html>
