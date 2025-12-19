<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\DataPet;
use App\Models\RoleUser;

class TemuDokterController extends Controller
{
    /**
     * Menampilkan daftar reservasi temu dokter
     */
    public function index()
    {
        $data = TemuDokter::with(['pet.pemilik.user', 'dokter.user'])
                          ->orderBy('waktu_daftar', 'desc')
                          ->get();

        return view('admin.temu_dokter.index', compact('data'));
    }

    /**
     * Menampilkan Form Tambah (Create)
     */
    public function create()
    {
        // 1. DATA PETS: Urutkan berdasarkan 'idpet' (atau id) Descending
        // Supaya hewan yang baru didaftarkan muncul paling atas
        $pets = DataPet::with('pemilik.user')
                    ->orderBy('idpet', 'desc') // Pastikan nama kolom primary key-nya benar (misal: 'idpet' atau 'id')
                    ->get();

        // 2. DATA DOKTER: 
        // Kalau dokter, biasanya lebih enak diurutkan Abjad (Nama) biar gampang carinya.
        // Tapi kalau mau "Dokter Baru" di atas, pakai orderBy('id...', 'desc') juga.
        // Di sini saya contohkan urutkan Abjad Nama User-nya ya (opsional, lebih rapi):
        $dokters = RoleUser::where('idrole', 2)
                    ->with(['user' => function($query) {
                        $query->orderBy('nama', 'asc'); // Urutkan nama dokter A-Z
                    }, 'dokter_detail'])
                    ->get();
        
        // ATAU: Jika ingin Dokter juga urut "Paling Baru Ditambahkan":
        /* $dokters = RoleUser::where('idrole', 2)
                    ->with(['user', 'dokter_detail'])
                    ->orderBy('id', 'desc') // Sesuaikan nama primary key tabel role_user
                    ->get(); 
        */

        return view('admin.temu_dokter.create', compact('pets', 'dokters'));
    }

    /**
     * Proses Simpan Data (Store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'idpet'        => 'required|exists:pet,idpet',
            'idrole_user'  => 'required|exists:role_user,idrole_user',
        ], [
            'idpet.required' => 'Wajib memilih pasien.',
            'idrole_user.required' => 'Wajib memilih dokter.',
        ]);

        try {
            // Generate Nomor Urut (Reset per hari)
            $today = date('Y-m-d');
            $lastNo = TemuDokter::whereDate('waktu_daftar', $today)->max('no_urut');
            $newNo = $lastNo ? $lastNo + 1 : 1;

            // Simpan Data
            TemuDokter::create([
                'no_urut'      => $newNo,
                'waktu_daftar' => now(), // Otomatis waktu saat ini
                'status'       => 'Belum',
                'keluhan'      => null,
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
            ]);

            return redirect()->route('admin.temu_dokter.index')
                             ->with('success', 'Reservasi berhasil dibuat! No Urut: ' . $newNo);

        } catch (\Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // METHOD SHOW SUDAH DIHAPUS KARENA GAJADI DIPAKAI

    /**
     * Menampilkan Form Edit
     */
    public function edit($id)
    {
        $temuDokter = TemuDokter::findOrFail($id);
        $pets = DataPet::with('pemilik.user')->get();
        $dokters = RoleUser::where('idrole', 2)->with('user')->get();

        return view('admin.temu_dokter.edit', compact('temuDokter', 'pets', 'dokters'));
    }

    /**
     * Proses Update Data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'idpet'        => 'required',
            'idrole_user'  => 'required',
            'waktu_daftar' => 'required|date',
            'status'       => 'required|in:Belum,Proses,Selesai,Batal',
        ]);

        try {
            $reservasi = TemuDokter::findOrFail($id);
            
            $reservasi->update([
                'idpet'        => $request->idpet,
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $request->waktu_daftar,
                'status'       => $request->status,
            ]);

            return redirect()->route('admin.temu_dokter.index')->with('success', 'Data berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Data
     */
    public function destroy($id)
    {
        try {
            TemuDokter::findOrFail($id)->delete();
            return redirect()->route('admin.temu_dokter.index')->with('success', 'Data berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan Detail Reservasi
     */
    public function show($id)
    {
        // Load relasi lengkap agar tidak error di view
        $temuDokter = TemuDokter::with([
            'pet.pemilik.user', 
            'pet.rasHewan', 
            'pet.jenisHewan',
            'dokter.user', 
            'dokter.dokter_detail' // Pastikan Model RoleUser sudah ada relasi dokter_detail
        ])->findOrFail($id);

        return view('admin.temu_dokter.show', compact('temuDokter'));
    }
}