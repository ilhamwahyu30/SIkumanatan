@extends('pages.layout')

@section('content')
    <div class="container">
        <h3 class="mb-4">Ajukan Surat Keterangan Menikah</h3>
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

        <form action="{{ route('User.sudah_menikah.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Bangsa</label>
                <input type="text" name="bangsa" class="form-control" value="Indonesia" readonly>
            </div>

            <div class="mb-3">
                <label>Agama</label>
                <select name="agama" class="form-control" required>
                    <option value="" disabled selected>Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>No KTP</label>
                <input type="text" name="no_ktp" class="form-control" maxlength="16" required>
            </div>

            <div class="mb-3">
                <label>Upload Foto KK</label>
                <input type="file" name="foto_kk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Upload Surat Pengantar RT/RW</label>
                <input type="file" name="foto_pengantar_rt" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Upload Foto Buku Nikah</label>
                <input type="file" name="foto_buku_nikah" class="form-control" required>
            </div>


            <div class="row mb-3">
                <div class="col-md-6">
                    <label>RT</label>
                    <select name="rt" class="form-control" required>
                        <option value="" disabled selected>Pilih RT</option>
                        @for ($i = 1; $i <= 7; $i++)
                            <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-6">
                    <label>RW</label>
                    <select name="rw" class="form-control" required>
                        <option value="" disabled selected>Pilih RW</option>
                        @for ($i = 1; $i <= 7; $i++)
                            <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Keperluan</label>
                <input type="text" name="keperluan" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Ajukan</button>
        </form>
    </div>
@endsection