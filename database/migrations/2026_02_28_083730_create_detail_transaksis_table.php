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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained()->onDelete('cascade');
            $table->foreignId('alat_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('jumlah');
            $table->enum('kondisi_awal',[
                'baik',
                'rusak_ringan',
                'rusak_berat'
            ]);
            $table->enum('kondisi_kembali',[
                'baik',
                'rusak_ringan',
                'rusak_berat'
            ])->nullable();
            $table->decimal('denda',10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
