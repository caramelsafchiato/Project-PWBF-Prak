@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard Dokter</h3>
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
                <h4 class="alert-heading"><i class="bi bi-heart-pulse-fill me-2"></i> Selamat Bertugas, Dok!</h4>
                <hr>
                <p class="mb-0">Halo, <strong>{{ session('user_name') }}</strong>. Semoga hari Anda menyenangkan dan penuh berkah.</p>
            </div>

            <div class="row">
                
                {{-- 1. Pasien Menunggu (Shortcut ke Antrian) --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-warning shadow-sm">
                        <div class="inner">
                            <h3>{{ $pasienMenunggu ?? 0 }}</h3>
                            <p>Pasien Menunggu</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        {{-- UPDATE ROUTE DI SINI --}}
                        <a href="{{ route('dokter.rekam_medis.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            Lihat Antrian & Periksa <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 2. Pasien Selesai Hari Ini --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success shadow-sm">
                        <div class="inner">
                            <h3>{{ $pasienSelesai ?? 0 }}</h3>
                            <p>Selesai Diperiksa (Hari Ini)</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        {{-- UPDATE ROUTE DI SINI (Ke halaman yang sama, karena ada riwayat di sana) --}}
                        <a href="{{ route('dokter.rekam_medis.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Lihat Riwayat <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 3. Akses Cepat (Shortcut Umum) --}}
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-primary shadow-sm">
                        <div class="inner">
                            <h3>Akses</h3>
                            <p>Mulai Pemeriksaan</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                        {{-- UPDATE ROUTE DI SINI --}}
                        <a href="{{ route('dokter.rekam_medis.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Buka Panel Rekam Medis <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection 