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
    \Illuminate\Support\Facades\DB::statement("ALTER TABLE bookings MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'Menunggu Konfirmasi'");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
    
};
