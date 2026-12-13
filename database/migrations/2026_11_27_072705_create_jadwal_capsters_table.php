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
        Schema::create('jadwal_capsters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capster_id')->constrained('capsters')->onDelete('cascade');
            $table->date('tanggal');
            $table->boolean('is_aktif')->default(true);
            $table->string('keterangan')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_capsters');
    }
};
