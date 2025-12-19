<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DetailRekamMedis;
use App\Models\RekamMedis;
use App\Models\DataKodeTindakanTerapi;
use App\Models\TemuDokter;
use Illuminate\Support\Facades\DB;
use Exception;

class DataTindakanController extends Controller
{
    public function index()
    {
        $data = DetailRekamMedis::with(['rekamMedis.pet', 'tindakan', 'rekamMedis.reservasi'])
                                ->orderBy('iddetail_rekam_medis', 'desc')
                                ->get();
                                
        return view('admin.data_tindakan.index', compact('data'));
    }

    public function create()
    {
        // 1. Ambil Rekam Medis yang status reservasinya 'Proses'
        // Artinya: Hanya pasien yang SEDANG DIPERIKSA yang bisa ditambah tindakannya.
        $rekamMedis = RekamMedis::with(['pet', 'reservasi'])
            ->whereHas('reservasi', function($query) {
                $query->where('status', 'Proses');
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        $listTindakan = DataKodeTindakanTerapi::all();

        return view('admin.data_tindakan.create', compact('rekamMedis', 'listTindakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idrekam_medis'          => 'required|exists:rekam_medis,idrekam_medis',
            'idkode_tindakan_terapi' => 'required|exists:kode_tindakan_terapi,idkode_tindakan_terapi',
            'detail'                 => 'nullable|string|max:1000',
            'action_type'            => 'required|in:save_add,save_finish', // Validasi tombol mana yang diklik
        ]);

        try {
            // 1. Simpan Data Tindakan
            DB::table('detail_rekam_medis')->insert([
                'idrekam_medis'          => $request->idrekam_medis,
                'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                'detail'                 => $request->detail,
            ]);

            // 2. Cek tombol mana yang ditekan
            if ($request->action_type == 'save_finish') {
                // Jika "Simpan & Selesai", ubah status reservasi jadi "Selesai"
                
                // Cari ID Reservasi berdasarkan ID Rekam Medis
                $rm = RekamMedis::find($request->idrekam_medis);
                
                if ($rm) {
                    DB::table('temu_dokter')
                        ->where('idreservasi_dokter', $rm->idreservasi_dokter)
                        ->update(['status' => 'Selesai']);
                }

                return redirect()->route('admin.data_tindakan.index')
                                 ->with('success', 'Tindakan disimpan & Status pasien SELESAI.');
            
            } else {
                // Jika "Simpan & Tambah Lagi", status TETAP "Proses"
                // Redirect kembali ke halaman create agar bisa input lagi
                return redirect()->back()
                                 ->with('success', 'Tindakan berhasil disimpan. Silakan input tindakan berikutnya.')
                                 ->withInput(['idrekam_medis' => $request->idrekam_medis]); // Auto-select pasien yang sama
            }

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $detail = DetailRekamMedis::findOrFail($id);
        
        // Untuk edit, kita tampilkan semua rekam medis agar datanya tidak hilang saat status sudah selesai
        $rekamMedis = RekamMedis::with('pet')->get();
        $listTindakan = DataKodeTindakanTerapi::all();

        return view('admin.data_tindakan.edit', compact('detail', 'rekamMedis', 'listTindakan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'idrekam_medis'          => 'required',
            'idkode_tindakan_terapi' => 'required',
            'detail'                 => 'nullable|string|max:1000',
        ]);

        try {
            DB::table('detail_rekam_medis')
                ->where('iddetail_rekam_medis', $id)
                ->update([
                    'idrekam_medis'          => $request->idrekam_medis,
                    'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
                    'detail'                 => $request->detail,
                ]);

            return redirect()->route('admin.data_tindakan.index')
                             ->with('success', 'Tindakan berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('detail_rekam_medis')->where('iddetail_rekam_medis', $id)->delete();
            return redirect()->route('admin.data_tindakan.index')
                             ->with('success', 'Data berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}