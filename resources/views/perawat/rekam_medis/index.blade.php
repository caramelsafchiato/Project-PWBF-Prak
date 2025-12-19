@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Riwayat Pemeriksaan Perawat</h3></div>
                <div class="col-sm-6">
                      <a href="{{ route('perawat.rekam_medis.create') }}" class="btn btn-primary float-sm-end">
                        <i class="bi bi-plus-lg me-1"></i> Input Pasien Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header"><h3 class="card-title">Data Pasien Yang Sudah Diperiksa</h3></div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th>Tanggal Periksa</th>
                                <th>Pasien</th>
                                <th>Pemilik</th>
                                <th>Anamnesa (Keluhan)</th>
                                <th class="text-center" style="width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ date('d-m-Y H:i', strtotime($row->created_at)) }}</td>
                                    <td>
                                        {{-- NAMA PASIEN BISA DIKLIK (MUNCUL MODAL PASIEN) --}}
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalPasien{{ $row->idrekam_medis }}" class="text-decoration-none fw-bold">
                                            {{ $row->pet->nama }} <i class="bi bi-info-circle-fill text-info ms-1" style="font-size: 0.8rem;"></i>
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ $row->pet->jenisHewan->nama_jenis_hewan ?? '' }}</small>
                                    </td>
                                    <td>{{ $row->pet->pemilik->user->nama ?? '-' }}</td>
                                    <td>{{ Str::limit($row->anamnesa, 50) }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            
                                            {{-- 1. TOMBOL LIHAT HASIL PEMERIKSAAN (RM) --}}
                                            <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalRM{{ $row->idrekam_medis }}" title="Lihat Hasil Pemeriksaan">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            {{-- 2. TOMBOL EDIT --}}
                                            <a href="{{ route('perawat.rekam_medis.edit', $row->idrekam_medis) }}" class="btn btn-warning" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- 3. TOMBOL HAPUS --}}
                                            <form action="{{ route('perawat.rekam_medis.destroy', $row->idrekam_medis) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pemeriksaan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                                {{-- ========================================== --}}
                                {{-- MODAL 1: DETAIL PASIEN (POP-UP SAAT KLIK NAMA) --}}
                                {{-- ========================================== --}}
                                <div class="modal fade" id="modalPasien{{ $row->idrekam_medis }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i> Detail Pasien</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center mb-3">
                                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                        <i class="bi bi-emoji-smile fs-1 text-secondary"></i>
                                                    </div>
                                                    <h4 class="mt-2 fw-bold">{{ $row->pet->nama }}</h4>
                                                    <span class="badge bg-info text-dark">{{ $row->pet->jenisHewan->nama_jenis_hewan ?? '-' }}</span>
                                                </div>
                                                <hr>
                                                <dl class="row">
                                                    <dt class="col-sm-4">Ras</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->rasHewan->nama_ras ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Jenis Hewan</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->jenisHewan->nama_jenis_hewan ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Jenis Kelamin</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->jenis_kelamin == 'J' ? 'Jantan' : 'Betina' }}</dd>

                                                    <dt class="col-sm-4">Warna/Tanda</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->warna_tanda ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Pemilik</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->user->nama ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Kontak (WA)</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->no_wa ?? '-' }}</dd>
                                                    
                                                    <dt class="col-sm-4">Alamat</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->alamat ?? '-' }}</dd>
                                                </dl>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ========================================== --}}
                                {{-- MODAL 2: DETAIL PEMERIKSAAN (POP-UP SAAT KLIK MATA) --}}
                                {{-- ========================================== --}}
                                <div class="modal fade" id="modalRM{{ $row->idrekam_medis }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title"><i class="bi bi-file-medical me-2"></i> Hasil Pemeriksaan Awal</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <dl class="row">
                                                    <dt class="col-sm-4">Tanggal Periksa</dt>
                                                    <dd class="col-sm-8">{{ date('d F Y, H:i', strtotime($row->created_at)) }} WIB</dd>

                                                    <dt class="col-sm-4">Anamnesa</dt>
                                                    <dd class="col-sm-8">{{ $row->anamnesa }}</dd>

                                                    <dt class="col-sm-4">Temuan Klinis</dt>
                                                    <dd class="col-sm-8">{{ $row->temuan_klinis ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Diagnosa</dt>
                                                    <dd class="col-sm-8">{{ $row->diagnosa ?? '-' }}</dd>
                                                </dl>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pemeriksaan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection