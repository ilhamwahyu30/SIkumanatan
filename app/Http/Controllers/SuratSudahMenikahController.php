<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SuratSudahMenikah;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratSudahMenikahController extends Controller
{
    // Menampilkan semua data ke admin
    public function index()
    {
        $data = SuratSudahMenikah::all();
        return view('admin.admin-datasurat.keterangan_sudahmenikah', compact('data'));
    }

    // Halaman daftar surat user
    public function User()
    {
        $data = SuratSudahMenikah::where('user_id', Auth::id())->get();
        return view('User.keterangan_sudahmenikah', compact('data'));
    }

    // Form pengajuan surat
    public function create()
    {
        return view('User.sudah_menikah.create');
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
            'foto_buku_nikah'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses upload file ke storage
        $fotoKk = $request->file('foto_kk')->store('uploads/foto_kk', 'public');
        $fotoPengantarRt = $request->file('foto_pengantar_rt')->store('uploads/foto_pengantar_rt', 'public');
        $fotoBukuNikah = $request->file('foto_buku_nikah')->store('uploads/foto_buku_nikah', 'public');

        $tanggalPengajuan = now()->format('Y-m-d');

        $surat = SuratSudahMenikah::create([
            'user_id'            => Auth::id(),
            'nama_surat'         => 'Surat Keterangan Sudah Menikah',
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
            'foto_buku_nikah'    => $fotoBukuNikah,
            'status'             => 'Menunggu Verifikasi'
        ]);

        SuratMasuk::create([
            'jenis_surat' => 'Surat Keterangan Sudah Menikah',
            'user_id'     => Auth::id(),
            'surat_id'    => $surat->id,
            'nama_surat'  => 'Surat Keterangan Sudah Menikah',
            'keperluan'   => $request->keperluan,
            'status'      => 'Menunggu Verifikasi'
        ]);

        return redirect()->route('User.keterangan_sudahmenikah')->with('success', 'Surat berhasil diajukan!');
    }


    // Verifikasi oleh staff
    public function verifikasi($id)
    {
        $surat = SuratSudahMenikah::findOrFail($id);
        $surat->update(['status' => 'Disetujui']);
        return redirect()->back()->with('success', 'Surat berhasil diverifikasi.');
    }

    // Form pembuatan surat keluar
    public function buatSurat($id)
    {
        $surat = SuratSudahMenikah::findOrFail($id);
        return view('admin.buatsurat.suket_sudahmenikah', compact('surat'));
    }

    // Simpan surat keluar
    public function storeSurat(Request $request, $id)
    {
        $request->validate([
            'no_surat'       => 'required|string',
            'tanggal_keluar' => 'required|date'
        ]);

        $surat = SuratSudahMenikah::findOrFail($id);
        $user  = User::findOrFail($surat->user_id);

        SuratKeluar::create([
            'user_id'           => $user->id,
            'nama_surat'        => 'Surat Keterangan Sudah Menikah',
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

        return redirect()->route('admin.admin-datasurat.keterangan_sudahmenikah')->with('success', 'Surat berhasil diterbitkan.');
    }

    // Preview PDF
    public function previewSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $pdf = Pdf::loadView('formsurat.suket_sudah_menikah_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->stream('Surat_Sudah_menikah_' . $surat->nama . '.pdf');
    }

    // Download PDF
    public function downloadSurat($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $user  = Auth::user();

        if ($user->id != $surat->user_id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $pdf = Pdf::loadView('formsurat.suket_sudah_menikah_pdf', compact('surat'))->setPaper('A4', 'portrait');
        return $pdf->download('Surat_Sudah_menikah_' . $surat->nama . '.pdf');
    }

    // Tolak Surat
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string'
        ]);

        $surat = SuratSudahMenikah::findOrFail($id);
        $surat->update([
            'status'        => 'Ditolak',
            'alasan_tolak'  => $request->alasan_tolak
        ]);

        SuratMasuk::where('surat_id', $id)->delete();

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }
}
