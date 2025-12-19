@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Data Temu Dokter</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.temu_dokter.index') }}">Temu Dokter</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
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

                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Update Reservasi</h3>
                        </div>
                        
                        <form action="{{ route('admin.temu_dokter.update', $temuDokter->idreservasi_dokter) }}" method="POST">
                            @csrf 
                            @method('PUT') 
                            
                            <div class="card-body">
                                
                                {{-- INFO READONLY --}}
                                <div class="alert alert-light border d-flex align-items-center mb-4">
                                    <i class="bi bi-info-circle-fill fs-4 me-3 text-warning"></i>
                                    <div>
                                        <strong>Nomor Urut: #{{ $temuDokter->no_urut }}</strong> <br>
                                        <small class="text-muted">ID Reservasi: {{ $temuDokter->idreservasi_dokter }}</small>
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- PILIH PASIEN --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="idpet" class="form-label fw-bold">Pasien (Hewan)</label>
                                        <select class="form-select @error('idpet') is-invalid @enderror" name="idpet" required>
                                            @foreach($pets as $pet)
                                                <option value="{{ $pet->idpet }}" {{ old('idpet', $temuDokter->idpet) == $pet->idpet ? 'selected' : '' }}>
                                                    {{ $pet->nama }} (Pemilik: {{ $pet->pemilik->user->nama ?? '-' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- PILIH DOKTER --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="idrole_user" class="form-label fw-bold">Dokter</label>
                                        <select class="form-select @error('idrole_user') is-invalid @enderror" name="idrole_user" required>
                                            @foreach($dokters as $d)
                                                <option value="{{ $d->idrole_user }}" {{ old('idrole_user', $temuDokter->idrole_user) == $d->idrole_user ? 'selected' : '' }}>
                                                    {{ $d->user->nama ?? '-' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    {{-- WAKTU TEMU --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="waktu_daftar" class="form-label fw-bold">Waktu Temu</label>
                                        <input type="datetime-local" 
                                               class="form-control @error('waktu_daftar') is-invalid @enderror" 
                                               name="waktu_daftar" 
                                               value="{{ old('waktu_daftar', date('Y-m-d\TH:i', strtotime($temuDokter->waktu_daftar))) }}" 
                                               required>
                                    </div>

                                    {{-- UPDATE STATUS (DROPDOWN) --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label fw-bold">Status Reservasi</label>
                                        <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                            <option value="Belum" {{ old('status', $temuDokter->status) == 'Belum' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Proses" {{ old('status', $temuDokter->status) == 'Proses' ? 'selected' : '' }}>Proses</option>
                                            <option value="Selesai" {{ old('status', $temuDokter->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Batal" {{ old('status', $temuDokter->status) == 'Batal' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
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