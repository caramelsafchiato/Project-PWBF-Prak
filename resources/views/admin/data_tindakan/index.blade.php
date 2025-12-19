@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Data Tindakan Medis</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Tindakan</li>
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
                    <h3 class="card-title">Riwayat Tindakan</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.data_tindakan.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Tindakan
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px">No</th>
                                <th>Tanggal RM</th>
                                <th>Pasien</th>
                                <th>Nama Tindakan</th>
                                <th>Keterangan Detail</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    {{-- Data diambil dari relasi rekamMedis --}}
                                    <td>
                                        {{ $row->rekamMedis->created_at ? date('d-m-Y', strtotime($row->rekamMedis->created_at)) : '-' }}
                                    </td>
                                    <td class="fw-bold">{{ $row->rekamMedis->pet->nama ?? '-' }}</td>
                                    
                                    {{-- Data Kode Tindakan --}}
                                    <td>
                                        <span class="badge text-bg-info">{{ $row->tindakan->kode ?? '' }}</span>
                                        {{ $row->tindakan->deskripsi_tindakan_terapi ?? '-' }}
                                    </td>
                                    
                                    <td>{{ $row->detail ?? '-' }}</td>
                                    
                                    <td class="text-center">
                                        <a href="{{ route('admin.data_tindakan.edit', $row->iddetail_rekam_medis) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.data_tindakan.destroy', $row->iddetail_rekam_medis) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus tindakan ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="font-weight: 500;">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data tindakan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection