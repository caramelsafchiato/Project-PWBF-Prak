<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // Tambahkan import ini untuk manajemen tanggal

class DokterController extends Controller
{
    public function index()
    {
        // Mendapatkan ID user yang sedang login
        $userId = Auth::user()->iduser;
        $today = Carbon::today();

        // 1. Ambil idrole_user Dokter yang sedang login (ID Role Dokter diasumsikan 2)
        // Kita gunakan relasi yang lebih aman jika RoleUser ada
        $userRole = \App\Models\RoleUser::where('iduser', $userId)
                                          ->where('idrole', 2) // Asumsi ID Role Dokter = 2
                                          ->first();
        
        $idRoleUser = $userRole ? $userRole->idrole_user : 0;

        // 2. Hitung Pasien Aktif (Pasien yang harus ditangani dokter hari ini)
        // Status yang harus diperhatikan: 'Menunggu' dan 'Proses'
        $pasienAktif = TemuDokter::where('idrole_user', $idRoleUser)
                                 ->whereIn('status', ['Menunggu', 'Proses']) 
                                 ->whereDate('waktu_daftar', $today)
                                 ->count();

        // 3. Hitung total pasien yang sudah diperiksa (Selesai) hari ini
        $pasienSelesai = TemuDokter::where('idrole_user', $idRoleUser)
                                   ->where('status', 'Selesai')
                                   ->whereDate('waktu_daftar', $today)
                                   ->count();

        return view('dokter.dashboard', [
            'pasienMenunggu' => $pasienAktif, // Variabel dikirim tetap 'pasienMenunggu' untuk kecocokan view
            'pasienSelesai'  => $pasienSelesai,
        ]);
    }
}