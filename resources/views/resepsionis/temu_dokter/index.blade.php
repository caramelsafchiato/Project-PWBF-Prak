@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Daftar Temu Dokter</h3></div>
                <div class="col-sm-6">
                    <a href="{{ route('resepsionis.temu_dokter.create') }}" class="btn btn-primary float-sm-end">
                        <i class="bi bi-plus-lg me-1"></i> Daftar Temu Dokter Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th>Waktu Temu</th>
                                <th>Pasien (Hewan)</th>
                                <th>Dokter Tujuan</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ date('d-m-Y H:i', strtotime($row->waktu_daftar)) }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $row->pet->nama }}</span><br>
                                        <small class="text-muted">Owner: {{ $row->pet->pemilik->user->nama ?? '-' }}</small>
                                    </td>
                                    <td>{{ $row->roleUser->user->nama ?? 'Dokter Umum' }}</td>
                                    <td>{{ Str::limit($row->keluhan, 30) }}</td>
                                    <td>
                                        {{-- Logika Badge Status --}}
                                        @if($row->status == 'Menunggu')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($row->status == 'Proses')
                                            <span class="badge bg-info">Proses</span>
                                        @elseif($row->status == 'Selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $row->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- Aksi Cuma Edit Saja --}}
                                        <a href="{{ route('resepsionis.temu_dokter.edit', $row->idreservasi_dokter) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal temu dokter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection