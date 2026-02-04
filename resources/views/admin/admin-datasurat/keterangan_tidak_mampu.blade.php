@extends('admin.partials.main')

@section('title', 'Data Surat Keterangan Tidak Mampu')

@section('content')
    <div class="container">
        <h1 class="mb-4">Data Surat Keterangan Tidak Mampu</h1>

        <div class="table-responsive rounded shadow-sm">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Keperluan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Foto KK</th>
                        <th>Surat Pengantar RT/RW</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->nik }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->user->jenis_kelamin }}</td>
                            <td>{{ $item->keperluan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>
                                @if($item->foto_kk && file_exists(public_path('storage/' . $item->foto_kk)))
                                    <a href="{{ asset('storage/' . $item->foto_kk) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                @if($item->foto_pengantar && file_exists(public_path('storage/' . $item->foto_pengantar)))
                                    <a href="{{ asset('storage/' . $item->foto_pengantar) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">Lihat</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge 
                                                        @if($item->status == 'Menunggu aktif') bg-secondary
                                                        @elseif($item->status == 'Disetujui') bg-success
                                                        @elseif($item->status == 'Menunggu Tanda Tangan Sekretaris') bg-warning
                                                        @else bg-light text-dark
                                                            @endif">
                                    {{ $item->status ?? 'Belum Diproses' }}
                                </span>
                            </td>

                            <td>
                                @if($item->status == 'Menunggu Verifikasi')
                                    <a href="{{ route('admin.surat_tidak_mampu.verifikasi', $item->id) }}"
                                        class="btn btn-sm btn-warning">Verifikasi</a>

                                    {{-- Tombol Tolak --}}
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#tolakModal{{ $item->id }}">
                                        Tolak
                                    </button>

                                    {{-- Modal Tolak --}}
                                    <div class="modal fade" id="tolakModal{{ $item->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.surat_tidak_mampu.tolak', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Alasan Tolak Surat</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <textarea name="alasan_tolak" class="form-control" rows="3"
                                                            required></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-danger">Tolak</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                @elseif($item->status == 'Disetujui')
                                    <a href="{{ route('admin.Buatsurat.Suket_Tidak_Mampu', $item->id) }}"
                                        class="btn btn-sm btn-primary">
                                        Buat Surat
                                    </a>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data surat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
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