@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Rekam Medis Baru</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.rekam_medis.index') }}">Rekam Medis</a></li>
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
                            <h3 class="card-title">Isi Data Pemeriksaan</h3>
                        </div>
                        
                        <form action="{{ route('admin.rekam_medis.store') }}" method="POST">
                            @csrf 
                            
                            <div class="card-body">
                                
                                {{-- PILIH PASIEN (Dropdown Biasa) --}}
                                <div class="mb-3">
                                    <label for="idreservasi_dokter" class="form-label fw-bold">Pilih Pasien (Dari Daftar Reservasi)</label>
                                    <select class="form-select @error('idreservasi_dokter') is-invalid @enderror" 
                                            id="idreservasi_dokter" 
                                            name="idreservasi_dokter" required>
                                        <option value="">-- Pilih Pasien --</option>
                                        @foreach($reservasi as $res)
                                            <option value="{{ $res->idreservasi_dokter }}" {{ old('idreservasi_dokter') == $res->idreservasi_dokter ? 'selected' : '' }}>
                                                {{-- Format: No Urut - Nama Hewan - Tanggal --}}
                                                #{{ $res->no_urut }} - {{ $res->pet->nama }} | {{ date('d/m/Y', strtotime($res->waktu_daftar)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idreservasi_dokter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted">Hanya menampilkan reservasi yang statusnya belum selesai.</div>
                                </div>

                                <hr class="my-4">

                                {{-- ANAMNESA --}}
                                <div class="mb-3">
                                    <label for="anamnesa" class="form-label fw-bold">Anamnesa (Keluhan/Riwayat)</label>
                                    <textarea class="form-control @error('anamnesa') is-invalid @enderror" 
                                              id="anamnesa" 
                                              name="anamnesa" 
                                              rows="3" 
                                              placeholder="Contoh: Muntah 3x sejak pagi, lemas, nafsu makan turun." required>{{ old('anamnesa') }}</textarea>
                                    @error('anamnesa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- TEMUAN KLINIS --}}
                                <div class="mb-3">
                                    <label for="temuan_klinis" class="form-label fw-bold">Temuan Klinis (Hasil Periksa)</label>
                                    <textarea class="form-control @error('temuan_klinis') is-invalid @enderror" 
                                              id="temuan_klinis" 
                                              name="temuan_klinis" 
                                              rows="3" 
                                              placeholder="Contoh: Suhu 39.5°C, Mukosa pucat, Dehidrasi 5%." required>{{ old('temuan_klinis') }}</textarea>
                                    @error('temuan_klinis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- DIAGNOSA --}}
                                <div class="mb-3">
                                    <label for="diagnosa" class="form-label fw-bold">Diagnosa</label>
                                    <textarea class="form-control @error('diagnosa') is-invalid @enderror" 
                                              id="diagnosa" 
                                              name="diagnosa" 
                                              rows="2" 
                                              placeholder="Contoh: Panleukopenia / Feline Infectious Enteritis" required>{{ old('diagnosa') }}</textarea>
                                    @error('diagnosa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save me-1"></i> Simpan Pemeriksaan
                                </button>
                                <a href="{{ route('admin.rekam_medis.index') }}" class="btn btn-secondary">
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