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
        Schema::create('unit_rumah', function (Blueprint $table) {
            $table->id('id_unit');
            $table->string('nama_unit');
            $table->integer('blok');
            $table->integer('no_rumah');
            $table->enum('status', ['Terisi', 'Kosong']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_rumah');
    }
};
