@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Data Pemilik Hewan</h3></div>
            <div class="col-sm-6">
                <a href="{{ route('resepsionis.data_pemilik.create') }}" class="btn btn-primary float-sm-end">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pemilik
                </a>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        {{-- Alert Success --}}
        @if(session('success')) 
            <div class="alert alert-success shadow-sm">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            </div> 
        @endif

        {{-- Alert Error --}}
        @if(session('error')) 
            <div class="alert alert-danger shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
            </div> 
        @endif

        <div class="card card-outline card-primary shadow-sm">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Pemilik</th>
                            <th>Kontak (WA/HP)</th>
                            <th>Alamat</th>
                            <th class="text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $row->user->nama ?? '-' }}</td>
                            
                            <td>
                                {{ $row->user->no_wa ?? $row->no_wa ?? $row->user->no_hp ?? '-' }}
                            </td>
                            
                            <td>
                                {{ $row->user->alamat ?? $row->alamat ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('resepsionis.data_pemilik.edit', $row->idpemilik) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus (Form DELETE) --}}
                                <form action="{{ route('resepsionis.data_pemilik.destroy', $row->idpemilik) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pemilik ini? Data user dan hewan terkait juga akan terhapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data pemilik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection