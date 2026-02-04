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
        Schema::table('surat_berdomisili_diris', function (Blueprint $table) {
            $table->string('nama_surat')->nullable()->after('id');
            $table->text('alasan_tolak')->nullable()->after('status');
            $table->date('tanggal_keluar')->nullable()->after('alasan_tolak');
        });
    }

    public function down()
    {
        Schema::table('surat_berdomisili_diris', function (Blueprint $table) {
            $table->dropColumn(['nama_surat', 'alasan_tolak', 'tanggal_keluar']);
        });
    }
};
