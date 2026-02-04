<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('surat_berdomisili_diris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->string('jenis_kelamin');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('bangsa')->default('Indonesia');
            $table->string('agama');
            $table->string('pekerjaan');
            $table->string('alamat');
            $table->string('no_ktp');
            $table->string('foto_kk')->nullable();
            $table->string('foto_pengantar_rt')->nullable();
            $table->string('rt');
            $table->string('rw');
            $table->string('keperluan');
            $table->string('status')->default('Menunggu Verifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_berdomisili_diris');
    }
};
