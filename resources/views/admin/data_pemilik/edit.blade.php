@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Pemilik</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.data_pemilik.index') }}">Data Pemilik</a></li>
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
                            <h3 class="card-title">Edit Data Pemilik</h3>
                        </div>
                        
                        {{-- Form Update --}}
                        <form action="{{ route('admin.data_pemilik.update', $pemilik->idpemilik) }}" method="POST">
                            @csrf 
                            @method('PUT') {{-- Wajib untuk Update --}}
                            
                            <div class="card-body">
                                
                                {{-- DROPDOWN USER --}}
                                <div class="mb-3">
                                    <label for="iduser" class="form-label fw-bold">Pilih User</label>
                                    <select class="form-select @error('iduser') is-invalid @enderror" 
                                            id="iduser" 
                                            name="iduser" required>
                                        <option value="">-- Pilih User --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->iduser }}" 
                                                {{-- Logic Selected: Cek apakah ID User sama dengan data lama --}}
                                                {{ old('iduser', $pemilik->iduser) == $user->iduser ? 'selected' : '' }}>
                                                {{ $user->nama }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('iduser')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- INPUT ALAMAT --}}
                                <div class="mb-3">
                                    <label for="alamat" class="form-label fw-bold">Alamat</label>
                                    <input type="text" 
                                           class="form-control @error('alamat') is-invalid @enderror" 
                                           id="alamat" 
                                           name="alamat" 
                                           {{-- Value: Ambil dari input lama atau database --}}
                                           value="{{ old('alamat', $pemilik->alamat) }}" 
                                           placeholder="Masukkan alamat lengkap" 
                                           required>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- INPUT NO WA --}}
                                <div class="mb-3">
                                    <label for="no_wa" class="form-label fw-bold">Nomor WhatsApp</label>
                                    <input type="text" 
                                           class="form-control @error('no_wa') is-invalid @enderror" 
                                           id="no_wa" 
                                           name="no_wa" 
                                           value="{{ old('no_wa', $pemilik->no_wa) }}" 
                                           placeholder="Contoh: 08123456789" 
                                           required>
                                    @error('no_wa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                                <a href="{{ route('admin.data_pemilik.index') }}" class="btn btn-secondary">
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