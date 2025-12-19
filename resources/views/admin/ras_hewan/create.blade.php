@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Ras Hewan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.ras_hewan.index') }}">Ras Hewan</a></li>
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
                            <h3 class="card-title">Tambah Ras Hewan</h3>
                        </div>
                        
                        <form action="{{ route('admin.ras_hewan.store') }}" method="POST">
                            @csrf 
                            
                            <div class="card-body">
                                
                                {{-- NAMA RAS --}}
                                <div class="mb-3">
                                    <label for="nama_ras" class="form-label fw-bold">Nama Ras</label>
                                    <input type="text" 
                                           class="form-control @error('nama_ras') is-invalid @enderror" 
                                           id="nama_ras" 
                                           name="nama_ras" 
                                           value="{{ old('nama_ras') }}" 
                                           placeholder="Contoh: Persia, Bulldog" 
                                           required autofocus>
                                    
                                    @error('nama_ras')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- DROPDOWN JENIS HEWAN --}}
                                <div class="mb-3">
                                    <label for="idjenis_hewan" class="form-label fw-bold">Jenis Hewan</label>
                                    <select class="form-select @error('idjenis_hewan') is-invalid @enderror" 
                                            id="idjenis_hewan" 
                                            name="idjenis_hewan" required>
                                        <option value="">-- Pilih Jenis Hewan --</option>
                                        @foreach($jenisHewan as $jenis)
                                            <option value="{{ $jenis->idjenis_hewan }}" {{ old('idjenis_hewan') == $jenis->idjenis_hewan ? 'selected' : '' }}>
                                                {{ $jenis->nama_jenis_hewan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idjenis_hewan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                                <a href="{{ route('admin.ras_hewan.index') }}" class="btn btn-secondary">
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