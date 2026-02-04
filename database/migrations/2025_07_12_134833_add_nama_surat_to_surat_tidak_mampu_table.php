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
            $table->string('nama_surat')->nullable()->after('id');
        });
    }

    public function down()
    {
        Schema::table('surat_tidak_mampu', function (Blueprint $table) {
            $table->dropColumn('nama_surat');
        });
    }
};
