@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Detail Rekam Medis</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.rekam_medis.index') }}">Rekam Medis</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                
                {{-- KOLOM KIRI: INFO PASIEN & DOKTER --}}
                <div class="col-md-4">
                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-body box-profile">
                            <div class="text-center mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="bi bi-heart-pulse-fill text-primary fs-1"></i>
                                </div>
                            </div>

                            <h3 class="profile-username text-center fw-bold">{{ $rekamMedis->pet->nama ?? 'Tanpa Nama' }}</h3>
                            <p class="text-muted text-center">{{ $rekamMedis->pet->rasHewan->nama_ras ?? 'Ras Tidak Diketahui' }}</p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Pemilik</b> 
                                    <span>{{ $rekamMedis->pet->pemilik->user->nama ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Jenis Kelamin</b> 
                                    <span>
                                        @if(($rekamMedis->pet->jenis_kelamin ?? '') == 'J') Jantan 
                                        @elseif(($rekamMedis->pet->jenis_kelamin ?? '') == 'B') Betina 
                                        @else - @endif
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Dokter Pemeriksa</b> 
                                    <span class="text-primary fw-bold">{{ $rekamMedis->dokter->user->nama ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Tanggal Periksa</b> 
                                    <span>{{ date('d F Y, H:i', strtotime($rekamMedis->created_at)) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Status</b> 
                                    @php
                                        $status = $rekamMedis->reservasi->status ?? '-';
                                        $badgeClass = match($status) {
                                            'Selesai' => 'success',
                                            'Proses' => 'warning',
                                            'Batal' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge text-bg-{{ $badgeClass }}">{{ $status }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    {{-- Tombol Aksi --}}
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('admin.rekam_medis.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                {{-- KOLOM KANAN: DETAIL MEDIS --}}
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title"><i class="bi bi-file-medical me-2"></i> Laporan Pemeriksaan</h3>
                            <div class="card-tools">
                                <a href="{{ route('admin.rekam_medis.edit', $rekamMedis->idrekam_medis) }}" class="btn btn-tool text-white" title="Edit Data">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            {{-- ANAMNESA --}}
                            <div class="mb-4">
                                <h5 class="text-secondary border-bottom pb-2"><i class="bi bi-chat-left-text me-2"></i> Anamnesa (Keluhan)</h5>
                                <div class="p-3 bg-light rounded border">
                                    {{ $rekamMedis->anamnesa }}
                                </div>
                            </div>

                            {{-- TEMUAN KLINIS --}}
                            <div class="mb-4">
                                <h5 class="text-secondary border-bottom pb-2"><i class="bi bi-search me-2"></i> Temuan Klinis</h5>
                                <div class="p-3 bg-light rounded border">
                                    {{ $rekamMedis->temuan_klinis }}
                                </div>
                            </div>

                            {{-- DIAGNOSA --}}
                            <div class="mb-3">
                                <h5 class="text-secondary border-bottom pb-2"><i class="bi bi-clipboard-check me-2"></i> Diagnosa</h5>
                                <div class="p-3 bg-warning bg-opacity-10 border border-warning rounded text-dark fw-medium">
                                    {{ $rekamMedis->diagnosa }}
                                </div>
                            </div>

                        </div>
                        <div class="card-footer text-muted text-end">
                            <small>Data direkam pada: {{ $rekamMedis->created_at }}</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection