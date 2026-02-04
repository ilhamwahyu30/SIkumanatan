<?php

namespace App\Http\Controllers;

use App\Models\SuratBelumMenikah;
use App\Models\SuratSudahMenikah;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\SuratTidakMampu;
use App\Models\SuratKematian;
use App\Models\SuratBerdomisiliDiri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HalamansuratController extends Controller
{
    // Halaman Surat
    public function Halamansurat()
    {
        return view('Halamansurat');
    }

    // Halaman Informasi Surat (Semua pengajuan + surat keluar)
    public function informasiSurat()
    {
        $userId = auth()->id();

        // Data dari surat keluar
        $keluar = SuratKeluar::where('user_id', $userId)->get();
        $masuk  = SuratMasuk::where('user_id', $userId)->get();

        $semuaSurat = $keluar->concat($masuk);


        // Data surat tidak mampu yang ditolak
        $ditolak_tidak_mampu = SuratTidakMampu::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'                => $item->id,
                    'nama_surat'        => 'Surat Keterangan Tidak Mampu',
                    'tanggal_pengajuan' => $item->tanggal_pengajuan,
                    'keperluan'         => $item->keperluan,
                    'status'            => $item->status,
                    'alasan_tolak'      => $item->alasan_tolak,
                    'tanggal_keluar'    => null
                ];
            });

        // Data surat kematian yang ditolak
        $ditolak_kematian = SuratKematian::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'                => $item->id,
                    'nama_surat'        => 'Surat Keterangan Kematian',
                    'tanggal_pengajuan' => $item->created_at->format('Y-m-d'),
                    'keperluan'         => 'Keterangan Kematian',
                    'status'            => $item->status,
                    'alasan_tolak'      => $item->alasan_tolak,
                    'tanggal_keluar'    => null
                ];
            });

        // Data surat berdomisili diri yang ditolak (opsional kalau belum ada bisa skip)
        $ditolak_berdomisili = SuratBerdomisiliDiri::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'                => $item->id,
                    'nama_surat'        => 'Surat Keterangan Berdomisili Diri',
                    'tanggal_pengajuan' => $item->tanggal_pengajuan,
                    'keperluan'         => $item->keperluan,
                    'status'            => $item->status,
                    'alasan_tolak'      => $item->alasan_tolak,
                    'tanggal_keluar'    => null
                ];
            });

        // Data surat belum menikah yang ditolak (opsional kalau belum ada bisa skip)
        $ditolak_belummenikah = SuratBelumMenikah::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'                => $item->id,
                    'nama_surat'        => 'Surat Keterangan Belum Menikah',
                    'tanggal_pengajuan' => $item->tanggal_pengajuan,
                    'keperluan'         => $item->keperluan,
                    'status'            => $item->status,
                    'alasan_tolak'      => $item->alasan_tolak,
                    'tanggal_keluar'    => null
                ];
            });

        // Data surat sudah menikah yang ditolak (opsional kalau belum ada bisa skip)
        $ditolak_sudahmenikah = SuratSudahMenikah::where('user_id', $userId)
            ->where('status', 'Ditolak')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id'                => $item->id,
                    'nama_surat'        => 'Surat Keterangan Sudah Menikah',
                    'tanggal_pengajuan' => $item->tanggal_pengajuan,
                    'keperluan'         => $item->keperluan,
                    'status'            => $item->status,
                    'alasan_tolak'      => $item->alasan_tolak,
                    'tanggal_keluar'    => null
                ];
            });

        // Gabungkan semua data, UNTUK MENAMPILKAN INFORMASI SURAT USER
        $data = $semuaSurat
            ->concat($ditolak_tidak_mampu)
            ->concat($ditolak_kematian)
            ->concat($ditolak_berdomisili)
            ->concat($ditolak_belummenikah)
            ->concat($ditolak_sudahmenikah)
            ->sortByDesc('tanggal_pengajuan');

        return view('InformasiSurat', compact('data'));
    }
}
