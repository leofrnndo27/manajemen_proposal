<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProposalLog;
use App\Models\Admin;
use App\Models\ProposalIndikatorPenilaian; // IMPORT MODEL INDIKATOR

class Proposal extends Model
{
    use HasFactory;

    public const SEMUA_SUBDIT = ['Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 'Kelembagaan', 'Penyuluhan'];

    protected $fillable = [
        'nik_pengusul', 'judul', 'kategori', 'file_proposal', 'nomor_tiket', 'tanggal_pengajuan',
        'subdit', 'assigned_by_admin_id',
        'status_verifikasi', 'catatan_verifikasi', 'status_seleksi', 'catatan_seleksi',
        'kontak', 'ukuran_pura', 'biaya'
    ];
    public function getRouteKeyName()
    {
        return 'nomor_tiket';
    }
    
    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'created_at' => 'datetime', 
        'updated_at' => 'datetime', 
    ];

    /**
     * Relasi ke Pengusul
     */
    public function pengusul(): BelongsTo
    {
        return $this->belongsTo(Pengusul::class, 'nik_pengusul', 'nik');
    }

    /**
     * Relasi ke Admin yang menugaskan proposal (Ditugaskan Oleh).
     */
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_by_admin_id');
    }

    /**
     * Relasi ke Revisi
     */
    public function revisis(): HasMany
    {
        return $this->hasMany(Revisi::class)->latest();
    }

    /**
     * Relasi ke LPJ
     */
    public function lpjs(): HasMany
    {
        return $this->hasMany(Lpj::class);
    }

    /**
     * Relasi ke Linimasa (Logs)
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ProposalLog::class)->orderBy('created_at', 'asc');
    }

    // --- RELASI INDIKATOR PENILAIAN DITAMBAHKAN KEMBALI ---
    /**
     * Relasi ke Indikator Penilaian.
     */
    public function indikatorPenilaian(): HasMany
    {
        return $this->hasMany(ProposalIndikatorPenilaian::class, 'proposal_id');
    }
    // -----------------------------------------------------

    /**
     * Relasi ke data penilaian (nilai-nilai dari Pimpinan).
     * (LOGIKA BARU)
     */
    public function penilaian(): HasMany
    {
        return $this->hasMany(PenilaianProposal::class);
    }
}
