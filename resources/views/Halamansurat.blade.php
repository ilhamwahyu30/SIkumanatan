@extends('pages.layout')

@section('title', 'Halaman Surat')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">

            <!-- Surat Keterangan kematian -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border rounded-3 shadow-sm" style="background-color: #f8f9fa;">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-dark">SURAT KETERANGAN KEMATIAN</h2>
                        <h5 class="text-dark font-weight-bold mt-3">Persyaratan:</h5>
                        <ul class="text-muted">
                            <li>Surat Pengantar RT/RW</li>
                            <li>Fotokopi KK dan KTP-el yang meninggal dunia</li>
                            <li>Surat Keterangan Kematian dari Dokter/Rumah Sakit</li>
                            <li>Fotokopi KTP Pelapor</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ route('User.keterangan_kematian') }}" class="btn btn-primary btn-block">Buat Surat</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border rounded-3 shadow-sm" style="background-color: #f8f9fa;">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-dark">SURAT KETERANGAN TIDAK MAMPU SKTM</h2>
                        <h5 class="text-dark font-weight-bold mt-3">Persyaratan:</h5>
                        <ul class="text-muted">
                            <li>Surat Pengantar RT/RW</li>
                            <li>Fotokopi KK</li>
                            <li>Maksud dan keperluan pengurusan surat</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ route('User.keterangan_tidak_mampu') }}" class="btn btn-primary btn-block">Buat
                                Surat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Surat Keterangan Usaha -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border rounded-3 shadow-sm" style="background-color: #f8f9fa;">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-dark">SURAT KETERANGAN DOMISILI TEMPAT TINGGAL</h2>
                        <h5 class="text-dark font-weight-bold mt-3">Persyaratan:</h5>
                        <ul class="text-muted">
                            <li>Surat Pengantar RT/RW</li>
                            <li>Fotokopi KK dan KTP-el pemohon</li>
                            <li>Maksud dan keperluan pengurusan surat</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ route('User.keterangan_berdomisiliDiri') }}" class="btn btn-primary btn-block">Buat Surat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Surat Keterangan Belum Menikah -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border rounded-3 shadow-sm" style="background-color: #f8f9fa;">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-dark">SURAT KETERANGAN BELUM MENIKAH</h2>
                        <h5 class="text-dark font-weight-bold mt-3">Persyaratan:</h5>
                        <ul class="text-muted">
                            <li>Surat Pengantar RT/RW</li>
                            <li>Fotokopi KK</li>
                            <li>Maksud dan keperluan pengurusan surat</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ route('User.keterangan_belummenikah') }}" class="btn btn-primary btn-block">Buat
                                Surat</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Surat Keterangan Menikah -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border rounded-3 shadow-sm" style="background-color: #f8f9fa;">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-dark">SURAT KETERANGAN MENIKAH</h2>
                        <h5 class="text-dark font-weight-bold mt-3">Persyaratan:</h5>
                        <ul class="text-muted">
                            <li>Fotokopi KK</li>
                            <li>Surat Pengantar RT/RW</li>
                            <li>Foto buku nikah</li>
                            <li>Maksud dan keperluan pengurusan surat</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ route('User.keterangan_sudahmenikah') }}" class="btn btn-primary btn-block">Buat
                                Surat</a>
                        </div>
                    </div>
                </div>
            </div>
                        <!-- Tambahkan surat lainnya di sini -->
        </div>
    </div>
@endsection