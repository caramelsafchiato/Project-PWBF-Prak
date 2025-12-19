@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Hewan (Pet)</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pet</li>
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

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Tabel Data Hewan</h3>
                    
                    {{-- TOMBOL TAMBAH --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.data_pet.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Hewan
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">ID</th>
                                <th>Nama Hewan</th>
                                <th>Tanggal Lahir</th>
                                <th>Warna / Tanda</th>
                                <th>JK</th>
                                <th>Ras</th>
                                <th>Pemilik</th>
                                <th style="width: 200px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $pet)
                                <tr>
                                    <td class="text-center">{{ $pet->idpet }}</td>
                                    <td class="fw-bold">{{ $pet->nama }}</td>
                                    <td>{{ $pet->tanggal_lahir ? date('d-m-Y', strtotime($pet->tanggal_lahir)) : '-' }}</td>
                                    <td>{{ $pet->warna_tanda ?? '-' }}</td>
                                    <td>
                                        @if($pet->jenis_kelamin == 'J')
                                            <span class="badge text-bg-primary">Jantan</span>
                                        @else
                                            <span class="badge text-bg-danger">Betina</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $pet->rasHewan->nama_ras ?? '-' }}
                                        <br>
                                        <small class="text-muted">({{ $pet->rasHewan->jenisHewan->nama_jenis_hewan ?? '-' }})</small>
                                    </td>
                                    <td>{{ $pet->pemilik->user->nama ?? '-' }}</td>
                                    
                                    <td class="text-center">
                                        {{-- Tombol Edit (Kuning Emas + Icon Pensil) --}}
                                        <a href="{{ route('admin.data_pet.edit', $pet->idpet) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- Tombol Hapus (Merah + Icon Sampah) --}}
                                        <form action="{{ route('admin.data_pet.destroy', $pet->idpet) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data hewan ini?');">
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
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data hewan.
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