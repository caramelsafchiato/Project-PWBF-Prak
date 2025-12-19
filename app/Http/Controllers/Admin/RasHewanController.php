<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RasHewan;
use App\Models\JenisHewan;
use Illuminate\Support\Facades\DB; // WAJIB: Import DB untuk Query Builder
use Exception;

class RasHewanController extends Controller
{
    /**
     * Menampilkan Data (Tetap Eloquent agar Relasi di View Aman)
     */
    public function index()
    {
        // Kita tetap pakai Eloquent di sini supaya di view bisa panggil $ras->jenisHewan->nama...
        $rasHewan = RasHewan::with('jenisHewan')->get();
        return view('admin.ras_hewan.index', compact('rasHewan'));
    }

    public function create()
    {
        $jenisHewan = JenisHewan::all();
        return view('admin.ras_hewan.create', compact('jenisHewan'));
    }

    /**
     * Simpan Data (Versi Query Builder)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ras'      => 'required|string|max:100|unique:ras_hewan,nama_ras',
            'idjenis_hewan' => 'required|exists:jenis_hewan,idjenis_hewan',
        ], [
            'nama_ras.unique' => 'Nama ras ini sudah ada.',
        ]);

        try {
            // --- QUERY BUILDER INSERT ---
            DB::table('ras_hewan')->insert([
                'nama_ras'      => $this->formatNama($request->nama_ras),
                'idjenis_hewan' => $request->idjenis_hewan,
                // Jika tabel punya created_at, tambahkan: 'created_at' => now(),
            ]);

            return redirect()->route('admin.ras_hewan.index')
                             ->with('success', 'Ras Hewan berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $rasHewan = RasHewan::findOrFail($id);
        $jenisHewan = JenisHewan::all();
        return view('admin.ras_hewan.edit', compact('rasHewan', 'jenisHewan'));
    }

    /**
     * Update Data (Versi Query Builder)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ras'      => 'required|string|max:100|unique:ras_hewan,nama_ras,' . $id . ',idras_hewan',
            'idjenis_hewan' => 'required',
        ]);

        try {
            // --- QUERY BUILDER UPDATE ---
            DB::table('ras_hewan')
                ->where('idras_hewan', $id) // Where Primary Key
                ->update([
                    'nama_ras'      => $this->formatNama($request->nama_ras),
                    'idjenis_hewan' => $request->idjenis_hewan,
                ]);

            return redirect()->route('admin.ras_hewan.index')
                             ->with('success', 'Ras Hewan berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Data (Versi Query Builder)
     */
    public function destroy($id)
    {
        try {
            // --- QUERY BUILDER DELETE ---
            DB::table('ras_hewan')->where('idras_hewan', $id)->delete();

            return redirect()->route('admin.ras_hewan.index')
                             ->with('success', 'Ras Hewan berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error Constraint (Foreign Key)
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'Ras ini tidak bisa dihapus karena sedang digunakan pada Data Hewan.');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Helper Format
    private function formatNama($nama)
    {
        return trim(ucwords(strtolower($nama)));
    }
}