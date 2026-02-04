@extends('admin.partials.main')

@section('title', 'Tambah Anggota Kantor Desa')

@section('content')
    <div class="container">
        <h1 class="mb-4">Tambah Anggota Kantor Desa</h1>

        <form action="{{ route('kantor-desa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kantor-desa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection