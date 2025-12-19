@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data User</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data User</li>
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Tabel Data User</h3>
                    
                    {{-- TOMBOL TAMBAH --}}
                    <div class="card-tools">
                        <a href="{{ route('admin.data_user.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah User
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">ID</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th style="width: 280px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td class="text-center">{{ $user->iduser }}</td>
                                    <td class="fw-bold">{{ $user->nama }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach($user->roles as $role)
                                            <span class="badge text-bg-info mb-1">{{ $role->nama_role }}</span>
                                        @endforeach
                                    </td>
                                    
                                    <td class="text-center">
                                        {{-- Tombol Edit (Kuning Emas + Teks + Icon) --}}
                                        <a href="{{ route('admin.data_user.edit', $user->iduser) }}" class="btn btn-warning btn-sm" style="color: black; font-weight: 500;">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        {{-- Tombol Reset Password (Biru Muda) --}}
                                        <form action="{{ route('admin.data_user.reset', $user->iduser) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset password user ini menjadi 12345678?');">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-info btn-sm text-white" style="font-weight: 500;">
                                                <i class="bi bi-key"></i> Reset
                                            </button>
                                        </form>

                                        {{-- Tombol Hapus (Merah + Teks + Icon) --}}
                                        <form action="{{ route('admin.data_user.destroy', $user->iduser) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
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
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data user.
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