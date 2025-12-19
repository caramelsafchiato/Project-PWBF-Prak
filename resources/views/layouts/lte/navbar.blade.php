<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            {{-- Tombol Toggle Sidebar --}}
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>

            {{-- LOGIKA PENENTUAN ROUTE HOME & PROFILE BERDASARKAN ID ROLE --}}
            @auth
                @php
                    $roleId = session('user_role');
                    
                    // Default values
                    $homeRoute = 'site.home'; 
                    $labelPanel = 'RSHP System';
                    $profileRouteName = ''; // Default kosong

                    if ($roleId == 1) {
                        $homeRoute = 'admin.dashboard';
                        $labelPanel = 'Administrator';
                        $profileRouteName = 'admin.profile'; // Ganti jika route admin beda
                    } elseif ($roleId == 2) {
                        $homeRoute = 'dokter.dashboard';
                        $labelPanel = 'Panel Dokter';
                        $profileRouteName = 'dokter.profile'; // Route yang sudah kita buat
                    } elseif ($roleId == 3) {
                        $homeRoute = 'perawat.dashboard';
                        $labelPanel = 'Panel Perawat';
                        $profileRouteName = 'perawat.profile';
                    } elseif ($roleId == 4) {
                        $homeRoute = 'resepsionis.dashboard';
                        $labelPanel = 'Resepsionis';
                        $profileRouteName = 'resepsionis.profile';
                    } elseif ($roleId == 5) {
                        $homeRoute = 'pemilik.dashboard';
                        $labelPanel = 'Area Pemilik';
                        $profileRouteName = 'pemilik.profile';
                    }

                    // Cek apakah route profile ada, jika tidak pakai '#'
                    $finalProfileLink = ($profileRouteName && Route::has($profileRouteName)) ? route($profileRouteName) : '#';
                @endphp
                
                {{-- Tombol Home Dinamis --}}
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route($homeRoute) }}" class="nav-link">Home</a>
                </li>

                {{-- Label Panel --}}
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-bold text-uppercase text-primary">
                        | &nbsp; {{ $labelPanel }}
                    </span>
                </li>

            {{-- JIKA BELUM LOGIN (GUEST) --}}
            @else
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('site.home') }}" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('site.layanan') }}" class="nav-link">Layanan</a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('site.struktur') }}" class="nav-link">Struktur</a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('site.visi') }}" class="nav-link">Visi Misi</a>
                </li>
            @endauth
        </ul>
        <ul class="navbar-nav ms-auto">
            
            {{-- KANAN: JIKA SUDAH LOGIN --}}
            @auth
                {{-- Fullscreen Toggle --}}
                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                    </a>
                </li>

                {{-- User Menu Dropdown --}}
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow" alt="User Image" />
                        <span class="d-none d-md-inline">{{ Auth::user()->nama ?? 'User' }}</span>
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                        <li class="user-header text-bg-primary">
                            <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow" alt="User Image" />
                            <p>
                                {{ Auth::user()->nama ?? 'User' }}
                                <small>{{ session('user_role_name') ?? 'Guest' }}</small>
                            </p>
                        </li>
                        
                        <li class="user-footer">
                            {{-- TOMBOL PROFILE DINAMIS --}}
                            <a href="{{ $finalProfileLink }}" class="btn btn-default btn-flat">Profile</a>
                            
                            {{-- Tombol Logout --}}
                            <a href="{{ route('logout') }}" 
                               class="btn btn-default btn-flat float-end"
                               onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                               Sign out
                            </a>
                            <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>

            {{-- KANAN: JIKA BELUM LOGIN --}}
            @else
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm mt-1">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </li>
            @endauth

        </ul>
        </div>
</nav>