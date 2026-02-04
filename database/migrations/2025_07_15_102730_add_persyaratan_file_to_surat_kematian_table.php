<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('surat_kematian', function (Blueprint $table) {
            $table->string('pengantar_rt_rw')->nullable();
            $table->string('kk_ktp_meninggal')->nullable();
            $table->string('surat_keterangan_dokter')->nullable();
            $table->string('ktp_pelapor')->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_kematian', function (Blueprint $table) {
            //
        });
    }
};
