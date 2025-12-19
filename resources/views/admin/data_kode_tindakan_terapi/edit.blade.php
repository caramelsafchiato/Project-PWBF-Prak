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
                        <li class="breadcrumb-item"><a href="{{ route('admin.kode_tindakan_terapi.index') }}">Tindakan Terapi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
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

                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Edit Kode Tindakan</h3>
                        </div>
                        
                        {{-- Form Update --}}
                        <form action="{{ route('admin.kode_tindakan_terapi.update', $data->idkode_tindakan_terapi) }}" method="POST">
                            @csrf 
                            @method('PUT') {{-- Wajib untuk Update --}}
                            
                            <div class="card-body">
                                
                                {{-- INPUT KODE --}}
                                <div class="mb-3">
                                    <label for="kode" class="form-label fw-bold">Kode Tindakan</label>
                                    <input type="text" 
                                           class="form-control @error('kode') is-invalid @enderror" 
                                           id="kode" 
                                           name="kode" 
                                           {{-- Value: Ambil dari input lama atau dari database --}}
                                           value="{{ old('kode', $data->kode) }}" 
                                           placeholder="Contoh: T01" 
                                           required>
                                    @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- INPUT DESKRIPSI --}}
                                <div class="mb-3">
                                    <label for="deskripsi_tindakan_terapi" class="form-label fw-bold">Deskripsi</label>
                                    <input type="text" 
                                           class="form-control @error('deskripsi_tindakan_terapi') is-invalid @enderror" 
                                           id="deskripsi_tindakan_terapi" 
                                           name="deskripsi_tindakan_terapi" 
                                           value="{{ old('deskripsi_tindakan_terapi', $data->deskripsi_tindakan_terapi) }}" 
                                           placeholder="Contoh: Vaksinasi Rabies" 
                                           required>
                                    @error('deskripsi_tindakan_terapi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- DROPDOWN KATEGORI KLINIS --}}
                                <div class="mb-3">
                                    <label for="idkategori_klinis" class="form-label fw-bold">Kategori Klinis</label>
                                    <select class="form-select @error('idkategori_klinis') is-invalid @enderror" 
                                            id="idkategori_klinis" 
                                            name="idkategori_klinis" required>
                                        <option value="">-- Pilih Kategori Klinis --</option>
                                        @foreach($kategoriKlinis as $kk)
                                            <option value="{{ $kk->idkategori_klinis }}" 
                                                {{-- Logic Selected: Cek apakah ID sama dengan data lama --}}
                                                {{ old('idkategori_klinis', $data->idkategori_klinis) == $kk->idkategori_klinis ? 'selected' : '' }}>
                                                {{ $kk->nama_kategori_klinis }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idkategori_klinis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- DROPDOWN KATEGORI --}}
                                <div class="mb-3">
                                    <label for="idkategori" class="form-label fw-bold">Kategori</label>
                                    <select class="form-select @error('idkategori') is-invalid @enderror" 
                                            id="idkategori" 
                                            name="idkategori" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->idkategori }}" 
                                                {{-- Logic Selected --}}
                                                {{ old('idkategori', $data->idkategori) == $k->idkategori ? 'selected' : '' }}>
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idkategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                                <a href="{{ route('admin.kode_tindakan_terapi.index') }}" class="btn btn-secondary">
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