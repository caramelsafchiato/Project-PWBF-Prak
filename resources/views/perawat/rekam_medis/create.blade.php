@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Input Rekam Medis Awal</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    
                    @if($daftarPasien->isEmpty())
                        <div class="alert alert-warning shadow-sm">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                            Tidak ada pasien yang <strong>"Menunggu"</strong> saat ini.
                        </div>
                    @endif

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header"><h3 class="card-title">Form Pemeriksaan Perawat</h3></div>
                        
                        <form action="{{ route('perawat.rekam_medis.store') }}" method="POST">
                            @csrf
                            
                            <div class="card-body">
                                
                                {{-- 1. Pilih Pasien --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Pasien <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" name="idreservasi_dokter" required>
                                        <option value="">-- Pilih Antrian Pasien --</option>
                                        @foreach($daftarPasien as $p)
                                            <option value="{{ $p->idreservasi_dokter }}">
                                                #{{ $loop->iteration }} - {{ $p->pet->nama }} (Owner: {{ $p->pet->pemilik->user->nama }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Menampilkan pasien dengan status 'Menunggu'.</div>
                                </div>

                                <hr>

                                {{-- 2. Anamnesa --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Anamnesa (Keluhan/Riwayat)</label>
                                    <textarea class="form-control" name="anamnesa" rows="3" placeholder="Contoh: Muntah 3x, lemas, tidak mau makan..." required></textarea>
                                </div>

                                {{-- 3. Temuan Klinis --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Temuan Klinis (Hasil Periksa)</label>
                                    <textarea class="form-control" name="temuan_klinis" rows="3" placeholder="Contoh: Suhu 39°C, BB 4kg, Dehidrasi..." required></textarea>
                                </div>

                                {{-- 4. Diagnosa --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Diagnosa (Sementara/Awal)</label>
                                    <textarea class="form-control" name="diagnosa" rows="2" placeholder="Contoh: Suspect Panleukopenia..." required></textarea>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('perawat.rekam_medis.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary" {{ $daftarPasien->isEmpty() ? 'disabled' : '' }}>
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection