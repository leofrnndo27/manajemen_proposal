<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProposalLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'proposal_id',
        'user_id',
        'action',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    /**
     * Relasi ke Admin (Pengguna yang Melakukan Aksi)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'user_id'); 
    }
}