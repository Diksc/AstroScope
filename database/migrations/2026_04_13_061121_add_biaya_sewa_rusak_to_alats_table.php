<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('alats', function (Blueprint $table) {
            // Menambahkan kolom biaya pinjam dan rusak dengan nilai default 0
            $table->integer('biaya_pinjam')->default(0)->after('tarif_denda_per_hari');
            $table->integer('biaya_rusak')->default(0)->after('biaya_pinjam');
        });
    }

    public function down()
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn(['biaya_pinjam', 'biaya_rusak']);
        });
    }
};
