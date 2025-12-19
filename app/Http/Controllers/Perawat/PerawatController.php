<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;

class PerawatController extends Controller
{
    public function index()
    {
        // [PERBAIKAN DISINI]
        // Hitung pasien yang statusnya 'Menunggu' (bukan 'Belum')
        $pasienMenunggu = TemuDokter::where('status', 'Menunggu')
                            ->whereDate('waktu_daftar', date('Y-m-d')) // Hanya hari ini
                            ->count();

        // Hitung pasien yang sudah 'Proses' (sedang di dokter)
        $pasienDiproses = TemuDokter::where('status', 'Proses')
                            ->whereDate('waktu_daftar', date('Y-m-d'))
                            ->count();

        return view('perawat.dashboard', compact('pasienMenunggu', 'pasienDiproses'));
    }
}