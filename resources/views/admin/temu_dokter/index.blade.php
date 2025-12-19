@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Temu Dokter</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Temu Dokter</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <div class="app-content">
        <div class="container-fluid">
            
            {{-- Alert Sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Alert Error --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Daftar Reservasi Temu Dokter</h3>
                    
                    <div class="card-tools">
                        <a href="{{ route('admin.temu_dokter.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Reservasi
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">No</th>
                                <th class="text-center">No. Urut</th>
                                <th>Tanggal & Waktu</th>
                                <th>Pasien (Hewan)</th>
                                <th>Pemilik</th>
                                <th>Dokter Tujuan</th>
                                <th class="text-center">Status</th>
                                <th style="width: 150px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center fw-bold fs-5">{{ $row->no_urut }}</td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->waktu_daftar)) }}
                                        <br>
                                        <small class="text-muted">{{ date('H:i', strtotime($row->waktu_daftar)) }} WIB</small>
                                    </td>
                                    
                                    <td>{{ $row->pet->nama ?? '-' }}</td>
                                    <td>{{ $row->pet->pemilik->user->nama ?? '-' }}</td>
                                    <td>{{ $row->dokter->user->nama ?? '-' }}</td>
                                    
                                    <td class="text-center">
                                        @php
                                            $status = $row->status;
                                            $badgeClass = match($status) {
                                                'Selesai' => 'success',
                                                'Proses'  => 'warning text-dark',
                                                'Batal'   => 'danger',
                                                default   => 'secondary'
                                            };
                                            $statusLabel = ($status == 'Belum') ? 'Menunggu' : $status;
                                        @endphp
                                        <span class="badge text-bg-{{ $badgeClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.temu_dokter.show', $row->idreservasi_dokter) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            
                                            {{-- TOMBOL EDIT (Pensil Kuning) --}}
                                            <a href="{{ route('admin.temu_dokter.edit', $row->idreservasi_dokter) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            
                                            {{-- TOMBOL HAPUS (Sampah Merah) --}}
                                            <form action="{{ route('admin.temu_dokter.destroy', $row->idreservasi_dokter) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data reservasi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                        Belum ada data reservasi temu dokter.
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