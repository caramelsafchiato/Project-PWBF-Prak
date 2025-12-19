@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Temu Dokter</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.temu_dokter.index') }}">Temu Dokter</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Buat Reservasi Baru</h3>
                        </div>
                        
                        <form action="{{ route('admin.temu_dokter.store') }}" method="POST">
                            @csrf 
                            
                            <div class="card-body">
                                
                                {{-- Info Waktu Otomatis --}}
                                <div class="alert alert-info border-0 shadow-sm mb-4">
                                    <i class="bi bi-clock-history me-2"></i> 
                                    Waktu pendaftaran akan tercatat otomatis saat ini: <strong>{{ now()->format('d M Y H:i') }}</strong>
                                </div>

                                {{-- PILIH PASIEN (Standard Dropdown) --}}
                                <div class="mb-3">
                                    <label for="idpet" class="form-label fw-bold">Pilih Pasien (Hewan)</label>
                                    <select class="form-select @error('idpet') is-invalid @enderror" 
                                            id="idpet" 
                                            name="idpet" required>
                                        <option value="">-- Pilih Hewan --</option>
                                        @foreach($pets as $pet)
                                            <option value="{{ $pet->idpet }}" {{ old('idpet') == $pet->idpet ? 'selected' : '' }}>
                                                {{ $pet->nama }} (Pemilik: {{ $pet->pemilik->user->nama ?? '-' }} - {{ $pet->rasHewan->nama_ras ?? '' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idpet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- PILIH DOKTER (Standard Dropdown) --}}
                                <div class="mb-3">
                                    <label for="idrole_user" class="form-label fw-bold">Pilih Dokter</label>
                                    <select class="form-select @error('idrole_user') is-invalid @enderror" 
                                            id="idrole_user" 
                                            name="idrole_user" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach($dokters as $d)
                                            <option value="{{ $d->idrole_user }}" {{ old('idrole_user') == $d->idrole_user ? 'selected' : '' }}>
                                                {{ $d->user->nama ?? '-' }} ({{ $d->dokter_detail->bidang_dokter ?? 'Umum' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idrole_user')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save me-1"></i> Simpan Reservasi
                                </button>
                                <a href="{{ route('admin.temu_dokter.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection