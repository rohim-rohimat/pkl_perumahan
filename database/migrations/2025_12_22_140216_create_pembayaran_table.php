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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_tagihan');
            $table->foreign('id_tagihan')
                ->references('id_tagihan')
                ->on('tagihan')
                ->onDelete('cascade');

            $table->date('tanggal_bayar');
            $table->enum('metode_pembayaran', ['cash', 'transfer', 'e-wallet']);
            $table->bigInteger('jumlah_bayar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
