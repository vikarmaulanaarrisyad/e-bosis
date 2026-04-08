<aside class="main-sidebar elevation-4 sidebar-light-primary">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" class="brand-link nav-bg-primary">
        {{--  <img src="" alt="Logo" class="brand-image img-circle elevation-3 bg-light" style="opacity: .8">  --}}
        <span class="brand-text font-weight-light">dafsdf</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                {{--
                @if (!empty(auth()->user()->avatar) && Storage::disk('public')->exists(auth()->user()->avatar))
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="logo" class="img-circle elevation-2"
                        style="width: 35px; height: 35px;">
                @else
                    <img src="{{ asset('AdminLTE/dist/img/user1-128x128.jpg') }}" alt="logo"
                        class="img-circle elevation-2" style="width: 35px; height: 35px;">
                @endif
                --}}

                @if (!empty(auth()->user()->foto) && Storage::disk('public')->exists(auth()->user()->foto))
                    <img src="{{ Storage::url(auth()->user()->foto) }}" alt="logo" class="img-circle elevation-2"
                        style="width: 35px; height: 35px;">
                @else
                    <img src="{{ asset('AdminLTE/dist/img/user1-128x128.jpg') }}" alt="logo"
                        class="img-circle elevation-2" style="width: 35px; height: 35px;">
                @endif
            </div>
            <div class="info">
                <a href="{{ route('profile.show') }}" class="d-block" data-toggle="tooltip" data-placement="top"
                    title="Edit Profil">
                    {{ auth()->user()->name }}
                    <i class="fas fa-pencil-alt ml-2 text-sm text-primary"></i>
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column " data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Pendapatan -->
                @if (auth()->user()->hasRole('admin'))
                    <li
                        class="nav-item has-treeview {{ request()->is('kegiatan*|jenis-belanja*') ? 'menu-open' : '' }}">
                        <a href="#"
                            class="nav-link {{ request()->is('kegiatan*|jenis-belanja*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-database"></i>
                            <p>
                                Referensi
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('kegiatan.index') }}"
                                    class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Kegiatan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('jenis-belanja.index') }}"
                                    class="nav-link {{ request()->routeIs('jenis-belanja.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Jenis Belanja</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item has-treeview {{ request()->is('pendapatan*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->is('pendapatan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-database"></i>
                            <p>
                                Rencana
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('pendapatan.index') }}"
                                    class="nav-link {{ request()->routeIs('pendapatan.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pendapatan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('belanja.index') }}"
                                    class="nav-link {{ request()->routeIs('belanja.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Belanja</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- TRANSAKSI -->
                    <li class="nav-header">TRANSAKSI</li>

                    <!-- LAPORAN -->
                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ request()->routeIs('laporan.pendapatan') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Laporan Pendapatan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->routeIs('laporan.belanja') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>Laporan Belanja</p>
                        </a>
                    </li>

                    <!-- PENGATURAN -->
                    <li class="nav-header">PENGATURAN</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>
                @endif

                <!-- Transaksi -->
                @if (auth()->user()->role === 'bendahara')
                    {{-- ================= KEUANGAN ================= --}}
                    <li class="nav-header">KEUANGAN</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice-dollar"></i>
                            <p>Pengeluaran</p>
                        </a>
                    </li>
                @endif

                {{-- ================= LAPORAN ================= --}}
                <li class="nav-header">LAPORAN</li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>
                            Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan BKU</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Laporan Kegiatan</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- ================= PENGATURAN ================= --}}
                <li class="nav-header">PENGATURAN</li>

                <li class="nav-item">
                    <a href="{{ route('profile.show') }}" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profile</p>
                    </a>
                </li>

                @if (auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User Management</p>
                        </a>
                    </li>
                @endif

                <!-- Logout -->
                <li class="nav-item mt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link bg-danger text-white text-left"
                            style="border: none; width: 100%;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>
