<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemilik;
use App\Models\User;
use App\Models\RoleUser;
use App\Models\DataPet;
use App\Models\TemuDokter;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResepsionisPemilikController extends Controller
{
    public function index()
    {
        $data = Pemilik::with('user')->orderBy('idpemilik', 'desc')->get();
        return view('resepsionis.data_pemilik.index', compact('data'));
    }

    public function create()
    {
        return view('resepsionis.data_pemilik.create');
    }

    public function store(Request $request)
    {
        // ... (Validasi tetap sama, karena data ini dikirim dari form) ...
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:user,email', 
            'password' => 'required|string|min:8|confirmed', 
            'no_wa'    => 'required|string|max:20',
            'alamat'   => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            
            // TENTUKAN ID ROLE PEMILIK
            $role_id_dari_management_role = 5; 

            // 1. BUAT DATA USER BARU
            // KITA HANYA MASUKKAN DATA LOGIN (Nama, Email, Password)
            $user = User::create([
                'nama'          => $request->nama,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                // HAPUS: 'no_wa' dan 'alamat' karena tidak ada di tabel user
            ]);

            // 2. ASSIGN ROLE KE TABEL PERANTARA (role_user)
            RoleUser::create([
                'iduser' => $user->iduser, 
                'idrole' => $role_id_dari_management_role,
            ]);


            // 3. BUAT DATA PEMILIK (Tempat penyimpanan detail kontak)
            Pemilik::create([
                'iduser' => $user->iduser, // FK ke User
                'no_wa'  => $request->no_wa, // DISIMPAN DI SINI
                'alamat' => $request->alamat, // DISIMPAN DI SINI
            ]);

            DB::commit();

            return redirect()->route('resepsionis.data_pemilik.index')
                             ->with('success', 'Pemilik baru berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pemilik = Pemilik::with('user')->findOrFail($id);
        return view('resepsionis.data_pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi (Gunakan 'no_wa' sesuai name di form)
        $request->validate([
            'nama'   => 'required|string|max:255',
            'no_wa'  => 'required|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // 2. Ambil Data Pemilik
            $pemilik = Pemilik::findOrFail($id);

            // 3. Update Tabel USER (Nama)
            // Kita akses relasi user lalu update
            $pemilik->user()->update([
                'nama' => $request->nama
            ]);

            // 4. Update Tabel PEMILIK (Alamat & No WA)
            $pemilik->update([
                'no_wa'  => $request->no_wa,
                'alamat' => $request->alamat
            ]);

            DB::commit();

            return redirect()->route('resepsionis.data_pemilik.index')
                             ->with('success', 'Data pemilik berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // 1. Cari data pemilik
            $pemilik = Pemilik::findOrFail($id);
            $idUser = $pemilik->iduser;

            // 2. AMBIL SEMUA HEWAN MILIK PEMILIK INI
            $hewanMiliknya = DataPet::where('idpemilik', $id)->get();

            // 3. LOOPING UNTUK MENGHAPUS DATA SECARA BERURUTAN (DARI ANAK KE INDUK)
            foreach ($hewanMiliknya as $hewan) {
                
                // A. Cari semua Temu Dokter (Appointment) hewan ini
                $daftarTemu = TemuDokter::where('idpet', $hewan->idpet)->get();

                foreach ($daftarTemu as $temu) {
                    
                    // B. Cari Rekam Medis dari pertemuan ini
                    $daftarRM = RekamMedis::where('idreservasi_dokter', $temu->idreservasi_dokter)->get();

                    foreach ($daftarRM as $rm) {
                        
                        // CARA MANUAL (Ganti detach)
                        // Karena di Model tidak ada relasi 'tindakan' atau 'belongsToMany',
                        // kita hapus paksa data di tabel pivot menggunakan DB Query.
                        
                        DB::table('detail_rekam_medis')
                          ->where('idrekam_medis', $rm->idrekam_medis)
                          ->delete();
                        
                        // Setelah anak-anaknya (detail) dihapus, baru hapus induknya
                        $rm->delete();
                    }

                    // E. Hapus Data Temu Dokter (Setelah RM bersih)
                    $temu->delete();
                }

                // F. Hapus Data Hewan (Setelah Temu Dokter bersih)
                $hewan->delete();
            }

            // 4. Hapus data Pemilik (Setelah Hewan bersih)
            $pemilik->delete();

            // 5. Hapus data User (Akun Login)
            if ($idUser) {
                // Hapus juga role di tabel pivot role_user (Opsional, biasanya otomatis jika cascade, tapi aman ditulis)
                RoleUser::where('iduser', $idUser)->delete();
                User::where('iduser', $idUser)->delete();
            }

            DB::commit();

            return redirect()->route('resepsionis.data_pemilik.index')
                             ->with('success', 'Data pemilik berhasil dihapus).');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}