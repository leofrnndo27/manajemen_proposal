<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lpj extends Model
{
    use HasFactory;
    protected $fillable = [
        'proposal_id', 'file_lpj', 'tanggal', 
        'status_verifikasi', 'catatan', 'status_seleksi'
    ];
    protected $casts = ['tanggal' => 'datetime'];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }
}