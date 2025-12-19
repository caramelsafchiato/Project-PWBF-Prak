<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisHewan;
use Illuminate\Support\Facades\DB; // Wajib import DB untuk Query Builder
use Exception;

class JenisHewanController extends Controller
{
    /**
     * Menampilkan data (Versi Query Builder)
     */
    public function index()
    {
        // Mengambil data menggunakan Query Builder sesuai Gambar A
        $jenisHewan = DB::table('jenis_hewan')
                        ->select('idjenis_hewan', 'nama_jenis_hewan')
                        ->get();

        return view('admin.jenis_hewan.index', compact('jenisHewan'));
    }

    public function create()
    {
        return view('admin.jenis_hewan.create');
    }

    /**
     * Proses Simpan Data
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $this->validateJenisHewan($request);

        try {
            // 2. Simpan Data (Memanggil Helper Query Builder)
            $this->createJenisHewan($request->all());

            return redirect()->route('admin.jenis_hewan.index')
                             ->with('success', 'Jenis Hewan berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', $e->getMessage());
        }
    }

    // ------------------------------------------------------------------
    // PRIVATE HELPER FUNCTIONS
    // ------------------------------------------------------------------

    /**
     * Helper: Validasi Input
     */
    protected function validateJenisHewan(Request $request, $id = null)
    {
        $uniqueRule = $id ? 
            'unique:jenis_hewan,nama_jenis_hewan,' . $id . ',idjenis_hewan' : 
            'unique:jenis_hewan,nama_jenis_hewan';

        return $request->validate([
            'nama_jenis_hewan' => [
                'required', 'string', 'max:255', 'min:3', $uniqueRule
            ],
        ], [
            'nama_jenis_hewan.required' => 'Nama jenis hewan wajib diisi.',
            'nama_jenis_hewan.string'   => 'Nama jenis hewan harus berupa teks.',
            'nama_jenis_hewan.max'      => 'Nama jenis hewan maksimal 255 karakter.',
            'nama_jenis_hewan.min'      => 'Nama jenis hewan minimal 3 karakter.',
            'nama_jenis_hewan.unique'   => 'Nama jenis hewan sudah ada.',
        ]);
    }

    /**
     * Helper: Insert Data (Versi Query Builder)
     */
    protected function createJenisHewan(array $data)
    {
        try {
            // Menggunakan Query Builder (DB::table) sesuai request gambar terakhir
            return DB::table('jenis_hewan')->insert([
                'nama_jenis_hewan' => $this->formatNamaJenisHewan($data['nama_jenis_hewan']),
            ]);

        } catch (Exception $e) {
            throw new Exception('Gagal menyimpan data jenis hewan: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Format Nama (Title Case)
     */
    protected function formatNamaJenisHewan($nama)
    {
        return trim(ucwords(strtolower($nama)));
    }

    // ... function store yang sudah ada ...

    /**
     * Menampilkan Form Edit
     */
    public function edit($id)
    {
        // Cari data berdasarkan ID, jika tidak ada tampilkan 404
        $jenisHewan = JenisHewan::findOrFail($id);
        
        // Tampilkan view edit
        return view('admin.jenis_hewan.edit', compact('jenisHewan'));
    }

    /**
     * Proses Update Data
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi Input (Gunakan helper yang sudah ada)
        // Kita kirim $id agar validasi unique mengecualikan data ini sendiri
        $this->validateJenisHewan($request, $id);

        try {
            $jenisHewan = JenisHewan::findOrFail($id);

            // 2. Update Data (Gunakan Eloquent atau Query Builder sesuai keinginan)
            // Di sini saya pakai Eloquent agar konsisten dengan createHelper kamu
            $jenisHewan->update([
                'nama_jenis_hewan' => $this->formatNamaJenisHewan($request->nama_jenis_hewan)
            ]);

            return redirect()->route('admin.jenis_hewan.index')
                             ->with('success', 'Jenis Hewan berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * Proses Hapus Data (Destroy)
     */
    public function destroy($id)
    {
        try {
            $jenisHewan = JenisHewan::findOrFail($id);
            $jenisHewan->delete();

            return redirect()->route('admin.jenis_hewan.index')
                             ->with('success', 'Jenis Hewan berhasil dihapus!');

        } catch (\Illuminate\Database\QueryException $e) {
            // Error Code 23000: Constraint Violation
            // Artinya data ini sedang dipakai di tabel lain (misal tabel Ras Hewan)
            if ($e->getCode() == "23000") {
                return redirect()->back()->with('error', 'Data tidak bisa dihapus karena sedang digunakan oleh data lain (Ras Hewan).');
            }
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}