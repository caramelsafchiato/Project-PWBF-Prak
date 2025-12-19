<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    use HasFactory;
    
    // Ini nyambung ke tabel role_user di database kamu
    protected $table = 'role_user'; 
    protected $primaryKey = 'idrole_user';
    public $timestamps = false;
    protected $fillable = ['iduser', 'idrole', 'status'];

    // --- RELASI KE ROLE (Gunakan ManagementRole) ---
    public function role()
    {
        // Di sini kita panggil file ManagementRole yang kamu punya
        return $this->belongsTo(ManagementRole::class, 'idrole', 'idrole');
    }

    // --- RELASI KE USER ---
    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function dokter_detail()
    {        
        return $this->hasOne(Dokter::class, 'id_user', 'iduser');
    }
    
}