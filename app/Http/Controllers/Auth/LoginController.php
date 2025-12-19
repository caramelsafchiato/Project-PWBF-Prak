<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ManagementRole; // Penyesuaian nama Model Role kamu

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Cari user dengan relasi roleUser yang statusnya 1
        $user = User::with(['roleUser' => function($query) {
            $query->where('status', 1);
        }, 'roleUser.role']) // Load relasi ke role juga
        ->where('email', $request->input('email'))
        ->first();

        // Cek user ditemukan atau tidak
        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'Email tidak ditemukan atau akun tidak aktif.'])
                ->withInput();
        }

        // Cek password
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'Password salah.'])
                ->withInput();
        }

        // Ambil nama role (Menggunakan ManagementRole sesuai file kamu)
        // Menggunakan [0] karena relasi roleUser adalah HasMany (Array)
        $idRole = $user->roleUser[0]->idrole ?? null;
        $namaRole = ManagementRole::where('idrole', $idRole)->first();

        // Login user ke session
        Auth::login($user);

        // Simpan session user
        $request->session()->put([
            'user_id' => $user->iduser,
            'user_name' => $user->nama,
            'user_email' => $user->email,
            'user_role' => $idRole ?? 'user',
            'user_role_name' => $namaRole->nama_role ?? 'User',
            'user_status' => $user->roleUser[0]->status ?? 'active',
        ]);

        $userRole = $user->roleUser[0]->idrole ?? null;

        // Redirect menggunakan Switch Case (Sesuai Gambar)
        switch ($userRole) {
            case '1':
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
            case '2':
                return redirect()->route('dokter.dashboard')->with('success', 'Login berhasil!');
            case '3':
                return redirect()->route('perawat.dashboard')->with('success', 'Login berhasil!');
            case '4':
                return redirect()->route('resepsionis.dashboard')->with('success', 'Login berhasil!');
            case '5': // Tambahan untuk Pemilik
                return redirect()->route('pemilik.dashboard')->with('success', 'Login berhasil!');
            default:
                return redirect()->route('site.home')->with('success', 'Login berhasil!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logout berhasil!');
    }
}