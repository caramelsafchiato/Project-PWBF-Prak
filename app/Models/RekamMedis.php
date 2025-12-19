<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';
    protected $primaryKey = 'idrekam_medis';
    
    // Aktifkan timestamp jika tabel punya created_at & updated_at
    // Jika di database hanya ada created_at, biarkan true tapi pastikan kolom updated_at ada atau set false.
    // Berdasarkan dump kamu, ada created_at tapi tidak ada updated_at default. 
    // Aman-nya kita set false dan handle manual atau pastikan kolom ada.
    public $timestamps = false; 

    protected $fillable = [
        'idreservasi_dokter',
        'anamnesa',
        'temuan_klinis',
        'diagnosa',
        'idpet',
        'dokter_pemeriksa',
        'created_at'
    ];

    // Relasi ke Reservasi (Temu Dokter)
    public function reservasi()
    {
        return $this->belongsTo(TemuDokter::class, 'idreservasi_dokter', 'idreservasi_dokter');
    }

    // Relasi ke Pet
    public function pet()
    {
        return $this->belongsTo(DataPet::class, 'idpet', 'idpet');
    }

    // Relasi ke Dokter (Role User)
    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'dokter_pemeriksa', 'idrole_user');
    }

    public function kodeTindakan()
    {
        // Asumsi: Kolom 'tindakan' di tabel rekam_medis adalah Foreign Key ke Kode Tindakan Terapi
        return $this->belongsTo(DataKodeTindakanTerapi::class, 'tindakan', 'idkode_tindakan_terapi'); 
    }

    // Di Model RekamMedis.php
    public function tindakan()
    {
        // Relasi Many-to-Many ke model KodeTindakanTerapi melalui tabel pivot 'detail_rekam_medis'
        return $this->belongsToMany(
            DataKodeTindakanTerapi::class, 
            'detail_rekam_medis', 
            'idrekam_medis', 
            'idkode_tindakan_terapi'
        )->withPivot('detail'); // Ambil kolom 'detail' dari tabel pivot
    }
}