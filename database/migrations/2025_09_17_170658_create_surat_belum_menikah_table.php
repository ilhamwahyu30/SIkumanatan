<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surat_belum_menikah', function (Blueprint $table) {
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
            $table->string('nama_surat')->nullable();
            $table->text('alasan_tolak')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_belum_menikah', function (Blueprint $table) {
            $table->dropColumn(['nama_surat', 'alasan_tolak', 'tanggal_keluar', 'tanggal_pengajuan']);
        });
    }
};
