@extends('layouts.lte.main') {{-- Menggunakan Layout Utama --}}

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Jenis Hewan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.jenis_hewan.index') }}">Jenis Hewan</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6"> {{-- Lebar form setengah layar agar rapi --}}
                    
                    {{-- Alert Error Global --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Tambah Data</h3>
                        </div>
                        
                        <form action="{{ route('admin.jenis_hewan.store') }}" method="POST">
                            @csrf
                            
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="nama_jenis_hewan" class="form-label">Nama Jenis Hewan</label>
                                    <input type="text" 
                                           class="form-control @error('nama_jenis_hewan') is-invalid @enderror" 
                                           id="nama_jenis_hewan" 
                                           name="nama_jenis_hewan" 
                                           value="{{ old('nama_jenis_hewan') }}" 
                                           placeholder="Contoh: Kucing, Anjing, Reptil..." 
                                           required autofocus>
                                    
                                    @error('nama_jenis_hewan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan Data
                                </button>
                                <a href="{{ route('admin.jenis_hewan.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                    </div>
            </div>
        </div>
    </div>
@endsection