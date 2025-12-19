<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="#" class="brand-link">
            <img src="{{ asset('images/logo-rshp.png') }}" alt="RSHP Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">RSHP System</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation">
                
                {{-- Ambil Role & ID dari Session --}}
                @php 
                    $roleId = session('user_role'); 
                    $roleName = session('user_role_name');
                @endphp

                {{-- ================================================= --}}
                {{-- MENU PUBLIK (Hanya tampil jika BELUM LOGIN) --}}
                {{-- ================================================= --}}
                @if(!Auth::check())
                    <li class="nav-header">INFORMASI PUBLIK</li>

                    <li class="nav-item">
                        <a href="{{ route('site.home') }}" class="nav-link {{ request()->routeIs('site.home') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-house-fill"></i> <p>Home</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('site.layanan') }}" class="nav-link {{ request()->routeIs('site.layanan') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-medical-fill"></i> <p>Layanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('site.struktur') }}" class="nav-link {{ request()->routeIs('site.struktur') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-diagram-3-fill"></i> <p>Struktur</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('site.visi') }}" class="nav-link {{ request()->routeIs('site.visi') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-lightbulb-fill"></i> <p>Visi Misi</p>
                        </a>
                    </li>
                    
                    <li class="nav-item mt-3">
                        <a href="{{ route('login') }}" class="nav-link bg-success text-white">
                            <i class="nav-icon bi bi-box-arrow-in-right"></i> <p>Login</p>
                        </a>
                    </li>
                    
                @else
                
                {{-- ================================================= --}}
                {{-- 1. DASHBOARD (SEMUA ROLE BISA LIHAT - Jika SUDAH LOGIN) --}}
                {{-- ================================================= --}}
                <li class="nav-item">
                    @php
                        $dashboardRoute = 'admin.dashboard';
                        if ($roleId == 2) $dashboardRoute = 'dokter.dashboard';
                        elseif ($roleId == 3) $dashboardRoute = 'perawat.dashboard';
                        elseif ($roleId == 4) $dashboardRoute = 'resepsionis.dashboard';
                        elseif ($roleId == 5) $dashboardRoute = 'pemilik.dashboard';
                    @endphp
                    
                    <a href="{{ route($dashboardRoute) }}" class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                
                {{-- ================================================= --}}
                {{-- 2. ROLE: ADMINISTRATOR (ID: 1) --}}
                {{-- ... (lanjutan kode Admin) ... --}}
                @if($roleId == 1)
                    <li class="nav-header">ADMINISTRATOR</li>

                    {{-- === DROPDOWN 1: MASTER DATA === --}}
                    <li class="nav-item {{ request()->routeIs('admin.*') && !request()->routeIs('admin.dashboard') && !request()->routeIs('admin.temu_dokter.*') && !request()->routeIs('admin.rekam_medis.*') && !request()->routeIs('admin.data_tindakan.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.*') && !request()->routeIs('admin.dashboard') && !request()->routeIs('admin.temu_dokter.*') && !request()->routeIs('admin.rekam_medis.*') && !request()->routeIs('admin.data_tindakan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-box-seam-fill"></i>
                            <p>
                                Master Data
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item"><a href="{{ route('admin.data_user.index') }}" class="nav-link {{ request()->routeIs('admin.data_user.*') ? 'active' : '' }}"><i class="nav-icon bi bi-people-fill"></i> <p>Data User</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.management_role.index') }}" class="nav-link {{ request()->routeIs('admin.management_role.*') ? 'active' : '' }}"><i class="nav-icon bi bi-shield-lock-fill"></i> <p>Management Role</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.data_pemilik.index') }}" class="nav-link {{ request()->routeIs('admin.data_pemilik.*') ? 'active' : '' }}"><i class="nav-icon bi bi-person-badge-fill"></i> <p>Data Pemilik</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.jenis_hewan.index') }}" class="nav-link {{ request()->routeIs('admin.jenis_hewan.*') ? 'active' : '' }}"><i class="nav-icon bi bi-github"></i> <p>Jenis Hewan</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.ras_hewan.index') }}" class="nav-link {{ request()->routeIs('admin.ras_hewan.*') ? 'active' : '' }}"><i class="nav-icon bi bi-gitlab"></i> <p>Ras Hewan</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.data_pet.index') }}" class="nav-link {{ request()->routeIs('admin.data_pet.*') ? 'active' : '' }}"><i class="nav-icon bi bi-heart-pulse-fill"></i> <p>Data Pet</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.data_kategori.index') }}" class="nav-link {{ request()->routeIs('admin.data_kategori.*') ? 'active' : '' }}"><i class="nav-icon bi bi-tags-fill"></i> <p>Data Kategori</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.kategori_klinis.index') }}" class="nav-link {{ request()->routeIs('admin.kategori_klinis.*') ? 'active' : '' }}"><i class="nav-icon bi bi-hospital-fill"></i> <p>Kategori Klinis</p></a></li>
                            <li class="nav-item"><a href="{{ route('admin.kode_tindakan_terapi.index') }}" class="nav-link {{ request()->routeIs('admin.kode_tindakan_terapi.*') ? 'active' : '' }}"><i class="nav-icon bi bi-prescription2"></i> <p>Tindakan Terapi</p></a></li>
                        </ul>
                    </li>

                    {{-- === DROPDOWN 2: TRANSAKSIONAL === --}}
                    <li class="nav-item {{ request()->routeIs('admin.temu_dokter.*') || request()->routeIs('admin.rekam_medis.*') || request()->routeIs('admin.data_tindakan.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.temu_dokter.*') || request()->routeIs('admin.rekam_medis.*') || request()->routeIs('admin.data_tindakan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-cart-check-fill"></i>
                            <p>
                                Transaksional
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.temu_dokter.index') }}" class="nav-link {{ request()->routeIs('admin.temu_dokter.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-calendar-check-fill"></i> <p>Temu Dokter</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.rekam_medis.index') }}" class="nav-link {{ request()->routeIs('admin.rekam_medis.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-file-earmark-medical-fill"></i> <p>Rekam Medis</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.data_tindakan.index') }}" class="nav-link {{ request()->routeIs('admin.data_tindakan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-bandaid-fill"></i> <p>Data Tindakan</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- ================================================= --}}
                {{-- 3. ROLE: DOKTER (ID: 2) --}}
                {{-- ================================================= --}}
                @if($roleId == 2)
                    <li class="nav-header">PANEL DOKTER</li>
                    <li class="nav-item">
                        <a href="{{ route('dokter.rekam_medis.index') }}" class="nav-link {{ request()->routeIs('dokter.rekam_medis.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard2-pulse-fill"></i>
                            <p>Rekam Medis</p>
                        </a>
                    </li>
                @endif

                {{-- ================================================= --}}
                {{-- 4. ROLE: PERAWAT (ID: 3) --}}
                {{-- ================================================= --}}
                @if($roleId == 3)
                    <li class="nav-header">PANEL PERAWAT</li>
                    <li class="nav-item">
                        <a href="{{ route('perawat.rekam_medis.index') }}" class="nav-link {{ request()->routeIs('perawat.rekam_medis.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-medical-fill"></i>
                            <p>Rekam Medis</p>
                        </a>
                    </li>
                @endif

                {{-- ================================================= --}}
                {{-- 5. ROLE: RESEPSIONIS (ID: 4) --}}
                {{-- ================================================= --}}
                @if($roleId == 4)
                    <li class="nav-header">PANEL RESEPSIONIS</li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.data_pemilik.index') }}" class="nav-link {{ request()->routeIs('resepsionis.data_pemilik.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge-fill"></i>
                            <p>Data Pemilik</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.data_pet.index') }}" class="nav-link {{ request()->routeIs('resepsionis.data_pet.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-heart-pulse-fill"></i>
                            <p>Data Pet</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('resepsionis.temu_dokter.index') }}" class="nav-link {{ request()->routeIs('resepsionis.temu_dokter.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-calendar-check-fill"></i>
                            <p>Temu Dokter</p>
                        </a>
                    </li>
                @endif

                {{-- ================================================= --}}
                {{-- 6. ROLE: PEMILIK (ID: 5) --}}
                {{-- ================================================= --}}
                @if($roleId == 5)
                    <li class="nav-header">PEMILIK HEWAN</li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.data_pet.index') }}" class="nav-link {{ Route::is('pemilik.data_pet.*') ? 'active' : '' }}"> 
                            <i class="nav-icon bi bi-heart-pulse-fill"></i>
                            <p>Data Hewan Saya</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pemilik.rekam_medis.index') }}" class="nav-link {{ Route::is('pemilik.rekam_medis.*') ? 'active' : '' }}"> 
                            <i class="nav-icon bi bi-file-medical-fill"></i>
                            <p>Riwayat Rekam Medis</p>
                        </a>
                    </li>
                @endif

                {{-- ================================================= --}}
                {{-- LOGOUT (Semua Role Punya, hanya tampil jika SUDAH LOGIN) --}}
                {{-- ================================================= --}}
                @if(Auth::check())
                    <li class="nav-item mt-3">
                        <a href="{{ route('logout') }}" class="nav-link bg-danger text-white"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endif
                
                {{-- Penutup dari @else (yang dibuka di atas untuk menu Dashboard) --}}
                @endif 

            </ul>
        </nav>
    </div>
</aside>