<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Ubah nama class jadi 'Pemilik' (sesuai nama file)
class Pemilik extends Model
{
    use HasFactory;
     protected $table = 'pemilik';
    protected $primaryKey = 'idpemilik';
    
    // --- PENTING: BIAR GAK ERROR updated_at ---
    public $timestamps = false; 
    // ------------------------------------------

    protected $fillable = [
        'iduser',
        'alamat',
        'no_wa',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function dataPet()
    {
        return $this->hasOne(DataPet::class, 'idpemilik', 'idpemilik');
    }
    
}

