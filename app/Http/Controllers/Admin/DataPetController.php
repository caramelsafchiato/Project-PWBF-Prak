<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataPet;
use App\Models\Pemilik;
use App\Models\RasHewan;
use Illuminate\Support\Facades\DB; // WAJIB: Import DB
use Exception;

class DataPetController extends Controller
{
    public function index()
    {
        // Tetap gunakan Eloquent untuk Read agar relasi di View aman
        $data = DataPet::with(['pemilik.user', 'rasHewan.jenisHewan'])->get();
        return view('admin.data_pet.index', compact('data'));
    }

    public function create()
    {
        // Tambahkan ->orderBy('idpemilik', 'desc')
        // Supaya pemilik dengan ID paling besar (terbaru) muncul di paling atas dropdown
        $pemilik = Pemilik::with('user')
                        ->orderBy('idpemilik', 'desc') 
                        ->get();
        
        $ras = RasHewan::with('jenisHewan')->get();

        return view('admin.data_pet.create', compact('pemilik', 'ras'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'warna_tanda'   => 'required|string|max:45',
            'jenis_kelamin' => 'required|in:J,B',
            'idpemilik'     => 'required|exists:pemilik,idpemilik',
            'idras_hewan'   => 'required|exists:ras_hewan,idras_hewan',
        ], [
            'idpemilik.required'   => 'Pemilik wajib dipilih.',
            'idras_hewan.required' => 'Ras hewan wajib dipilih.',
        ]);

        try {
            // --- QUERY BUILDER INSERT ---
            DB::table('pet')->insert([
                'nama'          => $request->nama,
                'tanggal_lahir' => $request->tanggal_lahir,
                'warna_tanda'   => $request->warna_tanda,
                'jenis_kelamin' => $request->jenis_kelamin,
                'idpemilik'     => $request->idpemilik,
                'idras_hewan'   => $request->idras_hewan,
                // 'created_at' => now(), // Tambahkan jika tabel punya timestamp
            ]);

            return redirect()->route('admin.data_pet.index')
                             ->with('success', 'Data Pet berhasil ditambahkan!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pet = DataPet::findOrFail($id);
        $pemilik = Pemilik::with('user')->get();
        $ras = RasHewan::with('jenisHewan')->get();

        return view('admin.data_pet.edit', compact('pet', 'pemilik', 'ras'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'warna_tanda'   => 'required|string|max:45',
            'jenis_kelamin' => 'required|in:J,B',
            'idpemilik'     => 'required',
            'idras_hewan'   => 'required',
        ]);

        try {
            // --- QUERY BUILDER UPDATE ---
            DB::table('pet')
                ->where('idpet', $id) // Gunakan Primary Key idpet
                ->update([
                    'nama'          => $request->nama,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'warna_tanda'   => $request->warna_tanda,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'idpemilik'     => $request->idpemilik,
                    'idras_hewan'   => $request->idras_hewan,
                    // 'updated_at' => now(), // Tambahkan jika perlu
                ]);

            return redirect()->route('admin.data_pet.index')
                             ->with('success', 'Data Pet berhasil diperbarui!');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            // --- QUERY BUILDER DELETE ---
            DB::table('pet')->where('idpet', $id)->delete();

            return redirect()->route('admin.data_pet.index')
                             ->with('success', 'Data Pet berhasil dihapus!');

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}