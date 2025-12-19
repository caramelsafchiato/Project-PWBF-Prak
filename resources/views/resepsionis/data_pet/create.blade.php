@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid"><div class="row mb-2"><div class="col-sm-6"><h3 class="mb-0">Tambah Hewan Baru (Pasien)</h3></div></div></div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- AREA MENAMPILKAN ERROR DATABASE (Jika ada exception di Controller) --}}
                @if (session('error'))
                    <div class="alert alert-danger shadow-sm">
                        <strong>Error Sistem:</strong> {{ session('error') }}
                    </div>
                @endif
                
                {{-- AREA MENAMPILKAN ERROR VALIDASI UMUM (Jika $errors->any() gagal) --}}
                @if ($errors->any() && !session('error')) 
                    <div class="alert alert-warning shadow-sm">
                        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i> Ada data yang belum lengkap/salah.</h5>
                    </div>
                @endif

                <div class="card card-primary card-outline shadow-sm">
                    <div class="card-header"><h3 class="card-title">Form Data Hewan</h3></div>
                    
                    <form action="{{ route('resepsionis.data_pet.store') }}" method="POST">
                        @csrf
                        <div class="card-body">

                            {{-- 1. Pilih Pemilik (Dropdown) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pemilik Hewan <span class="text-danger">*</span></label>
                                <select name="idpemilik" class="form-select @error('idpemilik') is-invalid @enderror" required>
                                    <option value="">-- Pilih Pemilik --</option>
                                    @foreach($pemilik as $p)
                                        <option value="{{ $p->idpemilik }}" {{ old('idpemilik') == $p->idpemilik ? 'selected' : '' }}>
                                            {{ $p->user->nama }} ({{ $p->user->no_wa ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('idpemilik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 2. Nama Hewan --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Hewan <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <div class="row">
                                {{-- 3. Jenis Kelamin --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih --</option>
                                        <option value="Jantan" {{ old('jenis_kelamin') == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                        <option value="Betina" {{ old('jenis_kelamin') == 'Betina' ? 'selected' : '' }}>Betina</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                
                                {{-- 4. Tanggal Lahir --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}">
                                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                {{-- 5. Jenis Hewan (Dropdown) --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jenis Hewan <span class="text-danger">*</span></label>
                                    <select name="idjenis_hewan" class="form-select @error('idjenis_hewan') is-invalid @enderror" required>
                                        <option value="">-- Pilih Jenis --</option>
                                        @foreach($jenis as $j) 
                                            <option value="{{ $j->idjenis_hewan }}" {{ old('idjenis_hewan') == $j->idjenis_hewan ? 'selected' : '' }}>
                                                {{ $j->nama_jenis_hewan }}
                                            </option> 
                                        @endforeach
                                    </select>
                                    @error('idjenis_hewan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- 6. Ras Hewan (Dropdown) --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Ras Hewan</label>
                                    <select name="idras_hewan" class="form-select @error('idras_hewan') is-invalid @enderror">
                                        <option value="">-- Pilih Ras --</option>
                                        @foreach($ras as $r) 
                                            <option value="{{ $r->idras_hewan }}" {{ old('idras_hewan') == $r->idras_hewan ? 'selected' : '' }}>
                                                {{ $r->nama_ras }}
                                            </option> 
                                        @endforeach
                                    </select>
                                    @error('idras_hewan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- 7. Warna --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Warna & Tanda Khusus</label>
                            <textarea class="form-control @error('warna_tanda') is-invalid @enderror" 
                                    name="warna_tanda" 
                                    rows="2" 
                                    placeholder="Contoh: Belang tiga, ekor pendek, ada luka di kuping kanan">{{ old('warna_tanda') }}</textarea>
                            @error('warna_tanda') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('resepsionis.data_pet.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Data Hewan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection