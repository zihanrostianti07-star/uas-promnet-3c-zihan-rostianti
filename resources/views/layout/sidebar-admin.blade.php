<!-- ==========================================
     START: Sidebar Component (Spark Admin)
     route() untuk link, request()->routeIs() untuk menu aktif
     ========================================== -->
<div class="sidebar-wrapper" id="sidebar">

    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>Admin Indigo</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">

        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>

            <!-- dashboard -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       id="menu-overview" title="Dashboard">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- tipe kamar (tabel induk) -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.tipe-kamar.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.tipe-kamar.*') ? 'active' : '' }}"
                       id="menu-tipe-kamar" title="Tipe Kamar">
                        <i class="bi bi-tags"></i>
                        <span>Tipe Kamar</span>
                    </a>
                </li>
            </ul>

            <!-- data kamar (tabel anak) -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kamar.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.kamar.*') ? 'active' : '' }}"
                       id="menu-kamar" title="Data Kamar">
                        <i class="bi bi-door-open"></i>
                        <span>Data Kamar</span>
                    </a>
                </li>
            </ul>

            <!-- data reservasi (transaksi penjualan) -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.reservasi.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}"
                       id="menu-reservasi" title="Data Reservasi">
                        <i class="bi bi-calendar-check"></i>
                        <span>Data Reservasi</span>
                    </a>
                </li>
            </ul>

            <!-- data pengguna -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pengguna.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                       id="menu-pengguna" title="Data Pengguna">
                        <i class="bi bi-people"></i>
                        <span>Data Pengguna</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Profile Card (nama dan email admin yang sedang login) -->
    <div class="sidebar-profile">
        <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="{{ Auth::user()->name }}" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>
<!-- ==========================================
     END: Sidebar Component
     ========================================== -->
