@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Tindakan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.data_tindakan.index') }}">Data Tindakan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6"> 
                    
                    {{-- Alert Error / Success --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-primary card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Input Tindakan Baru</h3>
                        </div>
                        
                        <form action="{{ route('admin.data_tindakan.store') }}" method="POST">
                            @csrf 
                            
                            <div class="card-body">
                                
                                {{-- PILIH REKAM MEDIS --}}
                                <div class="mb-3">
                                    <label for="idrekam_medis" class="form-label fw-bold">Pilih Pasien (Status: Proses)</label>
                                    <select class="form-select @error('idrekam_medis') is-invalid @enderror" 
                                            id="idrekam_medis" 
                                            name="idrekam_medis" required>
                                        <option value="">-- Pilih Pasien --</option>
                                        @foreach($rekamMedis as $rm)
                                            <option value="{{ $rm->idrekam_medis }}" {{ old('idrekam_medis') == $rm->idrekam_medis ? 'selected' : '' }}>
                                                {{ date('d/m/Y', strtotime($rm->created_at)) }} - {{ $rm->pet->nama }} ({{ $rm->pet->jenis_kelamin == 'J' ? 'Jantan' : 'Betina' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idrekam_medis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted">Hanya menampilkan pasien yang sedang diperiksa (PROSES).</div>
                                </div>

                                {{-- PILIH JENIS TINDAKAN --}}
                                <div class="mb-3">
                                    <label for="idkode_tindakan_terapi" class="form-label fw-bold">Jenis Tindakan</label>
                                    <select class="form-select @error('idkode_tindakan_terapi') is-invalid @enderror" 
                                            id="idkode_tindakan_terapi" 
                                            name="idkode_tindakan_terapi" required>
                                        <option value="">-- Pilih Tindakan --</option>
                                        @foreach($listTindakan as $t)
                                            <option value="{{ $t->idkode_tindakan_terapi }}" {{ old('idkode_tindakan_terapi') == $t->idkode_tindakan_terapi ? 'selected' : '' }}>
                                                [{{ $t->kode }}] {{ $t->deskripsi_tindakan_terapi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idkode_tindakan_terapi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- DETAIL TAMBAHAN --}}
                                <div class="mb-3">
                                    <label for="detail" class="form-label fw-bold">Keterangan Detail (Opsional)</label>
                                    <textarea class="form-control @error('detail') is-invalid @enderror" 
                                              id="detail" 
                                              name="detail" 
                                              rows="3" 
                                              placeholder="Contoh: Dosis 2ml, diberikan IV">{{ old('detail') }}</textarea>
                                    @error('detail')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                {{-- Tombol Kembali --}}
                                <a href="{{ route('admin.data_tindakan.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>

                                <div>
                                    {{-- Tombol Simpan & Tambah Lagi (Status Tetap PROSES) --}}
                                    <button type="submit" name="action_type" value="save_add" class="btn btn-info text-white me-2">
                                        <i class="bi bi-plus-circle me-1"></i> Simpan & Tambah Lagi
                                    </button>

                                    {{-- Tombol Simpan & Selesai (Status Jadi SELESAI) --}}
                                    <button type="submit" name="action_type" value="save_finish" class="btn btn-success" onclick="return confirm('Apakah semua tindakan sudah selesai? Status pasien akan diubah menjadi SELESAI.');">
                                        <i class="bi bi-check-circle me-1"></i> Simpan & Selesai
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    </div>
            </div>
        </div>
    </div>
@endsection