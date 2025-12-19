@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard Resepsionis</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            {{-- Ucapan Selamat Datang --}}
            <div class="alert alert-primary shadow-sm mb-4">
                <h4 class="alert-heading"><i class="bi bi-person-badge-fill me-2"></i> Selamat Datang, {{ session('user_name') }}!</h4>
                <p class="mb-0">Anda login sebagai <strong>Resepsionis</strong>. Silakan kelola pendaftaran pasien (Temu Dokter) di bawah ini.</p>
            </div>

            {{-- Statistik Hari Ini --}}
            <div class="row">
                
                {{-- 1. Total Pasien Hari Ini --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-info shadow-sm">
                        <div class="inner">
                            <h3>{{ $totalHariIni ?? 0 }}</h3>
                            <p>Total Pasien Hari Ini</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <a href="{{ route('resepsionis.temu_dokter.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Lihat Semua <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 2. Pasien Menunggu (Belum Diperiksa) --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-warning shadow-sm">
                        <div class="inner">
                            <h3>{{ $menunggu ?? 0 }}</h3>
                            <p>Antrian Menunggu</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <a href="{{ route('resepsionis.temu_dokter.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            Cek Antrian <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 3. Shortcut Pendaftaran Baru --}}
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-success shadow-sm">
                        <div class="inner">
                            <h3>Baru</h3>
                            <p>Registrasi Pasien</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-plus-circle-fill"></i>
                        </div>
                        <a href="{{ route('resepsionis.temu_dokter.create') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Input Pendaftaran <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

            </div>

            {{-- Menu Cepat (Grid) --}}
            <h5 class="mb-3 mt-2 fw-bold text-secondary">Menu Cepat</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="{{ route('resepsionis.temu_dokter.create') }}" class="card text-decoration-none h-100 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-file-earmark-plus text-primary display-4 mb-3"></i>
                            <h5 class="card-title fw-bold text-dark">Pendaftaran Baru</h5>
                            <p class="card-text text-muted small">Input pasien yang baru datang (Walk-in) untuk temu dokter.</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-3">
                    <a href="{{ route('resepsionis.temu_dokter.index') }}" class="card text-decoration-none h-100 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-list-check text-warning display-4 mb-3"></i>
                            <h5 class="card-title fw-bold text-dark">Daftar Antrian</h5>
                            <p class="card-text text-muted small">Lihat status antrian pasien (Menunggu, Diperiksa, Selesai).</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 mb-3">
                    {{-- Tombol dummy dulu jika Kasir belum dibuat --}}
                    <a href="#" class="card text-decoration-none h-100 shadow-sm hover-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-cash-coin text-success display-4 mb-3"></i>
                            <h5 class="card-title fw-bold text-dark">Kasir (Segera)</h5>
                            <p class="card-text text-muted small">Menu pembayaran layanan akan tersedia di sini.</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <style>
        .hover-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            border-color: #0d6efd;
        }
    </style>
@endsection