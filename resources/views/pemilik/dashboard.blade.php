@extends('layouts.lte.main') 

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Halo, {{ Auth::user()->nama }}!</h3></div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        {{-- Info Box Stats --}}
        <div class="row">
            {{-- Info Box 1: Total Hewan Peliharaan --}}
            <div class="col-lg-6 col-6">
                <div class="small-box bg-info shadow-sm">
                    <div class="inner">
                        <h3>{{ $totalHewan }}</h3>
                        <p>Total Hewan Terdaftar</p>
                    </div>
                    <div class="icon"><i class="bi bi-paw-fill"></i></div>
                    <a href="{{ route('pemilik.data_pet.index') }}" class="small-box-footer">Lihat Detail <i class="bi bi-arrow-right-circle"></i></a>
                </div>
            </div>
            
            {{-- Info Box 2: Reservasi Aktif --}}
            <div class="col-lg-6 col-6">
                <div class="small-box bg-warning shadow-sm">
                    <div class="inner">
                        <h3>{{ $reservasiAktif }}</h3>
                        <p>Reservasi Aktif (Menunggu/Proses)</p>
                    </div>
                    <div class="icon"><i class="bi bi-calendar-check-fill"></i></div>
                    <a href="{{ route('pemilik.rekam_medis.index') }}" class="small-box-footer">Cek Antrian <i class="bi bi-arrow-right-circle"></i></a>
                </div>
            </div>
        </div>

        <div class="row">
            
            {{-- KIRI: Daftar Hewan --}}
            <div class="col-lg-6">
                <div class="card card-primary card-outline shadow-sm">
                    <div class="card-header"><h3 class="card-title"><i class="bi bi-list-task me-1"></i> Data Hewan Anda</h3></div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($dataHewan as $hewan)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $hewan->nama }}</span>
                                        <small class="text-muted">{{ $hewan->jenisHewan->nama_jenis_hewan ?? 'Jenis Tidak Diketahui' }}</small>
                                    </div>
                                    
                                    {{-- PERBAIKAN: Tombol Modal --}}
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalRiwayatDashboard{{ $hewan->idpet }}">
                                        <i class="bi bi-file-medical me-1"></i> Riwayat
                                    </button>
                                </li>

                                {{-- MODAL RIWAYAT --}}
                                <div class="modal fade" id="modalRiwayatDashboard{{ $hewan->idpet }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">
                                                    {{-- PERBAIKAN: Ganti $row menjadi $hewan --}}
                                                    <i class="bi bi-journal-medical me-2"></i> Riwayat Medis: <strong>{{ $hewan->nama }}</strong>
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body bg-light">
                                                
                                                {{-- PERBAIKAN: Ganti $row menjadi $hewan --}}
                                                @if($hewan->rekamMedis && $hewan->rekamMedis->count() > 0)
                                                    <div class="timeline">
                                                        @foreach($hewan->rekamMedis as $rm)
                                                            <div class="card mb-3 shadow-sm border-0">
                                                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                                                                    <span class="fw-bold text-success">
                                                                        <i class="bi bi-calendar-event me-1"></i> {{ date('d F Y', strtotime($rm->created_at)) }}
                                                                    </span>
                                                                    <span class="badge bg-secondary">
                                                                        Dokter: {{ $rm->dokter->user->nama ?? '-' }}
                                                                    </span>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row g-2">
                                                                        <div class="col-md-6">
                                                                            <small class="text-muted d-block fw-bold">Keluhan (Anamnesa):</small>
                                                                            <p class="mb-2">{{ $rm->anamnesa }}</p>
                                                                        </div>
                                                                        <div class="col-md-6 border-start ps-md-3">
                                                                            <small class="text-muted d-block fw-bold">Diagnosa:</small>
                                                                            <p class="mb-2 text-danger fw-bold">{{ $rm->diagnosa }}</p>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    {{-- Jika ada tindakan --}}
                                                                    @if($rm->tindakan && $rm->tindakan->count() > 0)
                                                                        <div class="mt-2 p-2 bg-light rounded border border-light">
                                                                            <small class="fw-bold text-primary">Tindakan:</small>
                                                                            <ul class="mb-0 ps-3 small text-muted">
                                                                                @foreach($rm->tindakan as $tindakan)
                                                                                    <li>{{ $tindakan->nama_tindakan ?? $tindakan->deskripsi_tindakan_terapi }}</li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="text-center py-5">
                                                        <img src="{{ asset('assets/img/no-data.png') }}" alt="No Data" style="width: 80px; opacity: 0.5;">
                                                        <p class="text-muted mt-3">Belum ada riwayat pemeriksaan medis untuk {{ $hewan->nama }}.</p>
                                                    </div>
                                                @endif

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- END MODAL --}}

                            @empty
                                <li class="list-group-item text-center text-muted py-3">
                                    Belum ada hewan yang terdaftar. <br>
                                    <a href="{{ route('pemilik.data_pet.index') }}" class="btn btn-sm btn-primary mt-2">Tambah Hewan</a>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('pemilik.data_pet.index') }}" class="small">Lihat Semua Hewan</a>
                    </div>
                </div>
            </div>

            {{-- KANAN: Riwayat Reservasi Terbaru --}}
            <div class="col-lg-6">
                <div class="card card-info card-outline shadow-sm">
                    <div class="card-header"><h3 class="card-title"><i class="bi bi-clock-history me-1"></i> Riwayat Reservasi Terbaru</h3></div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($riwayatReservasi as $reservasi)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $reservasi->pet->nama }} ({{ $reservasi->pet->jenisHewan->nama_jenis_hewan ?? '' }})</span>
                                            <small class="text-muted">Dokter: {{ $reservasi->dokter->user->nama ?? '-' }}</small>
                                            <small class="text-muted">Tanggal: {{ \Carbon\Carbon::parse($reservasi->waktu_daftar)->format('d M Y H:i') }}</small>
                                        </div>
                                        <div>
                                            @if ($reservasi->status == 'Menunggu')
                                                <span class="badge bg-secondary">{{ $reservasi->status }}</span>
                                            @elseif ($reservasi->status == 'Proses')
                                                <span class="badge bg-warning text-dark">{{ $reservasi->status }}</span>
                                            @else
                                                <span class="badge bg-success">{{ $reservasi->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted py-3">Belum ada riwayat reservasi.</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('pemilik.rekam_medis.index') }}" class="small">Lihat Semua Riwayat</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection