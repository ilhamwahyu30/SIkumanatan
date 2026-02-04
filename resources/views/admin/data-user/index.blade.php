@extends('admin.partials.main')

@section('title', 'Data Pengguna')

@section('content')
    <div class="container-fluid">
        <h1 class="h2 mb-4 text-gray-800">Data Pengguna</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Tambah User
                </a>

                <form action="{{ route('users.index') }}" method="GET" class="d-flex">
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                        class="form-control form-control-sm me-2" placeholder="Cari NIK/Nama..."
                        oninput="this.form.submit()" autocomplete="off">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                                <th>Jenis Kelamin</th>
                                <th>Tempat,Tanggal Lahir</th>
                                <th>Agama</th>
                                <th>Pendidikan</th>
                                <th>Pekerjaan</th>
                                <th>KTP</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $data)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>{{ $data->name ?? '-' }}</td>
                                    <td>{{ $data->nik ?? '-' }}</td>
                                    <td>{{ $data->alamat ?? '-' }}</td>
                                    <td>{{ $data->jenis_kelamin ?? '-' }}</td>
                                    <td>
                                        {{ $data->tempat_lahir ?? '-' }},
                                        {{ $data->tanggal_lahir ? \Carbon\Carbon::parse($data->tanggal_lahir)->format('d-m-Y') : '-' }}
                                    </td>
                                    <td>{{ $data->agama ?? '-' }}</td>
                                    <td>{{ $data->pendidikan ?? '-' }}</td>
                                    <td>{{ $data->jenis_pekerjaan ?? '-' }}</td>
                                    <td>
                                        @if ($data->photo_ktp)
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                                                data-target="#modalKTP{{ $data->id }}">
                                                <i class="fas fa-image"></i>
                                            </button>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($data->status == 'pending')
                                            <a href="{{ route('users.verifikasi', $data->id) }}"
                                                onclick="return confirm('Verifikasi user ini?')"
                                                class="btn btn-sm btn-success mb-1">Verifikasi</a>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#tolakModal{{ $data->id }}">
                                                Tolak
                                            </button>
                                        @elseif ($data->status == 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif ($data->status == 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($data->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('users.edit', $data->id) }}" class="btn btn-sm btn-primary mb-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('users.destroy', $data->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">Data tidak ditemukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $users->appends(['keyword' => request('keyword')])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Modal KTP --}}
    @foreach ($users as $data)
        @if ($data->photo_ktp)
            <div class="modal fade" id="modalKTP{{ $data->id }}" tabindex="-1" aria-labelledby="modalKTPLabel{{ $data->id }}"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">KTP - {{ $data->name }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="{{ asset('storage/' . $data->photo_ktp) }}" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    {{-- Modal Tolak --}}
    @foreach ($users as $data)
        <div class="modal fade" id="tolakModal{{ $data->id }}" tabindex="-1" aria-labelledby="tolakModalLabel{{ $data->id }}"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('users.tolak', $data->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Alasan Penolakan</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <textarea name="alasan_tolak" class="form-control" rows="3" placeholder="Tuliskan alasan..."
                                required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    @endif
    @if (session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
@endif

@endsection