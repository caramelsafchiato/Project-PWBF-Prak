<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TemuDokter;
use App\Models\DataPet;
use App\Models\RoleUser;

class ResepsionisTemuDokterController extends Controller
{
    /**
     * Daftar Temu Dokter
     */
    public function index()
    {
        $data = TemuDokter::with(['pet.pemilik.user', 'pet.jenisHewan', 'roleUser.user'])
            ->orderBy('waktu_daftar', 'desc')
            ->get();

        // View path berubah jadi 'resepsionis.temu_dokter.index'
        return view('resepsionis.temu_dokter.index', compact('data'));
    }

    /**
     * Form Pendaftaran Baru
     */
    public function create()
    {
        // 1. Ambil Data Hewan (Urutkan dari ID Pet terbesar/terbaru)
        $daftarHewan = DataPet::with(['pemilik.user', 'jenisHewan'])
                              ->orderBy('idpet', 'desc') // <--- TAMBAHAN INI
                              ->get();

        // 2. Ambil Data Dokter (Urutkan dari ID Role User terbesar/terbaru)
        $daftarDokter = RoleUser::with('user')
                                ->where('idrole', 2)
                                ->orderBy('idrole_user', 'desc') // <--- TAMBAHAN INI
                                ->get();

        return view('resepsionis.temu_dokter.create', compact('daftarHewan', 'daftarDokter'));
    }

    /**
     * Simpan Data
     */
    // app/Http/Controllers/Resepsionis/ResepsionisTemuDokterController.php

    public function store(Request $request)
    {
        $request->validate([
            'idpet'         => 'required|exists:pet,idpet',
            'idrole_user'   => 'required|exists:role_user,idrole_user',
            'keluhan'       => 'required|string|max:500',
        ]);

        try {
            // 1. Ambil tanggal hari ini dalam format database
            $today = now()->toDateString();
            
            // 2. Hitung nomor urut berikutnya untuk hari ini
            // Mencari nomor urut terbesar untuk hari ini
            $lastNoUrut = TemuDokter::whereDate('waktu_daftar', $today)
                                    ->max('no_urut');

            // Jika belum ada antrian hari ini, dimulai dari 1. Jika ada, tambahkan 1.
            $nextNoUrut = ($lastNoUrut === null) ? 1 : $lastNoUrut + 1;


            TemuDokter::create([
                'idpet'         => $request->idpet,
                'idrole_user'   => $request->idrole_user,
                'keluhan'       => $request->keluhan,
                'status'        => 'Menunggu',
                'waktu_daftar'  => now(),
                'no_urut'       => $nextNoUrut, // <--- NILAI BARU DITAMBAHKAN
            ]);

            return redirect()->route('resepsionis.temu_dokter.index')
                             ->with('success', 'Pendaftaran Temu Dokter berhasil disimpan dengan No. Urut: ' . $nextNoUrut);

        } catch (\Exception $e) {
            // Log::error($e->getMessage()); // Jika Anda menggunakan Log
            return back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

        /**
         * Form Edit
         */
        public function edit($id)
        {
            // Tambahkan 'pet.jenisHewan' di dalam with()
            $temuDokter = TemuDokter::with(['pet.jenisHewan', 'pet.pemilik.user', 'dokter.user'])
                            ->findOrFail($id);

            // Ambil daftar dokter untuk dropdown
            $daftarDokter = RoleUser::where('idrole', 2)->with('user')->get();

            return view('resepsionis.temu_dokter.edit', compact('temuDokter', 'daftarDokter'));
        }

    /**
     * Update Data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'idrole_user'  => 'required',
            'waktu_daftar' => 'required',
            'keluhan'      => 'required',
            'status'       => 'required'
        ]);

        try {
            TemuDokter::findOrFail($id)->update([
                'idrole_user'  => $request->idrole_user,
                'waktu_daftar' => $request->waktu_daftar,
                'keluhan'      => $request->keluhan,
                'status'       => $request->status
            ]);

            return redirect()->route('resepsionis.temu_dokter.index')
                             ->with('success', 'Data Temu Dokter diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Data
     */
    public function destroy($id)
    {
        try {
            TemuDokter::findOrFail($id)->delete();
            return redirect()->route('resepsionis.temu_dokter.index')
                             ->with('success', 'Data Temu Dokter dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}