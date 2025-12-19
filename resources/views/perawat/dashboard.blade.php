@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard Perawat</h3>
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
            <div class="alert alert-info shadow-sm mb-4">
                <h4 class="alert-heading"><i class="bi bi-heart-pulse-fill me-2"></i> Halo, Perawat {{ session('user_name') }}!</h4>
                <hr>
                <p class="mb-0">Selamat bertugas. Silakan input <strong>Pemeriksaan Awal</strong> untuk pasien yang baru datang agar bisa segera ditangani Dokter.</p>
            </div>

            <div class="row">
                
                {{-- 1. Pasien Menunggu (Shortcut ke Input) --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-warning shadow-sm">
                        <div class="inner">
                            <h3>{{ $pasienMenunggu ?? 0 }}</h3>
                            <p>Antrian Pasien Baru</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-clipboard-data-fill"></i>
                        </div>
                        <a href="{{ route('perawat.rekam_medis.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            Input Pemeriksaan <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 2. Pasien Sedang Diperiksa Dokter --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success shadow-sm">
                        <div class="inner">
                            <h3>{{ $pasienDiproses ?? 0 }}</h3>
                            <p>Sedang Diperiksa Dokter</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-activity"></i>
                        </div>
                        <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Lihat Status <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                 {{-- 3. Shortcut Cepat --}}
                 <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-primary shadow-sm">
                        <div class="inner">
                            <h3>Akses</h3>
                            <p>Riwayat Pemeriksaan</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-file-earmark-medical"></i>
                        </div>
                        <a href="{{ route('perawat.rekam_medis.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Buka Daftar Pasien <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

            </div>
            
            {{-- Panduan Singkat --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card card-outline card-info">
                        <div class="card-header">
                            <h3 class="card-title">Alur Kerja Perawat</h3>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Pasien datang dan mendaftar di Resepsionis.</li>
                                <li>Data pasien muncul di menu <strong>Rekam Medis</strong> atau kotak "Antrian Pasien Baru".</li>
                                <li>Klik tombol <strong>Input</strong> untuk mengisi <strong>Anamnesa, Temuan Klinis, dan Diagnosa Awal</strong>.</li>
                                <li>Setelah disimpan, data pasien akan diteruskan ke komputer Dokter.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection