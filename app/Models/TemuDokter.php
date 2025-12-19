<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemuDokter extends Model
{
    use HasFactory;

    protected $table = 'temu_dokter';
    protected $primaryKey = 'idreservasi_dokter';
    public $timestamps = false; // Mematikan created_at & updated_at otomatis
    protected $guarded = []; 

    public function pet()
    {
        return $this->belongsTo(DataPet::class, 'idpet', 'idpet');
    }

    public function dokter()
    {
        return $this->belongsTo(RoleUser::class, 'idrole_user', 'idrole_user');
    }

    public function roleUser()
    {
        return $this->belongsTo(RoleUser::class, 'idrole_user', 'idrole_user');
    }

    public function rekam_medis()
    {
        return $this->hasOne(
            RekamMedis::class, 
            'idreservasi_dokter',  // <--- PERBAIKAN: Asumsi Foreign Key di rekam_medis adalah 'idreservasi_dokter'
            'idreservasi_dokter'   // Primary Key di TemuDokter
        );
    }

    
}