@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Ras Hewan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ras Hewan</li>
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
                    <h3 class="card-title">Tabel Ras Hewan</h3>
                    
                    {{-- TOMBOL TAMBAH --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.ras_hewan.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Ras
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">ID</th>
                                <th>Nama Ras</th>
                                <th>Jenis Hewan</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rasHewan as $index => $ras)
                                <tr>
                                    <td class="text-center">{{ $ras->idras_hewan }}</td>
                                    <td class="fw-bold">{{ $ras->nama_ras }}</td>
                                    
                                    {{-- Menampilkan Jenis Hewan --}}
                                    <td>
                                        <span class="badge text-bg-info">
                                            {{ $ras->jenisHewan->nama_jenis_hewan ?? '-' }}
                                        </span>
                                    </td>
                                    
                                    <td class="text-center">
                                        {{-- Tombol Edit (Kuning Emas + Teks + Icon) --}}
                                        <a href="{{ route('admin.ras_hewan.edit', $ras->idras_hewan) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus (Merah + Teks + Icon) --}}
                                        <form action="{{ route('admin.ras_hewan.destroy', $ras->idras_hewan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus ras ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="font-weight: 500;">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data ras hewan.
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