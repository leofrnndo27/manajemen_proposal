<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengusul extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'nik'; // Beritahu Eloquent bahwa PK-nya adalah 'nik'
    public $incrementing = false; // Karena NIK bukan auto-increment
    protected $keyType = 'string'; // Tipe data PK adalah string

    protected $fillable = ['nik', 'nama', 'kontak', 'provinsi'];
    
}