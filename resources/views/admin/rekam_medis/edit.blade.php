@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Rekam Medis</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.rekam_medis.index') }}">Rekam Medis</a></li>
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
                    
                    {{-- Alert Error --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Update Data Pemeriksaan</h3>
                        </div>
                        
                        <form action="{{ route('admin.rekam_medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
                            @csrf 
                            @method('PUT') {{-- Method PUT untuk Update --}}
                            
                            <div class="card-body">
                                
                                {{-- INFO PASIEN (READ ONLY) --}}
                                <div class="alert alert-light border d-flex align-items-start mb-4">
                                    <i class="bi bi-person-vcard fs-2 me-3 text-primary"></i>
                                    <div>
                                        <strong>Pasien:</strong> {{ $rekamMedis->pet->nama ?? '-' }} 
                                        <span class="text-muted">({{ $rekamMedis->pet->jenis_kelamin == 'J' ? 'Jantan' : 'Betina' }} - {{ $rekamMedis->pet->rasHewan->nama_ras ?? '' }})</span>
                                        <br>
                                        <strong>Pemilik:</strong> {{ $rekamMedis->pet->pemilik->user->nama ?? '-' }}
                                        <br>
                                        <small class="text-muted">
                                            Tanggal Periksa: {{ date('d F Y, H:i', strtotime($rekamMedis->created_at)) }}
                                        </small>
                                    </div>
                                </div>

                                {{-- FORM EDIT --}}
                                
                                {{-- ANAMNESA --}}
                                <div class="mb-3">
                                    <label for="anamnesa" class="form-label fw-bold">Anamnesa (Keluhan/Riwayat)</label>
                                    <textarea class="form-control @error('anamnesa') is-invalid @enderror" 
                                              id="anamnesa" 
                                              name="anamnesa" 
                                              rows="3" 
                                              required>{{ old('anamnesa', $rekamMedis->anamnesa) }}</textarea>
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
                                              required>{{ old('temuan_klinis', $rekamMedis->temuan_klinis) }}</textarea>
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
                                              required>{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
                                    @error('diagnosa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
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