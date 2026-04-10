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
       Schema::create('alats', function (Blueprint $table) {
    $table->id();
    $table->string('nama_alat');

    $table->string('kode_alat')->unique ();
    $table->foreignId('kategori_id')->constrained('kategoris')->nullable()->after('nama_alat')->onDelete('cascade');
    $table->unsignedInteger('stok')->default(0);
    $table->enum('kondisi', ['baik','rusak_ringan','rusak_berat'])
    ->default('baik');
    $table->bigInteger('tarif_denda_per_hari')->default(0);
             $table->softDeletes();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alats');
         Schema::table('alats', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');});
    }
};
