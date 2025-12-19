@extends('layouts.lte.main')

@section('content')

{{-- 2. HEADER RSHP UNAIR --}}
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                <div class="d-flex align-items-center justify-content-between p-3" style="background: linear-gradient(to right, #fefefe, #f2f6ff); border-bottom: 3px solid #0b2d57;">
                    <img src="{{ asset('images/logo-unair-biru.png') }}" alt="Logo UNAIR" style="max-width: 100px;">
                    <h1 class="text-center flex-grow-1 mx-3" style="font-size: 1.8rem; line-height: 1.4; color: #0b2d57; margin: 0;">
                        UNIVERSITAS AIRLANGGA<br>RUMAH SAKIT HEWAN PENDIDIKAN
                    </h1>
                    <img src="{{ asset('images/logo-rshp.png') }}" alt="Logo RSHP" style="max-width: 127px;">
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. CONTENT LAYANAN --}}
<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="section mb-5">
                    <h1 class="text-center" style="color: #0b2d57; font-size: 26px; margin-bottom: 30px;">LAYANAN UMUM</h1>
                    <p class="text-center mx-auto lead" style="max-width: 800px;">
                        Rumah Sakit Hewan Pendidikan Universitas Airlangga melakukan layanan-layanan, 
                        baik atas kehendak klien atau rujukan dokter hewan praktisi sebagai berikut:
                    </p>
                </div>
                
                {{-- CARD: Poliklinik --}}
                <div class="card card-outline card-primary shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-person-fill-up me-2"></i> Poliklinik (Rawat Jalan)</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Poliklinik adalah layanan rawat jalan dimana pelayanan kesehatan hewan dilakukan tanpa pasien menginap. 
                            Poliklinik melayani tindakan observasi, diagnosis, pengobatan, rehabilitasi medik, serta pelayanan kesehatan lainnya seperti permintaan surat keterangan sehat. 
                            Tindakan observasi dan diagnosis, juga bisa diteguhkan dengan berbagai macam pemeriksaan yang bisa kami lakukan, misalnya pemeriksaan sitologi, dermatologi, hematologi, atau pemeriksaan radiologi, ultrasonografi, bahkan pemeriksaan elektrokardiografi.
                        </p>
                        <p class="fw-bold">Layanan kesehatan hewan di poliklinik yang kami lakukan antara lain:</p>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Rawat jalan</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Vaksinasi</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Akupuntur</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kemoterapi</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Fisioterapi</li>
                                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Mandi terapi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD: Rawat Inap --}}
                <div class="card card-outline card-info shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-hospital-fill me-2"></i> Rawat Inap</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Rawat inap dilakukan pada pasien-pasien yang berat atau parah dan membutuhkan perawatan intensif. 
                            Pasien akan diobservasi dan mendapat perawatan intensif dibawah pengawasan dokter dan paramedis yang handal. 
                            Sebelum rawat inap, klien wajib mengisi *inform consent* dan menyetujui rencana terapi yang akan dijalankan.
                        </p>
                    </div>
                </div>

                {{-- CARD: Bedah --}}
                <div class="card card-outline card-warning shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h2 class="card-title text-dark" style="font-size: 1.5rem;"><i class="bi bi-scissors me-2"></i> Bedah (Minor & Mayor)</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="fw-bold text-muted">Tindakan Bedah Minor</h5>
                                <ul>
                                    <li>Jahit luka</li>
                                    <li>Kastrasi</li>
                                    <li>Othematoma</li>
                                    <li>Scaling - root planning</li>
                                    <li>Ektraksi gigi</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="fw-bold text-muted">Tindakan Bedah Mayor</h5>
                                <ul>
                                    <li>Sectio caesaria</li>
                                    <li>Hernia</li>
                                    <li>Operasi tumor</li>
                                    <li>Fraktur</li>
                                    <li>Ortopedi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD: Pemeriksaan --}}
                <div class="card card-outline card-success shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h2 class="card-title text-white" style="font-size: 1.5rem;"><i class="bi bi-search me-2"></i> Pemeriksaan Diagnostik & Grooming</h2>
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold">Pemeriksaan yang Tersedia:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul>
                                    <li>Pemeriksaan Sitologi</li>
                                    <li>Pemeriksaan Dermatologi</li>
                                    <li>Pemeriksaan Hematologi</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>Pemeriksaan Radiografi</li>
                                    <li>Pemeriksaan Ultrasonografi</li>
                                </ul>
                            </div>
                        </div>
                        <p class="mt-3">
                            Selain layanan medis, Rumah Sakit Hewan Pendidikan Universitas Airlangga juga melayani grooming pada hewan kesayangan.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection