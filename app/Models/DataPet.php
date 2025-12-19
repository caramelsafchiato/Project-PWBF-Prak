<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPet extends Model
{
    use HasFactory;

    protected $table = 'pet';
    protected $primaryKey = 'idpet';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'warna_tanda',
        'jenis_kelamin',
        'idpemilik',
        'idras_hewan',
        'idjenis_hewan'
    ]; 

    // Relasi ke Jenis Hewan
    public function jenisHewan()
    {
        // Parameter: (Model Tujuan, FK di tabel ini, PK di tabel tujuan)
        // Cek database kamu: apakah nama kolomnya 'idjenis_hewan' atau 'id_jenis_hewan'?
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan');
    }

    public function rasHewan()
    {
        return $this->belongsTo(RasHewan::class, 'idras_hewan', 'idras_hewan');
    }

    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik');
    }

    public function rekamMedis()
    {
        // Sesuaikan 'idpet' dengan nama foreign key di tabel rekam_medis
        return $this->hasMany(RekamMedis::class, 'idpet', 'idpet');
    }
}