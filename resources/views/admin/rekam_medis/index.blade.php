@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Rekam Medis</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rekam Medis</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Riwayat Pemeriksaan Pasien</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.rekam_medis.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Pemeriksaan
                        </a>
                    </div>
                </div>
                
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover table-striped align-middle text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">No</th>
                                <th>Tanggal</th>
                                <th>Pasien (Hewan)</th>
                                <th>Pemilik</th>
                                <th>Dokter</th>
                                <th>Anamnesa & Temuan</th>
                                <th>Diagnosa</th>
                                <th class="text-center">Status</th>
                                <th style="width: 150px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>
                                        {{ date('d/m/Y', strtotime($row->created_at)) }} <br>
                                        <small class="text-muted">{{ date('H:i', strtotime($row->created_at)) }}</small>
                                    </td>
                                    <td class="fw-bold">{{ $row->pet->nama ?? '-' }}</td>
                                    <td>{{ $row->pet->pemilik->user->nama ?? '-' }}</td>
                                    <td>{{ $row->dokter->user->nama ?? '-' }}</td>
                                    
                                    {{-- Kolom Anamnesa & Temuan (Gabungan) --}}
                                    <td class="text-wrap" style="min-width: 200px;">
                                        <strong>Anamnesa:</strong> {{ Str::limit($row->anamnesa, 50) }} <br>
                                        <small class="text-muted"><strong>Klinis:</strong> {{ Str::limit($row->temuan_klinis, 50) }}</small>
                                    </td>

                                    <td class="text-wrap" style="min-width: 150px;">
                                        {{ Str::limit($row->diagnosa, 50) }}
                                    </td>

                                    {{-- Status Reservasi (diambil dari relasi reservasi) --}}
                                    <td class="text-center">
                                        @php
                                            $status = $row->reservasi->status ?? 'Unknown';
                                            $badgeClass = match($status) {
                                                'Selesai' => 'success',
                                                'Proses' => 'warning text-dark',
                                                'Batal' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge text-bg-{{ $badgeClass }}">{{ $status }}</span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- Tombol Detail --}}
                                            <a href="{{ route('admin.rekam_medis.show', $row->idrekam_medis) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('admin.rekam_medis.edit', $row->idrekam_medis) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('admin.rekam_medis.destroy', $row->idrekam_medis) }}" method="POST" onsubmit="return confirm('Hapus rekam medis ini? Data tidak bisa dikembalikan.');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                        Belum ada data rekam medis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 
@endsection