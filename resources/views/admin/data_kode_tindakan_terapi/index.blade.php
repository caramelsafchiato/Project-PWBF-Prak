@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Kode Tindakan Terapi</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tindakan Terapi</li>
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
                    <h3 class="card-title">Tabel Kode Tindakan</h3>
                    
                    {{-- TOMBOL TAMBAH --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.kode_tindakan_terapi.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Tindakan
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">No</th>
                                <th style="width: 100px">Kode</th>
                                <th>Deskripsi Tindakan</th>
                                <th>Kategori Klinis</th>
                                <th>Kategori</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $row->kode }}</td>
                                    <td>{{ $row->deskripsi_tindakan_terapi }}</td>
                                    
                                    {{-- Menampilkan Relasi --}}
                                    <td>{{ $row->DataKategoriKlinis->nama_kategori_klinis ?? '-' }}</td>
                                    <td>{{ $row->DataKategori->nama_kategori ?? '-' }}</td>
                                    
                                    <td class="text-center">
                                        {{-- Tombol Edit (Kuning Emas + Teks + Icon) --}}
                                        <a href="{{ route('admin.kode_tindakan_terapi.edit', $row->idkode_tindakan_terapi) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus (Merah + Teks + Icon) --}}
                                        <form action="{{ route('admin.kode_tindakan_terapi.destroy', $row->idkode_tindakan_terapi) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada data kode tindakan terapi.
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