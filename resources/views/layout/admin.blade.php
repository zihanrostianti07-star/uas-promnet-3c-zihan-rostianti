<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Admin Hotel Indigo Bandung</title>

    <!-- SEO Optimization -->
    <meta name="description" content="Panel admin Sistem Reservasi Hotel Indigo Bandung">
    <meta name="author" content="Admin Indigo">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assetsAdmin/images/favicon.ico') }}">

    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/custom.css') }}">
    @stack('styles')
</head>

<body>

    @include('layout.sidebar-admin')

    <!-- ==========================================
         START: Main Content Area
         ========================================== -->
    <div class="main-wrapper">

        <!-- START: Top Navbar Component -->
        <header class="navbar-custom">
            <div class="navbar-left">
                <!-- Desktop sidebar toggle (visible on large screens only) -->
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <!-- Mobile sidebar toggle -->
                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>

                <!-- Quick Actions Dropdown -->
                <div class="dropdown ms-2">
                    <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false" id="quick-actions-dropdown">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-quick-action" aria-labelledby="quick-actions-dropdown">
                        <li class="dropdown-header">Aksi Cepat</li>
                        <li><a class="dropdown-item" href="{{ route('admin.kamar.create') }}"><i class="bi bi-door-open"></i> Kamar Baru</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.tipe-kamar.create') }}"><i class="bi bi-tags"></i> Tipe Kamar Baru</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.reservasi.index') }}"><i class="bi bi-calendar-check"></i> Lihat Reservasi</a></li>
                    </ul>
                </div>
            </div>

            <!-- Mid navbar: search pill (mencari kamar, method GET) -->
            <form action="{{ route('admin.kamar.index') }}" method="GET" class="navbar-search-wrapper">
                <input type="text" name="q" value="{{ request('q') }}" class="navbar-search-input"
                    placeholder="Cari nama kamar..." id="main-search">
                <button type="submit" class="navbar-search-btn" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <!-- Right actions -->
            <div class="navbar-actions">
                <!-- Fullscreen Toggle -->
                <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
                    <i class="bi bi-arrows-fullscreen"></i>
                </button>

                <!-- Profile Dropdown -->
                <div class="dropdown ms-2">
                    <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false" id="profile-dropdown">
                        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Profile Image" class="navbar-profile-img">
                        <span class="navbar-profile-name d-none d-md-inline">{{ Auth::user()->name }}</span>
                        <i class="bi bi-chevron-down navbar-profile-caret"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                        <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
                        <li><a class="dropdown-item" href="{{ route('user.beranda') }}"><i class="bi bi-house"></i> Lihat Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            {{-- Logout harus lewat POST + @csrf --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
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

        <!-- START: Page Content Area -->
        <div class="card p-4 border-light shadow-sm text-center">
            @yield('content')
        </div>
        <!-- END: Page Content Area -->

        <!-- START: Footer Component -->
        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo">
                    <i class="bi bi-asterisk"></i> Admin Indigo
                </span>
                <span class="footer-separator">|</span>
                <span class="footer-copy">&copy; 2026 Proyek UAS Pemrograman Internet &bull; Template
                    <a href="https://sparkadminpro.gumroad.com/" target="_blank">Spark Admin</a> by
                    <a href="https://www.themewagon.com/" target="_blank">ThemeWagon</a></span>
            </div>
            <div class="footer-right">
                <ul class="footer-links">
                    <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard</a></li>
                    <li><a href="{{ route('admin.reservasi.index') }}" class="footer-link">Reservasi</a></li>
                    <li><a href="{{ route('user.beranda') }}" class="footer-link">Lihat Website</a></li>
                </ul>
            </div>
        </footer>
        <!-- END: Footer Component -->
    </div>
    <!-- ==========================================
         END: Main Content Area
         ========================================== -->

    <!-- Local Third-Party Libraries Script dependencies -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <!-- Local dashboard interactions controller -->
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>
