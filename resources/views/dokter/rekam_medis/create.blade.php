@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Input Tindakan Pasien</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Dokter</a></li>
                        <li class="breadcrumb-item active">Input Tindakan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            {{-- BAGIAN 1: INFO PASIEN & DIAGNOSA (READ ONLY) --}}
            <div class="card card-info card-outline shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title"><i class="bi bi-file-medical-fill me-2"></i> Data Medis Pasien</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i class="bi bi-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        {{-- Data Hewan --}}
                        <div class="col-md-4 border-end">
                            <h6 class="fw-bold text-secondary">Identitas Pasien</h6>
                            <table class="table table-sm table-borderless">
                                <tr><td width="100">Nama</td><td>: <strong>{{ $reservasi->pet->nama }}</strong></td></tr>
                                <tr>
                                    <td>Jenis/Ras</td>
                                    <td>: 
                                        {{-- Gunakan optional() atau cek null --}}
                                        {{ $reservasi->pet->jenisHewan->nama_jenis_hewan ?? '-' }} 
                                        / 
                                        {{ $reservasi->pet->rasHewan->nama_ras ?? '-' }}
                                    </td>
                                </tr>
                                <tr><td>Pemilik</td><td>: {{ $reservasi->pet->pemilik->user->nama }}</td></tr>
                            </table>
                        </div>

                        {{-- Data Diagnosa (Dari Rekam Medis yang sudah ada) --}}
                        <div class="col-md-8">
                            <h6 class="fw-bold text-secondary">Hasil Pemeriksaan (Anamnesa & Diagnosa)</h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="p-2 bg-light border rounded">
                                        <small class="text-muted d-block">Anamnesa</small>
                                        {{-- Cek apakah rekam medis ada, jika tidak pakai data reservasi --}}
                                        <span class="fw-bold">{{ $rekamMedis->anamnesa ?? $reservasi->keluhan ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-2 bg-light border rounded">
                                        <small class="text-muted d-block">Temuan Klinis</small>
                                        <span class="fw-bold">{{ $rekamMedis->temuan_klinis ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-2 bg-light border rounded">
                                        <small class="text-muted d-block">Diagnosa</small>
                                        <span class="text-danger fw-bold">{{ $rekamMedis->diagnosa ?? 'Belum Diagnosa' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN 2: FORM INPUT TINDAKAN --}}
            <form action="{{ route('dokter.rekam_medis.store') }}" method="POST">
                @csrf
                {{-- Hidden Inputs Wajib --}}
                <input type="hidden" name="idreservasi_dokter" value="{{ $reservasi->idreservasi_dokter }}">
                <input type="hidden" name="idpet" value="{{ $reservasi->idpet }}">

                {{-- Kirim kembali data medis lama agar tidak tertimpa/hilang saat update --}}
                <input type="hidden" name="anamnesa" value="{{ $rekamMedis->anamnesa ?? '-' }}">
                <input type="hidden" name="temuan_klinis" value="{{ $rekamMedis->temuan_klinis ?? '-' }}">
                <input type="hidden" name="diagnosa" value="{{ $rekamMedis->diagnosa ?? '-' }}">

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card card-success card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title"><i class="bi bi-capsule me-2"></i> Input Tindakan & Terapi</h3>
                            </div>
                            
                            <div class="card-body">
                                <div class="alert alert-light border mb-4">
                                    <small class="text-muted"><i class="bi bi-info-circle-fill me-1"></i> Berikan tindakan berdasarkan diagnosa di atas.</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Tindakan / Obat <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg" name="idkode_tindakan_terapi" required>
                                        <option value="">-- Silakan Pilih --</option>
                                        @foreach($listTindakan as $tindakan)
                                            <option value="{{ $tindakan->idkode_tindakan_terapi }}">
                                                {{ $tindakan->kode }} - {{ $tindakan->deskripsi_tindakan_terapi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Detail / Keterangan Tambahan</label>
                                    <textarea class="form-control" name="detail_tindakan" rows="4" placeholder="Contoh: Dosis 2ml (IM), diberikan 2x sehari selama 3 hari..."></textarea>
                                </div>
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center bg-white">
                                <a href="{{ route('dokter.rekam_medis.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Batal
                                </a>
                                
                                <div>
                                    <button type="submit" name="status_akhir" value="Proses" class="btn btn-warning text-dark me-2">
                                        <i class="bi bi-plus-circle me-1"></i> Simpan & Tambah Lagi
                                    </button>
                                    
                                    <button type="submit" name="status_akhir" value="Selesai" class="btn btn-success" onclick="return confirm('Apakah semua pemeriksaan sudah selesai? Pasien akan ditandai selesai.');">
                                        <i class="bi bi-check-circle-fill me-1"></i> Simpan & Selesai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection