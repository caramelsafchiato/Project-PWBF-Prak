<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter; // Jangan lupa import model ini

class ResepsionisController extends Controller
{
    public function index()
    {
        // Ambil Tanggal Hari Ini
        $today = date('Y-m-d');

        // Hitung Statistik Hari Ini
        $totalHariIni = TemuDokter::whereDate('waktu_daftar', $today)->count();
        $menunggu     = TemuDokter::whereDate('waktu_daftar', $today)->where('status', 'Menunggu')->count();
        $selesai      = TemuDokter::whereDate('waktu_daftar', $today)->where('status', 'Selesai')->count();

        return view('resepsionis.dashboard', compact('totalHariIni', 'menunggu', 'selesai'));
    }
}