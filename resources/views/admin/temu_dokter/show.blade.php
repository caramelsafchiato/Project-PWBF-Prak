@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Detail Reservasi</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.temu_dokter.index') }}">Temu Dokter</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                
                {{-- KOLOM KIRI: PROFIL PASIEN --}}
                <div class="col-md-4">
                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-body box-profile">
                            <div class="text-center mb-3">
                                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="bi bi-github text-info fs-1"></i>
                                </div>
                            </div>

                            <h3 class="profile-username text-center fw-bold">{{ $temuDokter->pet->nama ?? 'Tanpa Nama' }}</h3>
                            <p class="text-muted text-center">
                                {{ $temuDokter->pet->jenisHewan->nama_jenis ?? 'Hewan' }} - {{ $temuDokter->pet->rasHewan->nama_ras ?? '-' }}
                            </p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Pemilik</b> 
                                    <span>{{ $temuDokter->pet->pemilik->user->nama ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Kontak</b> 
                                    <span>{{ $temuDokter->pet->pemilik->no_wa ?? '-' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Jenis Kelamin</b> 
                                    <span>
                                        @if(($temuDokter->pet->jenis_kelamin ?? '') == 'J') Jantan 
                                        @elseif(($temuDokter->pet->jenis_kelamin ?? '') == 'B') Betina 
                                        @else - @endif
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <b>Warna / Ciri</b> 
                                    <span>{{ $temuDokter->pet->warna_tanda ?? '-' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: DETAIL RESERVASI --}}
                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title"><i class="bi bi-calendar-check me-2"></i> Informasi Jadwal Temu</h3>
                            <div class="card-tools">
                                <a href="{{ route('admin.temu_dokter.edit', $temuDokter->idreservasi_dokter) }}" class="btn btn-tool text-white" title="Edit Reservasi">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            {{-- NOMOR URUT (Besar) --}}
                            <div class="row mb-4">
                                <div class="col-12 text-center">
                                    <h6 class="text-muted text-uppercase ls-1">Nomor Antrian</h6>
                                    <h1 class="display-1 fw-bold text-primary">{{ $temuDokter->no_urut }}</h1>
                                    
                                    {{-- Status Badge --}}
                                    @php
                                        $status = $temuDokter->status;
                                        $badgeClass = match($status) {
                                            'Selesai' => 'success',
                                            'Proses' => 'warning text-dark',
                                            'Batal' => 'danger',
                                            default => 'secondary'
                                        };
                                        $statusLabel = match($status) {
                                            'Belum' => 'MENUNGGU DIPANGGIL',
                                            'Proses' => 'SEDANG DIPERIKSA',
                                            default => strtoupper($status)
                                        };
                                    @endphp
                                    <span class="badge rounded-pill text-bg-{{ $badgeClass }} fs-6 px-3 py-2 mt-2">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </div>

                            <hr>

                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold text-secondary"><i class="bi bi-clock me-2"></i> Waktu Pendaftaran</h6>
                                    <p class="fs-5">
                                        {{ date('d F Y', strtotime($temuDokter->waktu_daftar)) }} <br>
                                        <small class="text-muted">Pukul {{ date('H:i', strtotime($temuDokter->waktu_daftar)) }} WIB</small>
                                    </p>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold text-secondary"><i class="bi bi-person-badge-fill me-2"></i> Dokter Tujuan</h6>
                                    <p class="fs-5">
                                        {{ $temuDokter->dokter->user->nama ?? '-' }} <br>
                                        <small class="text-muted">
                                            {{-- Menampilkan Spesialisasi dari relasi dokter_detail --}}
                                            {{ $temuDokter->dokter->dokter_detail->bidang_dokter ?? 'Dokter Umum' }}
                                        </small>
                                    </p>
                                </div>
                            </div>

                            {{-- Jika ada keluhan --}}
                            @if($temuDokter->keluhan)
                                <div class="mt-3">
                                    <h6 class="fw-bold text-secondary"><i class="bi bi-chat-left-text me-2"></i> Catatan / Keluhan</h6>
                                    <div class="alert alert-light border">
                                        {{ $temuDokter->keluhan }}
                                    </div>
                                </div>
                            @endif

                        </div>
                        <div class="card-footer bg-white d-flex justify-content-end">
                            <a href="{{ route('admin.temu_dokter.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection