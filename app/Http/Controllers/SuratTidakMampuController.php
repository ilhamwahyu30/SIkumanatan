<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratTidakMampu;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class SuratTidakMampuController extends Controller
{
    // Admin lihat data surat
    public function index()
    {
        $data = SuratTidakMampu::all();
        return view('admin.admin-datasurat.keterangan_tidak_mampu', compact('data'));
    }

    // Form pengajuan user
    public function User()
    {
        $data = SuratTidakMampu::where('user_id', Auth::id())->get();
        return view('User.keterangan_tidak_mampu', compact('data'));
    }

    public function detail($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        return view('admin.suratkeluar.suket-tidak-mampu.detail', compact('surat'));
    }

    // Simpan pengajuan surat
    public function store(Request $request)
    {
        $request->validate([
            'foto_kk'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_pengantar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'keperluan'      => 'required|string'
        ]);

        $kk        = $request->file('foto_kk')->store('kk', 'public');
        $pengantar = $request->file('foto_pengantar')->store('pengantar', 'public');

        $tanggalPengajuan = now()->format('Y-m-d');

        $surat = SuratTidakMampu::create([
            'user_id'           => Auth::id(),
            'foto_kk'           => $kk,
            'foto_pengantar'    => $pengantar,
            'keperluan'         => $request->keperluan,
            'tanggal_pengajuan' => $tanggalPengajuan,
            'tanggal_surat'     => date('Y-m-d'),
            'status'            => 'Menunggu Verifikasi'
        ]);

        // Simpan ke Dashboard surat_masuk
        SuratMasuk::create([
            'jenis_surat' => 'Surat Keterangan Tidak Mampu',
            'user_id'     => Auth::id(),
            'surat_id'    => $surat->id,
            'nama_surat'  => 'Surat Keterangan Tidak Mampu',
            'keperluan'   => $request->keperluan,
            'status'      => 'Menunggu Verifikasi'
        ]);

        return redirect()->route('User.keterangan_tidak_mampu')->with('success', 'Surat berhasil diajukan!');
    }

    // Verifikasi surat (ubah status ke Disetujui)
    public function verifikasi($id)
    {
        $surat = SuratTidakMampu::findOrFail($id);
        $surat->update(['status' => 'Disetujui']);

        return redirect()->back()->with('success', 'Surat berhasil diverifikasi.');
    }

    // Form input no_surat & tanggal_keluar
    public function buatSurat($id)
    {
        $surat = SuratTidakMampu::findOrFail($id);
        return view('admin.Buatsurat.Suket_Tidak_Mampu', compact('surat'));
    }

    // Simpan surat ke SuratKeluar
    public function storeSurat(Request $request, $id)
    {
        $request->validate([
            'no_surat'       => 'required|string',
            'tanggal_keluar' => 'required|date'
        ]);

        $surat = SuratTidakMampu::findOrFail($id);
        $user  = User::findOrFail($surat->user_id);
        

        SuratKeluar::create([
            'user_id'           => $user->id,
            'nama_surat'        => 'Surat Keterangan Tidak Mampu',
            'no_surat'          => $request->no_surat,
            'tanggal_keluar'    => $request->tanggal_keluar,
            'tanggal_pengajuan' => $surat->tanggal_pengajuan,
            'nik'               => $user->nik,
            'nama'              => $user->name,
            'jenis_kelamin'     => $user->jenis_kelamin,
            'tempat_lahir'      => $user->tempat_lahir,
            'tanggal_lahir'     => $user->tanggal_lahir,
            'agama'             => $user->agama,
            'jenis_pekerjaan'   => $user->jenis_pekerjaan,
            'alamat'            => $user->alamat,
            'keperluan'         => $surat->keperluan,
            'status'            => 'Menunggu ACC Sekda',
            'tanggal_surat'     => $surat->tanggal_surat
        ]);

        // Hapus dari surat_masuk
        SuratMasuk::where('surat_id', $surat->id)->delete();

        // Update status di tabel surat_tidak_mampu
        $surat->update([
            'status'         => 'Menunggu Tanda Tangan Sekretaris',
            'tanggal_keluar' => $request->tanggal_keluar
        ]);

        return redirect()->route('admin.admin-datasurat.keterangan_tidak_mampu')->with('success', 'Surat berhasil diterbitkan.');
    }

    // Tolak Surat
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string'
        ]);

        $surat = SuratTidakMampu::findOrFail($id);
        $surat->update([
            'status'        => 'Ditolak',
            'alasan_tolak'  => $request->alasan_tolak
        ]);

        SuratMasuk::where('surat_id', $id)->delete();

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }

    // Preview PDF
    public function previewSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $pdf = Pdf::loadView('formsurat.suket_tidak_mampu_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->stream('Surat_Tidak_Mampu_' . $surat->nama . '.pdf');
    }

    // Download PDF
    public function downloadSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if ($surat->nik != Auth::user()->nik) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $pdf = Pdf::loadView('formsurat.suket_tidak_mampu_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->download('Surat_Tidak_Mampu_' . $surat->nama . '.pdf');
    }
}
