@extends('layouts.lte.main')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h3 class="mb-0">Riwayat Rekam Medis Saya</h3></div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        
        <div class="card card-outline card-info shadow-sm">
            <div class="card-body p-0">
                {{-- Diagram alir timeline rekam medis --}}
                <div class="timeline">
                    @forelse($riwayatMedis as $temu)
                        
                        {{-- Header Tanggal --}}
                        <div class="time-label">
                            <span class="bg-primary">{{ \Carbon\Carbon::parse($temu->waktu_daftar)->format('d F Y') }}</span>
                        </div>
                        
                        {{-- Item Timeline --}}
                        <div>
                            <i class="fas fa-stethoscope bg-info"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="fas fa-user-md me-1"></i> Dr. {{ $temu->dokter->user->nama ?? 'Dokter' }}</span>
                                
                                <h3 class="timeline-header">
                                    <span class="badge bg-warning me-2">{{ $temu->pet->nama ?? 'Hewan Dihapus' }}</span> 
                                    Diagnosa: {{ $temu->rekam_medis->diagnosa ?? '-' }}
                                </h3>

                                <div class="timeline-body">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-3">Jenis Hewan</dt>
                                        <dd class="col-sm-9">{{ $temu->pet->jenisHewan->nama_jenis_hewan ?? '-' }}</dd>
                                        
                                        {{-- 1. Keluhan saat pendaftaran --}}
                                        <dt class="col-sm-3">Keluhan (Pendaftaran)</dt>
                                        <dd class="col-sm-9">{{ $temu->keluhan ?? '-' }}</dd>

                                        {{-- 2. Keluhan Utama RM (jika ada) --}}
                                        @if ($temu->rekam_medis->keluhan_utama ?? false)
                                            <dt class="col-sm-3">Keluhan Utama (RM)</dt>
                                            <dd class="col-sm-9">{{ $temu->rekam_medis->keluhan_utama }}</dd>
                                        @endif
                                        
                                        {{-- 3. Tindakan Medis --}}
                                        <dt class="col-sm-3">Tindakan Medis</dt>
                                        <dd class="col-sm-9">
                                            @if ($temu->rekam_medis && $temu->rekam_medis->tindakan->count() > 0)
                                                <ul class="ps-3 mb-0">
                                                    @foreach ($temu->rekam_medis->tindakan as $tindakan)
                                                        <li>
                                                            {{ $tindakan->nama_tindakan ?? '-' }}
                                                            @if (!empty($tindakan->pivot->detail))
                                                                <span class="text-muted fst-italic">({{ $tindakan->pivot->detail }})</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="text-muted">- Tidak ada tindakan khusus</span>
                                            @endif
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="timeline-item text-center text-muted py-5">
                            <i class="bi bi-slash-circle me-1"></i> Belum ada riwayat rekam medis yang tercatat.
                        </div>
                    @endforelse
                    
                    {{-- Timeline End Marker --}}
                    <div>
                        <i class="fas fa-clock bg-gray"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection