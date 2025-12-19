@extends('layouts.lte.main') {{-- Menggunakan Layout AdminLTE --}}

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Jenis Hewan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active">Jenis Hewan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            
            {{-- Tampilkan Pesan Sukses jika ada --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tabel Data Jenis Hewan</h3>
                    
                    {{-- TOMBOL TAMBAH DATA (Di sini letaknya) --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.jenis_hewan.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Jenis Hewan
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px">No</th>
                                <th>Nama Jenis Hewan</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jenisHewan as $index => $jenis)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $jenis->nama_jenis_hewan }}</td>
                                <td class="text-center">
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('admin.jenis_hewan.edit', $jenis->idjenis_hewan) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    
                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('admin.jenis_hewan.destroy', $jenis->idjenis_hewan) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada data jenis hewan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination (Opsional, jika nanti datanya banyak) --}}
                {{-- <div class="card-footer clearfix">
                    {{ $jenisHewan->links() }} 
                </div> --}}

            </div>
        </div>
    </div>
@endsection