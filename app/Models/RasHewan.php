<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RasHewan extends Model
{
    protected $table = 'ras_hewan';
    protected $primaryKey = 'idras_hewan';
    protected $fillable = ['nama_ras', 'idjenis_hewan'];

    // ✅ Perbaikan: nama method pakai huruf kecil (konvensi Laravel)
    public function jenisHewan()
    {
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan');
    }

    public function dataPet()
    {
        return $this->hasMany(DataPet::class, 'idras_hewan', 'idras_hewan');
    }
    public $timestamps = false;
}

