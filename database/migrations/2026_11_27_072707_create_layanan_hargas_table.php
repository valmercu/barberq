<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layanan_hargas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->integer('harga');
            $table->integer('durasi')->comment('Durasi dalam jam: 1, 2, atau 3');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_hargas');
    }
};
