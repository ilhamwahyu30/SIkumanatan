<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'jenis_surat',
        'user_id',
        'nama_surat',
        'keperluan',
        'surat_id',
        'status'
    ];
}
