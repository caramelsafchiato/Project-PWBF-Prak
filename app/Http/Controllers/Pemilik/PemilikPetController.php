<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemilik;
use App\Models\DataPet;

class PemilikPetController extends Controller
{
    /**
     * Menampilkan daftar semua hewan milik pemilik yang sedang login.
     */
    public function index()
    {
        // Ambil ID Pemilik yang sedang login
        $user = Auth::user();
        // Asumsi: idpemilik disimpan di session atau relasi user->pemilik
        $idPemilik = $user->pemilik->idpemilik; 

        // Ambil data hewan milik user tersebut
        // PENTING: Tambahkan 'rekamMedis.dokter.user' dan 'rekamMedis.tindakan' di ->with()
        $dataHewan = DataPet::with([
        'jenisHewan', 
        'rasHewan', 
        'rekamMedis' => function($query) { // <-- Pastikan ini 'rekamMedis'
            $query->latest(); 
        },
        'rekamMedis.dokter.user', 
        'rekamMedis.tindakan'
            ])
            ->where('idpemilik', $idPemilik)
            ->get();

        return view('pemilik.data_pet.index', compact('dataHewan'));
    }
}