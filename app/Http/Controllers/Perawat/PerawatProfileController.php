<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PerawatProfileController extends Controller
{
    /**
     * Menampilkan Halaman Profil Perawat
     */
    public function index()
    {
        $user = Auth::user();
        return view('perawat.profile', compact('user'));
    }

    /**
     * Update Data Diri (Nama & Email)
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi Input
        $request->validate([
            'nama'  => 'required|string|max:255',
            // Validasi email unique, tapi kecualikan (ignore) user yang sedang login saat ini
            // Format: unique:nama_tabel,nama_kolom,id_yang_diabaikan,nama_kolom_id
            'email' => 'required|email|max:255|unique:user,email,'.$user->iduser.',iduser',
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan oleh pengguna lain.',
        ]);

        try {
            // Update data Nama dan Email
            $user->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);

            return redirect()->back()->with('success', 'Biodata berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

    /**
     * Ganti Password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal 6 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Cek apakah password lama sesuai dengan database
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        try {
            // Update password baru (di-hash)
            Auth::user()->update([
                'password' => Hash::make($request->new_password)
            ]);

            return redirect()->back()->with('success', 'Password berhasil diubah!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengubah password: ' . $e->getMessage());
        }
    }
}