<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalIndikatorPenilaian extends Model
{
    use HasFactory;

    protected $table = 'proposal_indikator_penilaian';
    protected $fillable = [
        'proposal_id', 'indikator', 'skor', 'bobot'
    ];

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }
}
