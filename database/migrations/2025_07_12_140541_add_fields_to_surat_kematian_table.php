<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('surat_kematian', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_kematian', 'nama_surat')) {
                $table->string('nama_surat')->nullable()->after('id');
            }
            if (!Schema::hasColumn('surat_kematian', 'tanggal_pengajuan')) {
                $table->date('tanggal_pengajuan')->nullable()->after('nama_surat');
            }
            if (!Schema::hasColumn('surat_kematian', 'keperluan')) {
                $table->string('keperluan')->nullable()->after('tanggal_pengajuan');
            }
            // kolom status dilewatin karena udah ada
            if (!Schema::hasColumn('surat_kematian', 'alasan_tolak')) {
                $table->text('alasan_tolak')->nullable()->after('keperluan');
            }
            if (!Schema::hasColumn('surat_kematian', 'tanggal_keluar')) {
                $table->date('tanggal_keluar')->nullable()->after('alasan_tolak');
            }
        });
    }

    public function down()
    {
        Schema::table('surat_kematian', function (Blueprint $table) {
            $table->dropColumn([
                'nama_surat',
                'tanggal_pengajuan',
                'keperluan',
                'status',
                'alasan_tolak',
                'tanggal_keluar'
            ]);
        });
    }
};
