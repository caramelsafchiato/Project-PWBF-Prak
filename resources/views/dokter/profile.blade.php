@extends('layouts.lte.main')

@section('page_title', 'Profil Dokter')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="mb-0">Profil Saya</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('dokter.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Profil</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        {{-- Alert Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            {{-- KOLOM KIRI: KARTU PROFIL --}}
            <div class="col-md-4">
                <div class="card card-primary card-outline shadow-sm mb-4">
                    <div class="card-body box-profile text-center">
                        <div class="text-center mb-3">
                            <img class="profile-user-img img-fluid img-circle border-2 border-primary p-1"
                                 src="{{ asset('assets/img/user2-160x160.jpg') }}" 
                                 alt="Doctor Profile"
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        </div>

                        <h3 class="profile-username text-center fw-bold">{{ $dokter->user->nama }}</h3>
                        
                        <p class="text-muted text-center">
                            Dokter Hewan <br>
                            <span class="badge bg-primary mt-1">
                                {{ $dokter->dokter_detail->spesialisasi ?? 'Umum' }}
                            </span>
                        </p>

                        <ul class="list-group list-group-unbordered mb-3 text-start mt-4">
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-badge-ad me-2 text-secondary"></i> ID Dokter</span>
                                <span class="fw-bold">{{ $dokter->user->iduser }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-envelope me-2 text-secondary"></i> Email</span>
                                <span>{{ $dokter->user->email }}</span>
                            </li>
                            {{-- BAGIAN INI SUDAH DIGANTI DARI KONTAK JADI STATUS --}}
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-calendar-check me-2 text-secondary"></i> Status</span>
                                <span class="badge bg-primary">Aktif</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM EDIT & PASSWORD --}}
            <div class="col-md-8">
                <div class="card shadow-sm card-primary card-outline card-tabs">
                    <div class="card-header p-0 pt-1 border-bottom-0">
                        <ul class="nav nav-tabs" id="dokterTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active fw-bold" id="settings-tab" data-bs-toggle="pill" href="#settings" role="tab">
                                    <i class="bi bi-pencil-square me-1"></i> Biodata
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-bold" id="password-tab" data-bs-toggle="pill" href="#password" role="tab">
                                    <i class="bi bi-key me-1"></i> Ganti Password
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card-body">
                        <div class="tab-content">
                            
                            {{-- TAB 1: EDIT DATA (Hanya Nama & Email) --}}
                            <div class="tab-pane fade show active" id="settings" role="tabpanel">
                                <form class="form-horizontal" action="{{ route('dokter.profile.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label fw-bold">Nama Lengkap</label>
                                        <div class="col-sm-9">
                                            <input type="text" 
                                                   class="form-control @error('nama') is-invalid @enderror" 
                                                   name="nama" 
                                                   value="{{ old('nama', $dokter->user->nama) }}" 
                                                   placeholder="Nama Lengkap">
                                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label fw-bold">Email</label>
                                        <div class="col-sm-9">
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   name="email" 
                                                   value="{{ old('email', $dokter->user->email) }}" 
                                                   placeholder="email@contoh.com">
                                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="offset-sm-3 col-sm-9">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-save me-1"></i> Simpan Biodata
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            {{-- TAB 2: GANTI PASSWORD --}}
                            <div class="tab-pane fade" id="password" role="tabpanel">
                                <form class="form-horizontal" action="{{ route('dokter.profile.password') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fw-bold">Password Lama</label>
                                        <div class="col-sm-8">
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password">
                                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fw-bold">Password Baru</label>
                                        <div class="col-sm-8">
                                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" placeholder="Minimal 6 karakter">
                                            @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-4 col-form-label fw-bold">Ulangi Password</label>
                                        <div class="col-sm-8">
                                            <input type="password" class="form-control" name="new_password_confirmation">
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="offset-sm-4 col-sm-8">
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-shield-lock me-1"></i> Update Password
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection