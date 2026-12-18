<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->increments('id_penjualan');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_pelanggan')->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('bayar', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);

            $table->foreign('id_user')->references('id_user')->on('users');
            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
