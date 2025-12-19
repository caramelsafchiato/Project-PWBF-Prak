@extends('layouts.lte.main')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h3 class="mb-0">Daftar Pasien Saya</h3></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Dokter</a></li>
                        <li class="breadcrumb-item active">Rekam Medis</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Antrian & Riwayat Pasien</h3>
                </div>
                
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10px" class="text-center">No</th>
                                <th>Tanggal & Waktu</th>
                                <th>Pasien (Hewan)</th>
                                <th>Pemilik</th>
                                <th class="text-center">Status</th>
                                <th style="width: 250px" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $index => $row)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->waktu_daftar)) }} <br>
                                        <small class="text-muted">{{ date('H:i', strtotime($row->waktu_daftar)) }} WIB</small>
                                    </td>
                                    <td>
                                        {{-- Tombol Modal Detail Pasien --}}
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalPasien{{ $row->idreservasi_dokter }}" class="fw-bold text-decoration-none">
                                            {{ $row->pet->nama ?? '-' }} <i class="bi bi-info-circle-fill text-primary ms-1" style="font-size: 0.8rem;"></i>
                                        </a> <br>
                                        <small class="text-muted">{{ $row->pet->jenisHewan->nama_jenis_hewan ?? '' }}</small>
                                    </td>
                                    <td>{{ $row->pet->pemilik->user->nama ?? '-' }}</td>
                                    <td class="text-center">
                                        @php
                                            $badge = match($row->status) {
                                                'Selesai' => 'success',
                                                'Proses' => 'warning text-dark',
                                                'Batal' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge text-bg-{{ $badge }}">{{ $row->status == 'Belum' ? 'Menunggu' : $row->status }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            
                                            {{-- KONDISI 1: STATUS BELUM (Tombol Biru - Mulai Periksa) --}}
                                            @if($row->status == 'Belum')
                                                <a href="{{ route('dokter.rekam_medis.create', ['idreservasi' => $row->idreservasi_dokter]) }}" class="btn btn-primary" title="Mulai Periksa">
                                                    <i class="bi bi-stethoscope"></i>
                                                </a>

                                            {{-- KONDISI 2: STATUS PROSES (Tombol Kuning - Lanjut Periksa) --}}
                                            @elseif($row->status == 'Proses')
                                                <a href="{{ route('dokter.rekam_medis.create', ['idreservasi' => $row->idreservasi_dokter]) }}" class="btn btn-warning text-dark" title="Lanjut Periksa">
                                                    <i class="bi bi-clipboard-pulse"></i>
                                                </a>

                                            {{-- KONDISI 3: STATUS SELESAI (Tombol Edit & View) --}}
                                            @elseif($row->status == 'Selesai')
                                                @php
                                                    $rm = \App\Models\RekamMedis::where('idreservasi_dokter', $row->idreservasi_dokter)->first();
                                                @endphp
                                                @if($rm)
                                                    {{-- Tombol Edit --}}
                                                    <a href="{{ route('dokter.rekam_medis.edit', $rm->idrekam_medis) }}" class="btn btn-warning" title="Edit Rekam Medis">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    {{-- Tombol Detail RM --}}
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalRM{{ $rm->idrekam_medis }}" class="btn btn-info text-white" title="Lihat Detail RM">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                @endif
                                            @endif

                                            {{-- TOMBOL HAPUS --}}
                                            <form action="{{ route('dokter.rekam_medis.destroy', $row->idreservasi_dokter) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus antrian ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- --- MODAL DETAIL PASIEN (HEWAN & PEMILIK) --- --}}
                                <div class="modal fade" id="modalPasien{{ $row->idreservasi_dokter }}" tabindex="-1">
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
                                                    <span class="badge bg-info">{{ $row->pet->jenisHewan->nama_jenis_hewan ?? '-' }}</span>
                                                </div>
                                                <hr>
                                                <dl class="row">
                                                    <dt class="col-sm-4">Ras</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->rasHewan->nama_ras ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Jenis Kelamin</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->jenis_kelamin == 'J' ? 'Jantan' : 'Betina' }}</dd>

                                                    <dt class="col-sm-4">Warna/Tanda</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->warna_tanda ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Pemilik</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->user->nama ?? '-' }}</dd>

                                                    <dt class="col-sm-4">Kontak</dt>
                                                    {{-- PERBAIKAN: Mengambil langsung dari tabel pemilik --}}
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->no_wa ?? '-' }}</dd>
                                                    
                                                    <dt class="col-sm-4">Alamat</dt>
                                                    <dd class="col-sm-8">{{ $row->pet->pemilik->alamat ?? '-' }}</dd>
                                                </dl>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- --- MODAL DETAIL REKAM MEDIS --- --}}
                                @if(isset($rm) && $row->status == 'Selesai')
                                <div class="modal fade" id="modalRM{{ $rm->idrekam_medis }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title"><i class="bi bi-file-medical me-2"></i> Detail Rekam Medis</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 border-end">
                                                        <h6 class="fw-bold text-success border-bottom pb-2">Pemeriksaan Klinis</h6>
                                                        <dl class="row mt-2">                                                            
                                                            <dt class="col-sm-4">Anamnesa</dt>
                                                            <dd class="col-sm-8">{{ $rm->anamnesa ?? '-' }}</dd>
                                                            
                                                            <dt class="col-sm-4">Temuan</dt>
                                                            <dd class="col-sm-8">{{ $rm->temuan_klinis ?? '-' }}</dd>

                                                            <dt class="col-sm-4">Diagnosa</dt>
                                                            <dd class="col-sm-8 fw-bold text-danger">{{ $rm->diagnosa ?? '-' }}</dd>
                                                        </dl>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <h6 class="fw-bold text-success border-bottom pb-2">Tindakan & Pengobatan</h6>
                                                        
                                                        <p class="mb-1 fw-bold mt-2">Tindakan Medis:</p>
                                                        @if($rm->tindakan && $rm->tindakan->count() > 0)
                                                            <ul class="ps-3 mb-3">
                                                                @foreach($rm->tindakan as $tindakan)
                                                                    <li>
                                                                        {{-- GANTI nama_tindakan JADI deskripsi_tindakan_terapi (sesuaikan DB) --}}
                                                                        {{ $tindakan->deskripsi_tindakan_terapi ?? $tindakan->nama_tindakan }}
                                                                        
                                                                        @if($tindakan->pivot->detail)
                                                                            <br><small class="text-muted fst-italic">({{ $tindakan->pivot->detail }})</small>
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p class="text-muted">- Tidak ada tindakan khusus</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <a href="{{ route('dokter.rekam_medis.edit', $rm->idrekam_medis) }}" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil-square"></i> Edit Data
                                                </a>
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada antrian pasien saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection