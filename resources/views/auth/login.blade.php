@extends('layouts.lte.main')

@section('content')

{{-- Hapus/kurangi kelas Bootstrap yang menyebabkan jarak terlalu jauh dari atas (mt-5 pt-5) --}}
<div class="container mt-3 pt-3"> 
    
    {{-- Header RSHP UNAIR di atas form login --}}
    <div class="row mb-4 justify-content-center">
        <div class="col-md-6">
            <div class="d-flex align-items-center justify-content-center p-4 rounded" style="background: linear-gradient(to right, #fefefe, #f2f6ff); border-bottom: 3px solid #0b2d57;">
                <img src="{{ asset('images/logo-unair-biru.png') }}" alt="Logo UNAIR" style="max-width: 80px;">
                <h1 class="text-center flex-grow-1 mx-3" style="font-size: 1.5rem; line-height: 1.4; color: #0b2d57; margin: 0;">
                    UNIVERSITAS AIRLANGGA<br>RUMAH SAKIT HEWAN PENDIDIKAN
                </h1>
                <img src="{{ asset('images/logo-rshp.png') }}" alt="Logo RSHP" style="max-width: 80px;">
            </div>
        </div>
    </div>

    {{-- Login Box Area --}}
    <div class="row justify-content-center">
        <div class="col-md-4">
            
            <div class="card card-outline card-primary shadow">
                <div class="card-header text-center" style="background-color: #0b2d57; color: white;">
                    <h3 class="h4 mb-0">Login Sistem</h3>
                </div>
                
                <div class="card-body">
                    <p class="login-box-msg text-center">Silakan masuk menggunakan akun Anda</p>
                    
                    {{-- Area Menampilkan Error Global (Jika ada) --}}
                    @if ($errors->any())
                        <div class="alert alert-danger p-2 mb-3">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        {{-- Email Field --}}
                        <div class="input-group mb-3">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" 
                                class="form-control @error('email') is-invalid @enderror" 
                                placeholder="Email Address" required autofocus style="background: #eef4ff;">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password Field --}}
                        <div class="input-group mb-3">
                            <input id="password" type="password" name="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                placeholder="Password" required style="background: #eef4ff;">
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-lock"></span></div>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block" style="background: #0b2d57; border-color: #0b2d57;">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login
                                </button>
                            </div>
                        </div>
                    </form>

                    <p class="mb-1 mt-3 text-center">
                        <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
                    </p>
                    <p class="mb-0 text-center">
                        <a href="{{ route('register') }}" class="text-center small">Daftar Akun Baru</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection