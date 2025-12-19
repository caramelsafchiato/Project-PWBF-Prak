<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataKategori; 
use Exception;

class DataKategoriController extends Controller
{
    /**
     * Menampilkan daftar data kategori
     */
    public function index()
    {
        $kategori = DataKategori::all();
        return view('admin.data_kategori.index', compact('kategori'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        return view('admin.data_kategori.create');
    }

    /**
     * Menyimpan data baru ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $this->validateDataKategori($request);

        try {
            // 2. Simpan menggunakan Helper
            $this->createDataKategori($request->all());

            // 3. Redirect ke halaman Index dengan pesan Sukses
            return redirect()->route('admin.data_kategori.index')
                             ->with('success', 'Data Kategori berhasil ditambahkan!');

        } catch (Exception $e) {
            // Jika error, kembali ke form input
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form edit
     */
    public function edit($id)
    {
        // Menggunakan primary key 'idkategori' (sesuai database kamu)
        $kategori = DataKategori::findOrFail($id);
        return view('admin.data_kategori.edit', compact('kategori'));
    }

    /**
     * Update data ke database
     */
    public function update(Request $request, $id)
    {
        $this->validateDataKategori($request, $id);

        try {
            $kategori = DataKategori::findOrFail($id);
            
            $kategori->update([
                'nama_kategori' => $this->formatNamaKategori($request->nama_kategori)
            ]);

            return redirect()->route('admin.data_kategori.index')
                             ->with('success', 'Data Kategori berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        try {
            $kategori = DataKategori::findOrFail($id);
            $kategori->delete();

            return redirect()->route('admin.data_kategori.index')
                             ->with('success', 'Data Kategori berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error 23000: Constraint violation (Data dipakai di tabel lain)
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'Data tidak bisa dihapus karena sedang digunakan di data lain (Tindakan Terapi).');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // --------------------------------------------------------
    // PRIVATE HELPERS
    // --------------------------------------------------------

    protected function validateDataKategori(Request $request, $id = null)
    {
        // Unik validasi disesuaikan dengan primary key 'idkategori'
        $uniqueRule = $id ? 
            'unique:kategori,nama_kategori,' . $id . ',idkategori' : 
            'unique:kategori,nama_kategori';

        return $request->validate([
            'nama_kategori' => [
                'required', 
                'string', 
                'max:100', 
                'min:3', 
                $uniqueRule
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori ini sudah ada di database.',
        ]);
    }

    protected function createDataKategori(array $data)
    {
        // Langsung return object create agar ditangkap try-catch
        return DataKategori::create([
            'nama_kategori' => $this->formatNamaKategori($data['nama_kategori']),
        ]);
    }

    protected function formatNamaKategori($nama)
    {
        return trim(ucwords(strtolower($nama)));
    }
}