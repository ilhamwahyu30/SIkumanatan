@extends('admin.partials.main')

@section('title', 'Riwayat Surat')

@section('content')
    <div class="container">
        <h1 class="mb-4">Riwayat Surat</h1>

        <table class="table table-hover table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Jenis Surat</th>
                    <th>No Surat</th>
                    <th>NIK</th>
                    <th>Nama Pengajuan</th>
                    <th>Tanggal Ajukan Surat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($riwayat->currentPage() - 1) * $riwayat->perPage() }}
                        </td>
                        <td>{{ $item['jenis'] }}</td>
                        <td>{{ $item['no_surat'] }}</td>
                        <td>{{ $item['nik'] }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['tanggal'] }}</td>
                        <td class="text-center">
                            @if($item['status'] === 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span><br>
                                <small><strong>Alasan:</strong> {{ $item['alasan'] }}</small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($item['is_downloadable'])
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('admin.riwayat-surat.detail', $item['id']) }}" 
                                       class="btn btn-sm btn-info me-1" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.riwayat-surat.download', $item['id']) }}" 
                                       class="btn btn-sm btn-success me-1" title="Download Surat">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            @else
                                <span class="badge bg-light text-dark">Tidak Tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada riwayat surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $riwayat->links() }}
        </div>
    </div>
@endsection
