<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link">
        <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">LyzeeStore</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Admin' }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Produk Digiflazz -->
                <li class="nav-header">Produk Digiflazz</li>
                <li class="nav-item {{ request()->routeIs('admin.products.digiflazz*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.products.digiflazz*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bolt"></i>
                        <p>
                            Produk Digiflazz
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.digiflazz') }}" class="nav-link {{ request()->routeIs('admin.products.digiflazz') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Produk Digiflazz</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.digiflazz.create') }}" class="nav-link {{ request()->routeIs('admin.products.digiflazz.create') ? 'active' : '' }}">
                                <i class="fas fa-plus-circle nav-icon"></i>
                                <p>Tambah Produk Digiflazz</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Produk Joki Game -->
                <li class="nav-header">Produk Joki Game</li>
                <li class="nav-item {{ request()->routeIs('admin.products.joki*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.products.joki*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-gamepad"></i>
                        <p>
                            Produk Joki Game
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.joki') }}" class="nav-link {{ request()->routeIs('admin.products.joki') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Produk Joki Game</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.joki.create') }}" class="nav-link {{ request()->routeIs('admin.products.joki.create') ? 'active' : '' }}">
                                <i class="fas fa-plus-circle nav-icon"></i>
                                <p>Tambah Produk Joki Game</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Produk Akun Game -->
                <li class="nav-header">Produk Akun Game</li>
                <li class="nav-item {{ request()->routeIs('admin.products.akun*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.products.akun*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Produk Akun Game
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.akun') }}" class="nav-link {{ request()->routeIs('admin.products.akun') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Produk Akun Game</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.akun.create') }}" class="nav-link {{ request()->routeIs('admin.products.akun.create') ? 'active' : '' }}">
                                <i class="fas fa-plus-circle nav-icon"></i>
                                <p>Tambah Produk Akun Game</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Produk Umum -->
                <li class="nav-header">Produk Umum</li>
                <li class="nav-item {{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.digiflazz*') && !request()->routeIs('admin.products.joki*') && !request()->routeIs('admin.products.akun*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.digiflazz*') && !request()->routeIs('admin.products.joki*') && !request()->routeIs('admin.products.akun*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                            Produk Umum
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Daftar Produk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.create') }}" class="nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Tambah Produk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.import') }}" class="nav-link {{ request()->routeIs('admin.products.import') ? 'active' : '' }}">
                                <i class="fas fa-file-import nav-icon"></i>
                                <p>Impor Produk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.analytics') }}" class="nav-link {{ request()->routeIs('admin.products.analytics') ? 'active' : '' }}">
                                <i class="fas fa-chart-line nav-icon"></i>
                                <p>Analisis Produk</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Pesanan -->
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shopping-bag"></i>
                        <p>Pesanan</p>
                    </a>
                </li>

                <!-- Pembayaran -->
                <li class="nav-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-credit-card"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>

                <!-- Pelanggan -->
                <li class="nav-item">
                    <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <!-- Admin / Tim -->
                <li class="nav-item">
                    <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>Admin / Tim</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
