<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ManagementRole;
use Illuminate\Support\Facades\DB;
use Exception;

class ManagementRoleController extends Controller
{
    /**
     * GET /management_role
     * Menampilkan Data User beserta Role-nya
     */
    public function index()
    {
        // Ambil User dengan semua history role-nya
        $users = User::with('allRoles')->get();
        return view('admin.management_role.index', compact('users'));
    }

    /**
     * GET /management_role/{id}/edit
     * Digunakan sebagai halaman "Tambah Role" / "Ganti Role"
     * $id di sini adalah ID USER
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = ManagementRole::all(); // Data untuk dropdown

        // Kita gunakan view yang sama, tapi kirim data user
        return view('admin.management_role.tambah_role', compact('user', 'roles'));
    }

    /**
     * PUT/PATCH /management_role/{id}
     * Proses Simpan Role Baru
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'idrole' => 'required|exists:role,idrole',
        ]);

        try {
            DB::beginTransaction();

            // 1. Non-aktifkan semua role user ini
            DB::table('role_user')
                ->where('iduser', $id)
                ->update(['status' => 0]);

            // 2. Cek apakah kombinasi User + Role ini sudah ada?
            $cek = DB::table('role_user')
                ->where('iduser', $id)
                ->where('idrole', $request->idrole)
                ->first();

            if ($cek) {
                // Update jadi aktif (1)
                DB::table('role_user')
                    ->where('iduser', $id)
                    ->where('idrole', $request->idrole)
                    ->update(['status' => 1]);
            } else {
                // Insert baru aktif (1)
                DB::table('role_user')->insert([
                    'iduser' => $id,
                    'idrole' => $request->idrole,
                    'status' => 1
                ]);
            }

            DB::commit();

            return redirect()->route('admin.management_role.index')
                             ->with('success', 'Role berhasil diperbarui! Role lama otomatis non-aktif.');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}