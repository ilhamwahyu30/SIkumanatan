<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $data = SuratKeluar::orderBy('tanggal_keluar', 'desc')->paginate(10);
        return view('admin.suratkeluar.index', compact('data'));
    }

    public function detail($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        switch ($surat->nama_surat) {
            case 'Surat Keterangan Tidak Mampu':
                return view('admin.suratkeluar.detail_tidak_mampu', compact('surat'));

            case 'Surat Keterangan Kematian':
                return view('admin.suratkeluar.detail_kematian', compact('surat'));

            case 'Surat Keterangan Berdomisili Diri':
                return view('admin.suratkeluar.detail_berdomisilidiri', compact('surat'));

            case 'Surat Keterangan Belum Menikah':
                return view('admin.suratkeluar.detail_belummenikah', compact('surat'));

            case 'Surat Keterangan Sudah Menikah':
                return view('admin.suratkeluar.detail_sudahmenikah', compact('surat'));

            default:
                abort(404, 'Jenis surat tidak dikenali.');
        }
    }

    public function terima($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if ($surat->status === 'Selesai') {
            return redirect()->back()->with('warning', 'Surat ini sudah ditandatangani.');
        }

        $surat->status = 'Selesai';

        $qrPath = 'qrcodes/qrcode_surat_' . $surat->id . '.svg';
        file_put_contents(
            public_path($qrPath),
            \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(200)
                ->generate('Nomor Surat: ' . $surat->no_surat . ' | Kepala Desa Kumantan: MASRI DALMI, S.SOS')
        );

        $surat->qr_code = $qrPath;
        $surat->save();

        $user = \App\Models\User::find($surat->user_id); // <- langsung by user_id

        if ($user) {
            switch ($surat->nama_surat) {
                case 'Surat Keterangan Tidak Mampu':
                    \App\Models\SuratTidakMampu::where('user_id', $user->id)
                        ->where('status', 'Menunggu Tanda Tangan Sekretaris')
                        ->update(['status' => 'Selesai']);
                    break;

                case 'Surat Keterangan Berdomisili Diri':
                    \App\Models\SuratBerdomisiliDiri::where('user_id', $user->id)
                        ->where('status', 'Menunggu Tanda Tangan Sekretaris')
                        ->update(['status' => 'Selesai']);
                    break;

                case 'Surat Keterangan Belum Menikah':
                    \App\Models\SuratBelumMenikah::where('user_id', $user->id)
                        ->where('status', 'Menunggu Tanda Tangan Sekretaris')
                        ->update(['status' => 'Selesai']);
                    break;

                case 'Surat Keterangan Sudah Menikah':
                    \App\Models\SuratSudahMenikah::where('user_id', $user->id)
                        ->where('status', 'Menunggu Tanda Tangan Sekretaris')
                        ->update(['status' => 'Selesai']);
                    break;

                case 'Surat Keterangan Kematian':
                    \App\Models\SuratKematian::where('user_id', $user->id)
                        ->where('status', 'Menunggu Tanda Tangan Sekretaris')
                        ->update(['status' => 'Selesai']);
                    break;
            }
        }

        return redirect()->route('admin.suratkeluar.index')
            ->with('success', 'Surat berhasil ditandatangani & QR Code berhasil dibuat.');
    }



    // Cetak PDF surat keluar
    public function cetakSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        switch ($surat->nama_surat) {
            case 'Surat Keterangan Tidak Mampu':
                $pdf = Pdf::loadView('formsurat.suket_tidak_mampu_pdf', compact('surat'))
                    ->setPaper('A4', 'portrait');
                $filename = 'Surat_Tidak_Mampu_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Kematian':
                $pdf = Pdf::loadView('formsurat.suket_kematian_pdf', compact('surat'))
                    ->setPaper('A4', 'portrait');
                $filename = 'Surat_Kematian_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Berdomisili Diri':
                $pdf = Pdf::loadView('formsurat.suket_berdomisilidiri_pdf', compact('surat'))
                    ->setPaper('A4', 'portrait');
                $filename = 'Surat_Berdomisili_Diri_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Belum Menikah':
                $pdf = Pdf::loadView('formsurat.suket_belum_menikah_pdf', compact('surat'))
                    ->setPaper('A4', 'portrait');
                $filename = 'Surat_Belum_menikah_' . $surat->nama . '.pdf';
                break;

            case 'Surat Keterangan Sudah Menikah':
                $pdf = Pdf::loadView('formsurat.suket_sudah_menikah_pdf', compact('surat'))
                    ->setPaper('A4', 'portrait');
                $filename = 'Surat_Sudah_menikah_' . $surat->nama . '.pdf';
                break;

            default:
                abort(404, 'Template PDF surat tidak ditemukan.');
        }

        return $pdf->stream($filename);
    }

    public function downloadSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if ($surat->user_id != Auth::id()) {
            abort(403);
        }

        switch ($surat->nama_surat) {
            case 'Surat Keterangan Tidak Mampu':
                $pdf = Pdf::loadView('formsurat.suket_tidak_mampu_pdf', compact('surat'));
                break;

            case 'Surat Keterangan Kematian':
                $pdf = Pdf::loadView('formsurat.suket_kematian_pdf', compact('surat'));
                break;

            case 'Surat Keterangan Berdomisili Diri':
                $pdf = Pdf::loadView('formsurat.suket_berdomisilidiri_pdf', compact('surat'));
                break;

            case 'Surat Keterangan Belum Menikah':
                $pdf = Pdf::loadView('formsurat.suket_belum_menikah_pdf', compact('surat'));
                break;

            case 'Surat Keterangan Sudah Menikah':
                $pdf = Pdf::loadView('formsurat.suket_sudah_menikah_pdf', compact('surat'));
                break;
            default:
                abort(404);
        }

        return $pdf->download($surat->nama_surat . '_' . $surat->nama . '.pdf');
    }
}
