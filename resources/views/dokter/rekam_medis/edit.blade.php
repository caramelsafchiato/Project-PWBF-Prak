@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Edit Tindakan Pasien</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Dokter</a></li>
                        <li class="breadcrumb-item active">Edit Tindakan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    
                    {{-- Info Pasien (Read Only) --}}
                    <div class="alert alert-light border shadow-sm mb-4">
                        <i class="bi bi-person-vcard text-info me-2"></i>
                        <strong>Pasien:</strong> {{ $rekamMedis->pet->nama }} | 
                        <strong>Pemilik:</strong> {{ $rekamMedis->pet->pemilik->user->nama ?? '-' }} |
                        <strong>Tgl:</strong> {{ date('d-m-Y', strtotime($rekamMedis->created_at)) }}
                    </div>

                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Form Revisi Tindakan</h3>
                        </div>
                        
                        <form action="{{ route('dokter.rekam_medis.update', $rekamMedis->idrekam_medis) }}" method="POST">
                            @csrf 
                            @method('PUT')
                            
                            <div class="card-body">
                                <div class="alert alert-warning border mb-4">
                                    <small><i class="bi bi-pencil-square me-1"></i> Silakan ubah data di bawah ini jika ada kesalahan input sebelumnya.</small>
                                </div>
                                
                                {{-- Pilihan Tindakan --}}
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Jenis Tindakan / Obat <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" name="idkode_tindakan_terapi" required>
                                        <option value="">-- Pilih Tindakan --</option>
                                        @foreach($listTindakan as $tindakan)
                                            <option value="{{ $tindakan->idkode_tindakan_terapi }}" 
                                                {{-- Auto Select data lama --}}
                                                {{ ($detailTindakan->idkode_tindakan_terapi ?? '') == $tindakan->idkode_tindakan_terapi ? 'selected' : '' }}>
                                                {{ $tindakan->kode }} - {{ $tindakan->deskripsi_tindakan_terapi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Detail Tindakan (DIKEMBALIKAN) --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Detail / Keterangan Tambahan</label>
                                    <textarea class="form-control" name="detail_tindakan" rows="4" placeholder="Contoh: Dosis obat...">{{ $detailTindakan->detail ?? '' }}</textarea>
                                </div>
                                
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <a href="{{ route('dokter.rekam_medis.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Batal
                                </a>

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