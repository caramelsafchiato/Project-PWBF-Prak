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

{{-- 3. CONTENT STRUKTUR --}}
<div class="app-content">
    <div class="container-fluid">
        <h1 class="text-center" style="color: #0b2d57; margin-bottom: 40px; font-size: 26px;">STRUKTUR ORGANISASI</h1>

        <div class="row justify-content-center">

            {{-- JABATAN 1: DIREKTUR (Di tengah) --}}
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card shadow-lg h-100 mx-auto" style="max-width: 300px;">
                    <div class="card-header text-center bg-primary text-white">
                        <h3 class="card-title text-white mb-0 w-100">DIREKTUR</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="position-relative">
                            <img src="{{ asset('images/foto-direktur.png') }}" alt="Foto direktur" class="img-fluid rounded shadow mb-3" style="max-width: 180px; height: auto;">
                        </div>
                        <p class="fw-bold mb-0" style="color: #0b2d57;">Dr. Ira Sari Yudaniayanti, M.P., drh.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-4">

            {{-- JABATAN 2: WAKIL DIREKTUR 1 --}}
            <div class="col-md-6 col-lg-4 col-sm-6 mb-4">
                <div class="card shadow-lg h-100 mx-auto" style="max-width: 300px;">
                    <div class="card-header text-center bg-info text-white">
                        <h3 class="card-title text-white mb-0 w-100">WAKIL DIREKTUR 1</h3>
                        <hr> 
                        <p class="small mb-0 mt-1">Pelayanan Medis, Pendidikan dan Penelitian</p>
                    </div>
                    <div class="card-body text-center">
                        <div class="position-relative">
                            <img src="{{ asset('images/foto-wadik1.png') }}" alt="Wadir1" class="img-fluid rounded shadow mb-3" style="max-width: 180px; height: auto;">
                        </div>
                        <p class="fw-bold mb-0" style="color: #0b2d57;">Dr. Nusdianto Triakoso, M.P., drh.</p>
                    </div>
                </div>
            </div>

            {{-- JABATAN 3: WAKIL DIREKTUR 2 --}}
            <div class="col-md-6 col-lg-4 col-sm-6 mb-4">
                <div class="card shadow-lg h-100 mx-auto" style="max-width: 300px;">
                    <div class="card-header text-center bg-info text-white">
                        <h3 class="card-title text-white mb-0 w-100">WAKIL DIREKTUR 2</h3> <hr>
                        <p class="small mb-0 mt-1">Sumber Daya Manusia, Sarana Prasarana dan Keuangan</p>
                    </div>
                    <div class="card-body text-center">
                        <div class="position-relative">
                            <img src="{{ asset('images/foto-wadik2.png') }}" alt="Wadir2" class="img-fluid rounded shadow mb-3" style="max-width: 180px; height: auto;">
                        </div>
                        <p class="fw-bold mb-0" style="color: #0b2d57;">Dr. Miyayu Soneta S., M.Vet., drh.</p>
                    </div>
                </div>
            </div>
            
        </div>
        
        {{-- Anda bisa menambahkan gambar diagram struktur di sini --}}
        

    </div>
</div>
@endsection