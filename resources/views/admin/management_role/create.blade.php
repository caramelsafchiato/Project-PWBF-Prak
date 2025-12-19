@extends('layouts.lte.main')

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
                        <li class="breadcrumb-item"><a href="{{ route('admin.management_role.index') }}">Management Role</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6"> {{-- Lebar setengah layar --}}
                    
                    {{-- Alert Error Global --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Role</h3>
                        </div>
                        
                        <form action="{{ route('admin.management_role.store') }}" method="POST">
                            @csrf 
                            
                            <div class="card-body">
                                
                                {{-- NAMA ROLE --}}
                                <div class="mb-3">
                                    <label for="nama_role" class="form-label fw-bold">Nama Role</label>
                                    <input type="text" 
                                           class="form-control @error('nama_role') is-invalid @enderror" 
                                           id="nama_role" 
                                           name="nama_role" 
                                           value="{{ old('nama_role') }}" 
                                           placeholder="Contoh: Apoteker" 
                                           required autofocus>
                                    
                                    @error('nama_role')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save me-1"></i> Simpan Role
                                </button>
                                <a href="{{ route('admin.management_role.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                    </div>
            </div>
        </div>
    </div>
@endsection