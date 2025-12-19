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
                        <li class="breadcrumb-item"><a href="{{ route('admin.data_pet.index') }}">Data Pet</a></li>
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
                            <h3 class="card-title">Edit Data Hewan</h3>
                        </div>
                        
                        {{-- Form Update --}}
                        <form action="{{ route('admin.data_pet.update', $pet->idpet) }}" method="POST">
                            @csrf 
                            @method('PUT') {{-- Wajib untuk Update --}}
                            
                            <div class="card-body">
                                
                                {{-- NAMA PET --}}
                                <div class="mb-3">
                                    <label for="nama" class="form-label fw-bold">Nama Hewan</label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama', $pet->nama) }}" 
                                           placeholder="Contoh: Mochi" 
                                           required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- PEMILIK --}}
                                <div class="mb-3">
                                    <label for="idpemilik" class="form-label fw-bold">Pemilik</label>
                                    <select class="form-select @error('idpemilik') is-invalid @enderror" 
                                            id="idpemilik" 
                                            name="idpemilik" required>
                                        <option value="">-- Pilih Pemilik --</option>
                                        @foreach($pemilik as $p)
                                            <option value="{{ $p->idpemilik }}" 
                                                {{ old('idpemilik', $pet->idpemilik) == $p->idpemilik ? 'selected' : '' }}>
                                                {{ $p->user->nama ?? 'User Terhapus' }} ({{ $p->alamat }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idpemilik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- RAS HEWAN --}}
                                <div class="mb-3">
                                    <label for="idras_hewan" class="form-label fw-bold">Ras Hewan</label>
                                    <select class="form-select @error('idras_hewan') is-invalid @enderror" 
                                            id="idras_hewan" 
                                            name="idras_hewan" required>
                                        <option value="">-- Pilih Ras --</option>
                                        @foreach($ras as $r)
                                            <option value="{{ $r->idras_hewan }}" 
                                                {{ old('idras_hewan', $pet->idras_hewan) == $r->idras_hewan ? 'selected' : '' }}>
                                                {{ $r->nama_ras }} ({{ $r->jenisHewan->nama_jenis_hewan ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idras_hewan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    {{-- JENIS KELAMIN --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="jenis_kelamin" class="form-label fw-bold">Jenis Kelamin</label>
                                        <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                                id="jenis_kelamin" 
                                                name="jenis_kelamin" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="J" {{ old('jenis_kelamin', $pet->jenis_kelamin) == 'J' ? 'selected' : '' }}>Jantan</option>
                                            <option value="B" {{ old('jenis_kelamin', $pet->jenis_kelamin) == 'B' ? 'selected' : '' }}>Betina</option>
                                        </select>
                                        @error('jenis_kelamin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- TANGGAL LAHIR --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal_lahir" class="form-label fw-bold">Tanggal Lahir</label>
                                        <input type="date" 
                                               class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                               id="tanggal_lahir" 
                                               name="tanggal_lahir" 
                                               value="{{ old('tanggal_lahir', $pet->tanggal_lahir) }}" required>
                                        @error('tanggal_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- WARNA / TANDA --}}
                                <div class="mb-3">
                                    <label for="warna_tanda" class="form-label fw-bold">Warna / Tanda Khusus</label>
                                    <input type="text" 
                                           class="form-control @error('warna_tanda') is-invalid @enderror" 
                                           id="warna_tanda" 
                                           name="warna_tanda" 
                                           value="{{ old('warna_tanda', $pet->warna_tanda) }}" 
                                           placeholder="Contoh: Putih Belang Hitam" required>
                                    @error('warna_tanda')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                                <a href="{{ route('admin.data_pet.index') }}" class="btn btn-secondary">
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