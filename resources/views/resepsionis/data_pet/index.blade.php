@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Data Hewan Pasien</h3></div>
            <div class="col-sm-6">
                <a href="{{ route('resepsionis.data_pet.create') }}" class="btn btn-primary float-sm-end"><i class="bi bi-plus-lg me-1"></i> Tambah Hewan</a>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @if(session('success')) 
            <div class="alert alert-success shadow-sm">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            </div> 
        @endif
        @if(session('error')) 
            <div class="alert alert-danger shadow-sm">
                <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
            </div> 
        @endif
        
        <div class="card card-outline card-primary shadow-sm">
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Hewan</th>
                            <th>Jenis / Ras</th>
                            <th>Pemilik</th>
                            <th>Umur (Thn/Bln)</th>
                            <th class="text-center" style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $row->nama }}</td>
                            
                            {{-- Jenis / Ras --}}
                            <td>
                                {{ $row->jenisHewan->nama_jenis_hewan ?? '-' }} <br> 
                                <small class="text-muted">{{ $row->rasHewan->nama_ras ?? '-' }}</small>
                            </td>
                            
                            {{-- Pemilik --}}
                            <td>{{ $row->pemilik->user->nama ?? '-' }}</td>
                            
                            {{-- Umur Otomatis --}}
                            <td>
                                @if ($row->tanggal_lahir)
                                    {{ \Carbon\Carbon::parse($row->tanggal_lahir)->diff(\Carbon\Carbon::now())->format('%y Thn %m Bln') }}
                                @else
                                    -
                                @endif
                            </td>
                            
                            {{-- Aksi --}}
                            <td class="text-center">
                                <a href="{{ route('resepsionis.data_pet.edit', $row->idpet) }}" class="btn btn-warning btn-sm" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('resepsionis.data_pet.destroy', $row->idpet) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus hewan ini? Semua rekam medis terkait juga akan terhapus permanen!');">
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data hewan pasien.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection