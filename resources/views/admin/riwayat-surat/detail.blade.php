@extends('admin.partials.main')

@section('title', 'Detail Riwayat Surat')

@section('content')
    <div class="container">
        <h1 class="mb-4 fw-bold">📄 Detail Surat Keluar</h1>

        <a href="{{ route('admin.riwayat-surat.index') }}" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
        </a>

        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-gradient text-white fw-bold"
                style="background: linear-gradient(45deg, #007bff, #6610f2);">
                <i class="bi bi-clipboard-data"></i> Informasi Surat
            </div>
            <div class="card-body">

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">Jenis Surat</h6>
                            <h5 class="fw-semibold">{{ $surat->nama_surat }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">No Surat</h6>
                            <h5 class="fw-semibold">{{ $surat->no_surat }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">NIK Pengajuan</h6>
                            <h5 class="fw-semibold">{{ $surat->user->nik }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">Nama Pengajuan</h6>
                            <h5 class="fw-semibold">{{ $surat->user->name }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">Tanggal Surat</h6>
                            <h5 class="fw-semibold">{{ $surat->tanggal_surat }}</h5>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 shadow-sm">
                            <h6 class="text-muted mb-1">Status Surat</h6>
                            <span class="badge fs-6 
                                @if($surat->status == 'Selesai') bg-success 
                                @elseif($surat->status == 'Menunggu Verifikasi') bg-warning text-dark 
                                @else bg-light @endif">
                                {{ $surat->status }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tombol Download --}}
                {{--
                <a href="{{ route('admin.riwayat-surat.download', $surat->id) }}" class="btn btn-primary mt-4">
                    <i class="bi bi-download"></i> Download Surat
                </a>
                --}}
            </div>
        </div>
    </div>
@endsection