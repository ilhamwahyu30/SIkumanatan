<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKematian;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratKematianController extends Controller
{
    public function index()
    {
        $data = SuratKematian::all();
        return view('admin.admin-datasurat.keterangan_kematian', compact('data'));
    }

    public function User()
    {
        $data = SuratKematian::where('user_id', Auth::id())->get();
        return view('User.keterangan_kematian', compact('data'));
    }

    public function create()
    {
        return view('user.keterangan_kematian.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_meninggal'             => 'required',
            'jenis_kelamin'              => 'required',
            'tempat_lahir'               => 'required',
            'tanggal_lahir'              => 'required|date',
            'agama'                      => 'required',
            'pekerjaan'                  => 'required',
            'alamat'                     => 'required',
            'no_ktp'                     => 'required|digits:16',
            'hari_meninggal'             => 'required',
            'tanggal_meninggal'          => 'required|date',
            'tempat_meninggal'           => 'required',
            'sebab_meninggal'            => 'required',
            'pengantar_rt_rw'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kk_ktp_meninggal'           => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_keterangan_dokter'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ktp_pelapor'                => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Upload berkas
        $pengantar    = $request->file('pengantar_rt_rw')->store('surat_kematian', 'public');
        $kk_ktp       = $request->file('kk_ktp_meninggal')->store('surat_kematian', 'public');
        $surat_dokter = $request->file('surat_keterangan_dokter')->store('surat_kematian', 'public');
        $ktp_pelapor  = $request->file('ktp_pelapor')->store('surat_kematian', 'public');

        // Simpan data surat
        $surat = SuratKematian::create([
            'user_id'                   => Auth::id(),
            'nama_meninggal'            => $request->nama_meninggal,
            'jenis_kelamin'             => $request->jenis_kelamin,
            'tempat_lahir'              => $request->tempat_lahir,
            'tanggal_lahir'             => $request->tanggal_lahir,
            'agama'                     => $request->agama,
            'pekerjaan'                 => $request->pekerjaan,
            'alamat'                    => $request->alamat,
            'no_ktp'                    => $request->no_ktp,
            'hari_meninggal'            => $request->hari_meninggal,
            'tanggal_meninggal'         => $request->tanggal_meninggal,
            'tempat_meninggal'          => $request->tempat_meninggal,
            'sebab_meninggal'           => $request->sebab_meninggal,
            'pengantar_rt_rw'           => $pengantar,
            'kk_ktp_meninggal'          => $kk_ktp,
            'surat_keterangan_dokter'   => $surat_dokter,
            'ktp_pelapor'               => $ktp_pelapor,
            'status'                    => 'Menunggu Verifikasi'
        ]);

        // Tambah ke surat masuk
        SuratMasuk::create([
            'jenis_surat' => 'Surat Keterangan Kematian',
            'user_id'     => Auth::id(),
            'surat_id'    => $surat->id,
            'nama_surat'  => 'Surat Keterangan Kematian',
            'keperluan'   => 'Keterangan Kematian',
            'status'      => 'Menunggu Verifikasi'
        ]);

        return redirect()->route('User.keterangan_kematian')->with('success', 'Surat berhasil diajukan!');
    }

    public function verifikasi($id)
    {
        $surat = SuratKematian::findOrFail($id);
        $surat->update(['status' => 'Disetujui']);

        return redirect()->back()->with('success', 'Surat berhasil diverifikasi.');
    }

    public function buatSurat($id)
    {
        $surat = SuratKematian::findOrFail($id);
        return view('admin.Buatsurat.suket_kematian', compact('surat'));
    }

    public function storeSurat(Request $request, $id)
    {
        $request->validate([
            'no_surat'       => 'required|string',
            'tanggal_keluar' => 'required|date'
        ]);

        $surat = SuratKematian::findOrFail($id);
        $user  = User::findOrFail($surat->user_id);

        // Buat surat keluar
        SuratKeluar::create([
            'user_id'            => $user->id,
            'nama_surat'         => 'Surat Keterangan Kematian',
            'no_surat'           => $request->no_surat,
            'tanggal_keluar'     => $request->tanggal_keluar,
            'tanggal_pengajuan'  => $surat->created_at->format('Y-m-d'),
            'nik'                => $surat->no_ktp,
            'nama'               => $surat->nama_meninggal,
            'jenis_kelamin'      => $surat->jenis_kelamin,
            'tempat_lahir'       => $surat->tempat_lahir,
            'tanggal_lahir'      => $surat->tanggal_lahir,
            'agama'              => $surat->agama,
            'jenis_pekerjaan'    => $surat->pekerjaan,
            'alamat'             => $surat->alamat,
            'keperluan'          => 'Keterangan Kematian',
            'hari_meninggal'     => $surat->hari_meninggal,
            'tempat_meninggal'   => $surat->tempat_meninggal,
            'sebab_meninggal'    => $surat->sebab_meninggal,
            'status'             => 'Menunggu ACC Sekda',
            'tanggal_surat'      => now()->format('Y-m-d')
        ]);

        SuratMasuk::where('surat_id', $surat->id)->delete();
        $surat->update(['status' => 'Menunggu Tanda Tangan Sekretaris']);

        return redirect()->route('admin.admin-datasurat.keterangan_kematian')->with('success', 'Surat berhasil diterbitkan.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required'
        ]);

        $surat = SuratKematian::findOrFail($id);
        $surat->update([
            'status'       => 'Ditolak',
            'alasan_tolak' => $request->alasan_tolak
        ]);

        SuratMasuk::where('surat_id', $id)->delete();

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }

    public function previewSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $pdf = Pdf::loadView('formsurat.suket_kematian_pdf', compact('surat'))
            ->setPaper('A4', 'portrait');
        return $pdf->stream('Surat_Kematian_' . $surat->nama . '.pdf');
    }

    public function downloadSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $user  = Auth::user();

        if ($user->id != $surat->user_id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $pdf = Pdf::loadView('formsurat.suket_kematian_pdf', compact('surat'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Surat_Kematian_' . $surat->nama . '.pdf');
    }
}
