<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemilik; // Model Pemilik
use App\Models\User;    // Model User (untuk dropdown)
use Exception;

class DataPemilikController extends Controller
{
    public function index()
    {
        // Ambil data pemilik beserta data user-nya (relasi)
        $data = Pemilik::with('user')->get();
        return view('admin.data_pemilik.index', compact('data'));
    }

    public function create()
    {
        $users = User::whereHas('roles', function($query) {
            $query->where('nama_role', 'Pemilik'); 
        })
        ->doesntHave('pemilik') // <--- INI KUNCINYA
        ->get();

        return view('admin.data_pemilik.create', compact('users'));
    }
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'iduser' => 'required|exists:user,iduser|unique:pemilik,iduser', // Satu user cuma boleh punya 1 data pemilik
            'alamat' => 'required|string|max:100',
            'no_wa'  => 'required|string|max:45',
        ], [
            'iduser.required' => 'User wajib dipilih.',
            'iduser.unique'   => 'User ini sudah terdaftar sebagai pemilik.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_wa.required'  => 'Nomor WA wajib diisi.',
        ]);

        try {
            Pemilik::create([
                'iduser' => $request->iduser,
                'alamat' => $request->alamat,
                'no_wa'  => $request->no_wa,
            ]);

            return redirect()->route('admin.data_pemilik.index')
                             ->with('success', 'Data Pemilik berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pemilik = Pemilik::findOrFail($id);
        $users = User::all();
        return view('admin.data_pemilik.edit', compact('pemilik', 'users'));
    }

    public function update(Request $request, $id)
    {
        // Validasi (iduser unique kecuali untuk diri sendiri)
        $request->validate([
            'iduser' => 'required|exists:user,iduser|unique:pemilik,iduser,' . $id . ',idpemilik',
            'alamat' => 'required|string|max:100',
            'no_wa'  => 'required|string|max:45',
        ]);

        try {
            $pemilik = Pemilik::findOrFail($id);
            $pemilik->update([
                'iduser' => $request->iduser,
                'alamat' => $request->alamat,
                'no_wa'  => $request->no_wa,
            ]);

            return redirect()->route('admin.data_pemilik.index')
                             ->with('success', 'Data Pemilik berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $pemilik = Pemilik::findOrFail($id);
            $pemilik->delete();

            return redirect()->route('admin.data_pemilik.index')
                             ->with('success', 'Data berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error jika data pemilik masih dipakai di tabel Hewan (Pet)
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'Data tidak bisa dihapus karena pemilik ini memiliki Hewan Peliharaan.');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}