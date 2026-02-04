@extends('admin.partials.main')

@section('title', 'Edit Data Pengguna')

@section('content')
    <div class="container">
        <h3>Edit Data User</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- NIK -->
            <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control" value="{{ old('nik', $user->nik) }}" required>
            </div>

            <!-- Nama -->
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email (Opsional)</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>

            <!-- Alamat -->
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $user->alamat) }}">
            </div>

            <!-- Jenis Kelamin -->
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                    <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <!-- Tempat & Tanggal Lahir -->
            <div class="mb-3 row">
                <div class="col">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control"
                        value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                </div>
                <div class="col">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                        value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                </div>
            </div>

            <!-- Agama -->
            <div class="mb-3">
                <label class="form-label">Agama</label>
                <select name="agama" class="form-control">
                    <option value="" disabled {{ old('agama', $user->agama) == '' ? 'selected' : '' }}>-- Pilih Agama --
                    </option>
                    <option value="Islam" {{ old('agama', $user->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                    <option value="Kristen" {{ old('agama', $user->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                    <option value="Katolik" {{ old('agama', $user->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                    <option value="Hindu" {{ old('agama', $user->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                    <option value="Buddha" {{ old('agama', $user->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                    <option value="Konghucu" {{ old('agama', $user->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu
                    </option>
                    <option value="Lainnya" {{ old('agama', $user->agama) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>


            <!-- Pendidikan -->
            <div class="mb-3">
                <label class="form-label">Pendidikan</label>
                <input type="text" name="pendidikan" class="form-control"
                    value="{{ old('pendidikan', $user->pendidikan) }}">
            </div>

            <!-- Jenis Pekerjaan -->
            <div class="mb-3">
                <label class="form-label">Jenis Pekerjaan</label>
                <input type="text" name="jenis_pekerjaan" class="form-control"
                    value="{{ old('jenis_pekerjaan', $user->jenis_pekerjaan) }}">
            </div>

            <!-- Foto KTP -->
            <div class="mb-3">
                <label class="form-label">Foto KTP (Opsional)</label>
                <input type="file" name="photo_ktp" class="form-control">
                @if($user->photo_ktp)
                    <small class="text-muted">KTP lama: <a href="{{ asset('storage/' . $user->photo_ktp) }}"
                            target="_blank">Lihat</a></small>
                @endif
            </div>

            <!-- Password Baru -->
            <div class="mb-3">
                <label class="form-label">Password Baru (Opsional)</label>
                <input type="password" name="password" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection