<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratSudahMenikah extends Model
{
    use HasFactory;
    protected $table = 'surat_sudah_menikah';

    protected $fillable = [
        'user_id',
        'nama_surat',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'bangsa',
        'agama',
        'pekerjaan',
        'alamat',
        'no_ktp',
        'foto_kk',
        'foto_pengantar_rt',
        'foto_buku_nikah',
        'rt',
        'rw',
        'keperluan',
        'status',
        'tanggal_pengajuan', 
        'tanggal_keluar',     
        'alasan_tolak'        
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
