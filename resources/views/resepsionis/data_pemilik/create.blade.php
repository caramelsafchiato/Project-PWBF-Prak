@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Tambah Pemilik Hewan Baru</h3></div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- AREA MENAMPILKAN ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i> Gagal Disimpan!</h5>
                        <hr>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger shadow-sm">
                        <strong>Error Sistem:</strong> {{ session('error') }}
                    </div>
                @endif
                {{-- END AREA MENAMPILKAN ERROR --}}

                <div class="card card-primary card-outline shadow-sm">
                    <div class="card-header"><h3 class="card-title">Form Data Pemilik</h3></div>
                    
                    <form action="{{ route('resepsionis.data_pemilik.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            
                            {{-- 1. DATA PRIBADI --}}
                            <h5 class="mb-3 fw-bold text-primary"><i class="bi bi-person-fill me-2"></i> Data Pribadi</h5>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">No. HP / WhatsApp</label>
                                <input type="text" name="no_wa" class="form-control" value="{{ old('no_wa') }}" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
                            </div>

                            {{-- 2. AKUN LOGIN --}}
                            <h5 class="mb-3 fw-bold text-primary"><i class="bi bi-key-fill me-2"></i> Data Akun (Otomatis Role Pemilik)</h5>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('resepsionis.data_pemilik.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Pemilik Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection