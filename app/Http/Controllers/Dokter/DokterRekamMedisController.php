<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\TemuDokter;
use App\Models\RoleUser;
use App\Models\DetailRekamMedis;
use App\Models\DataKodeTindakanTerapi; // Pastikan nama model ini sesuai file kamu
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokterRekamMedisController extends Controller
{
    /**
     * Menampilkan daftar pasien (reservasi) hari ini/semua.
     */
    public function index()
    {
        $user = Auth::user();
        $dokterRole = RoleUser::where('iduser', $user->iduser)->where('idrole', 2)->first();
        $idRoleUserDokter = $dokterRole ? $dokterRole->idrole_user : 0;

        $data = TemuDokter::with(['pet.pemilik.user', 'pet.jenisHewan', 'pet.rasHewan'])
            ->where('idrole_user', $idRoleUserDokter)
            ->orderBy('waktu_daftar', 'desc')
            ->get();

        return view('dokter.rekam_medis.index', compact('data'));
    }

    /**
     * Form Input Tindakan (Create)
     */
    public function create(Request $request)
    {
        // 1. Ambil ID Reservasi dari URL (?idreservasi=...)
        $idReservasi = $request->query('idreservasi');
    
    // ... (kode pengecekan idreservasi) ...

        $reservasi = TemuDokter::with([
                        'pet.pemilik.user', 
                        'pet.jenisHewan', 
                        'pet.rasHewan'
                    ])->findOrFail($idReservasi);
            
        // 3. Ambil Rekam Medis Lama (Jika ada)
        // Ini digunakan untuk menampilkan diagnosa yang sudah diinput sebelumnya (Read Only)
        $rekamMedis = RekamMedis::where('idreservasi_dokter', $idReservasi)->first();

        // 4. Ambil Daftar Pilihan Tindakan/Obat untuk Dropdown
        $listTindakan = DataKodeTindakanTerapi::all();

        // 5. Tampilkan View
        return view('dokter.rekam_medis.create', compact('reservasi', 'rekamMedis', 'listTindakan'));
    }

    /**
     * Simpan Tindakan Baru (Store)
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'idreservasi_dokter'     => 'required',
            'idpet'                  => 'required',
            'idkode_tindakan_terapi' => 'required', // Wajib Pilih Tindakan
            'status_akhir'           => 'required',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $dokterRole = RoleUser::where('iduser', $user->iduser)->where('idrole', 2)->first();

            // 1. Cek atau Buat Header Rekam Medis
            // (Isinya default '-' karena dokter tidak input Anamnesa/Diagnosa di tahap ini)
            $rm = RekamMedis::firstOrCreate(
                ['idreservasi_dokter' => $request->idreservasi_dokter],
                [
                    'idpet'            => $request->idpet,
                    'dokter_pemeriksa' => $dokterRole->idrole_user,
                    'created_at'       => now(),
                    'anamnesa'         => $request->anamnesa ?? '-', 
                    'temuan_klinis'    => $request->temuan_klinis ?? '-',
                    'diagnosa'         => $request->diagnosa ?? '-',
                ]
            );

            // 2. Simpan Detail Tindakan
            // Kolom 'detail' diisi strip (-) karena input textareanya sudah dihapus
            // Karena timestamps=false, created_at tidak perlu dipikirkan
            DetailRekamMedis::create([
                'idrekam_medis'          => $rm->idrekam_medis,
                'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                'detail'                 => $request->detail_tindakan ?? '-' 
            ]);

            // 3. Update Status Reservasi (Proses / Selesai)
            TemuDokter::where('idreservasi_dokter', $request->idreservasi_dokter)
                      ->update(['status' => $request->status_akhir]);

            DB::commit();

            if ($request->status_akhir == 'Proses') {
                return back()->with('success', 'Tindakan tersimpan. Silakan tambah lagi jika ada.');
            } else {
                return redirect()->route('dokter.rekam_medis.index')
                                 ->with('success', 'Pemeriksaan selesai!');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * Form Edit Tindakan
     */
    public function edit($id)
    {
        // Ambil Data Header
        $rekamMedis = RekamMedis::with(['pet.pemilik.user'])->findOrFail($id);
        
        // --- [PERBAIKAN UTAMA DI SINI] ---
        // Kita gunakan orderBy iddetail_rekam_medis (Primary Key)
        // BUKAN latest() atau orderBy created_at
        $detailTindakan = DetailRekamMedis::where('idrekam_medis', $id)
                            ->orderBy('iddetail_rekam_medis', 'desc') 
                            ->first();

        // Ambil List Dropdown
        $listTindakan = DataKodeTindakanTerapi::all();

        return view('dokter.rekam_medis.edit', compact('rekamMedis', 'detailTindakan', 'listTindakan'));
    }

    /**
     * Update Tindakan (Hanya Dropdown & Detail)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'idkode_tindakan_terapi' => 'required',
            'detail_tindakan'        => 'nullable|string',
        ]);

        try {
            // --- [PERBAIKAN UTAMA DI SINI JUGA] ---
            // Cari data detail tindakan terakhir berdasarkan ID
            $detail = DetailRekamMedis::where('idrekam_medis', $id)
                        ->orderBy('iddetail_rekam_medis', 'desc')
                        ->first();

            if ($detail) {
                // Update Kode Tindakan DAN Detailnya
                $detail->update([
                    'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                    'detail'                 => $request->detail_tindakan ?? '-'
                ]);
            } else {
                // Buat baru jika belum ada
                DetailRekamMedis::create([
                    'idrekam_medis'          => $id,
                    'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                    'detail'                 => $request->detail_tindakan ?? '-'
                ]);
            }

            return redirect()->route('dokter.rekam_medis.index')->with('success', 'Data tindakan berhasil diperbarui!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($idreservasi)
    {
        try {
            DB::beginTransaction();
            
            // 1. Cari data Reservasi
            $reservasi = TemuDokter::findOrFail($idreservasi);

            // 2. Cek apakah ada Rekam Medis terkait
            $rm = RekamMedis::where('idreservasi_dokter', $idreservasi)->first();

            if ($rm) {
                // Hapus detail tindakan (pivot)
                $rm->tindakan()->detach();
                // Hapus rekam medis
                $rm->delete();
            }

            // 3. Hapus Reservasi (Opsional: atau ubah status jadi 'Batal' saja)
            // Jika kebijakan klinik adalah menghapus data:
            $reservasi->delete();
            
            // Jika kebijakan klinik adalah mengubah status jadi Batal:
            // $reservasi->update(['status' => 'Batal']);

            DB::commit();
            return back()->with('success', 'Data antrian/rekam medis berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}