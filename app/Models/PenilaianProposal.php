<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianProposal extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     * (Opsional jika nama tabel Anda 'penilaian_proposals')
     *
     * @var string
     */
    protected $table = 'penilaian_proposal'; // Sesuaikan jika nama tabel Anda berbeda

    /**
     * Kolom yang boleh diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'proposal_id',
        'master_indikator_id',
        'nilai',
        'penilai_id', // ID Pimpinan yang memberi nilai (dari tabel 'admins')
    ];

    /**
     * Relasi ke proposal terkait.
     */
    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    /**
     * Relasi ke master indikator.
     */
    public function masterIndikator()
    {
        return $this->belongsTo(MasterIndikator::class);
    }

    /**
     * Relasi ke admin (Pimpinan) yang menilai.
     */
    public function penilai()
    {
        // Asumsi 'penilai_id' merujuk ke 'id' di tabel 'admins'
        // dan model Admin Anda adalah 'App\Models\Admin'
        return $this->belongsTo(Admin::class, 'penilai_id');
    }
}
