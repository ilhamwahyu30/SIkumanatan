@extends('admin.partials.main')

@section('title', 'Detail Surat Keterangan Kematian')

@section('content')
    <div class="container">
        <h1 class="mb-4">Detail Surat Keterangan Kematian</h1>

        <a href="{{ route('admin.suratkeluar.index')}}" class="btn btn-secondary mb-3">← Kembali</a>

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
                <th>Nama Meninggal</th>
                <td>{{ $surat->nama }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $surat->nik }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $surat->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tempat / Tgl Lahir</th>
                <td>{{ $surat->tempat_lahir }} / {{ $surat->tanggal_lahir }}</td>
            </tr>
            <tr>
                <th>Agama</th>
                <td>{{ $surat->agama }}</td>
            </tr>
            <tr>
                <th>Pekerjaan</th>
                <td>{{ $surat->jenis_pekerjaan }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $surat->alamat }}</td>
            </tr>
            <tr>
                <th>Hari Meninggal</th>
                <td>{{ $surat->hari_meninggal }}</td>
            </tr>
            <tr>
                <th>Tempat Meninggal</th>
                <td>{{ $surat->tempat_meninggal }}</td>
            </tr>
            <tr>
                <th>Sebab Meninggal</th>
                <td>{{ $surat->sebab_meninggal }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge 
                            @if($surat->status == 'Menunggu ACC Sekda') bg-warning text-dark
                            @elseif($surat->status == 'Selesai') bg-succes
                                @else bg-secondary
                            @endif">
                        {{ $surat->status }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>QR Code</th>
                <td>
                    @if($surat->qr_code)
                        <img src="{{ asset($surat->qr_code) }}" width="120">
                    @else
                        <span class="text-danger">Belum tersedia</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
@endsection