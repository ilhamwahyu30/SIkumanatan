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
        Schema::table('surat_tidak_mampu', function (Blueprint $table) {
            $table->date('tanggal_keluar')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('surat_tidak_mampu', function (Blueprint $table) {
            $table->dropColumn('tanggal_keluar');
        });
    }
};
