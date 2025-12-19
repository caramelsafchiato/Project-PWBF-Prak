<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP UNIVERSITAS AIRLANGGA - Verifikasi Email</title>
    
    <style>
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

        /* --- Box Verifikasi --- */
        .verify-box {
            width: 500px; /* Sedikit lebih lebar agar teks nyaman dibaca */
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .verify-box h2 {
            margin-bottom: 20px;
            background: #0b2d57;
            color: white;
            padding: 12px;
            border-radius: 6px;
            margin-top: 0;
            font-size: 20px;
        }

        .verify-box p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 15px;
        }

        /* --- Alert Sukses (Jika email baru dikirim) --- */
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid transparent;
            font-size: 14px;
        }

        /* --- Tombol Kirim Ulang --- */
        .btn-resend {
            background: none;
            border: none;
            padding: 0;
            color: #0b2d57;
            font-weight: bold;
            text-decoration: underline;
            cursor: pointer;
            font-size: 15px;
            font-family: inherit;
        }

        .btn-resend:hover {
            color: #154a8a;
        }

        /* Link Logout kecil di bawah */
        .logout-link {
            display: block;
            margin-top: 30px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ asset('images/logo-unair-biru.png') }}" alt="Logo UNAIR">
        <h1>UNIVERSITAS AIRLANGGA<br>RUMAH SAKIT HEWAN PENDIDIKAN</h1>
        <img src="{{ asset('images/logo-rshp.png') }}" alt="Logo RSHP">
    </div>

    <div class="verify-box">
        <h2>Verifikasi Alamat Email</h2>

        <div class="card-body">
            @if (session('resent'))
                <div class="alert-success" role="alert">
                    Tautan verifikasi baru telah dikirim ke alamat email Anda.
                </div>
            @endif

            <p>
                Sebelum melanjutkan, silakan periksa email Anda untuk mendapatkan tautan verifikasi.
            </p>
            <p>
                Jika Anda tidak menerima email tersebut,
            </p>

            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn-resend">
                    klik di sini untuk meminta link baru
                </button>.
            </form>
        </div>
        
        <div class="logout-link">
            Salah akun? 
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#dc3545; cursor:pointer; text-decoration:underline;">Logout</button>
            </form>
        </div>
    </div>

</body>
</html>