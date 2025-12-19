<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP UNIVERSITAS AIRLANGGA - Register</title>
    
    <style>
        /* --- CSS Custom (Sama dengan Login) --- */
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 30px 50px;
            background: linear-gradient(to right, #fefefe, #f2f6ff);
            border-bottom: 3px solid #0b2d57;
        }

        .header img {
            max-width: 120px;
            height: auto;
        }

        .header h1 {
            text-align: center;
            flex: 1;
            font-size: 24px;
            line-height: 1.4;
            color: #0b2d57;
            margin: 0 10px;
        }

        /* Kita gunakan style .login-box juga untuk register agar seragam */
        .register-box {
            width: 400px; /* Sedikit lebih lebar dari login karena inputnya lebih banyak */
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            background: #0b2d57;
            color: white;
            padding: 12px;
            border-radius: 6px;
            margin-top: 0;
            font-size: 20px;
        }

        /* Style untuk Label input agar lebih rapi */
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #0b2d57;
            font-size: 14px;
        }

        .register-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #f4f8ff;
            font-size: 14px;
            box-sizing: border-box; /* Penting agar padding tidak menambah lebar */
            display: block;
        }

        /* Style jika ada error validasi Laravel */
        .register-box input.is-invalid {
            border-color: #dc3545;
            background-color: #fff6f6;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #0b2d57;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .register-box button:hover {
            background: #154a8a;
        }

        .error-message {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        /* Link tambahan di bawah tombol */
        .auth-links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .auth-links a {
            color: #0b2d57;
            text-decoration: none;
            font-weight: bold;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ asset('images/logo-unair-biru.png') }}" alt="Logo UNAIR">
        <h1>UNIVERSITAS AIRLANGGA<br>RUMAH SAKIT HEWAN PENDIDIKAN</h1>
        <img src="{{ asset('images/logo-rshp.png') }}" alt="Logo RSHP">
    </div>

    <div class="register-box">
        <h2>Pendaftaran Akun Baru</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" 
                       class="@error('name') is-invalid @enderror" 
                       placeholder="Masukkan nama lengkap Anda" required autofocus>
                
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                       class="@error('email') is-invalid @enderror" 
                       placeholder="Contoh: nama@email.com" required>
                
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" 
                       class="@error('password') is-invalid @enderror" 
                       placeholder="Minimal 8 karakter" required autocomplete="new-password">

                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" 
                       placeholder="Ketik ulang password Anda" required autocomplete="new-password">
                </div>

            <button type="submit">Daftar Sekarang</button>

             <div class="auth-links">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </form>
    </div>

</body>
</html>