@extends('layouts.lte.main')

@section('content')
<div class="app-content">
    <div class="container-fluid pt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Role untuk: <strong>{{ $user->nama }}</strong></h3>
                    </div>
                    
                    {{-- ACTION KE ROUTE UPDATE --}}
                    <form action="{{ route('admin.management_role.update', $user->iduser) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- WAJIB ADA UNTUK RESOURCE UPDATE --}}
                        
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-1"></i> 
                                Role aktif sebelumnya akan otomatis menjadi <strong>Non-Aktif</strong>.
                            </div>

                            <div class="form-group">
                                <label class="fw-bold mb-2">Pilih Role Baru</label>
                                <select name="idrole" class="form-select" required>
                                    <option value="">-- Pilih Role --</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->idrole }}">{{ $role->nama_role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="{{ route('admin.management_role.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection