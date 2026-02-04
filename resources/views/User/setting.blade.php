@extends('partials.app')

@section('title', 'Pengaturan Akun')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh">
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-user-cog me-2"></i> Pengaturan Akun
                    </h4>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('user.setting.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @php
                            $nama = $user->name;
                            $inisial = collect(explode(' ', $nama))->map(fn($n) => strtoupper(substr($n, 0, 1)))->join('');
                        @endphp

                        <div class="text-center mb-4">
                            <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mx-auto shadow"
                                style="width: 120px; height: 120px; font-size: 40px; font-weight: bold;">
                                {{ $inisial }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Ganti Password</h5>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Lama</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="current_password" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru <small
                                    class="text-muted">(opsional)</small></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Profil (opsional)</label>
                            <input type="file" name="foto_ktp" class="form-control">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 rounded-3">
                                <i class="fas fa-save me-1"></i> Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Sukses -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content rounded-3">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="successModalLabel">
                        <i class="fas fa-check-circle me-2"></i> Berhasil!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="fs-5 mb-0">Data akun berhasil diperbarui.</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <a href="{{ url('/') }}" class="btn btn-primary rounded-3">
                        <i class="fas fa-home me-1"></i> Kembali ke Beranda
                    </a>
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif

@endsection