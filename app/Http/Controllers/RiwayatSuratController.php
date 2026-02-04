<?php

namespace App\Http\Controllers;

use App\Models\SuratBelumMenikah;
use App\Models\SuratSudahMenikah;
use App\Models\SuratKeluar;
use App\Models\SuratTidakMampu;
use App\Models\SuratKematian;
use App\Models\SuratBerdomisiliDiri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class RiwayatSuratController extends Controller
{


public function index(Request $request)
{
    // Surat keluar (selesai)
    $keluar = SuratKeluar::with('user')
        ->where('status', 'Selesai')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => $item->nama_surat,
                'no_surat' => $item->no_surat,
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal_surat,
                'status' => 'Selesai',
                'alasan' => null,
                'id' => $item->id,
                'is_downloadable' => true,
            ];
        });

    // Surat ditolak → format jadi seragam
    $ditolak_tidak_mampu = SuratTidakMampu::with('user')
        ->where('status', 'Ditolak')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => 'Surat Keterangan Tidak Mampu',
                'no_surat' => '-',
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal_pengajuan,
                'status' => 'Ditolak',
                'alasan' => $item->alasan_tolak,
                'id' => null,
                'is_downloadable' => false,
            ];
        });

    $ditolak_kematian = SuratKematian::with('user')
        ->where('status', 'Ditolak')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => 'Surat Keterangan Kematian',
                'no_surat' => '-',
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->created_at->format('Y-m-d'),
                'status' => 'Ditolak',
                'alasan' => $item->alasan_tolak,
                'id' => null,
                'is_downloadable' => false,
            ];
        });

    $ditolak_domisili = SuratBerdomisiliDiri::with('user')
        ->where('status', 'Ditolak')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => 'Surat Keterangan Berdomisili Diri',
                'no_surat' => '-',
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal_pengajuan,
                'status' => 'Ditolak',
                'alasan' => $item->alasan_tolak,
                'id' => null,
                'is_downloadable' => false,
            ];
        });

    $ditolak_belummenikah = SuratBelumMenikah::with('user')
        ->where('status', 'Ditolak')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => 'Surat Keterangan Belum Menikah',
                'no_surat' => '-',
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal_pengajuan,
                'status' => 'Ditolak',
                'alasan' => $item->alasan_tolak,
                'id' => null,
                'is_downloadable' => false,
            ];
        });

    $ditolak_sudahmenikah = SuratSudahMenikah::with('user')
        ->where('status', 'Ditolak')
        ->get()
        ->map(function ($item) {
            return [
                'jenis' => 'Surat Keterangan Sudah Menikah',
                'no_surat' => '-',
                'nik' => $item->user->nik ?? '-',
                'nama' => $item->user->name ?? '-',
                'tanggal' => $item->tanggal_pengajuan,
                'status' => 'Ditolak',
                'alasan' => $item->alasan_tolak,
                'id' => null,
                'is_downloadable' => false,
            ];
        });

    // Gabung semua data
    $all = collect()
        ->merge($keluar)
        ->merge($ditolak_tidak_mampu)
        ->merge($ditolak_kematian)
        ->merge($ditolak_domisili)
        ->merge($ditolak_belummenikah)
        ->merge($ditolak_sudahmenikah)
        ->sortByDesc('tanggal')
        ->values();

    // Pagination manual
    $perPage = 10;
    $currentPage = LengthAwarePaginator::resolveCurrentPage();
    $currentItems = $all->slice(($currentPage - 1) * $perPage, $perPage)->all();

    $riwayat = new LengthAwarePaginator(
        $currentItems,
        $all->count(),
        $perPage,
        $currentPage,
        ['path' => $request->url(), 'query' => $request->query()]
    );

    return view('admin.riwayat-surat.index', compact('riwayat'));
}


    public function detail($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        return view('admin.riwayat-surat.detail', compact('surat'));
    }

    public function download($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $user = Auth::user();

        // Boleh download kalau yang bikin atau admin
        if ($user->id != $surat->user_id && !$user->hasAnyRole(['staff-Tu', 'sekretaris'])) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Tentukan view PDF-nya sesuai jenis surat
        switch ($surat->nama_surat) {
            case 'Surat Keterangan Kematian':
                $pdfView = 'formsurat.suket_kematian_pdf';
                $filename = 'Surat_Kematian_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Tidak Mampu':
                $pdfView = 'formsurat.suket_tidak_mampu_pdf';
                $filename = 'Surat_TidakMampu_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Berdomisili Diri':
                $pdfView = 'formsurat.suket_berdomisilidiri_pdf';
                $filename = 'Surat_Berdomisilidiri_' . $surat->nama . '.pdf';
                break;
            
                case 'Surat Keterangan Belum Menikah':
                $pdfView = 'formsurat.suket_belum_menikah_pdf';
                $filename = 'Surat_Belum_menikah_' . $surat->nama . '.pdf';
                break;

                case 'Surat Keterangan Sudah Menikah':
                $pdfView = 'formsurat.suket_sudah_menikah_pdf';
                $filename = 'Surat_Sudah_menikah_' . $surat->nama . '.pdf';
                break;

            default:
                return back()->with('error', 'Jenis surat belum tersedia.');
        }

        // Generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($pdfView, compact('surat'))
            ->setPaper('A4', 'portrait');

        return $pdf->download($filename);
    }
}
