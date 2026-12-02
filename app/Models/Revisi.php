<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revisi extends Model
{
    use HasFactory;

    protected $fillable = ['proposal_id', 'file_revisi', 'tanggal', 'catatan'];

    // PASTIKAN BLOK INI ADA DAN BENAR
    protected $casts = [
        'tanggal' => 'datetime',
    ];
}