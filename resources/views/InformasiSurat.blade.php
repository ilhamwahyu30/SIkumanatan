@extends('pages.layout')

@section('title', 'Informasi Surat Saya')

@section('content')
    <div class="container">
        <h3 class="mb-4 fw-bold text-primary">Informasi Surat Saya</h3>

        <div class="table-responsive rounded shadow-sm">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Surat</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                    @php
                    // dd($item);
                    @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_surat }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                            <td>{{ $item->keperluan }}</td>
                            <td class="text-center">
                                @php
                                    $statusClass = match ($item->status) {
                                        'Menunggu Verifikasi' => 'bg-warning text-dark',
                                        'Disetujui' => 'bg-primary',
                                        'Menunggu ACC Sekda' => 'bg-info text-dark',
                                        'Selesai' => 'bg-success',
                                        'Ditolak' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">
                                    {{ $item->status ?? 'Unknown' }}
                                </span>
                                @if($item->status == 'Ditolak')
                                    <br><small><strong>Alasan:</strong> {{ $item->alasan_tolak }}</small>
                                    <br><small class="text-danger">Mohon ajukan ulang.</small>
                                @endif
                            <td class="text-center">
                                @if($item->status == 'Selesai' && $item->tanggal_keluar)
                                    @php
                                        $batasDownload = \Carbon\Carbon::parse($item->tanggal_keluar)->addDays(7);
                                        $sekarang = \Carbon\Carbon::now();
                                        $downloadRoute = match ($item->nama_surat) {
                                            'Surat Keterangan Tidak Mampu' => route('download_tidak_mampu', $item->id),
                                            'Surat Keterangan Kematian' => route('download_kematian', $item->id),
                                            'Surat Keterangan Berdomisili Diri' => route('user.berdomisili_diri.download', $item->id),
                                            'Surat Keterangan Belum Menikah' => route('user.belum_menikah.download', $item->id),
                                            'Surat Keterangan Sudah Menikah' => route('user.sudah_menikah.download', $item->id),
                                            default => null
                                        };
                                    @endphp

                                    @if($sekarang->lessThanOrEqualTo($batasDownload))
                                        @if($downloadRoute)
                                            <a href="{{ $downloadRoute }}" class="btn btn-sm btn-success mb-1">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">Tidak tersedia</span>
                                        @endif
                                    @else
                                        <button type="button" onclick="expiredAlert()"
                                            class="btn btn-sm btn-danger mb-1">Expired</button>
                                    @endif

                                @elseif($item->status == 'Ditolak')
                                    <span class="badge bg-danger">Tidak Tersedia</span>

                                @else
                                    <span class="badge bg-secondary mb-1">Menunggu</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada surat yang diajukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function expiredAlert() {
            Swal.fire({
                icon: 'error',
                title: 'Surat Expired',
                text: 'Surat sudah kedaluarsa, silakan ajukan ulang.',
                confirmButtonText: 'OK'
            });
        }
    </script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}'
            });
        </script>
    @endif
@endsection