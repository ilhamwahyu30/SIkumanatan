<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SuratBelumMenikah;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratBelumMenikahController extends Controller
{
    // Menampilkan semua data ke admin
    public function index()
    {
        $data = SuratBelumMenikah::all();
        return view('admin.admin-datasurat.keterangan_belummenikah', compact('data'));
    }

    // Halaman daftar surat user
    public function User()
    {
        $data = SuratBelumMenikah::where('user_id', Auth::id())->get();
        return view('User.keterangan_belummenikah', compact('data'));
    }

    // Form pengajuan surat
    public function create()
    {
        return view('User.belum_menikah.create');
    }

    // Simpan data pengajuan
    public function store(Request $request)
    {

        $request->validate([
            'nama'               => 'required',
            'jenis_kelamin'      => 'required',
            'tempat_lahir'       => 'required',
            'tanggal_lahir'      => 'required|date',
            'agama'              => 'required',
            'pekerjaan'          => 'required',
            'alamat'             => 'required',
            'no_ktp'             => 'required|digits:16',
            'rt'                 => 'required',
            'rw'                 => 'required',
            'keperluan'          => 'required',
            'foto_kk'            => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_pengantar_rt'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses upload file ke storage
        $fotoKk = $request->file('foto_kk')->store('uploads/foto_kk', 'public');
        $fotoPengantarRt = $request->file('foto_pengantar_rt')->store('uploads/foto_pengantar_rt', 'public');

        $tanggalPengajuan = now()->format('Y-m-d');

        $surat = SuratBelumMenikah::create([
            'user_id'            => Auth::id(),
            'nama_surat'         => 'Surat Keterangan Belum Menikah',
            'nama'               => $request->nama,
            'jenis_kelamin'      => $request->jenis_kelamin,
            'tempat_lahir'       => $request->tempat_lahir,
            'tanggal_lahir'      => $request->tanggal_lahir,
            'bangsa'             => 'Indonesia',
            'agama'              => $request->agama,
            'pekerjaan'          => $request->pekerjaan,
            'alamat'             => $request->alamat,
            'no_ktp'             => $request->no_ktp,
            'rt'                 => $request->rt,
            'rw'                 => $request->rw,
            'keperluan'          => $request->keperluan,
            'tanggal_pengajuan'  => $tanggalPengajuan,
            'foto_kk'            => $fotoKk,
            'foto_pengantar_rt'  => $fotoPengantarRt,
            'status'             => 'Menunggu Verifikasi'
        ]);

        SuratMasuk::create([
            'jenis_surat' => 'Surat Keterangan Belum Menikah',
            'user_id'     => Auth::id(),
            'surat_id'    => $surat->id,
            'nama_surat'  => 'Surat Keterangan Belum Menikah',
            'keperluan'   => $request->keperluan,
            'status'      => 'Menunggu Verifikasi'
        ]);

        return redirect()->route('User.keterangan_belummenikah')->with('success', 'Surat berhasil diajukan!');
    }


    // Verifikasi oleh staff
    public function verifikasi($id)
    {
        $surat = SuratBelumMenikah::findOrFail($id);
        $surat->update(['status' => 'Disetujui']);
        return redirect()->back()->with('success', 'Surat berhasil diverifikasi.');
    }

    // Form pembuatan surat keluar
    public function buatSurat($id)
    {
        $surat = SuratBelumMenikah::findOrFail($id);
        return view('admin.buatsurat.suket_belummenikah', compact('surat'));
    }

    // Simpan surat keluar
    public function storeSurat(Request $request, $id)
    {
        $request->validate([
            'no_surat'       => 'required|string',
            'tanggal_keluar' => 'required|date'
        ]);

        $surat = SuratBelumMenikah::findOrFail($id);
        $user  = User::findOrFail($surat->user_id);

        SuratKeluar::create([
            'user_id'           => $user->id,
            'nama_surat'        => 'Surat Keterangan Belum Menikah',
            'no_surat'          => $request->no_surat,
            'tanggal_keluar'    => $request->tanggal_keluar,
            'tanggal_pengajuan' => $surat->tanggal_pengajuan,
            'nik'               => $surat->no_ktp,
            'nama'              => $surat->nama,
            'jenis_kelamin'     => $surat->jenis_kelamin,
            'tempat_lahir'      => $surat->tempat_lahir,
            'tanggal_lahir'     => $surat->tanggal_lahir,
            'agama'             => $surat->agama,
            'jenis_pekerjaan'   => $surat->pekerjaan,
            'alamat'            => $surat->alamat,
            'rt'                => $surat->rt,
            'rw'                => $surat->rw,
            'keperluan'         => $surat->keperluan,
            'status'            => 'Menunggu ACC Sekda',
            'tanggal_surat'     => now()->format('Y-m-d')
        ]);

        SuratMasuk::where('surat_id', $surat->id)->delete();

        $surat->update([
            'status'          => 'Menunggu Tanda Tangan Sekretaris',
            'tanggal_keluar'  => $request->tanggal_keluar
        ]);

        return redirect()->route('admin.admin-datasurat.keterangan_belummenikah')->with('success', 'Surat berhasil diterbitkan.');
    }

    // Preview PDF
    public function previewSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $pdf = Pdf::loadView('formsurat.suket_belum_menikah_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->stream('Surat_Belum_menikah_' . $surat->nama . '.pdf');
    }

    // Download PDF
    public function downloadSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $user  = Auth::user();

        if ($user->id != $surat->user_id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $pdf = Pdf::loadView('formsurat.suket_belum_menikah_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->download('Surat_Belum_menikah_' . $surat->nama . '.pdf');
    }

    // Tolak Surat
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string'
        ]);

        $surat = SuratBelumMenikah::findOrFail($id);
        $surat->update([
            'status'        => 'Ditolak',
            'alasan_tolak'  => $request->alasan_tolak
        ]);

        SuratMasuk::where('surat_id', $id)->delete();

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }
}
