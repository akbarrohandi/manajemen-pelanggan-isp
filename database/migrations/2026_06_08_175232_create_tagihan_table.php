<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggan')
                  ->cascadeOnDelete();

            $table->string('bulan');

            $table->year('tahun');

            $table->decimal(
                'jumlah_tagihan',
                12,
                2
            );

            $table->date('jatuh_tempo');

            $table->enum('status_bayar',[
                'belum_bayar',
                'lunas'
            ])->default('belum_bayar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};