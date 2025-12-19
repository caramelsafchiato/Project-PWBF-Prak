<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\DB;

class PerawatRekamMedisController extends Controller
{
    /**
     * Menampilkan Riwayat Inputan Perawat
     */
    public function index()
    {
        // Ambil data rekam medis, urutkan terbaru
        $data = RekamMedis::with(['pet.pemilik.user', 'pet.jenisHewan'])
            ->orderBy('created_at', 'desc') 
            ->get();

        return view('perawat.rekam_medis.index', compact('data'));
    }

    /**
     * Form Input Pemeriksaan Awal (TTV)
     */
    public function create()
    {
        // Ambil antrian pasien yang statusnya 'Belum' (Menunggu TTV)
        // Pastikan status di DB konsisten ('Belum' atau 'Menunggu')
        $daftarPasien = TemuDokter::with(['pet.pemilik.user'])
            ->whereIn('status', ['Belum', 'Menunggu']) 
            ->orderBy('waktu_daftar', 'asc')
            ->get();

        return view('perawat.rekam_medis.create', compact('daftarPasien'));
    }

    /**
     * Simpan Pemeriksaan Awal (Suhu & Berat)
     */
    public function store(Request $request)
    {
        $request->validate([
            'idreservasi_dokter' => 'required',
            'suhu_tubuh'         => 'required|numeric',
            'berat_badan'        => 'required|numeric',
            'anamnesa'           => 'required', // Keluhan awal wajib diisi/diteruskan
        ]);

        try {
            DB::beginTransaction();
            
            // Ambil data reservasi
            $reservasi = TemuDokter::findOrFail($request->idreservasi_dokter);

            // Simpan ke Rekam Medis (Buat record baru)
            RekamMedis::create([
                'idreservasi_dokter' => $request->idreservasi_dokter,
                'idpet'              => $reservasi->idpet,
                'dokter_pemeriksa'   => $reservasi->idrole_user, // ID Role User Dokter
                
                // DATA INPUTAN PERAWAT
                'suhu_tubuh'         => $request->suhu_tubuh,
                'berat_badan'        => $request->berat_badan,
                'anamnesa'           => $request->anamnesa,
                
                // Kolom lain biarkan null dulu (karena akan diisi dokter)
                'temuan_klinis'      => null,
                'diagnosa'           => null, 
                
                'created_at'         => now()
            ]);

            // Update status reservasi menjadi 'Proses' (Sudah diperiksa perawat, menunggu dokter)
            // Atau tetap 'Belum' jika dokter melihat status 'Belum' sebagai antrian.
            // Asumsi: Ubah jadi 'Proses' agar dokter tahu pasien sudah siap diperiksa.
            $reservasi->update(['status' => 'Proses']);
            
            DB::commit();

            return redirect()->route('perawat.rekam_medis.index')
                             ->with('success', 'Data TTV berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
    
    /**
     * Form Edit Data (Jika Perawat salah input)
     */
    public function edit($id)
    {
        $rekamMedis = RekamMedis::with(['pet.pemilik.user'])->findOrFail($id);
        return view('perawat.rekam_medis.edit', compact('rekamMedis'));
    }

    /**
     * Update Data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'suhu_tubuh'  => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'anamnesa'    => 'required',
        ]);

        try {
            $rm = RekamMedis::findOrFail($id);

            $rm->update([
                'suhu_tubuh'  => $request->suhu_tubuh,
                'berat_badan' => $request->berat_badan,
                'anamnesa'    => $request->anamnesa,
            ]);

            return redirect()->route('perawat.rekam_medis.index')
                             ->with('success', 'Data pemeriksaan berhasil diperbarui.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Data (Opsional)
     */
    /**
     * Hapus Data Pemeriksaan (TTV)
     */
    /**
     * Hapus Data (Force Delete / Hapus Bersih)
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // 1. Cari Data Rekam Medis
            $rm = RekamMedis::findOrFail($id);

            // 2. HAPUS DATA RELASI (Anak-anaknya dulu)
            // Hapus data di tabel pivot 'detail_rekam_medis' yang idrekam_medis-nya sama
            DB::table('detail_rekam_medis')->where('idrekam_medis', $rm->idrekam_medis)->delete();

            // 3. Update Status Reservasi/Antrian
            // Kembalikan status jadi 'Belum' atau 'Menunggu' supaya muncul lagi di antrian input
            $reservasi = TemuDokter::find($rm->idreservasi_dokter);
            if ($reservasi) {
                $reservasi->update(['status' => 'Belum']);
            }

            // 4. Baru Hapus Induknya (Rekam Medis)
            $rm->delete();

            DB::commit();

            return redirect()->route('perawat.rekam_medis.index')
                             ->with('success', 'Data pemeriksaan berhasil dihapus bersih.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
