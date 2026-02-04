@extends('pages.layout')

@section('title', 'Ajukan Surat Keterangan Kematian')

@section('content')
    <div class="container">
        <h3>Ajukan Surat Keterangan Kematian</h3>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Pesan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('User.keterangan_kematian.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Meninggal</label>
                <input type="text" name="nama_meninggal" class="form-control" value="{{ old('nama_meninggal') }}" required>
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-3 row">
                <div class="col">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" required>
                </div>
                <div class="col">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label>Agama</label>
                <input type="text" name="agama" class="form-control" value="{{ old('agama') }}" required>
            </div>

            <div class="mb-3">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}" required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="mb-3">
                <label>No. KTP</label>
                <input type="text" name="no_ktp" class="form-control" value="{{ old('no_ktp') }}" required>
            </div>

            <div class="mb-3">
                <label>Upload Pengantar RT/RW</label>
                <input type="file" name="pengantar_rt_rw" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Upload KK/KTP Meninggal</label>
                <input type="file" name="kk_ktp_meninggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Upload Surat Keterangan Dokter</label>
                <input type="file" name="surat_keterangan_dokter" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Upload KTP Pelapor</label>
                <input type="file" name="ktp_pelapor" class="form-control" required>
            </div>


            <div class="mb-3 row">
                <div class="col">
                    <label>Hari Meninggal</label>
                    <input type="text" name="hari_meninggal" class="form-control" value="{{ old('hari_meninggal') }}"
                        required>
                </div>
                <div class="col">
                    <label>Tanggal Meninggal</label>
                    <input type="date" name="tanggal_meninggal" class="form-control" value="{{ old('tanggal_meninggal') }}"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label>Tempat Meninggal</label>
                <input type="text" name="tempat_meninggal" class="form-control" value="{{ old('tempat_meninggal') }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Sebab Meninggal</label>
                <input type="text" name="sebab_meninggal" class="form-control" value="{{ old('sebab_meninggal') }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">Ajukan Surat</button>
        </form>
    </div>
@endsection