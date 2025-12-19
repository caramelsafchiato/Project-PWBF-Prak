<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\TemuDokter;
use Illuminate\Support\Facades\DB;
use Exception;

class RekamMedisController extends Controller
{
    /**
     * Menampilkan Riwayat Rekam Medis (Semua Data)
     */
    public function index()
    {
        // Mengambil SEMUA data rekam medis, diurutkan dari yang terbaru
        $data = RekamMedis::with(['pet.pemilik.user', 'dokter.user'])
                          ->latest('created_at')
                          ->get();

        return view('admin.rekam_medis.index', compact('data'));
    }

    /**
     * Form Tambah Rekam Medis
     * Hanya menampilkan pasien yang statusnya 'Belum' (Menunggu)
     */
    public function create()
    {
        // Ambil data reservasi dengan syarat:
        // 1. Statusnya harus 'Belum' (Menunggu)
        // 2. Belum punya rekam medis
        $reservasi = TemuDokter::with(['pet', 'dokter.user'])
                               ->where('status', 'Belum') 
                               ->whereDoesntHave('rekam_medis') 
                               ->orderBy('waktu_daftar', 'asc')
                               ->get();

        return view('admin.rekam_medis.create', compact('reservasi'));
    }

    /**
     * Simpan Rekam Medis Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'idreservasi_dokter' => 'required|exists:temu_dokter,idreservasi_dokter',
            'anamnesa'           => 'required|string',
            'temuan_klinis'      => 'required|string',
            'diagnosa'           => 'required|string',
        ]);

        try {
            $reservasi = TemuDokter::findOrFail($request->idreservasi_dokter);

            // 1. Insert Data Rekam Medis
            DB::table('rekam_medis')->insert([
                'idreservasi_dokter' => $reservasi->idreservasi_dokter,
                'idpet'              => $reservasi->idpet,
                'dokter_pemeriksa'   => $reservasi->idrole_user,
                'anamnesa'           => $request->anamnesa,
                'temuan_klinis'      => $request->temuan_klinis,
                'diagnosa'           => $request->diagnosa,
                'created_at'         => now(),
            ]);

            // 2. Update status reservasi menjadi 'Proses' (Sedang Diperiksa)
            // Sesuai permintaanmu: "otomatis statusnya berubah jadi proses"
            DB::table('temu_dokter')
                ->where('idreservasi_dokter', $reservasi->idreservasi_dokter)
                ->update(['status' => 'Proses']); 

            return redirect()->route('admin.rekam_medis.index')
                             ->with('success', 'Rekam Medis berhasil disimpan! Status pasien berubah menjadi PROSES.');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $rekamMedis = RekamMedis::with('reservasi.pet')->findOrFail($id);
        return view('admin.rekam_medis.edit', compact('rekamMedis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'anamnesa'      => 'required|string',
            'temuan_klinis' => 'required|string',
            'diagnosa'      => 'required|string',
        ]);

        try {
            DB::table('rekam_medis')
                ->where('idrekam_medis', $id)
                ->update([
                    'anamnesa'      => $request->anamnesa,
                    'temuan_klinis' => $request->temuan_klinis,
                    'diagnosa'      => $request->diagnosa,
                ]);

            return redirect()->route('admin.rekam_medis.index')
                             ->with('success', 'Rekam Medis berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            // Opsional: Jika rekam medis dihapus, apakah status dikembalikan ke 'Belum'?
            // Untuk saat ini kita hapus saja datanya.
            DB::table('rekam_medis')->where('idrekam_medis', $id)->delete();
            
            return redirect()->route('admin.rekam_medis.index')
                             ->with('success', 'Rekam Medis berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $rekamMedis = RekamMedis::with(['pet.pemilik.user', 'dokter.user', 'reservasi'])->findOrFail($id);
        // Kita bisa gunakan view 'edit' tapi di-disable inputnya, atau buat view baru 'show.blade.php'
        // Untuk sementara saya arahkan ke 'show' (harus dibuat view-nya)
        return view('admin.rekam_medis.show', compact('rekamMedis'));
    }
}