<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailRekamMedis extends Model
{
    use HasFactory;

    protected $table = 'detail_rekam_medis';
    protected $primaryKey = 'iddetail_rekam_medis';
    public $timestamps = false; // Tabel ini tidak punya created_at/updated_at

    protected $fillable = [
        'idrekam_medis',
        'idkode_tindakan_terapi',
        'detail'
    ];

    // Relasi ke Rekam Medis (Parent)
    public function rekamMedis()
    {
        return $this->belongsTo(RekamMedis::class, 'idrekam_medis', 'idrekam_medis');
    }

    // Relasi ke Master Kode Tindakan
    public function tindakan()
    {
        return $this->belongsTo(DataKodeTindakanTerapi::class, 'idkode_tindakan_terapi', 'idkode_tindakan_terapi');
    }
}