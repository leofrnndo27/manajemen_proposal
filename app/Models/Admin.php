<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute; // WAJIB DIIMPORT

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'admins'; 
    protected $guard = 'admin';

    protected $fillable = [
        'nama', 'email', 'password', 'role', 'subdit', 'provinsi',
        'kontak', 'jabatan', 'foto',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // FIX: Accessor untuk mendapatkan nama dari kolom 'nama'
    public function getNameAttribute(): string
    {
        return $this->attributes['nama'];
    }
}