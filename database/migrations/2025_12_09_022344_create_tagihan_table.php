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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');

            $table->unsignedBigInteger('id_unit');
            $table->foreign('id_unit')
                ->references('id_unit')
                ->on('unit_rumah')
                ->onDelete('cascade');

            $table->enum('jenis_tagihan', ['kebersihan', 'keamanan', 'air', 'listrik', 'lainnya']);
            $table->bigInteger('jumlah');

            $table->date('tanggal_tagihan')->default(now());

            $table->enum('status_pembayaran', ['belum_bayar', 'lunas'])
                ->default('belum_bayar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
