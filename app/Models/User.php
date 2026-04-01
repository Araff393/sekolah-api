<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject; // Import interface JWT [cite: 99]

class User extends Authenticatable implements JWTSubject // Implementasikan interface [cite: 100]
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi (mass assignable).
     * Disesuaikan menggunakan 'username' sesuai labsheet.
     */
    protected $fillable = [
        'name',
        'username', // Ganti email menjadi username [cite: 162, 276]
        'password',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Menambahkan metode wajib dari JWTSubject [cite: 101]
     */

    /**
     * Mendapatkan identifier unik untuk disimpan di klaim JWT.
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Mengambil primary key (ID) user 
    }

    /**
     * Menambahkan klaim khusus (custom claims) ke dalam JWT.
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return []; // Biarkan kosong sesuai instruksi labsheet 
    }
}