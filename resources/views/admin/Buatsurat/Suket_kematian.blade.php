@extends('admin.partials.main')

@section('title', 'Buat Surat Keterangan Kematian')

@section('content')
    <div class="container">
        <h1 class="mb-4">Buat Surat Keterangan Kematian</h1>

        <table class="table table-bordered">
            <tr>
                <th width="35%">Nama Meninggal</th>
                <td>{{ $surat->nama_meninggal }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $surat->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tempat, Tanggal Lahir</th>
                <td>{{ $surat->tempat_lahir }},
                    {{ \Carbon\Carbon::parse($surat->tanggal_lahir)->format('d-m-Y') }}
                </td>
            </tr>
            <tr>
                <th>Agama</th>
                <td>{{ $surat->agama }}</td>
            </tr>
            <tr>
                <th>Pekerjaan</th>
                <td>{{ $surat->pekerjaan }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $surat->alamat }}</td>
            </tr>
            <tr>
                <th>No KTP</th>
                <td>{{ $surat->no_ktp }}</td>
            </tr>
            <tr>
                <th>Hari / Tanggal Meninggal</th>
                <td>{{ $surat->hari_meninggal }} / {{ \Carbon\Carbon::parse($surat->tanggal_meninggal)->format('d-m-Y') }}
                </td>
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
                <th>Tanggal Pengajuan</th>
                <td>{{ \Carbon\Carbon::parse($surat->created_at)->format('d-m-Y') }}</td>
            </tr>
        </table>

        <form action="{{ route('admin.surat_kematian.store_surat', $surat->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="no_surat" class="form-label">No Surat</label>
                <input type="text" name="no_surat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                <input type="date" name="tanggal_keluar" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Surat</button>
        </form>
    </div>
@endsection