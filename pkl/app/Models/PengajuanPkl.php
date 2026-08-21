<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanPkl extends Model
{
    // 1. Pastikan tabelnya menggunakan akhiran s
    protected $table = 'pengajuan_pkls';

    protected $fillable = [
        'siswa_id',
        'tempat_pkl_id',
        'status',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'siswa_id', 'id');
    }

    public function tempatPkl(): BelongsTo
    {
        // 2. Hubungkan ke kelas model TempatPkl yang benar
        return $this->belongsTo(TempatPkl::class, 'tempat_pkl_id', 'id');
    }
}
