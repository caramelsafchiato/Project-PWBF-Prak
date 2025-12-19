<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';
    protected $fillable = ['nama_kategori'];

    // --- TAMBAHKAN BARIS INI (WAJIB) ---
    // Ini kuncinya supaya Laravel gak nyari kolom tanggal yang gak ada
    public $timestamps = false;
    // ------------------------------------

    public function DataKodeTindakanTerapi()
    {
        return $this->hasOne(DataKodeTindakanTerapi::class, 'idkategori', 'idkategori');
    }
}