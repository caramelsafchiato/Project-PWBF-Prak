<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataKodeTindakanTerapi;
use App\Models\DataKategori;       
use App\Models\DataKategoriKlinis; 
use Exception;

class DataKodeTindakanTerapiController extends Controller
{
    public function index()
    {
        // Eager loading (with) biar query lebih cepat
        $data = DataKodeTindakanTerapi::with(['DataKategori', 'DataKategoriKlinis'])->get();
        return view('admin.data_kode_tindakan_terapi.index', compact('data'));
    }

    public function create()
    {
        // Ambil data untuk opsi Dropdown
        $kategori = DataKategori::all();
        $kategoriKlinis = DataKategoriKlinis::all();

        return view('admin.data_kode_tindakan_terapi.create', compact('kategori', 'kategoriKlinis'));
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'kode' => 'required|string|max:10|unique:kode_tindakan_terapi,kode',
            'deskripsi_tindakan_terapi' => 'required|string|max:255',
            'idkategori' => 'required|exists:kategori,idkategori',
            'idkategori_klinis' => 'required|exists:kategori_klinis,idkategori_klinis',
        ], [
            'kode.unique' => 'Kode tindakan ini sudah ada.',
            'idkategori.required' => 'Wajib memilih Kategori.',
            'idkategori_klinis.required' => 'Wajib memilih Kategori Klinis.',
        ]);

        try {
            DataKodeTindakanTerapi::create([
                'kode' => $request->kode,
                'deskripsi_tindakan_terapi' => $request->deskripsi_tindakan_terapi,
                'idkategori' => $request->idkategori,
                'idkategori_klinis' => $request->idkategori_klinis,
            ]);

            return redirect()->route('admin.kode_tindakan_terapi.index')
                             ->with('success', 'Data Kode Tindakan berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = DataKodeTindakanTerapi::findOrFail($id);
        $kategori = DataKategori::all();
        $kategoriKlinis = DataKategoriKlinis::all();

        return view('admin.data_kode_tindakan_terapi.edit', compact('data', 'kategori', 'kategoriKlinis'));
    }

    public function update(Request $request, $id)
    {
        // Validasi Unique, abaikan ID sendiri
        $request->validate([
            'kode' => 'required|string|max:10|unique:kode_tindakan_terapi,kode,' . $id . ',idkode_tindakan_terapi',
            'deskripsi_tindakan_terapi' => 'required|string|max:255',
            'idkategori' => 'required',
            'idkategori_klinis' => 'required',
        ]);

        try {
            $item = DataKodeTindakanTerapi::findOrFail($id);
            $item->update([
                'kode' => $request->kode,
                'deskripsi_tindakan_terapi' => $request->deskripsi_tindakan_terapi,
                'idkategori' => $request->idkategori,
                'idkategori_klinis' => $request->idkategori_klinis,
            ]);

            return redirect()->route('admin.kode_tindakan_terapi.index')
                             ->with('success', 'Data berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $item = DataKodeTindakanTerapi::findOrFail($id);
            $item->delete();

            return redirect()->route('admin.kode_tindakan_terapi.index')
                             ->with('success', 'Data berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}