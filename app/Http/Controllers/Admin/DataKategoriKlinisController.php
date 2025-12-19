<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataKategoriKlinis; // Import Model
use Exception;

class DataKategoriKlinisController extends Controller
{
    public function index()
    {
        $kategoriKlinis = DataKategoriKlinis::all();
        return view('admin.data_kategori_klinis.index', compact('kategoriKlinis'));
    }

    public function create()
    {
        return view('admin.data_kategori_klinis.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $this->validateKategoriKlinis($request);

        try {
            // 2. Simpan Data
            $this->createKategoriKlinis($request->all());

            return redirect()->route('admin.kategori_klinis.index')
                             ->with('success', 'Data Kategori Klinis berhasil ditambahkan!');

        } catch (Exception $e) {
            // Jika error, tampilkan di layar biar ketahuan
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        // Menggunakan primary key idkategori_klinis
        $kategoriKlinis = DataKategoriKlinis::findOrFail($id);
        return view('admin.data_kategori_klinis.edit', compact('kategoriKlinis'));
    }

    public function update(Request $request, $id)
    {
        $this->validateKategoriKlinis($request, $id);

        try {
            $kategoriKlinis = DataKategoriKlinis::findOrFail($id);
            
            $kategoriKlinis->update([
                'nama_kategori_klinis' => $this->formatNama($request->nama_kategori_klinis)
            ]);

            return redirect()->route('admin.kategori_klinis.index')
                             ->with('success', 'Data berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $kategoriKlinis = DataKategoriKlinis::findOrFail($id);
            $kategoriKlinis->delete();

            return redirect()->route('admin.kategori_klinis.index')
                             ->with('success', 'Data berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error code 23000 = Data sedang dipakai tabel lain
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'Data tidak bisa dihapus karena sedang digunakan di Tabel Kode Tindakan.');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    // --- HELPER & VALIDATION ---

    protected function validateKategoriKlinis(Request $request, $id = null)
    {
        // PENTING: Sebutkan primary key 'idkategori_klinis' di parameter ke-4 unique rule
        $uniqueRule = $id ? 
            'unique:kategori_klinis,nama_kategori_klinis,' . $id . ',idkategori_klinis' : 
            'unique:kategori_klinis,nama_kategori_klinis';

        return $request->validate([
            'nama_kategori_klinis' => [
                'required', 'string', 'max:50', 'min:3', $uniqueRule
            ],
        ], [
            'nama_kategori_klinis.required' => 'Nama kategori wajib diisi.',
            'nama_kategori_klinis.unique'   => 'Nama kategori ini sudah ada.',
        ]);
    }

    protected function createKategoriKlinis(array $data)
    {
        return DataKategoriKlinis::create([
            'nama_kategori_klinis' => $this->formatNama($data['nama_kategori_klinis']),
        ]);
    }

    protected function formatNama($nama)
    {
        return trim(ucwords(strtolower($nama)));
    }
}