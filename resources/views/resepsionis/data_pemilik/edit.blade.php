@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Edit Data Pemilik</h3></div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Cek Error Validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card card-warning card-outline shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Form Perubahan Data</h3>
                    </div>
                    
                    <form action="{{ route('resepsionis.data_pemilik.update', $pemilik->idpemilik) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="card-body">
                            
                            {{-- 1. NAMA (Ada di tabel User) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" 
                                       value="{{ old('nama', $pemilik->user->nama ?? '') }}" required>
                            </div>

                            {{-- 2. NO WA (Ada di tabel Pemilik, nama kolom: no_wa) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">No. HP / WhatsApp</label>
                                <input type="text" name="no_wa" class="form-control" 
                                       value="{{ old('no_wa', $pemilik->no_wa ?? '-') }}" required>
                            </div>

                            {{-- 3. ALAMAT (Ada di tabel Pemilik) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pemilik->alamat ?? '-') }}</textarea>
                            </div>

                        </div>
                        
                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('resepsionis.data_pemilik.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-1"></i> Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection