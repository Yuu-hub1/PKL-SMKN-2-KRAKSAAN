<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemetaanPkl extends Model
{
    protected $table = 'pemetaan_pkls';

    protected $fillable = [
        'siswa_id',
        'guru_id',
        'tempat_pkl_id',
        'tahun_ajaran',
    ];

    /**
     * Relasi ke data Siswa yang dipetakan (tabel users)
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id', 'id');
    }

    /**
     * Relasi ke data Guru yang memetakan (tabel users)
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id', 'id');
    }

    /**
     * Relasi ke lokasi tempat PKL final (tabel tempat_pkl)
     */
    public function tempatPkl(): BelongsTo
    {
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id', 'id');
    }
}
