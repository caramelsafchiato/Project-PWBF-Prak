@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Pendaftaran Temu Dokter</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    
                    {{-- 1. AREA MENAMPILKAN ERROR (PENTING BIAR TAU KENAPA GAGAL) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger shadow-sm">
                            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i> Gagal Disimpan!</h5>
                            <hr>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- MENAMPILKAN ERROR DARI CATCH (DATABASE) --}}
                    @if (session('error'))
                        <div class="alert alert-danger shadow-sm">
                            <strong>Error Sistem:</strong> {{ session('error') }}
                        </div>
                    @endif

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header"><h3 class="card-title">Form Pendaftaran Cepat</h3></div>
                        
                        <form action="{{ route('resepsionis.temu_dokter.store') }}" method="POST">
                            @csrf
                            
                            <div class="card-body">
                                
                                {{-- Info untuk User --}}
                                <div class="alert alert-info">
                                    <i class="bi bi-clock-history me-1"></i> 
                                    Waktu pendaftaran akan tercatat otomatis saat tombol <strong>Simpan</strong> ditekan.
                                </div>

                                {{-- 2. PILIH PASIEN --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Pasien (Hewan) <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg @error('idpet') is-invalid @enderror" name="idpet" required>
                                        <option value="">-- Cari Nama Hewan / Pemilik --</option>
                                        @foreach($daftarHewan as $hewan)
                                            <option value="{{ $hewan->idpet }}" {{ old('idpet') == $hewan->idpet ? 'selected' : '' }}>
                                                {{ $hewan->nama }} ({{ $hewan->jenisHewan->nama_jenis_hewan ?? '' }}) - Owner: {{ $hewan->pemilik->user->nama ?? '-' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idpet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- 3. PILIH DOKTER --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Dokter Tujuan <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg @error('idrole_user') is-invalid @enderror" name="idrole_user" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach($daftarDokter as $dokter)
                                            <option value="{{ $dokter->idrole_user }}" {{ old('idrole_user') == $dokter->idrole_user ? 'selected' : '' }}>
                                                drh. {{ $dokter->user->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idrole_user') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                
                                {{-- 4. KELUHAN PASIEN (BARU DITAMBAHKAN) --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Keluhan Pasien <span class="text-danger">*</span></label>
                                    <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror" rows="3" required placeholder="Contoh: Anjing lemas, tidak mau makan sejak 2 hari yang lalu, muntah.">{{ old('keluhan') }}</textarea>
                                    @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('resepsionis.temu_dokter.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection