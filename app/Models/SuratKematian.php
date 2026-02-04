<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKematian extends Model
{
    use HasFactory;

    protected $table = 'surat_kematian';

    protected $fillable = [
        'user_id',
        'nama_meninggal',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pekerjaan',
        'alamat',
        'no_ktp',
        'hari_meninggal',
        'tanggal_meninggal',
        'tempat_meninggal',
        'sebab_meninggal',
        'pengantar_rt_rw',
        'kk_ktp_meninggal',
        'surat_keterangan_dokter',
        'ktp_pelapor',
        'status',
        'alasan_tolak',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
