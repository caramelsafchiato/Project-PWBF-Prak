@extends('layouts.lte.main')

@section('page_title', 'Management Role')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Management Role</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item active">Management Role</li>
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Daftar Role User</h3>
                </div>
                
                <div class="card-body">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light border-bottom-2 border-dark">
                            <tr>
                                <th class="text-center fw-bold" style="width: 100px;">ID User</th>
                                <th class="text-center fw-bold">Nama</th>
                                <th class="text-center fw-bold">Role</th>
                                <th class="text-center fw-bold" style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td class="text-center">{{ $user->iduser }}</td>
                                    <td class="text-center">{{ $user->nama }}</td>
                                    
                                    {{-- Kolom Role: Menampilkan semua role dan statusnya --}}
                                    <td class="text-center">
                                        @forelse($user->allRoles as $role)
                                            <div class="mb-1">
                                                <span class="fw-bold">{{ $role->nama_role }}</span>
                                                @if($role->pivot->status == 1)
                                                    <span class="badge text-bg-success ms-1">Aktif</span>
                                                @else
                                                    <span class="badge text-bg-secondary ms-1">Non-Aktif</span>
                                                @endif
                                            </div>
                                        @empty
                                            <span class="text-muted fst-italic">- Belum ada role -</span>
                                        @endforelse
                                    </td>
                                    
                                    {{-- Kolom Aksi: Link ke halaman Tambah/Ganti Role --}}
                                    <td class="text-center">
                                        <a href="{{ route('admin.management_role.edit', $user->iduser) }}" class="text-primary text-decoration-none fw-bold">
                                            Tambah Role
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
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