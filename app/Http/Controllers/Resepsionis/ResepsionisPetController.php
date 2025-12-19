<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataPet; 
use App\Models\Pemilik;
use App\Models\JenisHewan;
use App\Models\RasHewan;
use App\Models\TemuDokter;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\DB; 

class ResepsionisPetController extends Controller
{
    public function index()
    {
        $data = DataPet::with([
            'pemilik.user', 
            'jenisHewan', 
            'rasHewan'
        ])->orderBy('idpet', 'desc')->get();
        
        return view('resepsionis.data_pet.index', compact('data'));
    }

    public function create()
    {
        $pemilik = Pemilik::with('user')->orderBy('idpemilik', 'desc')->get(); 
        $jenis   = JenisHewan::all(); 
        $ras     = RasHewan::all();   

        return view('resepsionis.data_pet.create', compact('pemilik', 'jenis', 'ras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'idpemilik'       => 'required|exists:pemilik,idpemilik',
            'idjenis_hewan'   => 'required|exists:jenis_hewan,idjenis_hewan',
            'jenis_kelamin'   => 'required',
            'warna_tanda'     => 'nullable|string', // Validasi simple
        ]);

        try {
            $jkSingkat = substr($request->jenis_kelamin, 0, 1); 
            
            DataPet::create([ 
                'idpemilik'     => $request->idpemilik,
                'nama'          => $request->nama,
                'idjenis_hewan' => $request->idjenis_hewan, 
                'idras_hewan'   => $request->idras_hewan,
                'jenis_kelamin' => $jkSingkat, 
                'tanggal_lahir' => $request->tanggal_lahir,
                
                // LANGSUNG SIMPAN, TIDAK PERLU DIGABUNG-GABUNG LAGI
                'warna_tanda'   => $request->warna_tanda, 
            ]);

            return redirect()->route('resepsionis.data_pet.index')
                             ->with('success', 'Data hewan berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mendaftar hewan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pet = DataPet::findOrFail($id);
        $pemilik = Pemilik::with('user')->get();
        $jenis   = JenisHewan::all();
        $ras     = RasHewan::all();
        return view('resepsionis.data_pet.edit', compact('pet', 'pemilik', 'jenis', 'ras'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'            => 'required|string|max:255',
            'idpemilik'       => 'required|exists:pemilik,idpemilik',
            'idjenis_hewan'   => 'required|exists:jenis_hewan,idjenis_hewan',
            'warna_tanda'     => 'nullable|string',
        ]);
        
        try {
            $pet = DataPet::findOrFail($id);
            $jkSingkat = substr($request->jenis_kelamin, 0, 1);

            $pet->update([
                'idpemilik'     => $request->idpemilik,
                'nama'          => $request->nama,
                'idjenis_hewan' => $request->idjenis_hewan, 
                'idras_hewan'   => $request->idras_hewan,
                'jenis_kelamin' => $jkSingkat, 
                'tanggal_lahir' => $request->tanggal_lahir,
                
                // LANGSUNG UPDATE SESUAI INPUT DI FORM
                'warna_tanda'   => $request->warna_tanda, 
            ]);

            return redirect()->route('resepsionis.data_pet.index')->with('success', 'Data hewan diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update data: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // 1. Ambil Data Hewan
            $pet = DataPet::findOrFail($id);

            // 2. Cari Semua Temu Dokter (Appointment) terkait hewan ini
            $daftarTemu = TemuDokter::where('idpet', $pet->idpet)->get();

            foreach ($daftarTemu as $temu) {
                // 3. Cari Rekam Medis dari pertemuan ini
                $daftarRM = RekamMedis::where('idreservasi_dokter', $temu->idreservasi_dokter)->get();

                foreach ($daftarRM as $rm) {
                    // A. Hapus Detail Tindakan (Pivot Table) manual via DB Query
                    DB::table('detail_rekam_medis')
                      ->where('idrekam_medis', $rm->idrekam_medis)
                      ->delete();
                    
                    // B. Hapus Rekam Medisnya
                    $rm->delete();
                }

                // 4. Hapus Temu Dokter
                $temu->delete();
            }

            // 5. Akhirnya Hapus Hewan
            $pet->delete();

            DB::commit();

            return redirect()->route('resepsionis.data_pet.index')
                             ->with('success', 'Data hewan beserta seluruh riwayat medisnya berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}