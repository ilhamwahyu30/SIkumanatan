<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'user_id',
        'nama_surat',
        'no_surat',
        'tanggal_keluar',
        'tanggal_pengajuan',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'bangsa',
        'agama',
        'jenis_pekerjaan',
        'alamat',
        'rt',
        'rw',
        'keperluan',
        'status',
        'tanggal_surat',
        'qr_code',
        'hari_meninggal',
        'tempat_meninggal',
        'sebab_meninggal'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
