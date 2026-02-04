<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Relasi ke surat_tidak_mampu, onDelete set null biar kalau surat_tidak_mampu dihapus, kolom ini tetap aman
            $table->foreignId('surat_tidak_mampu_id')->nullable()->constrained('surat_tidak_mampu')->onDelete('set null');

            $table->string('nama_surat');
            $table->string('no_surat');
            $table->date('tanggal_keluar');
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('nik');
            $table->string('nama');
            $table->string('jenis_kelamin');
            $table->text('keperluan');
            $table->string('status')->default('Aktif');
            $table->date('tanggal_surat');

            // Tambahan informasi pribadi
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama')->nullable();
            $table->string('jenis_pekerjaan')->nullable();
            $table->string('alamat')->nullable();

            // Kolom QR Code
            $table->longText('qr_code')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
