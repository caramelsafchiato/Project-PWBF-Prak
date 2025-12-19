<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable // implements MustVerifyEmail (Dihapus karena tidak ada kolom email_verified_at di fillable)
{
    use HasFactory, Notifiable;

    // 1. Konfigurasi Tabel (Sesuai database kamu)
    protected $table = 'user';
    protected $primaryKey = 'iduser';
    public $timestamps = false; 

    // 2. Kolom yang boleh diisi (Disesuaikan untuk pendaftaran Resepsionis)
    protected $fillable = [
        'nama', 
        'email', 
        'password',
        'idrole_user',  // <--- TAMBAHAN: Agar kita bisa langsung assign role FK saat create user
        'no_wa',        // <--- TAMBAHAN: Jika ada kolom ini di tabel user
        'alamat',       // <--- TAMBAHAN: Jika ada kolom ini di tabel user
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        // 'email_verified_at' => 'datetime', // Dibiarkan/Dihapus jika memang tidak ada di tabel
        'password' => 'hashed', 
    ];

    // ======================================================================
    // RELATIONSHIPS
    // ======================================================================

    // Relasi ke ManagementRole (ManyToMany)
    public function roles()
    {
        return $this->belongsToMany(ManagementRole::class, 'role_user', 'iduser', 'idrole')
                     ->withPivot('status')
                     ->wherePivot('status', 1);
    }
    
    // Relasi ke Pemilik (One to One)
    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser');
    }

    // Relasi ke RoleUser (One to Many)
    public function roleUser()
    {
        return $this->hasMany(RoleUser::class, 'iduser', 'iduser');
    }

    // ======================================================================
    // HELPER FUNCTIONS
    // ======================================================================
    
    public function hasRole($roleName)
    {
        return $this->roles()->where('nama_role', $roleName)->exists();
    }

    public function allRoles()
    {
        return $this->belongsToMany(ManagementRole::class, 'role_user', 'iduser', 'idrole')
                    ->withPivot('status') // Ambil kolom status dari tabel pivot
                    ->orderByPivot('status', 'desc'); // Urutkan biar yang Aktif (1) muncul duluan
    }
}