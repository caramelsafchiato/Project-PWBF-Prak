@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Edit Data Pemeriksaan</h3></div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header"><h3 class="card-title">Revisi Data Pemeriksaan</h3></div>
                        
                        {{-- Pastikan route name pakai underscore (_) --}}
                        <form action="{{ route('perawat.rekam_medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="card-body">
                                
                                {{-- Info Pasien (Read Only) --}}
                                <div class="alert alert-light border mb-4">
                                    <i class="bi bi-person-vcard text-warning me-2"></i>
                                    <strong>Pasien:</strong> {{ $rekamMedis->pet->nama }} | 
                                    <strong>Pemilik:</strong> {{ $rekamMedis->pet->pemilik->user->nama }}
                                </div>

                                {{-- 1. Anamnesa --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Anamnesa (Keluhan/Riwayat)</label>
                                    <textarea class="form-control" name="anamnesa" rows="3" required>{{ $rekamMedis->anamnesa }}</textarea>
                                </div>

                                {{-- 2. Temuan Klinis --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Temuan Klinis (Hasil Periksa)</label>
                                    <textarea class="form-control" name="temuan_klinis" rows="3" required>{{ $rekamMedis->temuan_klinis }}</textarea>
                                </div>

                                {{-- 3. Diagnosa --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Diagnosa (Sementara)</label>
                                    <textarea class="form-control" name="diagnosa" rows="2" required>{{ $rekamMedis->diagnosa }}</textarea>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('perawat.rekam_medis.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection