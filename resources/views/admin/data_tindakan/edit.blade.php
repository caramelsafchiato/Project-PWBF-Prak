@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Tindakan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.data_tindakan.index') }}">Data Tindakan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    
                    {{-- Alert Error --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card card-warning card-outline shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title">Edit Data Tindakan</h3>
                        </div>
                        
                        <form action="{{ route('admin.data_tindakan.update', $detail->iddetail_rekam_medis) }}" method="POST">
                            @csrf 
                            @method('PUT') {{-- Wajib untuk Update --}}
                            
                            <div class="card-body">
                                
                                {{-- PILIH REKAM MEDIS --}}
                                <div class="mb-3">
                                    <label for="idrekam_medis" class="form-label fw-bold">Pilih Rekam Medis</label>
                                    <select class="form-select @error('idrekam_medis') is-invalid @enderror" 
                                            id="idrekam_medis" 
                                            name="idrekam_medis" required>
                                        <option value="">-- Pilih RM --</option>
                                        @foreach($rekamMedis as $rm)
                                            <option value="{{ $rm->idrekam_medis }}" 
                                                {{-- Logic Selected --}}
                                                {{ old('idrekam_medis', $detail->idrekam_medis) == $rm->idrekam_medis ? 'selected' : '' }}>
                                                {{ date('d/m/Y', strtotime($rm->created_at)) }} - {{ $rm->pet->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('idrekam_medis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- PILIH JENIS TINDAKAN --}}
                                <div class="mb-3">
                                    <label for="idkode_tindakan_terapi" class="form-label fw-bold">Jenis Tindakan</label>
                                    <select class="form-select @error('idkode_tindakan_terapi') is-invalid @enderror" 
                                            id="idkode_tindakan_terapi" 
                                            name="idkode_tindakan_terapi" required>
                                        <option value="">-- Pilih Tindakan --</option>
                                        @foreach($listTindakan as $t)
                                            <option value="{{ $t->idkode_tindakan_terapi }}" 
                                                {{ old('idkode_tindakan_terapi', $detail->idkode_tindakan_terapi) == $t->idkode_tindakan_terapi ? 'selected' : '' }}>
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
                                    <label for="detail" class="form-label fw-bold">Keterangan Detail</label>
                                    <textarea class="form-control @error('detail') is-invalid @enderror" 
                                              id="detail" 
                                              name="detail" 
                                              rows="3">{{ old('detail', $detail->detail) }}</textarea>
                                    @error('detail')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save me-1"></i> Update Data
                                </button>
                                <a href="{{ route('admin.data_tindakan.index') }}" class="btn btn-secondary">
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