<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\RoleUser; 

class DokterProfileController extends Controller
{
    /**
     * Menampilkan Halaman Profil
     */
    public function index()
    {
        $iduser = Auth::id();

        // Ambil data dokter via RoleUser untuk mendapatkan detail (jika ada relasi ke tabel detail dokter)
        // Jika tidak punya tabel detail khusus, cukup Auth::user() di view juga bisa.
        // Tapi kita biarkan query ini agar konsisten jika nanti mau menampilkan Spesialisasi.
        $dokter = RoleUser::where('iduser', $iduser)
                            ->where('idrole', 2) // ID Role 2 = Dokter
                            ->with(['user', 'dokter_detail']) 
                            ->first();

        if (!$dokter) {
            return redirect()->route('dokter.dashboard')->with('error', 'Data profil tidak ditemukan.');
        }

        return view('dokter.profile', compact('dokter'));
    }

    /**
     * Proses Update Data Diri (HANYA NAMA & EMAIL)
     */
    public function update(Request $request)
    {
        $user = Auth::user(); 

        $request->validate([
            'nama'  => 'required|string|max:255',
            // Validasi email unik, ignore user saat ini
            'email' => 'required|email|max:255|unique:user,email,' . $user->iduser . ',iduser',
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan oleh pengguna lain.',
        ]);

        try {
            // Update Nama dan Email
            $user->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);

            return redirect()->back()->with('success', 'Data profil berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

    /**
     * Proses Ganti Password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed', 
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.min'          => 'Password baru minimal 6 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        try {
            Auth::user()->update([
                'password' => Hash::make($request->new_password)
            ]);

            return redirect()->back()->with('success', 'Password berhasil diubah!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengubah password: ' . $e->getMessage());
        }
    }
}