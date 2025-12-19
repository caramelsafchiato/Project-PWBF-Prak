@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Data Hewan Saya</h3></div>
            <div class="col-sm-6">
                <span class="float-sm-end text-muted pt-2 d-none d-sm-block">Riwayat data hewan Anda.</span>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        @if(session('success')) 
            <div class="alert alert-success shadow-sm">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            </div> 
        @endif
        
        <div class="card card-outline card-success shadow-sm">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Hewan</th>
                            <th>Jenis / Ras</th>
                            <th>Tgl Lahir / Usia</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataHewan as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $row->nama }}</td>
                            
                            {{-- Jenis / Ras --}}
                            <td>
                                {{ $row->jenisHewan->nama_jenis_hewan ?? '-' }} <br> 
                                <small class="text-muted">{{ $row->rasHewan->nama_ras ?? '-' }}</small>
                            </td>
                            
                            {{-- Umur Otomatis --}}
                            <td>
                                @if ($row->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($row->tanggal_lahir)->format('d M Y') }}<br>
                                    <small class="text-muted">({{ \Carbon\Carbon::parse($row->tanggal_lahir)->diff(\Carbon\Carbon::now())->format('%y Thn %m Bln') }})</small>
                                @else
                                    <span class="text-danger small">Tanggal lahir kosong</span>
                                @endif
                            </td>
                            
                            {{-- Status Hewan --}}
                            <td>
                                <span class="badge bg-success">Aktif</span>
                            </td>
                            
                            {{-- Aksi: Pop-Up Modal Riwayat Medis --}}
                            <td class="text-center">
                                <button type="button" class="btn btn-info btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalRiwayat{{ $row->idpet }}" title="Lihat Riwayat Medis">
                                    <i class="bi bi-file-medical-fill me-1"></i> Riwayat Medis
                                </button>
                            </td>
                        </tr>

                        {{-- ================================================= --}}
                        {{-- MODAL RIWAYAT MEDIS (POP-UP) --}}
                        {{-- ================================================= --}}
                        <div class="modal fade" id="modalRiwayat{{ $row->idpet }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-journal-medical me-2"></i> Riwayat Medis: <strong>{{ $row->nama }}</strong>
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body bg-light">
                                        
                                        {{-- Cek apakah hewan ini punya riwayat medis --}}
                                        @if($row->rekamMedis && $row->rekamMedis->count() > 0)
                                            <div class="timeline">
                                                @foreach($row->rekamMedis as $rm)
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
                                                                <div class="col-md-6">
                                                                    <small class="text-muted d-block fw-bold">Temuan Klinis:</small>
                                                                    <p class="mb-2">{{ $rm->temuan_klinis }}</p>
                                                                </div>
                                                                <div class="col-md-6 border-start ps-md-3">
                                                                    <small class="text-muted d-block fw-bold">Diagnosa:</small>
                                                                    <p class="mb-2 text-danger fw-bold">{{ $rm->diagnosa }}</p>
                                                                </div>
                                                            </div>
                                                            
                                                            <hr class="my-2 text-muted">
                                                            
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
                                                <p class="text-muted mt-3">Belum ada riwayat pemeriksaan medis untuk {{ $row->nama }}.</p>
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
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Anda belum memiliki hewan yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection