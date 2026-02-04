@extends('admin.partials.main')

@section('title', 'Data Surat Keterangan Sudah Menikah')

@section('content')
    <div class="container">
        <h1 class="mb-4">Data Surat Keterangan Sudah Menikah</h1>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Pengajuan (NIK)</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>RT / RW</th>
                    <th>Keperluan</th>
                    <th>Foto KK</th>
                    <th>Pengantar RT</th>
                    <th>Foto Buku Nikah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            @if($item->user)
                                {{ $item->user->name }} ({{ $item->user->nik }})
                            @else
                                <span class="text-danger">User Dihapus</span>
                            @endif
                        </td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->rt }} / {{ $item->rw }}</td>
                        <td>{{ $item->keperluan }}</td>

                        <td>
                            @if($item->foto_kk && file_exists(public_path('storage/' . $item->foto_kk)))
                                <a href="{{ asset('storage/' . $item->foto_kk) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>
                            @if($item->foto_pengantar_rt && file_exists(public_path('storage/' . $item->foto_pengantar_rt)))
                                <a href="{{ asset('storage/' . $item->foto_pengantar_rt) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>
                            @if($item->foto_buku_nikah && file_exists(public_path('storage/' . $item->foto_buku_nikah)))
                                <a href="{{ asset('storage/' . $item->foto_buku_nikah) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif

                            {{-- Badge Status --}}
                        <td class="text-center">
                            @php
                                $statusClass = match ($item->status) {
                                    'Menunggu Verifikasi' => 'bg-secondary text-light',
                                    'Disetujui' => 'bg-success',
                                    'Menunggu Tanda Tangan Sekretaris' => 'bg-warning text-dark',
                                    'Selesai' => 'bg-success',
                                    'Ditolak' => 'bg-danger',
                                    default => 'bg-light text-dark'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $item->status ?? 'Belum Diproses' }}</span>
                        </td>

                        {{-- Tombol Aksi --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                @if($item->status == 'Menunggu Verifikasi')
                                    <a href="{{ route('admin.sudah_menikah.verifikasi', $item->id) }}"
                                        class="btn btn-sm btn-warning">Verifikasi</a>

                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#tolakModal{{ $item->id }}">Tolak</button>

                                    {{-- Modal Tolak --}}
                                    <div class="modal fade" id="tolakModal{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="tolakModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.sudah_menikah.tolak', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Alasan Tolak Surat</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <textarea name="alasan_tolak" class="form-control" rows="3"
                                                            placeholder="Tulis alasan penolakan" required></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger">Tolak</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                @elseif($item->status == 'Disetujui')
                                    <a href="{{ route('admin.Buatsurat.Suket_sudahmenikah', $item->id) }}"
                                        class="btn btn-sm btn-success">Buat Surat</a>

                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center">Belum ada data surat sudah menikah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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