<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterIndikator extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     * (Opsional jika nama tabel Anda 'master_indikators')
     * * @var string
     */
    // protected $table = 'master_indikator';

    /**
     * Kolom yang boleh diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_indikator',
        'bobot',
        'jenis_bantuan', // Kolom ini yang mengaitkan ke 'kategori' di proposal
    ];

    /**
     * Menonaktifkan timestamps (created_at, updated_at) jika tabel Anda tidak memilikinya.
     *
     * @var bool
     */
    // public $timestamps = false;
}
