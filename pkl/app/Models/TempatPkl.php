<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatPkl extends Model
{
    // Pastikan pakai S di belakangnya
    protected $table = 'tempat_pkls';

    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'kuota',
    ];
}
