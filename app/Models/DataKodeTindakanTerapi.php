<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataKodeTindakanTerapi extends Model
{
    protected $table = 'kode_tindakan_terapi';
    protected $primaryKey = 'idkode_tindakan_terapi';
    public $timestamps = false; // Bagus, ini sudah ada

    // --- PERBAIKAN DI SINI ---
    // Tambahkan foreign key agar bisa disimpan
    protected $fillable = [
        'kode', 
        'deskripsi_tindakan_terapi', 
        'idkategori', 
        'idkategori_klinis'
    ];

    public function DataKategoriKlinis()
    {
        return $this->belongsTo(DataKategoriKlinis::class, 'idkategori_klinis', 'idkategori_klinis');
    }

    public function DataKategori() 
    {
        return $this->belongsTo(DataKategori::class, 'idkategori', 'idkategori');
    }
}