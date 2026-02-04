@extends('admin.partials.main')

@section('title', 'Buat Surat Keterangan Berdomisili Diri')

@section('content')
    <div class="container">
        <h1 class="mb-4">Buat Surat Keterangan Berdomisili Diri</h1>

        <table class="table table-bordered">
            <tr>
                <th width="35%">Nama</th>
                <td>{{ $surat->nama }}</td>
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
                <th>Bangsa / Agama</th>
                <td>{{ $surat->bangsa }} / {{ $surat->agama }}</td>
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
                <th>RT</th>
                <td>{{ $surat->rt }}</td>
            </tr>
            <tr>
                <th>RW</th>
                <td>{{ $surat->rw }}</td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{{ $surat->keperluan }}</td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ \Carbon\Carbon::parse($surat->created_at)->format('d-m-Y') }}</td>
            </tr>
        </table>

        <form action="{{ route('admin.berdomisili_diri.storeSurat', $surat->id) }}" method="POST">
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