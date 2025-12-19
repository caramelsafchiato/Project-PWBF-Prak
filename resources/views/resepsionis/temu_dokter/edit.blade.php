@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Edit Temu Dokter</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('resepsionis.temu_dokter.index') }}">Temu Dokter</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header"><h3 class="card-title">Form Perubahan Data</h3></div>
                        
                        <form action="{{ route('resepsionis.temu_dokter.update', $temuDokter->idreservasi_dokter) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="card-body">
                                
                                {{-- 1. Info Pasien (Read Only) --}}
                                <div class="alert alert-light border mb-4">
                                    <i class="bi bi-info-circle-fill text-warning me-2"></i>
                                    <strong>Pasien:</strong> {{ $temuDokter->pet->nama }} | 
                                    <strong>Jenis:</strong> {{ $temuDokter->pet->jenisHewan->nama_jenis_hewan ?? '-' }} |
                                    <strong>Pemilik:</strong> {{ $temuDokter->pet->pemilik->user->nama }}
                                </div>

                                {{-- 2. Dokter Tujuan --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Dokter Tujuan</label>
                                    <select class="form-select" name="idrole_user" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        @foreach($daftarDokter as $dokter)
                                            <option value="{{ $dokter->idrole_user }}" {{ $temuDokter->idrole_user == $dokter->idrole_user ? 'selected' : '' }}>
                                                drh. {{ $dokter->user->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- 3. Waktu Temu --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Waktu Temu Dokter</label>
                                    {{-- Format datetime-local butuh Y-m-d\TH:i --}}
                                    <input type="datetime-local" class="form-control" name="waktu_daftar" 
                                           value="{{ date('Y-m-d\TH:i', strtotime($temuDokter->waktu_daftar)) }}" required>
                                </div>

                                {{-- 4. Keluhan --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Keluhan / Tujuan</label>
                                    <textarea class="form-control" name="keluhan" rows="3" required>{{ $temuDokter->keluhan }}</textarea>
                                </div>

                                {{-- 5. Status --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status</label>
                                    <select class="form-select" name="status" required>
                                        <option value="Menunggu" {{ $temuDokter->status == 'Menunggu' ? 'selected' : '' }}>Menunggu (Antrian Perawat)</option>
                                        <option value="Proses" {{ $temuDokter->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                        <option value="Selesai" {{ $temuDokter->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Batal" {{ $temuDokter->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                </div>

                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('resepsionis.temu_dokter.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection