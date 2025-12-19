<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ManagementRole; // Untuk dropdown role
use Illuminate\Support\Facades\Hash;
use Exception;

class UserController extends Controller
{
    public function index()
    {
        // Ambil user beserta rolenya
        $users = User::with('roles')->get();
        return view('admin.data_user.index', compact('users'));
    }

    public function create()
    {
        // Ambil data role untuk dropdown
        $roles = ManagementRole::all();
        return view('admin.data_user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:user,email',
            'password' => 'required|min:6',
            'idrole'   => 'required|exists:role,idrole', // Wajib pilih role
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'idrole.required' => 'Role wajib dipilih.',
        ]);

        try {
            // 1. Buat User Baru
            $user = User::create([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => Hash::make($request->password), // Hash password manual biar aman
            ]);

            // 2. Hubungkan dengan Role (Attach ke tabel pivot role_user)
            // status = 1 (Aktif)
            $user->roles()->attach($request->idrole, ['status' => 1]);

            return redirect()->route('admin.data_user.index')
                             ->with('success', 'User berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user  = User::with('roles')->findOrFail($id);
        $roles = ManagementRole::all();
        return view('admin.data_user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:user,email,' . $id . ',iduser',
            'idrole' => 'required',
        ]);

        try {
            $user = User::findOrFail($id);
            
            // Update Data Dasar
            $user->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);

            // Update Role (Sync = Hapus role lama, ganti yang baru)
            $user->roles()->syncWithPivotValues([$request->idrole], ['status' => 1]);

            return redirect()->route('admin.data_user.index')
                             ->with('success', 'Data User berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Hapus relasi role dulu (opsional, biasanya cascade database menangani ini)
            $user->roles()->detach();
            
            $user->delete();

            return redirect()->route('admin.data_user.index')
                             ->with('success', 'User berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error jika user sudah dipakai di tabel Pemilik/Dokter
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'User tidak bisa dihapus karena datanya terhubung dengan Data Pemilik/Dokter.');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    // --- FITUR RESET PASSWORD ---
    public function resetPassword($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update([
                'password' => Hash::make('12345678') // Default password
            ]);

            return redirect()->back()->with('success', 'Password berhasil direset menjadi: 12345678');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal reset password.');
        }
    }
}