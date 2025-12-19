@extends('layouts.lte.main')

@section('content')
    
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard Admin</h3>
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
                <h5 class="alert-heading"><i class="bi bi-info-circle-fill me-2"></i> Selamat Datang!</h5>
                <hr>
                <p class="mb-0">Halo, <strong>{{ session('user_name') }}</strong>. Anda login sebagai <strong>{{ session('user_role_name') }}</strong>.</p>
            </div>

            {{-- ================================================= --}}
            {{-- BAGIAN 1: TRANSAKSI (PRIORITAS TINGGI) --}}
            {{-- ================================================= --}}
            <h5 class="mb-3 fw-bold text-secondary border-bottom pb-2"><i class="bi bi-activity me-2"></i> Transaksi & Layanan</h5>
            <div class="row mb-5">
                
                {{-- 1. Temu Dokter (Reservasi) --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-primary shadow-sm">
                        <div class="inner">
                            <h3>Temu Dokter</h3>
                            <p>Reservasi & Antrian</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <a href="{{ route('admin.temu_dokter.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Kelola Reservasi <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 2. Rekam Medis --}}
                <div class="col-lg-4 col-6">
                    <div class="small-box text-bg-success shadow-sm">
                        <div class="inner">
                            <h3>Rekam Medis</h3>
                            <p>Pemeriksaan Dokter</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-clipboard2-pulse-fill"></i>
                        </div>
                        <a href="{{ route('admin.rekam_medis.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                            Lihat Rekam Medis <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- 3. Data Tindakan --}}
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-warning shadow-sm">
                        <div class="inner">
                            <h3>Tindakan</h3>
                            <p>Input Tindakan & Terapi</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-capsule"></i>
                        </div>
                        <a href="{{ route('admin.data_tindakan.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                            Input Tindakan <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- BAGIAN 2: SEMUA DATA MASTER --}}
            {{-- ================================================= --}}
            <h5 class="mb-3 fw-bold text-secondary border-bottom pb-2"><i class="bi bi-database-fill me-2"></i> Data Master</h5>
            <div class="row">

                {{-- User --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-white text-dark border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Data User</h4>
                            <p>Akun Pengguna</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <a href="{{ route('admin.data_user.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Role --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-white text-dark border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Management Role</h4>
                            <p>Hak Akses</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <a href="{{ route('admin.management_role.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Pemilik --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-white text-dark border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Data Pemilik</h4>
                            <p>Data Owner</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <a href="{{ route('admin.data_pemilik.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Pet --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-white text-dark border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Data Pet</h4>
                            <p>Data Pasien</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <a href="{{ route('admin.data_pet.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Jenis Hewan --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Jenis Hewan</h4>
                            <p>Master Jenis</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-github"></i>
                        </div>
                        <a href="{{ route('admin.jenis_hewan.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Ras Hewan --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Ras Hewan</h4>
                            <p>Master Ras</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-gitlab"></i>
                        </div>
                        <a href="{{ route('admin.ras_hewan.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Data Kategori</h4>
                            <p>Kat. Tindakan</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-tags-fill"></i>
                        </div>
                        <a href="{{ route('admin.data_kategori.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Kategori Klinis --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Data Kategori Klinis</h4>
                            <p>Kat. Klinis</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-hospital-fill"></i>
                        </div>
                        <a href="{{ route('admin.kategori_klinis.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Kode Tindakan Terapi --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-light border shadow-sm">
                        <div class="inner">
                            <h4 class="fw-bold">Kode Tindakan Terapi</h4>
                            <p>Kode Tindakan</p>
                        </div>
                        <div class="icon text-secondary opacity-25">
                            <i class="bi bi-prescription2"></i>
                        </div>
                        <a href="{{ route('admin.kode_tindakan_terapi.index') }}" class="small-box-footer link-secondary link-underline-opacity-0 link-underline-opacity-50-hover">
                            Detail <i class="bi bi-arrow-right-circle ms-1"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection