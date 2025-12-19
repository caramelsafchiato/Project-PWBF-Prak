<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemilik;
use App\Models\DataPet;
use App\Models\TemuDokter;

class PemilikController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 2. Ambil data Pemilik berdasarkan ID User
        $pemilik = Pemilik::where('iduser', $userId)->first();
        
        // PENTING: Jika pemilik tidak ditemukan
        if (!$pemilik) {
            return redirect('/')->with('error', 'Data pemilik tidak ditemukan untuk user ini.');
        }

        $idpemilik = $pemilik->idpemilik;

        // 3. Ambil data yang dibutuhkan di dashboard
        $dataHewan = DataPet::where('idpemilik', $idpemilik)
                            ->with('jenisHewan')
                            ->get();

        // Ambil riwayat reservasi terbaru
        $riwayatReservasi = TemuDokter::whereHas('pet', function($query) use ($idpemilik) {
                                    $query->where('idpemilik', $idpemilik);
                                })
                                ->with(['pet', 'dokter.user'])
                                ->latest('waktu_daftar')
                                ->take(5)
                                ->get();
        
        // Perhitungan:
        $totalHewan = $dataHewan->count();
        
        $reservasiAktif = TemuDokter::whereHas('pet', function($query) use ($idpemilik) {
                                    $query->where('idpemilik', $idpemilik);
                                })
                                ->whereIn('status', ['Menunggu', 'Proses'])
                                ->count();
                                
        return view('pemilik.dashboard', compact(
            'pemilik', 
            'dataHewan', 
            'riwayatReservasi', 
            'totalHewan', 
            'reservasiAktif'
        ));
    }
}