@extends('layouts.lte.main')

@section('content')

{{-- 1. HEADER RSHP UNAIR (Menggunakan div header statis Anda) --}}
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12">
                {{-- Header yang diadaptasi dari kode statis Anda --}}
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

{{-- 2. CONTENT UTAMA --}}
<div class="app-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            
            {{-- Bagian Kiri: Informasi & Pendaftaran (Diadaptasi ke Card AdminLTE) --}}
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card card-outline card-primary shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        
                        {{-- Tag Pendaftaran Online (tag-yellow) --}}
                        <span class="badge mb-3 p-2 text-dark" style="background-color: gold; text-decoration: line-through; font-size: 1rem; font-weight: bold; width: fit-content;">PENDAFTARAN ONLINE</span>
                        <p class="lead">
                            Rumah Sakit Hewan Pendidikan Universitas Airlangga berinovasi untuk selalu meningkatkan kualitas pelayanan. 
                            Kami menyediakan fitur pendaftaran online untuk mempermudah Anda dalam mendaftarkan hewan kesayangan.
                        </p>
                        
                        {{-- Tag Jadwal Dokter (tag-blue) --}}
                        <span class="badge mb-3 p-2 text-white" style="background-color: deepskyblue; font-size: 1rem; font-weight: bold; width: fit-content;">INFORMASI JADWAL DOKTER JAGA</span>
                        <p>
                            Silakan masuk ke sistem untuk melihat jadwal dokter yang bertugas dan melakukan pendaftaran.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg" style="background-color: #0b2d57; border-color: #0b2d57;">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login / Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Video --}}
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-0 d-flex justify-content-center align-items-center">
                        <div class="embed-responsive embed-responsive-16by9" style="width: 100%; height: 100%;">
                            {{-- Mempertahankan styling dan src video Anda --}}
                            <iframe 
                                class="embed-responsive-item" 
                                src="https://www.youtube.com/embed/rCfvZPECZvE" 
                                allowfullscreen 
                                style="width: 100%; height: 350px; border-radius: 8px;">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Tambahkan footer statis jika layout utama tidak menyertakannya --}}
{{-- @if (!Auth::check())
<div class="footer" style="background-color: #0b2d57; color: white; text-align: center; padding: 15px; margin-top: 40px; font-size: 14px;">
    &copy; 2025 RSHP Universitas Airlangga. All rights reserved.
</div>
@endif --}}

@endsection