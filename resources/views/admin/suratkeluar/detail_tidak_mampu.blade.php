@extends('admin.partials.main')

@section('title', 'Detail Surat Keluar')

@section('content')
    <div class="container">
        <h1 class="mb-4">Detail Surat Tidak Mampu</h1>

        <a href="{{ route('admin.suratkeluar.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

        <table class="table table-bordered">
            <tr>
                <th>Nama Surat</th>
                <td>{{ $surat->nama_surat }}</td>
            </tr>
            <tr>
                <th>No Surat</th>
                <td>{{ $surat->no_surat }}</td>
            </tr>
            <tr>
                <th>Tanggal Keluar</th>
                <td>{{ $surat->tanggal_keluar }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $surat->nik }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $surat->nama }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $surat->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{{ $surat->keperluan }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge 
                                @if($surat->status == 'Menunggu ACC Sekda') bg-warning text-dark
                                @elseif($surat->status == 'Selesai') bg-success
                                @elseif($surat->status == 'Aktif') bg-white
                                    @else bg-secondary
                                @endif">
                        {{ $surat->status ?? 'Belum Diproses' }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>QR Code</th>
                <td>
                    @if($surat->qr_code)
                        <div style="margin-top: 5px;">
                            <img src="{{ asset($surat->qr_code) }}" width="150">
                            <p style="font-size: 10pt;">Scan untuk verifikasi surat</p>
                        </div>
                    @else
                        <span class="text-danger">Belum tersedia</span>
                    @endif

                </td>
            </tr>

        </table>
    </div>
@endsection