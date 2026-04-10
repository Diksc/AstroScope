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
        Schema::create('log_stoks', function (Blueprint $table) {
            $table->id();
               $table->foreignId('alat_id')->constrained('alats')->onDelete('cascade');
               $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
               $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
               $table->enum('tipe', [
                'masuk',
                'keluar',
                'penyesuaian',
                'rusak'
               ]);
               $table->unsignedInteger('jumlah');
                $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_stoks');
    }
};
