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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 20)->unique();
            $table->foreignId('jadwal_capster_id')->constrained('jadwal_capsters')->onDelete('cascade');
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
            $table->foreignId('layanan_harga_id')->constrained('layanan_hargas')->onDelete('cascade');
            $table->string('slot_jam', 10); // Contoh: "09:00", "14:00"
            $table->dateTime('waktu_pesan');
            $table->enum('status', [
                'Menunggu Konfirmasi',
                'Terkonfirmasi',
                'Selesai',
                'Dibatalkan',
                'Gagal'
            ])->default('Menunggu Konfirmasi');
            $table->string('catatan_gagal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
