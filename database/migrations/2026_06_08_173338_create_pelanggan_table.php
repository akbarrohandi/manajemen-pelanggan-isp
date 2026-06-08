<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {

            $table->id();

            $table->string('nama_pelanggan');
            $table->string('nomor_telepon');
            $table->text('alamat');

            $table->string('paket_internet');

            $table->decimal('harga_paket',12,2);

            $table->enum('status_pelanggan',[
                'aktif',
                'suspend',
                'putus'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};