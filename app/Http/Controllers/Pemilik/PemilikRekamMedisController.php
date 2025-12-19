<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemilik;
use App\Models\TemuDokter;

class PemilikRekamMedisController extends Controller
{
    /**
     * Menampilkan daftar riwayat rekam medis (timeline)
     */
    // app/Http/Controllers/Pemilik/PemilikRekamMedisController.php

    public function index()
    {
        $userId = Auth::id();
        $pemilik = Pemilik::where('iduser', $userId)->firstOrFail();
        $idpemilik = $pemilik->idpemilik;

        $riwayatMedis = TemuDokter::whereHas('pet', function($query) use ($idpemilik) {
                            $query->where('idpemilik', $idpemilik);
                        })
                        ->whereHas('rekam_medis')
                        ->with([
                            'pet.jenisHewan', 
                            'dokter.user',
                            // PERBAIKAN DISINI: Gunakan 'tindakan', bukan 'kodeTindakan'
                            'rekam_medis.tindakan' 
                        ])
                        ->latest('waktu_daftar')
                        ->get();
                        
        return view('pemilik.rekam_medis.index', compact('riwayatMedis'));
    }
}