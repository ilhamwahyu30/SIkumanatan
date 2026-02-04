@extends('admin.partials.main')

@section('title', 'Data Surat Keterangan Kematian')

@section('content')
    <div class="container">
        <h1 class="mb-4 fw-bold text-primary">Data Surat Keterangan Kematian</h1>

        <div class="table-responsive rounded shadow-sm">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Pengajuan (NIK)</th>
                        <th>Nama Meninggal</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Hari / Tanggal Meninggal</th>
                        <th>Tempat Meninggal</th>
                        <th>Sebab Meninggal</th>
                        <th>Pengantar RT/RW</th>
                        <th>KK/KTP</th>
                        <th>Surat Dokter</th>
                        <th>KTP Pelapor</th>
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
                            <td>{{ $item->nama_meninggal }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}
                            </td>
                            <td>{{ $item->hari_meninggal }} /
                                {{ \Carbon\Carbon::parse($item->tanggal_meninggal)->format('d-m-Y') }}</td>
                            <td>{{ $item->tempat_meninggal }}</td>
                            <td>{{ $item->sebab_meninggal }}</td>

                            {{-- Berkas per kolom --}}
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $item->pengantar_rt_rw) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            </td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $item->kk_ktp_meninggal) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            </td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $item->surat_keterangan_dokter) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            </td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $item->ktp_pelapor) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">Lihat</a>
                            </td>

                            {{-- Status badge --}}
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
                                <span class="badge {{ $statusClass }}">
                                    {{ $item->status ?? 'Belum Diproses' }}
                                </span>
                            </td>

                            {{-- Tombol Aksi --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    @if($item->status == 'Menunggu Verifikasi')
                                        <a href="{{ route('admin.surat_kematian.verifikasi', $item->id) }}"
                                            class="btn btn-sm btn-warning">Verifikasi</a>

                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#tolakModal{{ $item->id }}">
                                            Tolak
                                        </button>

                                        {{-- Modal Tolak --}}
                                        <div class="modal fade" id="tolakModal{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="tolakModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.surat_kematian.tolak', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Alasan Tolak Surat</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <textarea name="alasan_tolak" class="form-control" rows="3"
                                                                    placeholder="Tulis alasan penolakan" required></textarea>
                                                            </div>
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
                                        <a href="{{ route('admin.Buatsurat.Suket_kematian', $item->id) }}"
                                            class="btn btn-sm btn-success">Buat Surat</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center">Belum ada data surat kematian.</td>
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