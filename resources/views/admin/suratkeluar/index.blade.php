@extends('admin.partials.main')

@section('title', 'Data Surat Keluar')

@section('content')
    <div class="container">
        <h1 class="mb-4">Data Surat Keluar</h1>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Surat</th>
                    <th>No Surat</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Tanggal Keluar</th>
                    <th>Jenis Kelamin</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_surat }}</td>
                        <td>{{ $item->no_surat }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td>{{ $item->tanggal_keluar }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            <span class="badge
                                        @if($item->status == 'Menunggu ACC Sekda') bg-warning text-dark
                                        @elseif($item->status == 'Selesai') bg-success
                                        @elseif($item->status == 'Aktif') bg-white
                                        @else bg-secondary
                                            @endif">
                                {{ $item->status ?? 'Belum Diproses' }}
                            </span>
                        </td>
                        <td>
                            {{-- Tombol Detail --}}
                            <a href="{{ route('admin.suratkeluar.detail', $item->id) }}" class="btn btn-sm btn-info"
                                title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            {{-- Tombol ACC & QR Code (jika status Menunggu ACC Sekda) --}}
                            @if($item->status == 'Menunggu ACC Sekda')
                                <a href="{{ route('admin.suratkeluar.terima', $item->id) }}" class="btn btn-sm btn-primary mt-1"
                                    onclick="return confirm('Yakin ACC & generate QR Code untuk surat ini?')" title="ACC & QR Code">
                                    <i class="bi bi-patch-check-fill"></i>
                                </a>
                            @endif
                            {{-- Tombol Preview --}}
                            <a href="{{ route('admin.suratkeluar.cetak', $item->id) }}" target="_blank"
                                class="btn btn-sm btn-success mt-1" title="Preview">
                                <i class="bi bi-file-earmark-text"></i>
                            </a>

                            {{-- Tombol Download --}}
                            {{-- <a href="{{ route('surat_tidak_mampu.download', $item->id) }}"
                                class="btn btn-sm btn-primary mt-1" title="Download">
                                <i class="bi bi-download"></i>
                            </a> --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">Belum ada surat keluar.</td>
                    </tr>
                @endforelse
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                @if(session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: '{{ session('success') }}'
                        })
                    </script>
                @endif

            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-3">
            {{ $data->links() }}
        </div>
    </div>
@endsection