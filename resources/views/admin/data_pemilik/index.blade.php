@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Pemilik</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pemilik</li>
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

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tabel Data Pemilik</h3>
                    
                    {{-- TOMBOL TAMBAH --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.data_pemilik.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Pemilik
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">No</th>
                                <th>Nama Pemilik</th>
                                <th>Alamat</th>
                                <th>No HP/WA</th>
                                <th>Email</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $pemilik)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    
                                    {{-- Nama diambil dari relasi User --}}
                                    <td class="fw-bold">{{ $pemilik->user->nama ?? '-' }}</td>
                                    
                                    <td>{{ $pemilik->alamat }}</td>
                                    <td>{{ $pemilik->no_hp ?? $pemilik->no_wa }}</td>
                                    <td>{{ $pemilik->user->email ?? '-' }}</td>
                                    
                                    <td class="text-center">
                                        {{-- Tombol Edit (Kuning Emas + Teks + Icon) --}}
                                        <a href="{{ route('admin.data_pemilik.edit', $pemilik->idpemilik) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus (Merah + Teks + Icon) --}}
                                        <form action="{{ route('admin.data_pemilik.destroy', $pemilik->idpemilik) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data pemilik ini?');">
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
                                    <td colspan="6" class="text-center text-muted">Belum ada data pemilik.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection