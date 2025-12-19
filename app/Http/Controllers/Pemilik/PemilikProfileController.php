<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pemilik; // Pastikan model Pemilik di-import

class PemilikProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pemilik.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|max:255|unique:user,email,'.$user->iduser.',iduser',
            'no_hp'  => 'required|numeric|digits_between:10,15',
            'alamat' => 'required|string|max:255',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'no_hp.required' => 'Nomor HP/WA wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        try {
            // 1. Update Tabel USER (Nama & Email)
            $user->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);

            // 2. Update Tabel PEMILIK (No WA & Alamat)
            // Menggunakan updateOrCreate untuk jaga-jaga jika datanya belum ada
            Pemilik::updateOrCreate(
                ['iduser' => $user->iduser], // Kunci pencarian
                [
                    'no_wa'  => $request->no_hp, // Di view namanya 'no_hp', di DB 'no_wa'
                    'alamat' => $request->alamat
                ]
            );

            return redirect()->back()->with('success', 'Profil berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update profil: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}